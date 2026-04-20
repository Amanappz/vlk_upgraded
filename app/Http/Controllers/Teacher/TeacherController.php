<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\Question;
use App\Models\Answer;
use App\Models\MyContent;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\TeacherGradeSubject;
use App\Models\MyClass;
use App\Models\Folder;
use App\Models\FolderVideo;
use App\Models\AssignToClass;
use App\Models\AssignToClassQuizz;
use App\Models\AssignToClassFile;
use App\Models\AssignToStudent;
use App\Models\AssignToStudentQuizz;
use App\Models\AssignToStudentFile;
use App\Models\StudentClass;
use App\Models\StudentAssignment;
use App\Models\CurriculumFolder;
use App\Models\CurriculumFolderVideo;
use App\Models\CurriculumFolderFile;
use App\Models\MyContentFolderFile;
use App\Models\AdminMyContent;
use App\Models\AdminQuestion;
use App\Models\AdminAnswer;
use App\Models\SubscriptionPlan;
use App\Models\TeacherSubscription;
use App\Models\TutorialVideo;
use App\Models\VideoStatistic;
use App\Models\LiveVideoStatistic;
use App\Models\DistrictSchoolUser;
use App\Models\FileActionLog;
use App\Models\LiveClassStudent;
use App\Models\LiveAssignmentQuestion;
use App\Models\Review;
use App\Models\HomeSlide;
use App\Models\StatesDeletedFolder;
use App\Models\StatesDeletedFile;
use App\Models\AboutUsUpperSetting;
use App\Models\Marker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use DateTime;
use DateInterval;
use Illuminate\Support\Facades\Cache;
use App\Exports\GradeBookExport;

class TeacherController extends Controller
{
    public function index(Request $request, $slug)
    {
        if ($slug == 'dashboard') {
            $video_lists = $this->videoLists('Cell Wall', null);
            // Preload my_contents + question counts in 2 queries to kill N+1 on the dashboard view.
            $videoIds = [];
            foreach ($video_lists['videos_lists'] as $v) {
                if (isset($v->items[0]->id)) $videoIds[] = $v->items[0]->id;
            }
            preloadVideoMeta($videoIds);
            return view('teacher.dashboard', compact('video_lists'));
        } elseif ($slug == 'curriculum') {
            $folders = Folder::where(['teacher_id' => Auth::user()->id, 'parent_folder_id' => 1])->get()->toArray();
            $folder_videos = FolderVideo::where('user_id', Auth::user()->id)->where('folder_id', '!=', 1)->pluck('content_id')->toArray();
            $my_contents = MyContent::where('user_id', Auth::user()->id)->whereNotIn('id', $folder_videos)->get()->toArray();
            $my_content_files = MyContentFolderFile::where(['teacher_id' => Auth::user()->id, 'folder_id' => 1])->get()->toArray();
            $video_details = [];
            if (!empty($my_contents)) {
                foreach ($my_contents as $key => $my_content) {
                    $video_details[] = $this->singleVideo($my_content['video_id']);
                }
            }
            $curriculums = CurriculumFolder::where('parent_folder_id', '=', null)->get()->toArray();
            return view('teacher.curriculum-listing', compact('video_details', 'folders', 'my_contents', 'my_content_files', 'curriculums'));
        } elseif ($slug == 'profile') {
            $grades = Grade::get()->toArray();
            $subjects = Subject::get()->toArray();
            $teacher_grades_id = TeacherGradeSubject::where('teacher_id', Auth::user()->id)->pluck('grade_id')->toArray();
            $teacher_subjects_id = TeacherGradeSubject::where('teacher_id', Auth::user()->id)->pluck('subject_id')->toArray();
            $is_district_user = DistrictSchoolUser::where('user_id', Auth::user()->id)->first();
            return view('teacher.profile', compact('grades', 'subjects', 'teacher_grades_id', 'teacher_subjects_id', 'is_district_user'));
        } elseif ($slug == 'home') {
            // Public homepage — redirect to dashboard until Milestone 6 builds the home view
            return redirect('teacher/dashboard');
        } elseif ($slug == 'my-classes') {
            $grades = Grade::get()->toArray();
            $subjects = Subject::get()->toArray();
            return view('teacher.my-classes', compact('grades', 'subjects'));
        } elseif ($slug == 'search') {
            $video_lists = $this->videoLists($request->value, null);
            $search_view = view('teacher.partials.search-video-list', compact('video_lists'))->render();
            return response()->json([
                'message' => 'Search successfully !!',
                'status' => true,
                'data' => $search_view,
                'next_page_token' => $video_lists['next_page_token'],
            ]);
        } elseif ($slug == 'see-more') {
            if ($request->search) {
                $search = $request->search;
            } else {
                $search = 'Cell Wall';
            }
            $video_lists = $this->videoLists($search, $request->value);
            $see_more_view = view('teacher.partials.search-video-list', compact('video_lists'))->render();
            return response()->json([
                'message' => 'Video get successfully !!',
                'status' => true,
                'data' => $see_more_view,
                'next_page_token' => $video_lists['next_page_token'],
            ]);
        } elseif ($slug == 'grade-book') {
            $classes = MyClass::where('teacher_id', Auth::user()->id)->get()->toArray();

            $school_years = [];
            for ($i = env('SCHOOL_START_YEAR'); $i <= date('Y'); $i++) {
                if (date('Y') == $i && date('n') >= 8 && date('j') >= 1) {
                    $school_years[] = $i;
                } elseif (date('Y') != $i) {
                    $school_years[] = $i;
                }
            }

            $school_years = array_reverse($school_years);

            $start_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_START'), 10));
            $end_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_END'), 10));

            if (!empty($school_years)) {
                $school_year_periods = [];
                foreach ($school_years as $key => $school_year) {
                    $future_year = $school_year + 1;
                    $start_date = $start_month . ' ' . env('SCHOOL_DAY_START') . ',' . $school_year;
                    $end_date = $end_month . ' ' . env('SCHOOL_DAY_END') . ',' . $future_year;
                    $school_year_period['school_year_period'] = $start_date . ' - ' . $end_date;
                    $school_year_period['year'] = $school_year;
                    $school_year_periods[] = $school_year_period;
                }
            }
            return view('teacher.grade-book', compact('classes', 'school_year_periods'));
        } elseif ($slug == 'subscription-plans') {
            $teacher_subscription = TeacherSubscription::where('teacher_id', Auth::user()->id)->first();
            $subscription_plans = SubscriptionPlan::where('status', 'active')->get()->toArray();
            $is_district_user = DistrictSchoolUser::where('user_id', Auth::user()->id)->first();
            return view('teacher.subscription-plans', compact('subscription_plans', 'teacher_subscription', 'is_district_user'));
        } elseif ($slug == 'tutorials') {
            $videos = TutorialVideo::get()->toArray();
            return view('teacher.tutorials', compact('videos'));
        } elseif ($slug == 'other-videos') {
            $cachefile = 'other_videos.json';
            $cachetime = 86400;
            $cache_expired = false;

            if (file_exists($cachefile) && time() - $cachetime < filemtime($cachefile)) {
                $cache_expired = false;
                $json_file = \Illuminate\Support\Facades\File::get($cachefile);
                $array_decoded = (array) json_decode($json_file);
            } else {
                $array_decoded = [];
                $cache_expired = true;
            }

            $other_contents = MyContent::join('users', 'my_contents.user_id', '=', 'users.id')
                ->where('users.deleted_at', null)
                ->where('my_contents.user_id', '!=', 9)
                ->where('my_contents.user_id', '!=', Auth::user()->id)
                ->where('my_contents.status', 'active')
                ->where('my_contents.deleted_at', null)
                ->select('my_contents.*')
                ->get();

            if ($cache_expired === true || count($other_contents) != count($array_decoded) || !Cache::has('view')) {
                $other_content_video_id = MyContent::join('users', 'my_contents.user_id', '=', 'users.id')
                    ->where('users.deleted_at', null)
                    ->where('my_contents.user_id', '!=', 9)
                    ->where('my_contents.user_id', '!=', Auth::user()->id)
                    ->where('my_contents.status', 'active')
                    ->where('my_contents.deleted_at', null)
                    ->pluck('my_contents.video_id')
                    ->toArray();
                $videos_chunks = array_chunk($other_content_video_id, 50, true);

                $video_details_data = [];
                $apiKey = config('services.youtube.api_key');
                $part = 'snippet,contentDetails,statistics';

                foreach ($videos_chunks as $key => $videos_chunk) {
                    $video_ids = implode(',', $videos_chunk);
                    $video_info_url = "https://www.googleapis.com/youtube/v3/videos?part=$part&id=$video_ids&key=$apiKey";
                    $response = Http::get($video_info_url);
                    $video_detail = json_decode($response);
                    if (isset($video_detail->items)) {
                        foreach ($video_detail->items as $item) {
                            $video_details_data[] = $item;
                        }
                    }
                }

                $json_data = json_encode($video_details_data);
                file_put_contents($cachefile, $json_data);

                $view = view('teacher.other-content', compact('video_details_data', 'other_contents'))->render();
                Cache::put('view', $view, $cachetime);
                return $view;
            } else {
                return Cache::get('view');
            }
        }

        return abort(404);
    }

