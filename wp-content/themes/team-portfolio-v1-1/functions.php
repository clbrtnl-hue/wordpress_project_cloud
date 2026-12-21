<?php
/**
 * Team Portfolio standalone theme functions.
 * Provides the group portfolio and three individual portfolio layouts.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'TEAM_PORTFOLIO_VERSION', '2.1.0' );

function tp_asset_version( $relative ) {
    $path = get_theme_file_path( $relative );
    return is_file( $path ) ? TEAM_PORTFOLIO_VERSION . '-' . filemtime( $path ) : TEAM_PORTFOLIO_VERSION;
}

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'team-portfolio-style', get_stylesheet_uri(), array(), tp_asset_version( 'style.css' ) );
    wp_enqueue_style( 'team-portfolio-extra-style', get_theme_file_uri( 'assets/css/portfolio.css' ), array( 'team-portfolio-style' ), tp_asset_version( 'assets/css/portfolio.css' ) );
    wp_enqueue_style( 'tp-team-cards', get_theme_file_uri( 'assets/css/team-cards.css' ), array( 'team-portfolio-extra-style' ), tp_asset_version( 'assets/css/team-cards.css' ) );
    wp_enqueue_style( 'tp-group-palette', get_theme_file_uri( 'assets/css/group-palette.css' ), array( 'tp-team-cards' ), tp_asset_version( 'assets/css/group-palette.css' ) );
    foreach ( array( 'chloe', 'john-bryan', 'keziyah' ) as $member ) {
        $css = 'assets/css/members/' . $member . '.css';
        wp_enqueue_style( 'tp-member-' . $member, get_theme_file_uri( $css ), array( 'tp-group-palette' ), tp_asset_version( $css ) );
    }
    wp_enqueue_style( 'tp-refined-layout', get_theme_file_uri( 'assets/css/refined-layout.css' ), array( 'tp-member-chloe', 'tp-member-john-bryan', 'tp-member-keziyah' ), tp_asset_version( 'assets/css/refined-layout.css' ) );
    wp_enqueue_script( 'team-portfolio-script', get_theme_file_uri( 'assets/js/portfolio.js' ), array(), tp_asset_version( 'assets/js/portfolio.js' ), true );
} );

function tp_e( $value ) { return esc_html( $value ); }
function tp_url( $value ) { return esc_url( $value ); }

function tp_header( $active = 'Home', $member = false, $member_key = '' ) {
    $home = home_url( '/' );
    $links = $member
        ? array( 'Home'=>'#top', 'About Me'=>'#about', 'Education'=>'#education', 'Skills'=>'#skills', 'Services'=>'#services', 'Interests'=>'#interests', 'Gallery'=>'#gallery', 'Contact'=>'#contact' )
        : array( 'Home'=>'#top', 'About'=>'#about', 'Our Team'=>'#team', 'Skills'=>'#skills', 'Services'=>'#services', 'Projects'=>'#projects', 'Our Journey'=>'#journey', 'Contact'=>'#contact' );
    ob_start(); ?>
    <header class="tp-header">
      <a class="tp-brand" href="<?php echo esc_url( $home ); ?>"><span class="tp-brand-mark">T</span><span><?php echo $member ? 'PERSONAL PORTFOLIO' : 'THE CREATIVE STACK'; ?></span></a>
      <button class="tp-menu-toggle" aria-label="Open navigation" aria-expanded="false"><span></span><span></span><span></span></button>
      <nav class="tp-nav" aria-label="Main navigation">
        <?php foreach ( $links as $label=>$href ) : ?><a href="<?php echo esc_url( $href ); ?>"><?php echo esc_html($label); ?></a><?php endforeach; ?>
        <?php if ($member): ?>
        <details class="pr-portfolio-menu">
          <summary>Portfolios <span aria-hidden="true">⌄</span></summary>
          <div class="pr-menu-panel">
            <a href="<?php echo esc_url($home); ?>">Group portfolio</a>
            <?php foreach (array('chloe'=>'Chloe','john-bryan'=>'John Bryan','keziyah'=>'Keziyah') as $member_slug=>$member_name): ?>
              <a href="<?php echo esc_url(home_url('/'.$member_slug.'/')); ?>"<?php if($member_key===$member_slug): ?> aria-current="page"<?php endif; ?>><?php echo tp_e($member_name); ?><?php if($member_key===$member_slug): ?><span aria-hidden="true">✓</span><?php endif; ?></a>
            <?php endforeach; ?>
          </div>
        </details>
        <?php endif; ?>
        <button class="tp-theme-toggle" type="button" aria-label="Toggle light and dark theme">☼</button>
      </nav>
    </header>
    <?php return ob_get_clean();
}

function tp_footer( $member = false ) {
    ob_start(); ?>
    <footer class="tp-footer">
      <a class="tp-brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="tp-brand-mark">T</span><span>THE CREATIVE STACK</span></a>
      <p><?php echo $member ? 'A personal portfolio within our team story.' : 'Three perspectives. One shared passion for technology.'; ?></p>
      <a href="<?php echo esc_url(home_url('/')); ?>">← Back to Group Portfolio</a>
      <small>© <?php echo esc_html( gmdate('Y') ); ?> The Creative Stack · Built with WordPress</small>
    </footer>
    <button class="tp-back-top" type="button" aria-label="Back to top">↑</button>
    <?php return ob_get_clean();
}

function tp_section_head( $eyebrow, $title, $copy = '' ) {
    return '<div class="tp-section-head"><span class="tp-eyebrow">'.tp_e($eyebrow).'</span><h2>'.tp_e($title).'</h2>'.( $copy ? '<p>'.tp_e($copy).'</p>' : '' ).'</div>';
}

function tp_placeholder_avatar( $initials, $class = '', $photo = '' ) {
    if ( ! empty( $photo ) ) {
        return '<div class="tp-avatar '.esc_attr($class).' has-photo"><img src="'.esc_url($photo).'" alt="Profile photo"><span class="tp-avatar-fallback" hidden>'.tp_e($initials).'</span></div>';
    }
    return '<div class="tp-avatar '.esc_attr($class).'" aria-label="Profile photo placeholder"><span>'.tp_e($initials).'</span><small>Add photo</small></div>';
}

function tp_group_portfolio_shortcode() {
    $members = tp_group_members();
    ob_start(); ?>
    <div class="tp-site tp-group" id="top">
      <?php echo tp_header(); ?>
      <main>
        <section class="tp-hero tp-group-hero">
          <div class="tp-hero-grid"></div><div class="tp-hero-copy">
            <span class="tp-kicker"><i></i> STUDENT TEAM PORTFOLIO · BS INFORMATION TECHNOLOGY</span>
            <h1>Different minds.<br><span class="tp-typing" data-type><span class="tp-type-visual" aria-hidden="true"><em>One digital</em> journey.</span><span class="tp-sr-only">One digital journey.</span></span></h1>
            <p class="tp-lead">We are three IT students learning, creating, and growing through technology. This is where our individual stories meet our shared work.</p>
            <div class="tp-actions"><a class="tp-button tp-button-primary" href="#team">Meet our team <span>↗</span></a><a class="tp-button tp-button-ghost" href="#projects">Explore projects <span>↓</span></a></div>
            <div class="tp-hero-meta"><span>03 MEMBERS</span><span>01 SHARED JOURNEY</span><span>∞ IDEAS TO EXPLORE</span></div>
          </div>
          <!-- ==========================================
     ANIMATED TEAM PROFILE CARDS
========================================== -->

<div class="tp-hero-art tp-team-showcase">

    <div class="tp-showcase-stage">

        <?php

        $hero_profiles = array(

            'chloe' => array(
                'name' => 'Chloe',
                'role' => 'Programmer'
            ),

            'john-bryan' => array(
                'name' => 'Bryan',
                'role' => 'System Analyst'
            ),

            'keziyah' => array(
                'name' => 'Keziyah',
                'role' => 'Writer & Project Manager'
            ),

        );

        foreach ($members as $member):

            $slug = $member['slug'];

            if (!isset($hero_profiles[$slug])) continue;

            $profile = $hero_profiles[$slug];

        ?>

            <a class="tp-showcase-card tp-showcase-<?php echo esc_attr($slug); ?>"

               href="<?php echo esc_url(home_url('/'.$slug.'/')); ?>"

               aria-label="<?php echo esc_attr('View '.$member['name'].' portfolio'); ?>">

                <!-- PROFILE PICTURE -->

                <?php echo tp_placeholder_avatar(
                    $member['initials'],
                    'tp-showcase-photo',
                    $member['photo'] ?? ''
                ); ?>


                <!-- NAME AND ROLE -->

                <div class="tp-showcase-info">

                    <h3>
                        <?php echo tp_e($profile['name']); ?>
                    </h3>

                    <p>
                        <?php echo tp_e($profile['role']); ?>
                    </p>

                </div>

            </a>

        <?php endforeach; ?>

    </div>


    <!-- TEAM IDENTITY -->

    <div class="tp-showcase-caption">

        <span>THREE INDIVIDUALS · ONE TEAM</span>

        <h2>The Creative Stack.</h2>

        <p>Three minds. One purpose.</p>

    </div>

</div>
          <span class="tp-hero-index">01 — 04</span>
        </section>

        <section class="tp-section tp-about" id="about">
          <?php echo tp_section_head('01 / WHO WE ARE','A team shaped by curiosity.','We are Bachelor of Science in Information Technology students bringing our different perspectives together to learn, solve problems, and create useful digital experiences.'); ?>
          <div class="tp-about-grid"><div class="tp-about-statement"><span class="tp-quote-mark">“</span><h3>Technology is more than what we study. It is a space where we can <em>create, connect,</em> and keep becoming better.</h3></div><div class="tp-about-details"><p>Our shared experience as IT students gives us a foundation in computer systems, information management, and digital technologies. We are interested in exploring how software and technology can respond to real needs.</p><p>We value open communication, shared responsibility, patience, and learning from one another. We believe good teamwork means listening, contributing, and being willing to improve together.</p><div class="tp-stat-row"><div><b>03</b><span>TEAM MEMBERS</span></div><div><b>BSIT</b><span>COURSE</span></div><div><b>∞</b><span>ROOM TO GROW</span></div></div></div></div>
        </section>

        <section class="tp-section tp-team-section" id="team">
          <?php echo tp_section_head('02 / THE PEOPLE','Meet the team.','Three individual paths, connected by a shared interest in technology. Select a profile to explore the person behind the work.'); ?>
          <div class="tp-member-grid">
          <?php foreach($members as $i=>$m): ?>
            <article class="tp-member-card tp-member-card--<?php echo esc_attr($m['slug']); ?> <?php echo esc_attr($m['accent']); ?>">
              <a class="tp-member-link" href="<?php echo esc_url(home_url('/'.$m['slug'].'/')); ?>" aria-label="<?php echo esc_attr('View '.$m['name'].' portfolio'); ?>">
                <div class="tp-member-visual"><?php echo tp_placeholder_avatar($m['initials'], '', $m['photo']); ?><span class="tp-card-number">0<?php echo (int)($i+1); ?></span><span class="tp-card-arrow">↗</span></div>
                <div class="tp-member-info"><span class="tp-eyebrow"><?php echo tp_e(array('chloe'=>'PROGRAMMER','john-bryan'=>'ANALYST','keziyah'=>'WRITER · PROJECT MANAGER')[$m['slug']] ?? 'BSIT STUDENT'); ?></span><h3><?php echo tp_e($m['name']); ?></h3><p><?php echo tp_e($m['intro']); ?></p><div class="tp-member-focus"><?php echo tp_e($m['focus']); ?></div><span class="tp-text-link">VIEW PORTFOLIO <b>↗</b></span></div>
              </a>
            </article>
          <?php endforeach; ?>
          </div>
        </section>

        <section class="tp-section tp-skills-section" id="skills">
          <?php echo tp_section_head('03 / WHAT WE BRING','Skills in progress.','Our work is a reflection of what we have studied and practiced. This list focuses on the tools confirmed in our shared project work.'); ?>
          <div class="tp-skill-grid">
            <div class="tp-skill-card"><span class="tp-skill-icon">⌘</span><h3>Web application development</h3><p>Building and improving web-based systems.</p><div class="tp-tags"><span>HTML</span><span>CSS</span><span>JavaScript</span><span>Vite</span></div></div>
            <div class="tp-skill-card"><span class="tp-skill-icon">▤</span><h3>Backend & data</h3><p>Application logic and structured data storage.</p><div class="tp-tags"><span>Laravel</span><span>MySQL</span></div></div>
            <div class="tp-skill-card"><span class="tp-skill-icon">✳</span><h3>Teamwork</h3><p>Sharing tasks, communicating, and learning through collaboration.</p><div class="tp-tags"><span>Collaboration</span><span>Communication</span><span>Problem-solving</span></div></div>
          </div>
          <p class="tp-note">Technologies shown are based on the team's documented project stack. Individual skill levels are not represented.</p>
        </section>

        
<?php tp_render_services(tp_group_services(), false); ?>

<section class="tp-section tp-project-section" id="projects">

  <?php echo tp_section_head(
    '05 / SELECTED WORK',
    'Projects with a purpose.',
    'A look at the work we have explored together. Project details and individual contributions can be expanded as the team confirms them.'
  ); ?>

  <div class="tp-project-carousel" role="region" aria-roledescription="carousel" aria-label="Selected projects">
    <div class="tp-project-grid tp-carousel-track" id="tp-project-track" tabindex="0" aria-label="Scroll through projects">

    <!-- PROJECT 01: OPCR/IPCR MONITORING SYSTEM -->
    <article class="tp-project-card">

      <div class="tp-project-cover">
        <!-- CHANGE IMAGE URL HERE -->
        <img
          src="<?php echo esc_url( trailingslashit( wp_upload_dir()['baseurl'] ) . '2026/11/Screenshot-2026-11-13-103428.png' ); ?>"
          alt="OPCR and IPCR Monitoring System"
          class="tp-project-image"
        >
        <div class="tp-cover-placeholder" aria-hidden="true"><strong>OPCR / IPCR</strong><small>Performance monitoring</small></div>
        <span>CASE STUDY / 01</span>
      </div>

      <div class="tp-project-body">
        <div class="tp-project-meta">
          <span>WEB APPLICATION</span>
          <span>01</span>
        </div>

        <h3>OPCR & IPCR Monitoring System</h3>

        <p>
          A web-based system for managing performance commitments,
          accomplishments, supporting evidence, and review workflows
          at Opol Community College.
        </p>

        <div class="tp-tags">
          <span>Laravel</span>
          <span>MySQL</span>
          <span>Vite</span>
        </div>

        <button class="tp-text-link tp-modal-trigger"
          data-modal="project-opcr">
          VIEW PROJECT DETAILS ↗
        </button>
      </div>
    </article>


            <!-- PROJECT 02: HOTEL MANAGEMENT SYSTEM -->
<article class="tp-project-card">

    <div class="tp-project-cover">

        <img
            src="<?php echo esc_url( trailingslashit( wp_upload_dir()['baseurl'] ) . '2026/12/hotel.png' ); ?>"
            alt="Hotel Management System"
            class="tp-project-image"
        >

        <div class="tp-cover-placeholder" aria-hidden="true">
            <strong>Hotel Management</strong>
            <small>Hotel operations and management</small>
        </div>

        <span>ACADEMIC PROJECT / 02</span>

    </div>

    <div class="tp-project-body">

        <div class="tp-project-meta">
            <span>MANAGEMENT SYSTEM</span>
            <span>02</span>
        </div>

        <h3>Hotel Management System</h3>

        <p>
            A Python-based management system designed to
            simplify hotel operations and organize guest
            information, room reservations, and hotel records.
        </p>

        <div class="tp-tags">
            <span>Python</span>
            <span>MySQL</span>
            <span>Tkinter</span>
        </div>

        <button class="tp-text-link tp-modal-trigger"
                data-modal="project-hotel">
            VIEW PROJECT DETAILS ↗
        </button>

    </div>

</article>

    <!-- PROJECT 03: QUIZ GAME -->
    <article class="tp-project-card">

      <div class="tp-project-cover">

      <img
          src="<?php echo esc_url( trailingslashit( wp_upload_dir()['baseurl'] ) . '2026/12/quizg.png' ); ?>"
          alt="OPCR and IPCR Monitoring System"
          class="tp-project-image"
        >
        
        <!-- Add a real project image here when available. -->
        <div class="tp-cover-placeholder" aria-hidden="true"><strong>Quiz Game</strong><small>Interactive application · image coming soon</small></div>
        <span>ACADEMIC PROJECT / 03</span>
      </div>

      <div class="tp-project-body">
        <div class="tp-project-meta">
          <span>INTERACTIVE APPLICATION</span>
          <span>03</span>
        </div>

        <h3>Quiz Game</h3>

        <p>
          An interactive quiz game project. Add the confirmed subject,
          gameplay rules, scoring approach, features, and technologies used.
        </p>

        <div class="tp-tags">
          <span>Academic Project</span>
          <span>Details to confirm</span>
        </div>

        <button class="tp-text-link tp-modal-trigger"
          data-modal="project-quiz">
          VIEW PROJECT DETAILS ↗
        </button>
      </div>
    </article>


<!-- PROJECT 04: QUEUE MANAGEMENT SYSTEM -->
<article class="tp-project-card">

  <div class="tp-project-cover">

  <img
    src="<?php echo esc_url( trailingslashit( wp_upload_dir()['baseurl'] ) . '2026/12/QQ.png' ); ?>"
    alt="Queue Management System"
    class="tp-project-image"
>
        
    <!-- Add a real project image here when available. -->
        <div class="tp-cover-placeholder" aria-hidden="true"><strong>Queue Management</strong><small>Mobile application · image coming soon</small></div>
    <span>ACADEMIC PROJECT / 04</span>
  </div>

  <div class="tp-project-body">
    <div class="tp-project-meta">
      <span>QUEUE MANAGEMENT SYSTEM</span>
      <span>04</span>
    </div>

    <h3>Queue Management System</h3>

    <p>
      A mobile-focused queue management system for handling
      registrar office transactions, monitoring queue status,
      and organizing student service requests.
    </p>

    <div class="tp-tags">
      <span>PHP</span>
      <span>MySQL</span>
      <span>Mobile</span>
    </div>

    <button class="tp-text-link tp-modal-trigger"
      data-modal="project-queue">
      VIEW PROJECT DETAILS ↗
    </button>
  </div>
</article>


    </div>
    <div class="tp-carousel-controls" hidden>
      <div class="tp-carousel-dots" role="group" aria-label="Project positions"></div>
      <div class="tp-carousel-actions">
        <button type="button" class="tp-carousel-button" data-carousel-prev aria-controls="tp-project-track" aria-label="Previous projects">&#8592;</button>
        <button type="button" class="tp-carousel-button tp-carousel-toggle" data-carousel-toggle aria-label="Pause automatic sliding">&#10074;&#10074;</button>
        <button type="button" class="tp-carousel-button" data-carousel-next aria-controls="tp-project-track" aria-label="Next projects">&#8594;</button>
      </div>
    </div>
  </div>
</section>


        <section class="tp-section tp-journey" id="journey">
          <?php echo tp_section_head('06 / OUR JOURNEY','Still learning. Still becoming.','Our journey is ongoing. These milestones describe our shared direction without assuming dates or achievements that have not yet been confirmed.'); ?>
          <div class="tp-timeline"><div class="tp-timeline-item"><span class="tp-timeline-dot"></span><small>THE BEGINNING</small><h3>Learning the foundations</h3><p>Building our knowledge as BSIT students and discovering the areas of technology we want to explore.</p></div><div class="tp-timeline-item"><span class="tp-timeline-dot"></span><small>WORKING TOGETHER</small><h3>Turning lessons into projects</h3><p>Applying what we learn through collaborative academic work and a shared system development project.</p></div><div class="tp-timeline-item"><span class="tp-timeline-dot"></span><small>WHAT'S NEXT</small><h3>Growing beyond the classroom</h3><p>Continuing to improve our skills, document our experiences, and prepare for opportunities ahead.</p></div></div>
        </section>

        <section class="tp-section tp-contact" id="contact">
          <div class="tp-contact-panel"><div><span class="tp-eyebrow">07 / LET'S CONNECT</span><h2>Have a project<br>in mind?</h2><p>We would love to hear from you. Send a message and let us know what you have in mind.</p><a class="tp-button tp-button-primary" href="mailto:occ.lopez.keziyahjarelle@gmail.com">Email the team ↗</a><small>occ.lopez.keziyahjarelle@gmail.com</small></div>
          <form class="tp-contact-form" data-contact-form data-recipient="occ.lopez.keziyahjarelle@gmail.com"><label>Your name<input name="name" autocomplete="name" required placeholder="Your name"></label><label>Email address<input name="email" type="email" autocomplete="email" required placeholder="you@example.com"></label><label>Subject<input name="subject" required placeholder="What is this about?"></label><label>Message<textarea name="message" rows="4" required placeholder="Write your message..."></textarea></label><button class="tp-button tp-button-primary" type="submit">Prepare message ↗</button><p class="tp-form-note" aria-live="polite">This form prepares a message in your email app.</p></form></div>
        </section>
      </main>
      <div class="tp-modal" id="project-opcr" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="opcr-title"><div class="tp-modal-backdrop" data-close-modal></div><div class="tp-modal-panel"><button class="tp-modal-close" data-close-modal aria-label="Close project details">×</button><span class="tp-eyebrow">WEB APPLICATION / ACADEMIC PROJECT</span><h2 id="opcr-title">OPCR & IPCR Monitoring System</h2><p>A web-based performance monitoring and reporting system developed for Opol Community College. It supports the handling of Office Performance Commitment and Review (OPCR) and Individual Performance Commitment and Review (IPCR) records.</p><h3>Project focus</h3><ul><li>Organizing performance commitments and cascading targets.</li><li>Recording accomplishments and supporting evidence.</li><li>Supporting review, return, and rating workflows.</li><li>Presenting progress and status information.</li></ul><h3>Technology stack</h3><div class="tp-tags"><span>Laravel</span><span>MySQL</span><span>Vite</span><span>HTML</span><span>CSS</span><span>JavaScript</span></div><p class="tp-note">Add confirmed objectives, feature descriptions, development dates, repository/demo links, and each member's actual contribution before presenting this as a final project case study.</p></div></div>
      <div class="tp-modal" id="project-hotel" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="hotel-title"><div class="tp-modal-backdrop" data-close-modal></div><div class="tp-modal-panel"><button class="tp-modal-close" data-close-modal aria-label="Close project details">×</button><span class="tp-eyebrow">ACADEMIC PROJECT / MANAGEMENT SYSTEM</span><h2 id="hotel-title">Hotel Management System</h2><p>This project is presented as a starter portfolio entry. Use this space to explain the hotel or front-desk process your system is intended to support and the specific issue it addresses.</p><h3>Project information to complete</h3><ul><li>Project objective and intended users.</li><li>Confirmed modules, such as room, guest, or reservation records, only if included in your actual build.</li><li>Tools and technologies used.</li><li>Each member's actual contribution and lessons learned.</li></ul><p class="tp-note">Replace this starter description with your project's actual scope before presenting it as a completed system.</p></div></div>
      <div class="tp-modal" id="project-quiz" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="quiz-title"><div class="tp-modal-backdrop" data-close-modal></div><div class="tp-modal-panel"><button class="tp-modal-close" data-close-modal aria-label="Close project details">×</button><span class="tp-eyebrow">ACADEMIC PROJECT / INTERACTIVE APPLICATION</span><h2 id="quiz-title">Quiz Game</h2><p>This project is presented as a starter portfolio entry for an interactive quiz game. Add the topic or subject, intended players, and how a player completes a quiz round.</p><h3>Project information to complete</h3><ul><li>Game objective and target users.</li><li>Confirmed question types, scoring, levels, and feedback features.</li><li>Tools and technologies used.</li><li>Each member's actual contribution and lessons learned.</li></ul><p class="tp-note">Replace this starter description with your project's actual scope before presenting it as a completed application.</p></div></div>
      <div class="tp-modal" id="project-queue" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="queue-title"><div class="tp-modal-backdrop" data-close-modal></div><div class="tp-modal-panel"><button class="tp-modal-close" data-close-modal aria-label="Close project details">×</button><span class="tp-eyebrow">MOBILE APPLICATION / QUEUE MANAGEMENT SYSTEM</span><h2 id="queue-title">Queue Management System</h2><p>A mobile-focused queue management system designed to organize registrar office transactions and help students monitor their queue status.</p><h3>Project features</h3><ul><li>Student queue registration and service selection.</li><li>Queue number generation and status monitoring.</li><li>Staff queue processing and status updates.</li><li>Queue history and transaction logs.</li></ul><h3>Technology stack</h3><div class="tp-tags"><span>PHP</span><span>MySQL</span><span>Mobile</span></div></div></div>

      <?php echo tp_footer(); ?>
    </div>
    <?php return ob_get_clean();
}

/** Create the member pages automatically when the theme is activated or admin is opened. */
function tp_ensure_member_pages() {
    if ( ! current_user_can( 'edit_pages' ) ) { return; }
    $pages = array(
        'chloe' => array( 'title' => 'Chloe Lou D. Brotonel', 'content' => '[team_member_portfolio member="chloe"]' ),
        'john-bryan' => array( 'title' => 'John Bryan T. Mandario', 'content' => '[team_member_portfolio member="john-bryan"]' ),
        'keziyah' => array( 'title' => 'Keziyah Jarelle C. Lopez', 'content' => '[team_member_portfolio member="keziyah"]' ),
    );
    foreach ( $pages as $slug => $page ) {
        $existing = get_page_by_path( $slug, OBJECT, 'page' );
        if ( $existing ) {
            if ( false === strpos( $existing->post_content, '[team_member_portfolio' ) ) {
                wp_update_post( array( 'ID' => $existing->ID, 'post_content' => $page['content'] ) );
            }
            continue;
        }
        wp_insert_post( array(
            'post_type' => 'page', 'post_status' => 'publish',
            'post_title' => $page['title'], 'post_name' => $slug,
            'post_content' => $page['content'],
        ) );
    }
    update_option( 'tp_member_pages_created', '1' );
}
add_action( 'admin_init', 'tp_ensure_member_pages' );
add_action( 'after_switch_theme', function () {
    tp_ensure_member_pages();
    flush_rewrite_rules();
} );

