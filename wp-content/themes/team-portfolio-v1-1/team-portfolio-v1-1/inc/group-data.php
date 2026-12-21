<?php
/**
 * ============================================================
 * GROUP PORTFOLIO CONTENT — EDIT THESE THREE PROFILES
 * ============================================================
 * This file controls the name, initials, short description,
 * interests, and tagline shown on the GROUP TEAM CARDS.
 *
 * Individual portfolio text is in inc/member-data.php.
 * Individual designs are in assets/css/members/:
 *   chloe.css | john-bryan.css | keziyah.css
 * ============================================================
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tp_group_members() {
    return array(
        // =============== 1. CHLOE ===============
        array(
            'name'     => 'Chloe Lou D. Brotonel',
            'slug'     => 'chloe',
            'initials' => 'CB',
            'photo'    => trailingslashit( wp_upload_dir()['baseurl'] ) . '2026/11/904770378_1446471410795379_1732662184455618739_n.jpg', // Paste Chloe's WordPress Media Library image URL here
            'intro'    => 'An IT student who enjoys IT work, learning new things, and figuring out how systems connect.',
            'focus'    => 'Programming · Networking',
            'tagline'  => 'Curious mind. Growing every day.',
            'accent'   => 'coral',
        ),

        // =============== 2. JOHN BRYAN ===============
        array(
            'name'     => 'John Bryan T. Mandario',
            'slug'     => 'john-bryan',
            'initials' => 'JM',
            'photo'    => trailingslashit( wp_upload_dir()['baseurl'] ) . '2026/11/bryan.jpg', // Paste Bryan's WordPress Media Library image URL here
            'intro'    => 'An IT student building skills through learning and hands-on projects.',
            'focus'    => 'System Administration · Database · System Analyst',
            'tagline'  => 'Learn, build, improve.',
            'accent'   => 'blue',
        ),

        // =============== 3. KEZIYAH ===============
        array(
            'name'     => 'Keziyah Jarelle C. Lopez',
            'slug'     => 'keziyah',
            'initials' => 'KL',
            'photo'    => trailingslashit( wp_upload_dir()['baseurl'] ) . '2026/11/jarelle.jpg', // Paste Keziyah's WordPress Media Library image URL here
            'intro'    => 'A developing IT professional with a story still being written',
            'focus'    => 'Networking · Information Management · Web projects',
            'tagline'  => 'Code with purpose. Grow with passion.',
            'accent'   => 'teal',
        ),
    );
}
