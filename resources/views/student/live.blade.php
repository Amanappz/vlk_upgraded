@extends('layouts.student')
@section('title', 'Live Session - VLK')
@section('student-content')
<div x-data="liveMode()" x-init="init()" class="min-h-screen flex items-center justify-center" style="background:#0a0a0a;color:#fff;font-family:'Nanum Gothic',sans-serif;padding:20px;">
    <div class="w-full max-w-[720px]">
        <div class="text-center mb-[1.5rem]">
            <h1 style="font-size:24px;font-weight:700;margin:0;">Live Class</h1>
            <p style="color:#aaa;margin:4px 0 0;">
                <span x-show="state==='waiting'">Waiting for the teacher to push a question...</span>
                <span x-show="state==='ended'">Session has ended.</span>
                <span x-show="state==='answered'">Answer submitted. Waiting for next question...</span>
            </p>
        </div>

        {{-- Waiting state --}}
        <div x-show="state==='waiting' || state==='answered'" class="text-center py-[3rem]">
            <div class="inline-block w-[48px] h-[48px] border-[4px] border-[#22C284] border-t-transparent rounded-full animate-spin"></div>
        </div>

        {{-- Active question --}}
        <div x-show="state==='open'" class="rounded-[12px]" style="background:#fff;color:#262626;padding:28px;">
            <div class="prose max-w-none" style="font-size:20px;font-weight:600;line-height:1.4;margin-bottom:20px;" x-html="question && question.question"></div>

            <template x-if="question?.question_type === 'multiple_choice'">
                <div class="space-y-[12px]">
                    <template x-for="ans in (question?.answer || [])" :key="ans.id">
                        <button type="button"
                                @click="submit(ans)"
                                :disabled="submitting"
                                style="width:100%;min-height:56px;padding:14px 18px;border-radius:8px;text-align:left;font-size:16px;font-weight:600;cursor:pointer;border:2px solid #e5e5e5;background:#F8F9FB;color:#262626;">
                            <span x-html="ans.answer"></span>
                        </button>
                    </template>
                </div>
            </template>
        </div>

        {{-- Ended --}}
        <div x-show="state==='ended'" class="text-center">
            <div style="font-size:48px;">🏁</div>
            <a href="{{ url('student/dashboard') }}" class="inline-block mt-[1rem]" style="background:#22C284;color:#fff;padding:12px 24px;border-radius:6px;font-weight:700;text-decoration:none;">Back to Dashboard</a>
        </div>
    </div>
</div>

<script>
function liveMode(){
    return {
        classId: @json(request('class_id')),
        state: 'waiting',
        question: null,
        submitting: false,
        _lastQId: null,
        _poll: null,
        init(){
            this.poll();
            this._poll = setInterval(() => this.poll(), 2500);
        },
        async poll(){
            try {
                const res = await fetch(`{{ url('student/live-current') }}?class_id=${this.classId}`, { headers:{'Accept':'application/json'} });
                const json = await res.json();
                if (!json.status || json.state === 'ended') { this.state='ended'; clearInterval(this._poll); return; }
                if (json.state === 'closed') { this.state='answered'; this.question=null; return; }
                if (json.question && json.question.id !== this._lastQId) {
                    this._lastQId = json.question.id;
                    this.question = json.question;
                    this.state = 'open';
                }
            } catch(e) { /* noop */ }
        },
        async submit(ans){
            if (this.submitting) return;
            this.submitting = true;
            try {
                await fetch('{{ url('student/save-assignment-answer') }}', {
                    method:'POST',
                    headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                    body: JSON.stringify({
                        _token: '{{ csrf_token() }}',
                        question_id: this.question.id,
                        question_type: this.question.question_type,
                        answer_id: [ans.id],
                        answer_status: ans.is_correct ? '1' : '0',
                        class_id: this.classId,
                        assignment_id: this.question.assignment_id || null,
                        content_id: this.question.content_id,
                        video_id: this.question.video_id,
                        teacher_id: this.question.user_id
                    })
                });
                this.state = 'answered';
                this.question = null;
            } catch(e){ alert('Network error'); }
            this.submitting = false;
        }
    }
}
</script>
@endsection
