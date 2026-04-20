@extends('layouts.teacher')
@section('title', 'Subscription - VLK')
@section('teacher-content')
<section class="py-[2rem]">
    <div class="max-w-[1140px] mx-auto px-[15px]">
        <h1 style="font-size:28px;font-weight:700;color:#262626;margin-bottom:0.5rem;">Subscription Plans</h1>
        <p style="color:#666;margin-bottom:1.5rem;">Choose the plan that fits your classroom.</p>

        @if($is_district_user)
            <div class="bg-white rounded shadow p-[1.5rem] mb-[1.5rem]" style="border-left:4px solid #22C284;">
                <h3 style="font-size:18px;font-weight:700;">District Account</h3>
                <p style="color:#555;margin:0.5rem 0 0;">You're part of a district subscription — no individual payment required. Contact your district administrator for any plan changes.</p>
            </div>
        @endif

        @if($teacher_subscription)
            <div class="bg-white rounded shadow p-[1.5rem] mb-[1.5rem]" style="border-left:4px solid #22C284;">
                <h3 style="font-size:18px;font-weight:700;">Current Plan</h3>
                <div style="color:#555;margin-top:0.5rem;">
                    <div>Status: <span style="font-weight:700;color:#22C284;">{{ ucfirst($teacher_subscription->status ?? 'active') }}</span></div>
                    @if($teacher_subscription->expiry_date ?? null)
                        <div>Renews / Expires: {{ \Carbon\Carbon::parse($teacher_subscription->expiry_date)->format('F d, Y') }}</div>
                    @endif
                </div>
            </div>
        @endif

        @if(!empty($subscription_plans))
            <div class="grid md:grid-cols-3 gap-[1.5rem]">
                @foreach($subscription_plans as $plan)
                    <div class="bg-white rounded shadow p-[1.5rem]" style="border:2px solid {{ ($teacher_subscription && $teacher_subscription->plan_id == $plan['id']) ? '#22C284' : '#eee' }};">
                        <h3 style="font-size:22px;font-weight:700;color:#262626;">{{ $plan['name'] ?? 'Plan' }}</h3>
                        <div class="my-[1rem]">
                            <span style="font-size:36px;font-weight:800;color:#22C284;">${{ $plan['price'] ?? 0 }}</span>
                            <span style="color:#888;font-size:14px;">/ {{ $plan['interval'] ?? 'month' }}</span>
                        </div>
                        <div class="prose max-w-none mb-[1rem]" style="font-size:14px;color:#555;">
                            {!! html_entity_decode($plan['description'] ?? '') !!}
                        </div>
                        @if(!$is_district_user)
                            <a href="{{ url('teacher/payment/'.$plan['id']) }}" class="block text-center" style="background:#22C284;color:#fff;padding:10px;border-radius:4px;font-weight:700;text-decoration:none;">Subscribe (PayPal)</a>
                            <a href="{{ url('teacher/square_payment/'.$plan['id']) }}" class="block text-center mt-[8px]" style="background:#fff;color:#22C284;padding:10px;border-radius:4px;font-weight:700;text-decoration:none;border:1px solid #22C284;">Subscribe (Card)</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p style="color:#666;">No subscription plans are available right now.</p>
        @endif
    </div>
</section>
@endsection
