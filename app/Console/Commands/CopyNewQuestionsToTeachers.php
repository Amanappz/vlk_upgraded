<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AdminQuestion;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class CopyNewQuestionsToTeachers extends Command
{
    protected $signature = 'questions:copy-new {--video_id= : Copy questions for specific video only}';

    protected $description = 'Copy new admin questions to existing teacher assignments';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Starting to copy new questions from admin to teachers...');

        $videoId = $this->option('video_id');

        if ($videoId) {
            $this->info("Copying questions for video: {$videoId}");
            $this->copyVideoQuestions($videoId);
        } else {
            $this->info("Copying questions for all videos...");
            $videoIds = AdminQuestion::distinct()->pluck('video_id');

            $bar = $this->output->createProgressBar($videoIds->count());
            $bar->start();

            foreach ($videoIds as $vid) {
                $this->copyVideoQuestions($vid);
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
        }

        $this->info('✓ Copy completed!');
        return 0;
    }

    private function copyVideoQuestions($videoId)
    {
        // Get all admin questions for this video
        $adminQuestions = AdminQuestion::where('video_id', $videoId)
            ->with('answer')
            ->get();

        if ($adminQuestions->isEmpty()) {
            $this->line("  No admin questions found for video {$videoId}");
            return;
        }

        $copiedCount = 0;

        // Get all teachers who have at least one question for this video
        $teachers = Question::where('video_id', $videoId)
            ->distinct()
            ->pluck('user_id');

        foreach ($teachers as $teacherId) {
            // Get existing teacher questions for comparison
            $existingTeacherQuestions = Question::where('video_id', $videoId)
                ->where('user_id', $teacherId)
                ->get();

            // Get teacher's content_id for this video (use first question's content_id)
            $teacherContentId = $existingTeacherQuestions->first()->content_id ?? null;

            if (!$teacherContentId) {
                $this->line("  Skipping teacher {$teacherId} - no content_id found");
                continue;
            }

            foreach ($adminQuestions as $adminQuestion) {
                // Check if this question already exists for this teacher
                $exists = false;
                foreach ($existingTeacherQuestions as $tq) {
                    if (trim($tq->question) == trim($adminQuestion->question)) {
                        $exists = true;
                        break;
                    }
                }

                // If question doesn't exist, copy it
                if (!$exists) {
                    $newQuestion = new Question();
                    $newQuestion->user_id = $teacherId;
                    $newQuestion->video_id = $adminQuestion->video_id;
                    $newQuestion->content_id = $teacherContentId; // Use teacher's content_id, not admin's
                    $newQuestion->marker_id = $adminQuestion->marker_id;
                    $newQuestion->question = $adminQuestion->question;
                    $newQuestion->question_type = $adminQuestion->question_type;
                    // Don't copy correct_answer_id yet - will update after copying answers
                    $newQuestion->correct_answer_option = $adminQuestion->correct_answer_option;
                    $newQuestion->question_timing = $adminQuestion->question_timing;
                    $newQuestion->video_duration = $adminQuestion->video_duration;
                    $newQuestion->progress_bar_filled = $adminQuestion->progress_bar_filled;
                    $newQuestion->status = $adminQuestion->status;
                    $newQuestion->save();

                    // Parse admin's correct answer IDs
                    $adminCorrectAnswerIds = json_decode($adminQuestion->correct_answer_id, true);
                    if (!is_array($adminCorrectAnswerIds)) {
                        $adminCorrectAnswerIds = [$adminCorrectAnswerIds];
                    }

                    // Find positions of correct answers in admin's answer list
                    $correctAnswerPositions = [];
                    foreach ($adminQuestion->answer as $index => $adminAnswer) {
                        if (in_array($adminAnswer->id, $adminCorrectAnswerIds)) {
                            $correctAnswerPositions[] = $index;
                        }
                    }

                    // Copy answers and map correct answer IDs
                    $newAnswerIds = [];
                    if ($adminQuestion->answer) {
                        foreach ($adminQuestion->answer as $index => $adminAnswer) {
                            $newAnswerId = DB::table('answers')->insertGetId([
                                'question_id' => $newQuestion->id,
                                'answer' => $adminAnswer->answer,
                                'status' => $adminAnswer->status,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                            $newAnswerIds[$index] = $newAnswerId;
                        }
                    }

                    // Map correct answer IDs to new answer IDs
                    $newCorrectAnswerIds = [];
                    foreach ($correctAnswerPositions as $position) {
                        if (isset($newAnswerIds[$position])) {
                            $newCorrectAnswerIds[] = $newAnswerIds[$position];
                        }
                    }

                    // Update question with mapped correct answer IDs
                    if (!empty($newCorrectAnswerIds)) {
                        $newQuestion->correct_answer_id = json_encode($newCorrectAnswerIds);
                        $newQuestion->save();
                    }

                    $copiedCount++;
                    $this->line("  Copied Admin Q#{$adminQuestion->id} → Teacher {$teacherId} Q#{$newQuestion->id} at {$adminQuestion->question_timing}");
                }
            }
        }

        if ($copiedCount > 0) {
            $this->info("  ✓ Copied {$copiedCount} new question(s) for video {$videoId}");
        } else {
            $this->line("  No new questions to copy for video {$videoId}");
        }
    }
}
