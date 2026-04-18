@extends('layouts.guest')
@section('title', 'Add Referral Code - VLK')
@section('guest-content')

<div x-data="{
    referal_code: '',
    district_id: '',
    schools: [],
    schoolMessage: '',
    submitDisabled: false,

    async lookupReferralCode() {
        if (this.referal_code.length < 6) {
            this.schools = [];
            this.district_id = '';
            this.schoolMessage = '';
            this.submitDisabled = false;
            return;
        }
        this.submitDisabled = true;
        try {
            const res = await fetch('{{ url('get-district-schoolss') }}?district_code=' + encodeURIComponent(this.referal_code), {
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
                this.submitDisabled = false;
            }
        } catch (e) {
            this.schoolMessage = 'Error looking up referral code.';
            this.submitDisabled = false;
        }
    },

    onSchoolChange() {
        this.submitDisabled = false;
    },

    onReferralInput() {
        if (this.referal_code.length > 0) {
            this.submitDisabled = true;
        } else {
            this.submitDisabled = false;
            this.schools = [];
            this.district_id = '';
        }
        if (this.referal_code.length >= 6) {
            this.lookupReferralCode();
        }
    }
}">

    {{-- Flash Messages --}}
    @if(session()->has('message'))
        <div class="bg-[#d1ecf1] border border-[#bee5eb] text-[#0c5460] p-[.75rem] rounded-[.25rem] mb-[1rem] text-sm">
            {!! session('message') !!}
        </div>
    @endif

    <div x-show="schoolMessage" x-cloak class="bg-[#d1ecf1] border border-[#bee5eb] text-[#0c5460] p-[.75rem] rounded-[.25rem] mb-[1rem] text-sm" x-text="schoolMessage" style="display:none;"></div>

    {{-- Header --}}
    <h3 class="text-[26px] font-bold text-[#262626]" style="font-family: 'Nanum Gothic', sans-serif;">Add Referal Code</h3>

    {{-- Referral Code Form --}}
    <form class="py-4" id="add-referal-code-form" method="POST" action="{{ url('add-referal-code') }}">
        @csrf
        <input type="hidden" name="district_id" :value="district_id" id="district_id">

        <label class="block text-[16px] font-semibold text-[#262626] mb-[12px]" style="font-family: 'Nanum Gothic', sans-serif;">Referal Code</label>
        <div class="relative">
            <input
                type="text"
                id="referal_code"
                name="referal_code"
                x-model="referal_code"
                @input="onReferralInput()"
                placeholder="Referral Code"
                required
                autofocus
                class="bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-[.85rem] relative w-[300px] max-sm:w-full px-3 text-sm text-[#262626] placeholder:text-[#bfbfbf] placeholder:font-normal focus:outline-none focus:ring-1 focus:ring-[#22C284]"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
        </div>
        @if($errors->has('referal_code'))
            <div class="text-[#dc3545] text-[14px]">{!! $errors->first('referal_code') !!}</div>
        @endif

        {{-- District School Select --}}
        <div x-show="schools.length > 0" x-cloak class="mt-4">
            <label class="block text-[16px] font-semibold text-[#262626] mb-[12px]" style="font-family: 'Nanum Gothic', sans-serif;">Select School</label>
            <div class="relative">
                <select
                    name="district_school"
                    id="district-school"
                    @change="onSchoolChange()"
                    required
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

        {{-- Submit --}}
        <div class="flex items-center mt-4">
            <button
                type="submit"
                id="submit-btn"
                :disabled="submitDisabled"
                :class="submitDisabled ? 'opacity-50 cursor-not-allowed' : ''"
                class="bg-[#22C284] border-[#41AC6E] text-white px-[1rem] py-[.375rem] rounded-[.25rem] font-semibold text-sm"
                style="font-family: 'Nanum Gothic', sans-serif;"
            >
                Submit
            </button>
        </div>
    </form>

</div>

@endsection
