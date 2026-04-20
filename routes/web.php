<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\Auth\SsoController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Teacher\TeacherController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SubscriptionController;
use App\Models\Review;
use App\Models\HomeSlide;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // Cache 1h. Eloquent collections/models aren't allow-listed in cache.serializable_classes,
    // so serialize as arrays in the store and rehydrate as a Collection of stdClass (allowed).
    $reviewsArr = \Illuminate\Support\Facades\Cache::remember(
        'home.reviews_arr', now()->addHour(),
        fn () => Review::orderBy('id', 'desc')->get()->toArray()
    );
    $slidesArr = \Illuminate\Support\Facades\Cache::remember(
        'home.slides_arr', now()->addHour(),
        fn () => HomeSlide::orderBy('id', 'desc')->get()->toArray()
    );
    $reviews = collect($reviewsArr)->map(fn ($r) => (object) $r);
    $slides = collect($slidesArr)->map(fn ($s) => (object) $s);
    return view('home', compact('reviews', 'slides'));
})->name('home');

Route::get('get-started', function () {
    return view('get-started');
})->name('get-started');

/*
|--------------------------------------------------------------------------
| Public Content Pages (Phase 1)
|--------------------------------------------------------------------------
*/
Route::get('blogs', [PublicController::class, 'blogs'])->name('public.blogs');
Route::get('folder-blogs/{folder_id}', [PublicController::class, 'folderBlogs'])->name('public.folder-blogs');
Route::get('blog/{blog_id}', [PublicController::class, 'blog'])->name('public.blog');
Route::get('reviews', [PublicController::class, 'reviews'])->name('public.reviews');
Route::post('reviews', [PublicController::class, 'storeReview'])->name('public.reviews.store');
Route::get('about-us', [PublicController::class, 'aboutUs'])->name('public.about');
Route::get('contact-us', [PublicController::class, 'contactUs'])->name('public.contact');
Route::post('contact-us-mail', [PublicController::class, 'contactUsMail'])->name('public.contact.mail');
Route::get('privacy-policy', [PublicController::class, 'privacyPolicy'])->name('public.privacy');

/*
|--------------------------------------------------------------------------
| SSO Routes (no middleware)
|--------------------------------------------------------------------------
*/

Route::get('oauth/clever', [SsoController::class, 'cleverSsoLogin']);
Route::get('oauth/edlink', [SsoController::class, 'edlinkSsoLogin']);
Route::get('oauth/classlink', [SsoController::class, 'classlinkSsoLogin']);
Route::get('oauth/classlink/callback', [SsoController::class, 'handleClasslinkCallback']);

/*
|--------------------------------------------------------------------------
| Public Auth Routes (no middleware)
|--------------------------------------------------------------------------
*/

Route::post('check-email-availability', [AuthController::class, 'checkEmailAvailability']);
Route::post('forgot-password-mail', [AuthController::class, 'forgotPasswordMail']);
Route::post('forgot-password-otp', [AuthController::class, 'forgotPasswordOtp']);
Route::any('reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');

