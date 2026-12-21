<?php
/**
 * ============================================================
 * PERSONAL PORTFOLIO CONTENT — EASY EDIT AREA
 * ============================================================
 * Edit the details inside the matching member section:
 *   1. CHLOE
 *   2. JOHN BRYAN
 *   3. KEZIYAH
 *
 * This file controls the words and information on each
 * individual portfolio. It does NOT control the design.
 * Design is in assets/css/members/ (one file per person).
 *
 * Keep the array keys, quotation marks, and commas in place.
 * ============================================================
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tp_member_data() {
    return array(
        'chloe'      => require get_theme_file_path( 'inc/members/chloe.php' ),
        'john-bryan' => require get_theme_file_path( 'inc/members/john-bryan.php' ),
        'keziyah'    => require get_theme_file_path( 'inc/members/keziyah.php' ),
    );
}
