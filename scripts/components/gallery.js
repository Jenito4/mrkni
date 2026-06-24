export {
  initGallery,
}

function initGallery() {
  if (typeof fsLightboxInstances !== 'undefined' && typeof fsLightboxInstances['lightbox'] !== 'undefined') {
    fsLightboxInstances['lightbox'].props.onOpen = () => disableYoutube();
  }

  function disableYoutube()
  {
    $('.fslightbox-slide-btn-container-next, .fslightbox-slide-btn-container-previous').on('click', function () {
      stopVideos();
    });
  }

  /**
   * Stop all iframes or HTML5 <video>'s from playing
   */
  var stopVideos = function () {
    var videos = document.querySelectorAll('iframe, video');

    Array.prototype.forEach.call(videos, function (video) {
      if (video.tagName.toLowerCase() === 'video') {
        video.pause();
      } else {
        var src = video.src;
        video.src = src;
      }
    });
  };
}
