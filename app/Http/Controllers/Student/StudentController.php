<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\AssignToClass;
use App\Models\AssignToStudent;
use App\Models\MyClass;
use App\Models\MyContent;
use App\Models\Question;
use App\Models\StudentAssignment;
use App\Models\StudentClass;
use App\Models\TutorialVideo;
use App\Models\User;
use App\Models\VideoStatistic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    /**
     * Slug router (matches legacy student/{slug} pattern).
     */
    public function index(Request $request, $slug)
    {
        if ($slug == 'profile') {
            return view('student.profile');
        }
        if ($slug == 'home' || $slug == 'dashboard') {
            return $this->dashboard();
        }
        if ($slug == 'my-classes') {
            return $this->myClasses();
        }
        if ($slug == 'tutorials') {
            $videos = Cache::remember('student.tutorials', now()->addMinutes(30), fn() => TutorialVideo::get()->toArray());
            return view('student.tutorials', compact('videos'));
        }
        if ($slug == 'find-class') {
            return view('student.find-class');
        }
        if ($slug == 'quiz') {
            return view('student.quiz');
        }
        return redirect('student/dashboard');
    }

    /**
     * Student dashboard — assignments grouped by Due / No Due / Completed.
     */
    public function dashboard()
    {
        $studentId = Auth::id();
        $cacheKey = "student.dashboard.$studentId";

        $data = Cache::remember($cacheKey, now()->addMinutes(2), function () use ($studentId) {
            $assignments = AssignToStudent::with([
                'students',
            ])
            ->where('student_id', $studentId)
            ->orderBy('id', 'desc')
            ->get();

            // Eager load AssignToClass + content/class metadata in 1 batch
            $assignedIds = $assignments->pluck('assigned_id')->unique()->values()->all();
            $classes = AssignToClass::whereIn('id', $assignedIds)->get()->keyBy('id');
            $contentIds = $classes->pluck('content_id')->unique()->values()->all();
            $contents = MyContent::whereIn('id', $contentIds)->get()->keyBy('id');
            $classMetaIds = $classes->pluck('class_id')->unique()->values()->all();
            $myClasses = MyClass::whereIn('id', $classMetaIds)->get()->keyBy('id');

            $due = [];
            $noDue = [];
            $completed = [];

            foreach ($assignments as $a) {
                $atc = $classes[$a->assigned_id] ?? null;
                if (! $atc) continue;
                $content = $contents[$atc->content_id] ?? null;
                $cls = $myClasses[$atc->class_id] ?? null;

                $card = [
                    'student_assignment_id' => $a->id,
                    'assigned_id'   => $a->assigned_id,
                    'content_id'    => $atc->content_id,
                    'video_id'      => $content?->video_id,
                    'teacher_id'    => $cls?->teacher_id,
                    'class_id'      => $atc->class_id,
                    'class_name'    => $cls?->class_name ?? 'Class',
                    'title'         => $content?->title ?? 'Assignment',
                    'thumbnail'     => $content?->video_id ? "https://img.youtube.com/vi/{$content->video_id}/hqdefault.jpg" : null,
                    'due_date'      => $atc->due_date,
                    'status'        => $a->assignment_status,
                ];

                if ($a->assignment_status === 'completed') {
                    $completed[] = $card;
                } elseif (! empty($atc->due_date)) {
                    $due[] = $card;
                } else {
                    $noDue[] = $card;
                }
            }

            return compact('due', 'noDue', 'completed');
        });

        return view('student.dashboard', $data);
    }

    public function profile()
    {
        return view('student.profile');
    }

    public function editProfile(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:80',
            'last_name'  => 'required|string|max:80',
            'profile_image' => 'nullable|image|max:4096',
        ]);

        $user = User::find(Auth::id());
        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        if ($user->user_type === 'normal' && $request->email) {
            $user->email = $request->email;
        }
        if ($request->mobile_no) {
            $user->mobile_no = $request->mobile_no;
        }

        if ($request->hasFile('profile_image')) {
            $f = $request->file('profile_image');
            $name = time().'_'.preg_replace('/[^A-Za-z0-9_.-]/', '', $f->getClientOriginalName());
            $f->move(public_path('profile-images'), $name);
            $user->profile_image = $name;
        }
        $user->save();

        Cache::forget('student.dashboard.'.Auth::id());
        return back()->with('success', 'Profile updated.');
    }

    public function myClasses()
    {
        $studentId = Auth::id();
        $myClasses = StudentClass::with(['class.teacher'])
            ->where('student_id', $studentId)
            ->orderBy('id', 'desc')
            ->get();
        return view('student.my-classes', compact('myClasses'));
    }

    public function findClass(Request $request)
    {
        if (! $request->class_code) {
            return response()->json(['status' => false]);
        }
        $class = MyClass::where('class_code', $request->class_code)->with('teacher')->first();
        if (! $class) {
            return response()->json(['status' => false, 'class_joined' => 'no']);
        }
        $exists = StudentClass::where(['student_id' => Auth::id(), 'class_id' => $class->id])->exists();
        return response()->json([
            'status' => true,
            'class' => $class,
            'class_joined' => $exists ? 'yes' : 'no',
        ]);
    }

    public function joinClass(Request $request)
    {
        $request->validate(['class_id' => 'required|integer']);
        $studentId = Auth::id();

        $existing = StudentClass::where(['student_id' => $studentId, 'class_id' => $request->class_id])->first();
        if ($existing) {
            return response()->json(['status' => true, 'message' => 'Already joined.']);
        }

        StudentClass::create([
            'student_id' => $studentId,
            'class_id'   => $request->class_id,
        ]);

        // Auto-assign all existing class assignments
        $classAssignments = AssignToClass::where('class_id', $request->class_id)->pluck('id');
        foreach ($classAssignments as $aid) {
            AssignToStudent::firstOrCreate([
                'student_id'  => $studentId,
                'assigned_id' => $aid,
            ]);
        }

        Cache::forget("student.dashboard.$studentId");
        return response()->json(['status' => true, 'message' => 'Class joined successfully!']);
    }

    public function leaveClass(Request $request)
    {
        $request->validate(['class_id' => 'required|integer']);
        StudentClass::where(['student_id' => Auth::id(), 'class_id' => $request->class_id])->delete();
        Cache::forget('student.dashboard.'.Auth::id());
        return response()->json(['status' => true]);
    }

    /**
     * THE MOST IMPORTANT PAGE — student watches video + answers questions.
     * Single eager-loaded query for video + questions + answers + prior-answers.
     */
    public function showAssignment(Request $request, $video_id, $assignment_id)
    {
        $studentId = Auth::id();
        $assignment = AssignToClass::findOrFail($assignment_id);
        $content    = MyContent::findOrFail($assignment->content_id);

        $teacherId  = $content->user_id;

        $questions = Question::with([
                'answer',
                'answered_question' => function ($q) use ($studentId, $assignment_id) {
                    $q->where(['student_id' => $studentId, 'assignment_id' => $assignment_id]);
                },
                'marker',
            ])
            ->where([
                'video_id'   => $video_id,
                'content_id' => $assignment->content_id,
                'user_id'    => $teacherId,
            ])
            ->orderBy('question_timing', 'asc')
            ->get();

        $videoDetail = $this->singleVideo($video_id);

        $studentAssignment = AssignToStudent::firstOrCreate([
            'student_id'  => $studentId,
            'assigned_id' => $assignment_id,
        ]);

        $answeredCount = $questions->filter(fn($q) => $q->answered_question !== null)->count();

        return view('student.assignment', [
            'video_id'           => $video_id,
            'assignment_id'      => (int) $assignment_id,
            'content_id'         => (int) $assignment->content_id,
            'teacher_id'         => $teacherId,
            'class_id'           => $assignment->class_id,
            'video_detail'       => $videoDetail,
            'video_title'        => $content->title ?? ($videoDetail->items[0]->snippet->title ?? 'Assignment'),
            'questions'          => $questions,
            'student_assignment' => $studentAssignment,
            'answered_count'     => $answeredCount,
            'total_questions'    => $questions->count(),
            'prevent_skipping'   => (bool) ($assignment->prevent_skipping ?? false),
            'turn_on_cc'         => (bool) ($assignment->turn_on_cc ?? false),
            'is_completed'       => $studentAssignment->assignment_status === 'completed',
        ]);
    }

    public function saveAssignmentAnswer(Request $request)
    {
        try {
            $studentId = Auth::id();
            $type = $request->question_type;

            if ($type === 'multiple_choice' && empty($request->answer_id)) {
                return response()->json(['status' => false, 'message' => 'Please select an answer.']);
            }

            $answerId = $type === 'open_end'
                ? json_encode([$request->answer_id_open_end ?? null])
                : json_encode((array) $request->answer_id);

            $answerStatus = $type === 'open_end' ? '1' : ($request->answer_status ?? '0');
            $openEndAnswer = $type === 'open_end' ? htmlentities($request->answer_open_end ?? '') : null;

            StudentAssignment::firstOrCreate(
                [
                    'student_id'    => $studentId,
                    'assignment_id' => $request->assignment_id,
                    'question_id'   => $request->question_id,
                ],
                [
                    'class_id'        => $request->class_id,
                    'answer_id'       => $answerId,
                    'open_end_answer' => $openEndAnswer,
                    'answer_status'   => $answerStatus,
                ]
            );

            $totalQ = Question::where([
                'video_id'   => $request->video_id,
                'content_id' => $request->content_id,
                'user_id'    => $request->teacher_id,
            ])->count();

            $answeredQ = StudentAssignment::where([
                'student_id'    => $studentId,
                'assignment_id' => $request->assignment_id,
            ])->count();

            $assignToStudent = AssignToStudent::where([
                'student_id'  => $studentId,
                'assigned_id' => $request->assignment_id,
            ])->first();

            if ($assignToStudent) {
                $assignToStudent->assignment_status = $answeredQ >= $totalQ ? 'completed' : null;
                $assignToStudent->save();
            }

            Cache::forget("student.dashboard.$studentId");

            return response()->json([
                'status'    => true,
                'completed' => $answeredQ >= $totalQ,
                'answered'  => $answeredQ,
                'total'     => $totalQ,
            ]);
        } catch (\Throwable $e) {
            Log::error('saveAssignmentAnswer: '.$e->getMessage());
            return response()->json(['status' => false, 'message' => 'Could not save answer.'], 500);
        }
    }

    public function updateAssignmentPart(Request $request)
    {
        $sa = AssignToStudent::where(['assigned_id' => $request->assignment_id, 'student_id' => Auth::id()])->first();
        if ($sa) {
            $sa->assignment_part = $request->assignment_part;
            $sa->save();
        }
        return response()->json(['status' => true]);
    }

    /**
     * Results page — shows score + per-question breakdown.
     */
    public function results(Request $request, $assignment_id)
    {
        $studentId = Auth::id();
        $assignment = AssignToClass::findOrFail($assignment_id);
        $content    = MyContent::findOrFail($assignment->content_id);

        $questions = Question::with([
                'answer',
                'answered_question' => function ($q) use ($studentId, $assignment_id) {
                    $q->where(['student_id' => $studentId, 'assignment_id' => $assignment_id]);
                },
            ])
            ->where([
                'video_id'   => $content->video_id,
                'content_id' => $assignment->content_id,
                'user_id'    => $content->user_id,
            ])
            ->orderBy('question_timing', 'asc')
            ->get();

        $correct = 0;
        $answered = 0;
        $total = $questions->count();
        foreach ($questions as $q) {
            if ($q->answered_question) {
                $answered++;
                if ($q->answered_question->answer_status === '1' || $q->answered_question->answer_status === 1) {
                    $correct++;
                }
            }
        }

        $score = $total > 0 ? round(($correct / $total) * 100) : 0;

        return view('student.results', compact(
            'questions', 'assignment', 'content', 'correct', 'answered', 'total', 'score', 'assignment_id'
        ));
    }

    public function quiz(Request $request)
    {
        if ($request->isMethod('post')) {
            $code = strtoupper(trim($request->quiz_code ?? ''));
            $assignment = AssignToClass::where('quiz_code', $code)->first();
            if (! $assignment) {
                return back()->with('error', 'Invalid quiz code.');
            }
            $content = MyContent::find($assignment->content_id);
            return redirect("student/assignment/{$content->video_id}/{$assignment->id}");
        }
        return view('student.quiz');
    }

    /**
     * Live mode student endpoint — receives current pushed question.
     */
    public function liveCurrent(Request $request)
    {
        $classId = $request->class_id;
        $cls = MyClass::find($classId);
        if (! $cls || ! $cls->is_live) {
            return response()->json(['status' => false, 'state' => 'ended']);
        }

        $current = \App\Models\LiveAssignmentQuestion::where('class_id', $classId)
            ->orderBy('id', 'desc')->first();

        if (! $current) {
            return response()->json(['status' => true, 'state' => 'waiting']);
        }

        $question = Question::with('answer')->find($current->question_id);
        return response()->json([
            'status'   => true,
            'state'    => $current->status === 'closed' ? 'closed' : 'open',
            'question' => $question,
        ]);
    }

    public function videoStats(Request $request)
    {
        if (! $request->video_id) {
            return response()->json(['status' => false]);
        }
        $stat = VideoStatistic::firstOrNew([
            'video_id' => $request->video_id,
            'user_id'  => Auth::id(),
            'created_at' => date('Y-m-d'),
        ]);
        $stat->watched_count = ($stat->watched_count ?? 0) + 1;
        $stat->save();
        return response()->json(['status' => true]);
    }

    /**
     * YouTube single video lookup with 6-hour cache.
     */
    private function singleVideo($video_id)
    {
        return Cache::remember("yt.video.$video_id", now()->addHours(6), function () use ($video_id) {
            $apiKey = config('services.youtube.api_key');
            $part = 'snippet,contentDetails,statistics';
            $url = "https://www.googleapis.com/youtube/v3/videos?part=$part&id=$video_id&key=$apiKey";
            try {
                $resp = Http::timeout(10)->get($url);
                return json_decode($resp->body());
            } catch (\Throwable $e) {
                Log::warning('YT lookup failed: '.$e->getMessage());
                return (object) ['items' => []];
            }
        });
    }
}
