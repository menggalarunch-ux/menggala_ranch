document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initRatings();
  initReviewCarousel();
  initReviewStars();
  initContactForm();
  initSmoothScroll();
  initRevealObserver();
});

function initNavbar() {
  const navbar = document.getElementById('navbar');
  const mobileBtn = document.getElementById('mobileBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  const heroOverlay = document.getElementById('heroOverlay');
  const iconHamburger = document.getElementById('iconHamburger');
  const iconClose = document.getElementById('iconClose');

  if (!navbar) {
    return;
  }

  const logo = navbar.querySelector('img');
  const links = navbar.querySelectorAll('ul li a');
  const bars = mobileBtn ? mobileBtn.querySelectorAll('span') : [];

  const applyScrolledState = () => {
    navbar.classList.add('bg-white', 'shadow-md', 'border-b', 'border-gray-200');
    navbar.classList.remove('bg-transparent');
    
    // Remove white filter from logo to show original colors
    const logo = document.getElementById('navbarLogo');
    if (logo) {
      logo.classList.remove('brightness-0', 'invert');
    }

    links.forEach((link) => {
      link.classList.add('text-gray-700', 'hover:text-emerald-600', 'after:bg-emerald-600');
      link.classList.remove('text-white', 'hover:text-emerald-300', 'after:bg-emerald-300');
    });

    bars.forEach((bar) => {
      bar.classList.add('bg-gray-800');
      bar.classList.remove('bg-white');
    });

    // Update hamburger icon color for mobile
    const mobileBtn = document.getElementById('mobileBtn');
    const iconHamburger = document.getElementById('iconHamburger');
    const iconClose = document.getElementById('iconClose');
    if (mobileBtn && iconHamburger && iconClose) {
      iconHamburger.classList.remove('text-white');
      iconHamburger.classList.add('text-gray-800');
      iconClose.classList.remove('text-white');
      iconClose.classList.add('text-gray-800');
    }
  };

  const applyDefaultState = () => {
    navbar.classList.remove('bg-white', 'shadow-md', 'border-b', 'border-gray-200');
    navbar.classList.add('bg-transparent');
    
    // Add white filter to logo for visibility on transparent background
    const logo = document.getElementById('navbarLogo');
    if (logo) {
      logo.classList.add('brightness-0', 'invert');
    }

    links.forEach((link) => {
      link.classList.add('text-white', 'hover:text-emerald-300', 'after:bg-emerald-300');
      link.classList.remove('text-gray-700', 'hover:text-emerald-600', 'after:bg-emerald-600');
    });

    bars.forEach((bar) => {
      bar.classList.add('bg-white');
      bar.classList.remove('bg-gray-800');
    });

    // Update hamburger icon color for mobile
    const mobileBtn = document.getElementById('mobileBtn');
    const iconHamburger = document.getElementById('iconHamburger');
    const iconClose = document.getElementById('iconClose');
    if (mobileBtn && iconHamburger && iconClose) {
      iconHamburger.classList.remove('text-gray-800');
      iconHamburger.classList.add('text-white');
      iconClose.classList.remove('text-gray-800');
      iconClose.classList.add('text-white');
    }
  };

  const updateNavbarState = () => {
    if (window.scrollY > 50) {
      applyScrolledState();
    } else {
      applyDefaultState();
    }
  };

  window.addEventListener('scroll', updateNavbarState);
  updateNavbarState();

  const openMobileMenu = () => {
    if (!mobileMenu) {
      return;
    }
    mobileMenu.classList.remove('hidden', 'pointer-events-none', 'scale-95', 'opacity-0');
    mobileMenu.classList.add('opacity-100', 'scale-100', '-translate-x-1/2');
    iconHamburger?.classList.add('hidden');
    iconClose?.classList.remove('hidden');
    if (heroOverlay) {
      heroOverlay.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
      heroOverlay.classList.add('opacity-100');
    }
  };

  const closeMobileMenu = () => {
    if (!mobileMenu) {
      return;
    }
    mobileMenu.classList.add('pointer-events-none');
    mobileMenu.classList.remove('opacity-100', 'scale-100', '-translate-x-1/2');
    mobileMenu.classList.add('opacity-0', 'scale-95');
    setTimeout(() => {
      if (!mobileMenu.classList.contains('opacity-100')) {
        mobileMenu.classList.add('hidden');
      }
    }, 250);
    iconHamburger?.classList.remove('hidden');
    iconClose?.classList.add('hidden');
    if (heroOverlay) {
      heroOverlay.classList.add('opacity-0');
      heroOverlay.classList.remove('opacity-100');
      heroOverlay.classList.add('pointer-events-none');
      setTimeout(() => heroOverlay.classList.add('hidden'), 250);
    }
  };

  if (mobileBtn && mobileMenu) {
    mobileBtn.addEventListener('click', () => {
      const isOpen = mobileMenu.classList.contains('opacity-100');
      if (isOpen) {
        closeMobileMenu();
      } else {
        mobileMenu.classList.remove('hidden');
        requestAnimationFrame(openMobileMenu);
      }
    });
  }

  if (heroOverlay) {
    heroOverlay.addEventListener('click', closeMobileMenu);
  }
}

function initRatings() {
  const containers = document.querySelectorAll('[data-rating]');

  containers.forEach((container, index) => {
    const rating = parseFloat(container.dataset.rating || '0');
    const fullStars = Math.floor(rating);
    const halfStar = rating % 1 >= 0.5;
    const gradientId = `half-star-${index}`;

    container.innerHTML = '';

    for (let i = 0; i < fullStars; i++) {
      container.innerHTML += fullStarSvg();
    }

    if (halfStar) {
      container.innerHTML += halfStarSvg(gradientId);
    }

    const filled = halfStar ? fullStars + 1 : fullStars;
    for (let i = filled; i < 5; i++) {
      container.innerHTML += emptyStarSvg();
    }
  });
}

function initReviewCarousel() {
  const slider = document.querySelector('#reviewCarousel [data-slider]');
  const dots = Array.from(document.querySelectorAll('#reviewDots button'));

  if (!slider || dots.length === 0) {
    return;
  }

  const slides = Array.from(slider.children);
  let activeIndex = 0;

  const updateDots = (index) => {
    dots.forEach((dot, dotIndex) => {
      if (dotIndex === index) {
        dot.classList.remove('bg-gray-300', 'bg-emerald-300');
        dot.classList.add('bg-emerald-600');
      } else {
        dot.classList.remove('bg-emerald-600', 'bg-blue-600');
        dot.classList.add('bg-emerald-300');
      }
    });
  };

  const scrollToIndex = (index) => {
    const clampedIndex = Math.max(0, Math.min(slides.length - 1, index));
    const slide = slides[clampedIndex];

    if (!slide) {
      return;
    }

    const offset = slide.offsetLeft - (slider.clientWidth - slide.clientWidth) / 2;
    slider.scrollTo({ left: offset, behavior: 'smooth' });
    activeIndex = clampedIndex;
    updateDots(activeIndex);
  };

  const updateIndexFromScroll = () => {
    const center = slider.scrollLeft + slider.clientWidth / 2;
    let closest = 0;
    let minDistance = Number.POSITIVE_INFINITY;

    slides.forEach((slide, index) => {
      const slideCenter = slide.offsetLeft + slide.clientWidth / 2;
      const distance = Math.abs(slideCenter - center);
      if (distance < minDistance) {
        minDistance = distance;
        closest = index;
      }
    });

    if (closest !== activeIndex) {
      activeIndex = closest;
      updateDots(activeIndex);
    }
  };

  dots.forEach((dot, index) => dot.addEventListener('click', () => scrollToIndex(index)));
  slider.addEventListener('scroll', () => requestAnimationFrame(updateIndexFromScroll));

  if (slides.length > 1) {
    scrollToIndex(1);
  } else {
    updateDots(0);
  }

  setInterval(() => {
    const next = (activeIndex + 1) % slides.length;
    scrollToIndex(next);
  }, 4000);
}

function initReviewStars() {
  document.querySelectorAll('[data-stars]').forEach((el) => {
    const total = parseInt(el.dataset.stars || '0', 10);
    el.innerHTML = '';
    for (let i = 0; i < total; i++) {
      el.innerHTML += fullStarSvg();
    }
  });
}

function initContactForm() {
  const form = document.getElementById('contactForm');
  if (!form) {
    return;
  }

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    const name = form.querySelector('#c_name')?.value.trim() ?? '';
    const email = form.querySelector('#c_email')?.value.trim() ?? '';
    const message = form.querySelector('#c_message')?.value.trim() ?? '';

    const text = encodeURIComponent(
      `Halo Menggala Ranch,\n\nNama: ${name}\nEmail: ${email || '-'}\nPesan: ${message}\n\nTerima kasih.`
    );

    window.open(`https://wa.me/6281229444421?text=${text}`, '_blank');
  });
}

