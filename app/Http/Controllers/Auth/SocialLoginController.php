<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    /**
     * Redirect to social provider for authentication.
     */
    public function socialLogin(string $social, string $roleId): RedirectResponse|\Symfony\Component\HttpFoundation\RedirectResponse
    {
        session(['role_id' => $roleId]);
        return Socialite::driver($social)->stateless()->redirect();
    }

    /**
     * Handle provider callback. If existing user: login and redirect by role.
     * If no user: show register view with pre-filled name/email.
     */
    public function handleProviderCallback(string $social): RedirectResponse|View
    {
        try {
            $social_user = Socialite::driver($social)->stateless()->user();
            $user = User::where('email', $social_user->getEmail())->where('deleted_at', null)->first();

            if ($user) {
                if ($user->role_id == '1' && $user->status == 'active') {
                    Auth::login($user, true);
                    return redirect('teacher/dashboard');
                } elseif ($user->role_id == '2' && $user->status == 'active') {
                    Auth::login($user, true);
                    return redirect('student/profile');
                } elseif ($user->status == 'inactive') {
                    $message = "Till now your account is not active";
                    return redirect('login/' . session('role_id'))->with('message', $message);
                }
            } else {
                $full_name_array = explode(" ", $social_user->getName());
                return view('auth.register', [
                    'first_name' => $full_name_array[0],
                    'last_name' => $full_name_array[1] ?? '',
                    'email' => $social_user->getEmail(),
                    'role' => session('role_id'),
                ]);
            }
        } catch (\Exception $e) {
            return redirect('login/' . session('role_id'));
        }

        return redirect('/');
    }
}
