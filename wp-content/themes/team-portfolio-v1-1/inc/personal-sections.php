<?php
/** Shared personal page sections; member-specific content lives in inc/members/. */
if (!defined('ABSPATH')) exit;
$sample = !empty($m['sample_details']);
$basic = array(); $advanced = array();
foreach ($m['education'] as $edu) {
    $level = strtolower($edu['level'] ?? $edu['course']);
    if (strpos($level, 'elementary') !== false || strpos($level, 'junior') !== false) $basic[] = $edu;
    else $advanced[] = $edu;
}
$render_edu = function($edu) { ?>
    <article class="pr-edu-entry">
        <h4><?php echo tp_e($edu['school']); ?></h4>
        <span class="pr-year"><?php echo tp_e($edu['years']); ?></span>
        <em><?php echo tp_e($edu['course']); ?></em>
        <p><?php echo tp_e($edu['detail']); ?></p>
        <?php foreach(array('involvement'=>'Projects & Involvement','awards'=>'Achievements') as $field=>$label): if(!empty($edu[$field])): ?>
            <strong><?php echo tp_e($label); ?>:</strong>
            <ul><?php foreach($edu[$field] as $item): ?><li><?php echo tp_e($item); ?></li><?php endforeach; ?></ul>
        <?php endif; endforeach; ?>
    </article>
<?php }; ?>
<section class="tp-section pr-education" id="education">
    <?php echo tp_section_head('02 / EDUCATION','Education','Learning is a journey that extends beyond the classroom.'); ?>
    <?php if($sample): ?><p class="pr-sample">Sample education details — replace with your actual school history before publishing.</p><?php endif; ?>
    <div class="pr-education-grid">
        <div class="pr-edu-column">
            <h3>Summary</h3>
            <article class="pr-edu-entry">
                <h4><?php echo tp_e($m['name']); ?></h4>
                <em><?php echo tp_e($m['summary'] ?? $m['intro']); ?></em>
                <?php if(!empty($m['address']) || !empty($m['phone']) || filter_var($m['email'], FILTER_VALIDATE_EMAIL)): ?>
                <ul>
                    <?php foreach(array('address','phone') as $field): if(!empty($m[$field])): ?><li><?php echo tp_e($m[$field]); ?></li><?php endif; endforeach; ?>
                    <?php if(filter_var($m['email'], FILTER_VALIDATE_EMAIL)): ?><li><?php echo tp_e($m['email']); ?></li><?php endif; ?>
                </ul>
                <?php endif; ?>
            </article>
            <?php if($basic): ?><h3>Basic Education</h3><div class="pr-basic-entries"><?php foreach($basic as $edu) $render_edu($edu); ?></div><?php endif; ?>
        </div>
        <div class="pr-edu-column">
            <?php foreach($advanced as $edu): ?><h3><?php echo tp_e($edu['level'] ?? $edu['course']); ?></h3><?php $render_edu($edu); endforeach; ?>
        </div>
    </div>
</section>
<section class="tp-section pr-skills" id="skills">
    <?php echo tp_section_head('03 / SKILLS','Skills'); ?>
    <p class="pr-quote">“The expert in anything was once a beginner.”</p>
    <?php if($sample || !empty($m['sample_skills'])): ?><p class="pr-sample">Sample skills and percentages for layout preview only — edit with your own self-assessment.</p><?php endif; ?>
    <div class="pr-skills-grid">
        <div class="pr-chart" aria-label="Skill self-assessments">
            <?php foreach($m['skills'] as $title=>$desc):
                $level=$m['skill_levels'][$title] ?? null;
                $rated=is_numeric($level) && $level>=0 && $level<=100;
                $value=$rated ? (float)$level : 0;
            ?>
            <div class="pr-chart-item" style="--level:<?php echo esc_attr($value); ?>%">
                <div class="pr-meter" <?php if($rated): ?>role="meter" aria-label="<?php echo esc_attr($title); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr($value); ?>"<?php else: ?>aria-label="Not rated"<?php endif; ?>>
                    <span class="pr-meter-fill"></span>
                    <span class="pr-value"><?php echo $rated ? tp_e($value). '%' : 'N/A'; ?></span>
                </div>
                <strong class="pr-chart-label"><?php echo tp_e($title); ?></strong>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="pr-skill-descriptions">
            <?php $icons=array('HTML'=>'</>','CSS'=>'CSS','HTML & CSS'=>'</>','JavaScript'=>'JS','PHP'=>'PHP','Photoshop'=>'Ps','Databases'=>'DB','MySQL'=>'DB','UI Design'=>'UI','Networking'=>'NW'); foreach($m['skills'] as $title=>$desc): ?>
                <div class="pr-skill-description"><span class="pr-symbol" aria-hidden="true"><?php echo tp_e($icons[$title] ?? '✳'); ?></span><div><strong><?php echo tp_e($title); ?></strong><p><?php echo tp_e($desc); ?></p></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php tp_render_services($m['services'] ?? array(), true); ?>