function initSmoothScroll() {
  const header = document.getElementById('navbar');
  const links = document.querySelectorAll('#navbar a[href^="#"]');

  links.forEach((link) => {
    link.addEventListener('click', (event) => {
      const selector = link.getAttribute('href');
      if (!selector || selector === '#') {
        return;
      }

      const target = document.querySelector(selector);
      if (!target) {
        return;
      }

      event.preventDefault();
      const offset = header ? header.offsetHeight : 0;
      const top = target.getBoundingClientRect().top + window.pageYOffset - offset - 6;
      window.scrollTo({ top, behavior: 'smooth' });
    });
  });
}

function initRevealObserver() {
  const revealables = document.querySelectorAll('[data-reveal]');
  if (revealables.length === 0 || !('IntersectionObserver' in window)) {
    return;
  }

  const observer = new IntersectionObserver(
    (entries, io) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
          // Jangan unobserve agar tetap terlihat saat scroll kembali
        } else {
          // Hanya hapus show saat benar-benar keluar dari viewport
          if (entry.boundingClientRect.top > window.innerHeight) {
            entry.target.classList.remove('show');
          }
        }
      });
    },
    { threshold: 0.1, rootMargin: '0px' }
  );

  revealables.forEach((el) => observer.observe(el));
}

function fullStarSvg() {
  return `
    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-4 h-4">
      <path d="M12 .587l3.668 7.431L24 9.753l-6 5.854L19.335 24 12 19.897 4.665 24 6 15.607 0 9.753l8.332-1.735z"/>
    </svg>
  `;
}

function halfStarSvg(id) {
  return `
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-4 h-4">
      <defs>
        <linearGradient id="${id}">
          <stop offset="50%" stop-color="currentColor"/>
          <stop offset="50%" stop-color="transparent"/>
        </linearGradient>
      </defs>
      <path fill="url(#${id})" stroke="currentColor" stroke-width="1" d="M12 .587l3.668 7.431L24 9.753l-6 5.854L19.335 24 12 19.897 4.665 24 6 15.607 0 9.753l8.332-1.735z"/>
    </svg>
  `;
}

function emptyStarSvg() {
  return `
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-4 h-4 opacity-40">
      <path stroke-width="2" d="M12 2l3.09 6.26L22 9.27l-5 4.88L18.18 22 12 18.56 5.82 22 7 14.15 2 9.27l6.91-1.01L12 2z"/>
    </svg>
  `;
}

