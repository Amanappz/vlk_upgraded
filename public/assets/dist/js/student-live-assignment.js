var base_path = $('meta[name="base-url"]').attr('content');
var video_id = $('#video-id').val();
var content_id = $('#content-id').val();
var teacher_id = $('#teacher-id').val();
var start_time = $('#video_start_time').val();
var end_time = $('#video_end_time').val();
var current_page = $('#current-page').val();
var prevent_skip = $('#video-prevent-skip').val();
var assignment_part = $('#assignment-part').val();
var total_time;
var question_time;
var miliseconds;
var rewatch_time;
var calculated_next_assignment_part_time = 0;
var next_assignment_part = 0;
var avg_video_duration = 0;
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
var question_timing_array = [];
var question_id_array = [];
var video_played = 0;
var confirmation_count = 0;
var not_answered_questions_array = [];
var current_question_time;

function renderMarkers(key, value) {
	question_id_array.push(value['id']);
	question_timing_array.push(value['question_timing']);
	var after_spilit = value['question_timing'].split(':');
	var show_question_time = after_spilit[1] + ':' + after_spilit[2]// split it at the colons
	var after_divide_duration = value['video_duration'] / 95.5;
	var seconds = (+after_spilit[0]) * 60 * 60 + (+after_spilit[1]) * 60 + (+after_spilit[2]);
	$('#markers').append('<a class="timedQuestion" data-container="body" data-toggle="popover" data-placement="bottom" data-content=' + show_question_time + ' style="left: ' + (seconds / after_divide_duration) + '%"> </a>');

}

