@extends('layouts.student')
@section('title', 'My Profile - VLK')
@section('student-content')
<section class="py-[2rem]">
    <div class="max-w-[720px] mx-auto px-[15px]">
        <h1 style="font-size:28px;font-weight:700;color:#262626;margin-bottom:1rem;">My Profile</h1>

        @if(session('success'))
            <div style="background:#e8f7ee;color:#1e6a3a;padding:10px;border-radius:4px;margin-bottom:1rem;border:1px solid #22C284;">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded shadow p-[1.5rem]">
            <div class="flex items-center gap-[1rem] mb-[1.5rem]">
                @if(Auth::user()->profile_image)
                    <img loading="lazy" src="{{ asset('profile-images/'.Auth::user()->profile_image) }}" alt="" class="rounded-full" style="width:88px;height:88px;object-fit:cover;border:3px solid #22C284;">
                @else
                    <img loading="lazy" src="{{ asset('assets/dist/img/profile-pic-avatar.png') }}" alt="" class="rounded-full" style="width:88px;height:88px;">
                @endif
                <div>
                    <h2 style="font-weight:700;font-size:20px;margin:0;">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h2>
                    <p style="color:#666;font-size:13px;margin:4px 0 0;">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <form method="POST" action="{{ url('student/edit-profile') }}" enctype="multipart/form-data">
                @csrf
                <div class="grid sm:grid-cols-2 gap-[1rem]">
                    <div>
                        <label style="font-size:14px;font-weight:600;">First Name</label>
                        <input type="text" name="first_name" value="{{ Auth::user()->first_name }}" required class="w-full mt-[4px] p-[10px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                    </div>
                    <div>
                        <label style="font-size:14px;font-weight:600;">Last Name</label>
                        <input type="text" name="last_name" value="{{ Auth::user()->last_name }}" required class="w-full mt-[4px] p-[10px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                    </div>
                </div>
                <div class="mt-[1rem]">
                    <label style="font-size:14px;font-weight:600;">Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" {{ Auth::user()->user_type !== 'normal' ? 'readonly' : '' }} class="w-full mt-[4px] p-[10px] rounded" style="background:{{ Auth::user()->user_type !== 'normal' ? '#F2F2F2' : '#F1F9FF' }};border:1px solid {{ Auth::user()->user_type !== 'normal' ? '#ddd' : '#22C284' }};">
                </div>
                <div class="mt-[1rem]">
                    <label style="font-size:14px;font-weight:600;">Mobile (Optional)</label>
                    <input type="text" name="mobile_no" value="{{ Auth::user()->mobile_no }}" class="w-full mt-[4px] p-[10px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                </div>
                <div class="mt-[1rem]">
                    <label style="font-size:14px;font-weight:600;">Profile Image</label>
                    <input type="file" name="profile_image" accept="image/*" class="w-full mt-[4px] p-[8px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                </div>
                <button type="submit" class="mt-[1.25rem]" style="background:#22C284;color:#fff;padding:10px 28px;border-radius:4px;font-weight:700;border:0;cursor:pointer;">Save Changes</button>
            </form>
        </div>
    </div>
</section>
@endsection
