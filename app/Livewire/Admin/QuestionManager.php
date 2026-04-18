<?php

namespace App\Livewire\Admin;

use App\Models\AdminAnswer;
use App\Models\AdminMyContent;
use App\Models\AdminQuestion;
use App\Models\Marker;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class QuestionManager extends Component
{
    public int $contentId;
    public string $videoId;
    public int $folderId;
    public float $videoStartTime = 0;
    public float $videoEndTime = 0;
    public float $videoDuration = 0;

    // Questions loaded from DB
    public array $questions = [];

    // Grouped by timestamp for sidebar display
    public array $questionsByTime = [];

    // For undo tracking
    public ?int $lastDeletedQuestionId = null;

    public function mount(int $contentId, string $videoId, int $folderId): void
    {
        $this->contentId = $contentId;
        $this->videoId = $videoId;
        $this->folderId = $folderId;

        $content = AdminMyContent::where([
            'video_id' => $videoId,
            'id' => $contentId,
        ])->first();

        if ($content) {
            $this->videoStartTime = (float) ($content->video_start_time ?? 0);
            $this->videoEndTime = (float) ($content->video_end_time ?? 0);
            $this->videoDuration = (float) ($content->video_end_time ?? 0);
        }

        $this->loadQuestions();
    }

    public function loadQuestions(): void
    {
        $this->questions = AdminQuestion::where([
            'video_id' => $this->videoId,
            'content_id' => $this->contentId,
            'admin_id' => Auth::id(),
        ])->with('answer')->orderBy('question_timing', 'asc')->get()->toArray();

        // Build questionsByTime grouping
        $grouped = [];
        foreach ($this->questions as $q) {
            $timing = $q['question_timing'] ?? '00:00:00';
            if (! isset($grouped[$timing])) {
                $grouped[$timing] = [];
            }
            $grouped[$timing][] = $q;
        }
        $this->questionsByTime = $grouped;
    }

    /**
     * Return all questions at a specific timestamp as JSON (for Alpine to load into form modules)
     */
    public function getQuestionsAtTimestamp(float $timestamp): array
    {
        // Convert timestamp (seconds) to HH:MM:SS format used in DB
        $hhmmss = gmdate('H:i:s', (int) $timestamp);

        $questions = AdminQuestion::where([
            'video_id' => $this->videoId,
            'content_id' => $this->contentId,
            'admin_id' => Auth::id(),
            'question_timing' => $hhmmss,
        ])->with('answer')->orderBy('id', 'asc')->get();

        $result = [];
        foreach ($questions as $q) {
            $correctAnswerIds = json_decode($q->correct_answer_id, true) ?? [];
            $answers = [];
            foreach ($q->answer as $ans) {
                $answers[] = [
                    'id' => $ans->id,
                    'text' => html_entity_decode($ans->answer),
                    'is_correct' => in_array($ans->id, $correctAnswerIds),
                ];
            }
            $result[] = [
                'id' => $q->id,
                'question' => html_entity_decode($q->question),
                'question_type' => $q->question_type ?? 'multiple_choice',
                'question_timing' => $q->question_timing,
                'answers' => $answers,
            ];
        }

        return $result;
    }

    /**
     * Handle the batch save from Alpine.js
     */
    public function saveQuestions(array $questionsPayload): array
    {
        try {
            DB::beginTransaction();

            if (empty($questionsPayload)) {
                return ['status' => false, 'message' => 'No questions provided'];
            }

            // Ensure AdminMyContent record exists
            $myContent = AdminMyContent::updateOrCreate(
                [
                    'video_id' => $this->videoId,
                    'admin_id' => Auth::id(),
                    'content_id' => $this->contentId,
                ],
                [
                    'content_id' => $this->contentId,
                    'admin_id' => Auth::id(),
                    'video_id' => $this->videoId,
                    'video_start_time' => $this->videoStartTime,
                    'video_end_time' => $this->videoEndTime > 0 ? $this->videoEndTime : $this->videoDuration,
                ]
            );

            $savedCount = 0;

            foreach ($questionsPayload as $data) {
                if (empty($data['question']) || ! isset($data['question_timing'])) {
                    continue;
                }

                $questionTiming = $data['question_timing'];
                $questionType = $data['question_type'] ?? 'multiple_choice';
                $answersArray = $data['answers'] ?? [];
                $rightAnswersArray = $data['right_answers'] ?? [];

                // Create or find marker
                $marker = Marker::firstOrCreate([
                    'video_id' => $this->videoId,
                    'time' => $questionTiming,
                ]);

                // Build correct_answer_option
                if ($questionType === 'open_end') {
                    $correctAnswerOption = json_encode(['1']);
                } else {
                    $correctAnswerOption = json_encode($rightAnswersArray);
                }

                // Calculate progress bar filled
                $duration = $this->videoEndTime > 0 ? $this->videoEndTime : $this->videoDuration;
                $timeParts = explode(':', $questionTiming);
                $timingSeconds = 0;
                if (count($timeParts) === 3) {
                    $timingSeconds = ((int) $timeParts[0]) * 3600 + ((int) $timeParts[1]) * 60 + ((int) $timeParts[2]);
                } elseif (count($timeParts) === 2) {
                    $timingSeconds = ((int) $timeParts[0]) * 60 + ((int) $timeParts[1]);
                }
                $progressBarFilled = $duration > 0 ? round(($timingSeconds / $duration) * 100, 2) : 0;

                // Create or update question
                if (! empty($data['question_id'])) {
                    $question = AdminQuestion::find($data['question_id']);
                    if (! $question) {
                        $question = new AdminQuestion();
                    }
                } else {
                    $question = new AdminQuestion();
                }

                $question->admin_id = Auth::id();
                $question->video_id = $this->videoId;
                $question->content_id = $myContent->content_id;
                $question->marker_id = $marker->id;
                $question->question = htmlentities($data['question']);
                $question->question_type = $questionType;
                $question->correct_answer_option = $correctAnswerOption;
                $question->question_timing = $questionTiming;
                $question->progress_bar_filled = $progressBarFilled;
                $question->video_duration = $duration;
                $question->status = 'active';
                $question->save();

                // Delete old answers and create new ones
                AdminAnswer::where('question_id', $question->id)->delete();

                if ($questionType === 'multiple_choice' && ! empty($answersArray)) {
                    $rightAnswersIdArray = [];

                    foreach ($answersArray as $index => $answerText) {
                        $answer = AdminAnswer::create([
                            'question_id' => $question->id,
                            'answer' => htmlentities($answerText),
                            'status' => 'active',
                        ]);

                        if (in_array($index + 1, $rightAnswersArray)) {
                            $rightAnswersIdArray[] = $answer->id;
                        }
                    }

                    $question->update([
                        'correct_answer_id' => json_encode($rightAnswersIdArray),
                    ]);
                } else {
                    // Open-ended
                    $answer = AdminAnswer::create([
                        'question_id' => $question->id,
                        'answer' => 'open_end',
                        'status' => 'active',
                    ]);

                    $question->update([
                        'correct_answer_id' => json_encode([$answer->id]),
                    ]);
                }

                $savedCount++;
            }

            DB::commit();

            // Auto-sync to teachers
            try {
                \Artisan::call('questions:copy-new', ['--video_id' => $this->videoId]);
            } catch (\Exception $e) {
                Log::warning('Failed to sync questions to teachers: ' . $e->getMessage());
            }

            $this->loadQuestions();

            return [
                'status' => true,
                'message' => $savedCount . ' question(s) saved successfully!',
                'count' => $savedCount,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving questions: ' . $e->getMessage());

            return ['status' => false, 'message' => 'Error saving questions: ' . $e->getMessage()];
        }
    }

    /**
     * Handle delete/undo/reset
     */
    public function deleteQuestion(int $questionId, string $type = 'delete'): void
    {
        if ($type === 'delete') {
            $question = AdminQuestion::find($questionId);
            if (! $question) {
                $this->dispatch('toast', type: 'error', message: 'Question not found.');

                return;
            }
            $this->lastDeletedQuestionId = $question->id;
            AdminAnswer::where('question_id', $question->id)->delete();
            $question->delete();
            $this->dispatch('toast', type: 'success', message: 'Question deleted.');
        } elseif ($type === 'undo') {
            if (! $this->lastDeletedQuestionId) {
                $this->dispatch('toast', type: 'info', message: 'Nothing to undo.');

                return;
            }
            // Note: without soft deletes, undo cannot restore. We delete the last question as per old behavior.
            $question = AdminQuestion::find($this->lastDeletedQuestionId);
            if ($question) {
                AdminAnswer::where('question_id', $question->id)->delete();
                $question->delete();
            }
            $this->lastDeletedQuestionId = null;
            $this->dispatch('toast', type: 'info', message: 'Undo completed.');
        } elseif ($type === 'reset') {
            $questions = AdminQuestion::where([
                'video_id' => $this->videoId,
                'content_id' => $this->contentId,
                'admin_id' => Auth::id(),
            ])->get();

            foreach ($questions as $question) {
                AdminAnswer::where('question_id', $question->id)->delete();
                $question->delete();
            }

            $this->lastDeletedQuestionId = null;
            $this->dispatch('toast', type: 'success', message: 'All questions have been reset.');
        }

        $this->loadQuestions();
    }

    /**
     * Update question timing when marker is dragged
     */
    public function updateMarkerTime(int $questionId, string $oldTime, string $newTime): array
    {
        try {
            // Update all admin questions at the old timing
            $updated = AdminQuestion::where([
                'video_id' => $this->videoId,
                'question_timing' => $oldTime,
                'admin_id' => Auth::id(),
            ])->update([
                'question_timing' => $newTime,
            ]);

            // Update marker record
            $marker = Marker::where([
                'video_id' => $this->videoId,
                'time' => $oldTime,
            ])->first();

            if ($marker) {
                $marker->time = $newTime;
                $marker->save();
            }

            // Sync to teacher questions table
            Question::where([
                'video_id' => $this->videoId,
                'question_timing' => $oldTime,
            ])->update([
                'question_timing' => $newTime,
            ]);

            $this->loadQuestions();

            return [
                'status' => true,
                'message' => 'Marker time updated successfully',
                'updated_count' => $updated,
            ];
        } catch (\Exception $e) {
            Log::error('Error updating marker time: ' . $e->getMessage());

            return [
                'status' => false,
                'message' => 'Error updating marker time: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Handle video trim - delete all questions and update content times
     */
    public function saveCut(float $startTime, float $endTime): array
    {
        try {
            // Delete all questions for this video
            $questions = AdminQuestion::where([
                'video_id' => $this->videoId,
                'content_id' => $this->contentId,
                'admin_id' => Auth::id(),
            ])->get();

            foreach ($questions as $question) {
                AdminAnswer::where('question_id', $question->id)->delete();
                $question->delete();
            }

            // Update content with new trim times
            $myContent = AdminMyContent::updateOrCreate(
                [
                    'video_id' => $this->videoId,
                    'admin_id' => Auth::id(),
                    'content_id' => $this->contentId,
                ],
                [
                    'admin_id' => Auth::id(),
                    'video_id' => $this->videoId,
                    'video_start_time' => $startTime,
                    'video_end_time' => $endTime,
                ]
            );

            $this->videoStartTime = $startTime;
            $this->videoEndTime = $endTime;

            $this->loadQuestions();

            return [
                'status' => true,
                'message' => 'Cut added successfully!',
                'my_content' => $myContent->toArray(),
            ];
        } catch (\Exception $e) {
            Log::error('Error saving cut: ' . $e->getMessage());

            return ['status' => false, 'message' => 'Error saving cut: ' . $e->getMessage()];
        }
    }

    /**
     * Reset trim to full video duration
     */
    public function resetCut(): array
    {
        try {
            // Delete all questions
            $questions = AdminQuestion::where([
                'video_id' => $this->videoId,
                'content_id' => $this->contentId,
                'admin_id' => Auth::id(),
            ])->get();

            foreach ($questions as $question) {
                AdminAnswer::where('question_id', $question->id)->delete();
                $question->delete();
            }

            // Reset content times
            $myContent = AdminMyContent::updateOrCreate(
                [
                    'video_id' => $this->videoId,
                    'admin_id' => Auth::id(),
                    'content_id' => $this->contentId,
                ],
                [
                    'admin_id' => Auth::id(),
                    'video_id' => $this->videoId,
                    'video_start_time' => 0,
                    'video_end_time' => $this->videoDuration,
                ]
            );

            $this->videoStartTime = 0;
            $this->videoEndTime = $this->videoDuration;

            $this->loadQuestions();

            return [
                'status' => true,
                'message' => 'Cut reset successfully!',
                'my_content' => $myContent->toArray(),
            ];
        } catch (\Exception $e) {
            Log::error('Error resetting cut: ' . $e->getMessage());

            return ['status' => false, 'message' => 'Error resetting cut: ' . $e->getMessage()];
        }
    }

    public function render()
    {
        return view('livewire.admin.question-manager');
    }
}
