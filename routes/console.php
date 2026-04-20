<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 | ClassLink roster sync — pulls users/classes/enrollments and upserts.
 */
Artisan::command('classlink:sync', function () {
    $this->info('Starting ClassLink roster sync...');
    try {
        app(\App\Services\ClassLinkRosterSyncService::class)->sync();
        $this->info('ClassLink sync complete.');
    } catch (\Throwable $e) {
        $this->error('Sync failed: '.$e->getMessage());
        return 1;
    }
    return 0;
})->purpose('Sync teachers, students, classes & enrollments from ClassLink');

/*
 | Copy newly added admin curriculum questions to teachers' "My Content" copies.
 */
Artisan::command('curriculum:copy-questions', function () {
    $this->info('Copying new questions from curriculum to teacher content...');
    $copied = 0;
    \App\Models\AdminQuestion::orderBy('id')->chunk(100, function ($adminQs) use (&$copied) {
        foreach ($adminQs as $aq) {
            $contents = \App\Models\MyContent::where('video_id', $aq->video_id)->get(['id', 'user_id']);
            foreach ($contents as $c) {
                $exists = \App\Models\Question::where([
                    'video_id'        => $aq->video_id,
                    'content_id'      => $c->id,
                    'user_id'         => $c->user_id,
                    'question_timing' => $aq->question_timing,
                ])->exists();
                if (! $exists) {
                    $newQ = \App\Models\Question::create([
                        'user_id'    => $c->user_id,
                        'video_id'   => $aq->video_id,
                        'content_id' => $c->id,
                        'question'   => $aq->question,
                        'question_type'      => $aq->question_type,
                        'question_timing'    => $aq->question_timing,
                        'video_duration'     => $aq->video_duration,
                        'progress_bar_filled'=> $aq->progress_bar_filled,
                        'status'             => $aq->status,
                    ]);
                    foreach (\App\Models\AdminAnswer::where('question_id', $aq->id)->get() as $aa) {
                        \App\Models\Answer::create([
                            'question_id' => $newQ->id,
                            'answer'      => $aa->answer,
                            'feedback'    => $aa->feedback,
                            'status'      => $aa->status,
                        ]);
                    }
                    $copied++;
                }
            }
        }
    });
    $this->info("Copied $copied new question(s).");
    return 0;
})->purpose('Copy new admin curriculum questions to existing teacher content');
