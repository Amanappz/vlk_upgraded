@extends('layouts.app')
@section('title', 'Contact Us - Visual Learning Kids')
@section('content')
<div style="width:100%;overflow-x:hidden;font-family:'Nanum Gothic',sans-serif;color:#262626;">
<x-public-navbar />
<div style="height:90px;"></div>

<section class="py-[3rem] mt-[1rem]">
    <div class="container mx-auto px-[15px]" style="max-width:1200px;">
        <div class="grid md:grid-cols-[4fr_8fr] rounded overflow-hidden shadow" style="background:#fff;">
            <div style="background:#22C284;color:#fff;padding:2rem;">
                <h4 style="color:#fff;font-weight:700;">Address</h4>
                <div style="height:1px;width:60px;background:#fff;margin:8px 0 16px;"></div>
                <p style="margin:0 0 0.25rem;">Visual Learning Kids</p>
                <p style="margin:0 0 0.25rem;">VLK Corporate Offices</p>
                <p style="margin:0 0 1.25rem;">Miami, Florida 33176</p>

                <h4 style="color:#fff;font-weight:700;">Contact</h4>
                <div style="height:1px;width:60px;background:#fff;margin:8px 0 16px;"></div>
                <a href="mailto:Contact@visuallearningkids.com" style="color:#fff;text-decoration:underline;">Contact@visuallearningkids.com</a>
            </div>

            <div class="p-[2rem]">
                @if(session('message'))
                    <div style="background:#e8f4ff;color:#0b5394;padding:10px;border-radius:4px;margin-bottom:1rem;">{{ session('message') }}</div>
                @endif
                <h3 style="font-weight:700;font-size:24px;margin-bottom:4px;">Contact Us</h3>
                <div style="height:1px;width:60px;background:#22C284;margin-bottom:1rem;"></div>

                <form method="POST" action="{{ url('contact-us-mail') }}">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-[1rem]">
                        <div>
                            <label style="font-size:14px;font-weight:600;">First Name *</label>
                            <input type="text" name="first_name" required value="{{ old('first_name') }}" class="w-full mt-[4px] p-[10px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                            @error('first_name')<div style="color:#c00;font-size:12px;">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label style="font-size:14px;font-weight:600;">Last Name *</label>
                            <input type="text" name="last_name" required value="{{ old('last_name') }}" class="w-full mt-[4px] p-[10px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                            @error('last_name')<div style="color:#c00;font-size:12px;">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-[1rem]">
                        <label style="font-size:14px;font-weight:600;">Email *</label>
                        <input type="email" name="email" required value="{{ old('email') }}" class="w-full mt-[4px] p-[10px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                        @error('email')<div style="color:#c00;font-size:12px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="mt-[1rem]">
                        <label style="font-size:14px;font-weight:600;">Subject</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" class="w-full mt-[4px] p-[10px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                    </div>
                    <div class="mt-[1rem]">
                        <label style="font-size:14px;font-weight:600;">Message *</label>
                        <textarea name="message" rows="6" required class="w-full mt-[4px] p-[10px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">{{ old('message') }}</textarea>
                        @error('message')<div style="color:#c00;font-size:12px;">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="mt-[1rem]" style="background:#22C284;color:#fff;padding:10px 28px;border-radius:4px;font-weight:700;border:0;cursor:pointer;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<x-public-footer />
</div>
@endsection
