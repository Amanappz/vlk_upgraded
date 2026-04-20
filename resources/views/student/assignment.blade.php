@extends('layouts.student')
@section('title', $video_title.' - Assignment')
@section('student-content')
{{--
    STUDENT ASSIGNMENT PAGE — the core product.
    Design goals: distraction-free, touch-friendly, minimal, video-first.
    YouTube IFrame API with custom progress bar. Questions auto-pause at markers.
--}}
<script src="https://www.youtube.com/iframe_api"></script>

@php
    // Build minimal question data for JS.
    $questionsPayload = $questions->map(function ($q) {
        $correctIds = is_string($q->correct_answer_id)
            ? (json_decode($q->correct_answer_id, true) ?: [(int) $q->correct_answer_id])
            : (array) ($q->correct_answer_id ?? []);
        $answers = $q->answer->map(function ($a) use ($correctIds) {
            return [
                'id' => $a->id,
                'answer' => $a->answer,
                'is_correct' => in_array($a->id, $correctIds),
                'feedback' => $a->feedback ?? null,
            ];
        })->values()->all();
        return [
            'id'            => $q->id,
            'timing'        => (int) round($q->question_timing),
            'type'          => $q->question_type,
            'question'      => $q->question,
            'answers'       => $answers,
            'already_answered' => $q->answered_question ? [
                'answer_id' => json_decode($q->answered_question->answer_id, true),
                'open_end'  => $q->answered_question->open_end_answer,
                'status'    => $q->answered_question->answer_status,
            ] : null,
        ];
    })->values()->all();
@endphp

