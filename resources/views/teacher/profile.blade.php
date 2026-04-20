@extends('layouts.teacher')
@section('title', 'My Profile - VLK')
@section('teacher-content')

<section class="py-[2rem]">
    <div class="max-w-[1140px] mx-auto px-[15px]">
        <h1 style="font-size:28px;font-weight:700;color:#262626;margin-bottom:1rem;">My Profile</h1>

        @if(session('success'))
            <div style="background:#e8f7ee;color:#1e6a3a;padding:10px;border-radius:4px;margin-bottom:1rem;border:1px solid #22C284;">{{ session('success') }}</div>
        @endif

        <div class="grid md:grid-cols-3 gap-[1.5rem]">
            <div class="md:col-span-1">
                <div class="bg-white rounded shadow p-[1.5rem] text-center">
                    @if(Auth::user()->profile_image)
                        <img loading="lazy" src="{{ asset('profile-images/'.Auth::user()->profile_image) }}" alt="" class="rounded-full mx-auto" style="width:140px;height:140px;object-fit:cover;border:4px solid #22C284;">
                    @else
                        <img loading="lazy" src="{{ asset('assets/dist/img/profile-pic-avatar.png') }}" alt="" class="rounded-full mx-auto" style="width:140px;height:140px;">
                    @endif
                    <h3 class="mt-[1rem]" style="font-weight:700;font-size:20px;">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h3>
                    <p style="color:#666;font-size:14px;">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <div class="md:col-span-2">
                <div class="bg-white rounded shadow p-[1.5rem]">
                    <h2 style="font-size:20px;font-weight:700;margin-bottom:1rem;">Edit Profile</h2>

                    <form method="POST" action="{{ url('edit-profile') }}" enctype="multipart/form-data">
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
                            <input type="email" name="email" value="{{ Auth::user()->email }}" readonly class="w-full mt-[4px] p-[10px] rounded" style="background:#F2F2F2;border:1px solid #ddd;">
                        </div>
                        <div class="mt-[1rem]">
                            <label style="font-size:14px;font-weight:600;">Profile Image</label>
                            <input type="file" name="profile_image" accept="image/*" class="w-full mt-[4px] p-[8px] rounded" style="background:#F1F9FF;border:1px solid #22C284;">
                        </div>
                        <button type="submit" class="mt-[1.25rem]" style="background:#22C284;color:#fff;padding:10px 28px;border-radius:4px;font-weight:700;border:0;cursor:pointer;">Save Changes</button>
                    </form>
                </div>

                @if(!empty($grades) && !empty($subjects))
                <div class="bg-white rounded shadow p-[1.5rem] mt-[1.5rem]">
                    <h2 style="font-size:20px;font-weight:700;margin-bottom:1rem;">Grades & Subjects</h2>
                    <form method="POST" action="{{ url('edit-grades-subjects') }}">
                        @csrf
                        <div class="mb-[1rem]">
                            <div style="font-size:14px;font-weight:600;margin-bottom:0.5rem;">Grades</div>
                            <div class="flex flex-wrap gap-[8px]">
                                @foreach($grades as $g)
                                    <label class="flex items-center gap-[4px] px-[10px] py-[6px] rounded border cursor-pointer" style="border:1px solid #ddd;">
                                        <input type="checkbox" name="grades[]" value="{{ $g['id'] }}" {{ in_array($g['id'], $teacher_grades_id ?? []) ? 'checked' : '' }}>
                                        <span style="font-size:13px;">{{ $g['name'] ?? $g['grade_name'] ?? 'Grade '.$g['id'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-[1rem]">
                            <div style="font-size:14px;font-weight:600;margin-bottom:0.5rem;">Subjects</div>
                            <div class="flex flex-wrap gap-[8px]">
                                @foreach($subjects as $s)
                                    <label class="flex items-center gap-[4px] px-[10px] py-[6px] rounded border cursor-pointer" style="border:1px solid #ddd;">
                                        <input type="checkbox" name="subjects[]" value="{{ $s['id'] }}" {{ in_array($s['id'], $teacher_subjects_id ?? []) ? 'checked' : '' }}>
                                        <span style="font-size:13px;">{{ $s['name'] ?? $s['subject_name'] ?? 'Subject '.$s['id'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <button type="submit" style="background:#22C284;color:#fff;padding:10px 28px;border-radius:4px;font-weight:700;border:0;cursor:pointer;">Update Grades & Subjects</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
