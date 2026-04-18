var base_path = $('meta[name="base-url"]').attr('content');
var video_id = $('#video-id').val();
var content_id = $('#content-id').val();
var teacher_id = $('#teacher-id').val();
var start_time = $('#video_start_time').val();
var end_time = $('#video_end_time').val();
var current_page = $('#current-page').val();
var prevent_skip = $('#video-prevent-skip').val();
var total_time;
var question_time;

var player,
	time_update_interval = 0,
	hours_display,
	minutes_display,
	seconds_display,
	progress_bar_filled,
	video_current_time,
	video_current_status = 0,
	video_duration,
	count = 0;

var questionsByTime = {}; // Group questions by timestamp
var video_played = 0;
var confirmation_count = 0;
var not_answered_questions_array = [];
var current_question_time;

// Sequential question handling
var currentQuestionSequence = []; // Questions at current marker
var currentQuestionIndex = 0; // Current position in sequence
var allQuestions = []; // All questions for global numbering

function renderMarkers() {
	$('#markers').empty();

	// Sort timestamps chronologically before rendering
	var sortedTimestamps = Object.keys(questionsByTime).sort(function(a, b) {
		// Convert "HH:MM:SS" to seconds for comparison
		var aParts = a.split(':');
		var bParts = b.split(':');
		var aSeconds = (+aParts[0]) * 3600 + (+aParts[1]) * 60 + (+aParts[2]);
		var bSeconds = (+bParts[0]) * 3600 + (+bParts[1]) * 60 + (+bParts[2]);
		return aSeconds - bSeconds;
	});

	// Render one marker per unique timestamp in chronological order
	var markerCount = 0;
	sortedTimestamps.forEach(function(time) {
		var questions = questionsByTime[time];
		var after_spilit = time.split(':');
		var show_question_time = after_spilit[1] + ':' + after_spilit[2];

		// Calculate position as percentage
		var seconds = (+after_spilit[0]) * 60 * 60 + (+after_spilit[1]) * 60 + (+after_spilit[2]);
		var videoDuration = parseFloat(questions[0].video_duration);
		var leftPosition = (seconds / videoDuration) * 100;

		$('#markers').append('<a class="timedQuestion" data-container="body" data-toggle="popover" data-placement="bottom" data-content=' + show_question_time + ' style="left: ' + leftPosition + '%"> </a>');
		markerCount++;
	});

	$('.timedQuestion').popover('show');
}

function renderAddedQuestions(video_id) {
	return $.ajax({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		type: "GET",
		url: base_path + 'student/get-assignment-questions',
		cache: false,
		data: {
			video_id: video_id,
			teacher_id: teacher_id,
			assignment_id: $('#assignment-id').val(),
			content_id: $('#content-id').val(),
			_t: new Date().getTime()
		},
		success: function (data) {
			$('.timedQuestion').popover('hide');
			$("#markers").empty();
			$("#added-question").empty();
			questionsByTime = {};
			not_answered_questions_array = [];
			allQuestions = [];

			if (data.status == true) {
				// Store all questions for global numbering
				allQuestions = data.questions;

				// Group questions by their timing
				data.questions.forEach(function(question) {
					if (!questionsByTime[question.question_timing]) {
						questionsByTime[question.question_timing] = [];
					}
					questionsByTime[question.question_timing].push(question);
				});

				renderMarkers();

				if (data.not_answered_questions.length > 0) {
					$.each(data.not_answered_questions, function (key, value) {
						not_answered_questions_array.push(value['question_timing']);
					});

					if (allQuestions.length > data.not_answered_questions.length) {
						$("#added-question").html('<p></p><br><button class="btn-custom add_continue px-lg-5 px-md-3  py-2" id="show-result-btn" data-status="show">Show Result</button>');
					}
				} else {
					if (data.student_assignment.assignment_status == 'completed') {
						$("#added-question").html('<p>You are done !! </p><br><button class="btn-custom add_continue px-lg-5 px-md-3  py-2" id="show-result-btn" data-status="show">Show results</button>');
					}
				}

				$('.timedQuestion').popover('show');
			}
		},
	});
}

