@extends('layouts.guest')
@section('title', 'Verify OTP - VLK')
@section('guest-content')

<div x-data="{
    otp: '',
    resendLoading: false,
    resendMessage: '',
    resendError: '',

    async resendOtp() {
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
                body: JSON.stringify({
                    user_id: '{{ $role }}',
                    type: '{{ $type }}'
                })
            });
            const data = await res.json();
            this.resendMessage = data.message || 'OTP has been resent.';
            setTimeout(() => { this.resendMessage = ''; }, 5000);
        } catch (e) {
            this.resendError = 'Failed to resend OTP. Please try again.';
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

    {{-- Header --}}
    <h3 class="text-[26px] font-bold text-[#262626]" style="font-family: 'Nanum Gothic', sans-serif;">Verify OTP</h3>

    {{-- OTP Form --}}
    <form class="py-4" id="verify-otp-form" method="POST" action="{{ url('verify-otp') }}">
        @csrf
        <input type="hidden" name="user_id" value="{{ $role }}">
        <input type="hidden" name="type" value="{{ $type }}">

        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px]" style="font-family: 'Nanum Gothic', sans-serif;">OTP</label>
        <div class="relative">
            <input
                type="text"
                id="otp"
                name="otp"
                x-model="otp"
                placeholder="Enter otp"
                required
                autocomplete="one-time-code"
                autofocus
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-[300px] max-sm:w-full px-3 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
        </div>
        @if($errors->has('otp'))
            <div class="text-[#dc3545] text-[14px]">{!! $errors->first('otp') !!}</div>
        @endif

        <div class="flex items-center mt-4">
            <button type="submit" id="submit-btn" class="bg-[#22C284] border-[#41AC6E] text-white px-[1rem] py-[.375rem] rounded-[.25rem] font-semibold text-sm" style="font-family: 'Nanum Gothic', sans-serif;">Submit</button>

            @if(!session()->has('message') && !$errors->has('otp'))
                <button
                    type="button"
                    @click="resendOtp()"
                    :disabled="resendLoading"
                    class="block ml-auto text-[#BBBBBB] text-[18px] font-semibold disabled:opacity-50"
                    style="font-family: 'Nanum Gothic', sans-serif;"
                >
                    <span x-show="!resendLoading">Resend OTP ?</span>
                    <span x-show="resendLoading" x-cloak>Sending... <i class="fa fa-spinner fa-spin"></i></span>
                </button>
            @endif
        </div>
    </form>

</div>

@endsection
