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
            'photo'    => '', // Paste Chloe's WordPress Media Library image URL here
            'intro'    => 'A developing IT professional with a story still being written.',
            'focus'    => 'Add Chloe’s confirmed technical interests',
            'tagline'  => 'Curious mind. Growing every day.',
            'accent'   => 'coral',
        ),

        // =============== 2. JOHN BRYAN ===============
        array(
            'name'     => 'John Bryan T. Mandario',
            'slug'     => 'john-bryan',
            'initials' => 'JM',
            'photo'    => '', // Paste Bryan's WordPress Media Library image URL here
            'intro'    => 'An IT student building skills through learning and hands-on projects.',
            'focus'    => 'Add Bryan’s confirmed technical interests',
            'tagline'  => 'Learn, build, improve.',
            'accent'   => 'blue',
        ),

        // =============== 3. KEZIYAH ===============
        array(
            'name'     => 'Keziyah Jarelle C. Lopez',
            'slug'     => 'keziyah',
            'initials' => 'KL',
            'photo'    => '', // Paste Keziyah's WordPress Media Library image URL here
            'intro'    => 'A fourth-year BSIT student who enjoys creative IT work, learning new things, and figuring out how systems connect.',
            'focus'    => 'Networking · Information Management · Web projects',
            'tagline'  => 'Code with purpose. Grow with passion.',
            'accent'   => 'teal',
        ),
    );
}
