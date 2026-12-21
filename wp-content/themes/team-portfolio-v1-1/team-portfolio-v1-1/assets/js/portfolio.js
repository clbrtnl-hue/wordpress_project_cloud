document.addEventListener('DOMContentLoaded', () => {

  const site = document.querySelector('.tp-site');
  if (!site) return;


  // ==========================================
  // 01. MOBILE NAVIGATION
  // ==========================================

  const menuButton = site.querySelector('.tp-menu-toggle');
  const nav = site.querySelector('.tp-nav');

  if (menuButton && nav) {

    menuButton.addEventListener('click', () => {

      const open = nav.classList.toggle('is-open');

      menuButton.setAttribute('aria-expanded', String(open));

      menuButton.setAttribute(
        'aria-label',
        open ? 'Close navigation' : 'Open navigation'
      );

    });

    nav.querySelectorAll('a').forEach(link => {

      link.addEventListener('click', () => {

        nav.classList.remove('is-open');
        menuButton.setAttribute('aria-expanded', 'false');

      });

    });

  }


  // ==========================================
  // 02. LIGHT / DARK THEME
  // ==========================================

  const themeButton = site.querySelector('.tp-theme-toggle');
  // Default light mode for group and Keziyah; other members start dark.

if ((site.classList.contains('tp-group') || site.classList.contains('tp-person-keziyah'))) {

    site.classList.add('is-light');

    if (themeButton) {

        themeButton.textContent = '☾';

        themeButton.setAttribute(
            'aria-label',
            'Switch to dark theme'
        );

    }

}

  if (themeButton) {

    themeButton.addEventListener('click', () => {

      const light = site.classList.toggle('is-light');

      themeButton.textContent = light ? '☾' : '☼';

      themeButton.setAttribute(
        'aria-label',
        light ? 'Switch to dark theme' : 'Switch to light theme'
      );

    });

  }


  // ==========================================
  // 03. REVEAL ANIMATION
  // ==========================================

  const revealItems = site.querySelectorAll(
    '.tp-section-head, .tp-member-card, .tp-skill-card, .tp-project-card, .tp-timeline-item, .tp-education-card, .tp-achievement-card'
  );

  revealItems.forEach(item => {

    if (!item.closest('.tp-carousel-track')) {

      item.classList.add('tp-reveal');

    }

  });

  if ('IntersectionObserver' in window) {

    const observer = new IntersectionObserver(entries => {

      entries.forEach(entry => {

        if (entry.isIntersecting) {

          entry.target.classList.add('is-in-view');
          observer.unobserve(entry.target);

        }

      });

    }, { threshold: 0.12 });

    revealItems.forEach(item => observer.observe(item));

  } else {

    revealItems.forEach(item => {

      item.classList.add('is-in-view');

    });

  }


  // ==========================================
  // 04. AUTOMATIC PROJECT CAROUSEL
  // ==========================================

  site.querySelectorAll('.tp-project-carousel').forEach(carousel => {

    const track = carousel.querySelector('.tp-carousel-track');

    if (!track) return;

    const cards = Array.from(
      track.querySelectorAll('.tp-project-card')
    );

    const controls = carousel.querySelector('.tp-carousel-controls');
    const dots = carousel.querySelector('.tp-carousel-dots');

    const prev = carousel.querySelector('[data-carousel-prev]');
    const next = carousel.querySelector('[data-carousel-next]');
    const toggle = carousel.querySelector('[data-carousel-toggle]');

    if (!cards.length) return;

    const reducedMotion = window.matchMedia(
      '(prefers-reduced-motion: reduce)'
    );

    let positions = [];
    let active = 0;
    let timer = null;
    let paused = reducedMotion.matches;


    // Update active navigation dot

    function update() {

      if (!positions.length) return;

      active = positions.reduce((best, position, index) => {

        return Math.abs(position - track.scrollLeft) <
          Math.abs(positions[best] - track.scrollLeft)
          ? index
          : best;

      }, 0);

      if (dots) {

        Array.from(dots.children).forEach((dot, index) => {

          dot.setAttribute(
            'aria-current',
            String(index === active)
          );

        });

      }

    }


    // Move to a specific project

    function go(index) {

      if (!positions.length) return;

      const target =
        (index + positions.length) % positions.length;

      track.scrollTo({

        left: positions[target],

        behavior: reducedMotion.matches
          ? 'auto'
          : 'smooth'

      });

    }


    // Stop automatic sliding

    function stopAutoPlay() {

      if (timer !== null) {

        clearInterval(timer);
        timer = null;

      }

    }


    // Automatically slide every 3 seconds

    function startAutoPlay() {

      stopAutoPlay();

      if (paused || positions.length < 2) return;

      timer = setInterval(() => {

        // Do not slide while reading project details

        if (
          document.hidden ||
          site.querySelector('.tp-modal.is-open')
        ) {

          return;

        }

        update();

        go(active + 1);

      }, 2000);

    }


    // Calculate carousel positions

    function refresh() {

      const max = Math.max(
        0,
        track.scrollWidth - track.clientWidth
      );

      const first = cards[0].getBoundingClientRect().left;

      const nextPositions = cards.map(card => {

        return Math.min(
          max,
          Math.max(
            0,
            card.getBoundingClientRect().left - first
          )
        );

      });

      positions = nextPositions.filter((position, index) => {

        return index === 0 ||
          position - nextPositions[index - 1] > 2;

      });


      // Generate navigation dots

      if (dots) {

        dots.replaceChildren();

        positions.forEach((position, index) => {

          const dot = document.createElement('button');

          dot.type = 'button';
          dot.className = 'tp-carousel-dot';

          dot.setAttribute(
            'aria-label',
            'Show project position ' + (index + 1)
          );

          dot.setAttribute('aria-controls', track.id);

          dot.addEventListener('click', () => {

            go(index);
            startAutoPlay();

          });

          dots.appendChild(dot);

        });

      }

      if (controls) {

        controls.hidden = positions.length < 2;

      }

      update();
      startAutoPlay();

    }


    // Previous button

    if (prev) {

      prev.addEventListener('click', () => {

        go(active - 1);
        startAutoPlay();

      });

    }


    // Next button

    if (next) {

      next.addEventListener('click', () => {

        go(active + 1);
        startAutoPlay();

      });

    }


    // Pause and play button

    function syncToggle() {

      if (!toggle) return;

      toggle.textContent = paused ? '▶' : 'Ⅱ';

      toggle.setAttribute(
        'aria-label',
        paused ? 'Play automatic sliding' : 'Pause automatic sliding'
      );

      toggle.setAttribute(
        'aria-pressed',
        String(paused)
      );

    }

    if (toggle) {

      toggle.addEventListener('click', () => {

        paused = !paused;

        syncToggle();
        startAutoPlay();

      });

    }


    // Update position when manually scrolling

    track.addEventListener('scroll', update, {

      passive: true

    });


    // Keyboard navigation

    track.addEventListener('keydown', event => {

      if (
        event.target !== track ||
        !['ArrowLeft', 'ArrowRight'].includes(event.key)
      ) return;

      event.preventDefault();

      go(
        active + (event.key === 'ArrowRight' ? 1 : -1)
      );

      startAutoPlay();

    });


    // Hide broken project images

    carousel.querySelectorAll('.tp-project-cover img').forEach(img => {

      const hideBroken = () => {

        img.hidden = true;

      };

      img.addEventListener('error', hideBroken);

      if (img.complete && !img.naturalWidth) {

        hideBroken();

      }

    });


    // Refresh when browser tab becomes active

    document.addEventListener(
      'visibilitychange',
      startAutoPlay
    );


    // Responsive carousel

    if ('ResizeObserver' in window) {

      new ResizeObserver(refresh).observe(track);

    } else {

      window.addEventListener('resize', refresh);

    }


    // Start automatically when page loads

    syncToggle();
    refresh();

    window.addEventListener('load', refresh);

  });


  // ==========================================
  // 05. BACK TO TOP BUTTON
  // ==========================================

  const backTop = site.querySelector('.tp-back-top');

  if (backTop) {

    const updateTop = () => {

      backTop.classList.toggle(
        'is-visible',
        window.scrollY > 500
      );

    };

    window.addEventListener('scroll', updateTop, {

      passive: true

    });

    updateTop();

    backTop.addEventListener('click', () => {

      window.scrollTo({

        top: 0,
        behavior: 'smooth'

      });

    });

  }


  // ==========================================
  // 06. PROJECT CATEGORY FILTERS
  // ==========================================

  const filterButtons = site.querySelectorAll('[data-filter]');

  const projectCards = site.querySelectorAll(
    '.tp-person-projects [data-category]'
  );

  filterButtons.forEach(button => {

    button.addEventListener('click', () => {

      filterButtons.forEach(item => {

        item.classList.toggle(
          'is-active',
          item === button
        );

      });

      const selected = button.dataset.filter;

      projectCards.forEach(card => {

        const category = (
          card.dataset.category || ''
        ).toLowerCase();

        const show =
          selected === 'all' ||

          (
            selected === 'web-development' &&
            category.includes('web')
          ) ||

          (
            selected === 'school-projects' &&
            category.includes('school')
          ) ||

          (
            selected === 'other' &&
            !category.includes('web') &&
            !category.includes('school')
          );

        card.hidden = !show;

      });

    });

  });


  // ==========================================
  // 07. PROJECT DETAILS MODAL
  // ==========================================

  const openModal = modal => {

    if (!modal) return;

    modal.classList.add('is-open');

    modal.setAttribute('aria-hidden', 'false');

    document.body.style.overflow = 'hidden';

    const close = modal.querySelector('.tp-modal-close');

    if (close) close.focus();

  };


  const closeModal = modal => {

    if (!modal) return;

    modal.classList.remove('is-open');

    modal.setAttribute('aria-hidden', 'true');

    document.body.style.overflow = '';

  };


  site.querySelectorAll('[data-modal]').forEach(button => {

    button.addEventListener('click', () => {

      openModal(
        site.querySelector('#' + button.dataset.modal)
      );

    });

  });


  site.querySelectorAll('[data-close-modal]').forEach(button => {

    button.addEventListener('click', () => {

      closeModal(button.closest('.tp-modal'));

    });

  });


  site.querySelectorAll('.tp-inline-detail').forEach(button => {

    button.addEventListener('click', () => {

      const modal = site.querySelector('#detail-modal');

      if (modal) {

        const content = modal.querySelector(
          '.tp-modal-dynamic'
        );

        if (content) {

          content.textContent =
            button.dataset.detail ||
            'Project details will be added soon.';

        }

        openModal(modal);

      }

    });

  });


  document.addEventListener('keydown', event => {

    if (event.key === 'Escape') {

      site.querySelectorAll('.tp-modal.is-open')
        .forEach(closeModal);

    }

  });


  // ==========================================
  // 08. CONTACT FORM
  // ==========================================

  site.querySelectorAll('[data-contact-form]').forEach(form => {

    form.addEventListener('submit', event => {

      event.preventDefault();

      const recipient = form.dataset.recipient || '';

      const note = form.querySelector('.tp-form-note');

      if (!recipient || recipient.includes('example.com')) {

        if (note) {

          note.textContent =
            'Please add a real recipient email address in the portfolio settings before using this form.';

        }

        return;

      }

      const data = new FormData(form);

      const subject = encodeURIComponent(
        data.get('subject')
      );

      const body = encodeURIComponent(

        'Name: ' + data.get('name') +

        '\nEmail: ' + data.get('email') +

        '\n\n' + data.get('message')

      );

      window.location.href =
        'mailto:' + recipient +
        '?subject=' + subject +
        '&body=' + body;

      if (note) {

        note.textContent =
          'Your email app should open with the message prepared.';

      }

    });

  });

});