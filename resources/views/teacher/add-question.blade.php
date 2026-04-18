@extends('layouts.teacher')

@push('styles')
{{-- Load AdminLTE/Bootstrap CSS for the question editor (uses Bootstrap grid + utility classes) --}}
<link rel="stylesheet" href="{{ asset('assets/dist/css/admin/adminlte.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.3/nouislider.css">
@endpush

@section('teacher-content')

@php
    $content = \App\Models\MyContent::where(['video_id' => $video_id, 'id' => $content_id, 'user_id' => auth()->id()])->first();
    $startTime = $content ? (float)($content->video_start_time ?? 0) : 0;
    $endTime = $content ? (float)($content->video_end_time ?? 0) : 0;

    $questions = \App\Models\Question::where([
        'video_id' => $video_id,
        'content_id' => $content_id,
        'user_id' => auth()->id(),
    ])->with('answers')->orderBy('question_timing', 'asc')->get();

    $questionsByTime = [];
    foreach ($questions as $q) {
        $timeKey = $q->question_timing;
        if (!isset($questionsByTime[$timeKey])) {
            $questionsByTime[$timeKey] = [];
        }
        $questionsByTime[$timeKey][] = $q->toArray();
    }
@endphp

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('questionManager', () => ({
        player: null,
        playing: false,
        currentTime: 0,
        duration: 0,
        progressInterval: null,
        apiReady: false,
        startTime: @json($startTime),
        endTime: @json($endTime),
        cutChanged: false,
        sliderFrom: @json($startTime),
        sliderTo: @json($endTime),
        noSlider: null,
        modules: [],
        questionTimingArray: @json(array_keys($questionsByTime)),
        questionsByTimeData: @json($questionsByTime),
        questionsList: @json($questions->toArray()),
        autoPausedAt: null,
        videoId: @json($video_id),
        contentId: @json($content_id),
        folderId: @json($folder_id ?? 0),
        csrfToken: @json(csrf_token()),
        baseUrl: @json(url('/')),
        ckeditorInstances: {},
        expandedQuestions: {},
        editingQuestionId: null,

        initPlayer() {
            if (typeof YT !== 'undefined' && typeof YT.Player !== 'undefined') {
                this.createPlayer();
                return;
            }
            window.onYouTubeIframeAPIReady = () => {
                this.apiReady = true;
                this.createPlayer();
            };
            if (typeof YT === 'undefined') {
                let tag = document.createElement('script');
                tag.src = 'https://www.youtube.com/iframe_api';
                document.head.appendChild(tag);
            }
        },

        createPlayer() {
            let el = document.getElementById('video-placeholder');
            if (!el) {
                setTimeout(() => this.createPlayer(), 200);
                return;
            }

            let playerVars = {
                autoplay: 0,
                controls: 0,
                disablekb: 1,
                modestbranding: 1,
                rel: 0,
                showinfo: 0,
                iv_load_policy: 3,
                fs: 0,
                cc_load_policy: 0,
                playsinline: 1,
                origin: window.location.origin
            };

            if (this.startTime > 0) {
                playerVars.start = Math.floor(this.startTime);
            }
            if (this.endTime > 0) {
                playerVars.end = Math.floor(this.endTime);
            }

            this.player = new YT.Player('video-placeholder', {
                videoId: '{{ $video_id }}',
                width: '100%',
                height: '100%',
                playerVars: playerVars,
                events: {
                    onReady: (e) => {
                        this.duration = e.target.getDuration();
                        if (!this.endTime || this.endTime <= 0) {
                            this.endTime = this.duration;
                        }
                        this.apiReady = true;

                        // Initialize noUiSlider
                        this.initSlider();
                    },
                    onStateChange: (e) => {
                        this.playing = (e.data === YT.PlayerState.PLAYING);
                        if (this.playing) {
                            this.autoPausedAt = null;
                            this.progressInterval = setInterval(() => {
                                if (this.player && typeof this.player.getCurrentTime === 'function') {
                                    let rawTime = this.player.getCurrentTime();
                                    this.currentTime = (this.startTime > 0) ? rawTime - this.startTime : rawTime;
                                    if (this.currentTime < 0) this.currentTime = 0;

                                    // Update custom progress bar
                                    let effectiveDur = this.getEffectiveDuration();
                                    let pct = effectiveDur > 0 ? this.currentTime / effectiveDur : 0;
                                    this.updateProgressUI(pct);

                                    // Auto-pause at question timestamps
                                    this.checkAutoPause();
                                }
                            }, 100);
                        } else {
                            clearInterval(this.progressInterval);
                        }
                    }
                }
            });
        },

        checkAutoPause() {
            let effectiveTime = (this.startTime > 0) ? this.currentTime : this.currentTime;
            let seconds = Math.round(effectiveTime);
            let hours = Math.floor(seconds / 3600);
            let minutes = Math.floor((seconds % 3600) / 60);
            let secs = seconds % 60;
            let hhmmss = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(secs).padStart(2, '0');

            if (this.questionTimingArray.includes(hhmmss) && this.autoPausedAt !== hhmmss) {
                this.autoPausedAt = hhmmss;
                if (this.player && typeof this.player.pauseVideo === 'function') {
                    this.player.pauseVideo();
                }
                this.loadModulesAtTimestamp(seconds);
            }
        },

        initSlider() {
            let sliderEl = document.getElementById('nouislider-range');
            if (!sliderEl || typeof noUiSlider === 'undefined') {
                // Retry after a short delay if noUiSlider isn't loaded yet
                setTimeout(() => this.initSlider(), 500);
                return;
            }
            if (sliderEl.noUiSlider) {
                sliderEl.noUiSlider.destroy();
            }

            let maxVal = this.duration > 0 ? this.duration : 100;
            if (maxVal <= 0) maxVal = 100;

            this.noSlider = noUiSlider.create(sliderEl, {
                start: [this.startTime || 0, this.endTime || maxVal],
                step: 1,
                margin: 3,
                connect: true,
                behaviour: 'tap-drag',
                range: {
                    'min': 0,
                    'max': maxVal
                }
            });

            let self = this;
            sliderEl.noUiSlider.on('update', function(values, handle) {
                let val = parseInt(values[handle]);
                if (handle === 0) {
                    self.sliderFrom = val;
                } else {
                    self.sliderTo = val;
                }
                // Enable/disable Add Cut button
                let origStart = {{ $startTime }};
                let origEnd = self.duration > 0 ? self.duration : 100;
                self.cutChanged = (self.sliderFrom !== origStart || self.sliderTo !== origEnd);
            });
        },

        togglePlay() {
            if (!this.player || typeof this.player.pauseVideo !== 'function') return;
            if (this.playing) {
                this.player.pauseVideo();
            } else {
                this.player.playVideo();
            }
        },

        seekFromProgressBar(e) {
            if (!this.player || typeof this.player.seekTo !== 'function') return;
            let track = document.getElementById('progress-track');
            if (!track) return;
            let rect = track.getBoundingClientRect();
            let x = Math.max(0, Math.min(rect.width, e.clientX - rect.left));
            let pct = x / rect.width;
            let effectiveDur = this.getEffectiveDuration();
            let seekSeconds = pct * effectiveDur;
            let actualTime = (this.startTime > 0) ? seekSeconds + this.startTime : seekSeconds;
            let wasPlaying = this.playing;
            this.player.seekTo(actualTime, true);
            this.currentTime = seekSeconds;
            this.updateProgressUI(pct);
            if (!wasPlaying && typeof this.player.pauseVideo === 'function') {
                this.player.pauseVideo();
            }
        },

        updateProgressUI(pct) {
            let fill = document.getElementById('progress-fill');
            let head = document.getElementById('progress-playhead');
            let percent = (pct * 100) + '%';
            if (fill) fill.style.width = percent;
            if (head) head.style.left = percent;
        },

        seekToTime(seconds) {
            if (!this.player || typeof this.player.seekTo !== 'function') return;
            let actualTime = (this.startTime > 0) ? seconds + this.startTime : seconds;
            this.player.seekTo(actualTime, true);
            this.currentTime = seconds;
        },

        seekToTimestamp(hhmmss) {
            let parts = hhmmss.split(':');
            let seconds = 0;
            if (parts.length === 3) {
                seconds = parseInt(parts[0]) * 3600 + parseInt(parts[1]) * 60 + parseInt(parts[2]);
            } else if (parts.length === 2) {
                seconds = parseInt(parts[0]) * 60 + parseInt(parts[1]);
            }
            // Preserve play/pause state
            let wasPlaying = this.playing;
            this.seekToTime(seconds);
            if (!wasPlaying && this.player && typeof this.player.pauseVideo === 'function') {
                this.player.pauseVideo();
            }
        },

        formatTime(seconds) {
            if (isNaN(seconds) || seconds < 0) seconds = 0;
            let h = Math.floor(seconds / 3600);
            let m = Math.floor((seconds % 3600) / 60);
            let s = Math.floor(seconds % 60);
            return (h > 0 ? String(h).padStart(2, '0') + ':' : '') +
                   String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        },

        formatHHMMSS(seconds) {
            if (isNaN(seconds) || seconds < 0) seconds = 0;
            let h = Math.floor(seconds / 3600);
            let m = Math.floor((seconds % 3600) / 60);
            let s = Math.floor(seconds % 60);
            return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        },

        markerPercent(hhmmss) {
            let parts = hhmmss.split(':');
            let seconds = 0;
            if (parts.length === 3) {
                seconds = parseInt(parts[0]) * 3600 + parseInt(parts[1]) * 60 + parseInt(parts[2]);
            } else if (parts.length === 2) {
                seconds = parseInt(parts[0]) * 60 + parseInt(parts[1]);
            }
            let dur = this.duration > 0 ? this.duration : 1;
            return (seconds / dur) * 100;
        },

        getEffectiveDuration() {
            if (this.startTime > 0 && this.endTime > 0) {
                return this.endTime - this.startTime;
            }
            return this.duration > 0 ? this.duration : 0;
        },

        // ---- Refresh questions from server ----
        async refreshQuestions() {
            try {
                let response = await fetch('{{ url("get-added-questions") }}/' + '{{ $video_id }}' + '?content_id={{ $content_id }}');
                let data = await response.json();
                let allQuestions = data.questions || data.data || [];
                this.questionsList = allQuestions;

                // Rebuild questionsByTime grouping
                let grouped = {};
                allQuestions.forEach(q => {
                    let timing = q.question_timing || '00:00:00';
                    if (!grouped[timing]) {
                        grouped[timing] = [];
                    }
                    grouped[timing].push(q);
                });
                this.questionsByTimeData = grouped;
                this.questionTimingArray = Object.keys(grouped);
            } catch (e) {
                console.error('Error refreshing questions', e);
            }
        },

        // ---- Question Module Methods ----

        addNewModule(timestamp) {
            let hhmmss;
            if (typeof timestamp === 'number') {
                hhmmss = this.formatHHMMSS(Math.round(timestamp));
            } else {
                hhmmss = timestamp || this.formatHHMMSS(Math.round(this.currentTime));
            }
            this.modules.push({
                question_id: null,
                question: '',
                question_type: 'multiple_choice',
                question_timing: hhmmss,
                answers: [
                    { text: '', is_correct: false },
                    { text: '', is_correct: false }
                ]
            });
        },

        async loadModulesAtTimestamp(secondsOrHhmmss) {
            let seconds;
            let timeStr;
            if (typeof secondsOrHhmmss === 'string' && secondsOrHhmmss.includes(':')) {
                let parts = secondsOrHhmmss.split(':');
                seconds = parseInt(parts[0]) * 3600 + parseInt(parts[1]) * 60 + parseInt(parts[2]);
                timeStr = secondsOrHhmmss;
            } else {
                seconds = parseFloat(secondsOrHhmmss);
                timeStr = this.formatHHMMSS(seconds);
            }

            try {
                let response = await fetch('{{ url("get-added-questions") }}/' + '{{ $video_id }}' + '?content_id={{ $content_id }}');
                let data = await response.json();
                let allQuestions = data.questions || data.data || [];
                let result = allQuestions.filter(q => q.question_timing == timeStr);

                this.modules = [];
                if (result && result.length > 0) {
                    result.forEach(q => {
                        let answers = q.answers || q.answer || [];
                        // Parse correct_answer_id to mark correct answers
                        let correctIds = [];
                        try {
                            let parsed = JSON.parse(q.correct_answer_id || '[]');
                            correctIds = (Array.isArray(parsed) ? parsed : [parsed]).map(Number);
                        } catch (e) { correctIds = []; }

                        this.modules.push({
                            question_id: q.id,
                            question: this.decodeHtml(q.question),
                            question_type: q.question_type || 'multiple_choice',
                            question_timing: q.question_timing,
                            answers: answers.map(a => ({
                                text: this.decodeHtml(a.text || a.answer || ''),
                                is_correct: correctIds.includes(Number(a.id))
                            }))
                        });
                    });
                }
            } catch (e) {
                console.error('Error loading modules', e);
            }
        },

        editQuestion(question) {
            // Destroy existing CKEditor instances before rebuilding modules
            Object.keys(this.ckeditorInstances).forEach(key => {
                this.ckeditorInstances[key].destroy().catch(() => {});
                delete this.ckeditorInstances[key];
            });

            // Parse correct_answer_id to determine which answers are correct
            let correctIds = [];
            try {
                let parsed = JSON.parse(question.correct_answer_id || '[]');
                correctIds = (Array.isArray(parsed) ? parsed : [parsed]).map(Number);
            } catch (e) { correctIds = []; }

            let answers = question.answer || question.answers || [];
            let mappedAnswers = answers.map(a => ({
                text: this.decodeHtml(a.text || a.answer || ''),
                is_correct: correctIds.includes(Number(a.id))
            }));

            // Ensure MC has at least 2 answer slots
            if ((question.question_type || 'multiple_choice') === 'multiple_choice' && mappedAnswers.length < 2) {
                while (mappedAnswers.length < 2) {
                    mappedAnswers.push({ text: '', is_correct: false });
                }
            }

            this.editingQuestionId = question.id;
            this.modules = [{
                question_id: question.id,
                question: this.decodeHtml(question.question || ''),
                question_type: question.question_type || 'multiple_choice',
                question_timing: question.question_timing,
                answers: mappedAnswers
            }];

            // Scroll form into view
            this.$nextTick(() => {
                let formEl = document.getElementById('question-form-container');
                if (formEl) formEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        },

        cancelEdit() {
            this.editingQuestionId = null;
            // Destroy CKEditor instances
            Object.keys(this.ckeditorInstances).forEach(key => {
                this.ckeditorInstances[key].destroy().catch(() => {});
                delete this.ckeditorInstances[key];
            });
            this.modules = [];
        },

        removeModule(index) {
            // Clean up CKEditor instances for this module
            const questionEditorId = 'question-' + index;
            if (this.ckeditorInstances[questionEditorId]) {
                this.ckeditorInstances[questionEditorId].destroy().catch(() => {});
                delete this.ckeditorInstances[questionEditorId];
            }

            // Clean up answer editors for this module
            const module = this.modules[index];
            if (module.answers) {
                for (let i = 0; i < module.answers.length; i++) {
                    const answerId = 'answer-' + index + '-' + i;
                    if (this.ckeditorInstances[answerId]) {
                        this.ckeditorInstances[answerId].destroy().catch(() => {});
                        delete this.ckeditorInstances[answerId];
                    }
                }
            }

            this.modules.splice(index, 1);
        },

        addAnswer(moduleIndex) {
            if (this.modules[moduleIndex].answers.length >= 6) return;
            this.modules[moduleIndex].answers.push({ text: '', is_correct: false });
        },

        removeAnswer(moduleIndex, answerIndex) {
            if (this.modules[moduleIndex].question_type === 'multiple_choice' &&
                this.modules[moduleIndex].answers.length <= 2) return;

            // Clean up CKEditor instance for this answer
            const answerId = 'answer-' + moduleIndex + '-' + answerIndex;
            if (this.ckeditorInstances[answerId]) {
                this.ckeditorInstances[answerId].destroy().catch(() => {});
                delete this.ckeditorInstances[answerId];
            }

            this.modules[moduleIndex].answers.splice(answerIndex, 1);
        },

        toggleModuleType(moduleIndex) {
            let mod = this.modules[moduleIndex];
            if (mod.question_type === 'multiple_choice') {
                mod.question_type = 'open_end';
                mod.answers = [];
            } else {
                mod.question_type = 'multiple_choice';
                mod.answers = [
                    { text: '', is_correct: false },
                    { text: '', is_correct: false }
                ];
            }
        },

        async saveAllModules() {
            if (this.modules.length === 0) {
                if (typeof toastr !== 'undefined') toastr.warning('No question modules to save.');
                return;
            }

            // Validate
            for (let i = 0; i < this.modules.length; i++) {
                let mod = this.modules[i];
                if (!mod.question || mod.question.trim() === '') {
                    if (typeof toastr !== 'undefined') toastr.error('Question text is required for module ' + (i + 1) + '.');
                    return;
                }
                if (mod.question_type === 'multiple_choice') {
                    let hasCorrect = mod.answers.some(a => a.is_correct);
                    if (!hasCorrect) {
                        if (typeof toastr !== 'undefined') toastr.error('Please select at least one correct answer for module ' + (i + 1) + '.');
                        return;
                    }
                    let allFilled = mod.answers.every(a => a.text && a.text.trim() !== '');
                    if (!allFilled) {
                        if (typeof toastr !== 'undefined') toastr.error('All answer fields must be filled for module ' + (i + 1) + '.');
                        return;
                    }
                }
            }

            // Build payload
            let payload = this.modules.map(mod => {
                let rightAnswers = [];
                let answersTexts = [];
                if (mod.question_type === 'multiple_choice') {
                    mod.answers.forEach((a, idx) => {
                        answersTexts.push(a.text);
                        if (a.is_correct) {
                            rightAnswers.push(idx + 1);
                        }
                    });
                }
                return {
                    question_id: mod.question_id || null,
                    question: mod.question,
                    question_type: mod.question_type,
                    question_timing: mod.question_timing,
                    answers: answersTexts,
                    right_answers: rightAnswers
                };
            });

            try {
                let response = await fetch('{{ url("add-question") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        questions_payload: payload,
                        video_id: '{{ $video_id }}',
                        content_id: {{ $content_id }},
                        video_duration: this.duration,
                        progress_bar_filled: 0
                    })
                });
                let result = await response.json();
                if (result.status) {
                    this.editingQuestionId = null;
                    this.modules = [];
                    await this.refreshQuestions();
                    if (typeof toastr !== 'undefined') toastr.success(result.message);
                } else {
                    if (typeof toastr !== 'undefined') toastr.error(result.message || 'Failed to save questions.');
                }
            } catch (e) {
                console.error('Save error', e);
                if (typeof toastr !== 'undefined') toastr.error('An error occurred while saving.');
            }
        },

        async handleAddCut() {
            let result = await Swal.fire({
                title: 'Add Cut?',
                text: 'Adding a cut will delete all existing questions for this video. This cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#22C284',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Yes, add cut'
            });
            if (result.isConfirmed) {
                try {
                    let response = await fetch('{{ url("add-question-cut") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({
                            video_id: '{{ $video_id }}',
                            content_id: {{ $content_id }},
                            video_start_time: this.sliderFrom,
                            video_end_time: this.sliderTo
                        })
                    });
                    let resp = await response.json();
                    if (resp.status) {
                        this.startTime = this.sliderFrom;
                        this.endTime = this.sliderTo;
                        this.cutChanged = false;
                        this.questionTimingArray = [];
                        this.questionsByTimeData = {};
                        this.questionsList = [];
                        this.modules = [];
                        // Reload player with new start/end
                        if (this.player && typeof this.player.destroy === 'function') {
                            this.player.destroy();
                        }
                        this.player = null;
                        let container = document.getElementById('video-player-container');
                        if (container) {
                            container.innerHTML = '<div id="video-placeholder" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></div>';
                        }
                        setTimeout(() => this.createPlayer(), 300);
                        if (typeof toastr !== 'undefined') toastr.success(resp.message);
                    } else {
                        if (typeof toastr !== 'undefined') toastr.error(resp.message || 'Failed to add cut.');
                    }
                } catch (e) {
                    console.error('Cut error', e);
                    if (typeof toastr !== 'undefined') toastr.error('An error occurred while adding cut.');
                }
            }
        },

        async handleReset() {
            let result = await Swal.fire({
                title: 'Reset All Questions?',
                text: 'This will permanently delete all questions for this video. This cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#22C284',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Yes, reset all'
            });
            if (result.isConfirmed) {
                try {
                    await fetch('{{ url("delete-question") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({
                            question_id: 0,
                            video_id: '{{ $video_id }}',
                            content_id: {{ $content_id }},
                            type: 'reset',
                            current_question_id: 0
                        })
                    });
                    this.questionTimingArray = [];
                    this.questionsByTimeData = {};
                    this.questionsList = [];
                    this.modules = [];
                    if (typeof toastr !== 'undefined') toastr.success('All questions have been reset.');
                } catch (e) {
                    console.error('Reset error', e);
                    if (typeof toastr !== 'undefined') toastr.error('An error occurred while resetting.');
                }
            }
        },

        async handleUndo() {
            try {
                await fetch('{{ url("delete-question") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        question_id: 0,
                        video_id: '{{ $video_id }}',
                        content_id: {{ $content_id }},
                        type: 'undo',
                        current_question_id: 0
                    })
                });
                await this.refreshQuestions();
                if (typeof toastr !== 'undefined') toastr.success('Last action undone.');
            } catch (e) {
                console.error('Undo error', e);
                if (typeof toastr !== 'undefined') toastr.error('An error occurred while undoing.');
            }
        },

        handleAddQuestion() {
            if (this.player && typeof this.player.pauseVideo === 'function') {
                this.player.pauseVideo();
            }
            this.addNewModule(this.currentTime);
        },

        async deleteQuestionById(id, type) {
            if (!confirm('Are you sure you want to delete this question?')) return;
            try {
                let response = await fetch('{{ url("delete-question") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        question_id: id,
                        video_id: '{{ $video_id }}',
                        content_id: {{ $content_id }},
                        type: type,
                        current_question_id: id
                    })
                });
                let result = await response.json();

                // Remove only the deleted question from local state
                this.questionsList = this.questionsList.filter(q => q.id !== id);

                let newGrouped = {};
                Object.keys(this.questionsByTimeData).forEach(timing => {
                    let remaining = this.questionsByTimeData[timing].filter(q => q.id !== id);
                    if (remaining.length > 0) {
                        newGrouped[timing] = remaining;
                    }
                });
                this.questionsByTimeData = newGrouped;
                this.questionTimingArray = Object.keys(newGrouped);

                if (typeof toastr !== 'undefined') toastr.success(result.message || 'Question deleted.');
            } catch (e) {
                console.error('Delete error', e);
                if (typeof toastr !== 'undefined') toastr.error('An error occurred while deleting.');
            }
        },

        // Marker dragging
        markerDragStart(e, timing) {
            e.preventDefault();
            let markersContainer = document.getElementById('progress-track');
            if (!markersContainer) return;

            let marker = e.target.closest('.draggable-marker');
            if (!marker) return;

            // Snapshot container bounds once at drag start
            let containerRect = markersContainer.getBoundingClientRect();
            let containerWidth = containerRect.width;
            let dur = this.duration > 0 ? this.duration : 1;
            let originalTiming = timing;
            let self = this;

            // Save play state
            let wasPlaying = this.playing;

            // RAF state
            let rafId = null;
            let pendingClientX = null;
            let hasMoved = false;

            // Cursor + text-selection hygiene
            marker.style.cursor = 'grabbing';
            document.body.style.userSelect = 'none';

            function applyPosition() {
                rafId = null;
                if (pendingClientX === null) return;

                // Clamp to container bounds
                let x = Math.max(0, Math.min(containerWidth, pendingClientX - containerRect.left));
                let pct = (x / containerWidth) * 100;
                marker.style.left = pct + '%';

                let newSeconds = (pct / 100) * dur;
                let h = Math.floor(newSeconds / 3600);
                let m = Math.floor((newSeconds % 3600) / 60);
                let s = Math.floor(newSeconds % 60);
                let popup = marker.querySelector('.popup_markers-wrapper');
                if (popup) popup.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                marker.dataset.newTime = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            }

            function onMove(ev) {
                ev.preventDefault();
                hasMoved = true;
                pendingClientX = ev.type.startsWith('touch') ? ev.touches[0].clientX : ev.clientX;
                if (rafId === null) {
                    rafId = requestAnimationFrame(applyPosition);
                }
            }

            async function onEnd() {
                if (rafId !== null) {
                    cancelAnimationFrame(rafId);
                    rafId = null;
                }
                document.removeEventListener('mousemove', onMove);
                document.removeEventListener('mouseup', onEnd);
                document.removeEventListener('touchmove', onMove);
                document.removeEventListener('touchend', onEnd);

                // Restore cursor + selection
                marker.style.cursor = 'grab';
                document.body.style.userSelect = '';

                // Block click after drag
                if (hasMoved) {
                    marker.addEventListener('click', function blockClick(ev) {
                        ev.stopImmediatePropagation();
                        ev.preventDefault();
                        marker.removeEventListener('click', blockClick, true);
                    }, true);
                }

                let newTime = marker.dataset.newTime;
                if (newTime && newTime !== originalTiming) {
                    try {
                        let response = await fetch('{{ url("update-question-timing") }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({
                                video_id: '{{ $video_id }}',
                                old_time: originalTiming,
                                new_time: newTime
                            })
                        });
                        let result = await response.json();
                        if (result.status) {
                            await self.refreshQuestions();
                            if (typeof toastr !== 'undefined') toastr.success('Marker moved successfully.');
                        }
                    } catch (err) {
                        console.error('Marker update error', err);
                    }
                }

                // Restore play/pause state
                if (self.player) {
                    if (wasPlaying && typeof self.player.playVideo === 'function') {
                        self.player.playVideo();
                    } else if (!wasPlaying && typeof self.player.pauseVideo === 'function') {
                        self.player.pauseVideo();
                    }
                }
            }

            document.addEventListener('mousemove', onMove);
            document.addEventListener('mouseup', onEnd);
            document.addEventListener('touchmove', onMove, { passive: false });
            document.addEventListener('touchend', onEnd);
        },

        // Helper to truncate text
        truncateText(text, maxLen) {
            if (!text) return '';
            let tmp = document.createElement('div');
            tmp.innerHTML = text;
            tmp.innerHTML = tmp.textContent || tmp.innerText || '';
            let decoded = tmp.textContent || tmp.innerText || '';
            if (decoded.length <= maxLen) return decoded;
            return decoded.substring(0, maxLen) + '...';
        },

        // Decode htmlentities-encoded string back to renderable HTML
        decodeHtml(str) {
            if (!str) return '';
            let tmp = document.createElement('div');
            tmp.innerHTML = str;
            return tmp.textContent || tmp.innerText || '';
        },

        // Toggle expanded state for a question card
        toggleQuestion(key) {
            this.expandedQuestions[key] = !this.expandedQuestions[key];
            this.expandedQuestions = { ...this.expandedQuestions };
        },

        // Check whether a given answerId is among the correct answers for a question
        isCorrectAnswer(question, answerId) {
            try {
                let ids = JSON.parse(question.correct_answer_id || '[]');
                if (!Array.isArray(ids)) ids = [ids];
                return ids.map(Number).includes(Number(answerId));
            } catch (e) {
                return false;
            }
        },

        // Helper to get display time from hhmmss
        getDisplayTime(timing) {
            let parts = timing.split(':');
            return (parts[1] || '00') + ':' + (parts[2] || '00');
        },

        // CKEditor initialization for question field
        async initQuestionEditor(moduleIndex) {
            const elementId = 'question-' + moduleIndex;
            const element = document.getElementById(elementId);
            if (!element || !window.ClassicEditor) return;

            await window.ClassicEditor.create(element, {
                plugins: [ Link, Bold, Italic, Subscript, Superscript, Underline, ImageBlock, ImageInsert, Paragraph, SimpleUploadAdapter],
                removePlugins: ['scayt'],
                toolbar: {
                    items: ['link', 'imageUpload', '-', 'bold', 'italic', 'underline', '|', 'subscript', 'superscript'],
                    shouldNotGroupWhenFull: true
                },
                image: {
                    toolbar: ['imageTextAlternative']
                },
                simpleUpload: {
                    uploadUrl: `{{ route('ckeditor.admin.uploadfile') }}?_token={{ csrf_token() }}`
                }
            })
            .then(editor => {
                this.ckeditorInstances[elementId] = editor;

                // Sync editor data to Alpine model on content change
                editor.model.document.on('change:data', () => {
                    if (this.modules[moduleIndex]) {
                        this.modules[moduleIndex].question = editor.getData();
                    }
                });

                // Load existing data into editor if present
                if (this.modules[moduleIndex] && this.modules[moduleIndex].question) {
                    editor.setData(this.modules[moduleIndex].question);
                }
            })
            .catch(error => {
                console.error('CKEditor question initialization error:', Object.values(error));
            });
        },

        // CKEditor initialization for answer fields
        async initAnswerEditor(moduleIndex, answerIndex) {
            const elementId = 'answer-' + moduleIndex + '-' + answerIndex;
            const element = document.getElementById(elementId);
            if (!element || !window.ClassicEditor) return;

            await window.ClassicEditor.create(element, {
                plugins: [ Link, Bold, Italic, Subscript, Superscript, Underline, ImageBlock, ImageInsert, Paragraph, SimpleUploadAdapter],
                removePlugins: ['scayt'],
                toolbar: {
                    items: ['link', 'imageUpload', '-', 'bold', 'italic', 'underline', '|', 'subscript', 'superscript'],
                    shouldNotGroupWhenFull: true
                },
                image: {
                    toolbar: ['imageTextAlternative']
                },
                simpleUpload: {
                    uploadUrl: `{{ route('ckeditor.admin.uploadfile') }}?_token={{ csrf_token() }}`
                }
            })
            .then(editor => {
                this.ckeditorInstances[elementId] = editor;

                // Sync editor data to Alpine model on content change
                editor.model.document.on('change:data', () => {
                    if (this.modules[moduleIndex] && this.modules[moduleIndex].answers[answerIndex]) {
                        this.modules[moduleIndex].answers[answerIndex].text = editor.getData();
                    }
                });

                // Load existing data into editor if present
                if (this.modules[moduleIndex] && this.modules[moduleIndex].answers[answerIndex] && this.modules[moduleIndex].answers[answerIndex].text) {
                    editor.setData(this.modules[moduleIndex].answers[answerIndex].text);
                }
            })
            .catch(error => {
                console.error('CKEditor answer initialization error:', Object.values(error));
            });
        }
    }));
});
</script>