<?php tp_render_interests($m['interests'] ?? array()); ?>
<section class="tp-section pr-gallery" id="gallery">
    <?php echo tp_section_head('06 / GALLERY','Gallery','A collection of moments, academic activities, and personal experiences.'); ?>
    <div class="pr-gallery-grid">
        <?php foreach(($m['gallery'] ?? array()) as $index=>$photo):
            $url = !empty($photo['url']) ? esc_url($photo['url'], array('http','https')) : '';
            $caption = $photo['caption'] ?? 'Gallery photo';
        ?>
            <figure class="pr-gallery-item <?php echo $url ? 'has-photo' : 'is-placeholder'; ?>">
                <?php if($url): ?>
                    <a href="<?php echo $url; ?>"
   class="tp-gallery-open"
   aria-haspopup="dialog"
   aria-label="<?php echo esc_attr('View full photo: '.$caption); ?>">
                        <img src="<?php echo $url; ?>" alt="<?php echo esc_attr($caption); ?>" loading="lazy" decoding="async">
                    </a>
                <?php else: ?>
                    <div class="pr-gallery-placeholder">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="m3 17 5-5 4 4 3-3 6 6"/></svg>
                        <span>Photo <?php echo tp_e(str_pad((string)($index+1),2,'0',STR_PAD_LEFT)); ?></span><small>Add gallery photo</small>
                    </div>
                <?php endif; ?>
                <?php if($url && !empty($caption)): ?><figcaption><?php echo tp_e($caption); ?></figcaption><?php endif; ?>
            </figure>
        <?php endforeach; ?>
    </div>
</section>
<?php tp_render_member_shortcuts($key, $all); ?>
<section class="tp-section pr-contact" id="contact">
    <div class="pr-contact-inner">
        <h2>Contact Me</h2>
        <p class="pr-quote">“<?php echo tp_e($m['contact_verse']); ?>” — <?php echo tp_e($m['verse_reference']); ?></p>
        <div class="pr-socials" aria-label="Contact links">
            <?php
            $socials = array(
                'Facebook' => !empty($m['facebook']) ? esc_url($m['facebook'], array('http','https')) : '',
                'Instagram' => !empty($m['instagram']) ? esc_url($m['instagram'], array('http','https')) : '',
                'Email' => filter_var($m['email'] ?? '', FILTER_VALIDATE_EMAIL) ? esc_url('mailto:'.$m['email']) : '',
            );
            foreach($socials as $label=>$href):
                $available = !empty($href);
                if($available): ?>
                    <a href="<?php echo $href; ?>" aria-label="<?php echo esc_attr($label); ?>" title="<?php echo esc_attr($label); ?>"<?php if($label!=='Email'): ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>>
                <?php else: ?>
                    <span class="pr-social-unset" role="link" aria-disabled="true" aria-label="<?php echo esc_attr($label.' — not yet configured'); ?>" title="<?php echo esc_attr($label.' — add your link'); ?>">
                <?php endif; ?>
                <?php if($label==='Facebook'): ?><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 21v-8h3l.5-4H14V7c0-1 .4-2 2-2h2V2h-3c-3 0-5 2-5 5v2H7v4h3v8z"/></svg>
                <?php elseif($label==='Instagram'): ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                <?php else: ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg><?php endif; ?>
                <?php if($available): ?></a><?php else: ?></span><?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php if(in_array('', $socials, true)): ?><p class="pr-social-note">Some contact links are not yet available.</p><?php endif; ?>
        <footer class="pr-copyright"><p>© <?php echo tp_e(gmdate('Y')); ?> The Creative Stack. All rights reserved.</p><small>Personal portfolio of <?php echo tp_e($m['name']); ?></small></footer>
    </div>
</section>
