<?php
/**
 * The main element of the sanitary category page and of each sub-category's page
 * (docs/design/pages/SANITARY_CATEGORY.md), printed from its model (afoideli_sanitary_model() in
 * inc/sanitary-category.php). The structure, class names and data attributes are those of the approved proposal
 * (docs/design/proposals/sanitary-category/), so that its script ports without changing this markup; every text and
 * number comes from the records, every interface word from afoideli_sanitary_labels() or the site's messages. Without
 * script the page is complete: every collection and every product of the page is a card with a link to its own page,
 * each product's finishes are a native disclosure, and the sub-categories are plain links.
 *
 * Expects $afoideli_sanitary, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_san_m     = $afoideli_sanitary;
$afoideli_san_l     = $afoideli_san_m['labels'];
$afoideli_san_lists = $afoideli_san_m['lists'];
$afoideli_san_first = true;
$afoideli_san_close = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg>';
$afoideli_san_plus  = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 3.5v13M3.5 10h13"></path></svg>';

/**
 * A card's picture in its frame, or the frame's placeholder with its words.
 *
 * @param array  $picture afoideli_tiles_picture().
 * @param string $frame   The frame's classes.
 * @param bool   $first   Whether it is the first picture of the page (loaded at once).
 * @param string $pending «Εικόνα σε αναμονή».
 */
$afoideli_san_media = static function ( $picture, $frame, $first, $pending ) {
	if ( '' === $picture['url'] ) {
		echo '<div class="ad-media ' . esc_attr( $frame ) . ' ad-media--empty"><span class="ad-media__msg">' . esc_html( $pending ) . '</span></div>';
		return;
	}
	echo '<div class="ad-media ' . esc_attr( $frame ) . '"><img src="' . esc_url( $picture['url'] ) . '"';
	if ( $picture['width'] > 0 && $picture['height'] > 0 ) {
		echo ' width="' . esc_attr( (string) $picture['width'] ) . '" height="' . esc_attr( (string) $picture['height'] ) . '"';
	}
	echo ' alt="' . esc_attr( $picture['alt'] ) . '"';
	echo $first ? ' fetchpriority="high" loading="eager"' : ' loading="lazy"';
	echo ' decoding="async"';
	if ( '' !== $picture['position'] ) {
		echo ' style="object-position:' . esc_attr( $picture['position'] ) . '"';
	}
	echo '></div>';
};

/**
 * A sample in its square frame (the proposal's `.tone`): decorative, its name printed beside it.
 *
 * @param string $src  The sample's address.
 * @param int    $size Its width and height.
 */
$afoideli_san_tone = static function ( $src, $size ) {
	if ( '' === $src ) {
		return;
	}
	echo '<picture class="tone"><img src="' . esc_url( $src ) . '" width="' . esc_attr( (string) $size ) . '" height="' . esc_attr( (string) $size ) . '" alt="" loading="lazy"></picture>';
};

/**
 * The options of one inline group of checkboxes.
 *
 * @param array<string, string> $choices Value → words.
 */
$afoideli_san_checks = static function ( $choices ) {
	foreach ( $choices as $afoideli_san_value => $afoideli_san_text ) {
		echo '<label class="ad-check"><input type="checkbox" value="' . esc_attr( (string) $afoideli_san_value ) . '"><span class="ad-check__text">' . esc_html( (string) $afoideli_san_text ) . '</span><span class="ad-check__n"></span></label>';
	}
};

