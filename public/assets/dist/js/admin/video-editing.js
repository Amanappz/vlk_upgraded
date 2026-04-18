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
var isUpdatingMarker = false;

function renderMarkers(key,value)
{
  // $('.timedQuestion').popover('hide');
  question_id_array.push(value['id']);
  question_timing_array.push(value['question_timing']);
  var after_spilit = value['question_timing'].split(':');
  var show_question_time =  after_spilit[1]+':'+after_spilit[2]// split it at the colons

  // Calculate position as percentage of video duration (consistent with drag calculation)
  var seconds = (+after_spilit[0]) * 60 * 60 + (+after_spilit[1]) * 60 + (+after_spilit[2]);
  var videoDuration = parseFloat(value['video_duration']);
  var leftPosition = (seconds / videoDuration) * 100;

  // Create draggable marker (using question_timing as the grouping key instead of marker_id)
  var markerHtml = '<a class="timedQuestion_admin_markers draggable-marker" data-container="body" data-question-time="'+value['question_timing']+'" data-question-id="'+value['id']+'" data-video-id="'+value['video_id']+'" data-video-duration="'+value['video_duration']+'" data-original-time="'+value['question_timing']+'" style="left: '+leftPosition+'%; cursor: move; position: absolute;"><div class="popup_markers arrow-top"><div class="popup_markers-wrapper">'+show_question_time+'</div></div></a>';
  $('#markers').append(markerHtml);
  // $('.timedQuestion').popover('show');
}

// Make markers draggable after they're rendered
$(document).ready(function() {
  $(document).on('mousedown touchstart', '.draggable-marker', function(e) {
    e.preventDefault();
    var $marker = $(this);
    var $markersContainer = $('#markers');
    var containerOffset = $markersContainer.offset();
    var containerWidth = $markersContainer.width();
    var isDragging = true;
    var videoDuration = parseFloat($marker.data('video-duration'));
    var originalQuestionTime = $marker.data('original-time');
    var videoId = $marker.data('video-id');

    function updateMarkerPosition(clientX) {
      if (!isDragging) return;

      // Calculate position relative to container
      var x = clientX - containerOffset.left;
      var percentage = (x / containerWidth) * 100;

      // Clamp between 0 and 100
      percentage = Math.max(0, Math.min(100, percentage));

      // Update marker position
      $marker.css('left', percentage + '%');

      // Calculate new time in seconds
      var newTimeSeconds = (percentage / 100) * videoDuration;

      // Convert to HH:MM:SS
      var hours = Math.floor(newTimeSeconds / 3600);
      var minutes = Math.floor((newTimeSeconds % 3600) / 60);
      var seconds = Math.floor(newTimeSeconds % 60);

      hours = hours < 10 ? '0' + hours : hours;
      minutes = minutes < 10 ? '0' + minutes : minutes;
      seconds = seconds < 10 ? '0' + seconds : seconds;

      var newTime = hours + ':' + minutes + ':' + seconds;
      var displayTime = minutes + ':' + seconds;

      // Update marker display
      $marker.find('.popup_markers-wrapper').text(displayTime);
      $marker.data('new-time', newTime);
    }

    $(document).on('mousemove.drag touchmove.drag', function(e) {
      var clientX = e.type === 'touchmove' ? e.originalEvent.touches[0].clientX : e.clientX;
      updateMarkerPosition(clientX);
    });

    $(document).one('mouseup touchend', function() {
      isDragging = false;
      $(document).off('mousemove.drag touchmove.drag');

      var newTime = $marker.data('new-time');
      if (newTime) {
        isUpdatingMarker = true;

        // Update marker time via AJAX
        $.ajax({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          url: base_path + 'admin/update-question-timing',
          type: 'POST',
          data: {
            video_id: videoId,
            old_time: originalQuestionTime,
            new_time: newTime
          },
          success: function(response) {
            if (response.status) {

              // Calculate the final position based on new time
              var timeParts = newTime.split(':');
              var totalSeconds = (+timeParts[0]) * 3600 + (+timeParts[1]) * 60 + (+timeParts[2]);
              var finalPercentage = (totalSeconds / videoDuration) * 100;

              // Update the marker data
              $marker.data('original-time', newTime);
              $marker.attr('data-original-time', newTime);

              // Force the marker to stay at the dragged position
              $marker.css('left', finalPercentage + '%');

              // Update question_timing_array for this marker
              var questionId = $marker.data('question-id');
              var questionIndex = question_id_array.indexOf(questionId);
              if (questionIndex !== -1) {
                question_timing_array[questionIndex] = newTime;
              }

              // Update all markers with the same original time (same group of questions)
              $('.draggable-marker[data-question-time="' + originalQuestionTime + '"]').each(function() {
                var $thisMarker = $(this);
                $thisMarker.data('original-time', newTime);
                $thisMarker.attr('data-original-time', newTime);
                $thisMarker.attr('data-question-time', newTime);
                $thisMarker.data('question-time', newTime);
                // Update position for all markers with same time
                $thisMarker.css('left', finalPercentage + '%');
              });

              // Update the displayed time in the question list
              $('.marker-questions').each(function() {
                var markerTime = $(this).data('marker-time');
                if (markerTime == originalQuestionTime) {
                  $(this).find('h4').text('Questions at ' + newTime);
                  $(this).attr('data-marker-time', newTime);
                }
              });

              // Delay clearing the flag to prevent immediate re-renders
              setTimeout(function() {
                isUpdatingMarker = false;
              }, 500);
            } else {
              isUpdatingMarker = false;

              // Revert to original position
              var originalTime = $marker.data('original-time');
              var parts = originalTime.split(':');
              var originalSeconds = (+parts[0]) * 3600 + (+parts[1]) * 60 + (+parts[2]);
              var originalPercentage = (originalSeconds / videoDuration) * 100;
              $marker.css('left', originalPercentage + '%');

              // Revert display
              var displayParts = originalTime.split(':');
              var displayTime = displayParts[1] + ':' + displayParts[2];
              $marker.find('.popup_markers-wrapper').text(displayTime);
            }
          },
          error: function(xhr, status, error) {
            isUpdatingMarker = false;

            // Revert to original position
            var originalTime = $marker.data('original-time');
            var parts = originalTime.split(':');
            var originalSeconds = (+parts[0]) * 3600 + (+parts[1]) * 60 + (+parts[2]);
            var originalPercentage = (originalSeconds / videoDuration) * 100;
            $marker.css('left', originalPercentage + '%');
          }
        });
      }
    });
  });
});