<div x-data="questionManager()" x-init="initPlayer()">
    {{-- SPLIT SCREEN LAYOUT --}}
    <div class="row" style="min-height: calc(100vh - 120px);">

        {{-- ============================================ --}}
        {{-- LEFT PANEL: 60% - Video + Timeline           --}}
        {{-- ============================================ --}}
        <div class="col-lg-7 col-md-12" style="padding-right: 8px;">
            <div style="background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px; height: 100%;">

                {{-- Header Row --}}
                <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 16px;">
                    <div class="d-flex align-items-center">
                        <span style="color: #262626; font-weight: 600; padding-right: 16px; border-right: 2px solid #828282; font-size: 16px;">Edit Video</span>
                        <span style="color: #22C284; font-weight: 700; margin-left: 16px; font-size: 16px;">Add Questions</span>
                    </div>
                    <div>
                        {{-- Teacher version: no folder-based back link --}}
                    </div>
                </div>

                {{-- Video Player --}}
                <div>
                    <div id="video-player-container" style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 8px; background: #000;">
                        <div id="video-placeholder" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></div>
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 10; background: transparent; cursor: default;"></div>
                    </div>

                    {{-- Play / Pause Button Row --}}
                    <div class="d-flex align-items-center" style="margin-top: 12px; margin-bottom: 8px;">
                        <button
                            @click="togglePlay()"
                            class="btn"
                            style="background: #F2F2F1; border: none; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; padding: 0;"
                        >
                            <template x-if="!playing">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="#262626">
                                    <polygon points="3,0 16,8 3,16" />
                                </svg>
                            </template>
                            <template x-if="playing">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="#262626">
                                    <rect x="2" y="0" width="4" height="16" />
                                    <rect x="10" y="0" width="4" height="16" />
                                </svg>
                            </template>
                        </button>
                        <span style="margin-left: 12px; font-size: 14px; color: #262626; font-weight: 600; font-family: monospace;"
                              x-text="formatTime(currentTime) + ' / ' + formatTime(getEffectiveDuration())">
                            00:00 / 00:00
                        </span>
                    </div>

                    {{-- Custom Progress Bar with integrated markers --}}
                    <div id="progress-track"
                         @click="seekFromProgressBar($event)"
                         style="position: relative; width: 100%; height: 4px; background: #e0e0e0; border-radius: 3px; cursor: pointer; margin: 14px 0 20px 0; transition: height 0.15s, margin 0.15s;"
                         onmouseover="this.style.height='6px'; this.style.margin='13px 0 19px 0';"
                         onmouseout="this.style.height='4px'; this.style.margin='14px 0 20px 0';"
                    >
                        {{-- Fill bar --}}
                        <div id="progress-fill"
                             style="position: absolute; top: 0; left: 0; height: 100%; background: #22C284; border-radius: 3px; width: 0%; pointer-events: none; transition: width 0.15s linear;">
                        </div>

                        {{-- Playhead scrubber --}}
                        <div id="progress-playhead"
                             style="position: absolute; top: 50%; left: 0%; width: 12px; height: 12px; background: #22C284; border: 2px solid #fff; border-radius: 50%; transform: translate(-50%, -50%); box-shadow: 0 0 3px rgba(0,0,0,0.3); pointer-events: none; z-index: 4; transition: left 0.15s linear;">
                        </div>

                        {{-- Question markers (dots) --}}
                        <div id="markers" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
                            <template x-for="timing in questionTimingArray" :key="timing">
                                <a class="draggable-marker"
                                   :data-question-time="timing"
                                   :data-question-id="questionsByTimeData[timing] && questionsByTimeData[timing][0] ? questionsByTimeData[timing][0].id : 0"
                                   :style="'left: ' + markerPercent(timing) + '%; position: absolute; top: 50%; transform: translate(-50%, -50%); z-index: 5; cursor: grab; display: block;'"
                                   @mousedown.stop="markerDragStart($event, timing)"
                                   @touchstart.stop="markerDragStart($event, timing)"
                                   @click.prevent.stop="seekToTimestamp(timing); loadModulesAtTimestamp(timing)"
                                >
                                    {{-- Dot --}}
                                    <span style="display: block; width: 8px; height: 8px; border-radius: 50%; background: #90E0C1; border: 1.5px solid #fff; box-shadow: 0 0 2px rgba(0,0,0,0.25); transition: transform 0.15s;"
                                          onmouseover="this.style.transform='scale(1.4)'; this.parentElement.querySelector('.marker-tooltip').style.opacity='1'; this.parentElement.querySelector('.marker-tooltip').style.visibility='visible';"
                                          onmouseout="this.style.transform='scale(1)'; this.parentElement.querySelector('.marker-tooltip').style.opacity='0'; this.parentElement.querySelector('.marker-tooltip').style.visibility='hidden';"
                                    ></span>
                                    {{-- Tooltip on hover --}}
                                    <span class="marker-tooltip"
                                          x-text="timing"
                                          style="position: absolute; bottom: 14px; left: 50%; transform: translateX(-50%); background: #333; color: #fff; font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 3px; white-space: nowrap; opacity: 0; visibility: hidden; transition: opacity 0.15s; pointer-events: none;">
                                    </span>
                                </a>
                            </template>
                        </div>
                    </div>

                    {{-- noUiSlider for Trim --}}
                    <div style="margin-bottom: 12px; padding: 0 8px;">
                        <div id="nouislider-range" style="margin-top: 8px;"></div>
                    </div>
                </div>

                {{-- Action Buttons Row --}}
                <div class="d-flex flex-wrap" style="gap: 12px; margin-top: 12px;">
                    <button
                        @click="handleAddQuestion()"
                        class="btn"
                        style="background: #F2F2F1; color: #262626; border-radius: 10px; font-weight: 600; font-size: 14px; padding: 8px 20px; border: none;"
                        onmouseover="this.style.boxShadow='0 2px 6px #c7c3c3';"
                        onmouseout="this.style.boxShadow='none';"
                    >
                        <i class="fa fa-plus" style="margin-right: 6px;"></i> Add Question
                    </button>
                    <button
                        @click="handleUndo()"
                        class="btn"
                        style="background: #F2F2F1; color: #262626; border-radius: 10px; font-weight: 600; font-size: 14px; padding: 8px 20px; border: none;"
                        onmouseover="this.style.boxShadow='0 2px 6px #c7c3c3';"
                        onmouseout="this.style.boxShadow='none';"
                    >
                        <i class="fa fa-undo" style="margin-right: 6px;"></i> Undo
                    </button>
                    <button
                        @click="handleReset()"
                        class="btn"
                        style="background: #F2F2F1; color: #262626; border-radius: 10px; font-weight: 600; font-size: 14px; padding: 8px 20px; border: none;"
                        onmouseover="this.style.boxShadow='0 2px 6px #c7c3c3';"
                        onmouseout="this.style.boxShadow='none';"
                    >
                        <i class="fa fa-refresh" style="margin-right: 6px;"></i> Reset
                    </button>
                    <button
                        @click="handleAddCut()"
                        class="btn"
                        :disabled="!cutChanged"
                        :style="cutChanged
                            ? 'background: #F2F2F1; color: #262626; border-radius: 10px; font-weight: 600; font-size: 14px; padding: 8px 20px; border: none; opacity: 1;'
                            : 'background: #F2F2F1; color: #AEAEAE; border-radius: 10px; font-weight: 600; font-size: 14px; padding: 8px 20px; border: none; opacity: 0.6;'"
                        onmouseover="if(!this.disabled) this.style.boxShadow='0 2px 6px #c7c3c3';"
                        onmouseout="this.style.boxShadow='none';"
                    >
                        <i class="fa fa-cut" style="margin-right: 6px;"></i> Add Cut
                    </button>
                </div>

            </div>
        </div>

        {{-- ============================================ --}}
        {{-- RIGHT PANEL: 40% - Form + Question List      --}}
        {{-- ============================================ --}}
        <div class="col-lg-5 col-md-12" style="padding-left: 8px; overflow-y: auto;">

            {{-- ===================== --}}
            {{-- QUESTION FORM MODULES --}}
            {{-- ===================== --}}
            <div id="question-form-container" style="background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px; margin-bottom: 16px;">

                {{-- Form Header --}}
                <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 16px;">
                    <h5 style="color: #262626; font-weight: 700; margin: 0; font-size: 18px;">
                        <span x-text="editingQuestionId ? 'Edit Question' : 'Question Editor'"></span>
                    </h5>
                    <span x-show="modules.length > 0"
                          style="background: #22C284; color: #fff; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 600;"
                          x-text="modules.length + ' module(s)'"></span>
                </div>

                {{-- Modules (Alpine-managed) --}}
                <template x-if="modules.length === 0">
                    <div class="text-center" style="padding: 30px 20px;">
                        <i class="fa fa-pencil-square-o" style="font-size: 40px; color: #AEAEAE; display: block; margin-bottom: 10px;"></i>
                        <p style="color: #AEAEAE; font-size: 14px; margin: 0;">Click "Add Question" or click a marker to start editing</p>
                    </div>
                </template>

                <template x-for="(mod, mIdx) in modules" :key="mIdx">
                    <div style="border: 1px solid #8FE0C1; border-radius: 8px; padding: 16px; margin-bottom: 14px; position: relative;">

                        {{-- Remove Module Button --}}
                        <button @click="removeModule(mIdx)"
                                style="position: absolute; top: 8px; right: 8px; background: none; border: none; color: #dc3545; cursor: pointer; font-size: 16px; padding: 2px 6px;"
                                title="Remove this module">
                            <i class="fa fa-times"></i>
                        </button>

                        {{-- Timestamp badge --}}
                        <div style="margin-bottom: 10px;">
                            <span style="background: #22C284; color: #fff; border-radius: 20px; padding: 3px 12px; font-size: 11px; font-weight: 600;"
                                  x-text="'Timestamp: ' + mod.question_timing"></span>
                        </div>

                        {{-- Question Type Toggle --}}
                        <div style="margin-bottom: 12px;">
                            <label style="font-weight: 600; color: #262626; font-size: 13px; display: block; margin-bottom: 6px;">Type</label>
                            <div class="d-flex" style="gap: 0;">
                                <button
                                    @click="if(mod.question_type !== 'multiple_choice') toggleModuleType(mIdx)"
                                    class="btn btn-sm"
                                    :style="mod.question_type === 'multiple_choice'
                                        ? 'border-radius: 20px 0 0 20px; font-weight: 600; font-size: 12px; padding: 4px 16px; background: #22C284; color: #fff; border: 1px solid #22C284;'
                                        : 'border-radius: 20px 0 0 20px; font-weight: 600; font-size: 12px; padding: 4px 16px; background: #F2F2F1; color: #262626; border: 1px solid #e0e0e0;'"
                                >MC</button>
                                <button
                                    @click="if(mod.question_type !== 'open_end') toggleModuleType(mIdx)"
                                    class="btn btn-sm"
                                    :style="mod.question_type === 'open_end'
                                        ? 'border-radius: 0 20px 20px 0; font-weight: 600; font-size: 12px; padding: 4px 16px; background: #22C284; color: #fff; border: 1px solid #22C284;'
                                        : 'border-radius: 0 20px 20px 0; font-weight: 600; font-size: 12px; padding: 4px 16px; background: #F2F2F1; color: #262626; border: 1px solid #e0e0e0;'"
                                >Open Ended</button>
                            </div>
                        </div>

                        {{-- Question Text --}}
                        <div style="margin-bottom: 12px;">
                            <label style="font-weight: 600; color: #262626; font-size: 13px; display: block; margin-bottom: 4px;">Question</label>
                            <textarea
                                :id="'question-' + mIdx"
                                :value="mod.question"
                                rows="3"
                                placeholder="Enter your question here..."
                                style="width: 100%; border: 1px solid #8FE0C1; border-radius: 8px; padding: 8px 10px; font-size: 13px; resize: vertical; outline: none; background: #fff;"
                                x-init="initQuestionEditor(mIdx)"
                            ></textarea>
                        </div>

                        {{-- MC Answers --}}
                        <template x-if="mod.question_type === 'multiple_choice'">
                            <div>
                                <label style="font-weight: 600; color: #262626; font-size: 13px; display: block; margin-bottom: 6px;">Answers</label>
                                <template x-for="(ans, aIdx) in mod.answers" :key="aIdx">
                                    <div class="d-flex align-items-start" style="margin-bottom: 8px; gap: 8px;">
                                        {{-- Correct checkbox with icon --}}
                                        <div style="padding-top: 6px; cursor: pointer; min-width: 24px; text-align: center;"
                                             @click="ans.is_correct = !ans.is_correct">
                                            <template x-if="ans.is_correct">
                                                <i class="fa fa-check-circle" style="color: #22C284; font-size: 18px;"></i>
                                            </template>
                                            <template x-if="!ans.is_correct">
                                                <i class="fa fa-times-circle" style="color: #dc3545; font-size: 18px;"></i>
                                            </template>
                                        </div>

                                        {{-- Answer text --}}
                                        <div style="flex: 1;">
                                            <textarea
                                                :id="'answer-' + mIdx + '-' + aIdx"
                                                :value="ans.text"
                                                rows="1"
                                                :placeholder="'Answer option ' + (aIdx + 1)"
                                                style="width: 100%; border: 1px solid #8FE0C1; border-radius: 8px; padding: 6px 10px; font-size: 12px; resize: none; outline: none; background: #fff;"
                                                x-init="initAnswerEditor(mIdx, aIdx)"
                                            ></textarea>
                                        </div>

                                        {{-- Remove answer --}}
                                        <template x-if="mod.answers.length > 2">
                                            <button @click="removeAnswer(mIdx, aIdx)"
                                                    style="color: #dc3545; background: none; border: none; padding: 6px 4px; cursor: pointer;"
                                                    title="Remove answer">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </template>
                                    </div>
                                </template>

                                {{-- Add more / Remove links --}}
                                <div class="d-flex" style="gap: 16px;">
                                    <template x-if="mod.answers.length < 6">
                                        <span @click="addAnswer(mIdx)"
                                              style="color: #22C284; font-weight: 600; font-size: 12px; cursor: pointer;">
                                            + Add more
                                        </span>
                                    </template>
                                    <template x-if="mod.answers.length > 2">
                                        <span @click="removeAnswer(mIdx, mod.answers.length - 1)"
                                              style="color: #dc3545; font-weight: 600; font-size: 12px; cursor: pointer;">
                                            Remove
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Open ended info --}}
                        <template x-if="mod.question_type === 'open_end'">
                            <div style="padding: 10px; background: #f8f9fa; border-radius: 6px; text-align: center;">
                                <span style="color: #AEAEAE; font-size: 13px;">Open-ended question (no answer options needed)</span>
                            </div>
                        </template>
                    </div>
                </template>

                {{-- Add New Module Button (visible when modules exist) --}}
                <template x-if="modules.length > 0">
                    <div style="margin-bottom: 10px;">
                        <button @click="addNewModule(modules.length > 0 ? modules[0].question_timing : null)"
                                class="btn btn-sm"
                                style="color: #22C284; font-weight: 600; font-size: 13px; background: none; border: 1px dashed #22C284; border-radius: 8px; padding: 6px 16px; width: 100%;">
                            <i class="fa fa-plus" style="margin-right: 4px;"></i> Add Another Question Module
                        </button>
                    </div>
                </template>

                {{-- Save / Update + Cancel Buttons --}}
                <template x-if="modules.length > 0">
                    <div style="margin-top: 8px;">
                        <button
                            @click="saveAllModules()"
                            class="btn btn-block"
                            style="background: #22C284; color: #fff; border-radius: 10px; font-weight: 600; font-size: 15px; padding: 10px 0; border: none;"
                            x-text="editingQuestionId ? 'Update Question' : 'Add & Continue'"
                        ></button>
                        <button
                            x-show="editingQuestionId"
                            @click="cancelEdit()"
                            class="btn btn-block"
                            style="background: #F2F2F1; color: #262626; border-radius: 10px; font-weight: 600; font-size: 14px; padding: 8px 0; border: none; margin-top: 6px;"
                        >
                            Cancel Edit
                        </button>
                    </div>
                </template>
            </div>

            {{-- ===================== --}}
            {{-- DIVIDER               --}}
            {{-- ===================== --}}
            <hr style="border-top: 1px solid #e0e0e0; margin: 0 0 16px 0;" />

            {{-- ===================== --}}
            {{-- QUESTION LIST SIDEBAR (Alpine-rendered) --}}
            {{-- ===================== --}}
            <div style="background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px;">

                {{-- List Header --}}
                <h5 style="color: #262626; font-weight: 700; margin: 0 0 16px 0; font-size: 16px;">
                    Questions (<span x-text="questionsList.length">{{ count($questions) }}</span>)
                </h5>

                {{-- Empty State --}}
                <template x-if="questionTimingArray.length === 0">
                    <div class="text-center" style="padding: 40px 20px;">
                        <i class="fa fa-question-circle" style="font-size: 48px; color: #AEAEAE; display: block; margin-bottom: 12px;"></i>
                        <p style="color: #AEAEAE; font-size: 15px; margin-bottom: 4px; font-weight: 600;">No questions added yet</p>
                        <p style="color: #AEAEAE; font-size: 13px; margin: 0;">Click "Add Question" or click the progress bar to get started</p>
                    </div>
                </template>

                {{-- Questions grouped by timestamp --}}
                <template x-for="timing in questionTimingArray" :key="timing">
                    <div class="marker-questions" style="margin-bottom: 16px;">
                        {{-- Group header (clickable to load all questions at this time) --}}
                        <div @click="loadModulesAtTimestamp(timing); seekToTimestamp(timing)"
                             style="cursor: pointer; padding: 6px 10px; background: #f4f6f9; border-radius: 6px; margin-bottom: 8px;"
                             onmouseover="this.style.background='#BCEDDA';"
                             onmouseout="this.style.background='#f4f6f9';"
                        >
                            <h6 style="margin: 0; color: #262626; font-weight: 700; font-size: 14px;">
                                <i class="fa fa-clock-o" style="margin-right: 4px; color: #22C284;"></i>
                                Questions at <span x-text="timing"></span>
                                <span style="color: #AEAEAE; font-size: 12px; font-weight: 400;" x-text="'(' + (questionsByTimeData[timing] ? questionsByTimeData[timing].length : 0) + ')'"></span>
                            </h6>
                        </div>

                        {{-- Individual questions under this group --}}
                        <template x-for="(question, qIndex) in (questionsByTimeData[timing] || [])" :key="question.id || qIndex">
                            <div
                                :style="'background: #fff; border: 1px solid #e0e0e0; border-left: 4px solid ' + ((question.question_type || 'multiple_choice') === 'multiple_choice' ? '#22C284' : '#007bff') + '; border-radius: 8px; margin-bottom: 8px; margin-left: 12px; transition: box-shadow 0.15s; overflow: hidden;'"
                                onmouseover="this.style.boxShadow='0 2px 8px #c7c3c3';"
                                onmouseout="this.style.boxShadow='none';"
                            >
                                {{-- COLLAPSED HEADER (always visible, click to toggle) --}}
                                <div
                                    @click="toggleQuestion(question.id || (qIndex + '_' + timing))"
                                    class="d-flex justify-content-between align-items-center"
                                    style="cursor: pointer; padding: 10px 14px; user-select: none;"
                                >
                                    {{-- Left: chevron + Q# + timestamp + truncated text + type pill --}}
                                    <div style="flex: 1; min-width: 0; display: flex; align-items: center; gap: 8px;">
                                        {{-- Chevron --}}
                                        <span
                                            :style="'flex-shrink: 0; font-size: 10px; color: #AEAEAE; transition: transform 0.2s; display: inline-block; transform: ' + (expandedQuestions[question.id || (qIndex + '_' + timing)] ? 'rotate(90deg)' : 'rotate(0deg)')">
                                            &#9658;
                                        </span>

                                        {{-- Timestamp badge --}}
                                        <span style="flex-shrink: 0; background: #f4f6f9; color: #22C284; font-size: 10px; font-weight: 700; border-radius: 4px; padding: 1px 6px; font-family: monospace;"
                                              x-text="question.question_timing || timing"></span>

                                        {{-- Q# + truncated text --}}
                                        <p style="color: #262626; font-size: 13px; margin: 0; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1; min-width: 0;">
                                            <span x-text="'Q' + (qIndex + 1) + ': ' + truncateText(question.question || '', 60)"></span>
                                        </p>

                                        {{-- Type pill --}}
                                        <span
                                            :style="'flex-shrink: 0; background: ' + ((question.question_type || 'multiple_choice') === 'multiple_choice' ? '#22C284' : '#007bff') + '; color: #fff; border-radius: 10px; padding: 1px 8px; font-size: 10px; font-weight: 600;'"
                                            x-text="(question.question_type || 'multiple_choice') === 'multiple_choice' ? 'MC' : 'OE'">
                                        </span>
                                    </div>

                                    {{-- Right: edit + delete buttons --}}
                                    <div style="flex-shrink: 0; margin-left: 8px; display: flex; align-items: center; gap: 2px;">
                                        <button
                                            @click.stop="editQuestion(question); seekToTimestamp(question.question_timing || timing)"
                                            class="btn btn-sm"
                                            style="color: #22C284; background: none; border: none; padding: 2px 6px;"
                                            title="Edit question"
                                        ><i class="fa fa-pencil"></i></button>
                                        <button
                                            @click.stop="deleteQuestionById(question.id, 'delete')"
                                            class="btn btn-sm"
                                            style="color: #dc3545; background: none; border: none; padding: 2px 6px;"
                                            title="Delete question"
                                        ><i class="fa fa-trash"></i></button>
                                    </div>
                                </div>

                                {{-- EXPANDED DETAIL --}}
                                <div
                                    x-show="expandedQuestions[question.id || (qIndex + '_' + timing)]"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 transform -translate-y-1"
                                    x-transition:enter-end="opacity-100 transform translate-y-0"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0"
                                    style="border-top: 1px solid #f0f0f0; padding: 12px 14px; background: #fafafa; display: none;"
                                >
                                    {{-- Full question text (HTML-rendered) --}}
                                    <div style="margin-bottom: 12px;">
                                        <span style="font-size: 11px; font-weight: 700; color: #AEAEAE; text-transform: uppercase; letter-spacing: 0.05em;">Question</span>
                                        <div style="font-size: 13px; color: #262626; line-height: 1.6; margin-top: 4px;" x-html="decodeHtml(question.question || '')"></div>
                                    </div>

                                    {{-- Multiple Choice answers --}}
                                    <template x-if="(question.question_type || 'multiple_choice') === 'multiple_choice'">
                                        <div>
                                            <span style="font-size: 11px; font-weight: 700; color: #AEAEAE; text-transform: uppercase; letter-spacing: 0.05em;">Answer Options</span>
                                            <template x-if="(question.answer || question.answers || []).length === 0">
                                                <p style="font-size: 12px; color: #AEAEAE; margin: 6px 0 0 0;">No answers saved.</p>
                                            </template>
                                            <template x-for="(ans, aIdx) in (question.answer || question.answers || [])" :key="ans.id || aIdx">
                                                <div
                                                    :style="'margin-top: 6px; padding: 6px 10px; border-radius: 6px; font-size: 12px; display: flex; align-items: flex-start; gap: 8px; ' + (isCorrectAnswer(question, ans.id) ? 'background: #e8f9f1; border: 1px solid #22C284;' : 'background: #f4f6f9; border: 1px solid #e0e0e0;')"
                                                >
                                                    {{-- Correct/wrong indicator --}}
                                                    <span :style="'flex-shrink: 0; font-size: 12px; ' + (isCorrectAnswer(question, ans.id) ? 'color: #22C284;' : 'color: #AEAEAE;')">
                                                        <template x-if="isCorrectAnswer(question, ans.id)"><i class="fa fa-check-circle"></i></template>
                                                        <template x-if="!isCorrectAnswer(question, ans.id)"><i class="fa fa-circle-o"></i></template>
                                                    </span>
                                                    {{-- Answer text (HTML-rendered) --}}
                                                    <span :style="isCorrectAnswer(question, ans.id) ? 'color: #1a7a52; font-weight: 600;' : 'color: #555;'"
                                                          x-html="decodeHtml(ans.answer || '')"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </template>

                                    {{-- Open-Ended --}}
                                    <template x-if="(question.question_type || 'multiple_choice') === 'open_end'">
                                        <div style="margin-top: 8px; padding: 8px 12px; background: #eef4ff; border-radius: 6px; border: 1px solid #c7d9f7;">
                                            <span style="font-size: 12px; color: #007bff; font-weight: 600;"><i class="fa fa-pencil-square-o" style="margin-right: 4px;"></i>Open-ended -- free text response</span>
                                        </div>
                                    </template>
                                </div>

                            </div>
                        </template>
                    </div>
                </template>
            </div>

        </div>
    </div>

    <script>
        // Load noUiSlider JS if not already loaded
        if (typeof noUiSlider === 'undefined') {
            let link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.3/nouislider.min.css';
            document.head.appendChild(link);

            let script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.3/nouislider.min.js';
            document.head.appendChild(script);
        }
    </script>
</div>

@push('scripts')
{{-- Load Bootstrap JS + SweetAlert2 + Toastr for the question editor --}}
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof toastr !== 'undefined') {
            toastr.options = { positionClass: 'toast-top-right', timeOut: 3000 };
        }
    });
</script>
@endpush
@endsection
