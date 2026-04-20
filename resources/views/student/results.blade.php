@extends('layouts.student')
@section('title', 'Results - VLK')
@section('student-content')
<section class="py-[2rem]">
    <div class="max-w-[900px] mx-auto px-[15px]">
        <a href="{{ url('student/dashboard') }}" style="color:#22C284;font-size:14px;font-weight:700;text-decoration:none;">&larr; Back to Dashboard</a>

        {{-- Big score card --}}
        <div class="bg-white rounded shadow p-[2rem] text-center mt-[1rem]" style="border-top:6px solid #22C284;">
            <div style="font-size:72px;font-weight:800;color:#22C284;line-height:1;">{{ $score }}<span style="font-size:32px;">%</span></div>
            <div style="font-size:18px;color:#262626;font-weight:700;margin-top:8px;">
                {{ $correct }} out of {{ $total }} correct
            </div>
            <div style="font-size:14px;color:#666;margin-top:4px;">{{ $answered }} answered / {{ $total }} total</div>
        </div>

        {{-- Per-question breakdown --}}
        <h2 style="font-size:20px;font-weight:700;margin:2rem 0 1rem;">Question Breakdown</h2>
        <div class="space-y-[12px]">
            @foreach($questions as $i => $q)
                @php
                    $answered = $q->answered_question;
                    $isCorrect = $answered && ($answered->answer_status === '1' || $answered->answer_status === 1);
                    $chosenIds = $answered ? (json_decode($answered->answer_id, true) ?: []) : [];
                    $correctIds = is_string($q->correct_answer_id)
                        ? (json_decode($q->correct_answer_id, true) ?: [(int) $q->correct_answer_id])
                        : (array) ($q->correct_answer_id ?? []);
                @endphp
                <div class="bg-white rounded shadow p-[1.25rem]" style="border-left:4px solid {{ $answered ? ($isCorrect ? '#22C284' : '#c84a4a') : '#ddd' }};">
                    <div class="flex items-start gap-[12px]">
                        <div style="width:28px;height:28px;border-radius:50%;background:{{ $answered ? ($isCorrect ? '#22C284' : '#c84a4a') : '#ddd' }};color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0;">
                            {{ $i + 1 }}
                        </div>
                        <div class="flex-1">
                            <div class="prose max-w-none" style="font-weight:600;font-size:15px;margin-bottom:8px;">{!! $q->question !!}</div>

                            @if($q->question_type === 'multiple_choice')
                                <div class="space-y-[6px]">
                                    @foreach($q->answer as $ans)
                                        @php
                                            $isSelected = in_array($ans->id, $chosenIds);
                                            $isAnswerCorrect = in_array($ans->id, $correctIds);
                                        @endphp
                                        <div class="p-[10px] rounded flex items-center gap-[8px]"
                                             style="background:{{ $isSelected && $isAnswerCorrect ? '#e8f7ee' : ($isSelected ? '#fdecec' : ($isAnswerCorrect ? '#e8f7ee' : '#F8F9FB')) }};font-size:14px;">
                                            @if($isSelected && $isAnswerCorrect)
                                                <span style="color:#22C284;font-weight:700;">✓</span>
                                            @elseif($isSelected)
                                                <span style="color:#c84a4a;font-weight:700;">✗</span>
                                            @elseif($isAnswerCorrect)
                                                <span style="color:#22C284;font-weight:700;">✓</span>
                                            @else
                                                <span style="color:#ccc;">•</span>
                                            @endif
                                            <span>{!! $ans->answer !!}</span>
                                            @if($isSelected)<span style="margin-left:auto;font-size:11px;color:#666;font-weight:700;">Your answer</span>@endif
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($q->question_type === 'open_end')
                                <div class="p-[12px] rounded" style="background:#F8F9FB;font-size:14px;">
                                    <div style="font-size:12px;color:#666;font-weight:700;margin-bottom:4px;">Your answer:</div>
                                    <div>{!! $answered?->open_end_answer ? html_entity_decode($answered->open_end_answer) : '<em style="color:#999;">Not answered</em>' !!}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-[2rem]">
            <a href="{{ url('student/dashboard') }}" style="background:#22C284;color:#fff;padding:12px 32px;border-radius:6px;font-weight:700;text-decoration:none;">Back to Dashboard</a>
        </div>
    </div>
</section>
@endsection
