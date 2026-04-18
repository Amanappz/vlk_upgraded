var base_path = $('meta[name="base-url"]').attr('content');
var video_id = $('#video-id').val();
var start_time =  $('#video_start_time').val();
var end_time =  $('#video_end_time').val();
var no_slider;

var player,
time_update_interval = 0,
hours_display,
minutes_display,
seconds_display,
video_current_time,
video_current_status = 0,
video_duration,
count = 0; 
var question_timing_array = [];
var question_id_array = [];
var video_played = 0;

var tag = document.createElement('script');
tag.src = "https://www.youtube.com/iframe_api";
var firstScriptTag = document.getElementsByTagName('script')[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

function onYouTubeIframeAPIReady() 
{
    player = new YT.Player('video-placeholder', {
        width: 905,
        height: 520,
        videoId: $('#video-id').val(),
        playerVars: {
            color: 'white',
            iv_load_policy : 3,
            autoplay: 0, 
            controls: 0,
            annotations : 0, 
            related: 0,
            modestbranding: 0,
        },
        events: {
            onReady: initialize,
            onStateChange: onPlayerStateChange
        }
    });
}

function initialize()
{

  video_duration = player.getDuration();
  setMoreInfo();
  if(start_time && end_time)
  {
    setIONrangeSlider(start_time,end_time);
  }
  else
  {
    setIONrangeSlider(0,video_duration);
  }
  checkDomainAndStop();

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
        video_current_status = event.data;  
        $('#play').hide();
        $('#pause').show();
        count = 0;
      }
      else
      {
        video_current_time = player.getCurrentTime();  
        video_current_status = event.data;  
        $('#play').show();
        $('#pause').hide();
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

  var valueInput = document.getElementById('current-time'),
  valueSpan = document.getElementById('duration');
  var readValue;
  // When the slider value changes, update the input and span
  slider.noUiSlider.on('update', function( values, handle ) 
  {
    // console.log();
    if ( handle ) {
      readValue = values[handle] | 0;
    console.log(toHHMMSS(values[handle]));
      valueSpan.innerHTML = toHHMMSS(values[handle]);

      if(toOld != readValue){
        toOld = readValue;
      }

    } else {
      readValue = values[handle] | 0;
    console.log(toHHMMSS(values[handle]));
      
      valueInput.innerHTML = toHHMMSS(values[handle]);

      if(fromOld != readValue){
        fromOld = readValue;
        player.seekTo(readValue, true);
        player.pauseVideo();
        player.playVideo();
      }
    }
  });

  // When the input changes, set the slider value
  valueInput.addEventListener('change', function(){
    slider.noUiSlider.set([null, this.value]);
  });
}

/*
 Player Bar
 */
function updatePlayerBar()
{
  var curTime = player.getCurrentTime();

  var cutLeft = fromOld * 100 / video_duration;
  var cutRigth = (video_duration-toOld) * 100 / video_duration;

  var played = (curTime - fromOld) * 100 / video_duration;

  var toPlay = 100 -played -cutLeft -cutRigth;


  // document.getElementById("cut-left").style.width = cutLeft + "%";
  // document.getElementById("cut-right").style.width = cutRigth + "%";
  // document.getElementById("played").style.width = played + "%";
  // document.getElementById("toPlay").style.width = toPlay + "%";
}

/*
 Updates the playback quality
 */
function updatePlaybackQuality(quality)
{
  player.setPlaybackQuality(quality);
  waitForQuality(quality);
}


function waitForQuality(quality)
{

  if(player.getPlaybackQuality() != quality){
    setTimeout(function() { waitForQuality(quality); }, 1000)
  }
  else{
    // createQualityList(qualityLevels);
  }
}

function checkDomainAndStop()
{

  var curTime = player.getCurrentTime();
  // var result = toHHMMSS((toOld - fromOld).toString());
  // if(result != "NaN:NaN:NaN"){
  //   document.getElementById('finalDuration').innerHTML = result;
  // }
  if(curTime < fromOld){
    player.seekTo(fromOld, true);
  }
  if(curTime > toOld){
    player.seekTo(toOld, true);
    player.pauseVideo();
  }

  updatePlayerBar();

  // recursively call it.
  setTimeout(checkDomainAndStop, 100);
}

/*
 Setting more infos
 */
var waitForLevels;
var qualityLevels;

function setMoreInfo()
{
  waitForLevels = player.getAvailableQualityLevels();

  if(waitForLevels.length == 0){
    setTimeout(setMoreInfo, 1000);
  }
  else{
    qualityLevels = waitForLevels;
    //console.log(qualityLevels);
    // createQualityList(qualityLevels);
  }
}

/*
 converts String to hh:mm:ss or mm:ss
 */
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


// This function is called by initialize()
function updateTimerDisplay()
{
  video_current_time = player.getCurrentTime();

  // Update current time text display.
  // $('#current-time').text(formatTime( player.getCurrentTime() ));
  // $('#duration').text(formatTime( player.getDuration() ));
}


// This function is called by initialize()
function updateProgressBar()
{
  video_current_time = player.getCurrentTime();
  // console.log($('#progress-bar').val());
  $('#progress-bar').val((player.getCurrentTime() / player.getDuration()) * 100);
}

// Progress bar
$('#progress-bar').on('mouseup touchend', function (e) 
{
  video_current_time = player.getCurrentTime();
  // Calculate the new time for the video.
  // new time in seconds = total duration in seconds * ( value of range input / 100 )
  var newTime = player.getDuration() * (e.target.value / 100);


  // Skip video to new time.
  player.seekTo(newTime);

});

// Playback
$('#play').on('click', function () 
{
  player.playVideo();
});


$('#pause').on('click', function () {
  player.pauseVideo();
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