<?php
/** Standalone personal portfolio template. The shortcode supplies its own header/footer. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$member = get_queried_object()->post_name;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'tp-member-page' ); ?>>
<?php wp_body_open(); ?>
<?php echo tp_member_portfolio_shortcode( array( 'member' => $member ) ); ?>
<?php wp_footer(); ?>
</body>
</html>
