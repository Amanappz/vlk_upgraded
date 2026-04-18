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
video_acc_duration,
count = 0; 
pre_count = 0;
var question_timing_array = [];
var question_timing_array_sorted = [];
var question_id_array = [];
var questions_in_seconds = [];
var rewatch_time;
var video_played = 0;
var current_question_time;
var maxValue = '';
var minValue = '';

function renderMarkers(key,value)
{
  $('.timedQuestion').popover('hide');
  question_id_array.push(value['id']);
  question_timing_array.push(value['question_timing']);
  question_timing_array_sorted.push(value['question_timing']);
  var after_spilit = value['question_timing'].split(':');
  var show_question_time =  after_spilit[1]+':'+after_spilit[2]// split it at the colons
  var after_divide_duration = value['video_duration']/95.5;
  var seconds = (+after_spilit[0]) * 60 * 60 + (+after_spilit[1]) * 60 + (+after_spilit[2]);
  questions_in_seconds.push(seconds);

  $('#markers').append('<a class="timedQuestion" data-container="body" data-toggle="popover" data-placement="bottom" data-content='+show_question_time+' style="left: '+(seconds/after_divide_duration)+'%"> </a>');
  $('.timedQuestion').popover('show');
}

function renderQuestionView()
{
  $('#add-question-div').hide();
  $('#add-answer-div').hide();
  $('#save-question-btn-div').hide();
}

