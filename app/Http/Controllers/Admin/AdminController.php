<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\CurriculumFolder;
use App\Models\CurriculumFolderFile;
use App\Models\CurriculumFolderVideo;
use App\Models\AdminMyContent;
use App\Models\AdminQuestion;
use App\Models\AdminAnswer;
use App\Models\Question;
use App\Models\Marker;
use App\Models\AssignToClassQuizz;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\School;
use App\Models\TutorialVideo;
use App\Models\VideoStatistic;
use App\Models\LiveVideoStatistic;
use App\Models\StudentClass;
use App\Models\DistrictSchool;
use App\Models\DistrictSchoolUser;
use App\Models\FileActionLog;
use App\Models\Blog;
use App\Models\BlogMedia;
use App\Models\Review;
use App\Models\LogoSetting;
use App\Models\HomeSlide;
use App\Models\FooterSetting;
use App\Models\StateCurriculumFolder;
use App\Models\StateCurriculumFolderFile;
use App\Models\State;
use App\Models\StatesDeletedFolder;
use App\Models\StatesDeletedFile;
use App\Models\BlogFolder;
use App\Models\AboutUsUpperSetting;
use App\Models\TempMyClass;
use App\Models\MyClass;
use App\Models\AssignToClass;
use App\Models\AssignToClassFile;
use App\Http\Requests\CurriculumDeleteValidation;
use Auth;
use File;
use DataTables;
use App\Exports\VideoStatsExport;
use App\Exports\UsersExport;
use App\Exports\DistrictUsersExport;
use App\Exports\TeacherStudentsExport;
use App\Http\Requests\AddUserValidation;
use App\Http\Requests\ChangePasswordValidation;
use App\Http\Requests\ChangeEmailValidation;
use App\Http\Requests\BlogValidation;
use App\Http\Requests\ReviewValidation;
use App\Http\Requests\EditLogoValidation;
use App\Http\Requests\HomeLayoutSettingValidation;
use App\Http\Requests\FooterLayoutSettingValidation;
use App\Http\Requests\AboutUsUpperSettingsValidation;
use App\Http\Requests\AboutUsOurTeamSettingsValidation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
  public function index(Request $request,$slug) 
  {
    if ($slug == 'curriculums') 
    {
      $curriculums = CurriculumFolder::where('parent_folder_id','=',NULL)->get()->toArray();
      $states = State::get()->toArray();
      return view('admin.curriculums',compact('curriculums','states'));
    }
    elseif($slug == 'subscriptions')
    {
      $subscription_plans = SubscriptionPlan::get()->toArray();
      return view('admin.subscriptions',compact('subscription_plans'));
    }
    elseif($slug == 'users-listing')
    {
      $schools = School::where('status','active')->where(function ($query) {
              $query->where('sso_type', '!=', 'ed_link')
                ->orWhereNull('sso_type');
              })->get()->toArray();

      // $school_years = explode(',', env('SCHOOL_YEARS'));
      $school_years = [];
      for ($i=env('SCHOOL_START_YEAR'); $i <= date('Y') ; $i++) 
      { 
        if(date('Y') == $i && date('n') >= 8 && date('j') >= 1)
        {
          $school_years[] = $i;
        }
        elseif(date('Y') != $i )
        {
          $school_years[] = $i;
        }
      }

      $school_years =  array_reverse($school_years);

      $start_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_START'), 10));
      $end_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_END'), 10));

      if(!empty($school_years))
      {
        $school_year_periods = [];
        foreach ($school_years as $key => $school_year) 
        {
          $future_year = $school_year + 1;
          $start_date = $start_month.' '.env('SCHOOL_DAY_START').', '.$school_year;
          $end_date = $end_month.' '.env('SCHOOL_DAY_END').', '.$future_year;
          $school_year_period ['school_year_period'] = $start_date.' - '.$end_date;
          $school_year_period ['year'] = $school_year;
          $school_year_periods[]= $school_year_period;
        }
      }
      return view('admin.users',compact('schools','school_year_periods'));
    }
    elseif($slug == 'schools')
    {
      return view('admin.schools');
    }
    elseif($slug == 'district')
    {
      $districts = School::where('status','active')->get()->toArray();
      return view('admin.district',compact('districts'));
    }
    elseif($slug == 'tutorials')
    {
      $videos = TutorialVideo::get()->toArray();
      return view('admin.tutorials',compact('videos'));
    }
    elseif($slug == 'blogs')
    {
      $folders = BlogFolder::where('status','active')->get()->toArray();
      $states = State::get()->toArray();
      return view('admin.blogs',compact('folders'));
    }
    elseif($slug == 'reviews')
    {
      return view('admin.reviews');
    }
    elseif($slug == 'logo-setting')
    {
      $logo_setting = LogoSetting::first();
      return view('admin.logo-setting',compact('logo_setting'));
    }
    elseif($slug == 'home-first-layout-setting')
    {
      return view('admin.home-first-layout-setting');
    }
    elseif($slug == 'home-second-layout-setting')
    {
      return view('admin.home-second-layout-setting');
    }
    elseif($slug == 'footer-layout-setting')
    {
      return view('admin.footer-layout-setting');
    }
    elseif($slug == 'about-us-heading-setting')
    {
      return view('admin.about-us-heading-setting');
    }
    elseif($slug == 'about-us-cards-setting')
    {
      return view('admin.about-us-cards-setting');
    }
    elseif($slug == 'about-us-our-team-setting')
    {
      return view('admin.about-us-our-team-setting');
    }
    elseif($slug == 'states')
    {
      return view('admin.states');
    }
    elseif($slug == 'switch-classes')
    {
      return view('admin.switch-classes');
    }
  }

  public function getCurriculumContent($folder_id)
  {   
    \Log::info('getCurriculumContent called with folder_id: ' . $folder_id);

    $parent_folder_exist = 1;
    $parent_folders = [];
    $deleted_folders_id = StatesDeletedFolder::where(['state_id'=>Auth::User()->district])->pluck('folder_id')->toArray();
    $deleted_files_id = StatesDeletedFile::where(['state_id'=>Auth::User()->district])->pluck('file_id')->toArray();

    \Log::info('Deleted folder IDs: ', $deleted_folders_id);
    \Log::info('Deleted file IDs: ', $deleted_files_id);

    $folder_detail = CurriculumFolder::with(['stateFolder'=>function($q)
    {
      $q->where(['state_id'=>Auth::User()->district]);
    }])->where('id',$folder_id)->whereNotIn('id',$deleted_folders_id)->first();
    
    \Log::info('Folder detail: ', $folder_detail ? $folder_detail->toArray() : ['Folder not found']);
    
    $parent_folders[] = $folder_detail; 

    while ($parent_folder_exist > 0) 
    {
      $parent_folder_detail = CurriculumFolder::with(['stateFolder'=>function($q)
      {
        $q->where(['state_id'=>Auth::User()->district]);
      }])->where('id',$folder_detail->parent_folder_id)->whereNotIn('id',$deleted_folders_id)->first();
      if($parent_folder_detail)
      {
        $parent_folders[] = $parent_folder_detail;
        $folder_detail =  $parent_folder_detail;
      }
      else
      {
        $parent_folder_exist = 0;
      }
    }

    if(Auth::User()->state_all == 1){
      $folders = CurriculumFolder::with(['stateFolder'=>function($q)
      {
        $q->where(['state_id'=>Auth::User()->district]);
      }])->where(['parent_folder_id'=> $folder_id])->whereNotIn('id',$deleted_folders_id)->orderBy('folder_index','asc')->get()->toArray();
    }else{
      $folders = CurriculumFolder::with(['stateFolder'=>function($q)
      {
        $q->where(['state_id'=>Auth::User()->district]);
      }])->where(['parent_folder_id'=> $folder_id])->whereNotIn('id',$deleted_folders_id)->orderBy('folder_index','asc')->get()->toArray();
    }

    \Log::info('Child folders: ', $folders);
 
    $folder_videos = CurriculumFolderVideo::where('folder_id',$folder_id)->pluck('video_id')->toArray();

    \Log::info('Folder videos: ', $folder_videos);

    $content_id = CurriculumFolderVideo::where('folder_id',$folder_id)->pluck('id')->toArray();

    $content_files = CurriculumFolderFile::with(['stateFile'=>function($q)
    {
      $q->where(['state_id'=>Auth::User()->district]);
    }])->where('folder_id',$folder_id)->whereNotIn('id',$deleted_files_id)->orderBy('folder_index','asc')->get()->toArray();


    $video_details  = []; 
    if(!empty($folder_videos))
    {
      foreach ($folder_videos as $key => $folder_video_id) 
      {
        $video_details[] = $this->singleVideo($folder_video_id);
      }
    }
    return view('admin.curriculum-content',compact('parent_folders','folder_id','folders','video_details','content_id','content_files'));
  }

  public function createFolder(Request $request)
  {
    if($request->folder_name && $request->parent_folder_id)
    {
      $folder = new CurriculumFolder();
      $folder->folder_name = $request->folder_name;
      $folder->parent_folder_id = $request->parent_folder_id == 'curriculum' ? NULL :  $request->parent_folder_id;
      $folder->admin_id = Auth::User()->id;
      $folder->folder_type = 'new';
      if(Auth::User()->district != NULL && Auth::User()->district != '0')
      {
        $folder->state_id = $request->parent_folder_id == 'curriculum' ? NULL : Auth::User()->district;
      }
      $folder->save();

      if($folder)
      {
        return response()->json([
        'message'=>'Folder Created successfully!!',
        'status'=> true
        ]);
      } 
    }
  }

  public function addVideo(Request $request)
  {
    if($request->video_id && $request->folder_id)
    {
      $folder_video = new CurriculumFolderVideo();
      $folder_video->folder_id = $request->folder_id;
      $folder_video->video_id = $request->video_id;
      $folder_video->admin_id = Auth::User()->id;
      $folder_video->video_type = 'new';
      if(Auth::User()->district != NULL && Auth::User()->district != '0')
      {
        $folder_video->state_id = Auth::User()->district;
      }

      $folder_video->save();

      // Ensure database commit
      \DB::commit();

      if($folder_video)
      {
        return response()->json([
        'message'=>'Video added successfully!!',
        'status'=> true
        ]);
      }
    }
  }

  public function showVideo($video_id,$slug,$content_id)
  {
    $video_detail = $this->singleVideo($video_id);

    $my_content  = AdminMyContent::where(['content_id' => $content_id, 'admin_id'=> Auth::User()->id])->first();
    
    if($slug == 'add-question')
    {
      $assign_to_class = \App\Models\AssignToClass::where('content_id',$content_id)->pluck('id');
      $folder_id = request('folder_id', 0);
      $video_id_str = $video_id;
      return view('admin.add-question-v2', [
          'video_detail' => $video_detail,
          'my_content' => $my_content,
          'content_id' => (int) $content_id,
          'video_id' => $video_id_str,
          'folder_id' => (int) $folder_id,
          'assign_to_class' => $assign_to_class,
      ]);
    }
    elseif($slug == 'edit') 
    {
      return view('admin.edit-video',compact('video_detail','my_content','content_id'));
    }
  }

  public function addQuestion(Request $request)
  {
    if(isset($request->content_id) && isset($request->video_duration) && $request->video_duration != NULL)
    {
        // Check if this is a batch request (multiple questions)
        if($request->has('questions_payload') && is_array($request->questions_payload)) {
            return $this->addMultipleQuestions($request);
        }

        // Single question logic (kept for backward compatibility)
        $marker = Marker::firstOrCreate([
            'video_id' => $request->video_id,
            'time' => $request->video_current_time
        ]);

        $question_type = '';
        $my_content = AdminMyContent::updateOrCreate(
        [
            'video_id' => $request->video_id,
            'admin_id' =>  Auth::User()->id,
            'content_id' =>  $request->content_id,
        ],
        [
            "content_id" => $request->content_id,
            "admin_id" => Auth::User()->id,
            "video_id" => $request->video_id,
            "video_start_time" => 0,
            "video_end_time" => $request->video_duration,
        ]);

        if(isset($request->question_id) && $request->question_id)
        {
            $question = AdminQuestion::where('id',$request->question_id)->first();
            $question_type = $question->question_type;
        }
        else
        {
            $question = new AdminQuestion();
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
        $question->admin_id = Auth::User()->id;
        $question->video_id = $request->video_id;
        $question->content_id = $my_content->content_id;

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
          $questions_array = AdminAnswer::where('question_id',$question->id)->get()->toArray();
          if(!empty($questions_array))
          {
            AdminAnswer::where('question_id',$question->id)->delete();
          }
          foreach ($request->answers_array as $key => $value)
          {
            // if(isset($request->answers_id_array) && !empty($request->answers_id_array))
            // {
            //   $answer = AdminAnswer::where('id',$request->answers_id_array[$key])->first();
            // }
            // else
            // {
              $answer = new AdminAnswer();
            // }
            $answer->question_id = $question->id;
            $answer->answer = htmlentities($value);
            $answer->status = 'active';
            $answer->save();

            // if($key+1 == $request->right_answer)
            // {
            //   $question = AdminQuestion::where('id',$question->id)->first();
            //   $question->correct_answer_id = $answer->id;
            //   $question->save();
            // }

            if(in_array($key+1, $request->right_answers_array))
            {
              $right_answers_id_array[] = $answer->id;
              $question = AdminQuestion::where('id',$question->id)->first();
              $question->correct_answer_id = json_encode($right_answers_id_array);
              $question->save();
            }
          }
        }
        else
        {
          $answer = AdminAnswer::updateOrCreate(
          [
          'question_id' => $question->id
          ],
          [
          "question_id" => $question->id,
          "answer" =>      'open_end',
          "status" => 'active'
          ]);

          $question = AdminQuestion::where('id',$question->id)->first();
          $question->correct_answer_id = json_encode([$answer->id]);
          $question->save();
        }

        // Automatically sync new question to teachers
        \Artisan::call('questions:copy-new', ['--video_id' => $request->video_id]);

        $added_questions = AdminQuestion::where(['video_id'=>$request->video_id,'content_id'=>$my_content->content_id,'admin_id'=>Auth::User()->id])->orderBy('question_timing','asc')->get()->toArray();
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
   * Add multiple questions at once (for multiple questions per marker/timestamp)
   */
  private function addMultipleQuestions(Request $request)
  {
    try {
        \DB::beginTransaction();

        // Validate payload
        if(empty($request->questions_payload)) {
            throw new \Exception('No questions provided');
        }

        // Update content
        $my_content = AdminMyContent::updateOrCreate(
        [
            'video_id' => $request->video_id,
            'admin_id' =>  Auth::User()->id,
            'content_id' =>  $request->content_id,
        ],
        [
            "content_id" => $request->content_id,
            "admin_id" => Auth::User()->id,
            "video_id" => $request->video_id,
            "video_start_time" => 0,
            "video_end_time" => $request->video_duration,
        ]);

        $savedCount = 0;

        // Loop through each question in the payload
        foreach($request->questions_payload as $questionData) {
            // Validate question data - ensure all required fields are present
            if(empty($questionData['question']) ||
               empty($questionData['answers']) ||
               empty($questionData['right_answers']) ||
               !isset($questionData['question_timing'])) {
                \Log::warning('Skipping question due to missing data', ['questionData' => $questionData]);
                continue;
            }

            $question_timing = $questionData['question_timing'];
            $question_type = isset($questionData['question_type']) ? $questionData['question_type'] : 'multiple_choice';

            // Create or update marker
            $marker = Marker::firstOrCreate([
                'video_id' => $request->video_id,
                'time' => $question_timing
            ]);

            // Check if updating existing question
            if(isset($questionData['question_id']) && $questionData['question_id']) {
                $question = AdminQuestion::find($questionData['question_id']);
                if(!$question) {
                    $question = new AdminQuestion();
                }
            } else {
                $question = new AdminQuestion();
            }

            // Set question properties
            $correct_answer_option = $question_type == 'open_end'
                ? json_encode(['1'])
                : json_encode($questionData['right_answers']);

            $question->admin_id = Auth::User()->id;
            $question->video_id = $request->video_id;
            $question->content_id = $my_content->content_id;
            $question->question = htmlentities($questionData['question']);
            $question->question_type = $question_type;
            $question->correct_answer_option = $correct_answer_option;
            $question->question_timing = $question_timing;
            $question->progress_bar_filled = $request->progress_bar_filled ?? 0;
            $question->video_duration = $request->video_duration;
            $question->status = 'active';
            $question->save();

            // Delete old answers and create new ones
            AdminAnswer::where('question_id', $question->id)->delete();

            $right_answers_id_array = [];

            if($question_type == 'multiple_choice') {
                foreach($questionData['answers'] as $key => $answerText) {
                    $answer = new AdminAnswer();
                    $answer->question_id = $question->id;
                    $answer->answer = htmlentities($answerText);
                    $answer->status = 'active';
                    $answer->save();

                    // Check if this is a correct answer
                    if(in_array($key + 1, $questionData['right_answers'])) {
                        $right_answers_id_array[] = $answer->id;
                    }
                }

                // Update correct answer IDs
                $question->correct_answer_id = json_encode($right_answers_id_array);
                $question->save();
            } else {
                // Open-ended question
                $answer = new AdminAnswer();
                $answer->question_id = $question->id;
                $answer->answer = 'open_end';
                $answer->status = 'active';
                $answer->save();

                $question->correct_answer_id = json_encode([$answer->id]);
                $question->save();
            }

            $savedCount++;
        }

        \DB::commit();

        // Automatically sync new questions to teachers
        \Artisan::call('questions:copy-new', ['--video_id' => $request->video_id]);

        // Fetch all questions for this video
        $added_questions = AdminQuestion::where([
            'video_id' => $request->video_id,
            'content_id' => $my_content->content_id,
            'admin_id' => Auth::User()->id
        ])->orderBy('question_timing','asc')->get()->toArray();

        return response()->json([
            'message' => $savedCount . ' question(s) added successfully!',
            'status' => true,
            'questions' => $added_questions,
            'saved_count' => $savedCount
        ]);

    } catch(\Exception $e) {
        \DB::rollBack();
        return response()->json([
            'message' => 'Error saving questions: ' . $e->getMessage(),
            'status' => false
        ]);
    }
  }

  public function getAddedQuestions(Request $request,$video_id)
  {
    $added_questions = AdminQuestion::where(['video_id'=>$video_id,'content_id'=>$request->content_id,'admin_id'=>Auth::User()->id])->with('answer')->orderBy('question_timing', 'asc')->get()->toArray();
    return response()->json([
    'message'=>'Questions get successfully!!',
    'status'=> true,
    'questions' => $added_questions
    ]); 
  }

  public function getAddedQuestion($question_id)
  {
    $added_question = AdminQuestion::where('id',$question_id)->with('answer')->first()->toArray();
    return response()->json([
    'message'=>'Question get successfully!!',
    'status'=> true,
    'question' => $added_question
    ]); 
  }

  public function deleteQuestion(Request $request)
  {
    if($request->question_id && $request->type == 'undo')
    {
      $question = AdminQuestion::where('id',$request->question_id)->first();
      $question->delete();
      // $question->answer()->delete();
      $added_questions = AdminQuestion::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id])->with('answer')->get()->toArray();
      return response()->json([
      'message'=>'Question undo successfully!!',
      'status'=> true,
      'questions' => $added_questions
      ]); 
    }
    elseif($request->video_id && $request->type == 'reset')
    {
      $video_questions = AdminQuestion::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id])->get()->toArray();
      if(!empty($video_questions))
      {
        foreach ($video_questions as $key => $question) 
        {
          $question = AdminQuestion::where('id',$question['id'])->first();
          $question->delete();
          // $question->answer()->delete();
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
      $question = AdminQuestion::where('id',$request->current_question_id)->first();
      $question->delete();
      // $question->answer()->delete();
      $added_questions = AdminQuestion::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id])->with('answer')->get()->toArray();
      return response()->json([
      'message'=>'Question deleted successfully!!',
      'status'=> true,
      'questions' => $added_questions
      ]);
    }
  }

  public function updateQuestionTiming(Request $request)
  {
    try {
      \Log::info('=== updateQuestionTiming called ===', [
        'video_id' => $request->video_id,
        'old_time' => $request->old_time,
        'new_time' => $request->new_time,
        'admin_id' => Auth::User()->id
      ]);

      // Update all admin questions with the old timing to the new timing
      $updated = AdminQuestion::where([
        'video_id' => $request->video_id,
        'question_timing' => $request->old_time,
        'admin_id' => Auth::User()->id
      ])->update([
        'question_timing' => $request->new_time
      ]);

      \Log::info('Admin questions updated', ['count' => $updated]);

      // SYNC: Also update corresponding questions in 'questions' table for all teachers
      // who have already copied these admin questions to their assignments
      $teacherUpdated = Question::where([
        'video_id' => $request->video_id,
        'question_timing' => $request->old_time
      ])->update([
        'question_timing' => $request->new_time
      ]);

      \Log::info('Teacher questions synced', ['count' => $teacherUpdated]);

      return response()->json([
        'status' => true,
        'message' => 'Question timing updated successfully',
        'updated_count' => $updated,
        'teacher_updated_count' => $teacherUpdated
      ]);
    } catch (\Exception $e) {
      \Log::error('Error in updateQuestionTiming', ['error' => $e->getMessage()]);
      return response()->json([
        'status' => false,
        'message' => 'Error updating question timing: ' . $e->getMessage()
      ]);
    }
  }

  public function updateMarkerTime(Request $request)
  {
    try {
      $marker = Marker::find($request->marker_id);

      if (!$marker) {
        return response()->json([
          'status' => false,
          'message' => 'Marker not found'
        ]);
      }

      // Update marker time
      $marker->time = $request->new_time;
      $marker->save();

      // Update all admin questions associated with this marker
      AdminQuestion::where('marker_id', $marker->id)->update([
        'question_timing' => $request->new_time
      ]);

      // SYNC: Also update corresponding questions in 'questions' table
      Question::where('marker_id', $marker->id)->update([
        'question_timing' => $request->new_time
      ]);

      return response()->json([
        'status' => true,
        'message' => 'Marker time updated successfully'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'status' => false,
        'message' => 'Error updating marker time: ' . $e->getMessage()
      ]);
    }
  }

  public function addQuestionCut(Request $request)
  {
    if($request->video_id)
    {
      $video_questions = AdminQuestion::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id,'admin_id'=>Auth::User()->id])->get()->toArray();
      if(!empty($video_questions))
      {
          foreach ($video_questions as $key => $video_question) 
          {
            AdminQuestion::where('id',$video_question['id'])->delete();
            // $parsed = date_parse($video_question['question_timing']);
            // $seconds = $parsed['hour'] * 3600 + $parsed['minute'] * 60 + $parsed['second'];
            // if((int)$request->video_end_time < $seconds )
            // {
            //   AdminQuestion::where('id',$video_question['id'])->delete();
            // }
            // else
            // {
            //   $question = AdminQuestion::where('id',$video_question['id'])->first();
            //   $question->video_duration = $request->video_end_time;
            //   $question->save();
            // }
          }
      }
      $my_content = AdminMyContent::updateOrCreate(
      [
        'video_id' => $request->video_id,
        'admin_id' =>  Auth::User()->id,
        'content_id' =>  $request->content_id,
      ],
      [
        "admin_id" =>           Auth::User()->id,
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

  public function addCut(Request $request)
  {
    if($request->video_id)
    {
      $video_questions = AdminQuestion::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id,'admin_id'=>Auth::User()->id])->get()->toArray();
      if(!empty($video_questions))
      {
        foreach ($video_questions as $key => $question) 
        {
          $question = AdminQuestion::where('id',$question['id'])->first();
          $question->delete();
          // $question->answer()->delete();
        }
      }

      $my_content = AdminMyContent::updateOrCreate(
      [
        'video_id' => $request->video_id,
        'admin_id' =>  Auth::User()->id,
        'content_id' =>  $request->content_id,
      ],
      [
        "admin_id" =>           Auth::User()->id,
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

  public function resetCut(Request $request)
  {
    if($request->video_id)
    {
      $video_questions = AdminQuestion::where(['video_id'=>$request->video_id,'content_id'=>$request->content_id])->get()->toArray();
      if(!empty($video_questions))
      {
        foreach ($video_questions as $key => $question) 
        {
          $question = AdminQuestion::where('id',$question['id'])->first();
          $question->delete();
          // $question->answer()->delete();
        }
      }

      $my_content = AdminMyContent::updateOrCreate(
      [
        'video_id' => $request->video_id,
        'admin_id' =>  Auth::User()->id,
        'content_id'=>        $request->content_id
      ],
      [
        "admin_id" =>          Auth::User()->id,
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

  public function deleteContent(Request $request)
  {
    if(isset($request->content_id) && !empty($request->content_id))
    {
      foreach ($request->content_id as $key => $content_id) 
      {
        $my_content = CurriculumFolderVideo::where(['id'=>$content_id,'admin_id'=> Auth::User()->id])->first();
        $my_content->delete(); 
      }
    }
    return response()->json([
    'message'=>'Deleted successfully!!',
    'status'=> true,
    ]);
  }

  public function deleteFolder(Request $request)
  {
    if(isset($request->folder_id))
    {
      $my_folder = CurriculumFolder::where(['id'=>$request->folder_id,'admin_id'=> Auth::User()->id])->first();
      if((Auth::User()->district == 0 && $my_folder->state_id == NULL) || ($my_folder->state_id != NULL && $my_folder->state_id == Auth::User()->district))
      {
        // Delete child records first to avoid foreign key constraint violations
        CurriculumFolderVideo::where('folder_id', $request->folder_id)->delete();
        CurriculumFolderFile::where('folder_id', $request->folder_id)->delete();
        StateCurriculumFolder::where('folder_id', $request->folder_id)->delete();

        $my_folder->delete();
        $child_folders =  CurriculumFolder::where(['parent_folder_id'=>$request->folder_id,'admin_id'=> Auth::User()->id])->get()->toArray();

        $deleted_folders =  StatesDeletedFolder::where(['folder_id'=>$request->folder_id])->get()->toArray();
        if(!empty($child_folders))
        {
          foreach ($child_folders as $key => $child_folder)
          {
            CurriculumFolderVideo::where('folder_id', $child_folder['id'])->delete();
            CurriculumFolderFile::where('folder_id', $child_folder['id'])->delete();
            StateCurriculumFolder::where('folder_id', $child_folder['id'])->delete();
            CurriculumFolder::where('id',$child_folder['id'])->delete();
          }
        }

        if(!empty($deleted_folders))
        {
          foreach ($deleted_folders as $key => $deleted_folder) 
          {
            StatesDeletedFolder::where('id',$deleted_folder['id'])->delete();
          }
        }
      }
      else
      {
        $deleted_folder = StatesDeletedFolder::updateOrCreate(
        [
          'state_id' => Auth::User()->district,
          'folder_id' => $request->folder_id,
        ],
        [
          'state_id' => Auth::User()->district,
          'folder_id' => $request->folder_id,
        ]);
      }
    }

    return response()->json([
    'message'=>'Deleted successfully!!',
    'status'=> true,
    ]);
  }

  public function deleteFile(Request $request)
  {
    if(isset($request->file_id))
    {
      $folder_path = public_path('admin/files');
      $file = CurriculumFolderFile::where(['id'=>$request->file_id,'admin_id'=> Auth::User()->id])->first();
      if((Auth::User()->district == 0 && $file->state_id == NULL) || ($file->state_id != NULL && $file->state_id == Auth::User()->district))
      {
        $deleted_files =  StatesDeletedFile::where(['file_id'=>$request->file_id])->get()->toArray();

        if(file_exists($folder_path.'\\'.$file->file))
        {
          File::delete($folder_path.'\\'.$file->file); 
        }
        $file->delete();
        AssignToClassQuizz::where(['file_id'=>$request->file_id])->delete();

        if(!empty($deleted_files))
        {
          foreach ($deleted_files as $key => $deleted_file) 
          {
            StatesDeletedFile::where('id',$deleted_file['id'])->delete();
          }
        }
      }
      else
      {
        $deleted_file = StatesDeletedFile::updateOrCreate(
        [
          'state_id' => Auth::User()->district,
          'file_id' => $request->file_id,
        ],
        [
          'state_id' => Auth::User()->district,
          'file_id' => $request->file_id,
        ]);
      }
    }

    return response()->json([
    'message'=>'File Deleted successfully!!',
    'status'=> true,
    ]);
  }

  public function editFolder(Request $request)
  {
    if($request->folder_id && $request->folder_name)
    {
      $folder = CurriculumFolder::where(['id'=>$request->folder_id,'admin_id'=>Auth::User()->id])->first();
      
      if($folder && ($folder->folder_type == 'new' && $folder->state_id != NULL && Auth::User()->district == $folder->state_id) || (($folder->folder_type == 'new' || $folder->folder_type == 'old') && $folder->state_id == NULL && Auth::User()->district == '0'))
      {
        $folder->folder_name = $request->folder_name;
        $folder->save();
      }
      else if($folder && ($folder->folder_type == 'new' || $folder->folder_type == 'old') && $folder->state_id == NULL && Auth::User()->district != '0')
      {
        $folder = StateCurriculumFolder::updateOrCreate(
        [
          'state_id' => Auth::User()->district,
          'folder_id' => $request->folder_id,
        ],
        [
          'state_id' => Auth::User()->district,
          'folder_id' => $request->folder_id,
          "folder_name" =>  $request->folder_name
        ]);
      }
      
      if($folder)
      {
        return response()->json([
        'data' => $folder, 
        'message'=>'Folder name updated successfully!!',
        'status'=> true
        ]);
      } 
    }
  }

  public function uploadFile(Request $request)
  {
    $folder_path = public_path('admin/files');

    if($request->file('file'))
    {
      $file = request()->file('file');
      $file_first_name = $file->getClientOriginalName();

      $file_name = time().'.'.$file->getClientOriginalExtension();
      $file->move($folder_path,$file_name);

      $folder_file = new CurriculumFolderFile();
      $folder_file->folder_id = $request->folder_id;
      $folder_file->admin_id =  Auth::User()->id;
      $folder_file->file = $file_name;
      $folder_file->file_name = $file_first_name;
      $folder_file->file_type = 'new';
      if(Auth::User()->district != NULL && Auth::User()->district != '0')
      {
        $folder_file->state_id = Auth::User()->district;
      }
      $folder_file->save();

      return response()->json([
        'message'=>'File uploaded successfully!!',
        'status'=> true
        ]);
    }
  }

  public function editFile(Request $request)
  {
    if($request->file_id && $request->file_name)
    { 
      $file_download = 'no';
      $file_view = 'no';
      if(isset($request->file_download) && $request->file_download == 1){
        $file_download = 'yes';
      }

      if(isset($request->file_view) && $request->file_view == 1){
        $file_view = 'yes';
      }

      $file = CurriculumFolderFile::where(['id'=>$request->file_id,'admin_id'=>Auth::User()->id])->first();
      if($file && ($file->file_type == 'new' && $file->state_id != NULL && Auth::User()->district == $file->state_id) || (($file->file_type == 'new' || $file->file_type == 'old') && $file->state_id == NULL && Auth::User()->district == '0'))
      {
        $file->file_name = $request->file_name;
        $file->is_downloadable = $file_download;
        $file->is_viewable = $file_view;
        $file->save();
      }
      else if($file && ($file->file_type == 'new' || $file->file_type == 'old') && $file->state_id == NULL && Auth::User()->district != '0')
      {
        $file = StateCurriculumFolderFile::updateOrCreate(
        [
          'state_id' => Auth::User()->district,
          'file_id' => $request->file_id,
        ],
        [
          'state_id' => Auth::User()->district,
          'file_id' => $request->file_id,
          "file_name" =>  $request->file_name
        ]);
      }

      if($file)
      {
        return response()->json([
        'data' => $file, 
        'message'=>'Folder name updated successfully!!',
        'status'=> true
        ]);
      } 
    }
  }

  public function uploadCkeditorFile(Request $request)
  {
    if($request->hasFile('upload')) 
    {
        $originName = $request->file('upload')->getClientOriginalName();
        $fileName = pathinfo($originName, PATHINFO_FILENAME);
        $extension = $request->file('upload')->getClientOriginalExtension();
        $fileName = $fileName.'_'.time().'.'.$extension;
        if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' )
        {
          $request->file('upload')->move(public_path('admin/ckeditor-upload'), $fileName);

          $CKEditorFuncNum = $request->input('CKEditorFuncNum');
          $url = asset('admin/ckeditor-upload/'.$fileName); 
          $msg = ''; 
          $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
             
          @header('Content-type: text/html; charset=utf-8'); 
          echo $response; 
        }
        else
        {
          $CKEditorFuncNum = $request->input('CKEditorFuncNum');
          $url = ''; 
          $msg = 'File must be image type!!'; 
          $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
          @header('Content-type: text/html; charset=utf-8'); 
          echo $response;
        }
    
    }
  }

  public function uploadCkeditorFileFive(Request $request)
  {
    if($request->hasFile('upload')) 
    {
        $originName = $request->file('upload')->getClientOriginalName();
        $fileName = pathinfo($originName, PATHINFO_FILENAME);
        $extension = $request->file('upload')->getClientOriginalExtension();
        $fileName = time().'.'.$extension;
        if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' )
        {
          $request->file('upload')->move(public_path('admin/ckeditor-upload'), $fileName);

          // $CKEditorFuncNum = $request->input('CKEditorFuncNum');
          $url = asset('admin/ckeditor-upload/'.$fileName); 
          $msg = ''; 
          // $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
          return response()->json(['fileName' => $fileName, 'uploaded'=> 1, 'url' => $url]);
             
          @header('Content-type: text/html; charset=utf-8'); 
          echo $response; 
        }
        else
        {
          $CKEditorFuncNum = $request->input('CKEditorFuncNum');
          $url = ''; 
          $msg = 'File must be image type!!'; 
          $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
          @header('Content-type: text/html; charset=utf-8'); 
          echo $response;
        }
    
    }
  }

  public function updateFolderIndex(Request $request)
  {
    $folder_ids_array = explode(',',$request->folder_ids_array);
    if(!empty($folder_ids_array))
    {
      foreach ($folder_ids_array as $key => $folder_id) 
      {
        $folder = CurriculumFolder::where('id',$folder_id)->first();
        if($folder)
        {
          $folder->folder_index = $key;
          $folder->save();
        }
      }
    }
  }

  public function updateFileIndex(Request $request)
  {
    $file_ids_array = explode(',',$request->file_ids_array);
    if(!empty($file_ids_array))
    {
      foreach ($file_ids_array as $key => $file_id) 
      {
        $file = CurriculumFolderFile::where('id',$file_id)->first();
        if($file)
        {
          $file->folder_index = $key;
          $file->save();
        }
      }
    }
  }

  public function getFolders(Request $request)
  {
    if($request->folder_id && isset($request->file_id_array) && !empty($request->file_id_array))
    {
      $folder = CurriculumFolder::where(['id'=>$request->folder_id])->first();
      
      $folder_files = CurriculumFolderFile::where(['admin_id'=>Auth::User()->id,'folder_id'=>$request->folder_id])->whereIn('id',$request->file_id_array)->get()->toArray();
      $sub_folders = CurriculumFolder::where(['parent_folder_id'=>$request->folder_id,'admin_id'=>Auth::User()->id])->get()->toArray();
      return response()->json([
        'message'=>'Folders get successfully!!',
        'status'=> true,
        'folder'=> $folder,
        'sub_folders'=> $sub_folders,
        'folder_files'=> $folder_files,
        ]); 
    }
    elseif ($request->folder_id && isset($request->content_id) && !empty($request->content_id))
    {
      $folder = CurriculumFolder::where(['id'=>$request->folder_id])->first();
      
      $folder_videos = CurriculumFolderVideo::where(['admin_id'=>Auth::User()->id,'folder_id'=>$request->folder_id])->whereIn('id',$request->content_id)->get()->toArray();
      $sub_folders = CurriculumFolder::where(['parent_folder_id'=>$request->folder_id,'admin_id'=>Auth::User()->id])->get()->toArray();
      return response()->json([
        'message'=>'Folders get successfully!!',
        'status'=> true,
        'folder'=> $folder,
        'sub_folders'=> $sub_folders,
        'folder_videos'=> $folder_videos,
        ]); 
    }

  }

  public function moveToFolder(Request $request)
  {
    if($request->folder_id && isset($request->file_id_array) && !empty($request->file_id_array))
    {
      foreach ($request->file_id_array as $key => $file_id) 
      {
        $folder_file_exist = CurriculumFolderFile::where(['id'=>$file_id,'admin_id'=> Auth::User()->id])->first();
        $folder_file_exist->folder_id = $request->folder_id;
        $folder_file_exist->save();
      }  
    }
    elseif ($request->folder_id && isset($request->content_id) && !isset($request->file_id_array)  && !empty($request->content_id)) 
    {
      foreach ($request->content_id as $key => $content_id) 
      {
        $folder_video_exist = CurriculumFolderVideo::where(['id'=>$content_id,'admin_id'=> Auth::User()->id])->first();
        $folder_video_exist->folder_id = $request->folder_id;
        $folder_video_exist->save();
      }
    }
    return response()->json([
      'message'=>'Moved successfully!!',
      'status'=> true
      ]);
  }


  public function duplicateContent(Request $request)
  {
    if(isset($request->content_id) && isset($request->folder_id))
    {
      $folder_video = new CurriculumFolderVideo();
      $folder_video->folder_id = $request->folder_id;
      $folder_video->video_id = $request->video_id;
      $folder_video->admin_id = Auth::User()->id;
      $folder_video->save();

      $admin_my_content = AdminMyContent::where(['content_id' => $request->content_id, 'admin_id'=> Auth::User()->id])->first();
      if($admin_my_content)
      {
        $my_content = new AdminMyContent();
        $my_content->content_id = $folder_video->id;
        $my_content->video_id = $admin_my_content->video_id;
        $my_content->admin_id = Auth::User()->id;
        $my_content->video_start_time =$admin_my_content->video_start_time;
        $my_content->video_end_time = $admin_my_content->video_end_time;
        $my_content->status = 'active';
        $my_content->save();

        $added_questions = AdminQuestion::where(['content_id'=>$request->content_id,'admin_id'=>Auth::User()->id])->get()->toArray();
        if(!empty($added_questions))
        {
          foreach ($added_questions as $key => $added_question) 
          {

            $correct_answer_option_array = [];
            if(is_array(json_decode($added_question['correct_answer_option'])))
            {
              $correct_answer_option = $added_question['correct_answer_option'];
            }
            else
            {
              $correct_answer_option_array[] = $added_question['correct_answer_option'];
              $correct_answer_option =  json_encode($correct_answer_option_array);
            }

            $admin_question = new AdminQuestion();
            $admin_question->admin_id = Auth::User()->id;
            $admin_question->content_id = $folder_video->id;
            $admin_question->video_id = $added_question['video_id'];
            $admin_question->question = $added_question['question'];
            $admin_question->question_type = $added_question['question_type'];
            $admin_question->correct_answer_option = $correct_answer_option;
            $admin_question->question_timing = $added_question['question_timing'];
            $admin_question->status = $added_question['status'];
            $admin_question->video_duration = $added_question['video_duration'];
            $admin_question->progress_bar_filled = $added_question['progress_bar_filled'];
            $admin_question->save();

            $admin_answers = AdminAnswer::where('question_id',$added_question['id'])->get()->toArray();
            // dd($admin_answers,$question['correct_answer_id'],is_array(json_decode($question['correct_answer_id'])),json_decode($question['correct_answer_id']));
            $right_answers_id_array = [];
            foreach ($admin_answers as $key => $admin_answer) 
            {
              $answer = new AdminAnswer();
              $answer->question_id = $admin_question->id;
              $answer->answer = $admin_answer['answer'];
              $answer->status = 'active';
              $answer->save();

              if(is_array(json_decode($added_question['correct_answer_id'])))
              {
                if(in_array($admin_answer['id'], json_decode($added_question['correct_answer_id'])))
                {
                  $right_answers_id_array[] = $answer->id;
                  $question = AdminQuestion::where('id',$admin_question->id)->first();
                  $question->correct_answer_id = json_encode($right_answers_id_array);
                  $question->save();
                }
              }
              else
              {
                if($added_question['correct_answer_id'] == $admin_answer['id'])
                {
                  $right_answers_id_array[] = $answer->id;
                  $question = AdminQuestion::where('id',$admin_question->id)->first();
                  $question->correct_answer_id = json_encode($right_answers_id_array);
                  $question->save();
                }
              }
            }
          }
        }
      }
      return response()->json([
      'message'=> 'Video duplicated in your Content successfully!!',
      'status'=> true,
      ]); 
    }
  }

  public function addLink(Request $request)
  {
    if(isset($request->file_id_array) && !empty($request->file_id_array) && isset($request->link))
    {
      foreach ($request->file_id_array as $key => $file_id) 
      {
        $file = CurriculumFolderFile::where('id',$file_id)->first();
        if($file)
        {
          $file->link = $request->link;
          $file->save();
        }
      }
      return response()->json([
      'message'=> 'Link added successfully!!',
      'status'=> true,
      ]); 
    }
  }

  public function editSubscriptionPlan(Request $request)
  {
    if(isset($request->plan_id) && isset($request->plan_name) && isset($request->plan_price))
    {
      if(preg_match("/^[0-9]+(?:\.[0-9]{1,2})?$/", $request->plan_price))
      {
        $plan = SubscriptionPlan::where('id',$request->plan_id)->first();
        $plan->name = $request->plan_name;
        $plan->price = $request->plan_price;
        $plan->save();
        return response()->json([
        'message'=> 'Plan updated successfully!!',
        'status'=> true,
        ]);
      }
      else
      {
        return response()->json([
        'message'=> "Price should be digits and can't have more than 2 decimal places",
        'status'=> false,
        ]); 
      }
    }
    else
    {
      return response()->json([
      'message'=> 'Something went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function updatePlanStatus(Request $request)
  {
    if(isset($request->plan_id) && isset($request->plan_status))
    {
      $plan = SubscriptionPlan::where('id',$request->plan_id)->first();
      if($plan)
      {
        $plan->status = $request->plan_status;
        $plan->save();
        return response()->json([
        'message'=> 'Plan status updated successfully!!',
        'status'=> true,
        ]); 
      }
      else
      {
        return response()->json([
        'message'=> 'Plan not found.',
        'status'=> false,
        ]); 
      }
    }
    else
    {
      return response()->json([
      'message'=> 'Something went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function getUsers(Request $request)
  {
    if ($request->ajax()) 
    {
      $future_year = $request->year + 1;
      $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
      $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');

      if(!empty($request->school_code))
      {
        $operator = '';
        if($request->state == '0'){
        $operator = '!=';
        }
        elseif($request->state != '0'){
         $operator = '=';
        }

        if(!empty($request->from_date) && !empty($request->to_date))
        {
          $users = VideoStatistic::join('users','video_statistics.user_id','=','users.id')
          ->join('district_school_users','users.id','=','district_school_users.user_id')
          ->where('users.role_id','!=',3)
          ->where('users.deleted_at',null)
          ->where('users.status','=',$request->status)
          ->where('users.state_id',$operator,$request->state)
          ->where('district_school_users.district_id','=',$request->school_code)
          // ->where('users.referal_code',$request->school_code)
          ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
          ->where(function ($query) {
              $query->where('users.sso_type', '!=', 'ed_link')
                    ->orWhereNull('users.sso_type');
            })
          ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
          ->groupBy('video_statistics.user_id');
          if($request->search['value'] != null)
          {
            $users->where('users.first_name', 'like', "%{$request->search['value']}%")
                  ->orwhere('users.last_name', 'like', "%{$request->search['value']}%")
                  ->orwhere('users.email', 'like', "%{$request->search['value']}%");
          }
          $users = $users->get();
        }
        else
        {
           $users = User::join('district_school_users','users.id','=','district_school_users.user_id')
            ->leftjoin('video_statistics','users.id','=','video_statistics.user_id')
            ->leftjoin('my_classes','users.id','=','my_classes.teacher_id')
            ->leftjoin('student_classes','my_classes.id','=','student_classes.class_id')
           ->where('district_school_users.district_id','=',$request->school_code)
           ->where('users.role_id','!=',3)
           ->where('users.status','=',$request->status)
            ->where('users.state_id',$operator,$request->state)
           // ->where('users.referal_code',$request->school_code)
           ->where('users.deleted_at',null)
             ->where(function ($query) {
              $query->where('users.sso_type', '!=', 'ed_link')
                    ->orWhereNull('users.sso_type');
            })
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'),\DB::raw('GROUP_CONCAT(student_classes.student_id) as student_ids'))
            ->groupBy('users.id');
          if($request->search['value'] != null)
            {
              $users->where('first_name', 'like', "%{$request->search['value']}%")
                    ->orwhere('last_name', 'like', "%{$request->search['value']}%")
                    ->orwhere('email', 'like', "%{$request->search['value']}%");
            }
            $users = $users->get();
        }
      }
      elseif (isset($request->district_id) && isset($request->school_id)) 
      {
        $operator = '';
        if($request->state == '0'){
        $operator = '!=';
        }
        elseif($request->state != '0'){
         $operator = '=';
        }

        if(!empty($request->from_date) && !empty($request->to_date))
        {
          $users = VideoStatistic::join('users as u','video_statistics.user_id','=','u.id')
                                  ->join('district_school_users','video_statistics.user_id','=','district_school_users.user_id')
                                  ->join('users','district_school_users.user_id','=','users.id')
                                  ->join('schools','district_school_users.district_id','=','schools.id')
                                  ->join('district_schools','district_school_users.school_id','=','district_schools.id')
                                  ->where('district_school_users.district_id','=',$request->district_id)
                                  ->where('district_school_users.school_id','=',$request->school_id)
                                  ->where('users.role_id','!=',3)
                                  ->where('users.deleted_at',null)
                                  ->where('users.status','=',$request->status)
                                  ->where('users.state_id',$operator,$request->state)
                                   ->where(function ($query) {
                                    $query->where('users.sso_type', '!=', 'ed_link')
                                          ->orWhereNull('users.sso_type');
                                  })
                                  ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
                                  ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
                                ->groupBy('video_statistics.user_id');
                                if($request->search['value'] != null)
                                {
                                  $users->where('users.first_name', 'like', "%{$request->search['value']}%")
                                        ->orwhere('users.last_name', 'like', "%{$request->search['value']}%")
                                        ->orwhere('users.email', 'like', "%{$request->search['value']}%");
                                }
                                $users = $users->get();
        }
        else
        {
          $users = DistrictSchoolUser::join('users','district_school_users.user_id','=','users.id')
                                  ->join('schools','district_school_users.district_id','=','schools.id')
                                  ->join('district_schools','district_school_users.school_id','=','district_schools.id')
                                  ->where('district_school_users.district_id','=',$request->district_id)
                                  ->where('district_school_users.school_id','=',$request->school_id)
                                  ->where('users.role_id','!=',3)
                                  ->where('users.deleted_at',null)
                                  ->where('users.status','=',$request->status)
                                  ->where('users.state_id',$operator,$request->state)
                                    ->where(function ($query) {
                                    $query->where('users.sso_type', '!=', 'ed_link')
                                          ->orWhereNull('users.sso_type');
                                  })
                                  ->select('users.*');
                                  if($request->search['value'] != null)
                                    {
                                      $users->where('users.first_name', 'like', "%{$request->search['value']}%")
                                            ->orwhere('users.last_name', 'like', "%{$request->search['value']}%")
                                            ->orwhere('users.email', 'like', "%{$request->search['value']}%");
                                    }
                                    $users = $users->get();
        }
      }
      else
      {
        if(Auth::User()->role_id == 4)
        {
          $school = School::where('id',Auth::User()->school->school_id)->first();
          $users = User::where('role_id','!=',3)->where('referal_code',$school->referral_code)->where('deleted_at',null)->get();

          $users_id = [];
          foreach ($users as $key => $user) 
          {
            $users_id[] = $user->id;   
          } 
          $total_views = 0;
          $total_live_views_teacher = '';
          $total_live_unique_views_teacher = 'no';
          $total_student_views = 0;
          $total_student_live_video_views = '';
          $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
          ->groupBy('video_id')->get();
        }
        else
        {
          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $users = VideoStatistic::join('users','video_statistics.user_id','=','users.id')
            ->where('users.role_id','!=',3)
            ->where('users.deleted_at',null)
            ->where('users.status','=',$request->status)
             ->where(function ($query) {
              $query->where('users.sso_type', '!=', 'ed_link')
                    ->orWhereNull('users.sso_type');
            })
            ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
            ->groupBy('video_statistics.user_id');
            if($request->search['value'] != null)
            {
              $users->where('users.first_name', 'like', "%{$request->search['value']}%")
                    ->orwhere('users.last_name', 'like', "%{$request->search['value']}%")
                    ->orwhere('users.email', 'like', "%{$request->search['value']}%");
            }
            $users = $users->get();
          }
          else
          {
            $users = User::leftjoin('video_statistics','users.id','=','video_statistics.user_id')
            ->leftjoin('my_classes','users.id','=','my_classes.teacher_id')
            ->leftjoin('student_classes','my_classes.id','=','student_classes.class_id')
            ->where('users.role_id','!=',3)->where('users.deleted_at',null)
            ->where('users.status','=',$request->status)
            ->where(function ($query) {
              $query->where('users.sso_type', '!=', 'ed_link')
                    ->orWhereNull('users.sso_type');
            })
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'),\DB::raw('GROUP_CONCAT(student_classes.student_id) as student_ids'))
            ->groupBy('users.id');
            if($request->search['value'] != null)
            {
              $users->where('first_name', 'like', "%{$request->search['value']}%")
                    ->orwhere('last_name', 'like', "%{$request->search['value']}%")
                    ->orwhere('email', 'like', "%{$request->search['value']}%");
            }
            $users = $users->get();
          }
        }
      }
      $total_count = count($users);
      $users_chunks = $users->chunk($request->length);
      $start = $request->start;
      $length = $request->length;
     
      if($request->start >= 0 && $request->length && $users_chunks->isNotEmpty())
      { 
        $start_index = (int)($request->start/$request->length);
        if($request->search['value'] == null)
        {
          $users = $users_chunks[$start_index];
        }
        else
        {
          $start = 0;
        }
      }

      return Datatables::of($users)
              ->setOffset($start)
              ->setTotalRecords($total_count)
              ->addIndexColumn()
              ->addColumn('action', function($users)
              {
                if($users->status == 'active')
                {      
                  $checkbox_checked = "checked";  
                }
                else
                {  
                  $checkbox_checked = ""; 
                }
                
                $array_users = $users->toArray();
                // $user_videos_stats = VideoStatistic::where('user_id',$users->id)->first();
                // if(isset($users->total_views) && $users->total_views)
                if(array_key_exists('total_views',$array_users) && $users->total_views)
                // if($user_videos_stats)
                {
                  if(Auth::User()->role_id == 4)
                  {
                    $user_type = '/district-management/';
                  }
                  else
                  {
                    $user_type = '/admin/';
                  }
                  $url = url($user_type.'user-videos-stats/'.$users->id);
                  $icon = '<a href="'.$url.'" target="_blank" style="color:black;"><i class="fa fa-bar-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="View videos statistics"></i></a>';
                }
                else if(!array_key_exists('total_views',$array_users))
                {
                  $icon = "";
                  $user_videos_stats = VideoStatistic::where('user_id',$users->id)->first();
                  if($user_videos_stats)
                  {
                    if(Auth::User()->role_id == 4)
                    {
                      $user_type = '/district-management/';
                    }
                    else
                    {
                      $user_type = '/admin/';
                    }
                    $url = url($user_type.'user-videos-stats/'.$users->id);
                    $icon = '<a href="'.$url.'" target="_blank" style="color:black;"><i class="fa fa-bar-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="View videos statistics"></i></a>';
                  }
                  else
                  {
                    $icon = "";
                  }
                }
                else
                {
                  $icon = "";
                }
                
                if($users->role_id == 1)
                {
                    // $students = StudentClass::join('users','student_classes.student_id','=','users.id')
                    //         ->join('my_classes','student_classes.class_id','=','my_classes.id')
                    //         ->where('my_classes.teacher_id','=',$users->id)
                    //         ->where('my_classes.status','=','active')
                    //         ->where('my_classes.deleted_at',null)
                    //         ->where('users.role_id',2)
                    //         ->select('users.*')
                    //         ->groupBy('student_classes.student_id')
                    //         ->get()->toArray();
                  // if(!empty($students))

                  // if(isset($users->student_id) && $users->student_id)
                  if(array_key_exists('student_id',$array_users) && $users->student_id)
                  {
                    if(Auth::User()->role_id == 4)
                    {
                      $user_type = '/district-management/';
                    }
                    else
                    {
                      $user_type = '/admin/';
                    }
                    $url = url($user_type.'teacher-students/'.$users->id);
                    $view_icon ='<a href="'.$url.'" style="color:black;" class="teacher_url"><i class="fa fa-users" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="View students"></i></a>';
                  }
                  else if(!array_key_exists('student_id',$array_users))
                  {
                    $view_icon = "";
                    $students = StudentClass::join('users','student_classes.student_id','=','users.id')
                            ->join('my_classes','student_classes.class_id','=','my_classes.id')
                            ->where('my_classes.teacher_id','=',$users->id)
                            ->where('my_classes.status','=','active')
                            ->where('my_classes.deleted_at',null)
                            ->where('users.role_id',2)
                            ->select('users.*')
                            ->groupBy('student_classes.student_id')
                            ->get()->toArray();
                    if(!empty($students))
                    {
                      if(Auth::User()->role_id == 4)
                      {
                        $user_type = '/district-management/';
                      }
                      else
                      {
                        $user_type = '/admin/';
                      }
                      $url = url($user_type.'teacher-students/'.$users->id);
                      $view_icon ='<a href="'.$url.'" style="color:black;" class="teacher_url"><i class="fa fa-users" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="View students"></i></a>';
                    }
                    else
                    {
                      $view_icon = "";
                    } 
                  }
                  else{
                    $view_icon = "";
                  }
                }
                else
                {
                  $view_icon = "";
                }
                
                if(Auth::User()->role_id == 4)
                {
                  $checkbox_btn = "";
                }
                else
                {
                  $calendar_icon = "";
                  $view_grade_book_icon = "";
                   $grade_book_url = "";
                   $edit_icon_email = "";
                  $checkbox_btn = '<input type="checkbox" class="custom-control-input update-user-status" title="Edit" id="customSwitch'.$users->id.'" data-id="'.$users->id.'" '.$checkbox_checked.' >
                  <label class="custom-control-label" for="customSwitch'.$users->id.'" data-toggle="tooltip" data-placement="top" title="Update User Status"></label>';
                  $edit_icon ='<i class="fa fa-edit change_password" aria-hidden="true" data-toggle-tooltip="tooltip" data-placement="top" title="Change password" data-id="'.$users->id.'" style="cursor:pointer;" data-toggle="modal" data-target="#change-password-modal"></i>';
                  // $edit_icon_email ='<i class="fa fa-edit change_email" aria-hidden="true" data-toggle-tooltip="tooltip" data-placement="top" title="Change email" data-id="'.$users->id.'" style="cursor:pointer;" data-toggle="modal" data-target="#change-email-modal"></i>';
                  
                  if(array_key_exists('student_id',$array_users))
                  {
                    if($users->role_id == 1 && (($users->referal_code == NULL && $users->districtSchoolUser == NULL) || ($users->referal_code == NULL && $users->districtSchoolUser != NULL))) {
                    $calendar_icon = '<i class="fa fa-calendar-plus-o extend_trial_date" aria-hidden="true" data-toggle-tooltip="tooltip" data-placement="top" title="Extend trial date" data-id="'.$users->id.'" style="cursor:pointer;" data-toggle="modal" data-target="#extend-trial-date-modal" onclick="setTrialDate()"></i>';
                  }
                   }
                  else{
                  $is_district_user = DistrictSchoolUser::where('user_id',$users->id)->first();
                  if($users->role_id == 1 && (($users->referal_code == NULL && $is_district_user == NULL) || ($users->referal_code == NULL && $is_district_user != NULL))) {
                    $calendar_icon = '<i class="fa fa-calendar-plus-o extend_trial_date" aria-hidden="true" data-toggle-tooltip="tooltip" data-placement="top" title="Extend trial date" data-id="'.$users->id.'" style="cursor:pointer;" data-toggle="modal" data-target="#extend-trial-date-modal" onclick="setTrialDate()"></i>';
                  }
                 }

                  if($users->role_id == 1)
                  {
                    $grade_book_url = url('/view-grade-book/'.$users->id);
                    $view_grade_book_icon = '<a href="'.$grade_book_url.'" target="_blank"><i class="fa fa-eye" data-toggle-tooltip="tooltip" aria-hidden="true"  data-placement="top" title="View grade book" style="cursor:pointer;color:#000;"></i></a>';
                  }
                }
                
                $btn = '<div class="action-btn">
               
                <div class="custom-control custom-switch">
                '.$checkbox_btn.'
                '.$edit_icon.'
                '.$calendar_icon.'
                '.$icon.' '.$view_icon.'
                '.$view_grade_book_icon.'
                </div>
                </div>';
                return $btn;
              })
              ->editColumn('role_id',function($users)
              {
                if($users->role_id == '1')
                {
                  return 'Teacher';
                }
                elseif ($users->role_id == '2') 
                {
                  return 'Student';
                }
                elseif ($users->role_id == '4') 
                {
                  return 'District Management';
                }
              })
              ->editColumn('mobile_no',function($users)
              {
                if($users->mobile_no == null)
                {
                  return 'N/A';
                }
                else
                {
                  return $users->mobile_no;
                }
              })
               ->editColumn('created_at',function($users)
              {
                if($users->created_at)
                {
                  return date('d-m-Y',strtotime($users->created_at));
                }
              })
              ->rawColumns(['action'])
              ->make(true);
    }
    // else
    // {
    //   return view('admin.district-management-users');
    // }
  }
  
    public function getTeacherStudents(Request $request)
    {
        if ($request->ajax()) 
        {
          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $users = StudentClass::join('users','student_classes.student_id','=','users.id')
                                ->join('my_classes','student_classes.class_id','=','my_classes.id')
                                ->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
                                ->where('my_classes.teacher_id','=',$request->teacher_id)
                                ->where('my_classes.status','=','active')
                                ->where('my_classes.deleted_at',null)
                                ->where('users.role_id',2)
                                ->where('users.deleted_at','=',null)
                                ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
                                ->select('users.*','my_classes.class_code')
                                ->groupBy('student_classes.student_id')
                                ->get();

            $total_videos_watched = StudentClass::join('users','student_classes.student_id','=','users.id')
                            ->join('my_classes','student_classes.class_id','=','my_classes.id')
                            ->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
                            ->where('my_classes.teacher_id','=',$request->teacher_id)
                            ->where('my_classes.status','=','active')
                            ->where('my_classes.deleted_at',null)
                            ->where('users.role_id',2)
                            ->where('users.deleted_at','=',null)
                             ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
                            ->groupBy('video_statistics.video_id')
                            ->get();
          }
          else
          {
            // $requested_year = $request->year;
            // $next_year = $requested_year + 1;
            // $start_date = $requested_year.'-08-01';
            // $end_date = $next_year.'-06-30';

            $future_year = $request->year + 1;
            $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
            $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');

            $users = StudentClass::join('users','student_classes.student_id','=','users.id')
                                ->join('my_classes','student_classes.class_id','=','my_classes.id')
                                ->join('assign_to_classes','student_classes.class_id','=','assign_to_classes.class_id')
                                ->where('my_classes.teacher_id','=',$request->teacher_id)
                                ->where('my_classes.status','=','active')
                                ->where('my_classes.deleted_at',null)
                                ->where('users.role_id',2)
                                ->where('users.deleted_at','=',null)
                                // ->whereBetween('users.created_at', array($start_date, $end_date))
                                ->where('assign_to_classes.start_date','>=',$start_date)
                                ->where('assign_to_classes.due_date','<=',$end_date)
                                ->select('users.*','my_classes.class_code')
                                ->groupBy('student_classes.student_id')
                                ->get();
            $total_videos_watched = StudentClass::join('users','student_classes.student_id','=','users.id')
                            ->join('my_classes','student_classes.class_id','=','my_classes.id')
                            ->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
                            ->join('assign_to_classes','student_classes.class_id','=','assign_to_classes.class_id')
                            ->where('my_classes.teacher_id','=',$request->teacher_id)
                            ->where('my_classes.status','=','active')
                            ->where('my_classes.deleted_at',null)
                            ->where('users.role_id',2)
                            ->where('users.deleted_at','=',null)
                            // ->whereBetween('users.created_at', array($start_date, $end_date))
                            ->where('assign_to_classes.start_date','>=',$start_date)
                            ->where('assign_to_classes.due_date','<=',$end_date)
                            ->groupBy('video_statistics.video_id')
                            ->get();
          }

          
          $total_views = 0;

          if(!empty($request->from_date) && !empty($request->to_date))
          {
            foreach ($users as $key => $user) 
            {
              $user_total_views = VideoStatistic::where('user_id',$user->id)
              ->whereBetween('created_at', array($request->from_date, $request->to_date))
              ->sum('watched_count');
                $total_views += $user_total_views;
            }  
          }
          else
          {
            foreach ($users as $key => $user) 
            {
              $user_total_views = VideoStatistic::where('user_id',$user->id)
              ->whereBetween('created_at', array($start_date, $end_date))
              ->sum('watched_count');
              $total_views += $user_total_views;    
            } 
          }
          // foreach ($users as $key => $user) 
          // {
          //     $user_total_views = VideoStatistic::where('user_id',$user->id)->sum('watched_count');
          //     $total_views += $user_total_views;    
          // }  

          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $total_download_files = FileActionLog::where('user_id',$request->teacher_id)
            ->whereBetween('created_at', array($request->from_date, $request->to_date))
            ->get()->count();  
          }
          else
          {
            $total_download_files = FileActionLog::where('user_id',$request->teacher_id)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->get()->count();
          }                   
          return Datatables::of($users)
          ->with('total_videos_watched',count($total_videos_watched))
          ->with('total_views',$total_views)
          ->with('total_download_files',$total_download_files)
                  ->addIndexColumn()
                  ->addColumn('action', function($users)
                  {
                    
                    if($users->status == 'active')
                    {      
                      $checkbox_checked = "checked";  
                    }
                    else
                    {  
                      $checkbox_checked = ""; 
                    }
    
                    $user_videos_stats = VideoStatistic::where('user_id',$users->id)->first();
                    if($user_videos_stats)
                    {
                        if(Auth::User()->role_id == 4)
                        {
                            $user_type = '/district-management/';
                        }
                        else
                        {
                            $user_type = '/admin/';
                        }
                      $url = url($user_type.'user-videos-stats/'.$users->id);
                      $icon = '<a href="'.$url.'" style="color:black;"><i class="fa fa-bar-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="View videos statistics"></i></a>';
                    }
                    else
                    {
                      $icon = "";
                    }
                    
                    if(Auth::User()->role_id == 4)
                    {
                        $checkbox_btn = "";
                    }
                    else
                    {
                        $checkbox_btn = '<input type="checkbox" class="custom-control-input update-user-status" title="Edit" id="customSwitch'.$users->id.'" data-id="'.$users->id.'" '.$checkbox_checked.' >
                        <label class="custom-control-label" for="customSwitch'.$users->id.'" data-toggle="tooltip" data-placement="top" title="Update User Status"></label>';
                    }
        
                    $btn = '<div class="action-btn">
                   
                    <div class="custom-control custom-switch">
                    '.$checkbox_btn.'
                    '.$icon.'
                    </div>
                    </div>';
                    return $btn;
                  })
                  ->editColumn('role_id',function($users)
                  {
                    if($users->role_id == '1')
                    {
                      return 'Teacher';
                    }
                    elseif ($users->role_id == '2') 
                    {
                      return 'Student';
                    }
                  })
                  ->editColumn('classes',function($users)
                  {
                    $classes = StudentClass::join('my_classes','student_classes.class_id','=','my_classes.id')
                                ->where('student_classes.student_id','=',$users->id)
                                ->pluck('my_classes.class_code')
                                ->toArray();
                    return implode(",",$classes);
                  })
                  ->editColumn('mobile_no',function($users)
                  {
                    if($users->mobile_no == null)
                    {
                      return 'N/A';
                    }
                    else
                    {
                      return $users->mobile_no;
                    }
                  })
                  ->editColumn('created_at',function($users)
                  {
                    if($users->created_at)
                    {
                      return date('d-m-Y',strtotime($users->created_at));
                    }
                  })
                  ->rawColumns(['action'])
                  ->make(true);
        }
        else
        {
          $teacher = User::where('id',$request->teacher_id)->first();
          $teacher_name = $teacher->first_name.' '.$teacher->last_name."'s Students";
          if(Auth::User()->role_id == 4)
          {
            // $school_years = explode(',', env('SCHOOL_YEARS'));
            $school_years = [];
            for ($i=env('SCHOOL_START_YEAR'); $i <= date('Y') ; $i++) 
            { 
              if(date('Y') == $i && date('n') >= 8 && date('j') >= 1)
              {
                $school_years[] = $i;
              }
              elseif(date('Y') != $i )
              {
                $school_years[] = $i;
              }
            }
            
            $school_years =  array_reverse($school_years);
      
            $start_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_START'), 10));
            $end_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_END'), 10));

            if(!empty($school_years))
            {
              $school_year_periods = [];
              foreach ($school_years as $key => $school_year) 
              {
                $future_year = $school_year + 1;
                $start_date = $start_month.' '.env('SCHOOL_DAY_START').','.$school_year;
                $end_date = $end_month.' '.env('SCHOOL_DAY_END').','.$future_year;
                $school_year_period ['school_year_period'] = $start_date.' - '.$end_date;
                $school_year_period ['year'] = $school_year;
                $school_year_periods[]= $school_year_period;
              }
            }
            return view('admin.district-management-teacher-students',compact('teacher_name','school_year_periods'));
          }
          else
          {
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            // $school_years = explode(',', env('SCHOOL_YEARS'));

            $school_years = [];
            for ($i=env('SCHOOL_START_YEAR'); $i <= date('Y') ; $i++) 
            { 
              if(date('Y') == $i && date('n') >= 8 && date('j') >= 1)
              {
                $school_years[] = $i;
              }
              elseif(date('Y') != $i )
              {
                $school_years[] = $i;
              }
            }
            
            $school_years =  array_reverse($school_years);
      
            $start_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_START'), 10));
            $end_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_END'), 10));

            if(!empty($school_years))
            {
              $school_year_periods = [];
              foreach ($school_years as $key => $school_year) 
              {
                $future_year = $school_year + 1;
                $start_date = $start_month.' '.env('SCHOOL_DAY_START').','.$school_year;
                $end_date = $end_month.' '.env('SCHOOL_DAY_END').','.$future_year;
                $school_year_period ['school_year_period'] = $start_date.' - '.$end_date;
                $school_year_period ['year'] = $school_year;
                $school_year_periods[]= $school_year_period;
              }
            }
            return view('admin.teacher-students',compact('teacher_name','from_date','to_date','school_year_periods'));
          }
        }
    }

  
  public function getUserVideosStats(Request $request)
  {
    if ($request->ajax()) 
    {
      if(!empty($request->from_date) && !empty($request->to_date))
      {
        $stats = VideoStatistic::where('user_id',$request->user_id)
        ->whereBetween('created_at', array($request->from_date, $request->to_date))
        ->groupBy('created_at','video_id')->get();
        
        $total_videos_watched = VideoStatistic::where('user_id',$request->user_id)
        ->whereBetween('created_at', array($request->from_date, $request->to_date))
        ->groupBy('video_id')->get();
        
        $watched_count = VideoStatistic::where('user_id',$request->user_id)
        ->whereBetween('created_at', array($request->from_date, $request->to_date))
        ->select(\DB::raw('SUM(video_statistics.watched_count) as total_views'))
        ->groupBy('user_id')->get();
      }
      else
      {
        // $requested_year = $request->year;
        // $next_year = $requested_year + 1;
        // $start_date = $requested_year.'-07-01';
        // $end_date = $next_year.'-06-30';

        $future_year = $request->year + 1;
        $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
        $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');

        $stats = VideoStatistic::where('user_id',$request->user_id)
        ->whereBetween('created_at', array($start_date, $end_date))
        ->groupBy('created_at','video_id')->get();
        $total_videos_watched = VideoStatistic::where('user_id',$request->user_id)
        ->whereBetween('created_at', array($start_date, $end_date))
        ->groupBy('video_id')->get();
        
         $watched_count = VideoStatistic::where('user_id',$request->user_id)
        ->whereBetween('created_at', array($start_date, $end_date))
        ->select(\DB::raw('SUM(video_statistics.watched_count) as total_views'))
        ->groupBy('user_id')->get();
      }
      // dd($stats);
      if(isset($watched_count[0]))
      {
        $total_views = $watched_count[0]['total_views'];
      }
      else
      {
        $total_views = 0;
      }
      return Datatables::of($stats)
              ->with('total_videos_watched',count($total_videos_watched))
              ->with('total_views',$total_views)
              ->addIndexColumn()
              ->editColumn('thumbnail',function($stats)
              {
                $video_info = $this->singleVideo($stats->video_id);
                $thumbnail = "N/A";
                if(isset($video_info->items[0])){
                  $thumbnail = $video_info->items[0]->snippet->thumbnails->medium->url;
                  $stats->video_info = $video_info;
                }
                return $thumbnail;
              })
              ->editColumn('title',function($stats) 
              {
                // $video_info = $this->singleVideo($stats->video_id);
                $title = "N/A";
                // if(isset($video_info->items[0])) {
                //  $title = \Illuminate\Support\Str::limit($video_info->items[0]->snippet->title,$limit = 50, $end = ' ...');
                // }
                if(isset($stats->video_info->items[0])) {
                 $title = \Illuminate\Support\Str::limit($stats->video_info->items[0]->snippet->title,$limit = 50, $end = ' ...');
                }
                return $title;
              })
              ->editColumn('watched_count',function($stats)
              {
                
                return $stats->watched_count. ' times';
                
              })
              ->editColumn('created_at',function($stats)
              {
                if($stats->created_at)
                {
                  return date('d-m-Y',strtotime($stats->created_at));
                }
              })
              // ->rawColumns(['action'])
              ->make(true);
    }
    else
    {
      if(Auth::User()->role_id == 4)
      {
        // $school_years = explode(',', env('SCHOOL_YEARS'));

        $school_years = [];
        for ($i=env('SCHOOL_START_YEAR'); $i <= date('Y') ; $i++) 
        { 
          if(date('Y') == $i && date('n') >= 8 && date('j') >= 1)
          {
            $school_years[] = $i;
          }
          elseif(date('Y') != $i )
          {
            $school_years[] = $i;
          }
        }

        $school_years =  array_reverse($school_years);
      
        $start_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_START'), 10));
        $end_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_END'), 10));

        if(!empty($school_years))
        {
          $school_year_periods = [];
          foreach ($school_years as $key => $school_year) 
          {
            $future_year = $school_year + 1;
            $start_date = $start_month.' '.env('SCHOOL_DAY_START').','.$school_year;
            $end_date = $end_month.' '.env('SCHOOL_DAY_END').','.$future_year;
            $school_year_period ['school_year_period'] = $start_date.' - '.$end_date;
            $school_year_period ['year'] = $school_year;
            $school_year_periods[]= $school_year_period;
          }
        }
        return view('admin.district-management-user-videos-stats',compact('school_year_periods'));
      }
      else
      {
        // $school_years = explode(',', env('SCHOOL_YEARS'));

        $school_years = [];
        for ($i=env('SCHOOL_START_YEAR'); $i <= date('Y') ; $i++) 
        { 
          if(date('Y') == $i && date('n') >= 8 && date('j') >= 1)
          {
            $school_years[] = $i;
          }
          elseif(date('Y') != $i )
          {
            $school_years[] = $i;
          }
        }
      
        $school_years =  array_reverse($school_years);

        $start_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_START'), 10));
        $end_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_END'), 10));

        if(!empty($school_years))
        {
          $school_year_periods = [];
          foreach ($school_years as $key => $school_year) 
          {
            $future_year = $school_year + 1;
            $start_date = $start_month.' '.env('SCHOOL_DAY_START').','.$school_year;
            $end_date = $end_month.' '.env('SCHOOL_DAY_END').','.$future_year;
            $school_year_period ['school_year_period'] = $start_date.' - '.$end_date;
            $school_year_period ['year'] = $school_year;
            $school_year_periods[]= $school_year_period;
          }
        }
        return view('admin.user-videos-stats',compact('school_year_periods'));
      }
    }
  }
  
  public function updateUserStatus(Request $request)
  {
    if(isset($request->user_id) && isset($request->status))
    {
      $user = User::where('id',$request->user_id)->first();
      if($user)
      {
        $email_verified = $request->status == 'active' ? 'yes' : 'no';
        $user->status = $request->status;
        $user->email_verified = $email_verified;
        $user->save();
        return response()->json([
        'message'=> 'User status updated successfully!!',
        'status'=> true,
        ]); 
      }
      else
      {
        return response()->json([
        'message'=> 'User not found.',
        'status'=> false,
        ]); 
      }
    }
    else
    {
      return response()->json([
      'message'=> 'Something went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function updateSchoolStatus(Request $request)
  {
    if(isset($request->school_id) && isset($request->status))
    {
      $school = School::where('id',$request->school_id)->first();
      if($school)
      {
        $school->status = $request->status;
        $school->save();
        return response()->json([
        'message'=> 'District status updated successfully!!',
        'status'=> true,
        ]); 
      }
      else
      {
        return response()->json([
        'message'=> 'District not found.',
        'status'=> false,
        ]); 
      }
    }
    else
    {
      return response()->json([
      'message'=> 'Something went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function addSchool(Request $request)
  {
    if($request->school_name && $request->address && $request->email_id && $request->contact_person_name && $request->contact_number && $request->no_of_users && is_numeric($request->no_of_users))
    {
      if(isset($request->school_id) && $request->school_id)
      {
        $code = School::where('id',$request->school_id)->first()->referral_code;
        $message = 'updated';
      }
      else
      {
        $code = $this->generateUniqueCode();
        $message = "added";
      }

      $school = School::updateOrCreate(
      [
        'id' => $request->school_id,
      ],
      [
        "name" =>        $request->school_name,
        "address" =>     $request->address,
        "email" =>       $request->email_id,
        "contact_person_name" => $request->contact_person_name,
        "contact_number" =>   $request->contact_number,
        "referral_code" => $code,
        "no_of_users" => $request->no_of_users,
      ]);

      return response()->json([
      'message'=> 'District' .$message. 'successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }
  public function getSchools(Request $request)
  {
    if($request->ajax()) 
    {
      $schools = School::where(function ($query) {
              $query->where('sso_type', '!=', 'ed_link')
                ->orWhereNull('sso_type');
              })->get();
      return Datatables::of($schools)
      ->addIndexColumn()
      ->addColumn('action', function($schools)
      {
        
        if($schools->status == 'active')
        {      
          $checkbox_checked = "checked";  
        }
        else
        {  
          $checkbox_checked = ""; 
        }
        $btn = 
        '<div class="action-btn row mr-1">
          <div class="mr-1 edit-school" data-toggle="tooltip" data-placement="top" title="Edit District" data-id="'.$schools->id.'" data-school-name="'.$schools->name.'" data-address="'.$schools->address.'" data-email-id="'.$schools->email.'" data-contact-person-name="'.$schools->contact_person_name.'" data-contact-number="'.$schools->contact_number.'" data-no-of-users="'.$schools->no_of_users.'" style="cursor:pointer"><i class="far fa-edit"></i></div>
          
          <div class="custom-control custom-switch">
          <input type="checkbox" class="custom-control-input update-school-status" title="Edit" id="customSwitch'.$schools->id.'" data-id="'.$schools->id.'" '.$checkbox_checked.' >
          <label class="custom-control-label" for="customSwitch'.$schools->id.'" data-toggle="tooltip" data-placement="top" title="Update District Status"></label>
          </div>
          <div class="mr-1 delete-school" data-toggle="tooltip" data-placement="top" title="Delete District" data-id="'.$schools->id.'" style="cursor:pointer"><i class="fa fa-trash" style="color:red"></i></div>
        </div>';
        return $btn;
      })
      ->editColumn('status',function($school)
      {
        return ucfirst($school->status);
      })
      ->rawColumns(['action'])
      ->make(true);
    }
  }

  public function regenerateCode(Request $request)
  {
    if(isset($request->school_id) && $request->school_id)
    {
      $school = School::where('id',$request->school_id)->first();
      $school->referral_code = $this->generateUniqueCode();
      $school->save();
      return response()->json([
      'message'=> 'Referral code generated successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function deleteSchool(Request $request)
  {
    if(isset($request->school_id) && $request->school_id)
    {
      $school = School::where('id',$request->school_id)->first();
      $school->delete();
      DistrictSchool::where('district_id',$request->school_id)->delete();
      DistrictSchoolUser::where('district_id',$request->school_id)->delete();
      return response()->json([
      'message'=> 'District deleted successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function addTutorialVideo(Request $request)
  {
    if(isset($request->video_url) && $request->video_title)
    {
      $tutorial_video = new TutorialVideo();
      preg_match(
        '/[\?\&]v=([^\?\&]+)/',
        $request->video_url,
        $matches
      );
      $youtube_id = $matches[1];
      $youtube_embed_url = "https://www.youtube.com/embed/".$youtube_id;

      $tutorial_video->video_url = $youtube_embed_url;
      $tutorial_video->video_title = $request->video_title;
      $tutorial_video->video_description = $request->video_desc;
      $tutorial_video->save();
      return response()->json([
      'message'=> 'Video Added successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }
  
  public function generateUniqueCode()
  {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'.time();
    $charactersNumber = strlen($characters);
    $codeLength = 6;

    $code = '';

    while (strlen($code) < 6) 
    {
      $position = rand(0, $charactersNumber - 1);
      $character = $characters[$position];
      $code = $code.$character;
    }

    if (School::where('referral_code', $code)->exists()) 
    {
      $this->generateUniqueCode();
    }

    return $code;
  }
  
  public function exportVideoStats(Request $request)
  {
    $start_date = NULL;
    $end_date = NULL;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    if(isset($request->year) && $request->year != 'null')
    {
      $from_date = NULL;
      $to_date = NULL;
      // $requested_year = $request->year;
      // $next_year = $requested_year + 1;
      // $start_date = $requested_year.'-07-01';
      // $end_date = $next_year.'-06-30';
      $future_year = $request->year + 1;
      $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
      $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');
    }

    $user = User::where('id',$request->user_id)->first();
    return (new VideoStatsExport($request->user_id,$from_date,$to_date,$start_date,$end_date))->download($user->first_name.$user->last_name.'.xlsx');
  }
  
  public function addUser(AddUserValidation $request)
  {
    $user = new User();
    $user->first_name = $request->first_name;
    $user->last_name = $request->last_name;
    $user->email = $request->email;
    $user->mobile_no = $request->country_code.$request->mobile_no;
    $user->password = bcrypt($request->password);
    $user->role_id = 4;
    $user->email_verified = 'yes';
    $user->status = 'active';
    $user->save();

    $school =
    [
      "school_id" => $request->school
    ] ;

    $user->school()->create($school);

    return response()->json([
      'message'=> 'User Added successfully!!.',
      'status'=> true,
      ]); 
  }

  public function changePassword(ChangePasswordValidation $request)
  {
    if (Hash::check($request->old_password, Auth::user()->password)) {
      $auth_user = Auth::User();
      $auth_user->password = bcrypt($request->new_password);
      $auth_user->save();
      return response()->json([
        'message'=> 'Your password has been updated.',
        'status'=> true,
        ]); 
    } else {
      return response()->json([
        'message'=> 'The old password you provided is not a correct',
        'status'=> false,
        ]); 
    }
  }
  
  
  public function addDistrict(Request $request)
  {
    if(isset($request->district_name) && $request->district_name)
    {
      if(isset($request->district_id) && $request->district_id)
      {
        $message = 'updated';
      }
      else
      {
        $message = "added";
      }

      $district = DistrictSchool::updateOrCreate(
      [
        'id' => $request->district_id,
      ],
      [
        "district_id" =>  $request->district,
        "name" =>  $request->district_name,
        "address" =>  $request->address
      ]);

      return response()->json([
        'message'=> 'School ' .$message. ' successfully!!.',
        'status'=> true,
        ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }
  public function getDistricts(Request $request)
  {
    if ($request->ajax()) 
    {
      $districts = DistrictSchool::where(function ($query) {
              $query->where('sso_type', '!=', 'ed_link')
                ->orWhereNull('sso_type');
              })->where('deleted_at',null)->get();
      return Datatables::of($districts)
              ->addIndexColumn()
              ->addColumn('action', function($districts)
              {
                
                if($districts->status == 'active')
                {      
                  $checkbox_checked = "checked";  
                }
                else
                {  
                  $checkbox_checked = ""; 
                }
              
                $checkbox_btn = "";
                // $checkbox_btn = '<input type="checkbox" class="custom-control-input update-user-status" title="Edit" id="customSwitch'.$districts->id.'" data-id="'.$districts->id.'" '.$checkbox_checked.' >
                // <label class="custom-control-label" for="customSwitch'.$districts->id.'" data-toggle="tooltip" data-placement="top" title="Update District Status"></label>';

                $btn = '<div class="action-btn row mr-1">
                <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input update-district-status" title="Edit" id="customSwitch'.$districts->id.'" data-id="'.$districts->id.'" '.$checkbox_checked.' >
                <label class="custom-control-label" for="customSwitch'.$districts->id.'" data-toggle="tooltip" data-placement="top" title="Update School Status"></label>
                </div>
                <div class="mr-1 edit-district" data-toggle="tooltip" data-placement="top" title="Edit School" data-id="'.$districts->id.'" data-district-name="'.$districts->name.'" data-district-id="'.$districts->district_id.'" data-address="'.$districts->address.'" style="cursor:pointer"><i class="far fa-edit"></i></div>
                
                <div class="mr-1 delete-district" data-toggle="tooltip" data-placement="top" title="Delete School" data-id="'.$districts->id.'" style="cursor:pointer"><i class="fa fa-trash" style="color:red"></i></div>
                </div>';
                return $btn;
              })
              ->editColumn('district_id',function($districts)
              {
                $district = School::where('id',$districts->district_id)->first();
                if(isset($district->id))
                {
                  return $district->name;
                } 
                else
                {
                  return 'N/A';
                }
              })
              ->editColumn('status',function($districts)
              {
                return ucfirst($districts->status);
              })
              ->editColumn('created_at',function($districts)
              {
                if($districts->created_at)
                {
                  return date('d-m-Y',strtotime($districts->created_at));
                }
              })
              ->rawColumns(['action'])
              ->make(true);
    }
    else
    {
      $districts = School::where('status','active')->get()->toArray();
      return view('admin.district', compact('districts'));
    }
  }
  public function deleteDistrict(Request $request)
  {
    if(isset($request->district_id) && $request->district_id)
    {
      $district = DistrictSchool::where('id',$request->district_id)->first();
      $district->delete();
      DistrictSchoolUser::where('school_id',$request->district_id)->delete();
      return response()->json([
      'message'=> 'School deleted successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }
  
   public function getDistrictSchools(Request $request)
  {
    if(isset($request->district_id) && $request->district_id)
    {
      $district_schools = DistrictSchool::where(['district_id'=>$request->district_id,'status'=>'active'])->get()->toArray();
      return response()->json([
      'message'=> 'District School get successfully.',
      'data'=> $district_schools,
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong',
      'status'=> false,
      ]); 
    }
  }
  
  public function exportTeacherStudents(Request $request)
  {
    $start_date = NULL;
    $end_date = NULL;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    if(isset($request->year) && $request->year != 'null')
    {
      $from_date = NULL;
      $to_date = NULL;
      // $requested_year = $request->year;
      // $next_year = $requested_year + 1;
      // $start_date = $requested_year.'-07-01';
      // $end_date = $next_year.'-06-30';
      $future_year = $request->year + 1;
      $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
      $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');
    }
    $teacher = User::where('id',$request->teacher_id)->first();
    return (new TeacherStudentsExport($request->teacher_id,$from_date,$to_date,$start_date,$end_date))->download($teacher->first_name.$teacher->last_name.'.xlsx');
  }
  
  public function exportUsers(Request $request)
  {
    $start_date = NULL;
    $end_date = NULL;
    if(isset($request->year) && $request->year != 'null')
    {
      // $requested_year = $request->year;
      // $next_year = $requested_year + 1;
      // $start_date = $requested_year.'-07-01';
      // $end_date = $next_year.'-06-30';
      $future_year = $request->year + 1;
      $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
      $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');
    }
    
    return (new UsersExport($request->school_code,$request->district_id,$request->school_id,$request->from_date,$request->to_date,$start_date,$end_date))->download('Users.xlsx');
  }

  public function exportDistrictUsers(Request $request)
  {
    $start_date = NULL;
    $end_date = NULL;
    if(isset($request->year) && $request->year != 'null')
    {
      // $requested_year = $request->year;
      // $next_year = $requested_year + 1;
      // $start_date = $requested_year.'-07-01';
      // $end_date = $next_year.'-06-30';

      $future_year = $request->year + 1;
      $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
      $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');
    }
    
    return (new DistrictUsersExport($request->school_code,$request->district_id,$request->school_id,$request->from_date,$request->to_date,$start_date,$end_date))->download('Users.xlsx');
  }


  public function getDistrictManagementUsers(Request $request)
  {
      if ($request->ajax()) 
      {
        // $requested_year = $request->year;
        // $next_year = $requested_year + 1;
        // $start_date = $requested_year.'-07-01';
        // $end_date = $next_year.'-06-30';

        $future_year = $request->year + 1;
        $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
        $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');

        if(!empty($request->school_code))
        {
          $total_download_files = 'no';
          $total_live_unique_views_teacher = 'no';
          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $users = VideoStatistic::join('users','video_statistics.user_id','=','users.id')
            ->join('district_school_users','users.id','=','district_school_users.user_id')
            ->where('users.role_id','!=',3)
            ->where('users.deleted_at',null)
            ->where('users.status','=',$request->status)
            ->where('district_school_users.district_id','=',$request->school_code)
            //->where('users.referal_code',$request->school_code)
            ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
            ->groupBy('video_statistics.user_id')->get();
          }
          else
          {
            //$users = User::where('role_id','!=',3)->where('referal_code',$request->school_code)->where('deleted_at',null)->get();

            $users = User::join('district_school_users','users.id','=','district_school_users.user_id')
            ->leftjoin('video_statistics','users.id','=','video_statistics.user_id')
            ->leftjoin('my_classes','users.id','=','my_classes.teacher_id')
            ->leftjoin('student_classes','my_classes.id','=','student_classes.class_id')
            ->where('district_school_users.district_id','=',$request->school_code)
            ->where('users.role_id','!=',3)
            ->where('users.status','=',$request->status)
            // ->where('users.referal_code',$request->school_code)
            ->where('users.deleted_at',null)
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'),\DB::raw('GROUP_CONCAT(student_classes.student_id) as student_ids'))
            ->groupBy('users.id')->get();
          }

          $users_id = [];
          $total_views = 0;
          $total_live_views_teacher = 0;

          if(!empty($request->from_date) && !empty($request->to_date))
          {
            foreach ($users as $key => $user) 
            {
              $users_id[] = $user->id;  
              $user_total_views = VideoStatistic::where('user_id',$user->id)
              ->whereBetween('created_at', array($request->from_date, $request->to_date))
              ->sum('watched_count');
              $total_views += $user_total_views;  

              $teacher_total_views = LiveVideoStatistic::where('user_id',$user->id)
              ->whereBetween('created_at', array($request->from_date, $request->to_date))
              ->sum('watched_count');
              $total_live_views_teacher += $teacher_total_views;    
            } 

            $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($request->from_date, $request->to_date))
            ->groupBy('video_id')->get();

            // $total_live_unique_views_teacher =  LiveVideoStatistic::whereIn('user_id',$users_id)
            //   ->whereBetween('created_at', array($request->from_date, $request->to_date))
            //   ->groupBy('video_id')->get()->count();  
          }
          else
          {

            $users_id = array_column($users->toArray(), 'id');
            $total_views = VideoStatistic::whereIn('user_id',$users_id)
              ->whereBetween('created_at', array($start_date, $end_date))
              ->sum('watched_count');

            $total_live_views_teacher = LiveVideoStatistic::whereIn('user_id',$users_id)
              ->whereBetween('created_at', array($start_date, $end_date))
              ->sum('watched_count');

            $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->groupBy('video_id')->get();

            // $total_live_unique_views_teacher = LiveVideoStatistic::whereIn('user_id',$users_id)
            //   ->whereBetween('created_at', array($start_date, $end_date))
            //   ->groupBy('video_id')->get()->count();


            // foreach ($users as $key => $user) 
            // {
            //   $users_id[] = $user->id;  
            //   $user_total_views = VideoStatistic::where('user_id',$user->id)
            //   ->whereBetween('created_at', array($start_date, $end_date))
            //   ->sum('watched_count');
            //   $total_views += $user_total_views;    
            // } 

            // $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
            // ->whereBetween('created_at', array($start_date, $end_date))
            // ->groupBy('video_id')->get();
          }

          // foreach ($users as $key => $user) 
          // {
          //   $users_id[] = $user->id;  
          //   $user_total_views = VideoStatistic::where('user_id',$user->id)->sum('watched_count');
          //   $total_views += $user_total_views;    
          // } 

          // $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
          // ->groupBy('video_id')->get();

         
          $total_students = StudentClass::join('users','student_classes.student_id','=','users.id')
                                  ->join('my_classes','student_classes.class_id','=','my_classes.id')
                                  ->whereIn('my_classes.teacher_id',$users_id)
                                  ->where('my_classes.status','=','active')
                                  ->where('my_classes.deleted_at',null)
                                  ->where('users.role_id',2)
                                  ->select('users.*')
                                  ->groupBy('student_classes.student_id')
                                  ->groupBy('student_classes.class_id');
                                  // ->get();
          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $total_students->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
           ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date)) ;        
          }
          else
          {
            $total_students->join('assign_to_classes','student_classes.class_id','=','assign_to_classes.class_id')
            ->where('assign_to_classes.start_date','>=',$start_date)
            ->where('assign_to_classes.due_date','<=',$end_date);
            // $total_students->whereBetween('users.created_at', array($start_date, $end_date));
          }

          $total_students =  $total_students->get();

          $total_student_views = 0;
          $total_student_live_video_views = 0;
          
          if(!empty($request->from_date) && !empty($request->to_date))
          {
            foreach ($total_students as $key => $student) 
            {
              $student_total_views = VideoStatistic::where('user_id',$student->id)
              ->whereBetween('created_at', array($request->from_date, $request->to_date))
              ->sum('watched_count');
              $total_student_views += $student_total_views;

              // $student_total_live_views = LiveVideoStatistic::where('user_id',$student->id)
              //   ->whereBetween('created_at', array($request->from_date, $request->to_date))
              //   ->sum('watched_count');
              // $total_student_live_video_views += $student_total_live_views;        
            }  
          }
          else
          {
            foreach ($total_students as $key => $student) 
            {
              $student_total_views = VideoStatistic::where('user_id',$student->id)
              ->whereBetween('created_at', array($start_date, $end_date))
              ->sum('watched_count');
              $total_student_views += $student_total_views;  

              // $student_total_live_views = LiveVideoStatistic::where('user_id',$student->id)
              // ->whereBetween('created_at', array($start_date, $end_date))
              // ->sum('watched_count');
              // $total_student_live_video_views += $student_total_live_views;   
            } 
          }

          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $users_id = array_column($users->toArray(), 'id');
            $total_download_files = FileActionLog::where('district_id',$request->school_code)
            ->whereBetween('created_at', array($request->from_date, $request->to_date))
            ->get()->count();  
          }
          else
          {
            $users_id = array_column($users->toArray(), 'id');
            $total_download_files = FileActionLog::where('district_id',$request->school_code)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->get()->count();
          }    
        }
        elseif (isset($request->district_id) && isset($request->school_id)) 
        {
          $total_live_unique_views_teacher = 'no';
          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $users = VideoStatistic::join('users as u','video_statistics.user_id','=','u.id')
                                    ->join('district_school_users','video_statistics.user_id','=','district_school_users.user_id')
                                    ->join('users','district_school_users.user_id','=','users.id')
                                    ->join('schools','district_school_users.district_id','=','schools.id')
                                    ->join('district_schools','district_school_users.school_id','=','district_schools.id')
                                    ->where('district_school_users.district_id','=',$request->district_id)
                                    ->where('district_school_users.school_id','=',$request->school_id)
                                    ->where('users.role_id','!=',3)
                                    ->where('users.deleted_at',null)
                                    ->where('users.status','=',$request->status)
                                    ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
                                    ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
                                  ->groupBy('video_statistics.user_id')->get();
          }
          else
          {
            $users = DistrictSchoolUser::join('users','district_school_users.user_id','=','users.id')
                                    ->join('schools','district_school_users.district_id','=','schools.id')
                                    ->join('district_schools','district_school_users.school_id','=','district_schools.id')
                                    ->where('district_school_users.district_id','=',$request->district_id)
                                    ->where('district_school_users.school_id','=',$request->school_id)
                                    ->where('users.role_id','!=',3)
                                    ->where('users.deleted_at',null)
                                    ->where('users.status','=',$request->status)
                                    ->select('users.*')
                                    ->get();
          }
          $users_id = [];
          $total_views = 0;
          $total_live_views_teacher = 0;

          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $users_id = array_column($users->toArray(), 'id');
            $total_views = VideoStatistic::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($request->from_date, $request->to_date))
            ->sum('watched_count');

            $total_live_views_teacher = LiveVideoStatistic::whereIn('user_id',$users_id)
              ->whereBetween('created_at', array($request->from_date, $request->to_date))
              ->sum('watched_count');

            
            $total_videos_watched =  VideoStatistic::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($request->from_date, $request->to_date))
            ->groupBy('video_id')->get(); 

            // $total_live_unique_views_teacher =  LiveVideoStatistic::whereIn('user_id',$users_id)
            //   ->whereBetween('created_at', array($request->from_date, $request->to_date))
            //   ->groupBy('video_id')->get()->count();      
          }
          else
          {
            $users_id = array_column($users->toArray(), 'id');
            $total_views = VideoStatistic::whereIn('user_id',$users_id)
              ->whereBetween('created_at', array($start_date, $end_date))
              ->sum('watched_count');

            $total_live_views_teacher = LiveVideoStatistic::whereIn('user_id',$users_id)
                ->whereBetween('created_at', array($start_date, $end_date))
                ->sum('watched_count');

            $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->groupBy('video_id')->get();

            // $total_live_unique_views_teacher = LiveVideoStatistic::whereIn('user_id',$users_id)
            //   ->whereBetween('created_at', array($start_date, $end_date))
            //   ->groupBy('video_id')->get()->count();
          }

          // foreach ($users as $key => $user) 
          // {
          //   $users_id[] = $user->id;  
          //   $user_total_views = VideoStatistic::where('user_id',$user->id)->sum('watched_count');
          //   $total_views += $user_total_views;     
          // } 
          // $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
          // ->groupBy('video_id')->get();

          $total_student_views = 0;
          $total_student_live_video_views = 0;
          $total_download_files = 0;

          $total_students = StudentClass::join('users','student_classes.student_id','=','users.id')
                                  ->join('my_classes','student_classes.class_id','=','my_classes.id')
                                  ->whereIn('my_classes.teacher_id',$users_id)
                                  ->where('my_classes.status','=','active')
                                  ->where('my_classes.deleted_at','=',null)
                                  ->where('users.role_id',2)
                                  ->where('users.deleted_at','=',null)
                                  ->select('users.*')
                                  ->groupBy('student_classes.student_id')
                                  ->groupBy('student_classes.class_id');
                                  // ->get();

          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $total_students->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
           ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date)) ;        
          }
          else
          {
            $total_students->join('assign_to_classes','student_classes.class_id','=','assign_to_classes.class_id')
            ->where('assign_to_classes.start_date','>=',$start_date)
            ->where('assign_to_classes.due_date','<=',$end_date);
            // $total_students->whereBetween('users.created_at', array($start_date, $end_date));
          }

          $total_students =  $total_students->get();

          if(!empty($request->from_date) && !empty($request->to_date))
          {
            foreach ($total_students as $key => $student) 
            {
              $student_total_views = VideoStatistic::where('user_id',$student->id)
              ->whereBetween('created_at', array($request->from_date, $request->to_date))
              ->sum('watched_count');
              $total_student_views += $student_total_views;   

              // $student_total_live_views = LiveVideoStatistic::where('user_id',$student->id)
              //   ->whereBetween('created_at', array($request->from_date, $request->to_date))
              //   ->sum('watched_count');
              // $total_student_live_video_views += $student_total_live_views;     
            }  
          }
          else
          {
            foreach ($total_students as $key => $student) 
            {
              $student_total_views = VideoStatistic::where('user_id',$student->id)
              ->whereBetween('created_at', array($start_date, $end_date))
              ->sum('watched_count');
              $total_student_views += $student_total_views; 

              // $student_total_live_views = LiveVideoStatistic::where('user_id',$student->id)
              //   ->whereBetween('created_at', array($start_date, $end_date))
              //   ->sum('watched_count');
              // $total_student_live_video_views += $student_total_live_views;    
            } 
          }

          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $users_id = array_column($users->toArray(), 'id');
            $total_download_files = FileActionLog::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($request->from_date, $request->to_date))
            ->get()->count();  
          }
          else
          {
            $users_id = array_column($users->toArray(), 'id');
            $total_download_files = FileActionLog::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->get()->count();
          }

          // foreach ($total_students as $key => $student) 
          // {
          //   $student_total_views = VideoStatistic::where('user_id',$student->id)->sum('watched_count');
          //   $total_student_views += $student_total_views;    
          // } 
        }
        else
        {
          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $school = School::where('id',Auth::User()->school->school_id)->first();
            $users = VideoStatistic::join('users','video_statistics.user_id','=','users.id')
            ->where('users.role_id','!=',3)
            ->where('users.deleted_at',null)
            ->where('users.status','=',$request->status)
            ->where('users.referal_code',$school->referral_code)
            ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
            ->groupBy('video_statistics.user_id')->get();
          }
          else
          {
            $school = School::where('id',Auth::User()->school->school_id)->first();
            $users = User::where('role_id','!=',3)->where('referal_code',$school->referral_code)->where('deleted_at',null)->where('status','=',$request->status)->get();
          }

          $users_id = [];
          $total_views = 0;
          $total_student_views = '';
          $total_live_unique_views_teacher = 'no';
          $total_live_views_teacher = '';
          $total_student_live_video_views = '';
          $total_download_files = 'no';
          if(!empty($request->from_date) && !empty($request->to_date))
          {
            $users_id = array_column($users->toArray(), 'id');

            $total_views = VideoStatistic::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($request->from_date, $request->to_date))
            ->sum('watched_count');

            // $total_live_views_teacher = LiveVideoStatistic::whereIn('user_id',$users_id)
                // ->whereBetween('created_at', array($request->from_date, $request->to_date))
                // ->sum('watched_count');

            $total_videos_watched =  VideoStatistic::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($request->from_date, $request->to_date))
            ->groupBy('video_id')->get();    
          }
          else
          {
            
            $users_id = array_column($users->toArray(), 'id');
             
            $total_views = VideoStatistic::whereIn('user_id',$users_id)
              ->whereBetween('created_at', array($start_date, $end_date))
              ->sum('watched_count');

            // $total_live_views_teacher = LiveVideoStatistic::whereIn('user_id',$users_id)
                //   ->whereBetween('created_at', array($start_date, $end_date))
                //   ->sum('watched_count');


            $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->groupBy('video_id')->get();
          }

          // foreach ($users as $key => $user) 
          // {
          //   $users_id[] = $user->id;
          //   $user_total_views = VideoStatistic::where('user_id',$user->id)->sum('watched_count');
          //   $total_views += $user_total_views;   
          // } 

          // $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
          // ->groupBy('video_id')->get();
        }
        return Datatables::of($users)
                 ->with('total_videos_watched',count($total_videos_watched))
                 ->with('total_views',$total_views)
                 ->with('total_student_views',$total_student_views)
                 ->with('total_live_views_teacher',$total_live_views_teacher)
                 ->with('total_download_files',$total_download_files)
                 // ->with('total_live_unique_views_teacher',$total_live_unique_views_teacher)
                 // ->with('total_student_live_video_views',$total_student_live_video_views)
                ->addIndexColumn()
                ->addColumn('action', function($users)
                {
                  
                  if($users->status == 'active')
                  {      
                    $checkbox_checked = "checked";  
                  }
                  else
                  {  
                    $checkbox_checked = ""; 
                  }
                  
                  $user_videos_stats = VideoStatistic::where('user_id',$users->id)->first();
                  if($user_videos_stats)
                  {
                    
                    $user_type = '/district-management/';
                  
                    
                    $url = url($user_type.'user-videos-stats/'.$users->id);
                    $icon = '<a href="'.$url.'" target="_blank" style="color:black;"><i class="fa fa-bar-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="View videos statistics"></i></a>';
                  }
                  else
                  {
                    $icon = "";
                  }
                  
                  if($users->role_id == 1)
                  {
                      $students = StudentClass::join('users','student_classes.student_id','=','users.id')
                              ->join('my_classes','student_classes.class_id','=','my_classes.id')
                              ->where('my_classes.teacher_id','=',$users->id)
                              ->where('my_classes.status','=','active')
                              ->where('my_classes.deleted_at',null)
                              ->where('users.role_id',2)
                              ->select('users.*')
                              ->groupBy('student_classes.student_id')
                              ->get()->toArray();
                    if(!empty($students))
                    {
                      
                      $user_type = '/district-management/';
                     
                    
                      $url = url($user_type.'teacher-students/'.$users->id);
                      $view_icon ='<a href="'.$url.'" target="_blank" style="color:black;"><i class="fa fa-users" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="View students"></i></a>';
                    }
                    else
                    {
                      $view_icon = "";
                    }
                  }
                  else
                  {
                    $view_icon = "";
                  }
                  
                  
                  $checkbox_btn = "";
                  $view_grade_book_icon = "";
                  $grade_book_url = "";

                  if($users->role_id == 1)
                  {
                    $grade_book_url = url('/view-grade-book/'.$users->id);
                    $view_grade_book_icon = '<a href="'.$grade_book_url.'" target="_blank"><i class="fa fa-eye" data-toggle="tooltip" aria-hidden="true"  data-placement="top" title="View grade book" style="cursor:pointer;color:#000;"></i></a>';
                  }

                  $btn = '<div class="action-btn">
                 
                  <div class="custom-control custom-switch">
                  '.$checkbox_btn.'
                  '.$icon.' '.$view_icon.' '.$view_grade_book_icon.'
                  </div>
                  </div>';
                  return $btn;
                })
                ->editColumn('role_id',function($users)
                {
                  if($users->role_id == '1')
                  {
                    return 'Teacher';
                  }
                  elseif ($users->role_id == '2') 
                  {
                    return 'Student';
                  }
                  elseif ($users->role_id == '4') 
                  {
                    return 'District Management';
                  }
                })
                ->editColumn('mobile_no',function($users)
                {
                  if($users->mobile_no == null)
                  {
                    return 'N/A';
                  }
                  else
                  {
                    return $users->mobile_no;
                  }
                })
                 ->editColumn('created_at',function($users)
                {
                  if($users->created_at)
                  {
                    return date('d-m-Y',strtotime($users->created_at));
                  }
                })
                ->rawColumns(['action'])
                ->make(true);
      }
      else
      {
        $school = School::where('id',Auth::User()->school->school_id)->first();
        $district_schools = DistrictSchool::where(['district_id'=>$school->id,'status'=>'active'])->get()->toArray();
        // $school_years = explode(',', env('SCHOOL_YEARS'));

        $school_years = [];
        for ($i=env('SCHOOL_START_YEAR'); $i <= date('Y') ; $i++) 
        { 
          if(date('Y') == $i && date('n') >= 8 && date('j') >= 1)
          {
            $school_years[] = $i;
          }
          elseif(date('Y') != $i )
          {
            $school_years[] = $i;
          }
        }
        
        $school_years =  array_reverse($school_years);
        
        $start_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_START'), 10));
        $end_month = date('F', mktime(0, 0, 0, env('SCHOOL_MONTH_END'), 10));

        if(!empty($school_years))
        {
          $school_year_periods = [];
          foreach ($school_years as $key => $school_year) 
          {
            $future_year = $school_year + 1;
            $start_date = $start_month.' '.env('SCHOOL_DAY_START').','.$school_year;
            $end_date = $end_month.' '.env('SCHOOL_DAY_END').','.$future_year;
            $school_year_period ['school_year_period'] = $start_date.' - '.$end_date;
            $school_year_period ['year'] = $school_year;
            $school_year_periods[]= $school_year_period;
          }
        }
        return view('admin.district-management-users',compact('school','district_schools','school_year_periods'));
      }
  }

  public function deleteTutorialVideo(Request $request)
  {
    if(isset($request->tutorial_id) && $request->tutorial_id)
    {
      $tutorial = TutorialVideo::where('id',$request->tutorial_id)->first();
      $tutorial->delete();
      return response()->json([
      'message'=> 'Tutorial video deleted successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function changeUserPassword(Request $request)
  {
    if(isset($request->member_id) && $request->member_id)
    {
      $user = User::where('id',$request->member_id)->first();
      if($user && preg_match("/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/", $request->password))
      {
        $user->password = bcrypt($request->password);
        $user->save();
        return response()->json([
        'message'=>'Password changed successfully.',
        'status'=> true,
        ]);
      }
      else
      {
        return response()->json([
        'message'=>'User not available or password pattern not matched.',
        'status'=> false,
        ]);
      }
    }
    else
    {
      return response()->json([
      'message'=>'User info not get. ',
      'status'=> false,
      ]);
    }
  }

  public function changeUserEmail(ChangeEmailValidation $request)
  {
    if(isset($request->member_id) && $request->member_id)
    {
      $user = User::where('id',$request->member_id)->first();
      if($user)
      {
        $user->email = $request->email;
        $user->save();
        return response()->json([
        'message'=>'Email changed successfully.',
        'status'=> true,
        ]);
      }
      else
      {
        return response()->json([
        'message'=>'User not available.',
        'status'=> false,
        ]);
      }
    }
    else
    {
      return response()->json([
      'message'=>'User info not get. ',
      'status'=> false,
      ]);
    }
  }

  public function editTrialDate(Request $request)
  {
    if(isset($request->user_id) && isset($request->trial_date) )
    {
      $user = User::where(['id'=>$request->user_id])->first();
      if($user)
      {
        if($user->referal_code == NULL)
        {
          $user->expired_at = $request->trial_date;
          $user->save();
          return response()->json([
          'message'=>'Trial date changed successfully.',
          'status'=> true,
          ]);
        }
        else
        {
          return response()->json([
          'message'=>'Teacher already have referal code,can not extend trial period',
          'status'=> false,
          ]);
        }
          
      }
      else
      {
        return response()->json([
        'message'=>'Teacher not available.',
        'status'=> false,
        ]);
      }
    }
    else
    {
      return response()->json([
      'message'=>'Data not get,please try again.',
      'status'=> false,
      ]);
    }
  }


  public function addBlog(BlogValidation $request)
  {
    $destination_path = public_path('blog-images');
    $blog = new Blog();
    $blog->heading = $request->heading;
    $blog->sub_heading = $request->sub_heading;
    $blog->content = htmlentities($request->content);
    $blog->folder_id = $request->folder;
    $blog->save();

    // if($request->video_url != NULL)
    // {
      $youtube_embed_url = NULL;
      if($request->video_url != NULL)
      {
        preg_match(
          '/[\?\&]v=([^\?\&]+)/',
          $request->video_url,
          $matches
        );
        if(!empty($matches) && isset($matches[1])) 
        {
          $youtube_id = $matches[1];
          $youtube_embed_url = "https://www.youtube.com/embed/".$youtube_id;
        }
        else
        {
          $youtube_embed_url = $request->video_url;
        }
      }

      $blog_media = new BlogMedia();
      $blog_media->blog_id = $blog->id;
      $blog_media->media_type = 'video';
      $blog_media->media = $youtube_embed_url;
      $blog_media->save();
    // }

    if(!empty($request->images))
    {
      foreach ($request->images as $key => $file) 
      {
        $blog_media = new BlogMedia();
        $blog_media->blog_id = $blog->id;
        $blog_media->media_type = 'image';
        $image = uniqid().time().'.'.$file->getClientOriginalExtension();
        $blog_media->media= $image;
        $file->move($destination_path,$image);
        $blog_media->save();
      }
    }

    if($request->blog_edit_section == 'folder'){
      return redirect('admin/blogs/'.$request->folder_editing_id)->with('message', 'Blog added successfully!!');
    }
    else{
      return redirect('admin/blogs')->with('message', 'Blogs added successfully!!');
    }
  }

  public function getBlogs(Request $request, int $folder_id=null)
  {
    if ($request->ajax())
    {
      $blogs = Blog::where('folder_id',$folder_id)->orderBy('id','desc')->get();
      return Datatables::of($blogs)
              ->addIndexColumn()
              ->addColumn('action', function($blogs)
              {
            
                $btn = '<div class="action-btn row ml-2">
                <div class="mr-1 edit-blog" data-toggle="tooltip" data-placement="top" title="Edit blog" data-id="'.$blogs->id.'" style="cursor:pointer"><i class="far fa-edit"></i></div>
                
                <div class="mr-1 delete-blog" data-toggle="tooltip" data-placement="top" title="Delete blog" data-id="'.$blogs->id.'" style="cursor:pointer"><i class="fa fa-trash" style="color:red"></i></div>
                </div>';
                return $btn;
              })
              
              ->editColumn('created_at',function($blogs)
              {
                if($blogs->created_at)
                {
                  return date('d-m-Y',strtotime($blogs->created_at));
                }
              })
              ->rawColumns(['action'])
              ->make(true);
    }
    else
    {
      $folders = BlogFolder::where('status','active')->get()->toArray();
      return view('admin.folder-blogs',compact('folder_id','folders'));
    }
  }

  public function getBlog($blog_id)
  {
    // dd($blog_id);
    $blogs = Blog::with('blogMedia')->where(['id'=>$blog_id])->first();
    return response()->json([
    'message'=> 'Blogs get successfully.',
    'data'=> $blogs,
    'status'=> true,
    ]); 
  }

  public function editBlog(Request $request)
  {
    $blog = Blog::where('id',$request->blog_id)->first();
    $blog->heading = $request->heading;
    $blog->sub_heading = $request->sub_heading;
    $blog->content = htmlentities($request->edit_content);
    $blog->folder_id = $request->folder;
    $blog->save();

    // if($request->video_url != NULL)
    // {
      $youtube_embed_url = NULL;
      if($request->video_url != NULL)
      {
        preg_match(
          '/[\?\&]v=([^\?\&]+)/',
          $request->video_url,
          $matches
        );
        if(!empty($matches) && isset($matches[1])) 
        {
          $youtube_id = $matches[1];
          $youtube_embed_url = "https://www.youtube.com/embed/".$youtube_id;
        }
        else
        {
          $youtube_embed_url = $request->video_url;
        }
      }

      $blog_media = BlogMedia::where(['blog_id'=>$request->blog_id,'media_type'=>'video'])->first();
      $blog_media->media = $youtube_embed_url;
      $blog_media->save();
    // }

    if(!empty($request->remove_img) && $request->remove_img[0]!=NULL)
    {
      $id_string_array = explode(",",$request->remove_img[0]);
      if(!empty($id_string_array))
      {
        foreach ($id_string_array as $key => $blog_media_id) 
        {
          $destination_path = public_path('blog-images');
          $blog_media = BlogMedia::where(['id'=>$blog_media_id])->first();
          // dd($blog_media);
          if(file_exists($destination_path.'/'.$blog_media->media))
          {
            File::delete($destination_path.'/'.$blog_media->media); 
          }
          $blog_media->delete();
        }
      }
    }

    if(!empty($request->images))
    {
      foreach ($request->images as $key => $file) 
      {
        $destination_path = public_path('blog-images');
        $blog_media = new BlogMedia();
        $blog_media->blog_id = $blog->id;
        $blog_media->media_type = 'image';
        $image = uniqid().time().'.'.$file->getClientOriginalExtension();
        $blog_media->media= $image;
        $file->move($destination_path,$image);
        $blog_media->save();
      }
    }

    if($request->blog_edit_section == 'folder'){
      return redirect('admin/blogs/'.$request->folder_editing_id)->with('message', 'Blog edited successfully!!');
    }
    else{
      return redirect('admin/blogs')->with('message', 'Blog edited successfully!!');  
    }
  }

  public function deleteBlog(Request $request)
  {
    if(isset($request->blog_id) && $request->blog_id)
    {
      $blog = Blog::where('id',$request->blog_id)->first();
      $blog_media = BlogMedia::where(['blog_id'=>$request->blog_id,'media_type'=>'image'])->get();

      foreach ($blog_media as $key => $media) 
      {
        $destination_path = public_path('blog-images');
        if(file_exists($destination_path.'/'.$media->media))
        {
          File::delete($destination_path.'/'.$media->media); 
        }
      }
      $blog->delete();
      return response()->json([
      'message'=> 'Blog deleted successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function deleteBlogFolder(Request $request)
  {
    if(isset($request->folder_id) && $request->folder_id)
    {
      $blogs = Blog::where('folder_id',$request->folder_id)->get();
      foreach ($blogs as $key => $blog) 
      {
        $blog_info = Blog::where('id',$blog->id)->first();
        $blog_media = BlogMedia::where(['blog_id'=>$blog->id,'media_type'=>'image'])->get();

        foreach ($blog_media as $key => $media) 
        {
          $destination_path = public_path('blog-images');
          if(file_exists($destination_path.'/'.$media->media))
          {
            File::delete($destination_path.'/'.$media->media); 
          }
        }
        $blog_info->delete();
      }
      $blog_folder = BlogFolder::where('id',$request->folder_id)->first();
      $blog_folder->delete();
      
      return response()->json([
      'message'=> 'Folder deleted successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function addReview(Request $request)
  {
    // dd($request->all());
    $destination_path = public_path('review-images');
    if(!empty($request->images))
    {
      foreach ($request->images as $key => $file) 
      {
        $image = uniqid().time().'.'.$file->getClientOriginalExtension();
        $file->move($destination_path,$image);
      }
      $review = new Review();
      $review->image = $image;
      $review->comment =  htmlentities($request->content);
      $review->ratings = $request->ratings;
      $review->reviewer = $request->reviewer;
      $review->profession = $request->profession;
      $review->save();
      return redirect('admin/reviews')->with('message', 'Review added successfully!!');
    }
  }

  public function manageHomeLayout(HomeLayoutSettingValidation $request)
  {
    if($request->action == 'home-section-one-add-slide')
    {
      $home_slide = new HomeSlide();
      $home_slide->heading = $request->heading;
      $home_slide->content =  htmlentities($request->content);
      $home_slide->section =  'slide';
      $home_slide->save();
      return redirect('admin/home-first-layout-setting')->with('message', 'Slide added successfully!!');
    }
    else if($request->action == 'home-section-one-edit-slide')
    {
      $home_slide = HomeSlide::where('id',$request->slide_id)->first();
      $home_slide->heading = $request->heading;
      $home_slide->content =  htmlentities($request->edit_content);
      $home_slide->section =  'slide';
      $home_slide->save();
      return redirect('admin/home-first-layout-setting')->with('message', 'Slide edited successfully!!');
    }
    else if($request->action == 'home-section-two-add-content')
    {
      $home_slide = new HomeSlide();
      $home_slide->heading = $request->heading;
      $home_slide->content =  htmlentities($request->content);
      $home_slide->section =  'content';
      $home_slide->save();
      return redirect('admin/home-second-layout-setting')->with('message', 'Content added successfully!!');
    }
    else if($request->action == 'home-section-two-edit-content')
    {
      $home_slide = HomeSlide::where('id',$request->slide_id)->first();
      $home_slide->heading = $request->heading;
      $home_slide->content =  htmlentities($request->edit_content);
      $home_slide->section =  $home_slide->section;
      $home_slide->save();
      return redirect('admin/home-second-layout-setting')->with('message', 'Content edited successfully!!');
    }
  }

  public function manageFooterLayout(FooterLayoutSettingValidation $request)
  {
    if($request->action == 'footer-add-address')
    {
      $setting = new FooterSetting();
      $setting->key = 'address';
      $setting->value =  htmlentities($request->value);
      $setting->save();
      return redirect('admin/footer-layout-setting')->with('message', 'Address added successfully!!');
    }
    else if($request->action == 'footer-edit-address')
    {
      $setting = FooterSetting::where('id',$request->key_id)->first();
      $setting->key = 'address';
      $setting->value =  htmlentities($request->value);
      $setting->save();
      return redirect('admin/footer-layout-setting')->with('message', 'Address edited successfully!!');
    }
  }

  public function getReviews(Request $request)
  {
    if ($request->ajax()) 
    {
      $reviews = Review::orderBy('id','desc')->get();
      return Datatables::of($reviews)
              ->addIndexColumn()
              ->addColumn('checkbox', function($reviews)
              {
                return '<input type="checkbox" class="review-checkbox" value="'.$reviews->id.'">';
              })
              ->addColumn('action', function($reviews)
              {
            
                $btn = '<div class="action-btn row ml-2">
                <div class="mr-1 edit-review" data-toggle="tooltip" data-placement="top" title="Edit review" data-id="'.$reviews->id.'" style="cursor:pointer"><i class="far fa-edit"></i></div>
                
                <div class="mr-1 delete-review" data-toggle="tooltip" data-placement="top" title="Delete review" data-id="'.$reviews->id.'" style="cursor:pointer"><i class="fa fa-trash" style="color:red"></i></div>
                </div>';
                return $btn;
              })
              ->editColumn('comment',function($reviews)
              {
                $decode_html = html_entity_decode($reviews->comment);
                return \Illuminate\Support\Str::limit(strip_tags($decode_html),$limit = 100, $end = ' ...');
              })
              ->editColumn('created_at',function($reviews)
              {
                if($reviews->created_at)
                {
                  return date('d-m-Y',strtotime($reviews->created_at));
                }
              })
              ->rawColumns(['checkbox', 'action'])
              ->make(true);
    }
    else
    {
      return view('admin.reviews');
    }
  }

  public function getSlides(Request $request)
  {
    if ($request->ajax()) 
    {
      $slides = HomeSlide::where('section',$request->type)->orderBy('id','desc')->get();
      return Datatables::of($slides)
              ->addIndexColumn()
              ->addColumn('action', function($slides)
              {
                
                $delete_btn = '';
                $title = 'content';
                if(count($slides->toArray()) > 1 && $slides->section == 'slide')
                {
                  $delete_btn = '<div class="mr-1 delete-slide" data-toggle="tooltip" data-placement="top" title="Delete slide" data-id="'.$slides->id.'" style="cursor:pointer"><i class="fa fa-trash" style="color:red"></i></div>
                </div>';
                }
                if($slides->section == 'slide'){
                  $title = 'slide';
                }


                $btn = '<div class="action-btn row ml-2">
                <div class="mr-1 edit-slide" data-toggle="tooltip" data-placement="top" title="Edit '.$title.'" data-id="'.$slides->id.'" style="cursor:pointer"><i class="far fa-edit"></i></div>'.$delete_btn;
                return $btn;
              })
              ->editColumn('content',function($slides)
              {
                $decode_html = html_entity_decode($slides->content);
                return \Illuminate\Support\Str::limit(strip_tags($decode_html),$limit = 125, $end = ' ...');
              })
              ->editColumn('created_at',function($slides)
              {
                if($slides->created_at)
                {
                  return date('d-m-Y',strtotime($slides->created_at));
                }
              })
              ->rawColumns(['action'])
              ->make(true);
    }
    else
    {
      return view('admin.home-first-layout-setting');
    }
  }
  public function getFooterSettings(Request $request)
  {
    if ($request->ajax()) 
    {
      $footer_settings = FooterSetting::orderBy('id','desc')->get();
      return Datatables::of($footer_settings)
              ->addIndexColumn()
              ->addColumn('action', function($footer_settings)
              {

                $btn = '<div class="action-btn row ml-2">
                <div class="mr-1 edit-key" data-toggle="tooltip" data-placement="top" title="Edit address" data-id="'.$footer_settings->id.'" style="cursor:pointer"><i class="far fa-edit"></i></div>';
                return $btn;
              })
              ->editColumn('value',function($footer_settings)
              {
                $decode_html = html_entity_decode($footer_settings->value);
                return \Illuminate\Support\Str::limit(strip_tags($decode_html),$limit = 125, $end = ' ...');
              })
              ->editColumn('created_at',function($footer_settings)
              {
                if($footer_settings->created_at)
                {
                  return date('d-m-Y',strtotime($footer_settings->created_at));
                }
              })
              ->rawColumns(['action'])
              ->make(true);
    }
    else
    {
      return view('admin.footer-layout-setting');
    }
  }

  public function getReview($review_id)
  {
    $review = Review::where(['id'=>$review_id])->first();
    return response()->json([
    'message'=> 'Review get successfully.',
    'data'=> $review,
    'status'=> true,
    ]); 
  }

  public function getSlide($slide_id)
  {
    $slide = HomeSlide::where(['id'=>$slide_id])->first();
    return response()->json([
    'message'=> 'Review get successfully.',
    'data'=> $slide,
    'status'=> true,
    ]); 
  }

  public function getKey($key_id)
  {
    $setting = FooterSetting::where(['id'=>$key_id])->first();
    return response()->json([
    'message'=> 'Setting get successfully.',
    'data'=> $setting,
    'status'=> true,
    ]); 
  }

  public function editReview(Request $request)
  {

    $review = Review::where(['id'=>$request->review_id])->first();
    $image = $review->image;
    if(!empty($request->images))
    {
      $destination_path = public_path('review-images');
      if(file_exists($destination_path.'/'.$review->image))
      {
        File::delete($destination_path.'/'.$review->image); 
      }
      foreach ($request->images as $key => $file) 
      {
        $destination_path = public_path('review-images');
        $new_image = uniqid().time().'.'.$file->getClientOriginalExtension();
        $image = $new_image;
        $file->move($destination_path,$new_image);
      }
      
    }
    $review->image = $image;
    $review->reviewer = $request->reviewer;
    $review->profession = $request->profession;
    $review->ratings = $request->ratings;
    $review->comment = htmlentities($request->edit_content);
    $review->save();

    return redirect('admin/reviews')->with('message', 'Review edited successfully!!');
  }

  public function deleteReview(Request $request)
  {
    if(isset($request->review_id) && $request->review_id)
    {
      $review = Review::where('id',$request->review_id)->first();
      $destination_path = public_path('review-images');
      if(file_exists($destination_path.'/'.$review->image))
      {
        File::delete($destination_path.'/'.$review->image); 
      }

      $review->delete();
      return response()->json([
      'message'=> 'Review deleted successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function deleteMultipleReviews(Request $request)
  {
    if(isset($request->review_ids) && is_array($request->review_ids) && count($request->review_ids) > 0)
    {
      $deleted_count = 0;
      $destination_path = public_path('review-images');
      
      foreach($request->review_ids as $review_id)
      {
        $review = Review::where('id', $review_id)->first();
        if($review)
        {
          if($review->image && file_exists($destination_path.'/'.$review->image))
          {
            File::delete($destination_path.'/'.$review->image); 
          }
          $review->delete();
          $deleted_count++;
        }
      }
      
      return response()->json([
        'message'=> $deleted_count.' review(s) deleted successfully!!.',
        'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
        'message'=> 'Please select at least one review to delete.',
        'status'=> false,
      ]); 
    }
  }

  public function deleteSlide(Request $request)
  {
    if(isset($request->slide_id) && $request->slide_id)
    {
      $slide = HomeSlide::where('id',$request->slide_id)->first();
      $slide->delete();
      return response()->json([
      'message'=> 'Slide deleted successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function editLogo(EditLogoValidation $request)
  {
      $logo_setting = LogoSetting::where('id',1)->first();
      $destination_path = public_path('/assets/dist/img');
      
      foreach ($request->image as $key => $file) 
      {
        $new_image = uniqid().time().'.'.$file->getClientOriginalExtension();
        $image = $new_image;
        $file->move($destination_path,$new_image);
      }
      $logo_setting->image = $image;
      $logo_setting->save();
      return redirect('admin/logo-setting')->with('message', 'Logo edited successfully!!');
  }

  public function setStateId(Request $request)
  {
    if(isset($request->state_id))
    {
      $auth_user = Auth::User();
      $auth_user->district = $request->state_id;
      $auth_user->state_all = $request->selected_state_all;
      $auth_user->save();
      return response()->json([
      'message'=> 'Auth user updated.',
      'status'=> true,
      ]); 
    }
  }

  public function getStates(Request $request)
  {
    if ($request->ajax() && !isset($request->state_render_type)) 
    {
      $states = State::orderBy('id','desc')->get();
      return Datatables::of($states)
              ->addIndexColumn()
              ->addColumn('action', function($states)
              {
                
                $btn = '<div class="action-btn row ml-2">
                <div class="mr-1 edit-state" data-toggle="tooltip" data-placement="top" title="Edit state" data-id="'.$states->id.'" style="cursor:pointer"><i class="far fa-edit"></i></div>';
                return $btn;
              })
              ->editColumn('created_at',function($states)
              {
                if($states->created_at)
                {
                  return date('d-m-Y',strtotime($states->created_at));
                }
              })
              ->rawColumns(['action'])
              ->make(true);
    }
    elseif($request->ajax() && isset($request->state_render_type) && $request->state_render_type == 'dropdown')
    {
      $states = State::get()->toArray();
      return response()->json([
      'message'=> 'States get successfully.',
      'data'=> $states,
      'status'=> true,
      ]); 
    }
  }

  public function addState(Request $request)
  {
    if(isset($request->state_name) && $request->state_name)
    {
      $state = new State();
      $state->name = $request->state_name;
      $state->save();
      return redirect('admin/states')->with('message', 'State added successfully!!');
    }
    else
    {
      redirect('admin/states')->with('message', 'Somethig went wrong, please try again.');
    }
  }

  public function getState(Request $request)
  {
    $state = State::where(['id'=>$request->state_id])->first();
    return response()->json([
    'message'=> 'State get successfully.',
    'data'=> $state,
    'status'=> true,
    ]); 
  }

  public function editState(Request $request)
  {
    if(isset($request->state_name) && isset($request->state_id) && $request->state_name && $request->state_id)
    {
      $state = State::where('id',$request->state_id)->first();
      $state->name = $request->state_name;
      $state->save();
      return redirect('admin/states')->with('message', 'State edited successfully!!');
    }
    else
    {
      redirect('admin/states')->with('message', 'Somethig went wrong, please try again.');
    }
  }

  public function adminCurriculumFolderDelete(CurriculumDeleteValidation $request)
  {
    if(isset($request->folder_id))
    {
      $my_folder = CurriculumFolder::where(['id'=>$request->folder_id,'admin_id'=> Auth::User()->id])->first();
      $my_folder->delete();

      $child_folders =  CurriculumFolder::where(['parent_folder_id'=>$request->folder_id,'admin_id'=> Auth::User()->id])->get()->toArray();

      if(!empty($child_folders))
      {
        foreach ($child_folders as $key => $child_folder) 
        {
          CurriculumFolder::where('id',$child_folder['id'])->delete();
        }
      }
    }

    return response()->json([
    'message'=>'Deleted successfully!!',
    'status'=> true,
    ]);
  }

  public function createBlogFolder(Request $request)
  {
    if($request->folder_name)
    {
      $folder = new BlogFolder();
      $folder->folder_name = $request->folder_name;
      $folder->save();

      if($folder)
      {
        return response()->json([
        'message'=>'Folder Created successfully!!',
        'status'=> true
        ]);
      } 
    }
  }

  public function editBlogFolder(Request $request)
  {
    if($request->folder_name && $request->folder_id)
    {
      $folder = BlogFolder::where('id',$request->folder_id)->first();
      $folder->folder_name = $request->folder_name;
      $folder->save();

      if($folder)
      {
        return response()->json([
        'message'=>'Folder Edited successfully!!',
        'status'=> true
        ]);
      } 
    }
  }

  public function getAboutUsUpperSettings(Request $request)
  {
    if ($request->ajax()) 
    {
      if($request->type == 'text')
      { 
        $heading_settings = AboutUsUpperSetting::where('section',$request->type)->get();
        return Datatables::of($heading_settings)
              ->addColumn('action', function($heading_settings)
              {

                $btn = '<div class="action-btn row ml-2">
                <div class="mr-1 edit-key" data-toggle="tooltip" data-placement="top" title="Edit heading" data-id="'.$heading_settings->id.'" style="cursor:pointer"><i class="far fa-edit"></i></div>';
                return $btn;
              })
              ->editColumn('heading',function($heading_settings)
              {
                $decode_html = html_entity_decode($heading_settings->heading);
                return \Illuminate\Support\Str::limit(strip_tags($decode_html),$limit = 125, $end = ' ...');
              })
              ->editColumn('created_at',function($heading_settings)
              {
                if($heading_settings->created_at)
                {
                  return date('d-m-Y',strtotime($heading_settings->created_at));
                }
              })
              ->rawColumns(['action'])
              ->make(true);
      }
      elseif($request->type == 'card')
      { 
        $card_settings = AboutUsUpperSetting::where('section',$request->type)->get();
        return Datatables::of($card_settings)
              ->addColumn('action', function($card_settings)
              {
                if($card_settings->status == 'active')
                {      
                  $checkbox_checked = "checked";  
                }
                else
                {  
                  $checkbox_checked = ""; 
                }

                $checkbox_btn = '<input type="checkbox" class="custom-control-input update-card-status" title="Edit" id="customSwitch'.$card_settings->id.'" data-id="'.$card_settings->id.'" '.$checkbox_checked.' >
                  <label class="custom-control-label" for="customSwitch'.$card_settings->id.'" data-toggle="tooltip" data-placement="top" title="Update card status"></label>';
                  $delete_icon ='<i class="fa fa-trash delete_card" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Delete card" data-id="'.$card_settings->id.'" style="cursor:pointer;"></i>';
                  $edit_icon = '<i class="far fa-edit edit-key" data-toggle="tooltip" data-placement="top" title="Edit card" data-id="'.$card_settings->id.'" style="cursor:pointer"></i>';

                $btn = '<div class="action-btn">
                       <div class="custom-control custom-switch">
                      '.$checkbox_btn.'
                      '.$edit_icon.'
                      '.$delete_icon.'
                      </div>
                      </div>
                        ';

                return $btn;
              })
              ->editColumn('heading',function($card_settings)
              {
                return \Illuminate\Support\Str::limit(strip_tags($card_settings->heading),$limit = 100, $end = ' ...');
              })
              ->editColumn('sub_heading',function($card_settings)
              {
                if($card_settings->sub_heading){
                  return \Illuminate\Support\Str::limit(strip_tags($card_settings->sub_heading),$limit = 100, $end = ' ...');
                }
                else{
                  return 'N/A';
                }
                
              })
              ->editColumn('content',function($card_settings)
              {
                $decode_html = html_entity_decode($card_settings->content);
                return \Illuminate\Support\Str::limit(strip_tags($decode_html),$limit = 125, $end = ' ...');
              })
              ->editColumn('created_at',function($card_settings)
              {
                if($card_settings->created_at)
                {
                  return date('d-m-Y',strtotime($card_settings->created_at));
                }
              })
              ->editColumn('status',function($card_settings)
              {
                return ucfirst($card_settings->status);
              })
              ->rawColumns(['action'])
              ->make(true);
      }
    }
  }

  public function manageAboutUsUpperSettings(AboutUsUpperSettingsValidation $request)
  {
    if($request->action == 'add-heading')
    {
      $setting = new AboutUsUpperSetting();
      $setting->section = 'text';
      $setting->heading =  htmlentities($request->value);
      $setting->save();
      return redirect('admin/about-us-heading-setting')->with('message', 'Heading added successfully!!');
    }
    else if($request->action == 'edit-heading')
    {
      $setting = AboutUsUpperSetting::where('id',$request->key_id)->first();
      $setting->section = 'text';
      $setting->heading =  htmlentities($request->value);
      $setting->save();
      return redirect('admin/about-us-heading-setting')->with('message', 'Heading edited successfully!!');
    }
    elseif ($request->action == 'add-card') 
    {
      $setting = new AboutUsUpperSetting();
      $setting->section = 'card';
      $setting->heading =  $request->heading;
      $setting->sub_heading =  $request->sub_heading;
      $setting->content =  htmlentities($request->content);
      $setting->save();
      return redirect('admin/about-us-cards-setting')->with('message', 'Card added successfully!!');
    }
    else if($request->action == 'edit-card')
    {
      $setting = AboutUsUpperSetting::where('id',$request->key_id)->first();
      $setting->section = 'card';
      $setting->heading =  $request->heading;
      $setting->sub_heading =  $request->sub_heading;
      $setting->content =  htmlentities($request->content);
      $setting->save();
      return redirect('admin/about-us-cards-setting')->with('message', 'Card edited successfully!!');
    }
  }

  public function getAboutUsUpperSettingsKey($key_id)
  {
    $setting = AboutUsUpperSetting::where(['id'=>$key_id])->first();
    return response()->json([
    'message'=> 'Setting get successfully.',
    'data'=> $setting,
    'status'=> true,
    ]); 
  }

  public function AboutUsUpdateCardStatus(Request $request)
  {
    if(isset($request->card_id) && isset($request->status))
    {
      $card = AboutUsUpperSetting::where('id',$request->card_id)->first();
      if($card)
      {
        $card->status = $request->status;
        $card->save();
        return response()->json([
        'message'=> 'Card status updated successfully!!',
        'status'=> true,
        ]); 
      }
      else
      {
        return response()->json([
        'message'=> 'Card not found.',
        'status'=> false,
        ]); 
      }
    }
    else
    {
      return response()->json([
      'message'=> 'Something went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function AboutUsDeleteCard(Request $request)
  {
    if(isset($request->card_id) && $request->card_id)
    {
      $card = AboutUsUpperSetting::where('id',$request->card_id)->first();
      $card->delete();
      return response()->json([
      'message'=> 'Card deleted successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function manageAboutUsOurTeamSettings(AboutUsOurTeamSettingsValidation $request)
  {
    if($request->action == 'add-member')
    {
      $destination_path = public_path('/assets/dist/img');
      
      foreach ($request->image as $key => $file) 
      {
        $new_image = uniqid().time().'.'.$file->getClientOriginalExtension();
        $image = $new_image;
        $file->move($destination_path,$new_image);
      }

      $setting = new AboutUsUpperSetting();
      $setting->section = 'team';
      $setting->image = $image;
      $setting->content =  htmlentities($request->content);
      $setting->member_name = $request->member_name;
      $setting->member_designation = $request->member_designation;
      $setting->save();
      return redirect('admin/about-us-our-team-setting')->with('message', 'Member added successfully!!');
    }
    else if($request->action == 'edit-member')
    {
      $setting = AboutUsUpperSetting::where('id',$request->key_id)->first();
      $image = $setting->image;
      if(!empty($request->image))
      {
        $destination_path = public_path('assets/dist/img');
        if(file_exists($destination_path.'/'.$setting->image))
        {
          File::delete($destination_path.'/'.$setting->image); 
        }
        foreach ($request->image as $key => $file) 
        {
          $destination_path = public_path('assets/dist/img');
          $new_image = uniqid().time().'.'.$file->getClientOriginalExtension();
          $image = $new_image;
          $file->move($destination_path,$new_image);
        } 
      }
      
      $setting->section = 'team';
      $setting->image = $image;
      $setting->content =  htmlentities($request->content);
      $setting->member_name = $request->member_name;
      $setting->member_designation = $request->member_designation;
      $setting->save();
      return redirect('admin/about-us-our-team-setting')->with('message', 'Member edited successfully!!');
    }
  }

  public function getAboutUsOurTeamSettings(Request $request)
  {
    if ($request->ajax()) 
    {
      $member_settings = AboutUsUpperSetting::where('section','team')->get();
        return Datatables::of($member_settings)
              ->addColumn('action', function($member_settings)
              {
                if($member_settings->status == 'active')
                {      
                  $checkbox_checked = "checked";  
                }
                else
                {  
                  $checkbox_checked = ""; 
                }

                $checkbox_btn = '<input type="checkbox" class="custom-control-input update-member-status" title="Edit" id="customSwitch'.$member_settings->id.'" data-id="'.$member_settings->id.'" '.$checkbox_checked.' >
                  <label class="custom-control-label" for="customSwitch'.$member_settings->id.'" data-toggle="tooltip" data-placement="top" title="Update member status"></label>';
                  $delete_icon ='<i class="fa fa-trash delete_member" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Delete member" data-id="'.$member_settings->id.'" style="cursor:pointer;"></i>';
                  $edit_icon = '<i class="far fa-edit edit-key" data-toggle="tooltip" data-placement="top" title="Edit member" data-id="'.$member_settings->id.'" style="cursor:pointer"></i>';

                $btn = '<div class="action-btn">
                       <div class="custom-control custom-switch">
                      '.$checkbox_btn.'
                      '.$edit_icon.'
                      '.$delete_icon.'
                      </div>
                      </div>
                        ';

                return $btn;
              })
             
              ->editColumn('content',function($member_settings)
              {
                $decode_html = html_entity_decode($member_settings->content);
                return \Illuminate\Support\Str::limit(strip_tags($decode_html),$limit = 125, $end = ' ...');
              })
               ->editColumn('member_name',function($member_settings)
              {
                return $member_settings->member_name;
              })
              ->editColumn('member_designation',function($member_settings)
              {
               
                return $member_settings->member_designation;
              })
              ->editColumn('created_at',function($member_settings)
              {
                if($member_settings->created_at)
                {
                  return date('d-m-Y',strtotime($member_settings->created_at));
                }
              })
              ->editColumn('status',function($member_settings)
              {
                return ucfirst($member_settings->status);
              })
              ->rawColumns(['action'])
              ->make(true);
    }
  }

  public function getAboutUsOurTeamSettingsKey($key_id)
  {
    $setting = AboutUsUpperSetting::where(['id'=>$key_id])->first();
    return response()->json([
    'message'=> 'Setting get successfully.',
    'data'=> $setting,
    'status'=> true,
    ]); 
  }

  public function AboutUsUpdateMemberStatus(Request $request)
  {
    if(isset($request->member_id) && isset($request->status))
    {
      $setting = AboutUsUpperSetting::where('id',$request->member_id)->first();
      if($setting)
      {
        $setting->status = $request->status;
        $setting->save();
        return response()->json([
        'message'=> 'Member status updated successfully!!',
        'status'=> true,
        ]); 
      }
      else
      {
        return response()->json([
        'message'=> 'Member not found.',
        'status'=> false,
        ]); 
      }
    }
    else
    {
      return response()->json([
      'message'=> 'Something went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function AboutUsDeleteMember(Request $request)
  {
    if(isset($request->member_id) && $request->member_id)
    {
      $setting = AboutUsUpperSetting::where('id',$request->member_id)->first();
      $destination_path = public_path('/assets/dist/img');
      if(file_exists($destination_path.'/'.$setting->image))
      {
        File::delete($destination_path.'/'.$setting->image); 
      }
      $setting->delete();
      return response()->json([
      'message'=> 'Member deleted successfully!!.',
      'status'=> true,
      ]); 
    }
    else
    {
      return response()->json([
      'message'=> 'Somethig went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function getTotalDownloadFiles($district_id,$school_id,Request $request)
  {
    if ($request->ajax()) 
    {
      if($district_id != null && $school_id != null &&  $school_id > 0 )
      {
        $query = FileActionLog::where(['district_id'=>$district_id,'school_id'=>$school_id]);
      }
      elseif($district_id != null && ($school_id == null || $school_id <= 0 ))
      {
        $query = FileActionLog::where(['district_id'=>$district_id]);
      }

      if(!empty($request->from_date) && !empty($request->to_date))
      {
        $total_download_files = $query->whereBetween('created_at', array($request->from_date, $request->to_date))->get();  
      }
      elseif ($request->year != 'null')
      {
        $future_year = $request->year + 1;
        $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
        $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');

        $total_download_files = $query->whereBetween('created_at', array($start_date, $end_date))
        ->get();
      }

      return Datatables::of($total_download_files)
                  ->addIndexColumn()
                  ->editColumn('user_id',function($total_download_files)
                  {
                    $user = User::where('id',$total_download_files->user_id)->first();
                    if($user)
                    {
                      return $user->first_name.' '.$user->last_name;
                    }
                    else
                    {
                      return 'N/A';
                    }
                  })
                  ->editColumn('created_at',function($total_download_files)
                  {
                    if($total_download_files->created_at)
                    {
                      return date('d-m-Y',strtotime($total_download_files->created_at));
                    }
                  })
                  ->rawColumns(['action'])
                  ->make(true);
    }
    else
    {
      $year = $request->year ;
      $from_date = $request->from_date ;
      $to_date = $request->to_date ;
      return view('admin.downloaded-files',compact('district_id','school_id','year','from_date','to_date'));
    }
  }

  public function getDistrictsSchoolsData(Request $request)
  {
    $future_year = $request->year + 1;
    $start_date = $request->year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
    $end_date = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');
    $usersQuery = null;
    $bindings = [];

    if(!empty($request->school_code))
    {
      $operator = '';
      if($request->state == '0'){
      $operator = '!=';
      }
      elseif($request->state != '0'){
       $operator = '=';
      }

      $total_download_files = 0;
      $total_live_unique_views_teacher = 'no';
      if(!empty($request->from_date) && !empty($request->to_date))
      {
        $usersQuery = VideoStatistic::join('users','video_statistics.user_id','=','users.id')
        ->join('district_school_users','users.id','=','district_school_users.user_id')
        ->where('users.role_id','!=',3)
        ->where('users.deleted_at',null)
        ->where('users.status','=',$request->status)
        ->where('users.state_id',$operator,$request->state)
        ->where('district_school_users.district_id','=',$request->school_code)
        // ->where('users.referal_code',$request->school_code)
        ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
        ->where(function ($query) {
            $query->where('users.sso_type', '!=', 'ed_link')
                  ->orWhereNull('users.sso_type');
          })
        ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
        ->groupBy('video_statistics.user_id');
        $bindings = $usersQuery->getBindings();
        $users = $usersQuery->get();
      }
      else
      {
        // $users = User::where('role_id','!=',3)->where('referal_code',$request->school_code)->where('deleted_at',null)->get();
        
         $usersQuery = User::join('district_school_users','users.id','=','district_school_users.user_id')
          ->leftjoin('video_statistics','users.id','=','video_statistics.user_id')
          ->leftjoin('my_classes','users.id','=','my_classes.teacher_id')
          ->leftjoin('student_classes','my_classes.id','=','student_classes.class_id')
         ->where('district_school_users.district_id','=',$request->school_code)
         ->where('users.role_id','!=',3)
         ->where('users.status','=',$request->status)
          ->where('users.state_id',$operator,$request->state)
         // ->where('users.referal_code',$request->school_code)
         ->where('users.deleted_at',null)
           ->where(function ($query) {
            $query->where('users.sso_type', '!=', 'ed_link')
                  ->orWhereNull('users.sso_type');
          })
          ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'),\DB::raw('GROUP_CONCAT(student_classes.student_id) as student_ids'))
          ->groupBy('users.id');
          $bindings = $usersQuery->getBindings();
          $users = $usersQuery->get();
      }

      $users_id = [];
      $total_views = 0;
      $total_live_views_teacher = 0;
    
      if(!empty($request->from_date) && !empty($request->to_date))
      {
        $users_id = array_column($users->toArray(), 'id');
        $total_videos_watched = collect();  
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_views_data = VideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->sum('watched_count');
          $total_views = $total_views + $total_views_data;

          $total_live_views_teacher_data = LiveVideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->sum('watched_count');
          $total_live_views_teacher = $total_live_views_teacher +  $total_live_views_teacher_data;


          $total_videos_watched_data =  VideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->groupBy('video_id')->get();
          $total_videos_watched =  $total_videos_watched->merge($total_videos_watched_data);
        }    
      }
      else
      {
        $users_id = array_column($users->toArray(), 'id');
        $total_videos_watched = collect();
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_views_data = VideoStatistic::whereIn('user_id',$users_id_data)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->sum('watched_count');
          $total_views = $total_views + $total_views_data;

          $total_live_views_teacher_data = LiveVideoStatistic::whereIn('user_id',$users_id_data)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->sum('watched_count');
          $total_live_views_teacher = $total_live_views_teacher +  $total_live_views_teacher_data;

          $total_videos_watched_data = VideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($start_date, $end_date))
          ->groupBy('video_id')->get();
          $total_videos_watched =  $total_videos_watched->merge($total_videos_watched_data);
        }
      }
      $total_students = collect();
      foreach (array_chunk($users_id, 60000) as $users_id_data) 
      {
        $total_students_data = StudentClass::join('users','student_classes.student_id','=','users.id')
                                ->join('my_classes','student_classes.class_id','=','my_classes.id')
                                // ->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
                                ->whereIn('my_classes.teacher_id',$users_id_data)
                                ->where('my_classes.status','=','active')
                                ->where('my_classes.deleted_at',null)
                                ->where('users.role_id',2)
                                 ->where(function ($query) {
                                  $query->where('users.sso_type', '!=', 'ed_link')
                                        ->orWhereNull('users.sso_type');
                                  })
                                ->select('users.*')
                                ->groupBy('student_classes.student_id')
                                ->groupBy('student_classes.class_id');
                                // ->get();
        if(!empty($request->from_date) && !empty($request->to_date))
        {
          $total_students_data->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
         ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date)) ;        
        }
        else
        {
          $total_students_data->join('assign_to_classes','student_classes.class_id','=','assign_to_classes.class_id')
          ->where('assign_to_classes.start_date','>=',$start_date)
          ->where('assign_to_classes.due_date','<=',$end_date);
          // ->whereBetween('users.created_at', array($start_date, $end_date));
        }

        $total_students_data =  $total_students_data->get();
        $total_students = $total_students->merge($total_students_data);
      }
      $total_student_views = 0;
      $total_student_live_video_views = 0;

      if(!empty($request->from_date) && !empty($request->to_date))
      {
        foreach ($total_students as $key => $student) 
        {
          $student_total_views = VideoStatistic::where('user_id',$student->id)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->sum('watched_count');
          $total_student_views += $student_total_views;  
        }  
      }
      else
      {
        foreach ($total_students as $key => $student) 
        {
          $student_total_views = VideoStatistic::where('user_id',$student->id)
          ->whereBetween('created_at', array($start_date, $end_date))
          ->sum('watched_count');
          $total_student_views += $student_total_views;
        } 
      }

      if(!empty($request->from_date) && !empty($request->to_date))
      {
        // $users_id = array_column($users->toArray(), 'id');
        // $total_download_files = FileActionLog::where('district_id',$request->school_code)
        // ->whereBetween('created_at', array($request->from_date, $request->to_date))
        // ->get()->count(); 

        $users_id = array_column($users->toArray(), 'id');
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_download_files_data = FileActionLog::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->get()->count();
          $total_download_files = $total_download_files + $total_download_files_data;
        }        
      }
      else
      {
        // $users_id = array_column($users->toArray(), 'id');
        // $total_download_files = FileActionLog::where('district_id',$request->school_code)
        // ->whereBetween('created_at', array($start_date, $end_date))
        // ->get()->count();

        $users_id = array_column($users->toArray(), 'id');
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_download_files_data = FileActionLog::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($start_date, $end_date))
          ->get()->count();
          $total_download_files = $total_download_files + $total_download_files_data;
        }    
      } 
    }
    elseif (isset($request->district_id) && isset($request->school_id)) 
    {
      $operator = '';
      if($request->state == '0'){
      $operator = '!=';
      }
      elseif($request->state != '0'){
       $operator = '=';
      }

      $total_live_unique_views_teacher = 'no';
      if(!empty($request->from_date) && !empty($request->to_date))
      {
        $usersQuery = VideoStatistic::join('users as u','video_statistics.user_id','=','u.id')
                                ->join('district_school_users','video_statistics.user_id','=','district_school_users.user_id')
                                ->join('users','district_school_users.user_id','=','users.id')
                                ->join('schools','district_school_users.district_id','=','schools.id')
                                ->join('district_schools','district_school_users.school_id','=','district_schools.id')
                                ->where('district_school_users.district_id','=',$request->district_id)
                                ->where('district_school_users.school_id','=',$request->school_id)
                                ->where('users.role_id','!=',3)
                                ->where('users.deleted_at',null)
                                ->where('users.status','=',$request->status)
                                ->where('users.state_id',$operator,$request->state)
                                 ->where(function ($query) {
                                  $query->where('users.sso_type', '!=', 'ed_link')
                                        ->orWhereNull('users.sso_type');
                                })
                                ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
                                ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
                              ->groupBy('video_statistics.user_id');
        $bindings = $usersQuery->getBindings();
        $users = $usersQuery->get();
      }
      else
      {
        $usersQuery = DistrictSchoolUser::join('users','district_school_users.user_id','=','users.id')
                                ->join('schools','district_school_users.district_id','=','schools.id')
                                ->join('district_schools','district_school_users.school_id','=','district_schools.id')
                                ->where('district_school_users.district_id','=',$request->district_id)
                                ->where('district_school_users.school_id','=',$request->school_id)
                                ->where('users.role_id','!=',3)
                                ->where('users.deleted_at',null)
                                ->where('users.status','=',$request->status)
                                ->where('users.state_id',$operator,$request->state)
                                  ->where(function ($query) {
                                  $query->where('users.sso_type', '!=', 'ed_link')
                                        ->orWhereNull('users.sso_type');
                                })
                                ->select('users.*');
        $bindings = $usersQuery->getBindings();
        $users = $usersQuery->get();
      }
      $users_id = [];
      $total_views = 0;
      $total_live_views_teacher = 0;


      if(!empty($request->from_date) && !empty($request->to_date))
      {
        $users_id = array_column($users->toArray(), 'id');
        $total_videos_watched = collect();
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_views_data = VideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->sum('watched_count');
          $total_views = $total_views + $total_views_data;

          $total_live_views_teacher_data = LiveVideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->sum('watched_count');
          $total_live_views_teacher = $total_live_views_teacher +  $total_live_views_teacher_data;

          $total_videos_watched_data =  VideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->groupBy('video_id')->get();
          $total_videos_watched =  $total_videos_watched->merge($total_videos_watched_data);
        }  
      }
      else
      {
        $users_id = array_column($users->toArray(), 'id');
        $total_videos_watched = collect();
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_views_data = VideoStatistic::whereIn('user_id',$users_id_data)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->sum('watched_count');
          $total_views = $total_views + $total_views_data;

          $total_live_views_teacher_data = LiveVideoStatistic::whereIn('user_id',$users_id_data)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->sum('watched_count');
          $total_live_views_teacher = $total_live_views_teacher +  $total_live_views_teacher_data;

          $total_videos_watched_data = VideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($start_date, $end_date))
          ->groupBy('video_id')->get();
          $total_videos_watched =  $total_videos_watched->merge($total_videos_watched_data);
        }
      }

      $total_student_views = 0;
      $total_student_live_video_views = 0;

      $total_students = collect();
      foreach (array_chunk($users_id, 60000) as $users_id_data) 
      {
        $total_students_data = StudentClass::join('users','student_classes.student_id','=','users.id')
                                ->join('my_classes','student_classes.class_id','=','my_classes.id')
                                ->whereIn('my_classes.teacher_id',$users_id_data)
                                ->where('my_classes.status','=','active')
                                ->where('my_classes.deleted_at','=',null)
                                ->where('users.role_id',2)
                                ->where('users.deleted_at','=',null)
                                  ->where(function ($query) {
                                  $query->where('users.sso_type', '!=', 'ed_link')
                                        ->orWhereNull('users.sso_type');
                                })
                                ->select('users.*')
                                ->groupBy('student_classes.student_id')
                                ->groupBy('student_classes.class_id');
                                // ->get();
        if(!empty($request->from_date) && !empty($request->to_date))
        {
          $total_students_data->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
         ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date)) ;        
        }
        else
        {
          $total_students_data->join('assign_to_classes','student_classes.class_id','=','assign_to_classes.class_id')
          ->where('assign_to_classes.start_date','>=',$start_date)
          ->where('assign_to_classes.due_date','<=',$end_date);
          // ->whereBetween('users.created_at', array($start_date, $end_date));
        }

        $total_students_data =  $total_students_data->get();
        $total_students = $total_students->merge($total_students_data);
      }

      if(!empty($request->from_date) && !empty($request->to_date))
      {
        foreach ($total_students as $key => $student) 
        {
          $student_total_views = VideoStatistic::where('user_id',$student->id)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->sum('watched_count');
          $total_student_views += $student_total_views;   
        }  
      }
      else
      {
        foreach ($total_students as $key => $student) 
        {
          $student_total_views = VideoStatistic::where('user_id',$student->id)
          ->whereBetween('created_at', array($start_date, $end_date))
          ->sum('watched_count');
          $total_student_views += $student_total_views;    
        } 
      }

      $total_download_files = 0;
      if(!empty($request->from_date) && !empty($request->to_date))
      {
        $users_id = array_column($users->toArray(), 'id');
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_download_files_data = FileActionLog::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->get()->count();
          $total_download_files = $total_download_files + $total_download_files_data;
        }  
      }
      else
      {
        $users_id = array_column($users->toArray(), 'id');
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_download_files_data = FileActionLog::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($start_date, $end_date))
          ->get()->count();
          $total_download_files = $total_download_files + $total_download_files_data;
        }
      }
    }
    else
    {
      $total_download_files = 'no';
      $total_live_unique_views_teacher = 'no';

      if(!empty($request->from_date) && !empty($request->to_date))
      {
        $usersQuery = VideoStatistic::join('users','video_statistics.user_id','=','users.id')
        ->where('users.role_id','!=',3)
        ->where('users.deleted_at',null)
        ->where('users.status','=',$request->status)
         ->where(function ($query) {
          $query->where('users.sso_type', '!=', 'ed_link')
                ->orWhereNull('users.sso_type');
        })
        ->whereBetween('video_statistics.created_at', array($request->from_date, $request->to_date))
        ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
        ->groupBy('video_statistics.user_id');
        $bindings = $usersQuery->getBindings();
        $users = $usersQuery->get();
      }
      else
      {
        $usersQuery = User::leftjoin('video_statistics','users.id','=','video_statistics.user_id')
        ->leftjoin('my_classes','users.id','=','my_classes.teacher_id')
        ->leftjoin('student_classes','my_classes.id','=','student_classes.class_id')
        ->where('users.role_id','!=',3)->where('users.deleted_at',null)
        ->where('users.status','=',$request->status)
        ->where(function ($query) {
          $query->where('users.sso_type', '!=', 'ed_link')
                ->orWhereNull('users.sso_type');
        })
        ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'),\DB::raw('GROUP_CONCAT(student_classes.student_id) as student_ids'))
        ->groupBy('users.id');
        $bindings = $usersQuery->getBindings();
        $users = $usersQuery->get();
      }

      $users_id = [];
      $total_views = 0;
      $total_live_views_teacher = '';
      $total_student_views = '';
      $total_student_live_video_views = '';

      if(!empty($request->from_date) && !empty($request->to_date))
      {
        $users_id = array_column($users->toArray(), 'id');
        $total_videos_watched = collect();
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_views_data = VideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->sum('watched_count');
          $total_views = $total_views + $total_views_data;


          $total_videos_watched_data =  VideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($request->from_date, $request->to_date))
          ->groupBy('video_id')->get();
          $total_videos_watched =  $total_videos_watched->merge($total_videos_watched_data); 
        }   
      }
      else
      {
        $users_id = array_column($users->toArray(), 'id');
        $total_videos_watched = collect();
        foreach (array_chunk($users_id, 60000) as $users_id_data) 
        {
          $total_views_data = VideoStatistic::whereIn('user_id',$users_id_data)
            ->whereBetween('created_at', array($start_date, $end_date))
            ->sum('watched_count');
           $total_views = $total_views + $total_views_data;
         

          $total_videos_watched_data = VideoStatistic::whereIn('user_id',$users_id_data)
          ->whereBetween('created_at', array($start_date, $end_date))
          ->groupBy('video_id')->get();
          $total_videos_watched =  $total_videos_watched->merge($total_videos_watched_data); 
        }
      }   
    }

    $sql = $usersQuery ? $usersQuery->toSql() : null;
    if ($sql) {
        foreach($bindings as $binding) {
            $value = is_numeric($binding) ? $binding : "'" . "$binding" . "'";
            $sql = preg_replace('/\?/', $value, $sql, 1);
        }
    }

    return response()->json([
    'total_videos_watched'=> count($total_videos_watched) ,
    'total_views'=> $total_views,
    'total_student_views'=> $total_student_views,
    'total_download_files'=> $total_download_files,
    'total_live_views_teacher'=> $total_live_views_teacher,
    'query' => $sql
    ]); 
  }

  public function updateDistrictStatus(Request $request)
  {
    if(isset($request->school_id) && isset($request->status))
    {
      $school = DistrictSchool::where('id',$request->school_id)->first();
      if($school)
      {
        $school->status = $request->status;
        $school->save();
        return response()->json([
        'message'=> 'School status updated successfully!!',
        'status'=> true,
        ]); 
      }
      else
      {
        return response()->json([
        'message'=> 'School not found.',
        'status'=> false,
        ]); 
      }
    }
    else
    {
      return response()->json([
      'message'=> 'Something went wrong.',
      'status'=> false,
      ]); 
    }
  }

  public function getSwitchClasses(Request $request)
  {
    if ($request->ajax()) 
    {
      $switch_classes = TempMyClass::orderBy('id','desc')->get();
      return Datatables::of($switch_classes)
              ->addIndexColumn()
              ->addColumn('action', function($switch_classes)
              {
                
                $assign_to_class_quizzes = AssignToClassQuizz::where('teacher_id',$switch_classes->assigned_teacher_id)->where('class_id',$switch_classes->class_id)->get()->toArray();
                $assign_to_classes = AssignToClass::where('teacher_id',$switch_classes->assigned_teacher_id)->where('class_id',$switch_classes->class_id)->get()->toArray();
                $assign_to_class_files = AssignToClassFile::where('teacher_id',$switch_classes->assigned_teacher_id)->where('class_id',$switch_classes->class_id)->get()->toArray();
                if(empty($assign_to_class_quizzes) && empty($assign_to_classes) && empty($assign_to_class_files) )
                {
                  $btn = '<div class="action-btn row ml-2">
                  <div class="ml-4 switch-teacher" data-toggle="tooltip" data-placement="top" title="Switch teacher" data-id="'.$switch_classes->id.'" style="cursor:pointer;color:red;font-size:22px;"><i class="far fa fa-exchange" ></i></div>';
                }
                else{
                  $btn = '';
                }
               
                return $btn;
              })
              ->editColumn('class_id',function($switch_classes)
              {
                $class = MyClass::where('id',$switch_classes->class_id)->first();
                return $class->name;
              })
              ->editColumn('assigned_teacher_id',function($switch_classes)
              {
                $assigned_teacher = User::where('id',$switch_classes->assigned_teacher_id)->first();
                return $assigned_teacher->first_name.' '.$assigned_teacher->last_name;
              })
              ->editColumn('teacher_id',function($switch_classes)
              {
                $teacher = User::where('id',$switch_classes->teacher_id)->first();
                return $teacher->first_name.' '.$teacher->last_name;
              })
              ->editColumn('class_switched',function($switch_classes)
              {
                return ucfirst($switch_classes->class_switched);
              })
              ->editColumn('updated_at',function($switch_classes)
              {
                if($switch_classes->updated_at)
                {
                  return date('d-m-Y H:i:s',strtotime($switch_classes->updated_at));
                }
                else{
                  return 'N/A';
                }
              })
              ->rawColumns(['action'])
              ->make(true);
    }
  }

  public function switchTeacher(Request $request)
  {
    if(isset($request->switch_id) && $request->switch_id)
    {
      $temp_my_class = TempMyClass::where('id',$request->switch_id)->first();

      if($temp_my_class)
      {
        $assign_to_class_quizzes = AssignToClassQuizz::where('teacher_id',$temp_my_class->assigned_teacher_id)->where('class_id',$temp_my_class->class_id)->get()->toArray();

        $assign_to_classes = AssignToClass::where('teacher_id',$temp_my_class->assigned_teacher_id)->where('class_id',$temp_my_class->class_id)->get()->toArray();

        $assign_to_class_files = AssignToClassFile::where('teacher_id',$temp_my_class->assigned_teacher_id)->where('class_id',$temp_my_class->class_id)->get()->toArray();

        if(empty($assign_to_class_quizzes) && empty($assign_to_classes) && empty($assign_to_class_files) )
        {
          $teacher_id = $temp_my_class->teacher_id;
          $assigned_teacher_id = $temp_my_class->assigned_teacher_id;
          $my_class = MyClass::where('id',$temp_my_class->class_id)->first();
          $my_class->teacher_id = $teacher_id;
          $my_class->save();

          $temp_my_class->teacher_id = $assigned_teacher_id;
          $temp_my_class->assigned_teacher_id = $teacher_id;
          $temp_my_class->class_switched = 'yes';
          $temp_my_class->save();
          return response()->json([
          'message'=> 'Teacher switched successfully!!',
          'status'=> true,
          ]); 
        }
        else
        {
          return response()->json([
          'message'=> 'Sorry,Teacher switch not possible.',
          'status'=> false,
          ]); 
        }
      }
      else
      {
        return response()->json([
        'message'=> 'Data not found, please try again.',
        'status'=> false,
        ]); 
      }
    }
    else
    {
      return response()->json([
      'message'=> 'Something went wrong, please try again.',
      'status'=> false,
      ]); 
    }
  }
  
  private function singleVideo($video_id)
  {
    $apiKey = config('services.youtube.api_key');
    $part = 'snippet,contentDetails,statistics';
    $video_info_url = "https://www.googleapis.com/youtube/v3/videos?part=$part&id=$video_id&key=$apiKey";
    $response = Http::get($video_info_url);
    $video_detail = json_decode($response); 
    return $video_detail;
  }
}
