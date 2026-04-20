@extends('layouts.guest')
@section('title', 'Reset Password - VLK')
@section('guest-content')

<div x-data="{
    password: '',
    password_confirmation: '',
    showPassword: false,
    showConfirmPassword: false,
    errors: { password: '', password_confirmation: '' },

    validatePassword() {
        const re = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/;
        if (!this.password) {
            this.errors.password = 'Password is required.';
        } else if (!re.test(this.password)) {
            this.errors.password = 'Password must be 8+ characters with uppercase, lowercase, and a number.';
        } else {
            this.errors.password = '';
        }
        this.validateConfirmPassword();
    },

    validateConfirmPassword() {
        if (!this.password_confirmation) {
            this.errors.password_confirmation = 'Please confirm your password.';
        } else if (this.password_confirmation !== this.password) {
            this.errors.password_confirmation = 'Passwords do not match.';
        } else {
            this.errors.password_confirmation = '';
        }
    }
}">

    {{-- Flash Messages --}}
    @if(session()->has('message'))
        <div class="bg-[#d1ecf1] border border-[#bee5eb] text-[#0c5460] p-[.75rem] rounded-[.25rem] mb-[1rem] text-sm">
            {!! session('message') !!}
        </div>
    @endif

    {{-- Header: Reset Password + Login link --}}
    <h3 class="text-[26px] font-bold text-[#262626]" style="font-family: 'Nanum Gothic', sans-serif;">Reset Password
        <a href="{{ url('login') }}/{{ $role }}" class="float-right text-[24px] font-semibold text-[#BBBBBB]" style="font-family: 'Nanum Gothic', sans-serif;">Login <img loading="lazy" src="{{ asset('assets/dist/img/right-arrow-circular-button.svg') }}" class="w-[25px] h-auto ml-[8px] inline"></a>
    </h3>

    {{-- Reset Form --}}
    <form class="py-4" id="reset-password-form" method="POST" action="{{ url('reset-password') }}">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user_id }}">
        <input type="hidden" name="role_id" value="{{ $role }}">
        <input type="hidden" name="action" value="reset">

        {{-- Password --}}
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px]" style="font-family: 'Nanum Gothic', sans-serif;">Password</label>
        <div class="relative inline-block">
            <input
                :type="showPassword ? 'text' : 'password'"
                id="password"
                name="password"
                x-model="password"
                @blur="validatePassword()"
                placeholder="Password"
                required
                autocomplete="new-password"
                autofocus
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
            <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute top-1/2 -translate-y-1/2 right-3 text-[#999] hover:text-[#666]"
                tabindex="-1"
            >
                <i class="fa" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
            </button>
        </div>
        <p x-show="errors.password" x-text="errors.password" class="text-[#dc3545] text-[14px] mt-1"></p>
        @if($errors->has('password'))
            <div class="text-[#dc3545] text-[14px]">{{ $errors->first('password') }}</div>
        @endif

        {{-- Confirm Password --}}
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px] mt-4" style="font-family: 'Nanum Gothic', sans-serif;">Confirm Password</label>
        <div class="relative inline-block">
            <input
                :type="showConfirmPassword ? 'text' : 'password'"
                id="confirm-password"
                name="password_confirmation"
                x-model="password_confirmation"
                @blur="validateConfirmPassword()"
                placeholder="Confirm Password"
                required
                autocomplete="new-password"
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-[300px] max-sm:w-full px-3 pr-10 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
            {{-- Validation icons --}}
            <template x-if="password_confirmation && password_confirmation === password">
                <i class="fa fa-check text-[#22C284] absolute" style="top: 40%; left: 54%;"></i>
            </template>
            <template x-if="password_confirmation && password_confirmation !== password">
                <i class="fa fa-times text-[#dc3545] absolute" style="top: 40%; left: 55%;"></i>
            </template>
            <button
                type="button"
                @click="showConfirmPassword = !showConfirmPassword"
                class="absolute top-1/2 -translate-y-1/2 right-3 text-[#999] hover:text-[#666]"
                tabindex="-1"
            >
                <i class="fa" :class="showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
            </button>
        </div>
        <p x-show="errors.password_confirmation" x-text="errors.password_confirmation" class="text-[#dc3545] text-[14px] mt-1"></p>
        @if($errors->has('password_confirmation'))
            <div class="text-[#dc3545] text-[14px]">{{ $errors->first('password_confirmation') }}</div>
        @endif

        {{-- Submit --}}
        <div class="flex items-center mt-4">
            <button type="submit" class="bg-[#22C284] border-[#41AC6E] text-white px-[1rem] py-[.375rem] rounded-[.25rem] font-semibold text-sm" style="font-family: 'Nanum Gothic', sans-serif;">Submit</button>
        </div>
    </form>

</div>

@endsection