    /**
     * YouTube video search
     */
    /**
     * YouTube search — uses batched videos endpoint (1 HTTP call instead of N+1)
     * and caches results for 1 hour.
     */
    private function videoLists($keywords, $next_page_token)
    {
        $cacheKey = 'yt_search_'.md5($keywords.'|'.$next_page_token);
        return Cache::remember($cacheKey, now()->addHour(), function () use ($keywords, $next_page_token) {
            $apiKey = config('services.youtube.api_key');
            $searchUrl = "https://www.googleapis.com/youtube/v3/search?part=snippet&videoDuration=any&maxResults=20&regionCode=US&type=video&key=$apiKey&q=".urlencode($keywords)."&pageToken=$next_page_token";

            try {
                $resp = Http::timeout(10)->get($searchUrl);
                $search = json_decode($resp->body());
            } catch (\Throwable $e) {
                return ['videos_lists' => [], 'next_page_token' => ''];
            }

            $videoIds = [];
            if (isset($search->items)) {
                foreach ($search->items as $item) {
                    if (isset($item->id->videoId)) $videoIds[] = $item->id->videoId;
                }
            }

            // Batch lookup — single HTTP call for up to 50 video IDs
            $videoInfoArray = [];
            if (! empty($videoIds)) {
                $idsCsv = implode(',', $videoIds);
                $batchUrl = "https://www.googleapis.com/youtube/v3/videos?part=snippet,contentDetails,statistics&id=$idsCsv&key=$apiKey";
                try {
                    $batchResp = Http::timeout(10)->get($batchUrl);
                    $batch = json_decode($batchResp->body());
                    if (isset($batch->items)) {
                        // Wrap each item to mimic the legacy per-video response shape (->items[0])
                        foreach ($batch->items as $item) {
                            $videoInfoArray[] = (object) ['items' => [$item]];
                        }
                    }
                } catch (\Throwable $e) {
                    // fall through with empty
                }
            }

            return [
                'videos_lists' => $videoInfoArray,
                'next_page_token' => $search->nextPageToken ?? '',
            ];
        });
    }

    /**
     * Get single video details from YouTube API — cached 6 hours.
     */
    private function singleVideo($video_id)
    {
        return Cache::remember("yt.single.$video_id", now()->addHours(6), function () use ($video_id) {
            $apiKey = config('services.youtube.api_key');
            $url = "https://www.googleapis.com/youtube/v3/videos?part=snippet,contentDetails,statistics&id=$video_id&key=$apiKey";
            try {
                $resp = Http::timeout(10)->get($url);
                return json_decode($resp->body());
            } catch (\Throwable $e) {
                return (object) ['items' => []];
            }
        });
    }

    /**
     * Show video with questions
     */
    public function showVideo(Request $request, $id, $slug, $content_id)
    {
        $video_detail = $this->singleVideo($id);
        $my_content = MyContent::where(['video_id' => $id, 'user_id' => Auth::user()->id])->first();

        if ($slug == 'add-question') {
            $assign_to_class = \App\Models\AssignToClass::where('content_id', $content_id)->pluck('id');
            $folder_id = 0;
            $video_id_str = $id;
            return view('teacher.add-question', [
                'video_detail' => $video_detail,
                'my_content' => $my_content,
                'content_id' => (int) $content_id,
                'video_id' => $video_id_str,
                'folder_id' => (int) $folder_id,
                'assign_to_class' => $assign_to_class,
            ]);
        } elseif ($slug == 'show') {
            $questions = Question::where(['video_id' => $id, 'content_id' => $content_id, 'user_id' => Auth::user()->id])->orderBy('question_timing', 'asc')->get()->toArray();
            $markers = Marker::where(['video_id' => $id])->get()->toArray();
            return view('teacher.show-video', compact('video_detail', 'my_content', 'questions', 'markers', 'content_id'));
        } elseif ($slug == 'live-mode') {
            $class = AssignToClass::where('id', $content_id)->first();
            $class_info = MyClass::where('id', $class->class_id)->first();
            $assignment_id = $content_id;
            $content_id_param = $request->content_id;
            $class_students = StudentClass::with('student')->where('class_id', $class->class_id)->get();
            return view('teacher.live-class', compact('class_info', 'class', 'content_id_param', 'video_detail', 'assignment_id', 'class_students'));
        } elseif ($slug == 'live-assignment') {
            $assignment_id = $request->assignment_id;
            $class = AssignToClass::where('id', $assignment_id)->first();
            return view('teacher.live-assignment', compact('video_detail', 'my_content', 'class', 'assignment_id'));
        }

        return abort(404);
    }

    public function getLiveAddedQuestion(Request $request, $question_id)
    {
        $added_question = Question::where('id', $question_id)->with('answer')->first()->toArray();
        LiveAssignmentQuestion::updateOrCreate(
            [
                'class_id' => $request->class_id,
                'assignment_id' => $request->assignmentt_id
            ],
            [
                'class_id' => $request->class_id,
                'assignment_id' => $request->assignmentt_id,
                'question_id' => $question_id,
                'status' => $request->status
            ]
        );
        return response()->json([
            'message' => 'Question added successfully!!',
            'status' => true,
            'question' => $added_question
        ]);
    }

    public function setClassIsLive(Request $request)
    {
        if (isset($request->class_id) && isset($request->assignment_id) && isset($request->current_time)) {
            $class = MyClass::where('id', $request->class_id)->first();
            $class->is_live = $request->current_time;
            $class->live_assignment_id = $request->assignment_id;
            $class->assignment_live = $request->assignment_live;
            $class->save();

            $live_class_students = LiveClassStudent::with('student')->where(['class_id' => $request->class_id, 'assignment_id' => $request->assignment_id])->get();
            $live_assignment_question = LiveAssignmentQuestion::where(['class_id' => $request->class_id, 'assignment_id' => $request->assignment_id])->first();
            $question_response_view = null;
            $assignment_questions = null;

            if ($live_assignment_question !== null && $live_assignment_question->question_id !== null) {
                $student_assignment = StudentAssignment::where([
                    'class_id' => $request->class_id,
                    'assignment_id' => $request->assignment_id,
                    'question_id' => $live_assignment_question->question_id
                ])->get()->toArray();

                if (isset($request->status) && $request->status == 'debate') {
                    $question = Question::where('id', $live_assignment_question->question_id)->first();
                    if ($question->question_type != 'open_end') {
                        $assignment_questions = Question::where('id', $live_assignment_question->question_id)->with(['answer', 'answered_question'])->first();
                    }
                }
            } else {
                $student_assignment = [];
            }

            return response()->json([
                'message' => 'Class set live successfully.',
                'status' => true,
                'live_students' => $live_class_students,
                'student_assignment' => $student_assignment,
                'question_response_view' => $question_response_view,
                'assignment_questions' => $assignment_questions
            ]);
        } else {
            return response()->json(['message' => 'Something went wrong.', 'status' => false]);
        }
    }

    public function exitLiveMode(Request $request)
    {
        if (isset($request->class_id) && isset($request->assignment_id)) {
            $class = MyClass::where('id', $request->class_id)->first();
            $class->is_live = null;
            $class->live_assignment_id = null;
            $class->assignment_live = 'no';
            $class->save();

            LiveAssignmentQuestion::where('class_id', $request->class_id)->where('assignment_id', $request->assignment_id)->delete();
            LiveClassStudent::where('class_id', $request->class_id)->where('assignment_id', $request->assignment_id)->delete();

            return response()->json(['message' => 'Exit live mode successfully.', 'status' => true]);
        } else {
            return response()->json(['message' => 'Something went wrong.', 'status' => false]);
        }
    }

    public function removeStudentLiveMode(Request $request)
    {
        if (isset($request->student_id)) {
            $live_student = LiveClassStudent::where('student_id', $request->student_id)->first();
            if ($live_student) {
                $live_student->status = 'out';
                $live_student->save();
            }
            return response()->json(['message' => 'Student removed.', 'status' => true]);
        } else {
            return response()->json(['message' => 'Something went wrong.', 'status' => false]);
        }
    }

    public function updateAssignmentPart(Request $request)
    {
        if (isset($request->students_id) && !empty($request->students_id)) {
            foreach ($request->students_id as $key => $student) {
                $student_assignment = AssignToStudent::where(['assigned_id' => $request->assignment_id, 'student_id' => $student])->first();
                if ($student_assignment && ($request->assignment_part > $student_assignment->assignment_part || $student_assignment->assignment_part == null)) {
                    $student_assignment->assignment_part = $request->assignment_part;
                    $student_assignment->save();
                }
            }
            return response()->json([
                'message' => 'Assignment Part updated successfully!!',
                'status' => true,
                'data' => $request->assignment_part
            ]);
        }
    }

    /**
     * Get folder content (My Content sub-folder view)
     */
    public function getFolderContent($folder_id)
    {
        $parent_folder_exist = 1;
        $parent_folders = [];
        $folder_detail = Folder::where('id', $folder_id)->first();
        $parent_folders[] = $folder_detail;

        while ($parent_folder_exist > 0) {
            $parent_folder_detail = Folder::where('id', $folder_detail->parent_folder_id)->first();
            if ($parent_folder_detail) {
                $parent_folders[] = $parent_folder_detail;
                $folder_detail = $parent_folder_detail;
            } else {
                $parent_folder_exist = 0;
            }
        }

        $folders = Folder::where(['teacher_id' => Auth::user()->id, 'parent_folder_id' => $folder_id])->get()->toArray();
        $folder_videos = FolderVideo::where('user_id', Auth::user()->id)->where('folder_id', $folder_id)->pluck('content_id')->toArray();
        $my_contents = MyContent::where('user_id', Auth::user()->id)->whereIn('id', $folder_videos)->get()->toArray();
        $my_content_files = MyContentFolderFile::where(['teacher_id' => Auth::user()->id, 'folder_id' => $folder_id])->get()->toArray();

        $video_details = [];
        if (!empty($my_contents)) {
            foreach ($my_contents as $key => $my_content) {
                $video_details[] = $this->singleVideo($my_content['video_id']);
            }
        }

        return view('teacher.folder-content', compact('video_details', 'folders', 'parent_folders', 'folder_id', 'my_contents', 'my_content_files'));
    }

