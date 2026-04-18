$(document).ready(function () {
// Add up icon for collapse element which is open by default
$(".collapse.show").each(function () {
    $(this).prev(".card-header").find(".toggler").addClass("fa-angle-up").removeClass("fa-angle-down");
});
// Toggle down icon on show hide of collapse element
$(".collapse").on('show.bs.collapse', function () {
    $(this).prev(".card-header").find(".toggler").removeClass("fa-angle-down").addClass("fa-angle-up");
}).on('hide.bs.collapse', function () {
    $(this).prev(".card-header").find(".toggler").removeClass("fa-angle-up").addClass("fa-angle-down");
});
});

$(document).ready(function () {
  $('.banners_slider').slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    centerMode: false,
    dots: true,
    arrows: false,
    autoplay: false,
    variableWidth: false,
    autoplaySpeed: 2000,
  });

  $('.testimonial_sliders').slick({
    infinite: false,
    slidesToShow: 1,
    slidesToScroll: 1,
    centerMode: false,
    dots: false,
    arrows: false,
    autoplay: true,
    variableWidth: true,
    autoplaySpeed: 2000,
  });

  $('.sort_dropdown').click(function () {
    $(this).toggleClass('transform_1, transform_2')
  })

  $(".sort_dropdown").focusout(function () {
    $(this).removeClass("transform_2");
    $(this).addClass("transform_1");
  });

  

  // player controls

  const player = document.querySelector(".player");
  if(player) {
  const video = player.querySelector(".viewer");
  const progress = player.querySelector(".progress");
  const progressBar = player.querySelector(".progress__filled");
  const toggle = player.querySelector(".toggle");
  const ranges = player.querySelectorAll(".player__slider");

  let timeLapse = video.duration;
  let timeLapse1 = parseFloat(timeLapse).toFixed(2);
  // document.getElementById('timeLapse').innerHTML = timeLapse1;
  // document.getElementById('videoDuration').innerHTML = timeLapse1;


  function togglePlay() {
    const method = video.paused ? "play" : "pause";
    // video[method]();
  }
  function updateButton() {
    const icon = this.paused ? '<img src="img/Buttons-vid-Play.svg">' : '<img src="img/Buttons-Pause.svg">';
    toggle.innerHTML = icon;
  }

  function stopVideo() {
    video.pause();
    video.currentTime = 0;
  }
  function skip() {
    video.currentTime += parseFloat(this.dataset.skip);
  }
  function handleRangeUpdate() {
    video[this.name] = this.value;
  }
  function handleProgress() {
    const percent = (video.currentTime / video.duration) * 100;
    progressBar.style.flexBasis = `${percent}%`;
  }
  function scrub(e) {
    const scrubTime = (e.offsetX / progress.offsetWidth) * video.duration;
    video.currentTime = scrubTime;
  }

  function currentTime() {

    let currentTime = parseFloat(video.currentTime).toFixed(2);
    document.getElementById('timeLapse').innerHTML = currentTime;
  }

  video.addEventListener("click", togglePlay);
  video.addEventListener("play", updateButton);
  video.addEventListener("pause", updateButton);
  video.addEventListener("timeupdate", handleProgress);
  video.addEventListener("timeupdate", currentTime);
  toggle.addEventListener("click", togglePlay);
  ranges.forEach((range) => range.addEventListener("change", handleRangeUpdate));
  ranges.forEach((range) => range.addEventListener("mousemove", handleRangeUpdate));
  let mousedown = false;
  progress.addEventListener("click", scrub);
  }

  // player controls end

});



var $video1 = $('#video-placeholder').contents().find('#player');
console.log($video1);
var video1 = $video1.get(0);

if ($video1.length > 0 && video1) {
    // this function for adding text layer after getting data
    video1.addEventListener('timeupdate', function () {
        var checkFlag = this.currentTime;

        if (checkFlag > 3 && checkFlag < 3.1) {
            var flexBasis = parseInt($('.progress__filled').css('flexBasis'));

            $('.timedQuestion').css({ "left": flexBasis - 2 + '%' });
            var popoverData = parseFloat(checkFlag).toFixed(2);
            $('.timedQuestion').attr('data-content', popoverData);
            // $('.timedQuestion').popover('show');
        }
    });
}
