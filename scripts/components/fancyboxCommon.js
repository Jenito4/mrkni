export {
  initFancyboxOnGallery,
}

function initFancyboxOnGallery()
{
  const grids = document.querySelectorAll('.blocks-gallery-grid');

  if (grids.length > 0) {
    grids.forEach((grid) => {
      const randomGalleryId = Math.floor(Math.random() * 10000000);
      const images = grid.querySelectorAll('.blocks-gallery-item img');

      images.forEach((img) => {
        const parent = img.parentElement;

        if (parent.tagName == 'A') {
          parent.setAttribute('data-fslightbox', randomGalleryId.toString())
        }
      });
    });

    refreshFsLightbox();
  }
}
