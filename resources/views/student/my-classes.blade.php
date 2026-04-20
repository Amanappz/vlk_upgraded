@extends('layouts.student')
@section('title', 'My Classes - VLK')
@section('student-content')
<section class="py-[2rem]">
    <div class="max-w-[1200px] mx-auto px-[15px]">
        <div class="flex items-center justify-between mb-[1.5rem] flex-wrap gap-[1rem]">
            <h1 style="font-size:28px;font-weight:700;color:#262626;margin:0;">My Classes</h1>
            <a href="{{ url('student/find-class') }}" style="background:#22C284;color:#fff;padding:10px 20px;border-radius:6px;font-weight:700;text-decoration:none;">+ Join a Class</a>
        </div>

        @if($myClasses->count())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-[1.25rem]">
                @foreach($myClasses as $sc)
                    @php $cls = $sc->class; @endphp
                    @if($cls)
                        <div class="bg-white rounded shadow p-[1.25rem]" style="border-left:4px solid #22C284;">
                            <h3 style="font-size:18px;font-weight:700;color:#262626;margin:0 0 4px;">{{ $cls->class_name ?? 'Class' }}</h3>
                            <p style="font-size:13px;color:#666;margin:0 0 8px;"><i class="fa fa-user-o" style="margin-right:4px;"></i>{{ $cls->teacher?->first_name }} {{ $cls->teacher?->last_name }}</p>
                            <p style="font-size:13px;color:#666;margin:0 0 12px;">Code: <code style="background:#F2F2F1;padding:2px 8px;border-radius:4px;font-weight:700;color:#22C284;">{{ $cls->class_code }}</code></p>

                            <button type="button"
                                    onclick="if(confirm('Leave this class?')){fetch('{{ url('student/leave-class') }}',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({class_id:{{ $cls->id }}})}).then(r=>r.json()).then(()=>location.reload())}"
                                    style="background:transparent;color:#c84a4a;border:1px solid #e5e5e5;padding:6px 12px;border-radius:4px;font-size:13px;cursor:pointer;">Leave Class</button>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="bg-white rounded shadow p-[3rem] text-center">
                <i class="fa fa-graduation-cap" style="font-size:48px;color:#ddd;"></i>
                <h3 class="mt-[1rem]" style="font-weight:700;">No classes yet</h3>
                <p style="color:#666;">Ask your teacher for a class code to join.</p>
                <a href="{{ url('student/find-class') }}" class="inline-block mt-[1rem]" style="background:#22C284;color:#fff;padding:10px 24px;border-radius:6px;font-weight:700;text-decoration:none;">Join a Class</a>
            </div>
        @endif
    </div>
</section>
@endsection
