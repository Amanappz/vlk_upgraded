<?php 

use App\Models\MyContent;
use App\Models\Question;
use App\Models\AdminQuestion;
use App\Models\AdminMyContent;
use App\Models\StudentAssignment;
use App\Models\CurriculumFolderVideo;

/**
 * Internal request-scoped cache for video meta (my_contents row + question count).
 * Populated by preloadVideoMeta() to eliminate N+1.
 */
function _vlkVideoMetaStore(?string $bucket = null, ?string $key = null, $value = null, bool $set = false)
{
	static $store = ['content' => [], 'count' => []];
	if ($bucket === null) return $store;
	if ($set) { $store[$bucket][$key] = $value; return null; }
	return $store[$bucket][$key] ?? null;
}

function _vlkVideoMetaHas(string $bucket, string $key): bool
{
	return array_key_exists($key, _vlkVideoMetaStore()[$bucket] ?? []);
}

/**
 * Preload my_contents + question counts for a list of YouTube video IDs in 2 queries.
 * Use before rendering a list view that calls convertYoutubeVideoDuration / countVideoQuestions
 * with content_id=null (admin trending / dashboard listings).
 */
function preloadVideoMeta(array $video_ids): void
{
	$uid = \Illuminate\Support\Facades\Auth::id();
	if (! $uid || empty($video_ids)) return;

	$contents = MyContent::whereIn('video_id', $video_ids)
		->where('user_id', $uid)
		->whereNull('id') // legacy query uses id=null for trending case
		->get()
		->keyBy('video_id');

	$qCounts = Question::whereIn('video_id', $video_ids)
		->where('user_id', $uid)
		->whereNull('content_id')
		->selectRaw('video_id, count(*) as c')
		->groupBy('video_id')
		->pluck('c', 'video_id')
		->all();

	foreach ($video_ids as $vid) {
		_vlkVideoMetaStore('content', $uid.'|'.$vid.'|null', $contents[$vid] ?? null, true);
		_vlkVideoMetaStore('count',   $uid.'|'.$vid.'|null', isset($qCounts[$vid]) ? (int) $qCounts[$vid] : false, true);
	}
}

function convertYoutubeVideoDuration($duration,$video_id,$content_id)
{
	$uid = \Illuminate\Support\Facades\Auth::id();
	$key = $uid.'|'.$video_id.'|'.($content_id ?? 'null');
	if (_vlkVideoMetaHas('content', $key)) {
		$my_content = _vlkVideoMetaStore('content', $key);
	} else {
		$my_content = MyContent::where(['video_id'=>$video_id,'id'=>$content_id,'user_id'=>$uid])->first();
		_vlkVideoMetaStore('content', $key, $my_content, true);
	}
	if($my_content)
	{
		$time = round($my_content->video_end_time - $my_content->video_start_time);
		$minutes = floor($time / 60);
		$seconds = $time - $minutes * 60;
		$minutes_display = $minutes > 0 ? ($minutes < 10 ? "0" . $minutes : $minutes) : "00";
		$seconds_display = $seconds > 0 ? ($seconds < 10 ? "0" . $seconds: $seconds) : "00";
		return $minutes_display . ":" . $seconds_display;
	}
	else
	{
	    $start = new DateTime('@0'); // Unix epoch
	    $start->add(new DateInterval($duration));
	    $video_duration = $start->format('i:s');
	    return $video_duration;
	}
}

function countVideoQuestions($video_id,$content_id)
{
	$uid = \Illuminate\Support\Facades\Auth::id();
	$key = $uid.'|'.$video_id.'|'.($content_id ?? 'null');
	if (_vlkVideoMetaHas('count', $key)) {
		return _vlkVideoMetaStore('count', $key);
	}
	$count = Question::where(['video_id'=>$video_id,'content_id'=>$content_id,'user_id'=>$uid])->count();
	$value = $count > 0 ? $count : false;
	_vlkVideoMetaStore('count', $key, $value, true);
	return $value;
}

function countOtherVideoQuestions($video_id,$content_id)
{
	static $cache = [];
	$key = $video_id.'|'.($content_id ?? 'null');
	if (! array_key_exists($key, $cache)) {
		$count = Question::where(['video_id'=>$video_id,'content_id'=>$content_id])->count();
		$cache[$key] = $count > 0 ? $count : false;
	}
	return $cache[$key];
}

function countVideoQuestionsAdmin($video_id,$content_id,$admin_id)
{
	$questions = AdminQuestion::where(['video_id'=>$video_id,'content_id'=>$content_id,'admin_id'=>$admin_id])->get()->toArray();
	if(!empty($questions))
	{
		return count($questions);
	}
	else
	{
		return false;
	}
}