$afoideli_san_sub   = $afoideli_san_m['sub'];
$afoideli_san_order = null === $afoideli_san_sub ? array( 'collections', 'products' ) : array( 'products', 'collections' );
$afoideli_san_count = array(
	'collections' => count( $afoideli_san_m['collections'] ),
	'products'    => count( $afoideli_san_m['products'] ),
);
$afoideli_san_main  = array_filter(
	array(
		'line'   => $afoideli_san_l['line'],
		'finish' => $afoideli_san_l['finish'],
		'kind'   => $afoideli_san_l['kind'],
		'mount'  => $afoideli_san_l['mount'],
	),
	static function ( $key ) use ( $afoideli_san_lists ) {
		return array() !== $afoideli_san_lists[ $key ];
	},
	ARRAY_FILTER_USE_KEY
);
$afoideli_san_extra = array() !== $afoideli_san_lists['maker'] || array() !== $afoideli_san_lists['set'];
?><main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0"><div class="tiles sanitary ad-wrap" data-plural="<?php echo esc_attr( $afoideli_san_l['plural'] ); ?>" data-single="<?php echo esc_attr( $afoideli_san_l['single'] ); ?>" data-remove="<?php echo esc_attr( $afoideli_san_l['remove'] ); ?>" data-columns="<?php echo esc_attr( $afoideli_san_l['columns'] ); ?>">
<nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_san_m['trail'] ); ?>"><ol>
	<li class="crumb-parent"><a href="<?php echo esc_url( afoideli_url( $afoideli_san_m['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_san_m['home']['label'] ); ?></a></li><?php if ( null !== $afoideli_san_sub ) : ?><li class="crumb-parent"><a href="<?php echo esc_url( afoideli_url( $afoideli_san_m['base'] ) ); ?>"><?php echo esc_html( $afoideli_san_m['name'] ); ?></a></li><?php endif; ?>
	<li aria-current="page"><span><?php echo esc_html( null === $afoideli_san_sub ? $afoideli_san_m['name'] : $afoideli_san_sub['name'] ); ?></span></li>
</ol></nav>
<header class="tiles-head">
	<h1 class="type-h1"><?php echo esc_html( $afoideli_san_m['name'] ); ?><?php if ( null !== $afoideli_san_sub ) : ?> <span><?php echo esc_html( $afoideli_san_sub['name'] ); ?></span><?php endif; ?></h1>
	<?php if ( ! $afoideli_san_m['empty'] ) : ?>
	<div class="tiles-sizes tiles-js" role="group" aria-label="<?php echo esc_attr( $afoideli_san_l['card_size'] ); ?>">
		<button type="button" aria-label="<?php echo esc_attr( $afoideli_san_l['larger'] ); ?>" title="<?php echo esc_attr( $afoideli_san_l['larger'] ); ?>"></button>
		<button type="button" aria-label="<?php echo esc_attr( $afoideli_san_l['smaller'] ); ?>" title="<?php echo esc_attr( $afoideli_san_l['smaller'] ); ?>"></button>
		<span class="ad-sr" role="status"></span>
	</div>
	<?php endif; ?>