    /**
     * Create folder
     */
    public function createFolder(Request $request)
    {
        if ($request->folder_name && $request->parent_folder_id) {
            $folder = new Folder();
            $folder->folder_name = $request->folder_name;
            $folder->parent_folder_id = $request->parent_folder_id;
            $folder->teacher_id = Auth::user()->id;
            $folder->save();

            return response()->json(['message' => 'Folder Created successfully!!', 'status' => true]);
        }
    }

    /**
     * Move content to folder
     */
    public function moveToFolder(Request $request)
    {
        if (!empty($request->folder_id_array)) {
            foreach ($request->folder_id_array as $key => $folder_id) {
                $folder = Folder::where('id', $folder_id)->first();
                $folder->parent_folder_id = $request->folder_id;
                $folder->save();
            }
        }

        if ($request->folder_id && !empty($request->video_id_array)) {
            foreach ($request->video_id_array as $key => $video_id) {
                $folder_video_exist = FolderVideo::where(['video_id' => $video_id, 'content_id' => $request->content_id_array[$key], 'user_id' => Auth::user()->id])->first();
                if ($folder_video_exist) {
                    $folder_video_exist->delete();
                }
                if ($request->folder_id) {
                    $folder_video = new FolderVideo();
                    $folder_video->folder_id = $request->folder_id;
                    $folder_video->user_id = Auth::user()->id;
                    $folder_video->video_id = $video_id;
                    $folder_video->content_id = $request->content_id_array[$key];
                    $folder_video->save();
                }
            }
        }

        if ($request->folder_id && isset($request->file_id_array) && !empty($request->file_id_array)) {
            foreach ($request->file_id_array as $key => $file_id) {
                $folder_file_exist = MyContentFolderFile::where(['id' => $file_id, 'teacher_id' => Auth::user()->id])->first();
                $folder_file_exist->folder_id = $request->folder_id;
                $folder_file_exist->save();
            }
        }

        return response()->json(['message' => 'Moved successfully!!', 'status' => true]);
    }

    /**
     * Get folders (AJAX for modal)
     */
    public function getFolders(Request $request)
    {
        $folders = Folder::where(['teacher_id' => Auth::user()->id, 'parent_folder_id' => $request->parent_folder_id ?? 1])->get()->toArray();
        return response()->json(['message' => 'Folders get successfully!!', 'status' => true, 'folders' => $folders]);
    }

    /**
     * Delete content and/or folders
     */
    public function deleteMyContentFolders(Request $request)
    {
        if (isset($request->content_id_array) && !empty($request->content_id_array)) {
            foreach ($request->content_id_array as $key => $content_id) {
                $my_content = MyContent::where(['id' => $content_id, 'user_id' => Auth::user()->id])->first();
                if ($my_content) {
                    $my_content->delete();
                }
            }
        }

        if (isset($request->folder_id_array) && !empty($request->folder_id_array)) {
            foreach ($request->folder_id_array as $key => $folder_id) {
                if ($folder_id != 1) {
                    Folder::where(['id' => $folder_id, 'teacher_id' => Auth::user()->id])->delete();
                    $folder_videos = FolderVideo::where(['folder_id' => $folder_id, 'user_id' => Auth::user()->id])->first();
                    if ($folder_videos) {
                        MyContent::where(['user_id' => Auth::user()->id, 'video_id' => $folder_videos->content_id])->delete();
                        $folder_videos->delete();
                    }
                }
            }
        }

        return response()->json(['message' => 'Deleted successfully!!', 'status' => true]);
    }

    /**
     * Upload file to folder
     */
    public function uploadFile(Request $request)
    {
        $folder_path = public_path('teacher/files');

        if ($request->file('file')) {
            $file = request()->file('file');
            $file_first_name = $file->getClientOriginalName();
            $file_name = time() . '.' . $file->getClientOriginalExtension();
            $file->move($folder_path, $file_name);

            $folder_file = new MyContentFolderFile();
            $folder_file->folder_id = $request->folder_id;
            $folder_file->teacher_id = Auth::user()->id;
            $folder_file->file = $file_name;
            $folder_file->file_name = $file_first_name;
            $folder_file->save();

            return response()->json(['message' => 'File uploaded successfully!!', 'status' => true]);
        }
    }

    /**
     * Edit file name/link
     */
    public function editFile(Request $request)
    {
        if ($request->file_id && $request->file_name) {
            $file = MyContentFolderFile::where(['id' => $request->file_id, 'teacher_id' => Auth::user()->id])->first();
            $file->file_name = $request->file_name;
            $file->link = $request->link;
            $file->save();

            return response()->json(['data' => $file, 'message' => 'File edited successfully!!', 'status' => true]);
        }
    }

    /**
     * Delete file
     */
    public function deleteFile(Request $request)
    {
        if (isset($request->file_id)) {
            $folder_path = public_path('teacher/files');
            $file = MyContentFolderFile::where(['id' => $request->file_id, 'teacher_id' => Auth::user()->id])->first();
            if ($file && file_exists($folder_path . '/' . $file->file)) {
                \Illuminate\Support\Facades\File::delete($folder_path . '/' . $file->file);
            }
            if ($file) {
                $file->delete();
                AssignToClassQuizz::where(['file_id' => $request->file_id, 'teacher_id' => Auth::user()->id])->delete();
            }
        }

        return response()->json(['message' => 'File Deleted successfully!!', 'status' => true]);
    }

    /**
     * Copy video from curriculum to My Content
     */
    public function copyVideo(Request $request)
    {
        if (!empty($request->video_id_array) && !empty($request->video_duration_array)) {
            foreach ($request->video_id_array as $key => $content_id) {
                $curriculum_video = CurriculumFolderVideo::where('id', $content_id)->first();
                if (!$curriculum_video) continue;

                $video_id = $curriculum_video->video_id;
                list($m, $s) = explode(':', $request->video_duration_array[$key]);
                $seconds = ($m * 60) + $s;

                $admin_content = AdminMyContent::where('content_id', $content_id)->first();
                if ($admin_content) {
                    $start_time = $admin_content->video_start_time;
                    $end_time = $admin_content->video_end_time;
                } else {
                    $start_time = 0;
                    $end_time = $seconds;
                }

                $my_content_exist = MyContent::where(['video_id' => $video_id, 'user_id' => Auth::user()->id])->first();
                if (!$my_content_exist) {
                    $my_content = new MyContent();
                    $my_content->video_id = $video_id;
                    $my_content->user_id = Auth::user()->id;
                    $my_content->video_duration = $seconds;
                    $my_content->video_start_time = $start_time;
                    $my_content->video_end_time = $end_time;
                    $my_content->save();

                    // Copy admin questions
                    $admin_questions = AdminQuestion::where(['video_id' => $video_id, 'content_id' => $content_id])->get();
                    foreach ($admin_questions as $admin_question) {
                        $question = new Question();
                        $question->video_id = $video_id;
                        $question->content_id = $my_content->id;
                        $question->user_id = Auth::user()->id;
                        $question->question = $admin_question->question;
                        $question->video_time = $admin_question->video_time;
                        $question->type = $admin_question->type;
                        $question->save();

                        // Copy admin answers
                        $admin_answers = \App\Models\AdminAnswer::where('question_id', $admin_question->id)->get();
                        foreach ($admin_answers as $admin_answer) {
                            $answer = new Answer();
                            $answer->question_id = $question->id;
                            $answer->answer = $admin_answer->answer;
                            $answer->is_correct = $admin_answer->is_correct;
                            $answer->feedback = $admin_answer->feedback ?? '';
                            $answer->save();
                        }

                        // Create marker
                        $marker_exist = Marker::where(['video_id' => $video_id, 'content_id' => $my_content->id, 'user_id' => Auth::user()->id, 'time' => $admin_question->video_time])->first();
                        if (!$marker_exist) {
                            $marker = new Marker();
                            $marker->video_id = $video_id;
                            $marker->content_id = $my_content->id;
                            $marker->user_id = Auth::user()->id;
                            $marker->time = $admin_question->video_time;
                            $marker->save();
                        }
                    }
                }
            }
        }

        return response()->json(['message' => 'Video copied successfully!!', 'status' => true]);
    }

