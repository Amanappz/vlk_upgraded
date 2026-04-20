@extends('layouts.student')
@section('title', 'Join Class - VLK')
@section('student-content')
<section class="py-[2rem]">
    <div class="max-w-[640px] mx-auto px-[15px]">
        <div class="bg-white rounded shadow p-[2rem]">
            <h1 style="font-size:28px;font-weight:700;color:#262626;margin:0 0 0.5rem;">Join a Class</h1>
            <p style="color:#666;margin:0 0 1.5rem;">Enter the 7-character class code your teacher gave you.</p>

            <div x-data="{
                code: '',
                loading: false,
                klass: null,
                joined: false,
                error: '',
                async find(){
                    const code = this.code.trim().toUpperCase();
                    if(!code){ this.error='Please enter a class code.'; return; }
                    this.loading = true; this.error=''; this.klass=null;
                    try {
                        const res = await fetch('{{ url('student/find-class-ajax') }}?class_code=' + encodeURIComponent(code), { headers: { 'Accept':'application/json' } });
                        const json = await res.json();
                        if(json.status){ this.klass = json.class; this.joined = json.class_joined === 'yes'; }
                        else { this.error = 'No class found with that code.'; }
                    } catch(e){ this.error='Network error.'; }
                    this.loading = false;
                },
                async joinClass(){
                    if(!this.klass) return;
                    this.loading = true;
                    try {
                        const res = await fetch('{{ url('student/join-class-ajax') }}', {
                            method:'POST',
                            headers: { 'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
                            body: JSON.stringify({ class_id: this.klass.id })
                        });
                        const json = await res.json();
                        if(json.status){ window.location.href='{{ url('student/dashboard') }}'; }
                        else { this.error = json.message || 'Could not join class.'; }
                    } catch(e){ this.error='Network error.'; }
                    this.loading = false;
                }
            }">
                <div class="flex gap-[8px]">
                    <input type="text" x-model="code" @keyup.enter="find()" maxlength="10" placeholder="e.g. ABC1234"
                           class="flex-1 p-[12px] rounded" style="background:#F1F9FF;border:1px solid #22C284;font-size:18px;font-weight:700;letter-spacing:2px;text-transform:uppercase;">
                    <button type="button" @click="find()" :disabled="loading" style="background:#22C284;color:#fff;padding:12px 24px;border-radius:4px;font-weight:700;border:0;cursor:pointer;">
                        <span x-show="!loading">Find</span>
                        <span x-show="loading">...</span>
                    </button>
                </div>
                <div x-show="error" x-text="error" style="color:#c84a4a;margin-top:8px;font-size:14px;"></div>

                <div x-show="klass" x-transition class="mt-[1.5rem] p-[1.25rem] rounded" style="background:#F2F2F1;">
                    <h3 x-text="klass?.class_name" style="font-size:18px;font-weight:700;"></h3>
                    <p x-show="klass?.teacher" style="color:#666;font-size:14px;margin:4px 0;">
                        Teacher: <span x-text="klass?.teacher?.first_name + ' ' + klass?.teacher?.last_name"></span>
                    </p>
                    <button type="button" x-show="!joined" @click="joinClass()" :disabled="loading" class="mt-[0.5rem]" style="background:#22C284;color:#fff;padding:10px 24px;border-radius:4px;font-weight:700;border:0;cursor:pointer;">Join Class</button>
                    <p x-show="joined" style="color:#22C284;font-weight:700;margin-top:0.5rem;"><i class="fa fa-check-circle"></i> You're already in this class!</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