</header>
<div class="tiles-index">
	<nav class="tiles-looks" aria-label="<?php echo esc_attr( $afoideli_san_m['name'] ); ?>">
		<?php foreach ( $afoideli_san_m['links'] as $afoideli_san_link ) : ?>
		<a class="type-caption" href="<?php echo esc_url( afoideli_url( $afoideli_san_link['path'] ) ); ?>"<?php echo $afoideli_san_link['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $afoideli_san_link['label'] ); ?></a>
		<?php endforeach; ?>
	</nav>
</div>
<?php if ( $afoideli_san_m['empty'] ) : ?>
<section class="empty-range">
	<h2 class="type-h3"><?php echo esc_html( afoideli_sanitary_none( $afoideli_san_m ) ); ?></h2>
	<a class="ad-btn" href="<?php echo esc_url( afoideli_url( $afoideli_san_m['base'] ) ); ?>"><?php echo esc_html( $afoideli_san_l['back_all'] ); ?></a>
</section>
<?php else : ?>
<div class="tiles-tools tiles-js">
	<div class="tiles-tabs" role="tablist" aria-label="<?php echo esc_attr( $afoideli_san_l['views'] ); ?>">
	<?php foreach ( $afoideli_san_order as $afoideli_san_at => $afoideli_san_view ) : ?>
		<button type="button" id="by-<?php echo esc_attr( $afoideli_san_view ); ?>" role="tab" aria-selected="<?php echo 0 === $afoideli_san_at ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $afoideli_san_view ); ?>" tabindex="<?php echo 0 === $afoideli_san_at ? '0' : '-1'; ?>"><?php echo esc_html( $afoideli_san_l[ $afoideli_san_view ] ); ?> <span class="type-caption"><?php echo esc_html( (string) $afoideli_san_count[ $afoideli_san_view ] ); ?></span></button>
	<?php endforeach; ?>
	</div>
	<button type="button" class="ad-btn" id="filters" aria-expanded="false" aria-controls="advanced"><?php if ( $afoideli_san_extra ) : ?><span><?php echo esc_html( $afoideli_san_l['more'] ); ?></span><?php echo esc_html( mb_strtolower( $afoideli_san_l['filters'], 'UTF-8' ) ); ?><?php else : ?><?php echo esc_html( $afoideli_san_l['search'] ); ?><?php endif; ?></button>
</div>
<div class="tiles-js" id="criteria" role="region" aria-label="<?php echo esc_attr( $afoideli_san_l['filters'] ); ?>">
	<div class="filter-main" id="advanced" aria-labelledby="filters" role="group" hidden>
		<?php if ( array() !== $afoideli_san_lists['maker'] ) : ?>
		<fieldset class="ad-fieldset" data-key="maker">
			<legend><?php echo esc_html( $afoideli_san_l['maker'] ); ?></legend>
			<div id="options-maker">
				<div class="tiles-options"><?php $afoideli_san_checks( $afoideli_san_lists['maker'] ); ?></div>
				<p class="ad-caption none" hidden><?php echo esc_html( $afoideli_san_l['no_options'] ); ?></p>
			</div>
		</fieldset>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_san_lists['set'] ) : ?>
		<div class="collection-picker" data-key="set">
			<button type="button" class="ad-field" id="fold-set" aria-expanded="false" aria-controls="options-set"><span class="ad-field__label"><?php echo esc_html( $afoideli_san_l['set'] ); ?></span> <span class="ad-input"><span data-default="<?php echo esc_attr( $afoideli_san_l['all_sets'] ); ?>"><?php echo esc_html( $afoideli_san_l['all_sets'] ); ?></span><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M5 8l5 5 5-5"></path></svg></span></button>
			<div id="options-set" role="group" aria-labelledby="fold-set" hidden>
				<div class="tiles-options"><?php $afoideli_san_checks( $afoideli_san_lists['set'] ); ?></div>
				<p class="ad-caption none" hidden><?php echo esc_html( $afoideli_san_l['no_options'] ); ?></p>
			</div>
		</div>
		<?php endif; ?>
		<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_san_l['query'] ); ?></span><input id="query" type="search" class="ad-input" autocomplete="off"<?php echo '' !== $afoideli_san_m['example'] ? ' placeholder="' . esc_attr( $afoideli_san_m['example'] ) . '"' : ''; ?>></label>
		<button type="button" class="ad-btn" data-apply><?php echo esc_html( $afoideli_san_l['apply'] ); ?></button>
	</div>
	<?php if ( array() !== $afoideli_san_main ) : ?>
	<div class="filter-extra">
		<?php foreach ( $afoideli_san_main as $afoideli_san_key => $afoideli_san_title ) : ?>
		<div class="inline-group" data-key="<?php echo esc_attr( $afoideli_san_key ); ?>">
			<button type="button" class="facet-toggle" id="fold-<?php echo esc_attr( $afoideli_san_key ); ?>" aria-expanded="false" aria-controls="options-<?php echo esc_attr( $afoideli_san_key ); ?>"><span><?php echo esc_html( $afoideli_san_title ); ?></span><?php echo 'finish' === $afoideli_san_key ? '<span class="swatches hint" aria-hidden="true"></span>' : ''; ?><small class="type-caption"></small></button>
			<div id="options-<?php echo esc_attr( $afoideli_san_key ); ?>" role="group" aria-labelledby="fold-<?php echo esc_attr( $afoideli_san_key ); ?>" hidden>
				<?php if ( 'line' === $afoideli_san_key || 'finish' === $afoideli_san_key ) : ?>
				<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_san_l[ 'search_' . $afoideli_san_key ] ); ?></span><input type="search" class="ad-input" autocomplete="off"></label>
				<?php endif; ?>
				<div class="tiles-options">
				<?php
				if ( 'line' === $afoideli_san_key ) {
					$afoideli_san_choices = array();
					foreach ( $afoideli_san_lists['line'] as $afoideli_san_text ) {
						$afoideli_san_choices[ $afoideli_san_m['line_ids'][ $afoideli_san_text ] ] = $afoideli_san_text;
					}
					$afoideli_san_checks( $afoideli_san_choices );
				} elseif ( 'finish' === $afoideli_san_key ) {
					$afoideli_san_maker = null;
					foreach ( $afoideli_san_lists['finish'] as $afoideli_san_finish ) {
						if ( $afoideli_san_finish['maker'] !== $afoideli_san_maker ) {
							$afoideli_san_maker = $afoideli_san_finish['maker'];
							echo '<p class="type-brand-label maker">' . esc_html( $afoideli_san_finish['name'] ) . '</p>';
						}
						echo '<label class="ad-check"><input type="checkbox" value="' . esc_attr( (string) $afoideli_san_finish['id'] ) . '"><span class="ad-check__text">' . esc_html( $afoideli_san_finish['text'] ) . '</span><span class="samples">';
						$afoideli_san_tone( $afoideli_san_finish['sample'], 32 );
						echo '</span><span class="ad-check__n"></span></label>';
					}
				} else {
					$afoideli_san_checks( $afoideli_san_lists[ $afoideli_san_key ] );
				}
				?>
				</div>
				<p class="ad-caption none" hidden><?php echo esc_html( $afoideli_san_l['no_options'] ); ?></p>
				<button type="button" class="ad-btn" data-done><?php echo esc_html( $afoideli_san_l['apply'] ); ?></button>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div>
