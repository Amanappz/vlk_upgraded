@extends('layouts.guest')
@section('title', 'Forgot Password - VLK')
@section('guest-content')

<div x-data="{
    role: '{{ $role }}',
    email: '{{ old('email') }}',
    mobile_no: '',
    country_code: '+1',
    errors: { email: '', mobile_no: '' },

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

    validateMobile() {
        const re = /^([0][1-9]\d{9}$|^[1-9]\d{3,14})$/;
        if (!this.mobile_no) {
            this.errors.mobile_no = 'Mobile number is required.';
        } else if (!re.test(this.mobile_no)) {
            this.errors.mobile_no = 'Please enter a valid phone number.';
        } else {
            this.errors.mobile_no = '';
        }
    }
}">

    {{-- Flash Messages --}}
    @if(session()->has('message'))
        <div class="bg-[#d1ecf1] border border-[#bee5eb] text-[#0c5460] p-[.75rem] rounded-[.25rem] mb-[1rem] text-sm">
            {!! session('message') !!}
        </div>
    @endif

    {{-- Header: Forgot Password + Login link --}}
    <h3 class="text-[26px] font-bold text-[#262626]" style="font-family: 'Nanum Gothic', sans-serif;">Forgot Password
        <a href="{{ url('login') }}/{{ $role }}" class="float-right text-[24px] font-semibold text-[#BBBBBB]" style="font-family: 'Nanum Gothic', sans-serif;">Login <img loading="lazy" src="{{ asset('assets/dist/img/right-arrow-circular-button.svg') }}" class="w-[25px] h-auto ml-[8px] inline"></a>
    </h3>

    {{-- Student form: email-based reset --}}
    @if($role == 2)
    <form class="py-4" id="forgot-password-form" method="POST" action="{{ url('forgot-password-mail') }}">
        @csrf
        <input type="hidden" name="role_id" value="{{ $role }}">
        <input type="hidden" name="type" value="forgot-password">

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
        @if($errors->has('role_id'))
            <div class="text-[#dc3545] text-[14px]">{!! $errors->first('role_id') !!}</div>
        @endif

        <div class="flex items-center mt-4">
            <button type="submit" class="bg-[#22C284] border-[#41AC6E] text-white px-[1rem] py-[.375rem] rounded-[.25rem] font-semibold text-sm" style="font-family: 'Nanum Gothic', sans-serif;">Submit</button>
        </div>
    </form>
    @else
    {{-- Teacher form: OTP-based reset via mobile --}}
    <form class="py-4" id="forgot-password-form" method="POST" action="{{ url('forgot-password-otp') }}">
        @csrf
        <input type="hidden" name="role_id" value="{{ $role }}">
        <input type="hidden" name="type" value="forgot-password">
        <input type="hidden" name="country_code" :value="country_code" id="country_code">

        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px]" style="font-family: 'Nanum Gothic', sans-serif;">Mobile no.</label>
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

        <div class="flex items-center mt-4">
            <button type="submit" class="bg-[#22C284] border-[#41AC6E] text-white px-[1rem] py-[.375rem] rounded-[.25rem] font-semibold text-sm" style="font-family: 'Nanum Gothic', sans-serif;">Submit</button>
        </div>
    </form>
    @endif

</div>

@endsection
