<?php
/**
 * The main element of the Kitchens page (inc/kitchen-category.php), in the structure and class names of the final design
 * (docs/design/proposals/catalogue-category/kitchens/index.html, #159). Every text comes from the listing tables, from
 * content/site/navigation.json or from afoideli_kitcat_labels(). Without script the first photograph stands alone with its
 * credit, and every layout's kitchen, advice and link are printed one under the other.
 *
 * Expects $afoideli_ka, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_ka_l     = $afoideli_ka['labels'];
$afoideli_ka_sizes = afoideli_kitcat_sizes();
$afoideli_ka_views = $afoideli_ka['cover'];
$afoideli_ka_many  = count( $afoideli_ka_views ) > 1;
$afoideli_ka_go    = 1 === count( $afoideli_ka['models'] ) ? afoideli_url( $afoideli_ka['models'][0]['path'] ) : '#models';
$afoideli_ka_lazy  = array( 'pending' => $afoideli_ka_l['pending'] );
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- afoideli_kc_img() and afoideli_kc_icon() escape what they print.
?><main id="main" class="site-main k-page" data-page="kitchens" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="k">
<section class="k-cover<?php echo array() === $afoideli_ka_views ? ' k-cover--plain' : ''; ?>" aria-label="<?php echo esc_attr( $afoideli_ka['name'] ); ?>">
<?php if ( array() !== $afoideli_ka_views ) : ?>
	<div class="k-slides">
	<?php foreach ( $afoideli_ka_views as $afoideli_ka_i => $afoideli_ka_view ) : ?>
		<a href="<?php echo esc_url( afoideli_url( $afoideli_ka_view['path'] ) ); ?>" class="k-slide<?php echo 0 === $afoideli_ka_i ? ' is-active' : ''; ?>" aria-label="<?php echo esc_attr( $afoideli_ka_view['label'] ); ?>" style="--at:<?php echo esc_attr( '' !== $afoideli_ka_view['at'] ? $afoideli_ka_view['at'] : '50% 50%' ); ?>;--up:<?php echo esc_attr( '' !== $afoideli_ka_view['up'] ? $afoideli_ka_view['up'] : ( '' !== $afoideli_ka_view['at'] ? $afoideli_ka_view['at'] : '50% 50%' ) ); ?>"><picture>
		<?php if ( null !== $afoideli_ka_view['portrait'] ) : ?>
			<?php $afoideli_ka_up = afoideli_family_media( $afoideli_ka_view['portrait']['src'] ); ?>
			<source media="(max-aspect-ratio: 4/5)" srcset="<?php echo esc_attr( afoideli_family_srcset( $afoideli_ka_up, $afoideli_ka_view['portrait']['width'] ) ?: $afoideli_ka_up ); ?>" sizes="<?php echo esc_attr( $afoideli_ka_sizes['portrait'] ); ?>">
		<?php endif; ?>
			<?php echo afoideli_kc_img( $afoideli_ka_view['picture'], $afoideli_ka_sizes['cover'], array( 'lazy' => 0 !== $afoideli_ka_i ) ); ?></picture></a>
	<?php endforeach; ?>
	</div>
<?php endif; ?>
	<div class="k-cover-content">
		<h1><?php echo esc_html( $afoideli_ka['name'] ); ?></h1>
		<div class="k-cover-foot">
			<a class="k-link" href="<?php echo esc_url( $afoideli_ka_go ); ?>"><?php echo esc_html( $afoideli_ka_l['explore'] ); ?></a>
<?php if ( array() !== $afoideli_ka_views ) : ?>
			<div class="k-credits" aria-live="polite" aria-atomic="true">
	<?php foreach ( $afoideli_ka_views as $afoideli_ka_i => $afoideli_ka_view ) : ?>
				<a href="<?php echo esc_url( afoideli_url( $afoideli_ka_view['path'] ) ); ?>"<?php echo 0 === $afoideli_ka_i ? ' class="is-active"' : ''; ?> aria-label="<?php echo esc_attr( $afoideli_ka_view['maker'] . ' · ' . $afoideli_ka_view['label'] ); ?>"><?php echo esc_html( $afoideli_ka_view['maker'] ); ?> <i>·</i> <?php echo esc_html( $afoideli_ka_view['model'] ); ?></a>
	<?php endforeach; ?>
			</div>
<?php endif; ?>
<?php if ( $afoideli_ka_many ) : ?>
			<div class="k-pager k-js">
				<span class="k-counter"><span>01</span><i></i><?php echo esc_html( str_pad( (string) count( $afoideli_ka_views ), 2, '0', STR_PAD_LEFT ) ); ?></span>
				<button type="button" class="k-icon" data-step="-1" aria-label="<?php echo esc_attr( $afoideli_ka_l['prev'] ); ?>"><?php echo afoideli_kc_icon( 'prev' ); ?></button>
				<button type="button" class="k-icon" data-step="1" aria-label="<?php echo esc_attr( $afoideli_ka_l['next'] ); ?>"><?php echo afoideli_kc_icon( 'next' ); ?></button>
			</div>
<?php endif; ?>
		</div>
	</div>
</section>
<div id="models">
<?php foreach ( $afoideli_ka['models'] as $afoideli_ka_model ) : ?>
<section class="k-lead k-pad">
	<div class="k-pair<?php echo null === $afoideli_ka_model['detail'] ? ' k-pair--one' : ''; ?>"><a href="<?php echo esc_url( afoideli_url( $afoideli_ka_model['path'] ) ); ?>" aria-label="<?php echo esc_attr( $afoideli_ka_model['name'] ); ?>"><?php echo afoideli_kc_img( $afoideli_ka_model['picture'], $afoideli_ka_sizes['room'], $afoideli_ka_lazy ); ?></a>
	<?php if ( null !== $afoideli_ka_model['detail'] ) : ?>
		<figure><?php echo afoideli_kc_img( $afoideli_ka_model['detail'], $afoideli_ka_sizes['detail'], array( 'alt' => '' ) ); ?><figcaption><?php echo esc_html( $afoideli_ka_model['detail']['name'] ); ?></figcaption></figure>
	<?php endif; ?>
	</div>
	<div class="k-copy">
		<p class="k-rule"><a class="k-brand k-label" href="<?php echo esc_url( afoideli_url( $afoideli_ka_model['maker']['path'] ) ); ?>"><?php echo esc_html( $afoideli_ka_model['maker']['name'] ); ?></a></p>
		<h2><?php echo esc_html( $afoideli_ka_model['name'] ); ?></h2>
	<?php if ( '' !== $afoideli_ka_model['lead'] ) : ?>
		<p><?php echo esc_html( afoideli_family_nbsp( $afoideli_ka_model['lead'] ) ); ?></p>
	<?php endif; ?>
		<a class="k-link" href="<?php echo esc_url( afoideli_url( $afoideli_ka_model['path'] ) ); ?>"><?php echo esc_html( sprintf( $afoideli_ka_l['discover'], $afoideli_ka_model['name'] ) ); ?></a>
	</div>
</section>
<?php endforeach; ?>
</div>
<?php if ( array() !== $afoideli_ka['plans'] ) : ?>
<section class="k-study k-pad" id="plans" aria-labelledby="k-plans-title">
	<div><p class="k-rule k-label"><?php echo esc_html( $afoideli_ka_l['study'] ); ?></p>
		<h2 id="k-plans-title"><?php echo esc_html( $afoideli_ka_l['which'] ); ?></h2>
	<?php if ( count( $afoideli_ka['plans'] ) > 1 ) : ?>
		<fieldset class="k-layout k-js"><legend class="ad-sr"><?php echo esc_html( $afoideli_ka_l['layout'] ); ?></legend>
		<?php foreach ( $afoideli_ka['plans'] as $afoideli_ka_i => $afoideli_ka_plan ) : ?>
			<label><input type="radio" name="plan" value="<?php echo esc_attr( $afoideli_ka_plan['layout'] ); ?>" autocomplete="off"<?php echo 0 === $afoideli_ka_i ? ' checked' : ''; ?>><span><?php echo afoideli_kc_icon( $afoideli_ka_plan['layout'] ); ?><?php echo esc_html( $afoideli_ka_plan['word'] ); ?></span></label>
		<?php endforeach; ?>
		</fieldset>
	<?php endif; ?>
	</div>
	<div class="k-examples" aria-live="polite">
	<?php foreach ( $afoideli_ka['plans'] as $afoideli_ka_i => $afoideli_ka_plan ) : ?>
		<figure data-example="<?php echo esc_attr( $afoideli_ka_plan['layout'] ); ?>"<?php echo 0 === $afoideli_ka_i ? ' class="is-first"' : ''; ?>><a href="<?php echo esc_url( afoideli_url( $afoideli_ka_plan['links'][0]['path'] ) ); ?>"><?php echo afoideli_kc_img( $afoideli_ka_plan['room']['picture'], $afoideli_ka_sizes['plan'], $afoideli_ka_lazy ); ?></a>
			<figcaption><div><noscript><p class="k-plan-word"><?php echo afoideli_kc_icon( $afoideli_ka_plan['layout'] ); ?> <?php echo esc_html( $afoideli_ka_plan['word'] ); ?></p></noscript><h3><?php echo esc_html( $afoideli_ka_plan['room']['model'] ); ?></h3>
		<?php if ( '' !== $afoideli_ka_plan['note'] ) : ?>
				<p><?php echo esc_html( afoideli_family_nbsp( $afoideli_ka_plan['note'] ) ); ?></p>
		<?php endif; ?>
				</div>
		<?php foreach ( $afoideli_ka_plan['links'] as $afoideli_ka_link ) : ?>
				<a class="k-link" href="<?php echo esc_url( afoideli_url( $afoideli_ka_link['path'] ) ); ?>"><?php echo esc_html( $afoideli_ka_link['label'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_ka_plan['word'] ); ?></span></a>
		<?php endforeach; ?>
			</figcaption></figure>
	<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>
<?php $afoideli_ka_invite = $afoideli_ka['invite']; ?>
<section class="k-invite k-pad<?php echo null === $afoideli_ka_invite['room'] ? ' k-invite--one' : ''; ?>" aria-labelledby="k-invite-title">
	<div class="k-copy">
<?php if ( '' !== $afoideli_ka_invite['label'] ) : ?>
		<p class="k-rule k-label"><?php echo esc_html( $afoideli_ka_invite['label'] ); ?></p>
<?php endif; ?>
		<h2 id="k-invite-title"><?php echo esc_html( $afoideli_ka_invite['title'] ); ?></h2>
		<p><?php echo esc_html( afoideli_family_nbsp( $afoideli_ka_invite['text'] ) ); ?></p>
		<a class="k-link" href="#enquiry" data-ask="showroom"><?php echo esc_html( $afoideli_ka_l['appointment'] ); ?></a></div>
<?php if ( null !== $afoideli_ka_invite['room'] ) : ?>
	<a href="<?php echo esc_url( afoideli_url( $afoideli_ka_invite['room']['path'] ) ); ?>" class="k-shot"><?php echo afoideli_kc_img( $afoideli_ka_invite['room']['detail'], $afoideli_ka_sizes['plan'], $afoideli_ka_lazy ); ?><span><?php echo esc_html( $afoideli_ka_invite['room']['maker'] . ' · ' . $afoideli_ka_invite['room']['model'] ); ?></span></a>
<?php endif; ?>
</section>
</div>
<?php
// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
$afoideli_band = $afoideli_ka['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