<div class="tiles-active" hidden>
	<div class="ad-chiprow"></div>
	<span class="ad-caption finish-note" hidden><?php echo esc_html( $afoideli_san_l['finish_note'] ); ?></span>
	<button type="button" class="ad-btn" data-clear><?php echo esc_html( $afoideli_san_l['clear'] ); ?></button>
</div>
<p class="ad-sr" id="updates" role="status" aria-atomic="true"></p>
<div id="empty" hidden><p class="type-body-lg"><?php echo esc_html( $afoideli_san_l['empty'] ); ?></p></div>
	<?php foreach ( $afoideli_san_order as $afoideli_san_view ) : ?>
		<?php if ( 'collections' === $afoideli_san_view ) : ?>
<section class="tiles-panel" id="collections" aria-labelledby="collections-heading">
	<h2 class="ad-h3" id="collections-heading"><?php echo esc_html( $afoideli_san_l['collections'] ); ?></h2>
	<div class="ad-grid ad-grid--collections">
			<?php foreach ( $afoideli_san_m['collections'] as $afoideli_san_c ) : ?>
<article class="ad-card ad-card--collection" data-id="<?php echo esc_attr( $afoideli_san_c['id'] ); ?>" data-set="<?php echo esc_attr( $afoideli_san_c['id'] ); ?>" data-maker="<?php echo esc_attr( $afoideli_san_c['brand']['id'] ); ?>">
	<div class="ad-card__media">
				<?php
				$afoideli_san_media( $afoideli_san_c['picture'], 'ad-media--4x5', $afoideli_san_first && '' !== $afoideli_san_c['picture']['url'], $afoideli_san_l['pending'] );
				$afoideli_san_first = $afoideli_san_first && '' === $afoideli_san_c['picture']['url'];
				?>
	</div>
	<div class="ad-card__body"><p class="ad-card__brand" id="brand-<?php echo esc_attr( $afoideli_san_c['id'] ); ?>"><?php echo esc_html( $afoideli_san_c['brand']['name'] ); ?></p><h3 class="ad-card__name" id="title-<?php echo esc_attr( $afoideli_san_c['id'] ); ?>"><a href="<?php echo esc_url( afoideli_url( $afoideli_san_c['path'] ) ); ?>" aria-describedby="brand-<?php echo esc_attr( $afoideli_san_c['id'] ); ?>"><?php echo esc_html( $afoideli_san_c['name'] ); ?></a></h3><?php if ( '' !== $afoideli_san_c['designer'] ) : ?><p class="ad-caption designer"><?php echo esc_html( $afoideli_san_c['designer'] ); ?></p><?php endif; ?><?php if ( '' !== $afoideli_san_c['summary'] ) : ?><p class="ad-card__desc"><?php echo esc_html( $afoideli_san_c['summary'] ); ?></p><?php endif; ?>
		<div class="range-action">
			<?php if ( $afoideli_san_c['count'] > 0 ) : ?>
			<button type="button" class="view-range tiles-js" aria-describedby="title-<?php echo esc_attr( $afoideli_san_c['id'] ); ?>"><span><?php echo esc_html( afoideli_sanitary_count( $afoideli_san_l, 'products', $afoideli_san_c['count'] ) ); ?></span></button>
			<noscript><span class="ad-caption"><?php echo esc_html( afoideli_sanitary_count( $afoideli_san_l, 'products', $afoideli_san_c['count'] ) ); ?></span></noscript>
			<?php endif; ?>
			<?php if ( array() !== $afoideli_san_c['swatches'] ) : ?>
			<span class="swatches" aria-hidden="true">
				<?php
				foreach ( $afoideli_san_c['swatches'] as $afoideli_san_src ) {
					$afoideli_san_tone( $afoideli_san_src, 24 );
				}
				?>
			</span>
			<?php endif; ?>
		</div>
	</div>