function renderAddedQuestions(video_id) {
	return $.ajax({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		type: "GET",
		url: base_path + 'student/get-assignment-questions',
		data:
		{
			video_id: video_id,
			teacher_id: teacher_id,
			assignment_id: $('#assignment-id').val(),
			content_id: $('#content-id').val()
		},
		success: function (data) {
			$('.timedQuestion').popover('hide');
			$("#markers").empty();
			$("#added-question").empty();
			question_timing_array = [];
			question_id_array = [];
			not_answered_questions_array = [];
			if (data.status == true) {
				$.each(data.questions, function (key, value) {
					renderMarkers(key, value);
				});

				if (data.not_answered_questions.length > 0) {
					$.each(data.not_answered_questions, function (key, value) {
						var question_number = key + 1;
						not_answered_questions_array.push(value['question_timing']);
						// $("#added-question").append('<h3 class="question_heading" id=' + value['id'] + ' data-id=' + question_number + '>Question <span class="delete-question" style="font-size: 14px;color:blue;" data-id="' + value['id'] + '"></span></h3><span>' + value['question_timing'] + '</span>');
					});
					if(question_id_array.length > data.not_answered_questions.length)
					{
						$("#added-question").html('<p></p><br><button class="btn-custom add_continue px-lg-5 px-md-3  py-2" id="show-result-btn" data-status="show">Show Result</button>');
					}
				}
				else {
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
		var player_variables =
		{
			start: start_time,
			end: end_time,
			'autoplay': 0,
			'mute': 0,
			'controls': 0,
			'disablekb': 0,
			'fs': 0,
			'modestbranding': 0,
			'rel': 0,
			'hd': 1,
			'autohide': 0,
			'wmode': 'transparent',
			'showinfo': 0,
			'loop': 1,
			'cc_load_policy': 1,
			'cc_lang_pref': 'en',
			'iv_load_policy': 3
		};
	}
	else {
		var player_variables =
		{
			'autoplay': 0,
			'mute': 0,
			'controls': 0,
			'disablekb': 0,
			'fs': 0,
			'modestbranding': 0,
			'rel': 0,
			'hd': 1,
			'autohide': 0,
			'wmode': 'transparent',
			'showinfo': 0,
			'loop': 1,
			'cc_load_policy': 1,
			'cc_lang_pref': 'en',
			'iv_load_policy': 3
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
	}
	else {
		video_duration = player.getDuration();
	}

	var last_question_timing = $('#last-question-time').val();
	if (last_question_timing) {
		var time_after_spilit = last_question_timing.split(':');
		if (time_after_spilit.length > 2) {
			miliseconds = (+time_after_spilit[0]) * 60 * 60 + (+time_after_spilit[1]) * 60 + (+time_after_spilit[2]) + 0.5;
		}
		else {
			miliseconds = (+time_after_spilit[0]) * 60 + (+time_after_spilit[1]) + 0.5;
		}
	}
	else {
		miliseconds = $('#video_start_time').val();
	}

	calculateAssignemntPart(video_duration);

	// Update the controls on load
	updateTimerDisplay();
	updateProgressBar();

	// Clear any old interval.
	clearInterval(time_update_interval);

	// Start interval to update elapsed time display and
	// the elapsed part of the progress bar every second.
	time_update_interval = setInterval(function () {
		updateTimerDisplay();
		updateProgressBar();
	}, 1000);
}

function onPlayerStateChange(event) {
	if (event.data == YT.PlayerState.PLAYING) {
	    if(video_played == 0)
        {
         createOrUpdateVideoStats(video_id);
        }
		rewatch_time = player.getCurrentTime();
		video_current_status = event.data;
		$('#play').hide();
		$('#pause').show();
		count = 0;
	}
	else {
		if (start_time && end_time) {
			video_current_time = $('#question-current-time').val();
		}
		else {
			video_current_time = player.getCurrentTime();
		}
		video_current_status = event.data;
		progress_bar_filled = $('#progress-bar').val();
		$('#play').show();
		$('#pause').hide();
		$('#question-id').val('');
		$('#question-number-span').text('');
		$('#question').val('');
		$('#add-answer-div textarea').val('');
		$('input[name="answerRadios"]').prop('checked', false);
	}
}

// This function is called by initialize()
function updateTimerDisplay() {
	// console.log(player.getCurrentTime());
	if (start_time && end_time) {
		if (player.getCurrentTime() <= 0) {
			video_current_time = start_time;
			$('#video-watched-time').val(0);
		}
		else {
			video_current_time = Number(player.getCurrentTime()) - Number(start_time);
			$('#video-watched-time').val(Math.round(Number(player.getCurrentTime()) - Number(start_time)));
		}
	}
	else {
		video_current_time = player.getCurrentTime();
		$('#video-watched-time').val(player.getCurrentTime());
	}


	time = Math.round(video_current_time);
	var minutes = Math.floor(time / 60);
	var updated_mintue = minutes > 0 ? (minutes < 10 ? "0" + minutes : minutes) : "00";
	seconds = time - minutes * 60;
	seconds = seconds < 10 ? '0' + seconds : seconds;
	var updated_timer = "00:" + updated_mintue + ':' + seconds;
	if ($.inArray(updated_timer, question_timing_array) > -1) {
		// player.pauseVideo();
		var question_timing_index = question_timing_array.indexOf(updated_timer);
		var question_id = question_id_array[question_timing_index];
		var question_number = question_timing_index + 1;
		// if (count == 0) {
		// 	renderQuestionAnswer(question_id, question_number);

		// }
		// count++;
		
		// player.pauseVideo();
		if(confirmation_count == 0)
		{
			if( not_answered_questions_array.length >=1 &&  updated_timer == not_answered_questions_array[0])
			{
				renderConfirmationDiv(question_id,question_number,time);
			}
			else
			{
				renderConfirmationDiv(question_id,question_number,time);
			}
			
			// renderConfirmationDiv(question_id,question_number,msg);
			
		confirmation_count++;
		}
		
	}

	// Update current time text display.
	if (start_time && end_time) {
		// $('#question-current-time').val( Math.round(Number(player.getCurrentTime()) - Number(start_time)));
		if (Number(player.getCurrentTime()) - Number(start_time) < 0) {
			$('#question-current-time').val(Math.round(0));
			$('#current-time').text(formatTime(0));

		}
		else {
			$('#current-time').text(formatTime(Number(player.getCurrentTime()) - Number(start_time)));
			$('#question-current-time').val(Math.round(Number(player.getCurrentTime()) - Number(start_time)));

		}
		$('#duration').text(formatTime(total_time));
		$('#video-duration').text(formatTime(total_time));
	}
	else {
		$('#current-time').text(formatTime(player.getCurrentTime()));
		$('#duration').text(formatTime(player.getDuration()));
		$('#video-duration').text(formatTime(player.getDuration()));
	}
	// console.log(calculated_next_assignment_part_time);
	// console.log(parseInt($('#question-current-time').val()));
	// console.log(next_assignment_part);
	if (calculated_next_assignment_part_time == parseInt($('#question-current-time').val()) && next_assignment_part <= 10) {
		updateAssignmentPart(next_assignment_part);
	}
}


// This function is called by initialize()
function updateProgressBar() {
	if (start_time && end_time) {
		video_current_time = $('#question-current-time').val();
	}
	else {
		video_current_time = player.getCurrentTime();
	}

	if (start_time && end_time) {
		$('#progress-bar').val(player.getCurrentTime() - start_time);
	}
	else {
		$('#progress-bar').val((player.getCurrentTime() / player.getDuration()) * 100);
	}
}

// Progress bar
$('#progress-bar').on('mouseup touchend', function (e) {
	$("input[name='answers_id_array[]']").val('');
	$('#question-id').val('');
	$('#question-number-span').text('');
	$('#question').val('');
	$('#add-answer-div textarea').val('');
	$('input[name="answerRadios"]').prop('checked', false);
	if (current_page != 'show') {
		$('.answer-check img').addClass('d-none');
	}

	if (start_time && end_time) {
		video_current_time = $('#question-current-time').val();
	}
	else {
		video_current_time = player.getCurrentTime();
	}

	if (start_time && end_time) {
		var newTime = Number(e.target.value) + Number(start_time);
	}
	else {
		// Calculate the new time for the video.
		// new time in seconds = total duration in seconds * ( value of range input / 100 )
		var newTime = player.getDuration() * (e.target.value / 100);
	}

	if (prevent_skip == 1) {
		if (newTime > $('#video-watched-time').val()) {
			player.seekTo($('#video-watched-time').val());
		}
		else {
			miliseconds = newTime;
			player.seekTo(newTime);
		}
	}
	else {
		miliseconds = newTime;
		player.seekTo(newTime);
	}


});

// Playback
$('#play').on('click', function () {
	$("input[name='answers_id_array[]']").val('');
	$('#question-id').val('');
	$('#question-number-span').text('');
	$('#question').val('');
	$('#add-answer-div textarea').val('');
	$('input[name="answerRadios"]').prop('checked', false);
	if (current_page != 'show') {
		$('.answer-check img').addClass('d-none');
	}
	if (start_time && end_time) {
		player.seekTo(miliseconds);
		player.playVideo();
	}
	else {
		player.seekTo(miliseconds);
		player.playVideo();
	}
});

$('#pause').on('click', function () {
	player.pauseVideo();
	if (start_time && end_time) {
		miliseconds = Number(video_current_time) + parseInt(start_time);
	}
	else {
		miliseconds = Number(video_current_time);
	}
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

function calculateAssignemntPart(video_duration) {
	avg_video_duration = parseInt(video_duration) / 10;
	// console.log(avg_video_duration);
	if (assignment_part) {
		next_assignment_part = parseInt(assignment_part) + 1;
		calculated_next_assignment_part_time = parseInt(avg_video_duration) * next_assignment_part;
	}
	else {
		next_assignment_part = 1;
		calculated_next_assignment_part_time = parseInt(avg_video_duration) * next_assignment_part;

	}
	// console.log(next_assignment_part);
	// console.log(calculated_next_assignment_part_time);
}

function updateAssignmentPart(assignment_part) {
	return $.ajax({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		type: "POST",
		url: base_path + 'student/update-assignment-part',
		data:
		{
			assignment_part: next_assignment_part,
			assignment_id: $("#assignment-id").val(),
		},
		success: function (data) {
			if (data.status == true) {
				next_assignment_part = parseInt(data.data) + 1;
				calculated_next_assignment_part_time = parseInt(avg_video_duration) * parseInt(next_assignment_part) + 1;
				// console.log(next_assignment_part);
				// console.log(calculated_next_assignment_part_time);
			}
		},
	});
}

$(document).on("click",'#show-result-btn', function () 
{
	if($(this).attr('data-status') == 'show')
	{
		$.ajax({
		headers: {
		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		type: "POST",
		url: base_path + 'student/get-assignment-result',
		data:
		{
		assignment_id: $("#assignment-id").val(),
		content_id:  $("#content-id").val(),
		teacher_id:  $("#teacher-id").val(),
		},
		success: function (data) {
		$('.result_wrapper').empty();
		$('.result_wrapper').append(data);
		// $('.result_wrapper').show();
		$(".result_wrapper").toggle();
		if ($('.result_wrapper').css('display') == 'none') {
			$('#show-result-btn').text("Show results")
			$('#show-result-btn').attr("data-status",'show')
		} else {
			$('#show-result-btn').text("Hide results")
			$('#show-result-btn').attr("data-status",'hide')
		}
		},
		});
	}
	else
	{
		$(".result_wrapper").toggle();
		if ($('.result_wrapper').css('display') == 'none') {
			$('#show-result-btn').text("Show results")
			$('#show-result-btn').attr("data-status",'show')
		} else {
			$('#show-result-btn').text("Hide results")
			$('#show-result-btn').attr("data-status",'hide')
		}
	}
});

function createOrUpdateVideoStats(video_id)
{
  return $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    url: base_path+'student/video-stats',
    type: "POST",
    data:
    {
      video_id : video_id
    },
    success:function(data)
    {
        if(data.status == true)
        {
          video_played++;
        } 
    },
  });
}


function renderConfirmationDiv(question_id,question_number,time)
{
  
  $('#confirmation-div').empty();
  $('#add-question-div').empty();
  $('#add-answer-div').empty();
  $('#save-answer-btn-div').empty();
  $('#confirmation-div').append('<div class="row mt-0 mt-md-5"><div class="col-md-8 col-7 font-weight-bold" >Click here to answer a question.</div><div class="col-md-4 col-5 text-right"><button type="button" class="btn-custom add_continue glowing-button  py-2" id="sure-btn" data-id='+question_id+' data-number='+question_number+' data-question-time='+time+'>Sure</button></div></div>');
  // $('#confirmation-div').append('<div class="row mt-0 mt-md-5"><div class="col-md-8 col-7 font-weight-bold" >'+msg+'</div><div class="col-md-4 col-5 text-right"><button type="button" class="btn-custom add_continue glowing-button  py-2" id="sure-btn" data-id='+question_id+' data-number='+question_number+'>Sure</button></div></div>');
}

$(document).on('click','#sure-btn' ,function () 
{

  $(".result_wrapper").empty();
  $(".result_wrapper").css('display','none');
  $('#confirmation-div').empty();
  var id = $(this).attr('data-id');
  var number = $(this).attr('data-number');
  current_question_time = $(this).attr('data-question-time');
  player.pauseVideo();
  player.seekTo(parseInt(current_question_time) + 0.5);
  // confirmation_count++;
  renderQuestionAnswer(id,number);
  

});