<div x-data="assignmentPlayer()" x-init="init()" class="min-h-screen" style="background:#0a0a0a;color:#fff;font-family:'Nanum Gothic',sans-serif;">
    {{-- Top bar: back button + title + progress --}}
    <header style="background:#111;padding:12px 16px;display:flex;align-items:center;gap:16px;border-bottom:1px solid #222;">
        <a href="{{ url('student/dashboard') }}" style="color:#fff;text-decoration:none;font-size:20px;padding:4px 10px;" title="Back to dashboard">&larr;</a>
        <h1 class="flex-1" style="font-size:15px;font-weight:700;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $video_title }}</h1>
        <div style="font-size:13px;color:#aaa;white-space:nowrap;">
            Q <span x-text="answeredCount">{{ $answered_count }}</span> / {{ $total_questions }}
        </div>
    </header>

    {{-- Video container --}}
    <div class="relative mx-auto" style="max-width:1280px;">
        <div class="relative" style="aspect-ratio:16/9;background:#000;">
            {{-- YouTube player (no UI) --}}
            <div id="yt-player" class="absolute inset-0 w-full h-full"></div>

            {{-- Invisible overlay captures clicks so students can't interact with YT UI --}}
            <div class="absolute inset-0 z-10"
                 @click="togglePlay()"
                 style="background:transparent;cursor:pointer;"></div>

            {{-- Question popup (absolute-centered card) --}}
            <div x-show="currentQuestion" x-transition.opacity class="absolute inset-0 z-30 flex items-center justify-center px-[16px]"
                 style="background:rgba(0,0,0,0.85);">
                <div class="w-full max-w-[720px] rounded-[12px]" style="background:#fff;color:#262626;padding:32px;box-shadow:0 10px 40px rgba(0,0,0,0.5);">
                    {{-- Question text --}}
                    <div class="prose max-w-none" style="font-size:20px;font-weight:600;line-height:1.4;margin-bottom:24px;"
                         x-html="currentQuestion && (currentQuestion.question || '')"></div>

                    {{-- Multiple-choice --}}
                    <template x-if="currentQuestion && currentQuestion.type === 'multiple_choice' && !feedback">
                        <div class="space-y-[12px]">
                            <template x-for="ans in (currentQuestion?.answers || [])" :key="ans.id">
                                <button type="button"
                                        @click="selectAnswer(ans)"
                                        :style="selectedAnswerId === ans.id ? 'background:#22C284;color:#fff;border-color:#22C284;' : 'background:#F8F9FB;color:#262626;border-color:#e5e5e5;'"
                                        style="width:100%;min-height:56px;padding:14px 18px;border-radius:8px;text-align:left;font-size:16px;font-weight:600;cursor:pointer;border:2px solid;display:flex;align-items:center;gap:12px;">
                                    <span style="width:28px;height:28px;border-radius:50%;background:#fff;color:#22C284;border:2px solid #22C284;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0;"
                                          x-text="ans.id === selectedAnswerId ? '✓' : ''"></span>
                                    <span x-html="ans.answer"></span>
                                </button>
                            </template>
                        </div>
                    </template>

                    {{-- Open-end --}}
                    <template x-if="currentQuestion && currentQuestion.type === 'open_end' && !feedback">
                        <div>
                            <textarea x-model="openEndText" rows="4"
                                      placeholder="Type your answer here..."
                                      style="width:100%;padding:14px;border-radius:8px;border:2px solid #e5e5e5;font-size:16px;font-family:inherit;resize:vertical;"></textarea>
                        </div>
                    </template>

                    {{-- Feedback panel --}}
                    <template x-if="feedback">
                        <div class="rounded-[8px] mt-[8px]" :style="feedback.correct ? 'background:#e8f7ee;color:#1e6a3a;' : 'background:#fdecec;color:#912727;'" style="padding:16px 18px;">
                            <div style="font-size:18px;font-weight:700;display:flex;align-items:center;gap:8px;">
                                <span x-text="feedback.correct ? '✓ Correct!' : '✗ Incorrect'"></span>
                            </div>
                            <div x-show="feedback.text" x-text="feedback.text" style="font-size:15px;margin-top:8px;"></div>
                        </div>
                    </template>

                    {{-- Buttons --}}
                    <div class="flex items-center justify-end gap-[10px] mt-[20px]">
                        <template x-if="!feedback">
                            <button type="button" @click="submitAnswer()"
                                    :disabled="(currentQuestion?.type === 'multiple_choice' && !selectedAnswerId) || (currentQuestion?.type === 'open_end' && !openEndText) || submitting"
                                    style="min-height:48px;padding:12px 28px;background:#22C284;color:#fff;border:0;border-radius:8px;font-weight:700;font-size:15px;cursor:pointer;opacity:1;"
                                    :style="((currentQuestion?.type === 'multiple_choice' && !selectedAnswerId) || (currentQuestion?.type === 'open_end' && !openEndText) || submitting) ? 'opacity:0.5;cursor:not-allowed;' : ''">
                                <span x-show="!submitting">Submit</span>
                                <span x-show="submitting">Saving...</span>
                            </button>
                        </template>
                        <template x-if="feedback">
                            <button type="button" @click="continueVideo()"
                                    style="min-height:48px;padding:12px 32px;background:#22C284;color:#fff;border:0;border-radius:8px;font-weight:700;font-size:15px;cursor:pointer;">
                                Continue &rarr;
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Completion screen --}}
            <div x-show="completed" x-transition.opacity class="absolute inset-0 z-40 flex items-center justify-center"
                 style="background:rgba(0,0,0,0.92);">
                <div class="text-center px-[16px] max-w-[520px] mx-auto">
                    <div style="font-size:64px;">🎉</div>
                    <h2 style="font-size:32px;font-weight:700;margin:8px 0;">Assignment complete!</h2>
                    <p style="font-size:16px;color:#bbb;margin:8px 0 24px;">Great job. Your answers have been saved.</p>
                    <a :href="'{{ url('student/results') }}/' + {{ $assignment_id }}"
                       style="display:inline-block;min-height:48px;padding:14px 32px;background:#22C284;color:#fff;border-radius:8px;font-weight:700;font-size:16px;text-decoration:none;">View Results</a>
                </div>
            </div>
        </div>

        {{-- Custom progress bar + controls --}}
        <div x-show="playerReady" style="background:#111;padding:12px 16px;">
            {{-- Slim progress bar --}}
            <div class="relative" style="height:22px;padding:9px 0;cursor:pointer;"
                 @click="seekToClick($event)"
                 x-ref="progressBar">
                <div style="height:4px;background:#333;border-radius:2px;width:100%;position:absolute;top:9px;left:0;"></div>
                <div style="height:4px;background:#22C284;border-radius:2px;position:absolute;top:9px;left:0;pointer-events:none;"
                     :style="`width:${progressPercent}%;`"></div>
                {{-- Markers --}}
                <template x-for="q in questions" :key="q.id">
                    <div style="position:absolute;top:5px;width:12px;height:12px;border-radius:50%;background:#F5A623;border:2px solid #fff;transform:translateX(-50%);pointer-events:none;"
                         :style="`left:${(q.timing / duration) * 100}%;`"></div>
                </template>
                {{-- Scrubber --}}
                <div style="position:absolute;top:3px;width:16px;height:16px;border-radius:50%;background:#22C284;border:3px solid #fff;transform:translateX(-50%);pointer-events:none;box-shadow:0 2px 6px rgba(0,0,0,0.4);"
                     :style="`left:${progressPercent}%;`"></div>
            </div>

            {{-- Control row --}}
            <div class="flex items-center gap-[16px] mt-[8px]">
                <button type="button" @click="togglePlay()" style="background:transparent;border:0;color:#fff;cursor:pointer;font-size:22px;min-width:44px;min-height:44px;">
                    <span x-show="!playing">▶</span>
                    <span x-show="playing">❚❚</span>
                </button>
                <div style="font-size:13px;color:#bbb;font-variant-numeric:tabular-nums;min-width:100px;">
                    <span x-text="formatTime(currentTime)"></span> / <span x-text="formatTime(duration)"></span>
                </div>
                <div class="flex-1"></div>
                <button type="button" @click="toggleMute()" style="background:transparent;border:0;color:#fff;cursor:pointer;font-size:18px;min-width:44px;min-height:44px;">
                    <span x-show="!muted">🔊</span>
                    <span x-show="muted">🔇</span>
                </button>
                <button type="button" @click="toggleFullscreen()" style="background:transparent;border:0;color:#fff;cursor:pointer;font-size:18px;min-width:44px;min-height:44px;">⛶</button>
            </div>
        </div>
    </div>