    /**
     * Browse admin curriculum content (folders/videos/files within a curriculum)
     */
    public function getCurriculumContent($folder_id)
    {
        $parent_folder_exist = 1;
        $parent_folders = [];
        $deleted_folders_id = StatesDeletedFolder::where(['state_id' => Auth::user()->state_id])->pluck('folder_id')->toArray();
        $deleted_files_id = StatesDeletedFile::where(['state_id' => Auth::user()->state_id])->pluck('file_id')->toArray();

        $folder_detail = CurriculumFolder::where('id', $folder_id)->whereNotIn('id', $deleted_folders_id)->first();
        $parent_folders[] = $folder_detail;

        while ($parent_folder_exist > 0) {
            $parent_folder_detail = CurriculumFolder::where('id', $folder_detail->parent_folder_id)->whereNotIn('id', $deleted_folders_id)->first();
            if ($parent_folder_detail) {
                $parent_folders[] = $parent_folder_detail;
                $folder_detail = $parent_folder_detail;
            } else {
                $parent_folder_exist = 0;
            }
        }

        $folders = CurriculumFolder::where(['parent_folder_id' => $folder_id])->whereNotIn('id', $deleted_folders_id)->orderBy('folder_index', 'asc')->get()->toArray();
        $folder_videos = CurriculumFolderVideo::where('folder_id', $folder_id)->pluck('video_id')->toArray();
        $content_ids = CurriculumFolderVideo::where('folder_id', $folder_id)->pluck('id')->toArray();
        $admin_ids = CurriculumFolderVideo::where('folder_id', $folder_id)->pluck('admin_id')->toArray();
        $content_files = CurriculumFolderFile::where('folder_id', $folder_id)->whereNotIn('id', $deleted_files_id)->get()->toArray();
        $subscription = TeacherSubscription::where(['teacher_id' => Auth::user()->id, 'status' => 'active'])->first();

        $video_details = [];
        if (!empty($folder_videos)) {
            foreach ($folder_videos as $key => $folder_video_id) {
                $video_details[] = $this->singleVideo($folder_video_id);
            }
        }

        return view('teacher.curriculum-content', compact('parent_folders', 'folder_id', 'folders', 'video_details', 'content_ids', 'admin_ids', 'content_files', 'subscription'));
    }

    /**
     * Copy other teacher's video to My Content
     */
    public function copyOtherVideo(Request $request)
    {
        if (!empty($request->video_id_array) && !empty($request->video_duration_array)) {
            foreach ($request->video_id_array as $key => $content_id) {
                $other_content = MyContent::where('id', $content_id)->first();
                if (!$other_content) continue;

                $video_id = $other_content->video_id;
                $start_time = $other_content->video_start_time;
                $end_time = $other_content->video_end_time;

                $my_content = new MyContent();
                $my_content->video_id = $video_id;
                $my_content->user_id = Auth::user()->id;
                $my_content->video_start_time = $start_time;
                $my_content->video_end_time = $end_time;
                $my_content->status = 'active';
                $my_content->save();

                // Copy questions from other teacher's content
                $questions = Question::where('content_id', $content_id)->get()->toArray();
                if (!empty($questions)) {
                    foreach ($questions as $question_array) {
                        $correct_answer_option_array = [];
                        if (is_array(json_decode($question_array['correct_answer_option'] ?? '[]'))) {
                            $correct_answer_option = $question_array['correct_answer_option'];
                        } else {
                            $correct_answer_option_array[] = $question_array['correct_answer_option'];
                            $correct_answer_option = json_encode($correct_answer_option_array);
                        }

                        $question = new Question();
                        $question->user_id = Auth::user()->id;
                        $question->video_id = $question_array['video_id'];
                        $question->content_id = $my_content->id;
                        $question->question = $question_array['question'];
                        $question->question_type = $question_array['question_type'] ?? null;
                        $question->correct_answer_option = $correct_answer_option;
                        $question->question_timing = $question_array['question_timing'] ?? null;
                        $question->progress_bar_filled = $question_array['progress_bar_filled'] ?? null;
                        $question->video_duration = $question_array['video_duration'] ?? null;
                        $question->video_time = $question_array['video_time'] ?? null;
                        $question->type = $question_array['type'] ?? null;
                        $question->status = 'active';
                        $question->save();

                        // Copy answers
                        $answers = Answer::where('question_id', $question_array['id'])->get()->toArray();
                        $right_answers_id_array = [];
                        foreach ($answers as $answer_array) {
                            $answer = new Answer();
                            $answer->question_id = $question->id;
                            $answer->answer = $answer_array['answer'];
                            $answer->status = 'active';
                            $answer->save();

                            if (is_array(json_decode($question_array['correct_answer_id'] ?? '[]'))) {
                                if (in_array($answer_array['id'], json_decode($question_array['correct_answer_id']))) {
                                    $right_answers_id_array[] = $answer->id;
                                    $q = Question::where('id', $question->id)->first();
                                    $q->correct_answer_id = json_encode($right_answers_id_array);
                                    $q->save();
                                }
                            } else {
                                if (($question_array['correct_answer_id'] ?? '') == $answer_array['id']) {
                                    $right_answers_id_array[] = $answer->id;
                                    $q = Question::where('id', $question->id)->first();
                                    $q->correct_answer_id = json_encode($right_answers_id_array);
                                    $q->save();
                                }
                            }
                        }

                        // Create marker
                        if ($question_array['video_time'] ?? null) {
                            $marker_exist = Marker::where(['video_id' => $video_id, 'content_id' => $my_content->id, 'user_id' => Auth::user()->id, 'time' => $question_array['video_time']])->first();
                            if (!$marker_exist) {
                                $marker = new Marker();
                                $marker->video_id = $video_id;
                                $marker->content_id = $my_content->id;
                                $marker->user_id = Auth::user()->id;
                                $marker->time = $question_array['video_time'];
                                $marker->save();
                            }
                        }
                    }
                }
            }

            return response()->json(['message' => 'Video added in your Content successfully!!', 'status' => true]);
        }

        return response()->json(['message' => 'Something went wrong, please try again', 'status' => false]);
    }

    /**
     * Add or update a question on a video
     */
    public function addQuestion(Request $request)
    {
        if(isset($request->video_duration) && $request->video_duration != NULL)
        {
            $marker = Marker::firstOrCreate([
                'video_id' => $request->video_id,
                'time' => $request->video_current_time
            ]);

            $question_type = '';
            $my_content = MyContent::updateOrCreate(
            [
                'video_id' => $request->video_id,
                'user_id' =>  Auth::user()->id,
                'id' =>  $request->content_id,
            ],
            [
                "user_id" => Auth::user()->id,
                "video_id" => $request->video_id,
                "video_start_time" => isset($request->video_start_time) ? $request->video_start_time : 0,
                "video_end_time" =>   $request->video_acc_duration,
            ]);

            if(isset($request->question_id) && $request->question_id)
            {
                $question = Question::where('id',$request->question_id)->first();
                $question_type = $question->question_type;
            }
            else
            {
                $question = new Question();
                $question_type = isset($request->question_type) ? $request->question_type : 'multiple_choice';
            }

            if($question_type == 'open_end')
            {
                $correct_answer_option = json_encode(['1']);
            }
            else
            {
                $correct_answer_option = json_encode($request->right_answers_array);
            }
            $question->user_id = Auth::user()->id;
            $question->video_id = $request->video_id;
            $question->content_id = $my_content->id;
            $question->marker_id = $marker->id;
            $question->question = htmlentities($request->question);
            $question->question_type = $question_type;
            $question->correct_answer_option = $correct_answer_option;
            $question->question_timing = $request->video_current_time;
            $question->progress_bar_filled = $request->progress_bar_filled;
            $question->video_duration = $request->video_duration;
            $question->status = 'active';
            $question->save();

            $right_answers_id_array = [];

            if(!empty($request->answers_array) && $question_type == 'multiple_choice')
            {
              $questions_array = Answer::where('question_id',$question->id)->get()->toArray();
              if(!empty($questions_array))
              {
                Answer::where('question_id',$question->id)->delete();
              }
              foreach ($request->answers_array as $key => $value)
              {
                $answer = new Answer();
                $answer->question_id = $question->id;
                $answer->answer = htmlentities($value);
                $answer->status = 'active';
                $answer->save();

                if(in_array($key+1, $request->right_answers_array))
                {
                  $right_answers_id_array[] = $answer->id;
                  $question = Question::where('id',$question->id)->first();
                  $question->correct_answer_id = json_encode($right_answers_id_array);
                  $question->save();
                }
              }
            }
            else
            {
              $answer = Answer::updateOrCreate(
              [
              'question_id' => $question->id
              ],
              [
              "question_id" => $question->id,
              "answer" =>      'open_end',
              "status" => 'active'
              ]);

              $question = Question::where('id',$question->id)->first();
              $question->correct_answer_id = json_encode([$answer->id]);
              $question->save();
            }

            $added_questions = Question::where(['video_id'=>$request->video_id,'content_id'=>$my_content->id,'user_id'=>Auth::user()->id])->orderBy('question_timing','asc')->get()->toArray();
            return response()->json([
            'message'=>'Question added successfully!!',
            'status'=> true,
            'questions' => $added_questions
            ]);
        }
        else
        {
          return response()->json([
          'message'=>'Something went wrong,please page refresh to continue.',
          'status'=> false
          ]);
        }
    }

    /**
     * Get all added questions for a video
     */
    public function getAddedQuestions(Request $request,$video_id)
    {
        $added_questions = Question::where(['video_id'=>$video_id,'content_id'=>$request->content_id,'user_id'=>Auth::user()->id])->with('answer')->get()->toArray();
        return response()->json([
        'message'=>'Question added successfully!!',
        'status'=> true,
        'questions' => $added_questions
        ]);
    }

    /**
     * Get a single added question by ID
     */
    public function getAddedQuestion($question_id)
    {
        $added_question = Question::where('id',$question_id)->with('answer')->first()->toArray();
        return response()->json([
        'message'=>'Question added successfully!!',
        'status'=> true,
        'question' => $added_question
        ]);
    }