add_shortcode( 'team_group_portfolio', 'tp_group_portfolio_shortcode' );

require_once get_theme_file_path( 'inc/member-data.php' );
require_once get_theme_file_path( 'inc/group-data.php' );
require_once get_theme_file_path( 'inc/extra-sections.php' );

function tp_member_portfolio_shortcode( $atts ) {
    $atts = shortcode_atts(array('member'=>'keziyah'),$atts,'team_member_portfolio');
    $all = tp_member_data(); $key = sanitize_key($atts['member']);
    if ( ! isset($all[$key]) ) { return '<p>Portfolio not found.</p>'; }
    $m = $all[$key]; $slug = $key;
    ob_start(); ?>
    <div class="tp-site tp-person tp-person-<?php echo esc_attr($key); ?>" id="top">
      <?php echo tp_header('Home',true,$key); ?>
      <main>
        <?php
        $first_names = array('chloe'=>'Chloe', 'john-bryan'=>'Bryan', 'keziyah'=>'Keziyah');
        $first_name = $first_names[$key] ?? $m['name'];
        $cover = $m['cover_photo'] ?? '';
        if (!$cover) $cover = $m['photo'] ?? '';
        ?>
        <section class="tp-banner-home" id="home">
          <div class="tp-banner-image">
            <?php if($cover): ?><img src="<?php echo esc_url($cover); ?>" alt="<?php echo esc_attr($m['name']); ?>" fetchpriority="high" style="object-position:<?php echo esc_attr($m['cover_position'] ?? 'center 30%'); ?>">
            <?php else: ?><div class="tp-banner-placeholder"><span><?php echo tp_e($m['initials']); ?></span><small>ADD YOUR COVER PHOTO</small></div><?php endif; ?>
          </div>
          <div class="tp-banner-content">
            <span class="tp-eyebrow"><?php echo tp_e($m['role']); ?></span>
            <h1><span class="tp-typing" data-type><span class="tp-type-visual" aria-hidden="true">Hi, I'm <?php echo tp_e($first_name); ?>.</span><span class="tp-sr-only">Hi, I'm <?php echo tp_e($first_name); ?>.</span></span></h1>
            <p class="tp-banner-tagline"><?php echo tp_e($m['tagline']); ?></p>
            <span class="tp-banner-course">BACHELOR OF SCIENCE IN INFORMATION TECHNOLOGY</span>
            <a href="#about" class="tp-banner-scroll" aria-label="Scroll to About Me">↓</a>
          </div>
        </section>
        <section class="tp-section tp-about-modern" id="about">
          <div class="tp-about-feature <?php echo !empty($m['cutout_photo']) ? 'has-portrait' : ''; ?>">
            <div class="tp-about-content">
              <?php echo tp_section_head('01 / ABOUT ME','About me.'); ?>
              <div class="tp-about-quote"><h3><?php echo tp_e($m['tagline']); ?></h3></div>
              <div class="tp-about-description">
                <?php foreach (($m['about_paragraphs'] ?? array($m['about'])) as $paragraph): ?>
                  <p><?php echo tp_e($paragraph); ?></p>
                <?php endforeach; ?>
              </div>
              <div class="tp-about-facts">
                <?php foreach (array('personality'=>array('Personality','learn'),'goal'=>array('Goal','design'),'soft_skills'=>array('Soft skills','check')) as $field=>$fact): if(empty($m[$field])) continue; ?>
                  <div class="tp-about-fact"><span class="tp-fact-icon"><?php echo tp_feature_icon($fact[1]); ?></span><div><h4><?php echo tp_e($fact[0]); ?></h4><p><?php echo tp_e($m[$field]); ?></p></div></div>
                <?php endforeach; ?>
              </div>
              <?php if (!empty($m['email']) && filter_var($m['email'], FILTER_VALIDATE_EMAIL)): ?>
                <a class="tp-about-email" href="<?php echo esc_url('mailto:'.$m['email']); ?>"><span aria-hidden="true">✉</span> Email me <span aria-hidden="true">↗</span></a>
              <?php endif; ?>
            </div>
            <?php if(!empty($m['cutout_photo'])): ?>
              <div class="tp-about-portrait">
                <svg class="tp-portrait-blob" viewBox="0 0 500 450" aria-hidden="true"><path d="M31 240 C12 165 82 63 157 79 C221 92 252 132 309 64 C357 4 405 4 449 52 C499 105 466 171 467 227 C468 288 510 348 468 401 C420 460 326 430 249 408 C155 380 54 348 31 240Z"/></svg>
                <img src="<?php echo esc_url($m['cutout_photo']); ?>" alt="<?php echo esc_attr($m['name']); ?>" loading="lazy">
              </div>
            <?php endif; ?>
          </div>
        </section>
        <?php require get_theme_file_path('inc/personal-sections.php'); ?>
      </main>
      <button class="tp-back-top" type="button" aria-label="Back to top">↑</button>
    </div>
    <?php return ob_get_clean();
}
add_shortcode( 'team_member_portfolio', 'tp_member_portfolio_shortcode' );


/** Render member pages without the block theme's duplicate header or spacers. */
function tp_member_page_template( $template ) {
    if ( ! is_page() || is_feed() || is_embed() || post_password_required() ) {
        return $template;
    }
    $page = get_queried_object();
    if ( $page instanceof WP_Post && in_array( $page->post_name, array( 'chloe', 'john-bryan', 'keziyah' ), true ) ) {
        return get_theme_file_path( 'member-portfolio-page.php' );
    }
    return $template;
}
add_filter( 'template_include', 'tp_member_page_template', 99 );
