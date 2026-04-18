<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ForgotPasswordMailRequest;
use App\Http\Requests\Auth\ForgotPasswordOtpRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Models\User;
use App\Models\DistrictSchool;
use App\Models\DistrictSchoolUser;
use App\Models\School;
use App\Models\State;
use App\Jobs\SendEmailJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show login/register/forgot-password/verify-otp views based on action param.
     */
    public function index(Request $request, string $action, string $role): View|RedirectResponse
    {
        if ($action == 'login' && ($role == '1' || $role == '2')) {
            return view('auth.login', compact('role', 'action'));
        } elseif ($action == 'signup' && ($role == '1' || $role == '2')) {
            $states = State::get();
            return view('auth.register', compact('role', 'action', 'states'));
        } elseif ($action == 'forgot-password' && ($role == '1' || $role == '2')) {
            return view('auth.forgot-password', compact('role', 'action'));
        } elseif ($action == 'reset-password' && ($role == '1' || $role == '2')) {
            return view('auth.reset-password', compact('role', 'action'));
        } elseif ($action == 'verify-otp' && $role) {
            if (isset($request->type) && $request->type == 'forgot-password') {
                $type = 'forgot-password';
            } else {
                $type = 'verify-otp';
            }
            return view('auth.verify-otp', compact('role', 'action', 'type'));
        } else {
            return redirect('/');
        }
    }

    /**
     * Teacher registration: sends Vonage SMS OTP, sets 1-week trial if no referral code,
     * creates DistrictSchoolUser if referral code + district.
     * Student registration: auto-verified, no OTP.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $expired_date = null;
        $mobile_no = null;
        $code = null;
        if ($request->role_id == 1) {
            if ($request->mobile_no != null) {
                $mobile_no = $request->country_code . $request->mobile_no;
            }
            $vonage_response = $this->sendVonageSms($mobile_no);
            if (isset($vonage_response->status) && $vonage_response->status == 0) {
                $response = true;
                $code = $vonage_response->request_id;
            } else {
                $response = false;
            }
            if ($request->referal_code == null) {
                $current_date = date('Y-m-d');
                $date = strtotime($current_date);
                $expired_date = date("Y-m-d", strtotime("+1 week", $date));
            }
        } else {
            $response = true;
        }

        if ($response) {
            $user = new User();
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->mobile_no = $mobile_no;
            $user->mobile_code = $code;
            $user->password = bcrypt($request->password);
            $user->referal_code = $request->referal_code;
            $user->role_id = $request->role_id;
            $user->expired_at = $expired_date;
            $user->state_id = $request->state;
            if ($request->role_id == 2) {
                $user->email_verified = 'yes';
                $user->email_verified_at = date('Y-m-d H:i:s');
                $user->status = 'active';
            }
            $user->save();

            if ($request->referal_code != null && $request->district_id && $request->role_id == 1) {
                $district_school_user = new DistrictSchoolUser();
                $district_school_user->district_id = $request->district_id;
                $district_school_user->school_id = $request->district_school;
                $district_school_user->user_id = $user->id;
                $district_school_user->save();
            }

            if ($request->role_id == 2) {
                return redirect('login/' . $request->role_id)->with('message', 'Thank you for registering with Visual Learning Kids.');
            } else {
                $resend_verification_link = '<a href="#" id="resend-verification-link" data-id="' . $user->id . '">Resend OTP</a>';
                return redirect('verify-otp/' . $user->id)->with('message', 'Thank you for registering with Visual Learning Kids. A text has been sent to your phone with a verification code.' . $resend_verification_link);
            }
        } else {
            return redirect('signup/' . $request->role_id)->with('message', 'Please provide valid mobile no. to send OTP.');
        }
    }

    /**
     * Authenticate user and redirect based on role.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        Auth::guard('web')->attempt(['email' => $request->email, 'password' => $request->password]);

        if (Auth::user()->role_id == '1') {
            return redirect('teacher/home');
        } elseif (Auth::user()->role_id == '2') {
            return redirect('student/home');
        } elseif (Auth::user()->role_id == '3') {
            return redirect('admin/curriculums');
        } elseif (Auth::user()->role_id == '4') {
            return redirect('district-management/users');
        }

        return redirect('/');
    }

    /**
     * Logout user and redirect based on role.
     */
    public function logout(): RedirectResponse
    {
        if (Auth::user()->role_id == 3) {
            Auth::logout();
            Session::flush();
            return redirect('admin-panel');
        } else {
            $role_id = Auth::user()->role_id;
            $redirect_url = 'login/' . $role_id;

            Auth::logout();
            Session::flush();
            return redirect($redirect_url);
        }
    }

    /**
     * Verify signed URL email verification link.
     */
    public function verifyEmail(Request $request): RedirectResponse
    {
        if (!$request->hasValidSignature()) {
            $message = 'Now,This link has been expired or not valid!!';
            return redirect('signup/' . $request->role_id)->with(['message' => $message]);
        }
        if (isset($request->id)) {
            $user = User::where('id', $request->id)->first();
            if ($user->email_verified == 'no') {
                $user->email_verified = 'yes';
                $user->email_verified_at = date('Y-m-d H:i:s');
                $user->status = 'active';
                $user->save();
                $message = "Your Email is verified. Now, you can login.";
            } else {
                $message = "Your Email is already verified. You can now login.";
            }
        } else {
            return redirect('login/' . $request->role_id)->with('message', "Sorry your email cannot be identified.");
        }
        return redirect('login/' . $request->role_id)->with(['message' => $message]);
    }

    /**
     * Verify OTP for account verification or forgot-password flow.
     */
    public function verifyOtp(VerifyOtpRequest $request): RedirectResponse
    {
        if (isset($request->user_id) && $request->type == 'verify-otp') {
            $user = User::where('id', $request->user_id)->first();
            if ($user->email_verified == 'no') {
                $user->email_verified = 'yes';
                $user->email_verified_at = date('Y-m-d H:i:s');
                $user->status = 'active';
                $user->save();
                $message = "Your account is verified. Now, you can login.";
            } else {
                $message = "Your account already verified. You can now login.";
            }
            return redirect('login/' . $user->role_id)->with(['message' => $message]);
        } elseif (isset($request->user_id) && $request->type == 'forgot-password') {
            $user = User::where('id', $request->user_id)->first();
            $url = URL::temporarySignedRoute('reset-password', now()->addMinutes(5), ['id' => $user->id, 'role_id' => $user->role_id, 'action' => 'show']);
            return redirect()->to($url);
        }

        return redirect('/');
    }

    /**
     * Dispatch SendEmailJob for forgot-password email.
     */
    public function forgotPasswordMail(ForgotPasswordMailRequest $request): RedirectResponse|JsonResponse
    {
        $user = User::where('email', $request->email)->first();
        if ($user) {
            dispatch(new SendEmailJob($user, 'forgot-password'));
        }
        $message = "Please check your email for password reset";
        if ($request->type == 'forgot-password') {
            return redirect('forgot-password/' . $request->role_id)->with('message', $message);
        } else {
            return response()->json([
                'message' => 'Please check your email for password reset',
                'status' => true,
            ]);
        }
    }

    /**
     * Send Vonage SMS for forgot-password OTP flow.
     */
    public function forgotPasswordOtp(ForgotPasswordOtpRequest $request): RedirectResponse
    {
        $user = User::where('mobile_no', $request->country_code . $request->mobile_no)->first();
        $mobile_no = $request->country_code . $request->mobile_no;
        $vonage_response = $this->sendVonageSms($mobile_no);
        if (isset($vonage_response->status) && $vonage_response->status == 0) {
            $response = true;
            $code = $vonage_response->request_id;
        } else {
            $response = false;
        }

        if ($response) {
            $user->mobile_code = $code;
            $user->save();
            $resend_verification_link = '<a href="#" id="resend-verification-link" data-id="' . $user->id . '">Resend OTP</a>';
            $message = "A text has been sent to your phone with a verification code. " . $resend_verification_link;
            if ($request->type == 'forgot-password') {
                return redirect('verify-otp/' . $user->id . '?type=' . 'forgot-password')->with('message', $message);
            }
        } else {
            $message = 'Please provide valid mobile no. to send OTP.';
            return redirect('forgot-password/' . $request->role_id)->with('message', $message);
        }

        return redirect('/');
    }

    /**
     * Show reset-password view (if action=show with valid signature) or reset password (if action=reset).
     */
    public function resetPassword(ResetPasswordRequest $request): View|RedirectResponse
    {
        if ($request && $request->action == 'show') {
            if (!$request->hasValidSignature()) {
                $message = 'Now,This link has been expired or not valid!!';
                return redirect('login/' . $request->role_id)->with(['message' => $message]);
            } else {
                $user_id = $request->id;
                $role = $request->role_id;
                return view('auth.reset-password', compact('role', 'user_id'));
            }
        } elseif ($request && $request->action == 'reset') {
            $user = User::where('id', $request->user_id)->first();
            $user->password = bcrypt($request->password);
            $user->save();
            Auth::logout();
            Session::flush();
            $message = 'Your password has been reset successfully!!';
            return redirect('login/' . $request->role_id)->with(['message' => $message]);
        }

        return redirect('/');
    }

    /**
     * JSON endpoint. For teachers (role 1): resend Vonage OTP. For students (role 2): resend verification email.
     */
    public function resendVerificationLink(Request $request): JsonResponse
    {
        if (isset($request->user_id)) {
            $user = User::where('id', $request->user_id)->first();
            if ($user->role_id == 1) {
                if ($user->email_verified == 'no' && isset($request->type) && $request->type == 'verify-otp') {
                    $vonage_response = $this->sendVonageSms($user->mobile_no);
                    if (isset($vonage_response->status) && $vonage_response->status == 0) {
                        $response = true;
                        $code = $vonage_response->request_id;
                    } else {
                        $response = false;
                    }

                    if ($response && isset($vonage_response->status) && $vonage_response->status == 0) {
                        $user->mobile_code = $code;
                        $user->save();
                        return response()->json([
                            'message' => 'OTP send successfully!!',
                            'status' => true,
                        ]);
                    } elseif ($response == false && isset($vonage_response->status) && $vonage_response->status == 10) {
                        return response()->json([
                            'message' => 'New OTP will send after 5 minutes',
                            'status' => true,
                        ]);
                    } else {
                        return response()->json([
                            'message' => 'Somethig went wrong',
                            'status' => true,
                        ]);
                    }
                } elseif ($user->email_verified == 'yes' && isset($request->type) && $request->type == 'forgot-password') {
                    $vonage_response = $this->sendVonageSms($user->mobile_no);
                    if (isset($vonage_response->status) && $vonage_response->status == 0) {
                        $response = true;
                        $code = $vonage_response->request_id;
                    } else {
                        $response = false;
                    }

                    if ($response && isset($vonage_response->status) && $vonage_response->status == 0) {
                        $user->mobile_code = $code;
                        $user->save();
                        return response()->json([
                            'message' => 'OTP send successfully!!',
                            'status' => true,
                        ]);
                    } elseif ($response == false && isset($vonage_response->status) && $vonage_response->status == 10) {
                        return response()->json([
                            'message' => 'New OTP will send after 5 minutes',
                            'status' => true,
                        ]);
                    } else {
                        return response()->json([
                            'message' => 'Somethig went wrong',
                            'status' => true,
                        ]);
                    }
                } else {
                    return response()->json([
                        'message' => 'Your account is already verified!!',
                        'status' => false,
                    ]);
                }
            } else {
                if ($user->email_verified == 'no') {
                    $response = dispatch(new SendEmailJob($user, 'verify-email'));
                    if ($response) {
                        return response()->json([
                            'message' => 'Resend verification link send successfully!!',
                            'status' => true,
                        ]);
                    }
                } else {
                    return response()->json([
                        'message' => 'Your account is already verified!!',
                        'status' => false,
                    ]);
                }
            }
        }

        return response()->json([
            'message' => 'Something went wrong',
            'status' => false,
        ]);
    }

    /**
     * JSON endpoint. Returns true/false for email availability check.
     */
    public function checkEmailAvailability(Request $request): bool
    {
        if (isset($request->email)) {
            $is_email_exist = User::where('email', $request->email)->first();
            if ($is_email_exist && $request->type == 'register') {
                return false;
            } elseif (!$is_email_exist && $request->type == 'register') {
                return true;
            } elseif ($is_email_exist && $request->type == 'change-password') {
                return true;
            } elseif (!$is_email_exist && $request->type == 'change-password') {
                return false;
            }
        }

        return false;
    }

    /**
     * JSON endpoint. Look up School by referral_code, return DistrictSchool list.
     */
    public function getDistrictSchools(Request $request): JsonResponse
    {
        if (isset($request->district_code) && $request->district_code) {
            $district = School::where(['referral_code' => $request->district_code, 'status' => 'active'])->first();
            if (isset($district->id)) {
                $district_schools = DistrictSchool::where(['district_id' => $district->id, 'status' => 'active'])->get()->toArray();
                if (!empty($district_schools)) {
                    return response()->json([
                        'message' => 'District School get successfully.',
                        'data' => $district_schools,
                        'district_id' => $district->id,
                        'status' => true,
                    ]);
                } else {
                    return response()->json([
                        'message' => 'Schools not available for this referal code',
                        'data' => [],
                        'status' => false,
                    ]);
                }
            } else {
                return response()->json([
                    'message' => 'Referal code is not valid',
                    'status' => false,
                ]);
            }
        } else {
            return response()->json([
                'message' => 'Somethig went wrong',
                'status' => false,
            ]);
        }
    }

    /**
     * Call Vonage verify API to send SMS OTP.
     */
    private function sendVonageSms(string $mobileNo): mixed
    {
        try {
            $url = 'https://api.nexmo.com/verify/json?&api_key=' . env('VONAGE_API_KEY') . '&api_secret=' . env('VONAGE_API_SECRET') . '&number=' . $mobileNo . '&brand=VLK&workflow_id=6';
            $response = Http::get($url);
            $decode_response = json_decode($response);
            return $decode_response;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Admin password change on admin-panel.
     */
    public function changePasswordAdmin(Request $request): RedirectResponse
    {
        $admin = User::where('email', $request->email)->first();
        $admin->password = bcrypt($request->password);
        $admin->save();
        return redirect('/admin-panel')->with(['message' => 'Password changed successfully, now you can login']);
    }
}