</article>
			<?php endforeach; ?>
	</div>
	<div class="tiles-more" hidden><button type="button" class="ad-btn"><?php echo esc_html( $afoideli_san_l['more_c'] ); ?></button><span class="ad-caption"></span></div>
</section>
		<?php else : ?>
<section class="tiles-panel" id="products" aria-labelledby="products-heading">
	<h2 class="ad-h3" id="products-heading"><?php echo esc_html( $afoideli_san_l['products'] ); ?></h2>
	<div class="ad-grid ad-grid--models">
			<?php foreach ( $afoideli_san_m['products'] as $afoideli_san_p ) : ?>
<article class="ad-card ad-card--model" data-id="<?php echo esc_attr( $afoideli_san_p['id'] ); ?>" data-set="<?php echo esc_attr( $afoideli_san_p['set'] ); ?>" data-maker="<?php echo esc_attr( $afoideli_san_p['brand']['id'] ); ?>" data-line="<?php echo esc_attr( (string) $afoideli_san_p['line_id'] ); ?>"<?php echo '' !== $afoideli_san_p['kind'] ? ' data-kind="' . esc_attr( $afoideli_san_p['kind'] ) . '"' : ''; ?><?php echo array() !== $afoideli_san_p['mounting'] ? ' data-mount="' . esc_attr( implode( ' ', $afoideli_san_p['mounting'] ) ) . '"' : ''; ?>>
	<div class="ad-card__media">
				<?php
				$afoideli_san_media( $afoideli_san_p['picture'], 'ad-media--1x1' . ( $afoideli_san_p['contain'] ? ' ad-media--contain' : '' ), $afoideli_san_first && null !== $afoideli_san_sub && '' !== $afoideli_san_p['picture']['url'], $afoideli_san_l['pending'] );
				$afoideli_san_first = $afoideli_san_first && ( null === $afoideli_san_sub || '' === $afoideli_san_p['picture']['url'] );
				?>
	</div>
	<div class="ad-card__body"><p class="ad-card__brand" id="brand-<?php echo esc_attr( $afoideli_san_p['id'] ); ?>"><?php echo esc_html( $afoideli_san_p['line'] ); ?></p><h3 class="ad-card__name" id="title-<?php echo esc_attr( $afoideli_san_p['id'] ); ?>"><a href="<?php echo esc_url( afoideli_url( $afoideli_san_p['path'] ) ); ?>" aria-describedby="brand-<?php echo esc_attr( $afoideli_san_p['id'] ); ?>"><?php echo esc_html( $afoideli_san_p['name'] ); ?></a></h3><?php if ( '' !== $afoideli_san_p['type'] ) : ?><p class="ad-card__type"><?php echo esc_html( $afoideli_san_p['type'] ); ?></p><?php endif; ?><?php if ( '' !== $afoideli_san_p['facts'] ) : ?><p class="ad-caption product-facts"><?php echo esc_html( $afoideli_san_p['facts'] ); ?></p><?php endif; ?>
				<?php if ( array() !== $afoideli_san_p['finishes'] ) : ?>
				<?php $afoideli_san_n = afoideli_sanitary_count( $afoideli_san_l, 'finish', count( $afoideli_san_p['finishes'] ) ); ?>
		<details class="finishes">
			<summary aria-label="<?php echo esc_attr( $afoideli_san_n . ' · ' . $afoideli_san_p['name'] ); ?>"><span><?php echo esc_html( $afoideli_san_n ); ?></span><span class="swatches" aria-hidden="true">
					<?php
					$afoideli_san_strip = array_values(
						array_filter(
							array_column( $afoideli_san_p['finishes'], 'swatch' ),
							'strlen'
						)
					);
					foreach ( afoideli_sanitary_spaced( $afoideli_san_strip, 5 ) as $afoideli_san_src ) {
						$afoideli_san_tone( $afoideli_san_src, 24 );
					}
					?>
			</span></summary>
			<div class="options">
					<?php
					$afoideli_san_group = null;
					$afoideli_san_open  = false;
					foreach ( $afoideli_san_p['finishes'] as $afoideli_san_f ) {
						if ( ! $afoideli_san_open || $afoideli_san_f['group'] !== $afoideli_san_group ) {
							if ( $afoideli_san_open ) {
								echo '</ul>';
							}
							$afoideli_san_group = $afoideli_san_f['group'];
							if ( '' !== $afoideli_san_group ) {
								echo '<p class="palette-group">' . esc_html( $afoideli_san_group ) . '</p>';
							}
							echo '<ul class="palette">';
							$afoideli_san_open = true;
						}
						echo '<li data-tone="' . esc_attr( (string) $afoideli_san_f['tone'] ) . '" data-option="' . esc_attr( $afoideli_san_f['id'] ) . '">';
						$afoideli_san_tone( $afoideli_san_f['swatch'], 44 );
						echo '<span>' . esc_html( $afoideli_san_f['name'] );
						if ( '' !== $afoideli_san_f['note'] ) {
							echo '<span class="ad-caption">' . esc_html( $afoideli_san_f['note'] ) . '</span>';
						}
						echo '</span></li>';
					}
					if ( $afoideli_san_open ) {
						echo '</ul>';
					}
					?>
			</div>
		</details>
				<?php endif; ?>
	</div>
