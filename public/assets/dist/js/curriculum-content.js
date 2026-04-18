var base_path = $('meta[name="base-url"]').attr('content');
var video_id = $('#video-id').val();
var start_time =  $('#video_start_time').val();
var end_time =  $('#video_end_time').val();
var current_page = $('#current-page').val();
var total_time ;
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
var question_timing_array = [];
var question_id_array = [];

function renderMarkers(key,value)
{
  $('.timedQuestion').popover('hide');
  question_id_array.push(value['id']);
  question_timing_array.push(value['question_timing']);
  var after_spilit = value['question_timing'].split(':');
  var show_question_time =  after_spilit[1]+':'+after_spilit[2]// split it at the colons

  // Calculate position as percentage of video duration
  var seconds = (+after_spilit[0]) * 60 * 60 + (+after_spilit[1]) * 60 + (+after_spilit[2]);
  var videoDuration = parseFloat(value['video_duration']);
  var leftPosition = (seconds / videoDuration) * 100;

  $('#markers').append('<a class="timedQuestion" data-container="body" data-toggle="popover" data-placement="bottom" data-content='+show_question_time+' style="left: '+leftPosition+'%"> </a>');
  $('.timedQuestion').popover('show');
}

function renderAddedQuestions(video_id)
{
      return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: base_path+'get-curriculum-content-added-questions/'+video_id,
      type: "GET",
      data:
      {
        content_id : $('#my-content-id').val()
      },
      success:function(data)
      {
          $("#markers").empty();
          question_timing_array = [];
          question_id_array = [];
          right_answer_array = [];
          if(data.status == true)
          {
            $("#added-question").empty();

            // Group questions by question_timing
            var questionsByTime = {};
            $.each(data.questions, function(key, value) {
                if (!questionsByTime[value.question_timing]) {
                    questionsByTime[value.question_timing] = [];
                }
                questionsByTime[value.question_timing].push(value);
            });

            // Sort timestamps chronologically
            var sortedTimestamps = Object.keys(questionsByTime).sort(function(a, b) {
                // Convert "HH:MM:SS" to seconds for comparison
                var aParts = a.split(':');
                var bParts = b.split(':');
                var aSeconds = (+aParts[0]) * 3600 + (+aParts[1]) * 60 + (+aParts[2]);
                var bSeconds = (+bParts[0]) * 3600 + (+bParts[1]) * 60 + (+bParts[2]);
                return aSeconds - bSeconds;
            });

            // Render questions grouped by timestamp in chronological order
            var globalQuestionNumber = 0;
            $.each(sortedTimestamps, function(index, questionTime) {
                var questions = questionsByTime[questionTime];
                $("#added-question").append('<div class="marker-questions mb-4" data-marker-time="'+questionTime+'"><h4 class="text-primary"><i class="fa fa-map-marker"></i> Questions at '+questionTime+'</h4></div>');

                $.each(questions, function(key, value) {
                    globalQuestionNumber++;
                    $('#undo').val(value['id']);
                    var decoded = $('<div />').html(value['question']).text();
                    var parsed_html = $.parseHTML( decoded );

                    $('.marker-questions[data-marker-time="'+questionTime+'"]').append('<h5 class="question_heading mt-2" id='+value['id']+' data-id='+globalQuestionNumber+'>Question # '+globalQuestionNumber+' </h5><span id="span'+value['id']+'"></span>');
                    $('#span'+value['id']).append(parsed_html);

                    // Only render one marker per timestamp (not per question)
                    if (key === 0) {
                        renderMarkers(0, value);
                    }
                });
            });
          }
      },
      });
}

