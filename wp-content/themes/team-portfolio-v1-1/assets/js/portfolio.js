document.addEventListener('DOMContentLoaded', () => {

    const site = document.querySelector('.tp-site');
    if (!site) return;

    // PROFILE IMAGE FALLBACK

    site.querySelectorAll('.tp-avatar.has-photo img').forEach(img => {
        const fallback = img.parentElement.querySelector('.tp-avatar-fallback');

        if (!fallback) return;

        const fail = () => {
            img.hidden = true;
            fallback.hidden = false;
        };

        img.addEventListener('error', fail);

        if (img.complete && !img.naturalWidth) fail();
    });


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
    // PORTFOLIO SWITCHER
    // ==========================================

    const portfolioMenu = site.querySelector('.pr-portfolio-menu');

    if (portfolioMenu) {

        document.addEventListener('click', event => {

            if (!portfolioMenu.contains(event.target)) {
                portfolioMenu.open = false;
            }

        });

        portfolioMenu.addEventListener('keydown', event => {

            if (event.key === 'Escape' && portfolioMenu.open) {

                event.preventDefault();

                portfolioMenu.open = false;

                portfolioMenu.querySelector('summary').focus();

            }

        });

    }


    // ==========================================
    // 02. LIGHT / DARK THEME
    // ==========================================

    const themeButton = site.querySelector('.tp-theme-toggle');

    // Default light mode for Group and Keziyah

    if (
        site.classList.contains('tp-group') ||
        site.classList.contains('tp-person-keziyah')
    ) {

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
                light
                    ? 'Switch to dark theme'
                    : 'Switch to light theme'
            );

        });

    }


    // ==========================================
    // 03. REPEATING SCROLL ANIMATIONS
    // ==========================================

    const motionPreference = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    const motionItems = Array.from(
        site.querySelectorAll([

            '.tp-section-head',
            '.tp-member-card',
            '.tp-skill-card',
            '.tp-timeline-item',

            '.tp-about-quote',
            '.tp-about-description p',
            '.tp-about-fact',
            '.tp-about-email',
            '.tp-about-portrait',
            '.tp-about-statement',
            '.tp-about-details',

            '.tp-banner-image',
            '.tp-banner-tagline',
            '.tp-hero-art',

            '.pr-edu-entry',
            '.pr-edu-column > h3',

            '.pr-chart-item',
            '.pr-skill-description',

            '.pr-gallery-item',

            '.tp-service-card',
            '.tp-interest-card',

            '.tp-switch-link',

            '.pr-contact-inner',
            '.tp-contact-panel'

        ].join(','))
    ).filter(item => !item.closest('.tp-carousel-track'));


    if (
        !motionPreference.matches &&
        'IntersectionObserver' in window
    ) {

        const observer = new IntersectionObserver(entries => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {

                    entry.target.classList.add(
                        'tp-motion-visible'
                    );

                } else {

                    entry.target.classList.remove(
                        'tp-motion-visible'
                    );

                }

            });

        }, {
            threshold: 0.08
        });


        motionItems.forEach(item => {

            const index = Array.from(
                item.parentElement.children
            ).indexOf(item);

            item.style.setProperty(
                '--motion-delay',
                `${Math.min(index, 4) * 65}ms`
            );

            observer.observe(item);

        });

    }


    // ==========================================
    // LOOPING TYPING ANIMATION
    // ==========================================

    if (!motionPreference.matches) {

        site.querySelectorAll('[data-type]').forEach(title => {

            const visual = title.querySelector('.tp-type-visual');

            if (!visual) return;

            const reserve = visual.cloneNode(true);

            reserve.className = 'tp-type-reserve';

            reserve.setAttribute('aria-hidden', 'true');

            title.prepend(reserve);


            const walker = document.createTreeWalker(
                visual,
                NodeFilter.SHOW_TEXT
            );

            const nodes = [];

            while (walker.nextNode()) {

                nodes.push({
                    node: walker.currentNode,
                    chars: Array.from(
                        walker.currentNode.nodeValue
                    )
                });

            }

            const full = nodes.reduce(
                (sum, entry) => sum + entry.chars.length,
                0
            );

            if (!full) return;

            let n = 0;
            let direction = 1;
            let timer;
            let paused = false;


            const toggle = document.createElement('button');

            toggle.type = 'button';

            toggle.className = 'tp-type-toggle';

            toggle.textContent = '';

            toggle.setAttribute('aria-label', 'Pause typing');

            const heading = title.closest('h1');

            if (heading) {
                heading.insertAdjacentElement('afterend', toggle);
            }


            function paint(count) {

                let remaining = count;

                nodes.forEach(entry => {

                    entry.node.nodeValue = entry.chars.slice(
                        0,
                        Math.max(0, remaining)
                    ).join('');

                    remaining -= entry.chars.length;

                });

            }


            function schedule(delay) {

                window.clearTimeout(timer);

                timer = window.setTimeout(tick, delay);

            }


            function tick() {

                if (paused || motionPreference.matches) {

                    paint(full);

                    title.classList.remove('is-typing');

                    return;

                }

                const rect = title.getBoundingClientRect();

                if (
                    document.hidden ||
                    rect.bottom < 0 ||
                    rect.top > window.innerHeight
                ) {

                    paint(full);

                    title.classList.remove('is-typing');

                    n = 0;
                    direction = 1;

                    schedule(500);

                    return;

                }

                title.classList.add('is-typing');

                n += direction;

                paint(n);


                // Pause after typing the complete text

                if (n >= full) {

                    direction = -1;

                    schedule(2600);

                } else if (n <= 0) {

                    direction = 1;

                    schedule(450);

                } else {

                    schedule(
                        direction === 1 ? 65 : 35
                    );

                }

            }


            toggle.addEventListener('click', () => {

                paused = !paused;

                toggle.textContent = paused
                    ? 'Resume typing'
                    : 'Pause typing';

                toggle.setAttribute(
                    'aria-label',
                    paused ? 'Resume typing' : 'Pause typing'
                );

                window.clearTimeout(timer);

                if (paused) {

                    paint(full);

                    title.classList.remove('is-typing');

                } else {

                    n = 0;
                    direction = 1;

                    paint(0);

                    schedule(150);

                }

            });


            motionPreference.addEventListener('change', () => {

                window.clearTimeout(timer);

                paint(full);

                title.classList.remove('is-typing');

                toggle.hidden = motionPreference.matches;

                if (!motionPreference.matches && !paused) {

                    n = 0;
                    direction = 1;

                    schedule(200);

                }

            });

            paint(0);

            schedule(180);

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


        // UPDATE ACTIVE DOT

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


        // MOVE CAROUSEL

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


        // STOP AUTOMATIC SLIDING

        function stopAutoPlay() {

            if (timer !== null) {

                clearInterval(timer);

                timer = null;

            }

        }


        // START AUTOMATIC SLIDING

        function startAutoPlay() {

            stopAutoPlay();

            if (paused || positions.length < 2) return;

            timer = setInterval(() => {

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


        // CALCULATE CAROUSEL POSITIONS

        function refresh() {

            const max = Math.max(
                0,
                track.scrollWidth - track.clientWidth
            );

            const first =
                cards[0].getBoundingClientRect().left;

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


            // GENERATE NAVIGATION DOTS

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

                    dot.setAttribute(
                        'aria-controls',
                        track.id
                    );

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


        // PREVIOUS BUTTON

        if (prev) {

            prev.addEventListener('click', () => {

                go(active - 1);

                startAutoPlay();

            });

        }


        // NEXT BUTTON

        if (next) {

            next.addEventListener('click', () => {

                go(active + 1);

                startAutoPlay();

            });

        }


        // PAUSE AND PLAY BUTTON

        function syncToggle() {

            if (!toggle) return;

            toggle.textContent = paused ? '▶' : 'Ⅱ';

            toggle.setAttribute(
                'aria-label',
                paused
                    ? 'Play automatic sliding'
                    : 'Pause automatic sliding'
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


        track.addEventListener('scroll', update, {
            passive: true
        });


        // KEYBOARD NAVIGATION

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


        // HIDE BROKEN PROJECT IMAGES

        carousel.querySelectorAll('.tp-project-cover img').forEach(img => {

            const hideBroken = () => {

                img.hidden = true;

            };

            img.addEventListener('error', hideBroken);

            if (img.complete && !img.naturalWidth) {

                hideBroken();

            }

        });


        document.addEventListener(
            'visibilitychange',
            startAutoPlay
        );


        // RESPONSIVE CAROUSEL

        if ('ResizeObserver' in window) {

            new ResizeObserver(refresh).observe(track);

        } else {

            window.addEventListener('resize', refresh);

        }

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

            closeModal(
                button.closest('.tp-modal')
            );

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
                        'Please add a real recipient email address.';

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

}); // END OF ORIGINAL DOMContentLoaded



// ==========================================
// 09. GALLERY LIGHTBOX
// ==========================================

document.addEventListener('DOMContentLoaded', () => {

    const galleryLinks = document.querySelectorAll(
        '.pr-gallery-item a'
    );

    if (!galleryLinks.length) return;


    // CREATE LIGHTBOX

    const lightbox = document.createElement('dialog');

    lightbox.className = 'tp-gallery-lightbox';

    lightbox.setAttribute(
        'aria-label',
        'Gallery photo preview'
    );

    lightbox.innerHTML = `

        <button type="button"
                class="tp-lightbox-close"
                aria-label="Close photo">

            &times;

        </button>

        <img class="tp-lightbox-image" alt="">

        <p class="tp-lightbox-caption"></p>

    `;

    document.body.appendChild(lightbox);


    const image = lightbox.querySelector(
        '.tp-lightbox-image'
    );

    const caption = lightbox.querySelector(
        '.tp-lightbox-caption'
    );

    const closeButton = lightbox.querySelector(
        '.tp-lightbox-close'
    );

    let previousLink = null;

    let previousOverflow = '';


    // OPEN PICTURE

    galleryLinks.forEach(link => {

        link.addEventListener('click', event => {

            event.preventDefault();

            previousLink = link;

            const thumbnail = link.querySelector('img');

            image.src = link.href;

            image.alt = thumbnail?.alt || 'Gallery photo';

            caption.textContent = thumbnail?.alt || '';

            previousOverflow = document.body.style.overflow;

            lightbox.showModal();

            document.body.style.overflow = 'hidden';

            closeButton.focus();

        });

    });


    // CLOSE USING X BUTTON

    closeButton.addEventListener('click', () => {

        lightbox.close();

    });


    // CLOSE WHEN CLICKING OUTSIDE THE PICTURE

    lightbox.addEventListener('click', event => {

        if (event.target === lightbox) {

            const rect = lightbox.getBoundingClientRect();

            if (

                event.clientX < rect.left ||

                event.clientX > rect.right ||

                event.clientY < rect.top ||

                event.clientY > rect.bottom

            ) {

                lightbox.close();

            }

        }

    });


    // RESTORE SCROLLING AFTER CLOSING

    lightbox.addEventListener('close', () => {

        document.body.style.overflow = previousOverflow;

        image.removeAttribute('src');

        if (previousLink) {

            previousLink.focus({
                preventScroll: true
            });

        }

    });

}); // END OF GALLERY LIGHTBOX



// ==========================================
// 10. SCROLLSPY — ACTIVE NAVIGATION
// ==========================================

document.addEventListener('DOMContentLoaded', () => {

    const site = document.querySelector('.tp-site');

    if (!site) return;

    const header = site.querySelector('.tp-header');

    if (!header) return;


    // GET NAVIGATION LINKS

    const links = Array.from(

        header.querySelectorAll(
            '.tp-nav > a[href^="#"]'
        )

    );

    if (!links.length) return;


    // MATCH NAVIGATION LINKS TO SECTIONS

    const sections = links.map(link => {

        const id = link.getAttribute('href').substring(1);

        let section;

        if (id === 'top' || id === 'home') {

            section = site.querySelector(
                '.tp-banner-home, .tp-group-hero, .tp-person-hero'
            ) || site;

        } else {

            section = document.getElementById(id);

        }

        return {

            link: link,

            section: section

        };

    }).filter(item => item.section);


    // HIGHLIGHT ACTIVE NAVIGATION LINK

    function setActive(activeLink) {

        links.forEach(link => {

            const active = link === activeLink;

            link.classList.toggle(
                'is-active',
                active
            );

            if (active) {

                link.setAttribute(
                    'aria-current',
                    'location'
                );

            } else {

                link.removeAttribute(
                    'aria-current'
                );

            }

        });

    }


    // UPDATE NAVIGATION WHILE SCROLLING

    function updateNavigation() {

        const headerBottom =
            header.getBoundingClientRect().bottom;

        const scrollPoint = headerBottom + 100;

        let current = sections[0];


        // FIND CURRENT SECTION

        sections.forEach(item => {

            if (

                item.section.getBoundingClientRect().top
                <= scrollPoint

            ) {

                current = item;

            }

        });


        // HIGHLIGHT CONTACT AT PAGE BOTTOM

        const pageHeight =
            document.documentElement.scrollHeight;

        const atBottom =
            window.scrollY + window.innerHeight
            >= pageHeight - 10;

        if (
            atBottom &&
            pageHeight > window.innerHeight
        ) {

            current = sections[sections.length - 1];

        }

        if (current) {

            setActive(current.link);

        }


        // ADD SHADOW WHEN SCROLLING

        header.classList.toggle(

            'is-scrolled',

            window.scrollY > 30

        );

    }


    // CALCULATE HEADER OFFSET

    function updateOffset() {

        const stickyTop = parseFloat(
            getComputedStyle(header).top
        ) || 0;

        site.style.setProperty(

            '--tp-scroll-offset',

            `${header.offsetHeight + stickyTop + 18}px`

        );

        updateNavigation();

    }


    // OPTIMIZE SCROLL PERFORMANCE

    let ticking = false;

    window.addEventListener('scroll', () => {

        if (!ticking) {

            window.requestAnimationFrame(() => {

                updateNavigation();

                ticking = false;

            });

            ticking = true;

        }

    }, {
        passive: true
    });


    // UPDATE WHEN SCREEN SIZE CHANGES

    window.addEventListener(
        'resize',
        updateOffset
    );

    window.addEventListener(
        'load',
        updateOffset
    );

    if ('ResizeObserver' in window) {

        new ResizeObserver(updateOffset).observe(header);

    }


    // INITIALIZE SCROLLSPY

    updateOffset();

}); // END OF SCROLLSPY