<?php
/**
 * The main element of a category, or a use, that holds nothing yet (docs/design/pages/CATALOGUE_CATEGORY.md, "D-223"),
 * printed from afoideli_catviews_ask_page(): its name, its photograph where one is approved, the question to the
 * showroom about exactly it, and wellness's uses.
 *
 * Expects $afoideli_ce, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_uses      = $afoideli_ce['uses'];
$afoideli_uses_l    = $afoideli_ce['labels'];
$afoideli_uses_name = $afoideli_ce['parent'];
$afoideli_uses_lang = $afoideli_ce['lang'];
$afoideli_ce_pic    = $afoideli_ce['picture'];
?><main id="main" class="site-main td cc cu ce" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="td-in">
	<div class="td-top"><nav class="td-trail type-body-sm" aria-label="<?php echo esc_attr( $afoideli_ce['trail'] ); ?>"><?php foreach ( $afoideli_ce['crumbs'] as $afoideli_ce_i => $afoideli_ce_step ) : ?><?php echo $afoideli_ce_i > 0 ? ' <span aria-hidden="true">/</span> ' : ''; ?><?php echo null === $afoideli_ce_step['path'] ? '<span aria-current="page">' . esc_html( $afoideli_ce_step['label'] ) . '</span>' : '<a href="' . esc_url( afoideli_url( $afoideli_ce_step['path'] ) ) . '">' . esc_html( $afoideli_ce_step['label'] ) . '</a>'; ?><?php endforeach; ?></nav></div>
	<div class="ce-screen<?php echo null === $afoideli_ce_pic ? '' : ' ce-screen--photo'; ?>">
	<?php if ( null !== $afoideli_ce_pic ) : ?>
		<figure><img src="<?php echo esc_url( $afoideli_ce_pic['url'] ); ?>" width="<?php echo (int) $afoideli_ce_pic['width']; ?>" height="<?php echo (int) $afoideli_ce_pic['height']; ?>" alt="<?php echo esc_attr( $afoideli_ce_pic['alt'] ); ?>" fetchpriority="high" decoding="async"<?php echo ! empty( $afoideli_ce_pic['position'] ) ? ' style="object-position:' . esc_attr( $afoideli_ce_pic['position'] ) . '"' : ''; ?>><?php if ( null !== $afoideli_ce['credit'] ) : ?><figcaption><a href="<?php echo esc_url( $afoideli_ce['credit']['href'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $afoideli_ce['credit']['text'] ); ?></a></figcaption><?php endif; ?></figure>
	<?php endif; ?>
		<div><h1 class="cu-title"><?php echo esc_html( $afoideli_ce['name'] ); ?></h1>
			<p><?php echo esc_html( $afoideli_ce['lead'] ); ?></p>
			<a class="ce-ask" href="<?php echo esc_attr( afoideli_url( $afoideli_ce['href'] ) ); ?>"><?php echo esc_html( $afoideli_ce['ask'] ); ?></a></div>
	</div>
<?php
if ( array() !== $afoideli_uses ) {
	include get_template_directory() . '/views/use-cards.php';
}
?>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_ce['assist'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
</main>
