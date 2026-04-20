<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Phase 5 performance indexes — wrapped in try/catch so a single
 * pre-existing or schema-incompatible index never aborts the whole migration.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->safeIndex('users', ['school_id'], 'idx_users_school_id');
        $this->safeIndex('users', ['clever_id'], 'idx_users_clever_id');
        $this->safeIndex('users', ['edlink_id'], 'idx_users_edlink_id');
        $this->safeIndex('users', ['classlink_id'], 'idx_users_classlink_id');

        $this->safeIndex('curriculum_folders', ['parent_folder_id'], 'idx_curr_folders_parent');
        $this->safeIndex('curriculum_folders', ['state_id'], 'idx_curr_folders_state');

        $this->safeIndex('curriculum_folder_videos', ['video_id'], 'idx_curr_videos_video_id');
        $this->safeIndex('curriculum_folder_videos', ['folder_id'], 'idx_curr_videos_folder_id');

        $this->safeIndex('my_classes', ['teacher_id'], 'idx_my_classes_teacher');
        $this->safeIndex('my_classes', ['class_code'], 'idx_my_classes_code');
        $this->safeIndex('my_classes', ['is_live'], 'idx_my_classes_live');

        $this->safeIndex('student_classes', ['student_id'], 'idx_student_classes_student');
        $this->safeIndex('student_classes', ['class_id'], 'idx_student_classes_class');

        $this->safeIndex('questions', ['video_id'], 'idx_questions_video');
        $this->safeIndex('questions', ['content_id'], 'idx_questions_content');
        $this->safeIndex('questions', ['question_timing'], 'idx_questions_timing');
        $this->safeIndex('questions', ['user_id'], 'idx_questions_user');

        $this->safeIndex('assign_to_classes', ['class_id'], 'idx_assign_class');
        $this->safeIndex('assign_to_classes', ['content_id'], 'idx_assign_content');
        $this->safeIndex('assign_to_classes', ['teacher_id'], 'idx_assign_teacher');

        $this->safeIndex('assign_to_students', ['student_id'], 'idx_assign_student');
        $this->safeIndex('assign_to_students', ['assigned_id'], 'idx_assign_assigned');

        $this->safeIndex('student_assignments', ['student_id'], 'idx_sa_student');
        $this->safeIndex('student_assignments', ['assignment_id'], 'idx_sa_assignment');
        $this->safeIndex('student_assignments', ['question_id'], 'idx_sa_question');

        $this->safeIndex('my_contents', ['user_id'], 'idx_mc_user');
        $this->safeIndex('my_contents', ['video_id'], 'idx_mc_video');

        $this->safeIndex('blogs', ['folder_id'], 'idx_blogs_folder');

        $this->safeIndex('video_statistics', ['video_id', 'user_id'], 'idx_vs_video_user');

        $this->safeIndex('answers', ['question_id'], 'idx_answers_question');

        $this->safeIndex('markers', ['video_id'], 'idx_markers_video');
    }

    public function down(): void
    {
        // No-op — indexes are non-destructive; drop manually if needed.
    }

    private function safeIndex(string $table, array $cols, string $name): void
    {
        try {
            if (! Schema::hasTable($table)) return;
            foreach ($cols as $c) {
                if (! Schema::hasColumn($table, $c)) return;
            }
            Schema::table($table, function (Blueprint $t) use ($cols, $name) {
                $t->index($cols, $name);
            });
        } catch (\Throwable $e) {
            // Swallow — index probably already exists or schema mismatch.
        }
    }
};