function calcualteAssignmentProgress($student_id,$assignment_id,$video_id,$teacher_id,$content_id)
{
	$total_student_answered_questions = StudentAssignment::where(['student_id'=>$student_id,'assignment_id' => $assignment_id])->count();
	$total_assignments_questions = Question::where(['video_id'=>$video_id,'content_id'=>$content_id,'user_id'=>$teacher_id])->count();

	if($total_student_answered_questions > 0 && $total_assignments_questions > 0)
	{
	  $progress_percentage = ((int)$total_student_answered_questions / (int)$total_assignments_questions) * 100;

	}
	else
	{
		$progress_percentage = 0;
	}
	return (int)$progress_percentage;
}

function calculateStudentAssignmentGrade($student_id,$assignment_id,$content_id)
{
	$total_student_answered_questions = StudentAssignment::where(['student_id'=>$student_id,'assignment_id' => $assignment_id])->count();
	$total_student_right_answered_questions = StudentAssignment::where(['student_id'=>$student_id,'assignment_id' => $assignment_id,'answer_status' => '1'])->count();
	$total_assignments_questions = Question::where(['content_id'=>$content_id,'user_id'=>Auth::User()->id])->count();
	// dd($student_id,$assignment_id,$total_student_right_answered_questions);
	$total_grade = 0;
	if( $total_student_answered_questions > 0 && $total_assignments_questions > 0 )
	{
	    // Use float math and round once at the end
	    if ($total_assignments_questions > 0) {
	        $total_grade = round((100 * (int)$total_student_right_answered_questions) / (int)$total_assignments_questions, 2);
	        // Keep legacy behavior for perfect score if you want integer 100
	        if ($total_student_right_answered_questions == $total_assignments_questions) {
	            $total_grade = 100;
	        }
	    }
	}
	return ['total_grade'=>$total_grade,'correct_answers'=>$total_student_right_answered_questions,'total_question'=>$total_assignments_questions,'total_answered_questions'=>$total_student_answered_questions];
	// else
	// {
	// 	return ['total_grade'=>$total_grade,'correct_answers'=>$total_student_right_answered_questions,'total_question'=>$total_assignments_questions,'total_answered_questions'=>$total_student_answered_questions];
	// }

}

function convertCurriculumYoutubeVideoDuration($duration,$video_id,$content_id,$admin_id)
{
	$my_content = AdminMyContent::where(['video_id'=>$video_id,'content_id'=>$content_id,'admin_id'=>$admin_id])->first();
	if($my_content)
	{
		$time = round((int)($my_content->video_end_time) - (int)($my_content->video_start_time));
		$minutes = floor($time / 60);
		$seconds = $time - $minutes * 60;
		$minutes_display = $minutes > 0 ? ($minutes < 10 ? "0" . $minutes : $minutes) : "00";
		$seconds_display = $seconds > 0 ? ($seconds < 10 ? "0" . $seconds: $seconds) : "00";
		return $minutes_display . ":" . $seconds_display;
	}
	else
	{
	    $start = new DateTime('@0'); // Unix epoch
	    $start->add(new DateInterval($duration));
	    $video_duration = $start->format('i:s');
	    return $video_duration;
	}
}

function calculateStudentAssignmentResult($student_id,$assignment_id,$content_id,$teacher_id)
{
	$total_student_answered_questions = StudentAssignment::where(['student_id'=>$student_id,'assignment_id' => $assignment_id])->count();
	$total_student_right_answered_questions = StudentAssignment::where(['student_id'=>$student_id,'assignment_id' => $assignment_id,'answer_status' => '1'])->count();
	$total_assignments_questions = Question::where(['content_id'=>$content_id,'user_id'=>$teacher_id])->count();
	// dd($student_id,$assignment_id,$total_student_right_answered_questions);
	$total_grade = 0;
	if($total_student_answered_questions > 0 && $total_assignments_questions > 0 )
	{
	    // Use float math and round once at the end
	    if ($total_assignments_questions > 0) {
	        $total_grade = round((100 * (int)$total_student_right_answered_questions) / (int)$total_assignments_questions, 2);
	        // Keep legacy behavior for perfect score if you want integer 100
	        if ($total_student_right_answered_questions == $total_assignments_questions) {
	            $total_grade = 100;
	        }
	    }
	}
	return ['total_grade'=>$total_grade,'correct_answers'=>$total_student_right_answered_questions,'total_question'=>$total_assignments_questions,'total_answered_questions'=>$total_student_answered_questions];
}