var tag = document.createElement('script');
tag.src = "https://www.youtube.com/iframe_api";
var firstScriptTag = document.getElementsByTagName('script')[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

function onYouTubeIframeAPIReady() {
	if (start_time && end_time) {
		var player_variables = {
			start: start_time,
			end: end_time,
			color: 'white',
			iv_load_policy: 3,
			autoplay: 0,
			controls: 0,
			annotations: 0,
			related: 0,
			modestbranding: 0,
		};
	} else {
		var player_variables = {
			color: 'white',
			iv_load_policy: 3,
			autoplay: 0,
			controls: 0,
			annotations: 0,
			related: 0,
			modestbranding: 0,
		};
	}

	player = new YT.Player('video-placeholder', {
		width: 648,
		height: 365,
		videoId: $('#video-id').val(),
		playerVars: player_variables,
		events: {
			onReady: initialize,
			onStateChange: onPlayerStateChange
		}
	});
}

function initialize() {
	progress_bar_filled = $('#progress-bar').val();
	if (start_time && end_time) {
		total_time = end_time - start_time;
		video_duration = total_time;
		$('#progress-bar')
			.attr('min', 0)
			.attr('max', total_time);
	} else {
		video_duration = player.getDuration();
	}

	updateTimerDisplay();
	updateProgressBar();

	clearInterval(time_update_interval);

	time_update_interval = setInterval(function () {
		updateTimerDisplay();
		updateProgressBar();
	}, 1000);

	// Poll for new questions every 30 seconds
	setInterval(function() {
		checkForNewQuestions();
	}, 30000);
}

// Check if new questions have been added
var lastQuestionCount = 0;
function checkForNewQuestions() {
	$.ajax({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		type: "GET",
		url: base_path + 'student/get-assignment-questions',
		cache: false,
		data: {
			video_id: video_id,
			teacher_id: teacher_id,
			assignment_id: $('#assignment-id').val(),
			content_id: $('#content-id').val(),
			_t: new Date().getTime()
		},
		success: function (data) {
			if (data.status == true) {
				var currentQuestionCount = data.questions.length;

				// Initialize on first check
				if (lastQuestionCount === 0) {
					lastQuestionCount = currentQuestionCount;
					return;
				}

				// New questions detected
				if (currentQuestionCount > lastQuestionCount) {
					console.log('New questions detected! Refreshing markers...');
					lastQuestionCount = currentQuestionCount;

					// Only refresh if not currently answering a question
					if ($('#add-question-div').is(':visible') === false) {
						renderAddedQuestions(video_id);
					}
				}
			}
		}
	});
}

function onPlayerStateChange(event) {
	if (event.data == YT.PlayerState.PLAYING) {
		// Track video stats only on first play
		if (video_played == 0) {
			createOrUpdateVideoStats(video_id);
		}
		video_current_status = event.data;
		$('#play').hide();
		$('#pause').show();
		count = 0;
	} else {
		if (start_time && end_time) {
			video_current_time = $('#question-current-time').val();
		} else {
			video_current_time = player.getCurrentTime();
		}
		video_current_status = event.data;
		progress_bar_filled = $('#progress-bar').val();
		$('#play').show();
		$('#pause').hide();
		$('#question-id').val('');
	}
}

function updateTimerDisplay() {
	if (start_time && end_time) {
		video_current_time = Number(player.getCurrentTime()) - Number(start_time);
	} else {
		video_current_time = player.getCurrentTime();
	}

	time = Math.round(video_current_time);
	var minutes = Math.floor(time / 60);
	var updated_mintue = minutes > 0 ? (minutes < 10 ? "0" + minutes : minutes) : "00";
	seconds = time - minutes * 60;
	seconds = seconds < 10 ? '0' + seconds : seconds;
	var updated_timer = "00:" + updated_mintue + ':' + seconds;

	// Check if current time matches any question timestamp
	if (questionsByTime[updated_timer]) {
		if (confirmation_count == 0) {
			// player.pauseVideo();
			currentQuestionSequence = questionsByTime[updated_timer];
			currentQuestionIndex = 0;

			var questionCount = currentQuestionSequence.length;
			var message = questionCount > 1
				? 'Click here to answer ' + questionCount + ' questions.'
				: 'Click here to answer a question.';

			renderConfirmationDiv(message, time);
			confirmation_count++;
		}
	}

	// Update current time text display
	if (start_time && end_time) {
		if (Number(player.getCurrentTime()) - Number(start_time) < 0) {
			$('#question-current-time').val(Math.round(0));
			$('#current-time').text(formatTime(0));
		} else {
			$('#current-time').text(formatTime(Number(player.getCurrentTime()) - Number(start_time)));
			$('#question-current-time').val(Math.round(Number(player.getCurrentTime()) - Number(start_time)));
		}
		$('#duration').text(formatedTime(total_time));
		$('#video-duration').text(formatedTime(total_time));
	} else {
		$('#current-time').text(formatTime(player.getCurrentTime()));
		$('#duration').text(formatedTime(player.getDuration()));
		$('#video-duration').text(formatedTime(player.getDuration()));
	}
}

function updateProgressBar() {
	if (start_time && end_time) {
		video_current_time = $('#question-current-time').val();
	} else {
		video_current_time = player.getCurrentTime();
	}

	if (start_time && end_time) {
		$('#progress-bar').val(player.getCurrentTime() - start_time);
	} else {
		$('#progress-bar').val((player.getCurrentTime() / player.getDuration()) * 100);
	}
}

// Progress bar
$('#progress-bar').on('mouseup touchend', function (e) {
	$("input[name='answers_id_array[]']").val('');
	$('#question-id').val('');

	if (start_time && end_time) {
		video_current_time = $('#question-current-time').val();
	} else {
		video_current_time = player.getCurrentTime();
	}

	if (start_time && end_time) {
		var newTime = Number(e.target.value) + Number(start_time);
	} else {
		var newTime = player.getDuration() * (e.target.value / 100);
	}

	player.seekTo(newTime);
});

// Playback
$('#play').on('click', function () {
	$("input[name='answers_id_array[]']").val('');
	$('#question-id').val('');

	if (start_time && end_time) {
		player.playVideo();
	} else {
		player.playVideo();
	}
});

$('#pause').on('click', function () {
	player.pauseVideo();
	seconds = Number(video_current_time);
	var hour = Math.floor(seconds % (3600 * 24) / 3600);
	var minute = Math.floor(seconds % 3600 / 60);
	var second = Math.floor(seconds % 60);
	hours_display = hour > 0 ? (hour < 10 ? "0" + hour : hour) : "00";
	minutes_display = minute > 0 ? (minute < 10 ? "0" + minute : minute) : "00";
	seconds_display = second > 0 ? (second < 10 ? "0" + second : second) : "00";
	question_time = hours_display + ":" + minutes_display + ":" + seconds_display;
	progress_bar_filled = $('#progress-bar').val();
});

// Helper Functions
function formatTime(time) {
	time = Math.round(time);
	var minutes = Math.floor(time / 60),
		seconds = time - minutes * 60;
	seconds = seconds < 10 ? '0' + seconds : seconds;
	return minutes + ":" + seconds;
}

function formatedTime(time) {
	time = Number(time);
	var minutes = Math.floor(time % 3600 / 60);
	var seconds = Math.floor(time % 60);
	seconds = seconds < 10 ? '0' + seconds : seconds;
	return minutes + ":" + seconds;
}

function toHHMMSS(val) {
	var sec_num = parseInt(val, 10);
	var hours = Math.floor(sec_num / 3600);
	var minutes = Math.floor((sec_num - (hours * 3600)) / 60);
	var seconds = sec_num - (hours * 3600) - (minutes * 60);

	if (hours < 10) { hours = "0" + hours; }
	if (minutes < 10) { minutes = "0" + minutes; }
	if (seconds < 10) { seconds = "0" + seconds; }

	if (hours == "00") {
		var time = minutes + ':' + seconds;
	} else {
		var time = hours + ':' + minutes + ':' + seconds;
	}

	return time;
}

function renderConfirmationDiv(message, time) {
	$('#confirmation-div').empty();
	$('#add-question-div').empty();
	$('#add-answer-div').empty();
	$('#save-answer-btn-div').empty();

	$('#confirmation-div').append(
		'<div class="row mt-0 mt-md-5">' +
		'<div class="col-md-8 col-7 font-weight-bold">' + message + '</div>' +
		'<div class="col-md-4 col-5 text-right">' +
		'<button type="button" class="btn-custom add_continue glowing-button py-2" id="sure-btn" data-question-time="' + time + '">Sure</button>' +
		'</div></div>'
	);
}

// Get global question number for a question
function getGlobalQuestionNumber(questionId) {
	for (var i = 0; i < allQuestions.length; i++) {
		if (allQuestions[i].id == questionId) {
			return i + 1;
		}
	}
	return 1;
}

// Track video statistics for student assignments
function createOrUpdateVideoStats(video_id) {
	return $.ajax({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		url: base_path + 'student/video-stats',
		type: "POST",
		data: {
			video_id: video_id
		},
		success: function(data) {
			if (data.status == true) {
				video_played++;
			}
		},
		error: function(jqXHR, textStatus, errorThrown) {
			console.error("Error updating video stats:", textStatus, errorThrown);
		}
	});
}