</article>
			<?php endforeach; ?>
	</div>
	<div class="tiles-more" hidden><button type="button" class="ad-btn"><?php echo esc_html( $afoideli_san_l['more_p'] ); ?></button><span class="ad-caption"></span></div>
</section>
		<?php endif; ?>
	<?php endforeach; ?>
<dialog class="tiles-sheet detail" id="detail" aria-modal="true" aria-labelledby="detail-title">
	<div class="tiles-bar">
		<h2 class="type-h3" id="detail-title"></h2>
		<button type="button" class="ad-iconbtn" data-close aria-label="<?php echo esc_attr( $afoideli_san_l['close'] ); ?>" autofocus><?php echo $afoideli_san_close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<div class="tiles-scroll" tabindex="0">
		<div class="detail-body"></div>
		<div class="detail-items"></div>
	</div>
	<div class="tiles-actions">
		<a class="ad-btn" data-product><?php echo esc_html( $afoideli_san_l['view_product'] ); ?></a>
		<a class="ad-btn" data-collection><?php echo esc_html( $afoideli_san_l['view_set'] ); ?></a>
	</div>
</dialog>
<template id="pending"><span class="ad-media__msg"><?php echo esc_html( $afoideli_san_l['pending'] ); ?></span></template>
<template id="save"><button type="button" class="ad-savebtn site-savebtn" aria-label="<?php echo esc_attr( $afoideli_san_l['save'] ); ?>" aria-pressed="false"><?php echo $afoideli_san_plus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></template>
<?php endif; ?>
</div>
<div class="ad-wrap"><aside class="ad-assist"><?php if ( '' !== $afoideli_san_m['assist']['title'] || '' !== $afoideli_san_m['assist']['body'] ) : ?><div class="ad-stack" style="--ad-stack:8px"><?php if ( '' !== $afoideli_san_m['assist']['title'] ) : ?><h2 class="ad-h3"><?php echo esc_html( $afoideli_san_m['assist']['title'] ); ?></h2><?php endif; ?><?php if ( '' !== $afoideli_san_m['assist']['body'] ) : ?><p class="ad-body-sm ad-measure"><?php echo esc_html( $afoideli_san_m['assist']['body'] ); ?></p><?php endif; ?></div><?php endif; ?><div class="ad-btnrow"><a class="ad-btn ad-btn--secondary" href="<?php echo esc_url( afoideli_url( $afoideli_san_m['assist']['path'] ) ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 4.75h14v12.5H3zM3 8.25h14M6.75 2.5v4M13.25 2.5v4"></path></svg><span><?php echo esc_html( $afoideli_san_m['assist']['action'] ); ?></span></a></div></aside></div>
</main>
