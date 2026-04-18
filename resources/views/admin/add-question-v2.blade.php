@extends('layouts.admin.master')
@section('content')

@php
    $content = \App\Models\AdminMyContent::where(['video_id' => $video_id, 'id' => $content_id])->first();
    $startTime = $content ? (float)($content->video_start_time ?? 0) : 0;
    $endTime = $content ? (float)($content->video_end_time ?? 0) : 0;

    $questions = \App\Models\AdminQuestion::where([
        'video_id' => $video_id,
        'content_id' => $content_id,
        'admin_id' => auth()->id(),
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

@include('livewire.admin.question-manager')

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof toastr !== 'undefined') {
            toastr.options = { positionClass: 'toast-top-right', timeOut: 3000 };
        }
    });
</script>
@endpush
@endsection
