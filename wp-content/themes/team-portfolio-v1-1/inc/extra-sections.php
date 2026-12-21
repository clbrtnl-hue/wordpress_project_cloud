<?php
/** Shared service and interest components. Content is editable in inc/members. */
if (!defined('ABSPATH')) exit;
function tp_feature_icon($name) {
    $paths = array(
        'code'=>'<path d="m8 6-6 6 6 6m8-12 6 6-6 6M14 3l-4 18"/>',
        'database'=>'<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0"/>',
        'network'=>'<rect x="9" y="2" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="16" y="16" width="6" height="6" rx="1"/><path d="M12 8v4H5v4m7-4h7v4"/>',
        'design'=>'<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 8h18M9 8v13M13 13h5M13 17h3"/>',
        'document'=>'<path d="M6 3h8l4 4v14H6zM14 3v5h4M9 12h6m-6 4h6"/>',
        'check'=>'<path d="m4 12 5 5L20 6"/>',
        'film'=>'<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 3v18m10-18v18M3 8h4m-4 8h4m10-8h4m-4 8h4"/>',
        'sport'=>'<circle cx="10" cy="9" r="6"/><path d="m14 13 8 8M6 5l8 8M5 10l6-6"/>',
        'travel'=>'<path d="m3 20 6-12 4 7 3-5 5 10zM2 20h20"/><circle cx="18" cy="5" r="2"/>',
        'game'=>'<path d="M7 7h10c3 0 4 3 5 7s-2 6-5 3l-2-2H9l-2 2c-3 3-6 1-5-3s2-7 5-7zM6 11v4m-2-2h4m8 0h.01m3 1h.01"/>',
        'cook'=>'<path d="M3 3v6c0 3 6 3 6 0V3M6 3v19M17 3c-3 4-3 9 1 9h2M20 3v19"/>',
        'learn'=>'<path d="m2 8 10-5 10 5-10 5zM6 10v7c3 3 9 3 12 0v-7M22 8v8"/>',
    );
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($paths[$name] ?? $paths['learn']).'</svg>';
}
function tp_group_services() {
    return array(array('icon' => 'code', 'label' => 'PROGRAMMING', 'title' => 'Web Application Programming', 'description' => 'Developing web applications and interactive pages for academic and small-scale projects.', 'points' => array('HTML, CSS and JavaScript', 'PHP fundamentals and CRUD features', 'Responsive user interfaces'), 'lead' => 'Lead: Chloe · Programmer'), array('icon' => 'network', 'label' => 'SYSTEM ANALYSIS', 'title' => 'Requirements & Workflow Analysis', 'description' => 'Understanding user needs and translating them into clear system requirements.', 'points' => array('Requirements gathering', 'Current and proposed workflows', 'Process and use-case analysis'), 'lead' => 'Lead: John Bryan · Analyst'), array('icon' => 'check', 'label' => 'PROJECT MANAGEMENT', 'title' => 'IT Project Planning & Coordination', 'description' => 'Supporting team organization and tracking project progress from planning to completion.', 'points' => array('Task assignment and coordination', 'Schedules, milestones and progress tracking', 'Meeting notes and team communication'), 'lead' => 'Lead: Keziyah · Project Manager'), array('icon' => 'document', 'label' => 'WRITER', 'title' => 'Technical Writing & Documentation', 'description' => 'Preparing organized, clear documentation for academic IT and collaborative projects.', 'points' => array('Capstone manuscripts and reports', 'Requirements and user documentation', 'Editing, formatting and proofreading'), 'lead' => 'Lead: Keziyah · Writer'));
}
function tp_render_services($items,$personal) {
    if (!$items) $items = array(array('icon'=>'learn','label'=>'TO COMPLETE','title'=>'Areas of contribution','description'=>'Add your confirmed services in your member details file.')); ?>
<section class="tp-section tp-extra-section tp-services" id="services">
    <div class="tp-extra-inner">
        <?php echo tp_section_head($personal ? '04 / WHAT I CAN DO' : '04 / OUR CAPABILITIES', $personal ? 'Services I provide.' : 'Services we provide.', $personal ? 'Areas where I can contribute as a developing IT student.' : 'Our combined areas of learning, practical experience, and potential contribution.'); ?>
        <div class="tp-service-grid <?php echo $personal ? 'is-personal' : 'is-team'; ?>">
        <?php foreach($items as $i=>$item): ?>
            <article class="tp-service-card">
                <div class="tp-feature-top"><span class="tp-feature-icon"><?php echo tp_feature_icon($item['icon'] ?? 'code'); ?></span><span class="tp-feature-number"><?php echo tp_e(str_pad((string)($i+1),2,'0',STR_PAD_LEFT)); ?></span></div>
                <span class="tp-feature-label"><?php echo tp_e($item['label'] ?? ''); ?></span>
                <h3><?php echo tp_e($item['title']); ?></h3>
                <p><?php echo tp_e($item['description']); ?></p>
                <?php if(!empty($item['points'])): ?><ul><?php foreach($item['points'] as $point): ?><li><?php echo tp_feature_icon('check'); ?><span><?php echo tp_e($point); ?></span></li><?php endforeach; ?></ul><?php endif; ?>
                <?php if(!empty($item['lead'])): ?><small class="tp-feature-lead"><?php echo tp_e($item['lead']); ?></small><?php endif; ?>
            </article>
        <?php endforeach; ?>
        </div>
        <p class="tp-extra-note">Student-level capabilities and areas of ongoing learning.</p>
    </div>
</section>
<?php }
function tp_render_interests($items) {
    if (!$items) $items = array(array('icon'=>'learn','label'=>'TO COMPLETE','title'=>'Personal interests','description'=>'Add your confirmed hobbies in your member details file.')); ?>
<section class="tp-section tp-extra-section tp-interests" id="interests">
    <div class="tp-extra-inner">
        <?php echo tp_section_head('05 / BEYOND THE CLASSROOM','Hobbies & interests.','A little more about the person behind the portfolio.'); ?>
        <div class="tp-interest-grid">
            <?php foreach($items as $item): ?>
                <article class="tp-interest-card">
                    <span class="tp-feature-icon"><?php echo tp_feature_icon($item['icon'] ?? 'learn'); ?></span>
                    <span class="tp-feature-label"><?php echo tp_e($item['label'] ?? ''); ?></span>
                    <h3><?php echo tp_e($item['title']); ?></h3>
                    <p><?php echo tp_e($item['description']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php }
function tp_render_member_shortcuts($current, $all) {

    // SHORT NAMES AND TEAM ROLES

    $profiles = array(

        'chloe' => array(
            'name' => 'Chloe',
            'role' => 'Programmer'
        ),

        'john-bryan' => array(
            'name' => 'John Bryan',
            'role' => 'System & Data Analyst'
        ),

        'keziyah' => array(
            'name' => 'Keziyah',
            'role' => 'Writer & Project Manager'
        ),

    );

    // GET EXISTING GROUP PROFILE PICTURES

    $group_photos = array();

    foreach (tp_group_members() as $person) {
        $group_photos[$person['slug']] =
            $person['photo'] ?? '';
    }

?>

<section class="tp-section tp-extra-section tp-member-switch"
         id="explore-members">

    <div class="tp-extra-inner">

        <?php echo tp_section_head(
            '07 / OUR TEAM',
            'Beyond my portfolio.',
            'Different strengths, unique perspectives, and one shared journey.'
        ); ?>

        <div class="tp-switch-grid">

            <?php foreach ($all as $slug => $member):

                // Hide current member
                if ($slug === $current) continue;

                $name = $profiles[$slug]['name']
                    ?? $member['name'];

                $role = $profiles[$slug]['role']
                    ?? $member['role'];

                // Use existing profile picture
                $photo = !empty($member['photo'])
                    ? $member['photo']
                    : ($group_photos[$slug] ?? '');

                if (empty($photo)) {
                    $photo = $member['cutout_photo'] ?? '';
                }

            ?>

                <a class="tp-switch-link"
                   href="<?php echo esc_url(
                       home_url('/'.$slug.'/')
                   ); ?>">

                    <?php echo tp_placeholder_avatar(
                        $member['initials'],
                        'tp-switch-avatar',
                        $photo
                    ); ?>

                    <div class="tp-switch-info">

                        <strong>
                            <?php echo tp_e($name); ?>
                        </strong>

                        <small>
                            <?php echo tp_e($role); ?>
                        </small>

                    </div>

                    <span class="tp-switch-action">
                        View portfolio
                        <span class="tp-switch-arrow">↗</span>
                    </span>

                </a>

            <?php endforeach; ?>


            <!-- GROUP PORTFOLIO CARD -->

            <a class="tp-switch-link tp-switch-group"
               href="<?php echo esc_url(home_url('/')); ?>">

                <div class="tp-switch-group-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5"
                         stroke-linecap="round"
                         aria-hidden="true">

                        <circle cx="9" cy="7" r="3"/>
                        <path d="M2 21v-3a7 7 0 0 1 14 0v3"/>
                        <path d="M17 4a3 3 0 0 1 0 6"/>
                        <path d="M22 21v-3a7 7 0 0 0-4-6"/>

                    </svg>

                </div>

                <div class="tp-switch-info">

                    <strong>The Creative Stack</strong>

                    <small>Our collective journey</small>

                </div>

                <span class="tp-switch-action">

                    Explore our team

                    <span class="tp-switch-arrow">↗</span>

                </span>

            </a>

        </div>

    </div>

</section>

<?php } ?>