    /**
     * Delete question(s) — supports undo, reset, and delete modes
     */
    public function deleteQuestion(Request $request)
    {
        if($request->question_id && $request->type == 'undo')
        {
          $question = Question::where('id',$request->question_id)->first();
          $question->delete();
          $question->answer()->delete();
          $added_questions = Question::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id])->with('answer')->get()->toArray();
          return response()->json([
          'message'=>'Question undo successfully!!',
          'status'=> true,
          'questions' => $added_questions
          ]);
        }
        elseif($request->video_id && $request->type == 'reset')
        {
          $video_questions = Question::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id])->get()->toArray();
          if(!empty($video_questions))
          {
            foreach ($video_questions as $key => $question)
            {
              $question = Question::where('id',$question['id'])->first();
              $question->delete();
              $question->answer()->delete();
            }
            return response()->json([
            'message'=>'Questions reset successfully!!',
            'status'=> true,
            'questions' => null
            ]);
          }
        }
        elseif ($request->current_question_id && $request->type == 'delete')
        {
          $question = Question::where('id',$request->current_question_id)->first();
          $question->delete();
          $question->answer()->delete();
          $added_questions = Question::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id])->with('answer')->get()->toArray();
          return response()->json([
          'message'=>'Question deleted successfully!!',
          'status'=> true,
          'questions' => $added_questions
          ]);
        }
    }

    /**
     * Add cut/trim to video content (removes existing questions)
     */
    public function addCut(Request $request)
    {
        if($request->video_id)
        {
          $video_questions = Question::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id,'user_id'=>Auth::user()->id])->get()->toArray();
          if(!empty($video_questions))
          {
            foreach ($video_questions as $key => $question)
            {
              $question = Question::where('id',$question['id'])->first();
              $question->delete();
              $question->answer()->delete();
            }
          }

          $my_content = MyContent::updateOrCreate(
          [
            'video_id' => $request->video_id,
            'user_id' =>  Auth::user()->id,
            'id' =>  $request->content_id,
          ],
          [
            "user_id" =>           Auth::user()->id,
            "video_id" =>         $request->video_id,
            "video_start_time" => $request->video_start_time,
            "video_end_time" =>   $request->video_end_time,
          ]);
         return response()->json([
          'message'=>'Cut added successfully!!',
          'status'=> true,
          'my_content' => $my_content
          ]);
        }
    }

    /**
     * Add cut/trim to video content while preserving questions with adjusted timing
     */
    public function addQuestionCut(Request $request)
    {
        if($request->video_id && $request->content_id && $request->video_question_min_value && $request->video_question_max_value && !empty($request->questions_in_seconds_array) && isset($request->video_start_time_db))
        {
          if($request->video_start_time < $request->video_question_min_value && $request->video_end_time > $request->video_question_max_value)
          {
            $video_questions = Question::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id,'user_id'=>Auth::user()->id])->get()->toArray();
            if(!empty($video_questions))
            {
              if($request->video_start_time > 0)
              {
                $new_video_duration = (int)$request->video_end_time - ((int)$request->video_start_time + (int)$request->video_start_time_db);
                foreach ($video_questions as $key1 => $video_question)
                {
                  $new_question_time = date('H:i:s', strtotime($video_question['question_timing']. '-'.$request->video_start_time .'seconds'));
                  $question =  Question::where('id',$video_question['id'])->first();
                  $question->question_timing = $new_question_time;
                  $question->video_duration = (int)$new_video_duration;
                  $question->save();
                }
              }
              else
              {
                $new_video_duration = (int)$request->video_end_time - (int)$request->video_start_time_db;
                $difference = $request->video_question_max_value - $request->video_question_min_value;
                if((int)$new_video_duration <= (int)$difference)
                {
                  return response()->json([
                  'message'=>'You cannot cut/crop this video more then this.',
                  'status'=> false
                  ]);
                }
                else
                {
                  foreach ($video_questions as $key2 => $video_question)
                  {
                    $question =  Question::where('id',$video_question['id'])->first();
                    $question->video_duration = (int)$new_video_duration;
                    $question->save();
                  }
                }

              }

              if($request->video_start_time == 0 && $request->video_start_time_db > 0 )
              {
                $video_start_time =  $request->video_start_time_db;
              }
              else
              {
                $video_start_time = (int)$request->video_start_time + (int)$request->video_start_time_db;
              }
              $my_content = MyContent::updateOrCreate(
              [
                'video_id' => $request->video_id,
                'user_id' =>  Auth::user()->id,
                'id' =>  $request->content_id,
              ],
              [
                "user_id" =>           Auth::user()->id,
                "video_id" =>         $request->video_id,
                "video_start_time" => (int)$video_start_time,
                "video_end_time" =>   $request->video_end_time,
              ]);
              return response()->json([
              'message'=>'Cut added successfully!!',
              'status'=> true,
              'my_content' => $my_content
              ]);
            }
          }
          else
          {
            return response()->json([
            'message'=>'Something went wrong,please try again',
            'status'=> false
            ]);
          }
        }
        else
        {
          return response()->json([
          'message'=>'Something went wrong,please try again',
          'status'=> false
          ]);
        }
    }

    /**
     * Reset cut/trim on video content (removes all questions)
     */
    public function updateQuestionTiming(Request $request)
    {
        try {
            $updated = Question::where([
                'video_id' => $request->video_id,
                'question_timing' => $request->old_time,
                'user_id' => Auth::user()->id
            ])->update([
                'question_timing' => $request->new_time
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Question timing updated successfully.',
                'updated_count' => $updated
            ]);
        } catch (\Exception $e) {
            \Log::error('Teacher updateQuestionTiming error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to update question timing.'
            ], 500);
        }
    }

    public function resetCut(Request $request)
    {
        if($request->video_id)
        {
          $video_questions = Question::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id])->get()->toArray();
          if(!empty($video_questions))
          {
            foreach ($video_questions as $key => $question)
            {
              $question = Question::where('id',$question['id'])->first();
              $question->delete();
              $question->answer()->delete();
            }
          }

          $my_content = MyContent::updateOrCreate(
          [
            'video_id' => $request->video_id,
            'user_id' =>  Auth::user()->id,
            'id'=>        $request->content_id
          ],
          [
            "user_id" =>          Auth::user()->id,
            "video_id" =>         $request->video_id,
            "video_start_time" => $request->video_start_time,
            "video_end_time" =>   $request->video_end_time,
          ]);
         return response()->json([
          'message'=>'Cut reset successfully!!',
          'status'=> true,
          'my_content' => $my_content
          ]);
        }
    }

    /**
     * Create or update video watch statistics
     */
    public function createOrUpdateVideoStats(Request $request)
    {
        if(isset($request->video_id) && $request->video_id)
        {
          $old_stats = VideoStatistic::where(['video_id'=>$request->video_id,'user_id'=>Auth::user()->id,'created_at'=>date('Y-m-d')])->first();
          if(!empty($old_stats))
          {
            $old_stats->watched_count = $old_stats->watched_count+1;
            $old_stats->save();
          }
          else
          {
            $new_stats = new VideoStatistic();
            $new_stats->video_id = $request->video_id;
            $new_stats->user_id = Auth::user()->id;
            $new_stats->watched_count = 1;
            $new_stats->created_at = date('Y-m-d');
            $new_stats->save();
          }

          if(isset($request->students_id) && !empty($request->students_id))
          {
            $live_old_stats = LiveVideoStatistic::where(['video_id'=>$request->video_id,'user_id'=>Auth::user()->id,'created_at'=>date('Y-m-d')])->first();
            if(!empty($live_old_stats))
            {
              $live_old_stats->watched_count = $live_old_stats->watched_count+1;
              $live_old_stats->save();
            }
            else
            {
              $live_new_stats = new LiveVideoStatistic();
              $live_new_stats->video_id = $request->video_id;
              $live_new_stats->role_id = 1;
              $live_new_stats->user_id = Auth::user()->id;
              $live_new_stats->watched_count = 1;
              $live_new_stats->created_at = date('Y-m-d');
              $live_new_stats->save();
            }
            foreach ($request->students_id as $key => $student)
            {
              $old_statss = VideoStatistic::where(['video_id'=>$request->video_id,'user_id'=>$student,'created_at'=>date('Y-m-d')])->first();
              if(!empty($old_statss))
              {
                $old_statss->watched_count = $old_statss->watched_count+1;
                $old_statss->save();
              }
              else
              {
                $new_statss = new VideoStatistic();
                $new_statss->video_id = $request->video_id;
                $new_statss->user_id = $student;
                $new_statss->watched_count = 1;
                $new_statss->created_at = date('Y-m-d');
                $new_statss->save();
              }

              $live_old_statss = LiveVideoStatistic::where(['video_id'=>$request->video_id,'user_id'=>$student,'created_at'=>date('Y-m-d')])->first();
              if(!empty($live_old_statss))
              {
                $live_old_statss->watched_count = $live_old_statss->watched_count+1;
                $live_old_statss->save();
              }
              else
              {
                $live_new_statss = new LiveVideoStatistic();
                $live_new_statss->video_id = $request->video_id;
                $live_new_statss->user_id = $student;
                $live_new_statss->role_id = 2;
                $live_new_statss->watched_count = 1;
                $live_new_statss->created_at = date('Y-m-d');
                $live_new_statss->save();
              }
            }
          }
          return response()->json([
          'message'=>'Video stats updated.',
          'status'=> true,
          ]);
        }
        else
        {
          return response()->json([
          'message'=>'Video not get.',
          'status'=> false,
          ]);
        }
    }

    // =============================================
    // Class Management Methods (My Classes page)
    // =============================================

    public function addNewClass(Request $request)
    {
        if ($request->all()) {
            $my_class = new MyClass();
            $my_class->name = $request->name;
            $my_class->description = $request->description;
            $my_class->teacher_id = Auth::user()->id;
            $my_class->grade_id = $request->grade_id;
            $my_class->subject_id = $request->subject_id;
            $my_class->class_type = $request->class_type;
            $my_class->class_code = $request->class_code;
            $my_class->status = 'active';
            $my_class->save();
            return response()->json([
                'message' => 'Class Added successfully!!',
                'status' => true
            ]);
        }
    }

    public function editClass(Request $request)
    {
        if ($request->all()) {
            $my_class = MyClass::where('id', $request->class_id)->first();
            $my_class->name = $request->name;
            $my_class->description = $request->description;
            $my_class->grade_id = $request->grade_id;
            $my_class->subject_id = $request->subject_id;
            $my_class->save();
            return response()->json([
                'message' => 'Class Edited successfully!!',
                'status' => true
            ]);
        }
    }

    public function getMyClasses(Request $request)
    {
        if ($request->teacher_id) {
            $my_classes = MyClass::where('teacher_id', $request->teacher_id)->with('students')->where('class_archived', 'no')->orderBy('id', 'desc')->get()->toArray();
            $archived_classes = MyClass::where('teacher_id', $request->teacher_id)->where('class_archived', 'yes')->orderBy('id', 'desc')->get()->toArray();
            return response()->json([
                'message' => 'My classes get successfully.',
                'status' => true,
                'my_classes' => $my_classes,
                'archived_classes' => $archived_classes
            ]);
        }
    }

    public function getClassStudents(Request $request)
    {
        if ($request->class_id) {
            $class_students = MyClass::where('id', $request->class_id)->with('students', 'students_info')->first();
            return response()->json([
                'message' => 'Students get successfully!!',
                'status' => true,
                'class_students' => $class_students
            ]);
        }
    }

    public function getClassTabContent(Request $request)
    {
        if ($request->tab_type == 'no-due-date-tab') {
            $contents = AssignToClass::where(['class_id' => $request->class_id, 'teacher_id' => Auth::user()->id])->where('due_date', '=', null)->get()->toArray();
            if (!empty($contents)) {
                $tab_content_view = $this->renderClassContentView($contents, $request->tab_type);
                return response()->json([
                    'message' => 'Tab content get successfully !!',
                    'status' => true,
                    'data' => $tab_content_view,
                ]);
            } else {
                return response()->json([
                    'message' => 'Content Not Found.',
                    'status' => false,
                ]);
            }
        } elseif ($request->tab_type == 'due-assignments-tab') {
            $contents = AssignToClass::where(['class_id' => $request->class_id, 'teacher_id' => Auth::user()->id])->where('due_date', '!=', null)->get()->toArray();
            if (!empty($contents)) {
                $tab_content_view = $this->renderClassContentView($contents, $request->tab_type);
                return response()->json([
                    'message' => 'Tab content get successfully !!',
                    'status' => true,
                    'data' => $tab_content_view,
                ]);
            } else {
                return response()->json([
                    'message' => 'Content Not Found.',
                    'status' => false,
                ]);
            }
        } elseif ($request->tab_type == 'class-quizzes-tab') {
            $contents = AssignToClassQuizz::where(['class_id' => $request->class_id, 'teacher_id' => Auth::user()->id])->get()->toArray();
            if (!empty($contents)) {
                $tab_content_view = $this->renderClassContentView($contents, $request->tab_type);
                return response()->json([
                    'message' => 'Tab content get successfully !!',
                    'status' => true,
                    'data' => $tab_content_view,
                ]);
            } else {
                return response()->json([
                    'message' => 'Content Not Found.',
                    'status' => false,
                ]);
            }
        } elseif ($request->tab_type == 'class-files-tab') {
            $contents = AssignToClassFile::where(['class_id' => $request->class_id, 'teacher_id' => Auth::user()->id])->get()->toArray();
            if (!empty($contents)) {
                $tab_content_view = $this->renderClassContentView($contents, $request->tab_type);
                return response()->json([
                    'message' => 'Tab content get successfully !!',
                    'status' => true,
                    'data' => $tab_content_view,
                ]);
            } else {
                return response()->json([
                    'message' => 'Content Not Found.',
                    'status' => false,
                ]);
            }
        } elseif ($request->tab_type == 'class-members-tab') {
            $contents = StudentClass::where(['class_id' => $request->class_id])->get()->toArray();
            if (!empty($contents)) {
                $tab_content_view = $this->renderClassContentView($contents, $request->tab_type);
                return response()->json([
                    'message' => 'Tab content get successfully !!',
                    'status' => true,
                    'data' => $tab_content_view,
                ]);
            } else {
                return response()->json([
                    'message' => 'Member Not Found.',
                    'status' => false,
                ]);
            }
        } else {
            return response()->json([
                'message' => 'Something went wrong.',
                'status' => false,
            ]);
        }
    }

    public function ClassOptionAction(Request $request)
    {
        if ($request->action_type == 'archive') {
            $my_class = MyClass::where('id', $request->class_id)->first();
            $my_class->class_archived = 'yes';
            $my_class->save();
            $message = 'Archived!';
        } elseif ($request->action_type == 'delete') {
            $my_class = MyClass::where('id', $request->class_id)->first();
            $my_class->delete();
            $message = 'Deleted!';
        } elseif ($request->action_type == 'restore-class') {
            $my_class = MyClass::where('id', $request->class_id)->first();
            $my_class->class_archived = 'no';
            $my_class->save();
            $message = 'Class restored successfully!!';
        }
        return response()->json([
            'message' => $message,
            'status' => true,
        ]);
    }

    public function generateClassCode(Request $request)
    {
        if ($request->class_id && $request->class_code) {
            $my_class = MyClass::where('id', $request->class_id)->first();
            $my_class->class_code = $request->class_code;
            $my_class->save();
            $my_classes = MyClass::where('teacher_id', Auth::user()->id)->orderBy('id', 'desc')->get()->toArray();
            return response()->json([
                'status' => true,
                'message' => 'Code updated successfully!!',
                'my_classes' => $my_classes
            ]);
        }
    }

    public function changeMemberPassword(Request $request)
    {
        if (isset($request->member_id) && $request->member_id) {
            $user = User::where('id', $request->member_id)->first();
            if ($user && preg_match("/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/", $request->password)) {
                $user->password = bcrypt($request->password);
                $user->save();
                return response()->json([
                    'message' => 'Member password changed successfully.',
                    'status' => true,
                ]);
            } else {
                return response()->json([
                    'message' => 'Member not available or password pattern not matched.',
                    'status' => false,
                ]);
            }
        } else {
            return response()->json([
                'message' => 'Member info not get. ',
                'status' => false,
            ]);
        }
    }

    public function deleteClassMember(Request $request)
    {
        if (isset($request->member_id) && $request->member_id && isset($request->class_id)) {
            $student_class = StudentClass::where(['class_id' => $request->class_id, 'student_id' => $request->member_id])->first();
            if ($student_class) {
                StudentAssignment::where(['student_id' => $request->member_id, 'class_id' => $request->class_id])->delete();

                $assigned_ids = AssignToClass::where(['teacher_id' => Auth::user()->id, 'class_id' => $request->class_id])->pluck('id')->toArray();
                $assigned_quiz_ids = AssignToClassQuizz::where(['teacher_id' => Auth::user()->id, 'class_id' => $request->class_id])->pluck('id')->toArray();

                if (!empty($assigned_ids)) {
                    AssignToStudent::where('student_id', $request->member_id)->whereIn('assigned_id', $assigned_ids)->delete();
                }

                if (!empty($assigned_quiz_ids)) {
                    AssignToStudentQuizz::where('student_id', $request->member_id)->whereIn('assigned_id', $assigned_quiz_ids)->delete();
                }

                $student_class->delete();
                return response()->json([
                    'message' => 'Member removed successfully.',
                    'status' => true,
                ]);
            } else {
                return response()->json([
                    'message' => 'Student is not available in this class.',
                    'status' => false,
                ]);
            }
        } else {
            return response()->json([
                'message' => 'Class or Member info not get. ',
                'status' => false,
            ]);
        }
    }

    public function editAssignmentDueDate(Request $request)
    {
        if (isset($request->assignment_id) && isset($request->due_date) && isset($request->class_id)) {
            $assignment = AssignToClass::where(['id' => $request->assignment_id, 'class_id' => $request->class_id])->first();
            if ($assignment) {
                $assignment->due_date = $request->due_date;
                $assignment->save();
                return response()->json([
                    'message' => 'Due date changed successfully.',
                    'status' => true,
                ]);
            } else {
                return response()->json([
                    'message' => 'Assignment not available.',
                    'status' => false,
                ]);
            }
        } else {
            return response()->json([
                'message' => 'Assignment info not get,please try again.',
                'status' => false,
            ]);
        }
    }

    public function assignClass(Request $request)
    {
        if (isset($request->content_id_array) && !empty($request->content_id_array)) {
            foreach ($request->content_id_array as $key => $content_id) {
                if (isset($request->classes_array) && !empty($request->classes_array)) {
                    foreach ($request->classes_array as $key => $class_id) {
                        $assign_to_class = new AssignToClass();
                        $assign_to_class->class_id = $class_id;
                        $assign_to_class->content_id = $content_id;
                        if (isset($request->assign_all_array) && !empty($request->assign_all_array)) {
                            if (in_array($class_id, $request->assign_all_array)) {
                                $assign_to_class->assign_type = 'all';
                            }
                        }
                        if (isset($request->assign_manually_array) && !empty($request->assign_manually_array)) {
                            if (in_array($class_id, $request->assign_manually_array)) {
                                $assign_to_class->assign_type = 'manually';
                            }
                        }
                        $assign_to_class->start_date = $request->start_date_time;
                        $assign_to_class->due_date = $request->due_date_time;
                        $assign_to_class->prevent_skipping = isset($request->prevent_skipping) ? $request->prevent_skipping : 0;
                        $assign_to_class->turn_on_cc = isset($request->turn_on_cc) ? $request->turn_on_cc : 0;
                        $assign_to_class->teacher_id = Auth::user()->id;
                        $assign_to_class->assign_status = '0';
                        $assign_to_class->save();

                        if ($assign_to_class->assign_type == 'manually') {
                            if (isset($request->students_array) && !empty($request->students_array)) {
                                AssignToClass::where('id', $assign_to_class->id)->update(['assign_status' => '1']);
                                foreach ($request->students_array as $key => $student) {
                                    if ($assign_to_class->class_id == $student['class_id']) {
                                        $assign_to_student = new AssignToStudent();
                                        $assign_to_student->assigned_id = $assign_to_class->id;
                                        $assign_to_student->student_id = $student['student_id'];
                                        $assign_to_student->save();
                                    }
                                }
                            }
                        } elseif ($assign_to_class->assign_type == 'all') {
                            $class_students_array = StudentClass::where('class_id', $assign_to_class->class_id)->with('students')->get()->toArray();
                            if (!empty($class_students_array)) {
                                AssignToClass::where('id', $assign_to_class->id)->update(['assign_status' => '1']);
                                foreach ($class_students_array as $key => $class_student) {
                                    $assign_to_student = new AssignToStudent();
                                    $assign_to_student->assigned_id = $assign_to_class->id;
                                    $assign_to_student->student_id = $class_student['students'][0]['id'];
                                    $assign_to_student->save();
                                }
                            }
                        }
                    }
                }
            }
            return response()->json([
                'message' => 'Class Assigned successfully!!',
                'status' => true,
            ]);
        }
    }

    public function assignQuizz(Request $request)
    {
        if (isset($request->file_id_array) && !empty($request->file_id_array)) {
            foreach ($request->file_id_array as $key => $file_id) {
                if ($request->content_type == 'admin') {
                    $file = CurriculumFolderFile::where('id', $file_id)->first();
                } else {
                    $file = MyContentFolderFile::where('id', $file_id)->first();
                }

                if (isset($request->classes_array) && !empty($request->classes_array)) {
                    if ($file->link != NULL) {
                        foreach ($request->classes_array as $key => $class_id) {
                            $assign_to_class = new AssignToClassQuizz();
                            $assign_to_class->class_id = $class_id;
                            $assign_to_class->file_id = $file_id;
                            $assign_to_class->content_type = $request->content_type;
                            if (isset($request->assign_all_array) && !empty($request->assign_all_array)) {
                                if (in_array($class_id, $request->assign_all_array)) {
                                    $assign_to_class->assign_type = 'all';
                                }
                            }
                            if (isset($request->assign_manually_array) && !empty($request->assign_manually_array)) {
                                if (in_array($class_id, $request->assign_manually_array)) {
                                    $assign_to_class->assign_type = 'manually';
                                }
                            }
                            $assign_to_class->teacher_id = Auth::user()->id;
                            $assign_to_class->assign_status = '0';
                            $assign_to_class->save();

                            if ($assign_to_class->assign_type == 'manually') {
                                if (isset($request->students_array) && !empty($request->students_array)) {
                                    AssignToClassQuizz::where('id', $assign_to_class->id)->update(['assign_status' => '1']);
                                    foreach ($request->students_array as $key => $student) {
                                        if ($assign_to_class->class_id == $student['class_id']) {
                                            $assign_to_student = new AssignToStudentQuizz();
                                            $assign_to_student->assigned_id = $assign_to_class->id;
                                            $assign_to_student->student_id = $student['student_id'];
                                            $assign_to_student->save();
                                        }
                                    }
                                }
                            } elseif ($assign_to_class->assign_type == 'all') {
                                $class_students_array = StudentClass::where('class_id', $assign_to_class->class_id)->with('students')->get()->toArray();
                                if (!empty($class_students_array)) {
                                    AssignToClassQuizz::where('id', $assign_to_class->id)->update(['assign_status' => '1']);
                                    foreach ($class_students_array as $key => $class_student) {
                                        $assign_to_student = new AssignToStudentQuizz();
                                        $assign_to_student->assigned_id = $assign_to_class->id;
                                        $assign_to_student->student_id = $class_student['students'][0]['id'];
                                        $assign_to_student->save();
                                    }
                                }
                            }
                        }
                    } else {
                        foreach ($request->classes_array as $key => $class_id) {
                            $assign_to_class = new AssignToClassFile();
                            $assign_to_class->class_id = $class_id;
                            $assign_to_class->file_id = $file_id;
                            $assign_to_class->content_type = $request->content_type;
                            if (isset($request->assign_all_array) && !empty($request->assign_all_array)) {
                                if (in_array($class_id, $request->assign_all_array)) {
                                    $assign_to_class->assign_type = 'all';
                                }
                            }
                            if (isset($request->assign_manually_array) && !empty($request->assign_manually_array)) {
                                if (in_array($class_id, $request->assign_manually_array)) {
                                    $assign_to_class->assign_type = 'manually';
                                }
                            }
                            $assign_to_class->teacher_id = Auth::user()->id;
                            $assign_to_class->assign_status = '0';
                            $assign_to_class->save();

                            if ($assign_to_class->assign_type == 'manually') {
                                if (isset($request->students_array) && !empty($request->students_array)) {
                                    AssignToClassFile::where('id', $assign_to_class->id)->update(['assign_status' => '1']);
                                    foreach ($request->students_array as $key => $student) {
                                        if ($assign_to_class->class_id == $student['class_id']) {
                                            $assign_to_student = new AssignToStudentFile();
                                            $assign_to_student->assigned_id = $assign_to_class->id;
                                            $assign_to_student->student_id = $student['student_id'];
                                            $assign_to_student->save();
                                        }
                                    }
                                }
                            } elseif ($assign_to_class->assign_type == 'all') {
                                $class_students_array = StudentClass::where('class_id', $assign_to_class->class_id)->with('students')->get()->toArray();
                                if (!empty($class_students_array)) {
                                    AssignToClassFile::where('id', $assign_to_class->id)->update(['assign_status' => '1']);
                                    foreach ($class_students_array as $key => $class_student) {
                                        $assign_to_student = new AssignToStudentFile();
                                        $assign_to_student->assigned_id = $assign_to_class->id;
                                        $assign_to_student->student_id = $class_student['students'][0]['id'];
                                        $assign_to_student->save();
                                    }
                                }
                            }
                        }
                    }
                }
            }
            return response()->json([
                'message' => 'Class Assigned successfully!!',
                'status' => true,
            ]);
        }
    }

    public function deleteClassQuiz(Request $request)
    {
        if ($request->quizz_id && $request->class_id) {
            if ($request->type == 'quizz') {
                $class_quizz = AssignToClassQuizz::where('id', $request->quizz_id)->first();
                if ($class_quizz) {
                    $class_quizz->delete();
                    return response()->json([
                        'message' => 'Quiz deleted successfully!!',
                        'status' => true,
                    ]);
                }
            } elseif ($request->type == 'file') {
                $class_quizz = AssignToClassFile::where('id', $request->quizz_id)->first();
                if ($class_quizz) {
                    $class_quizz->delete();
                    return response()->json([
                        'message' => 'File deleted successfully!!',
                        'status' => true,
                    ]);
                }
            }
        }
    }

    public function deleteAssignment(Request $request)
    {
        if ($request->assignment_id) {
            $student_assignments_array = StudentAssignment::where('assignment_id', $request->assignment_id)->get()->toArray();
            if (!empty($student_assignments_array)) {
                foreach ($student_assignments_array as $key => $student_assignment_array) {
                    $student_assignment = StudentAssignment::where('id', $student_assignment_array['id'])->first();
                    $student_assignment->delete();
                }
            }
            $assignment = AssignToClass::where(['id' => $request->assignment_id, 'class_id' => $request->class_id])->first();
            $assignment->delete();
            return response()->json([
                'message' => 'Assignment deleted successfully!!',
                'status' => true,
            ]);
        }
    }

    public function addQuizCode(Request $request)
    {
        if ($request->quiz_id && $request->class_id && $request->code) {
            $class_quizz = AssignToClassQuizz::where(['id' => $request->quiz_id])->first();
            if ($class_quizz) {
                $class_quizz->quiz_code = $request->code;
                $class_quizz->save();
                return response()->json([
                    'message' => 'Quiz code added successfully!!',
                    'status' => true,
                ]);
            }
        }
    }

    public function deleteStudentAssignment(Request $request)
    {
        if (isset($request->assignment_id) && isset($request->student_id)) {
            StudentAssignment::where(['assignment_id' => $request->assignment_id, 'student_id' => $request->student_id])->delete();
            $student_assignment = AssignToStudent::where(['student_id' => $request->student_id, 'assigned_id' => $request->assignment_id])->first();
            if ($student_assignment) {
                $student_assignment->assignment_status = NULL;
                $student_assignment->assignment_part = NULL;
                $student_assignment->save();
            }

            return response()->json([
                'message' => 'Assignment reassigned successfully.',
                'status' => true,
            ]);
        } else {
            return response()->json([
                'message' => 'Assignment info not get,please try again.',
                'status' => false,
            ]);
        }
    }

    public function updateAssignmentStatus(Request $request)
    {
        if (isset($request->class_id) && isset($request->assignment_id) && isset($request->status)) {
            if ($request->status != 'debate') {
                LiveAssignmentQuestion::updateOrCreate(
                    [
                        'class_id' => $request->class_id,
                        'assignment_id' => $request->assignment_id
                    ],
                    [
                        'class_id' => $request->class_id,
                        'assignment_id' => $request->assignment_id,
                        'status' => $request->status,
                        'question_id' => NULL,
                    ]
                );
            } else {
                LiveAssignmentQuestion::updateOrCreate(
                    [
                        'class_id' => $request->class_id,
                        'assignment_id' => $request->assignment_id
                    ],
                    [
                        'class_id' => $request->class_id,
                        'assignment_id' => $request->assignment_id,
                        'status' => $request->status
                    ]
                );
            }

            $class = MyClass::where('id', $request->class_id)->first();
            if ($class && $class->assignment_live == 'no') {
                $class->assignment_live = 'yes';
                $class->save();
            }
            return response()->json([
                'message' => 'Status changed',
                'status' => true,
            ]);
        } else {
            return response()->json([
                'message' => 'Something went wrong.',
                'status' => false,
            ]);
        }
    }

    public function getAssignmentStudents(Request $request)
    {
        if ($request->assignment_id > 0) {
            $assignment_students = AssignToStudent::where('assigned_id', $request->assignment_id)->with('students')->get()->toArray();

            if (!empty($assignment_students)) {
                $students_array = [];
                $assignment_id = $request->assignment_id;
                $content_id = $request->content_id;
                foreach ($assignment_students as $key => $assignment_student) {
                    $students_array[] = $assignment_student;
                }
                $stuents_view = view("teacher.partials.assignment-students", compact('students_array', 'assignment_id', 'content_id'))->render();
                return response()->json([
                    'message' => 'Assignment Students get successfully !!',
                    'status' => true,
                    'data' => $stuents_view,
                ]);
            } else {
                return response()->json([
                    'message' => 'Assignment Students not found !!',
                    'status' => false,
                ]);
            }
        }
    }

    public function getStudentAssignmentProgress($student_id, $assignment_id, $content_id)
    {
        if ($student_id && $assignment_id && $content_id) {
            $assignment_student = AssignToStudent::where(['assigned_id' => $assignment_id, 'student_id' => $student_id])->with('student')->first()->toArray();
            $assignment_questions = Question::where('content_id', $content_id)->with(['answer', 'answered_question' => function ($q) use ($student_id, $assignment_id) {
                $q->where(['student_id' => $student_id, 'assignment_id' => $assignment_id]);
            }])->get()->toArray();
        }
        return view('teacher.partials.student-assignment-progress', compact('assignment_student', 'assignment_questions', 'content_id'));
    }

    public function getClassAssignments(Request $request)
    {
        $query = AssignToClass::where(['class_id' => $request->class_id, 'teacher_id' => Auth::user()->id]);

        $start_date = '';
        $due_date = '';
        if (!empty($request->start_date)) {
            $start_date = date('Y-m-d', strtotime($request->start_date));
        }

        if (!empty($request->due_date)) {
            $due_date = date('Y-m-d', strtotime($request->due_date));
        }

        if (!empty($start_date) && !empty($due_date)) {
            $query->where('start_date', '>=', $start_date)
                ->where('due_date', '<=', $due_date);
        } elseif (empty($start_date) && !empty($due_date)) {
            $query->where('due_date', '<=', $due_date);
        } elseif (!empty($start_date) && empty($due_date)) {
            $query->where('start_date', '>=', $start_date);
        }

        if (!empty($request->school_year)) {
            $future_year = $request->school_year + 1;
            $start_date_year = $request->school_year . '-' . env('SCHOOL_MONTH_START') . '-' . env('SCHOOL_DAY_START');
            $end_date_year = $future_year . '-' . env('SCHOOL_MONTH_END') . '-' . env('SCHOOL_DAY_END');
            $query->where('start_date', '>=', $start_date_year)
                ->where('due_date', '<=', $end_date_year);
        }

        $class_assignments = $query->get()->toArray();
        $content_ids = $query->pluck('content_id')->toArray();
        $video_ids = [];
        $video_details = [];
        $video_info = NULL;
        if (!empty($content_ids)) {
            foreach ($content_ids as $key => $content_id) {
                $video_ids[] = MyContent::where('id', $content_id)->first()->video_id;
            }

            $videos_chunks = array_chunk($video_ids, 50, true);
            foreach ($videos_chunks as $key => $videos_chunk) {
                $implode_video_ids = implode(',', $videos_chunk);
                $apiKey = config('services.youtube.api_key');
                $part = 'snippet,contentDetails,statistics';
                $video_info_url = "https://www.googleapis.com/youtube/v3/videos?part=$part&id=$implode_video_ids&key=$apiKey";
                $response = Http::get($video_info_url);
                $decode_response = json_decode($response);
                array_push($video_details, $decode_response->items);
            }
            $video_info = array_merge([], ...$video_details);
        }

        $class_studentss = StudentClass::where(['class_id' => $request->class_id])->with('student')->get();
        $class_students = $class_studentss->sortBy(function ($class_studentss) {
            return ucfirst($class_studentss->student->last_name);
        });
        $class_students = $class_students->toArray();

        if (!empty($class_students) && !empty($class_assignments)) {
            $temp = array("id" => "temp");
            array_push($class_students, $temp);
            $grade_book_view = view("teacher.partials.grade-book-content", compact('class_students', 'class_assignments', 'video_info'))->render();
            return response()->json([
                'message' => 'Grade book content get successfully !!',
                'status' => true,
                'data' => $grade_book_view,
            ]);
        } else {
            return response()->json([
                'message' => 'Class Assignments or Students not found. ',
                'status' => false,
                'data' => 'Class Assignments or Students not found.'
            ]);
        }
    }

    public function exportGradeBook(Request $request, $class_id)
    {
        $start_date = $request->start_date;
        $due_date = $request->due_date;
        $school_year = $request->school_year;
        return (new GradeBookExport($class_id, $start_date, $due_date, $school_year))->download('GradeBook.xlsx');
    }

    private function renderClassContentView($contents, $tab_type)
    {
        $tab_type = $tab_type;
        if ($tab_type == 'class-quizzes-tab') {
            $class_quiz_array = [];
            $content_array = [];
            foreach ($contents as $key => $content) {
                if ($content['content_type'] == 'admin') {
                    $class_quiz_file = CurriculumFolderFile::where('id', $content['file_id'])->first();
                } else {
                    $class_quiz_file = MyContentFolderFile::where('id', $content['file_id'])->first();
                }
                $content_array[] = $class_quiz_file;
                $class_quiz_array[] = $content;
                $video_detail_array = [];
                $tab_content_view = view("teacher.partials.class-tab-content", compact('content_array', 'video_detail_array', 'tab_type', 'class_quiz_array'))->render();
            }
            return $tab_content_view;
        } elseif ($tab_type == 'class-files-tab') {
            $class_file_array = [];
            $content_array = [];
            foreach ($contents as $key => $content) {
                if ($content['content_type'] == 'admin') {
                    $class_quiz_file = CurriculumFolderFile::where('id', $content['file_id'])->first();
                } else {
                    $class_quiz_file = MyContentFolderFile::where('id', $content['file_id'])->first();
                }
                $content_array[] = $class_quiz_file;
                $class_file_array[] = $content;
                $video_detail_array = [];
                $tab_content_view = view("teacher.partials.class-tab-content", compact('content_array', 'video_detail_array', 'tab_type', 'class_file_array'))->render();
            }
            return $tab_content_view;
        } elseif ($tab_type == 'class-members-tab') {
            $class_member_array = [];
            $content_array = [];
            foreach ($contents as $key => $content) {
                $class_member = User::where('id', $content['student_id'])->first();
                $content_array[] = $class_member;
                $class_member_array[] = $content;
                $video_detail_array = [];
                $key_values = array_column($content_array, 'last_name');
                $key_values = array_map('ucfirst', $key_values);

                array_multisort($key_values, SORT_ASC, $content_array);
                $tab_content_view = view("teacher.partials.class-tab-content", compact('content_array', 'video_detail_array', 'tab_type', 'class_member_array'))->render();
            }
            return $tab_content_view;
        } else {
            $content_array = [];
            $video_detail_array = [];
            foreach ($contents as $key => $content) {
                $content_array[] = $content;
                $video_id = MyContent::where('id', $content['content_id'])->first()->video_id;
                $video_detail_array[] = $this->singleVideo($video_id);
            }
            $tab_content_view = view("teacher.partials.class-tab-content", compact('content_array', 'video_detail_array', 'tab_type'))->render();
            return $tab_content_view;
        }
    }

    /**
     * Update teacher profile basic info + optional avatar.
     */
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

        if ($request->hasFile('profile_image')) {
            $f = $request->file('profile_image');
            $name = time().'_'.preg_replace('/[^A-Za-z0-9_.-]/', '', $f->getClientOriginalName());
            $f->move(public_path('profile-images'), $name);
            $user->profile_image = $name;
        }
        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    public function editGradesSubjects(Request $request)
    {
        TeacherGradeSubject::where('teacher_id', Auth::id())->delete();

        $grades = $request->input('grades', []);
        $subjects = $request->input('subjects', []);

        foreach ($grades as $g) {
            foreach ($subjects as $s) {
                TeacherGradeSubject::create([
                    'teacher_id' => Auth::id(),
                    'grade_id'   => $g,
                    'subject_id' => $s,
                ]);
            }
        }

        return back()->with('success', 'Grades & subjects updated.');
    }

    public function changeSchool(Request $request)
    {
        $request->validate(['school_id' => 'required|integer']);
        $user = User::find(Auth::id());
        $user->school_id = $request->school_id;
        $user->save();
        return back()->with('success', 'School updated.');
    }
}
