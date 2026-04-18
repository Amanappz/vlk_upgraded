<?php

namespace App\Http\Middleware;

use App\Models\TeacherSubscription;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifyTeacherRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::user()->role_id != '1') {
            return redirect('student/profile');
        }

        $current_date = date('Y-m-d');
        $date = strtotime($current_date);
        $subscription = TeacherSubscription::where('teacher_id', Auth::user()->id)->first();
        if (Auth::user()->role_id == '1' && Auth::user()->expired_at != null && $date > strtotime(Auth::user()->expired_at) && $subscription == null) {
            return redirect('teacher/subscription-plans');
        }

        return $next($request);
    }
}
