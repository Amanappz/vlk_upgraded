<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SsoController extends Controller
{
    /**
     * Clever OAuth flow: lookup/create user with sso_id, district_id. Default role 2 (student).
     */
    public function cleverSsoLogin(Request $request): RedirectResponse
    {
        $client = new \GuzzleHttp\Client();

        try {
            $access_token = $client->request('POST', 'https://clever.com/oauth/tokens', [
                'body' => '{"code":"' . $request->code . '","grant_type":"authorization_code","redirect_uri":"' . env('SSO_REDIRECT_URL') . '"}',
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode(env('SSO_CLIENT_ID') . ":" . env('SSO_CLIENT_SECRET')),
                    'accept' => 'application/json',
                    'content-type' => 'application/json',
                ],
            ]);

            $decode_access_token = json_decode($access_token->getBody());

            $me_response = $client->request('GET', 'https://api.clever.com/v3.0/me', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $decode_access_token->access_token,
                    'accept' => 'application/json',
                    'content-type' => 'application/json',
                ],
            ]);

            $decode_me_response = json_decode($me_response->getBody());

            $user_response = $client->request('GET', 'https://api.clever.com/v3.0/users/' . $decode_me_response->data->id, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $decode_access_token->access_token,
                    'accept' => 'application/json',
                    'content-type' => 'application/json',
                ],
            ]);

            $decode_user = json_decode($user_response->getBody());

            $user_details = User::where('sso_id', $decode_user->data->id)->where('district_id', $decode_user->data->district)->where('deleted_at', null)->first();
            if ($user_details) {
                Auth::login($user_details, true);
                return redirect('student/profile');
            } else {
                $user_exist = null;
                if (isset($decode_user->data->email)) {
                    $user_exist = User::where('email', $decode_user->data->email)->first();
                }
                if ($user_exist != null) {
                    return redirect('login/' . $user_exist->role_id)->with('message', 'Somethig went wrong,please try again.');
                } else {
                    $user = new User();
                    $user->first_name = isset($decode_user->data->name->first) ? $decode_user->data->name->first : 'Test first name';
                    $user->last_name = isset($decode_user->data->name->last) ? $decode_user->data->name->last : 'Test last name';
                    $user->email = isset($decode_user->data->email) ? $decode_user->data->email : $decode_user->data->id . '@vlk.com';
                    $user->password = bcrypt('CleverSso@123');
                    $user->role_id = 2;
                    $user->email_verified = 'yes';
                    $user->email_verified_at = date('Y-m-d H:i:s');
                    $user->status = 'active';
                    $user->user_type = 'sso';
                    $user->sso_id = $decode_user->data->id;
                    $user->district_id = $decode_user->data->district;
                    $user->save();
                    Auth::login($user, true);
                    return redirect('student/profile');
                }
            }
        } catch (\Exception $e) {
            return redirect(env('DISTRICT_PORTAL_URL'));
        }
    }

    /**
     * EdLink OAuth flow: lookup/create user with role from EdLink API.
     */
    public function edlinkSsoLogin(Request $request): RedirectResponse
    {
        $client = new \GuzzleHttp\Client();

        try {
            $access_token = $client->request('POST', 'https://ed.link/api/authentication/token', [
                'body' => '{"code":"' . $request->code . '","grant_type":"authorization_code","redirect_uri":"' . env('SSO_REDIRECT_URL_EDLINK') . '","client_id":"' . env('SSO_CLIENT_ID_EDLINK') . '","client_secret":"' . env('SSO_CLIENT_SECRET_EDLINK') . '"}',
                'headers' => [
                    'accept' => 'application/json',
                    'content-type' => 'application/json',
                ],
            ]);

            $decode_access_token = json_decode($access_token->getBody(), true);

            $me_response = $client->request('GET', 'https://ed.link/api/v2/my/profile', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $decode_access_token['$data']['access_token'],
                    'accept' => 'application/json',
                    'content-type' => 'application/json',
                ],
            ]);

            $decode_user = json_decode($me_response->getBody(), true);

            $user_details = User::where('sso_id', $decode_user['$data']['id'])->where('email', $decode_user['$data']['email'])->where('deleted_at', null)->first();
            if ($user_details) {
                Auth::login($user_details, true);
                if ($user_details->role_id == 1) {
                    return redirect('teacher/home');
                } elseif ($user_details->role_id == 2) {
                    return redirect('student/profile');
                }
            } else {
                if (!empty($decode_user) && !empty($decode_user['$data']) && $decode_user['$data']['email'] != null && isset($decode_user['$data']['roles'][0])) {
                    if ($decode_user['$data']['roles'][0] == 'teacher') {
                        $role_id = 1;
                    } elseif ($decode_user['$data']['roles'][0] == 'student') {
                        $role_id = 2;
                    }

                    $user = new User();
                    $user->first_name = isset($decode_user['$data']['first_name']) ? $decode_user['$data']['first_name'] : 'Test first name';
                    $user->last_name = isset($decode_user['$data']['last_name']) ? $decode_user['$data']['last_name'] : 'Test last name';
                    $user->email = $decode_user['$data']['email'];
                    $user->password = bcrypt('EdlinkSso@123');
                    $user->role_id = $role_id;
                    $user->email_verified = 'yes';
                    $user->email_verified_at = date('Y-m-d H:i:s');
                    $user->status = 'active';
                    $user->user_type = 'sso';
                    $user->sso_id = $decode_user['$data']['id'];
                    $user->save();
                    Auth::login($user, true);

                    if ($user->role_id == 1) {
                        return redirect('teacher/home');
                    } elseif ($user->role_id == 2) {
                        return redirect('student/profile');
                    }
                } else {
                    return redirect(env('SSO_LOGIN_URL_EDLINK'));
                }
            }
        } catch (\Exception $e) {
            return redirect(env('SSO_LOGIN_URL_EDLINK'));
        }

        return redirect('/');
    }

    /**
     * Redirect to ClassLink OAuth URL.
     */
    public function classlinkSsoLogin(Request $request): RedirectResponse
    {
        $redirectUri = urlencode(config('services.classlink.redirect'));
        $url = 'https://launchpad.classlink.com/oauth2/v2/auth?response_type=code&client_id=' . config('services.classlink.client_id') . '&redirect_uri=' . $redirectUri . '&scope=profile';
        return redirect()->away($url);
    }

    /**
     * ClassLink OAuth callback: lookup/create user with ClassLink role mapping.
     */
    public function handleClasslinkCallback(Request $request): RedirectResponse
    {
        $client = new \GuzzleHttp\Client();

        try {
            $token_response = $client->request('POST', 'https://launchpad.classlink.com/oauth2/v2/token', [
                'form_params' => [
                    'code' => $request->code,
                    'client_id' => config('services.classlink.client_id'),
                    'client_secret' => config('services.classlink.client_secret'),
                    'grant_type' => 'authorization_code',
                ],
            ]);

            $token_data = json_decode($token_response->getBody()->getContents(), true);
            $access_token = $token_data['access_token'];

            $user_info_response = $client->request('GET', 'https://nodeapi.classlink.com/v2/my/info', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $access_token,
                ],
            ]);

            $user_data = json_decode($user_info_response->getBody()->getContents(), true);

            $user = User::where('sso_id', $user_data['UserId'])->orWhere('email', $user_data['Email'])->first();

            if ($user) {
                if ($user->role_id != 1 && $user->role_id != 2) {
                    return redirect('/')->with('error', 'You are not authorized to log in via ClassLink.');
                }
                Auth::login($user, true);
                if ($user->role_id == 1) {
                    return redirect('teacher/home');
                } elseif ($user->role_id == 2) {
                    return redirect('student/profile');
                }
            } else {
                $role_id = 2; // default to student
                if (isset($user_data['Role']) && $user_data['Role'] == 'Teacher') {
                    $role_id = 1;
                }

                $newUser = new User();
                $newUser->first_name = $user_data['FirstName'];
                $newUser->last_name = $user_data['LastName'];
                $newUser->email = $user_data['Email'];
                $newUser->password = bcrypt(Str::random(16));
                $newUser->role_id = $role_id;
                $newUser->email_verified = 'yes';
                $newUser->email_verified_at = now();
                $newUser->status = 'active';
                $newUser->user_type = 'sso';
                $newUser->sso_id = $user_data['UserId'];
                $newUser->sso_type = 'classlink';
                $newUser->save();

                Auth::login($newUser, true);
                if ($newUser->role_id == 1) {
                    return redirect('teacher/home');
                } elseif ($newUser->role_id == 2) {
                    return redirect('student/profile');
                }
            }
        } catch (\Exception $e) {
            Log::error('ClassLink SSO Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());
            return redirect('/')->with('error', 'ClassLink SSO failed. Please try again.');
        }

        return redirect('/');
    }
}