function renderQuestionView()
{
  $('#add-question-div').hide();
  $('#add-answer-div').hide();
  $('#save-question-btn-div').hide();
}

function renderAddedQuestions(video_id)
{
      // Don't re-render if we're currently updating a marker
      if (isUpdatingMarker) {
        return;
      }

      return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: base_path+'admin/get-added-questions/'+video_id,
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
            if (data.questions.length > 0) 
            {
              $('#save-final-video').prop("disabled",false);
            }
            else
            {
              $('#save-final-video').prop("disabled",true);
            }

            // Group questions by question_timing instead of marker_id
            var questionsByTime = {};
            $.each(data.questions, function(key, value) {
                if (!questionsByTime[value.question_timing]) {
                    questionsByTime[value.question_timing] = [];
                }
                questionsByTime[value.question_timing].push(value);
            });

            $.each(questionsByTime, function(questionTime, questions) {
                $("#added-question").append('<div class="marker-questions" data-marker-time="'+questionTime+'"><h4>Questions at '+questionTime+'</h4></div>');

                $.each(questions, function(key, value) {
                    var question_number = key+1;
                    var decoded = $('<div />').html(value['question']).text();
                    var parsed_html = $.parseHTML( decoded );
                    $('.marker-questions[data-marker-time="'+questionTime+'"]').append('<h5 class="question_heading" id='+value['id']+' data-id='+question_number+'>Question # '+question_number+' <span class="delete-question" style="font-size: 14px;color:blue;" data-id="'+value['id']+'"><i class="fa fa-trash-o" style="font-size:22px;color:red"></i></span></h5><span id="span'+value['id']+'"></span>');
                    $('#span'+value['id']).append(parsed_html);

                    // Only render marker for the first question at this timestamp
                    if (key === 0) {
                        renderMarkers(key, value);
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
    // player.seekTo(start_time);
    // player.pauseVideo();
    if(current_page == 'add-question')
    {
      setIONrangeSlider(0,end_time);
    }
  }
  else
  {
    video_duration = player.getDuration();
    if(current_page == 'add-question')
    {
      setIONrangeSlider(0,video_duration);
    } 
  }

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
        $('#question-number-span').text('');
        $('#question').val('');
        $('#add-answer-div textarea').val('');
        $('input[name="answerRadios"]').prop('checked', false);
        if(current_page != 'show')
        {
          renderQuestionView();
          $('.answer-check img').addClass('d-none');
        }
      }
}  

var fromOld = 0;
var toOld = video_duration;
var slider;
function setIONrangeSlider(start_time,end_time)
{ 
  
  var slider = document.getElementById('range');
  no_slider = noUiSlider.create(slider, {
    start: [ start_time, end_time ], // Handle start position
    step: 1, // Slider moves in increments of '1'
    margin: 3, // Handles must be more than '3' apart
    connect: true, // Display a colored bar between the handles
    behaviour: 'tap-drag', // Move handle on tap, bar is draggable
    range: { // Slider can select '0' to 'duration'
      'min': 0,
      'max': video_duration
    }
  });


  var readValue;
  var slider_one = '';
  var slider_two = '';
  // When the slider value changes, update the input and span
  slider.noUiSlider.on('update', function( values, handle ) 
  {
    if ( handle ) {
      readValue = values[handle] | 0;
      slider_two = readValue ;
      if (slider_two < video_duration )
      {
        $('#add-cut').prop('disabled',false);
      }
      else if(slider_two == video_duration && slider_one == 0)
      {
        $('#add-cut').prop('disabled',true);
      }
     $('#video-end-time').val(toHHMMSS(values[handle]));

      if(toOld != readValue){
        toOld = readValue;
      }

    } else {
      readValue = values[handle] | 0;

      slider_one = readValue ;

      if (slider_one > 0 )
      {
        $('#add-cut').prop('disabled',false);
      }
      else if(slider_one == 0 && slider_two == video_duration)
      {
        $('#add-cut').prop('disabled',true);
      }
      
       $('#video-start-time').val(toHHMMSS(values[handle]));

      if(fromOld != readValue){
        fromOld = readValue;
      }
    }
  });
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
  if($.inArray(updated_timer, question_timing_array) > -1)
  {
    player.pauseVideo();
    // Use the new function to render ALL questions at this timestamp
    if(count == 0 && typeof renderQuestionsAtTimestamp === 'function')
    {
      renderQuestionsAtTimestamp(updated_timer);
    }
    count++;
  }

  // Update current time text display.
  if(start_time && end_time)
  {
    // $('#question-current-time').val( Math.round(Number(player.getCurrentTime()) - Number(start_time)));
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

    $(window).on("load", function() 

      {

        if(player == undefined)

        {

          onYouTubeIframeAPIReady();

        }

    });



    

// Progress bar
$('#progress-bar').on('mouseup touchend', function (e) 
{
  $("input[name='answers_id_array[]']").val('');
  $('#question-id').val('');
  $('#question-number-span').text('');
  $('#question').val('');
  $('#add-answer-div textarea').val('');
  $('input[name="answerRadios"]').prop('checked', false);
  if(current_page != 'show')
  {
    renderQuestionView();
    $('.answer-check img').addClass('d-none');
  }
 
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
    // Calculate the new time for the video.
    // new time in seconds = total duration in seconds * ( value of range input / 100 )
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
  $('#question-number-span').text('');
  $('#question').val('');
  $('#add-answer-div textarea').val('');
  $('input[name="answerRadios"]').prop('checked', false);
  if(current_page != 'show')
  {
    renderQuestionView();
    $('.answer-check img').addClass('d-none');
  }

  // Clear question modules when video resumes
  if(typeof window.clearQuestionModules === 'function') {
    window.clearQuestionModules();
  }

  if(start_time && end_time)
  {
    // player.seekTo(start_time);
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
  $('#question-number-span').text('');
  $('#question').val('');
  $('#add-answer-div textarea').val('');
  $('input[name="answerRadios"]').prop('checked', false);
  if(current_page != 'show')
  {
    renderQuestionView();
    $('.answer-check img').addClass('d-none');
  }

  // Clear question modules when video continues
  if(typeof window.clearQuestionModules === 'function') {
    window.clearQuestionModules();
  }

  if(start_time && end_time)
  {
    // player.seekTo(start_time);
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
