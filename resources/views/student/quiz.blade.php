@extends('layouts.student')
@section('title', 'Quiz Code - VLK')
@section('student-content')
<section class="py-[2rem]">
    <div class="max-w-[540px] mx-auto px-[15px]">
        <div class="bg-white rounded shadow p-[2rem]">
            <h1 style="font-size:28px;font-weight:700;margin:0 0 8px;">Enter Quiz Code</h1>
            <p style="color:#666;margin:0 0 1.5rem;">Your teacher shared a quiz code. Enter it below to start.</p>

            @if(session('error'))
                <div style="background:#fdecec;color:#912727;padding:10px;border-radius:4px;margin-bottom:1rem;border:1px solid #c84a4a;">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ url('student/quiz-code') }}">
                @csrf
                <label style="font-size:14px;font-weight:600;">Quiz Code</label>
                <input type="text" name="quiz_code" required maxlength="16" placeholder="XXXX-XXXX"
                       class="w-full mt-[4px] p-[12px] rounded" style="background:#F1F9FF;border:1px solid #22C284;font-size:20px;font-weight:700;letter-spacing:2px;text-transform:uppercase;text-align:center;">
                <button type="submit" class="w-full mt-[1rem]" style="background:#22C284;color:#fff;padding:14px;border-radius:6px;font-weight:700;border:0;cursor:pointer;font-size:16px;">Start Quiz</button>
            </form>
        </div>
    </div>
</section>
@endsection