</div>

<script>
function assignmentPlayer(){
    return {
        // Data
        videoId: @json($video_id),
        assignmentId: @json((int) $assignment_id),
        contentId: @json((int) $content_id),
        teacherId: @json($teacher_id),
        classId: @json($class_id),
        questions: @json($questionsPayload),
        totalQuestions: {{ $total_questions }},
        answeredCount: {{ $answered_count }},
        preventSkipping: @json($prevent_skipping),
        turnOnCC: @json($turn_on_cc),

        // Runtime
        player: null,
        playerReady: false,
        playing: false,
        muted: false,
        duration: 1,
        currentTime: 0,
        progressPercent: 0,
        _ticker: null,
        _maxWatched: 0,
        _triggered: {},

        currentQuestion: null,
        selectedAnswerId: null,
        selectedAnswerIsCorrect: false,
        openEndText: '',
        feedback: null,
        submitting: false,
        completed: {{ $is_completed ? 'true' : 'false' }},

        init(){
            // Mark already-answered question IDs
            this.questions.forEach(q => { if(q.already_answered){ this._triggered[q.id] = true; } });

            const self = this;
            window.onYouTubeIframeAPIReady = () => self.createPlayer();
            // If API already loaded
            if (window.YT && window.YT.Player) { self.createPlayer(); }
        },
        createPlayer(){
            const self = this;
            this.player = new YT.Player('yt-player', {
                videoId: this.videoId,
                playerVars: {
                    controls: 0, disablekb: 1, modestbranding: 1, rel: 0, fs: 0, iv_load_policy: 3,
                    cc_load_policy: this.turnOnCC ? 1 : 0,
                    playsinline: 1
                },
                events: {
                    onReady(e){
                        self.playerReady = true;
                        self.duration = e.target.getDuration() || 1;
                        self._startTicker();
                    },
                    onStateChange(e){
                        if (e.data === YT.PlayerState.PLAYING) self.playing = true;
                        else if (e.data === YT.PlayerState.PAUSED || e.data === YT.PlayerState.ENDED) self.playing = false;
                        if (e.data === YT.PlayerState.ENDED) self.checkCompletion();
                    }
                }
            });
        },
        _startTicker(){
            const self = this;
            clearInterval(this._ticker);
            this._ticker = setInterval(() => {
                if (!self.playerReady || !self.player || !self.player.getCurrentTime) return;
                self.currentTime = self.player.getCurrentTime();
                if (self.currentTime > self._maxWatched) self._maxWatched = self.currentTime;
                self.progressPercent = Math.min(100, (self.currentTime / self.duration) * 100);
                self.checkTriggers();
            }, 250);
        },
        checkTriggers(){
            if (this.currentQuestion) return;
            for (const q of this.questions) {
                if (this._triggered[q.id]) continue;
                if (this.currentTime >= q.timing && this.currentTime < q.timing + 2) {
                    this._triggered[q.id] = true;
                    this.showQuestion(q);
                    break;
                }
            }
        },
        showQuestion(q){
            try { this.player.pauseVideo(); } catch(e){}
            this.currentQuestion = q;
            this.selectedAnswerId = null;
            this.openEndText = '';
            this.feedback = null;
        },
        selectAnswer(ans){
            this.selectedAnswerId = ans.id;
            this.selectedAnswerIsCorrect = !!ans.is_correct;
        },
        async submitAnswer(){
            if (this.submitting) return;
            this.submitting = true;
            const q = this.currentQuestion;
            const payload = {
                _token: '{{ csrf_token() }}',
                question_id: q.id,
                question_type: q.type,
                assignment_id: this.assignmentId,
                content_id: this.contentId,
                video_id: this.videoId,
                teacher_id: this.teacherId,
                class_id: this.classId
            };
            if (q.type === 'multiple_choice') {
                payload.answer_id = [this.selectedAnswerId];
                payload.answer_status = this.selectedAnswerIsCorrect ? '1' : '0';
            } else if (q.type === 'open_end') {
                payload.answer_open_end = this.openEndText;
                payload.answer_id_open_end = q.answers[0]?.id ?? null;
            }
            try {
                const res = await fetch('{{ url('student/save-assignment-answer') }}', {
                    method:'POST',
                    headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (data.status) {
                    this.answeredCount = data.answered;
                    // Compose feedback
                    if (q.type === 'multiple_choice') {
                        const chosen = q.answers.find(a => a.id === this.selectedAnswerId);
                        this.feedback = { correct: !!chosen?.is_correct, text: chosen?.feedback || '' };
                    } else {
                        this.feedback = { correct: true, text: 'Your answer has been saved.' };
                    }
                    if (data.completed) { setTimeout(()=> this.completed = true, 1500); }
                } else {
                    alert(data.message || 'Could not save. Try again.');
                }
            } catch(e){ alert('Network error. Please try again.'); }
            this.submitting = false;
        },
        continueVideo(){
            this.currentQuestion = null;
            this.feedback = null;
            if (!this.completed) { try { this.player.playVideo(); } catch(e){} }
        },
        checkCompletion(){
            if (this.answeredCount >= this.totalQuestions) this.completed = true;
        },
        togglePlay(){
            if (!this.playerReady) return;
            if (this.currentQuestion) return;
            if (this.playing) this.player.pauseVideo(); else this.player.playVideo();
        },
        toggleMute(){
            if (!this.player) return;
            if (this.muted) this.player.unMute(); else this.player.mute();
            this.muted = !this.muted;
        },
        toggleFullscreen(){
            const el = this.$root.querySelector('#yt-player').parentElement;
            if (!document.fullscreenElement) el.requestFullscreen?.();
            else document.exitFullscreen?.();
        },
        seekToClick(ev){
            if (!this.playerReady) return;
            const rect = this.$refs.progressBar.getBoundingClientRect();
            const pct = Math.max(0, Math.min(1, (ev.clientX - rect.left) / rect.width));
            const target = pct * this.duration;
            if (this.preventSkipping && target > this._maxWatched + 2) return; // don't allow skipping ahead
            this.player.seekTo(target, true);
        },
        formatTime(s){
            if (!isFinite(s) || s < 0) s = 0;
            s = Math.floor(s);
            const m = Math.floor(s/60), r = s % 60;
            return `${m}:${String(r).padStart(2,'0')}`;
        }
    }
}
</script>
@endsection
