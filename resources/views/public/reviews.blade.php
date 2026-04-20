@extends('layouts.app')
@section('title', 'Reviews - Visual Learning Kids')
@section('content')
<div style="width:100%;overflow-x:hidden;font-family:'Nanum Gothic',sans-serif;color:#262626;">
<x-public-navbar />
<div style="height:90px;"></div>

<section class="py-[3rem] mt-[1rem]">
    <div class="container mx-auto px-[15px]" style="max-width:1200px;">
        <div class="grid md:grid-cols-2 gap-[2rem]">
            <div>
                <h2 style="color:#22C284;font-weight:700;font-size:28px;">Leave a Review</h2>
                <p style="color:#555;margin-bottom:1rem;">We'd love to hear about your experience!</p>

                @if(session('success'))
                    <div class="p-[12px] mb-[1rem] rounded" style="background:#e8f7ee;color:#1e6a3a;border:1px solid #22C284;">
                        <i class="fa fa-check-circle mr-[6px]"></i>{{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ url('reviews') }}">
                    @csrf
                    <div class="mb-[1rem]">
                        <label style="font-size:14px;font-weight:600;">Your Name *</label>
                        <input type="text" name="reviewer" required value="{{ old('reviewer') }}" class="w-full mt-[4px] p-[10px] rounded border" style="background:#F1F9FF;border:1px solid #22C284;">
                        @error('reviewer')<div style="color:#c00;font-size:12px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-[1rem]">
                        <label style="font-size:14px;font-weight:600;">Email *</label>
                        <input type="email" name="email" required value="{{ old('email') }}" class="w-full mt-[4px] p-[10px] rounded border" style="background:#F1F9FF;border:1px solid #22C284;">
                        @error('email')<div style="color:#c00;font-size:12px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-[1rem]">
                        <label style="font-size:14px;font-weight:600;">Profession (Optional)</label>
                        <input type="text" name="profession" value="{{ old('profession') }}" class="w-full mt-[4px] p-[10px] rounded border" style="background:#F1F9FF;border:1px solid #22C284;">
                    </div>
                    <div class="mb-[1rem]">
                        <label style="font-size:14px;font-weight:600;">Rating *</label>
                        <select name="ratings" required class="w-full mt-[4px] p-[10px] rounded border" style="background:#F1F9FF;border:1px solid #22C284;">
                            <option value="">Select a rating</option>
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1">1 - Very Poor</option>
                        </select>
                        @error('ratings')<div style="color:#c00;font-size:12px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-[1rem]">
                        <label style="font-size:14px;font-weight:600;">Your Review *</label>
                        <textarea name="comment" rows="5" required class="w-full mt-[4px] p-[10px] rounded border" style="background:#F1F9FF;border:1px solid #22C284;">{{ old('comment') }}</textarea>
                        @error('comment')<div style="color:#c00;font-size:12px;">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" style="background:#22C284;color:#fff;padding:10px 24px;border-radius:4px;font-weight:700;border:0;cursor:pointer;">Submit Review</button>
                </form>
            </div>

            <div>
                <h2 style="color:#22C284;font-weight:700;font-size:28px;">What people say</h2>
                <div class="space-y-[1rem] mt-[1rem]">
                    @forelse($reviews as $r)
                        <div class="p-[1.25rem] rounded" style="background:#F2F2F1;box-shadow:0 0 12px 0 #00000022;">
                            <div class="flex items-center gap-[12px] mb-[8px]">
                                <div style="width:40px;height:40px;border-radius:50%;background:#22C284;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">{{ strtoupper(substr($r->reviewer,0,1)) }}</div>
                                <div>
                                    <div style="font-weight:700;">{{ $r->reviewer }}</div>
                                    @if($r->profession)<div style="font-size:12px;color:#666;">{{ $r->profession }}</div>@endif
                                </div>
                                <div class="ml-auto" style="color:#f5a623;">
                                    @for($i = 0; $i < (int)$r->ratings; $i++)<i class="fa fa-star"></i>@endfor
                                </div>
                            </div>
                            <p style="font-size:15px;color:#262626;margin:0;">{{ $r->comment }}</p>
                        </div>
                    @empty
                        <p style="color:#666;">No reviews yet. Be the first!</p>
                    @endforelse
                </div>
                <div class="mt-[1.5rem]">{{ $reviews->links() }}</div>
            </div>
        </div>
    </div>
</section>

<x-public-footer />
</div>
@endsection