/*
|--------------------------------------------------------------------------
| Guest Routes (unauthenticated users only)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('get-district-schools', [AuthController::class, 'getDistrictSchools']);
    Route::post('register-user', [AuthController::class, 'register']);
    Route::post('login-user', [AuthController::class, 'login']);
    Route::get('verify-email', [AuthController::class, 'verifyEmail'])->name('verify-email');
    Route::post('resend-verification-link', [AuthController::class, 'resendVerificationLink']);
    Route::post('verify-otp', [AuthController::class, 'verifyOtp']);

    // Social login
    Route::get('login/{social}/{role}', [SocialLoginController::class, 'socialLogin'])
        ->where('social', 'twitter|facebook|linkedin|google|github|bitbucket');
    Route::get('auth/{social}/callback', [SocialLoginController::class, 'handleProviderCallback']);

    // Admin login
    Route::get('admin-panel', fn () => view('admin.login'));
    Route::get('district-management', fn () => view('admin.login'));
    Route::post('login-admin', [AuthController::class, 'changePasswordAdmin']);

    // Named login route (required by auth middleware redirect)
    Route::get('login', fn () => redirect('/get-started'))->name('login');

    // Catch-all for login/signup/forgot-password views
    Route::get('{action}/{role}', [AuthController::class, 'index'])
        ->where('action', 'login|signup|forgot-password|reset-password|verify-otp');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:web')->group(function () {
    Route::get('logout', [AuthController::class, 'logout']);
    Route::post('add-referal-code', [AuthController::class, 'addReferalCode']);
    Route::get('get-district-schoolss', [AuthController::class, 'getDistrictSchools']);
});

/*
|--------------------------------------------------------------------------
| Admin Routes (auth + admin middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth:web', 'admin'])->group(function () {
    // Curriculum
    Route::get('curriculum/{curriculum_id}', [AdminController::class, 'getCurriculumContent']);
    Route::post('create-folder', [AdminController::class, 'createFolder']);
    Route::post('create-blog-folder', [AdminController::class, 'createBlogFolder']);
    Route::post('add-video', [AdminController::class, 'addVideo']);
    Route::get('video/{id}/{slug}/{content_id}', [AdminController::class, 'showVideo']);
    Route::post('add-question', [AdminController::class, 'addQuestion']);
    Route::get('get-added-question/{question_id}', [AdminController::class, 'getAddedQuestion']);
    Route::get('get-added-questions/{video_id}', [AdminController::class, 'getAddedQuestions']);
    Route::post('delete-question', [AdminController::class, 'deleteQuestion']);
    Route::post('update-question-timing', [AdminController::class, 'updateQuestionTiming']);
    Route::post('update-marker-time', [AdminController::class, 'updateMarkerTime']);
    Route::post('add-question-cut', [AdminController::class, 'addQuestionCut']);
    Route::post('add-cut', [AdminController::class, 'addCut']);
    Route::post('reset-cut', [AdminController::class, 'resetCut']);
    Route::post('delete-content', [AdminController::class, 'deleteContent']);
    Route::post('delete-folder', [AdminController::class, 'deleteFolder']);
    Route::post('edit-folder', [AdminController::class, 'editFolder']);
    Route::post('edit-blog-folder', [AdminController::class, 'editBlogFolder']);
    Route::post('edit-file', [AdminController::class, 'editFile']);
    Route::post('upload-file', [AdminController::class, 'uploadFile']);
    Route::post('delete-file', [AdminController::class, 'deleteFile']);
    Route::post('ckeditor/upload', [AdminController::class, 'uploadCkeditorFile'])->name('ckeditor.upload.admin');
    Route::post('ckeditor/upload/file', [AdminController::class, 'uploadCkeditorFileFive'])->name('ckeditor.admin.uploadfile');
    Route::post('update-folder-index', [AdminController::class, 'updateFolderIndex']);
    Route::post('update-file-index', [AdminController::class, 'updateFileIndex']);
    Route::get('get-folders', [AdminController::class, 'getFolders']);
    Route::post('move-to-folder', [AdminController::class, 'moveToFolder']);
    Route::post('duplicate-content', [AdminController::class, 'duplicateContent']);
    Route::post('add-link', [AdminController::class, 'addLink']);

    // Subscriptions
    Route::post('edit-subscription-plan', [AdminController::class, 'editSubscriptionPlan']);
    Route::post('update-plan-status', [AdminController::class, 'updatePlanStatus']);

    // Users
    Route::get('get-users', [AdminController::class, 'getUsers'])->name('users');
    Route::get('get-schools', [AdminController::class, 'getSchools'])->name('schools');
    Route::get('user-videos-stats/{user_id}', [AdminController::class, 'getUserVideosStats'])->name('user-videos-stats');
    Route::get('teacher-students/{teacher_id}', [AdminController::class, 'getTeacherStudents']);
    Route::post('add-school', [AdminController::class, 'addSchool']);
    Route::post('delete-school', [AdminController::class, 'deleteSchool']);
    Route::post('regenerate-code', [AdminController::class, 'regenerateCode']);
    Route::post('update-user-status', [AdminController::class, 'updateUserStatus']);
    Route::post('update-school-status', [AdminController::class, 'updateSchoolStatus']);
    Route::post('add-tutorial-video', [AdminController::class, 'addTutorialVideo']);
    Route::get('export-video-stats/{user_id}', [AdminController::class, 'exportVideoStats']);
    Route::post('add-user', [AdminController::class, 'addUser']);
    Route::post('change-password', [AdminController::class, 'changePassword']);
    Route::get('export-teacher-students/{teacher_id}', [AdminController::class, 'exportTeacherStudents']);
    Route::post('change-user-password', [AdminController::class, 'changeUserPassword']);
    Route::post('change-user-email', [AdminController::class, 'changeUserEmail']);
    Route::post('edit-trial-date', [AdminController::class, 'editTrialDate']);
    Route::get('export-users', [AdminController::class, 'exportUsers']);

    // Districts
    Route::post('add-district', [AdminController::class, 'addDistrict']);
    Route::get('get-districts', [AdminController::class, 'getDistricts'])->name('districts');
    Route::post('delete-district', [AdminController::class, 'deleteDistrict']);
    Route::get('get-district-schools', [AdminController::class, 'getDistrictSchools']);
    Route::post('update-district-status', [AdminController::class, 'updateDistrictStatus']);
    Route::get('total-download-files/{district_id}/{school_id}', [AdminController::class, 'getTotalDownloadFiles'])->name('downloaded-files');
    Route::post('get-districts-schools-data', [AdminController::class, 'getDistrictsSchoolsData']);

    // Blogs
    Route::get('get-blogs', [AdminController::class, 'getBlogs'])->name('blogs');
    Route::get('blogs/{folder_id}', [AdminController::class, 'getBlogs'])->name('folder-blogs');
    Route::get('get-blog/{blog_id}', [AdminController::class, 'getBlog']);
    Route::post('add-blog', [AdminController::class, 'addBlog']);
    Route::post('edit-blog', [AdminController::class, 'editBlog']);
    Route::post('delete-blog', [AdminController::class, 'deleteBlog']);
    Route::post('delete-blog-folder', [AdminController::class, 'deleteBlogFolder']);

    // Reviews
    Route::get('get-reviews', [AdminController::class, 'getReviews'])->name('reviews');
    Route::get('get-review/{review_id}', [AdminController::class, 'getReview']);
    Route::post('add-review', [AdminController::class, 'addReview']);
    Route::post('edit-review', [AdminController::class, 'editReview']);
    Route::post('delete-review', [AdminController::class, 'deleteReview']);
    Route::post('delete-multiple-reviews', [AdminController::class, 'deleteMultipleReviews']);

    // CMS / Settings
    Route::get('get-slides', [AdminController::class, 'getSlides'])->name('slides');
    Route::get('get-slide/{slide_id}', [AdminController::class, 'getSlide']);
    Route::post('manage-home-layout', [AdminController::class, 'manageHomeLayout']);
    Route::post('delete-slide', [AdminController::class, 'deleteSlide']);
    Route::get('get-footer-settings', [AdminController::class, 'getFooterSettings'])->name('footer-settings');
    Route::get('get-key/{key_id}', [AdminController::class, 'getKey']);
    Route::post('manage-footer-layout', [AdminController::class, 'manageFooterLayout']);
    Route::post('edit-logo', [AdminController::class, 'editLogo']);
    Route::get('get-about-us-upper-settings/{type}', [AdminController::class, 'getAboutUsUpperSettings']);
    Route::get('get-about-us-upper-settings-key/{key_id}', [AdminController::class, 'getAboutUsUpperSettingsKey']);
    Route::post('manage-about-us-upper-settings', [AdminController::class, 'manageAboutUsUpperSettings']);
    Route::post('about-us-update-card-status', [AdminController::class, 'AboutUsUpdateCardStatus']);
    Route::post('about-us-delete-card', [AdminController::class, 'AboutUsDeleteCard']);
    Route::get('get-about-us-our-team-settings', [AdminController::class, 'getAboutUsOurTeamSettings']);
    Route::get('get-about-us-our-team-settings-key/{key_id}', [AdminController::class, 'getAboutUsOurTeamSettingsKey']);
    Route::post('manage-about-us-our-team-settings', [AdminController::class, 'manageAboutUsOurTeamSettings']);
    Route::post('about-us-update-member-status', [AdminController::class, 'AboutUsUpdateMemberStatus']);
    Route::post('about-us-delete-member', [AdminController::class, 'AboutUsDeleteMember']);

    // States
    Route::get('get-states', [AdminController::class, 'getStates'])->name('states');
    Route::get('get-state/{state_id}', [AdminController::class, 'getState']);
    Route::post('add-state', [AdminController::class, 'addState']);
    Route::post('edit-state', [AdminController::class, 'editState']);
    Route::post('set-state-id', [AdminController::class, 'setStateId']);
    Route::post('admin-curriculum-folder-delete', [AdminController::class, 'adminCurriculumFolderDelete'])->name('admin-curriculum-folder-delete');

    // Tutorials
    Route::post('delete-tutorial', [AdminController::class, 'deleteTutorialVideo']);

    // Switch Classes
    Route::get('get-switch-classes', [AdminController::class, 'getSwitchClasses'])->name('switch-classes');
    Route::post('switch-teacher', [AdminController::class, 'switchTeacher']);

    // Catch-all slug route (MUST be last)
    Route::get('{slug}', [AdminController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| Teacher Routes (auth + teacher middleware)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:web', 'teacher'])->group(function () {
    // Video & Question Routes
    Route::get('video/{id}/{slug}/{content_id}', [TeacherController::class, 'showVideo']);

    // Curriculum content (browsing admin curriculum)
    Route::get('curriculum/{curriculum_id}', [TeacherController::class, 'getCurriculumContent']);

    // Folder operations
    Route::get('teacher/folder/{folder_id}', [TeacherController::class, 'getFolderContent']);
    Route::get('get-folders', [TeacherController::class, 'getFolders']);
    Route::post('create-folder', [TeacherController::class, 'createFolder']);
    Route::post('move-to-folder', [TeacherController::class, 'moveToFolder']);
    Route::post('delete-my-content-folders', [TeacherController::class, 'deleteMyContentFolders']);

    // File operations
    Route::post('upload-file', [TeacherController::class, 'uploadFile']);
    Route::post('edit-file', [TeacherController::class, 'editFile']);
    Route::post('delete-file', [TeacherController::class, 'deleteFile']);

    // Copy video from curriculum / other teachers
    Route::post('copy-video', [TeacherController::class, 'copyVideo']);
    Route::post('copy-other-video', [TeacherController::class, 'copyOtherVideo']);

    // Question operations
    Route::post('add-question', [TeacherController::class, 'addQuestion']);
    Route::get('get-added-questions/{video_id}', [TeacherController::class, 'getAddedQuestions']);
    Route::get('get-added-question/{question_id}', [TeacherController::class, 'getAddedQuestion']);
    Route::post('delete-question', [TeacherController::class, 'deleteQuestion']);
    Route::post('update-question-timing', [TeacherController::class, 'updateQuestionTiming']);

    // Cut/trim operations
    Route::post('add-cut', [TeacherController::class, 'addCut']);
    Route::post('add-question-cut', [TeacherController::class, 'addQuestionCut']);
    Route::post('reset-cut', [TeacherController::class, 'resetCut']);

    // Video stats
    Route::post('video-stats', [TeacherController::class, 'createOrUpdateVideoStats']);

    // Class management
    Route::post('add-new-class', [TeacherController::class, 'addNewClass']);
    Route::post('edit-class', [TeacherController::class, 'editClass']);
    Route::get('get-my-classes', [TeacherController::class, 'getMyClasses']);
    Route::get('get-class-students', [TeacherController::class, 'getClassStudents']);
    Route::get('get-class-tab-content', [TeacherController::class, 'getClassTabContent']);
    Route::post('class-option-action', [TeacherController::class, 'ClassOptionAction']);
    Route::post('generate-class-code', [TeacherController::class, 'generateClassCode']);
    Route::post('change-class-member-password', [TeacherController::class, 'changeMemberPassword']);
    Route::post('delete-class-member', [TeacherController::class, 'deleteClassMember']);
    Route::post('edit-assignment-due-date', [TeacherController::class, 'editAssignmentDueDate']);
    Route::post('assign-class', [TeacherController::class, 'assignClass']);
    Route::post('assign-quizzes', [TeacherController::class, 'assignQuizz']);
    Route::post('delete-class-quizz', [TeacherController::class, 'deleteClassQuiz']);
    Route::post('delete-assignment', [TeacherController::class, 'deleteAssignment']);
    Route::post('add-quiz-code', [TeacherController::class, 'addQuizCode']);
    Route::post('delete-student-assignment', [TeacherController::class, 'deleteStudentAssignment']);
    Route::post('update-assignment-status', [TeacherController::class, 'updateAssignmentStatus']);
    Route::post('set-class-is-live', [TeacherController::class, 'setClassIsLive']);
    Route::post('exit-live-mode', [TeacherController::class, 'exitLiveMode']);
    Route::post('remove-student-live-mode', [TeacherController::class, 'removeStudentLiveMode']);
    Route::get('get-live-added-question/{question_id}', [TeacherController::class, 'getLiveAddedQuestion']);
    Route::post('update-assignment-part', [TeacherController::class, 'updateAssignmentPart']);
    Route::get('get-assignment-students', [TeacherController::class, 'getAssignmentStudents']);
    Route::get('student-assignment-progress/{student_id}/{assignment_id}/{content_id}', [TeacherController::class, 'getStudentAssignmentProgress']);
    Route::get('get-class-assignments', [TeacherController::class, 'getClassAssignments']);
    Route::get('export-grade-book/{class_id}', [TeacherController::class, 'exportGradeBook']);

    // Profile
    Route::post('edit-profile', [TeacherController::class, 'editProfile']);
    Route::post('edit-grades-subjects', [TeacherController::class, 'editGradesSubjects']);
    Route::post('change-school', [TeacherController::class, 'changeSchool']);

    // Subscription / payment (PayPal + Square)
    Route::get('teacher/payment/{plan_id}', [SubscriptionController::class, 'payment']);
    Route::get('cancel', [SubscriptionController::class, 'cancel'])->name('payment.cancel');
    Route::get('payment/success', [SubscriptionController::class, 'success'])->name('payment.success');
    Route::get('teacher/square_payment/{plan_id}', [SubscriptionController::class, 'squarePayment']);

    // Slug-based teacher routes (MUST be last in this group)
    Route::get('teacher/{slug}', [TeacherController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| Student Routes (auth + student middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('student')->middleware(['auth:web', 'student'])->group(function () {
    Route::get('dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('profile', [StudentController::class, 'profile'])->name('student.profile');
    Route::post('edit-profile', [StudentController::class, 'editProfile']);

    Route::get('my-classes', [StudentController::class, 'myClasses'])->name('student.my-classes');
    Route::get('find-class', fn () => view('student.find-class'))->name('student.find-class');
    Route::get('find-class-ajax', [StudentController::class, 'findClass']);
    Route::post('join-class-ajax', [StudentController::class, 'joinClass']);
    Route::post('leave-class', [StudentController::class, 'leaveClass']);

    Route::get('tutorials', function () {
        $videos = \Illuminate\Support\Facades\Cache::remember('student.tutorials', now()->addMinutes(30), fn() => \App\Models\TutorialVideo::get()->toArray());
        return view('student.tutorials', compact('videos'));
    })->name('student.tutorials');

    // CORE: assignment (video + questions)
    Route::get('assignment/{video_id}/{assignment_id}', [StudentController::class, 'showAssignment'])->name('student.assignment');
    Route::post('save-assignment-answer', [StudentController::class, 'saveAssignmentAnswer']);
    Route::post('update-assignment-part', [StudentController::class, 'updateAssignmentPart']);
    Route::post('video-stats', [StudentController::class, 'videoStats']);

    // Results
    Route::get('results/{assignment_id}', [StudentController::class, 'results'])->name('student.results');

    // Quiz code
    Route::match(['get', 'post'], 'quiz-code', [StudentController::class, 'quiz'])->name('student.quiz');

    // Live
    Route::get('live/{class_id}', fn ($class_id) => view('student.live', ['class_id' => $class_id]))->name('student.live');
    Route::get('live-current', [StudentController::class, 'liveCurrent']);

    // Fallback slug
    Route::get('{slug}', [StudentController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| District Management Routes (auth only, no admin middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('district-management')->middleware(['auth:web'])->group(function () {
    Route::get('users', [AdminController::class, 'getDistrictManagementUsers'])->name('district-management-users');
    Route::get('export-users', [AdminController::class, 'exportDistrictUsers']);
    Route::get('export-teacher-students/{teacher_id}', [AdminController::class, 'exportTeacherStudents']);
    Route::get('export-video-stats/{user_id}', [AdminController::class, 'exportVideoStats']);
    Route::get('user-videos-stats/{user_id}', [AdminController::class, 'getUserVideosStats']);
    Route::get('teacher-students/{teacher_id}', [AdminController::class, 'getTeacherStudents']);
});