function renderAddedQuestions(video_id)
{
      return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: base_path+'get-added-questions/'+video_id,
      type: "GET",
      data:
      {
        content_id : $('#my-content-id').val()
      },
      success:function(data)
      {
          console.log("data.questions:", data.questions);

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

            var questionsByMarker = {};
            $.each(data.questions, function(key, value) {
                if (!questionsByMarker[value.marker_id]) {
                    questionsByMarker[value.marker_id] = [];
                }
                questionsByMarker[value.marker_id].push(value);
            });

            console.log("questionsByMarker:", questionsByMarker);

            $.each(questionsByMarker, function(markerId, questions) {
                console.log("Processing markerId:", markerId);
                var markerTime = questions[0].question_timing;
                $("#added-question").append('<div class="marker-questions" data-marker-id="'+markerId+'" data-marker-time="'+markerTime+'"><h4>Questions at '+markerTime+'</h4></div>');
                
                $.each(questions, function(key, value) {
                    var question_number = key+1;
                    var decoded = $('<div />').html(value['question']).text();
                    var parsed_html = $.parseHTML( decoded );
                    $('.marker-questions[data-marker-id="'+markerId+'"]').append('<h5 class="question_heading" id='+value['id']+' data-id='+question_number+'>Question # '+question_number+' <span class="delete-question" style="font-size: 14px;color:blue;" data-id="'+value['id']+'"><i class="fa fa-trash-o" style="font-size:22px;color:red"></i></span></h5><span id="span'+value['id']+'"></span>');
                    $('#span'+value['id']).append(parsed_html);
                    renderMarkers(key,value);
                });

                // This button is added to allow adding more questions to the same marker
                $('.marker-questions[data-marker-id="'+markerId+'"]').append('<button class="btn btn-sm btn-secondary add-another-question-btn">Add another question to this marker</button>');
                console.log("Button added for markerId:", markerId);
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
    video_acc_duration = end_time;
    $('#progress-bar')
      .attr('min', 0)
      .attr('max',total_time);
    // player.seekTo(start_time);
    // player.pauseVideo();
    if(current_page == 'add-question')
    {
      var assign_to_class_obj = $.parseJSON(assign_to_class);
      // console.log(assign_to_class_obj.length);
      if(assign_to_class_obj.length <= 0){
        setIONrangeSlider(0,end_time);
        minValue = Math.min.apply(null, questions_in_seconds);
        maxValue = Math.max.apply(null, questions_in_seconds);

      }
    }
  }
  else
  {
    video_duration = player.getDuration();
    video_acc_duration = player.getDuration();
    if(current_page == 'add-question')
    {
       if(assign_to_class_obj.length <= 0){
       setIONrangeSlider(0,video_duration);
        minValue = Math.min.apply(null, questions_in_seconds);
        maxValue = Math.max.apply(null, questions_in_seconds);

      }
      // setIONrangeSlider(0,video_duration);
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
        if(video_played == 0)
        {
         createOrUpdateVideoStats(video_id);
        }
        rewatch_time = player.getCurrentTime();
        video_current_status = event.data;  
        $('#play').hide();
        $('#pause').show();
        count = 0;
        pre_count = 0;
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
        if(current_page != 'show' && current_page != 'present')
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

      if(slider_two <= maxValue && current_page == 'add-question')
      {
        if (window.confirm('You cannot cut/crop this video more then this.'))
        {
         no_slider.set([0,video_duration]);
         $('#video-end-time').val(toHHMMSS(video_duration));
        }
        else
        {
          no_slider.set([0,video_duration]);
          $('#video-end-time').val(toHHMMSS(video_duration));
        }
      
      }
      else
      {
        $('#video-end-time').val(toHHMMSS(values[handle]));
      }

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

      if(slider_one > 0 && slider_one >= minValue && current_page == 'add-question')
      {
        // console.log(slider_one);
        if (window.confirm('You cannot cut/crop this video more then this.'))
        {
         no_slider.set([0,video_duration]);
         $('#video-start-time').val(toHHMMSS(0));
        }
        else{
           no_slider.set([0,video_duration]);
          $('#video-start-time').val(toHHMMSS(0));
        }

      }
      else
      {
        $('#video-start-time').val(toHHMMSS(values[handle]));
      }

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
    $('#video-watched-time').val(Math.round(Number(player.getCurrentTime()) - Number(start_time)));
  }
  else
  {
    video_current_time = player.getCurrentTime();  
    $('#video-watched-time').val(player.getCurrentTime()); 
  }

  time = Math.round(video_current_time);
  var minutes = Math.floor(time / 60);
  var updated_mintue = minutes > 0 ? (minutes < 10 ? "0" + minutes : minutes) : "00";
  seconds = time - minutes * 60;
  seconds = seconds < 10 ? '0' + seconds : seconds;
  var updated_timer = "00:" + updated_mintue +':'+ seconds;
  if($.inArray(updated_timer, question_timing_array) > -1)
  {
    // player.pauseVideo();
    var question_timing_index =  question_timing_array.indexOf(updated_timer);
    var question_id  = question_id_array[question_timing_index];
    var question_number  = (question_timing_array_sorted.sort((a,b) => a.localeCompare(b))).indexOf(updated_timer) + 1;
    // if(count == 0)
    // {
    //   renderQuestionAnswer(question_id,question_number);
    // }
    // count++;
    if(current_page == 'present')
    {
      if(pre_count == 0)
      {
        renderConfirmationDiv(question_id,question_number,time);
      }
    }
    else
    {
      player.pauseVideo();
      if(count == 0)
      {
        renderQuestionAnswer(question_id,question_number);
      }
      count++;
    }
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
    // console.log(player.getCurrentTime());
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
  if(current_page != 'show' && current_page != 'present')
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
  if(current_page != 'show' && current_page != 'present')
  {
    renderQuestionView();
    $('.answer-check img').addClass('d-none');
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
  if(current_page != 'show' && current_page != 'present')
  {
    renderQuestionView();
    $('.answer-check img').addClass('d-none');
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
  // console.log(time);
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

function createOrUpdateVideoStats(video_id)
{
  return $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    url: base_path+'video-stats',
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
  $("#video-question-div").empty();
  $("#video-answer-div").empty();
  $("#save-question-btn-div").empty();
  $('#confirmation-div').append('<div class="row mt-0 mt-md-5"><div class="col-md-8 font-weight-bold" >Click here to answer a question.</div><div class="col-md-4 text-right"><button type="button" class="btn-custom add_continue glowing-button  py-2" id="sure-btn" data-id='+question_id+' data-number='+question_number+' data-question-time='+time+'>Sure</button></div></div>');
}

$(document).on('click','#sure-btn' ,function () 
{
  pre_count++;
  $('#confirmation-div').empty();
  player.pauseVideo();
  var id = $(this).attr('data-id');
  var number = $(this).attr('data-number');
  current_question_time = $(this).attr('data-question-time');
  renderQuestionAnswer(id,number);
});

$(document).on('click', '.add-new-question-module-btn', function() {
    var markerTime = $(this).closest('.marker-questions').data('marker-time');
    question_time = markerTime;
    alert('Adding new question at '+question_time);

    $('#question-id').val('');
    $('#question-number-span').text('');
    $('#question').val('');
    $('#add-answer-div textarea').val('');
    $('input[name="answerRadios"]').prop('checked', false);
    $('.answer-check img').addClass('d-none');
    $('#add-question-div').show();
    $('#add-answer-div').show();
    renderQuestionView();
    $('#save-question-btn-div').show();
});