var tag = document.createElement('script');
tag.src = "https://www.youtube.com/iframe_api";
var firstScriptTag = document.getElementsByTagName('script')[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

function onYouTubeIframeAPIReady()
{
  if(start_time && end_time)
  {
    var player_variables =
    {
      start: start_time,
      end: end_time,
      color: 'white',
      iv_load_policy : 3,
      autoplay: 0,
      controls: 0,
      annotations : 0,
      related: 0,
      modestbranding: 0,
    };
  }
  else
  {
    var player_variables =
    {
      color: 'white',
      iv_load_policy : 3,
      autoplay: 0,
      controls: 0,
      annotations : 0,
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

function initialize()
{
  progress_bar_filled = $('#progress-bar').val();
  if(start_time && end_time)
  {
    total_time = end_time - start_time;
    video_duration = total_time;
    $('#progress-bar')
      .attr('min', 0)
      .attr('max',total_time);
  }
  else
  {
    video_duration = player.getDuration();
  }

  // Update the controls on load
  updateTimerDisplay();
  updateProgressBar();

  // Clear any old interval.
  clearInterval(time_update_interval);

  // Start interval to update elapsed time display and progress bar
  time_update_interval = setInterval(function () {
      updateTimerDisplay();
      updateProgressBar();
  }, 1000);
}

function onPlayerStateChange(event)
{
      if(event.data == YT.PlayerState.PLAYING)
      {
        video_current_status = event.data;
        $('#play').hide();
        $('#pause').show();
        count = 0;
      }
      else
      {
        if(start_time && end_time)
        {
          video_current_time =  $('#question-current-time').val();
        }
        else
        {
          video_current_time = player.getCurrentTime();
        }
        video_current_status = event.data;
        progress_bar_filled = $('#progress-bar').val();
        $('#play').show();
        $('#pause').hide();
        $('#question-id').val('');
      }
}

// This function is called by initialize()
function updateTimerDisplay()
{
  if(start_time && end_time)
  {
    video_current_time = Number(player.getCurrentTime()) - Number(start_time);
  }
  else
  {
    video_current_time = player.getCurrentTime();
  }

  time = Math.round(video_current_time);
  var minutes = Math.floor(time / 60);
  var updated_mintue = minutes > 0 ? (minutes < 10 ? "0" + minutes : minutes) : "00";
  seconds = time - minutes * 60;
  seconds = seconds < 10 ? '0' + seconds : seconds;
  var updated_timer = "00:" + updated_mintue +':'+ seconds;

  // Update current time text display.
  if(start_time && end_time)
  {
    if(Number(player.getCurrentTime()) - Number(start_time) < 0)
    {
      $('#question-current-time').val( Math.round(0));
      $('#current-time').text(formatTime(0));
    }
    else
    {
      $('#current-time').text(formatTime(Number(player.getCurrentTime()) - Number(start_time)));
      $('#question-current-time').val( Math.round(Number(player.getCurrentTime()) - Number(start_time)));
    }
    $('#duration').text(formatedTime(total_time));
    $('#video-duration').text(formatedTime(total_time));
  }
  else
  {
    $('#current-time').text(formatTime( player.getCurrentTime() ));
    $('#duration').text(formatedTime( player.getDuration() ));
    $('#video-duration').text(formatedTime( player.getDuration() ));
  }
}

// This function is called by initialize()
function updateProgressBar()
{
  if(start_time && end_time)
  {
    video_current_time = $('#question-current-time').val();
  }
  else
  {
    video_current_time = player.getCurrentTime();
  }

  if(start_time && end_time)
  {
    $('#progress-bar').val(player.getCurrentTime() - start_time );
  }
  else
  {
    $('#progress-bar').val((player.getCurrentTime() / player.getDuration()) * 100);
  }
}

// Progress bar
$('#progress-bar').on('mouseup touchend', function (e)
{
  $("input[name='answers_id_array[]']").val('');
  $('#question-id').val('');

  if(start_time && end_time)
  {
    video_current_time =  $('#question-current-time').val();
  }
  else
  {
    video_current_time = player.getCurrentTime();
  }

  if(start_time && end_time)
  {
    var newTime = Number(e.target.value) + Number(start_time);
  }
  else
  {
    var newTime = player.getDuration() * (e.target.value / 100);
  }

  // Skip video to new time.
  player.seekTo(newTime);
});

// Playback
$('#play').on('click', function ()
{
  $("input[name='answers_id_array[]']").val('');
  $('#question-id').val('');

  if(start_time && end_time)
  {
    player.playVideo();
  }
  else
  {
    player.playVideo();
  }
});

$(document).on('click','#continue-video-btn' ,function ()
{
  $("input[name='answers_id_array[]']").val('');
  $('#question-id').val('');

  if(start_time && end_time)
  {
    player.playVideo();
  }
  else
  {
    player.playVideo();
  }
});

$('#pause').on('click', function () {
  player.pauseVideo();
  seconds = Number(video_current_time);
  var hour = Math.floor(seconds % (3600*24) / 3600);
  var minute = Math.floor(seconds % 3600 / 60);
  var second = Math.floor(seconds % 60);
  hours_display =   hour   > 0 ? (hour < 10 ? "0" + hour : hour) : "00";
  minutes_display = minute > 0 ? (minute < 10 ? "0" + minute : minute) : "00";
  seconds_display = second > 0 ? (second < 10 ? "0" + second : second) : "00";
  question_time = hours_display+":"+minutes_display+":"+seconds_display;
  progress_bar_filled = $('#progress-bar').val();
});

// Helper Functions
function formatTime(time)
{
  time = Math.round(time);
  var minutes = Math.floor(time / 60),
  seconds = time - minutes * 60;
  seconds = seconds < 10 ? '0' + seconds : seconds;
  return minutes + ":" + seconds;
}

function formatedTime(time)
{
  time = Number(time);
  var minutes = Math.floor(time % 3600 / 60);
  var seconds = Math.floor(time % 60);
  seconds = seconds < 10 ? '0' + seconds : seconds;
  return minutes + ":" + seconds;
}

function toHHMMSS(val)
{
  var sec_num = parseInt(val, 10);
  var hours   = Math.floor(sec_num / 3600);
  var minutes = Math.floor((sec_num - (hours * 3600)) / 60);
  var seconds = sec_num - (hours * 3600) - (minutes * 60);

  if (hours   < 10) {hours   = "0"+hours;}
  if (minutes < 10) {minutes = "0"+minutes;}
  if (seconds < 10) {seconds = "0"+seconds;}

  // only mm:ss
  if (hours == "00"){
    var time = minutes+':'+seconds;
  }
  else{
    var time = hours+':'+minutes+':'+seconds;
  }

  return time;
}
