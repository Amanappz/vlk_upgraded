@extends('layouts.guest')
@section('title', 'Register - VLK')
@section('auth-image', 'register@2x.png')
@section('guest-content')

@php
    $first_name = $first_name ?? '';
    $last_name = $last_name ?? '';
    $email = $email ?? '';
@endphp

<div x-data="{
    role: '{{ $role }}',
    first_name: '{{ old('first_name', $first_name) }}',
    last_name: '{{ old('last_name', $last_name) }}',
    email: '{{ old('email', $email) }}',
    mobile_no: '{{ old('mobile_no') }}',
    country_code: '{{ old('country_code', '+1') }}',
    state: '{{ old('state') }}',
    password: '',
    confirm_password: '',
    referal_code: '{{ old('referal_code') }}',
    district_id: '{{ old('district_id') }}',
    district_school: '{{ old('district_school') }}',
    showPassword: false,
    showConfirmPassword: false,
    submitting: false,
    errors: {
        first_name: '',
        last_name: '',
        email: '',
        mobile_no: '',
        password: '',
        confirm_password: ''
    },
    emailAvailable: null,
    schools: [],
    schoolMessage: '',

    validateFirstName() {
        this.errors.first_name = this.first_name ? '' : 'First name is required.';
    },

    validateLastName() {
        this.errors.last_name = this.last_name ? '' : 'Last name is required.';
    },

    async validateEmail() {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!this.email) {
            this.errors.email = 'Email is required.';
            this.emailAvailable = null;
            return;
        }
        if (!re.test(this.email)) {
            this.errors.email = 'Please enter a valid email address.';
            this.emailAvailable = null;
            return;
        }
        this.errors.email = '';
        try {
            const res = await fetch('{{ url('check-email-availability') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: this.email, type: 'register' })
            });
            const data = await res.json();
            if (data === false) {
                this.emailAvailable = false;
                this.errors.email = 'This email is already registered. Please use another.';
            } else {
                this.emailAvailable = true;
                this.errors.email = '';
            }
        } catch (e) {
            this.errors.email = '';
        }
    },

    validateMobile() {
        const re = /^([0][1-9]\d{9}$|^[1-9]\d{3,14})$/;
        if (this.role === '1' && !this.mobile_no) {
            this.errors.mobile_no = 'Mobile number is required.';
        } else if (this.mobile_no && !re.test(this.mobile_no)) {
            this.errors.mobile_no = 'Please enter a valid phone number.';
        } else {
            this.errors.mobile_no = '';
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
        this.validateConfirmPassword();
    },

    validateConfirmPassword() {
        if (!this.confirm_password) {
            this.errors.confirm_password = 'Please confirm your password.';
        } else if (this.confirm_password !== this.password) {
            this.errors.confirm_password = 'Passwords do not match.';
        } else {
            this.errors.confirm_password = '';
        }
    },

    async lookupReferralCode() {
        if (this.referal_code.length < 6) {
            this.schools = [];
            this.district_id = '';
            this.schoolMessage = '';
            this.submitting = false;
            return;
        }
        this.submitting = true;
        try {
            const res = await fetch('{{ url('get-district-schools') }}?district_code=' + encodeURIComponent(this.referal_code), {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (data.status === true && data.data && data.data.length > 0) {
                this.schools = data.data;
                this.district_id = data.district_id;
                this.schoolMessage = '';
            } else {
                this.schools = [];
                this.district_id = '';
                this.referal_code = '';
                this.schoolMessage = data.message || 'Invalid referral code.';
                this.submitting = false;
            }
        } catch (e) {
            this.schoolMessage = 'Error looking up referral code.';
            this.submitting = false;
        }
    },

    onSchoolChange() {
        this.submitting = false;
    },

    onReferralInput() {
        if (this.referal_code.length > 0 && this.referal_code.length < 6) {
            this.submitting = true;
            this.schools = [];
            this.district_id = '';
        } else if (this.referal_code.length === 0) {
            this.submitting = false;
            this.schools = [];
            this.district_id = '';
        }
        if (this.referal_code.length >= 6) {
            this.lookupReferralCode();
        }
    },

    hasSocialPrefill() {
        return '{{ $first_name }}' !== '' || '{{ $last_name }}' !== '' || '{{ $email }}' !== '';
    }
}">

    {{-- Flash Messages --}}
    @if(session()->has('message'))
        <div class="bg-[#d1ecf1] border border-[#bee5eb] text-[#0c5460] p-[.75rem] rounded-[.25rem] mb-[1rem] text-sm">
            {!! session('message') !!}
        </div>
    @endif

    <template x-if="schoolMessage">
        <div class="bg-[#d1ecf1] border border-[#bee5eb] text-[#0c5460] p-[.75rem] rounded-[.25rem] mb-[1rem] text-sm" x-text="schoolMessage"></div>
    </template>

    {{-- Header: Register + Login link --}}
    <h3 class="text-[26px] font-bold text-[#262626]" style="font-family: 'Nanum Gothic', sans-serif;">Register
        <a href="{{ url('login') }}/{{ $role }}" class="float-right text-[24px] font-semibold text-[#BBBBBB]" style="font-family: 'Nanum Gothic', sans-serif;">Login <img loading="lazy" src="{{ asset('assets/dist/img/right-arrow-circular-button.svg') }}" class="w-[25px] h-auto ml-[8px] inline"></a>
    </h3>

    {{-- Register Form --}}
    <form class="py-4" id="register-form" method="POST" action="{{ url('register-user') }}" @submit="submitting = true">
        @csrf
        <input type="hidden" name="country_code" :value="country_code" id="country_code">
        <input type="hidden" name="role_id" value="{{ $role }}" id="role_id">
        <input type="hidden" name="district_id" :value="district_id" id="district_id">

        {{-- Name Row --}}
        <div class="flex flex-wrap -mx-2 mb-4">
            <div class="w-1/2 max-sm:w-full px-2 max-sm:mb-3">
                <label class="block text-[16px] font-semibold text-[#262626] mb-[12px]" style="font-family: 'Nanum Gothic', sans-serif;">First Name</label>
                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    x-model="first_name"
                    @blur="validateFirstName()"
                    placeholder="First Name"
                    required
                    class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-full px-3 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                    style="font-family: 'Nanum Gothic', sans-serif;"
                >
                <p x-show="errors.first_name" x-text="errors.first_name" class="text-[#dc3545] text-[14px] mt-1"></p>
                @if($errors->has('first_name'))
                    <div class="text-[#dc3545] text-[14px]">{{ $errors->first('first_name') }}</div>
                @endif
            </div>
            <div class="w-1/2 max-sm:w-full px-2">
                <label class="block text-[16px] font-semibold text-[#262626] mb-[12px]" style="font-family: 'Nanum Gothic', sans-serif;">Last Name</label>
                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    x-model="last_name"
                    @blur="validateLastName()"
                    placeholder="Last Name"
                    required
                    class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-full px-3 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                    style="font-family: 'Nanum Gothic', sans-serif;"
                >
                <p x-show="errors.last_name" x-text="errors.last_name" class="text-[#dc3545] text-[14px] mt-1"></p>
                @if($errors->has('last_name'))
                    <div class="text-[#dc3545] text-[14px]">{{ $errors->first('last_name') }}</div>
                @endif
            </div>
        </div>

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
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-[300px] max-sm:w-full px-3 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
            {{-- Validation icons --}}
            <template x-if="email && emailAvailable === true">
                <i class="fa fa-check text-[#22C284] absolute" style="top: 40%; left: 54%;"></i>
            </template>
            <template x-if="email && emailAvailable === false">
                <i class="fa fa-times text-[#dc3545] absolute" style="top: 40%; left: 55%;"></i>
            </template>
        </div>
        <p x-show="errors.email" x-text="errors.email" class="text-[#dc3545] text-[14px] mt-1"></p>
        @if($errors->has('email'))
            <div class="text-[#dc3545] text-[14px]">{{ $errors->first('email') }}</div>
        @endif

        {{-- Mobile (teachers only) --}}
        @if($role == 1)
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px] mt-4" style="font-family: 'Nanum Gothic', sans-serif;">Mobile no.</label>
        <div class="relative">
            <div class="flex gap-2">
                <select
                    @change="country_code = $event.target.value"
                    class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] w-24 px-2 text-sm text-[#262626] focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                    style="font-family: 'Nanum Gothic', sans-serif;"
                >
                    <option value="+1" selected>+1</option>
                    <option value="+44">+44</option>
                    <option value="+91">+91</option>
                    <option value="+61">+61</option>
                    <option value="+33">+33</option>
                    <option value="+49">+49</option>
                    <option value="+81">+81</option>
                    <option value="+86">+86</option>
                    <option value="+55">+55</option>
                    <option value="+52">+52</option>
                </select>
                <input
                    type="tel"
                    id="mobile_no"
                    name="mobile_no"
                    x-model="mobile_no"
                    @blur="validateMobile()"
                    placeholder="Mobile number"
                    required
                    class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] flex-1 px-3 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                    style="font-family: 'Nanum Gothic', sans-serif;"
                >
            </div>
        </div>
        <p x-show="errors.mobile_no" x-text="errors.mobile_no" class="text-[#dc3545] text-[14px] mt-1"></p>
        @if($errors->has('mobile_no'))
            <div class="text-[#dc3545] text-[14px]">{{ $errors->first('mobile_no') }}</div>
        @endif

        {{-- State --}}
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px] mt-4" style="font-family: 'Nanum Gothic', sans-serif;">State</label>
        <div class="relative">
            <select
                id="state"
                name="state"
                required
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] w-[300px] max-sm:w-full px-3 text-sm text-[#262626] focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
                <option value="" disabled selected>Select State</option>
                @foreach($states ?? [] as $state)
                    <option value="{{ $state['id'] }}" {{ old('state') == $state['id'] ? 'selected' : '' }}>{{ $state['name'] }}</option>
                @endforeach
            </select>
        </div>
        @if($errors->has('state'))
            <div class="text-[#dc3545] text-[14px]">{{ $errors->first('state') }}</div>
        @endif
        @endif

        {{-- Password --}}
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px] mt-4" style="font-family: 'Nanum Gothic', sans-serif;">Password</label>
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
        @if($errors->has('role_id'))
            <div class="text-[#dc3545] text-[14px]">{{ $errors->first('role_id') }}</div>
        @endif

        {{-- Confirm Password --}}
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px] mt-4" style="font-family: 'Nanum Gothic', sans-serif;">Confirm Password</label>
        <div class="relative inline-block">
            <input
                :type="showConfirmPassword ? 'text' : 'password'"
                id="confirm_password"
                name="confirm_password"
                x-model="confirm_password"
                @blur="validateConfirmPassword()"
                placeholder="Confirm password"
                required
                autocomplete="new-password"
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-[300px] max-sm:w-full px-3 pr-10 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
            <button
                type="button"
                @click="showConfirmPassword = !showConfirmPassword"
                class="absolute top-1/2 -translate-y-1/2 right-3 text-[#999] hover:text-[#666]"
                tabindex="-1"
            >
                <i class="fa" :class="showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
            </button>
        </div>
        <p x-show="errors.confirm_password" x-text="errors.confirm_password" class="text-[#dc3545] text-[14px] mt-1"></p>

        {{-- Referral Code (teachers only) --}}
        @if($role == 1)
        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px] mt-4" style="font-family: 'Nanum Gothic', sans-serif;">Referral Code (OPTIONAL)</label>
        <div class="relative">
            <input
                type="text"
                id="referal_code"
                name="referal_code"
                x-model="referal_code"
                @input="onReferralInput()"
                placeholder="Referral Code"
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-[300px] max-sm:w-full px-3 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
            {{-- Validation icons --}}
            <template x-if="referal_code && schools.length > 0">
                <i class="fa fa-check text-[#22C284] absolute" style="top: 40%; left: 54%;"></i>
            </template>
            <template x-if="referal_code && schools.length === 0 && referal_code.length >= 6">
                <i class="fa fa-times text-[#dc3545] absolute" style="top: 40%; left: 55%;"></i>
            </template>
        </div>
        @if($errors->has('referal_code'))
            <div class="text-[#dc3545] text-[14px]">{{ $errors->first('referal_code') }}</div>
        @endif

        {{-- District School Select --}}
        <div x-show="schools.length > 0" x-cloak class="mt-4">
            <label class="block text-[16px] font-semibold text-[#262626] mb-[12px]" style="font-family: 'Nanum Gothic', sans-serif;">Select School</label>
            <div class="relative">
                <select
                    name="district_school"
                    id="district-school"
                    @change="onSchoolChange()"
                    class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] w-[300px] max-sm:w-full px-3 text-sm text-[#262626] focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                    style="font-family: 'Nanum Gothic', sans-serif;"
                >
                    <option value="0" disabled selected>Select School</option>
                    <template x-for="school in schools" :key="school.id">
                        <option :value="school.id" x-text="school.name"></option>
                    </template>
                </select>
            </div>
        </div>
        @endif

        {{-- Submit + Social Login --}}
        <div class="flex flex-wrap items-center mt-4">
            <button
                type="submit"
                id="register-btn"
                :disabled="submitting"
                :class="submitting ? 'opacity-50 cursor-not-allowed' : ''"
                class="bg-[#22C284] border-[#41AC6E] text-white px-[1rem] py-[.375rem] rounded-[.25rem] font-semibold text-sm"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
                <span x-show="!submitting">Submit</span>
                <span x-show="submitting" x-cloak>Submit <i class="fa fa-spinner fa-spin ml-1"></i></span>
            </button>

            @if(empty($first_name) && empty($last_name) && empty($email))
            <div class="flex items-center ml-4 sm:ml-5 mt-0 max-sm:mt-3">
                <span class="text-[16px] text-[#262626]" style="font-family: 'Nanum Gothic', sans-serif;">Or</span>
                <h3 class="text-[20px] font-bold text-[#262626] ml-3 mb-0" style="font-family: 'Nanum Gothic', sans-serif;">Social Login</h3>
                <a href="{{ url('login/google') }}/{{ $role }}" class="ml-3">
                    <img loading="lazy" src="{{ asset('assets/dist/img/google.svg') }}" class="w-[34px] h-[34px]" alt="Google">
                </a>
                <a href="{{ url('login/facebook') }}/{{ $role }}" class="ml-3">
                    <img loading="lazy" src="{{ asset('assets/dist/img/facebook.svg') }}" class="w-[34px] h-[34px]" alt="Facebook">
                </a>
            </div>
            @endif
        </div>
    </form>

</div>

@endsection