function calculateAssignmentGrade($student_id,$assignment_id,$content_id,$teacher_id)
{
	$total_student_answered_questions = StudentAssignment::where(['student_id'=>$student_id,'assignment_id' => $assignment_id])->count();
	$total_student_right_answered_questions = StudentAssignment::where(['student_id'=>$student_id,'assignment_id' => $assignment_id,'answer_status' => '1'])->count();
	$total_assignments_questions = Question::where(['content_id'=>$content_id,'user_id'=>Auth::User()->id])->count();
	// dd($student_id,$assignment_id,$total_student_right_answered_questions);
	$total_grade = 0;
	if( $total_student_answered_questions > 0 && $total_assignments_questions > 0 )
	{
	    // Use float math and round once at the end
	    if ($total_assignments_questions > 0) {
	        $total_grade = round((100 * (int)$total_student_right_answered_questions) / (int)$total_assignments_questions, 2);
	        // Keep legacy behavior for perfect score if you want integer 100
	        if ($total_student_right_answered_questions == $total_assignments_questions) {
	            $total_grade = 100;
	        }
	    }
	}
	return ['total_grade'=>$total_grade,'correct_answers'=>$total_student_right_answered_questions,'total_question'=>$total_assignments_questions,'total_answered_questions'=>$total_student_answered_questions];
}


function getVideoInfo($content_id)
{
	$video_id = MyContent::where('id',$content_id)->first()->video_id;
	$apiKey = config('services.youtube.api_key');
	$part = 'snippet,contentDetails,statistics';
	$video_info_url = "https://www.googleapis.com/youtube/v3/videos?part=$part&id=$video_id&key=$apiKey";
	$response = Http::get($video_info_url);
	$video_detail = json_decode($response);
	//return ['title'=>$video_detail->items[0]->snippet->title,'thumbnail'=>$video_detail->items[0]->snippet->thumbnails->medium->url];
	return ['title'=>isset($video_detail->items[0]->snippet->title) ? $video_detail->items[0]->snippet->title : 'N/A' ,'thumbnail'=>isset($video_detail->items[0]->snippet->thumbnails->medium->url) ? $video_detail->items[0]->snippet->thumbnails->medium->url : '' ];
}

function convertYoutubeVideoOtherDuration($duration,$video_id,$content_id)
{
	$my_content = MyContent::where(['video_id'=>$video_id,'id'=>$content_id])->first();
	if($my_content)
	{
		$time = round($my_content->video_end_time - $my_content->video_start_time);
		$minutes = floor($time / 60);
		$seconds = $time - $minutes * 60;
		$minutes_display = $minutes > 0 ? ($minutes < 10 ? "0" . $minutes : $minutes) : "00";
		$seconds_display = $seconds > 0 ? ($seconds < 10 ? "0" . $seconds: $seconds) : "00";
		return $minutes_display . ":" . $seconds_display;
	}
	else
	{
	    $start = new DateTime('@0'); // Unix epoch
	    $start->add(new DateInterval($duration));
	    $video_duration = $start->format('i:s');
	    return $video_duration;
	}
}

function viewCalculateAssignmentGrade($student_id,$assignment_id,$content_id,$teacher_id)
{
	$total_student_answered_questions = StudentAssignment::where(['student_id'=>$student_id,'assignment_id' => $assignment_id])->count();
	$total_student_right_answered_questions = StudentAssignment::where(['student_id'=>$student_id,'assignment_id' => $assignment_id,'answer_status' => '1'])->count();
	$total_assignments_questions = Question::where(['content_id'=>$content_id,'user_id'=>$teacher_id])->count();
	// dd($student_id,$assignment_id,$total_student_right_answered_questions);
	$total_grade = 0;
	if( $total_student_answered_questions > 0 && $total_assignments_questions > 0 )
	{
		$grade_per_question = 100.0 / (int)$total_assignments_questions;
		if ($total_student_right_answered_questions > 0) {
			if ($total_student_right_answered_questions == $total_assignments_questions) {
				$total_grade = 100;
			} else {
				$total_grade = round($grade_per_question * (int)$total_student_right_answered_questions, 0);
			}
		}
	}
	return ['total_grade'=>$total_grade,'correct_answers'=>$total_student_right_answered_questions,'total_question'=>$total_assignments_questions,'total_answered_questions'=>$total_student_answered_questions];
}

function getCurriculumFolderVideoInfo($curriculum_folder_id)
{
	$info = CurriculumFolderVideo::where('id',$curriculum_folder_id)->first();
	return $info;
}
?>
