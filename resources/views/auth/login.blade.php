@extends('layouts.guest')
@section('title', 'Login - VLK')
@section('guest-content')

<div x-data="{
    email: '{{ old('email') }}',
    password: '',
    showPassword: false,
    role: '{{ $role }}',
    errors: { email: '', password: '' },
    resendLoading: false,
    resendMessage: '',
    resendError: '',

    validateEmail() {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!this.email) {
            this.errors.email = 'Email is required.';
        } else if (!re.test(this.email)) {
            this.errors.email = 'Please enter a valid email address.';
        } else {
            this.errors.email = '';
        }
    },

    validatePassword() {
        const re = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/;
        if (!this.password) {
            this.errors.password = 'Password is required.';
        } else if (!re.test(this.password)) {
            this.errors.password = 'Password must be 8+ characters with uppercase, lowercase, and a number.';
        } else {
            this.errors.password = '';
        }
    },

    async resendVerification(userId) {
        this.resendLoading = true;
        this.resendMessage = '';
        this.resendError = '';
        try {
            const res = await fetch('{{ url('resend-verification-link') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ user_id: userId })
            });
            const data = await res.json();
            if (this.role === '1') {
                window.location.replace('{{ url('verify-otp') }}/' + userId);
            } else {
                this.resendMessage = data.message || 'Verification email sent.';
                setTimeout(() => { this.resendMessage = ''; }, 5000);
            }
        } catch (e) {
            this.resendError = 'Failed to resend. Please try again.';
            setTimeout(() => { this.resendError = ''; }, 5000);
        } finally {
            this.resendLoading = false;
        }
    }
}">

    {{-- Flash Messages --}}
    @if(session()->has('message'))
        <div class="bg-[#d1ecf1] border border-[#bee5eb] text-[#0c5460] p-[.75rem] rounded-[.25rem] mb-[1rem] text-sm">
            {!! session('message') !!}
        </div>
    @endif

    <div x-show="resendMessage" x-cloak class="bg-[#d1ecf1] border border-[#bee5eb] text-[#0c5460] p-[.75rem] rounded-[.25rem] mb-[1rem] text-sm" x-text="resendMessage" style="display:none;"></div>
    <div x-show="resendError" x-cloak class="bg-[#d1ecf1] border border-[#bee5eb] text-[#0c5460] p-[.75rem] rounded-[.25rem] mb-[1rem] text-sm" x-text="resendError" style="display:none;"></div>

    {{-- Header: Login + Register link --}}
    <h3 class="text-[26px] font-bold text-[#262626]" style="font-family: 'Nanum Gothic', sans-serif;">Login
        <a href="{{ url('signup') }}/{{ $role }}" class="float-right text-[24px] font-semibold text-[#BBBBBB]" style="font-family: 'Nanum Gothic', sans-serif;">Register <img loading="lazy" src="{{ asset('assets/dist/img/right-arrow-circular-button.svg') }}" class="w-[25px] h-auto ml-[8px] inline"></a>
    </h3>

    {{-- Login Form --}}
    <form class="py-4" id="login-form" method="POST" action="{{ url('login-user') }}">
        @csrf
        <input type="hidden" name="role_id" value="{{ $role }}">

        {{-- Email --}}
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px]" style="font-family: 'Nanum Gothic', sans-serif;">Email</label>
        <div class="relative">
            <input
                type="text"
                id="email"
                name="email"
                x-model="email"
                @blur="validateEmail()"
                placeholder="Email"
                required
                autocomplete="email"
                autofocus
                value="{{ old('email') }}"
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-[300px] max-sm:w-full px-3 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
            {{-- Validation icons --}}
            <template x-if="email && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)">
                <i class="fa fa-check text-[#22C284] absolute" style="top: 40%; left: 54%;"></i>
            </template>
            <template x-if="email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)">
                <i class="fa fa-times text-[#dc3545] absolute" style="top: 40%; left: 55%;"></i>
            </template>
        </div>
        <p x-show="errors.email" x-text="errors.email" class="text-[#dc3545] text-[14px] mt-1"></p>
        @if($errors->has('email'))
            <div class="text-[#dc3545] text-[14px]">{!! $errors->first('email') !!}</div>
        @endif

        {{-- Password --}}
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px] mt-4" style="font-family: 'Nanum Gothic', sans-serif;">Password</label>
        <div class="relative">
            <input
                :type="showPassword ? 'text' : 'password'"
                id="password"
                name="password"
                x-model="password"
                @blur="validatePassword()"
                placeholder="Password"
                required
                autocomplete="current-password"
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-[300px] max-sm:w-full px-3 pr-10 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
            {{-- Validation icons --}}
            <template x-if="password && /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/.test(password)">
                <i class="fa fa-check text-[#22C284] absolute" style="top: 40%; left: 54%;"></i>
            </template>
            <template x-if="password && !/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/.test(password)">
                <i class="fa fa-times text-[#dc3545] absolute" style="top: 40%; left: 55%;"></i>
            </template>
        </div>
        <p x-show="errors.password" x-text="errors.password" class="text-[#dc3545] text-[14px] mt-1"></p>
        @if($errors->has('password'))
            <div class="text-[#dc3545] text-[14px]">{{ $errors->first('password') }}</div>
        @endif

        {{-- Referral Code (teachers only) --}}
        @if($role == 1)
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px] mt-4" style="font-family: 'Nanum Gothic', sans-serif;">Referral Code (IF APPLICABLE)</label>
        <div class="relative">
            <input
                type="text"
                name="referral_code"
                placeholder="Referral code"
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-[300px] max-sm:w-full px-3 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
        </div>
        @if($errors->has('referral_code'))
            <div class="text-[#dc3545] text-[14px]">{{ $errors->first('referral_code') }}</div>
        @endif
        @endif

        {{-- Submit & Forgot --}}
        <div class="flex items-center mt-4">
            <button type="submit" id="login-btn" class="bg-[#22C284] border-[#41AC6E] text-white px-[1rem] py-[.375rem] rounded-[.25rem] font-semibold text-sm" style="font-family: 'Nanum Gothic', sans-serif;">Submit</button>
            <a href="{{ url('forgot-password') }}/{{ $role }}" class="block ml-auto text-[#BBBBBB] text-[18px] font-semibold" style="font-family: 'Nanum Gothic', sans-serif;">Forgot Password ?</a>
        </div>
        <div class="flex items-center">
            <a href="{{ url('district-management') }}" class="block ml-auto text-[#BBBBBB] text-[18px] font-semibold" style="font-family: 'Nanum Gothic', sans-serif;">Login as District Management ?</a>
        </div>
        <div class="flex items-center">
            <a href="{{ env('SSO_LOGIN_URL_EDLINK') }}" class="block ml-auto text-[#BBBBBB] text-[18px] font-semibold" style="font-family: 'Nanum Gothic', sans-serif;">Login Via SSO ?</a>
        </div>
        <div class="flex items-center">
            <a href="{{ url('oauth/classlink') }}" class="block ml-auto text-[#BBBBBB] text-[18px] font-semibold" style="font-family: 'Nanum Gothic', sans-serif;">Login Via ClassLink ?</a>
        </div>
    </form>

    {{-- Or divider --}}
    <div class="text-center mt-4 relative">
        <span class="text-[#262626] text-[16px] font-normal relative inline-block" style="font-family: 'Nanum Gothic', sans-serif;">
            <span class="absolute top-1/2 right-full mr-[10px] w-[150px] h-px bg-[#BBBBBB]"></span>
            Or
            <span class="absolute top-1/2 left-full ml-[10px] w-[150px] h-px bg-[#BBBBBB]"></span>
        </span>
    </div>

    {{-- Social Login --}}
    <h3 class="mt-4 mb-3 text-[26px] font-bold text-[#262626]" style="font-family: 'Nanum Gothic', sans-serif;">Social Login</h3>
    <div class="flex items-center">
        <a href="{{ url('login/google') }}/{{ $role }}" class="mr-3">
            <img loading="lazy" src="{{ asset('assets/dist/img/google.svg') }}" class="w-[34px] h-[34px]" alt="Google">
        </a>
        <a href="{{ url('login/facebook') }}/{{ $role }}" class="mr-3">
            <img loading="lazy" src="{{ asset('assets/dist/img/facebook.svg') }}" class="w-[34px] h-[34px]" alt="Facebook">
        </a>
    </div>

</div>

@endsection
