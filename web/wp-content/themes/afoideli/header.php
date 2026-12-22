<?php
/**
 * The opening of WordPress's own pages: the site's frame (afoideli_frame(), drawn from the records, D-119) up to its
 * opening <main>.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_frame = afoideli_frame();
?><!DOCTYPE html>
<html lang="<?php echo esc_attr( afoideli_lang() ); ?>" class="<?php echo esc_attr( afoideli_html_class() ); ?>"<?php echo afoideli_finish_attribute(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the function. ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>><?php
wp_body_open();
// The frame's views, printed through afoideli_render() only (SPEC.md, section 10).
echo afoideli_render( $afoideli_frame['pre'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo afoideli_render( $afoideli_frame['main'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
