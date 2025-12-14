document.addEventListener('DOMContentLoaded', () => {
  const gallery = document.getElementById('galeri');
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightboxImg');
  const closeBtn = document.getElementById('closeLightbox');

  if (!gallery || !lightbox || !lightboxImg || !closeBtn) {
    return;
  }

  const hideLightbox = () => {
    lightbox.classList.add('hidden');
    lightboxImg.src = '';
  };

  gallery.querySelectorAll('img').forEach((img) => {
    img.addEventListener('click', () => {
      lightboxImg.src = img.src;
      lightbox.classList.remove('hidden');
    });
  });

  closeBtn.addEventListener('click', hideLightbox);

  lightbox.addEventListener('click', (event) => {
    if (event.target === lightbox) {
      hideLightbox();
    }
  });
});

