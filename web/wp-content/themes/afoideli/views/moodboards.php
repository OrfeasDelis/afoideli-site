<?php
/**
 * The Moodboards page's main element (inc/moodboards.php). The studio (the board and its panel) is drawn by
 * assets/js/moodboards.js from the visitor's browser alone; the first HTML holds its heading and explanation, and the
 * catalogue of collections a board takes from: a plain search form, one batch of cards as plain links, a plain link to
 * the next page.
 *
 * @package afoideli
 * @var array $afoideli_mb afoideli_mbpage_model().
 */

defined( 'ABSPATH' ) || exit;

$afoideli_w = $afoideli_mb['words'];
?>
<div class="mb" data-mb>
	<section class="mb-studio" aria-labelledby="mb-title">
		<div class="mb-composition" data-mb-composition>
			<p class="mb-noscript" data-mb-noscript><?php echo esc_html( $afoideli_w['noscript'] ); ?></p>
		</div>
		<div class="mb-mix">
			<h1 id="mb-title" class="mb-title" tabindex="-1"><?php echo esc_html( $afoideli_w['title'] ); ?></h1>
			<p class="mb-intro"><?php echo esc_html( $afoideli_w['intro'] ); ?></p>
			<div class="mb-panel" data-mb-panel hidden></div>
		</div>
	</section>

	<section class="mb-catalogue" id="mb-catalogue" aria-labelledby="mb-catalogue-title">
		<div class="mb-catalogue-head">
			<h2 id="mb-catalogue-title" class="mb-h2"><?php echo esc_html( $afoideli_w['catalogue'] ); ?></h2>
			<p class="mb-count" data-mb-count><?php echo esc_html( $afoideli_mb['count'] ); ?></p>
		</div>
		<form class="mb-filters" method="get" action="<?php echo esc_url( $afoideli_mb['action'] ); ?>" role="search" data-mb-filters>
			<label class="mb-search">
				<span class="mb-sr"><?php echo esc_html( $afoideli_w['search_label'] ); ?></span>
				<input type="search" name="q" value="<?php echo esc_attr( $afoideli_mb['filters']['q'] ); ?>" placeholder="<?php echo esc_attr( $afoideli_w['search'] ); ?>" autocomplete="off" maxlength="100">
			</label>
			<label class="mb-select">
				<span class="mb-sr"><?php echo esc_html( $afoideli_w['category'] ); ?></span>
				<select name="category">
					<option value=""><?php echo esc_html( $afoideli_w['all_categories'] ); ?></option>
					<?php foreach ( $afoideli_mb['facets']['categories'] as $afoideli_option ) : ?>
						<option value="<?php echo esc_attr( $afoideli_option['id'] ); ?>"<?php selected( $afoideli_option['id'], $afoideli_mb['filters']['category'] ); ?>><?php echo esc_html( $afoideli_option['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="mb-select">
				<span class="mb-sr"><?php echo esc_html( $afoideli_w['brand'] ); ?></span>
				<select name="brand">
					<option value=""><?php echo esc_html( $afoideli_w['all_brands'] ); ?></option>
					<?php foreach ( $afoideli_mb['facets']['brands'] as $afoideli_option ) : ?>
						<option value="<?php echo esc_attr( $afoideli_option['id'] ); ?>"<?php selected( $afoideli_option['id'], $afoideli_mb['filters']['brand'] ); ?>><?php echo esc_html( $afoideli_option['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<button type="submit" class="mb-btn"><?php echo esc_html( $afoideli_w['apply'] ); ?></button>
			<?php if ( '' !== $afoideli_mb['clear'] ) : ?>
				<a class="mb-link" href="<?php echo esc_url( $afoideli_mb['clear'] ); ?>"><?php echo esc_html( $afoideli_w['clear'] ); ?></a>
			<?php endif; ?>
		</form>
		<?php if ( array() === $afoideli_mb['cards'] ) : ?>
			<p class="mb-none"><?php echo esc_html( $afoideli_w['none'] ); ?></p>
		<?php else : ?>
			<ul class="mb-cards" data-mb-cards>
				<?php foreach ( $afoideli_mb['cards'] as $afoideli_card ) : ?>
					<li class="mb-card" data-id="<?php echo esc_attr( $afoideli_card['id'] ); ?>">
						<a class="mb-card-link" href="<?php echo esc_url( afoideli_url( $afoideli_card['href'] ) ); ?>">
							<span class="mb-card-picture">
								<?php if ( null !== $afoideli_card['picture'] ) : ?>
									<img src="<?php echo esc_url( $afoideli_card['picture']['url'] ); ?>"<?php echo $afoideli_card['picture']['attrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by afoideli_family_srcset_attrs(). ?> width="<?php echo (int) $afoideli_card['picture']['width']; ?>" height="<?php echo (int) $afoideli_card['picture']['height']; ?>" alt="<?php echo esc_attr( $afoideli_card['picture']['alt'] ); ?>" loading="<?php echo $afoideli_card['picture']['lazy'] ? 'lazy' : 'eager'; ?>" decoding="async">
									<?php if ( $afoideli_card['picture']['photo'] ) : ?>
										<span class="mb-label"><?php echo esc_html( $afoideli_w['photo'] ); ?></span>
									<?php endif; ?>
								<?php endif; ?>
							</span>
							<span class="mb-card-text">
								<span class="mb-card-brand"><?php echo esc_html( $afoideli_card['brand'] ); ?></span>
								<span class="mb-card-name"><?php echo esc_html( $afoideli_card['name'] ); ?></span>
								<?php if ( '' !== $afoideli_card['match'] ) : ?>
									<span class="mb-card-line"><?php echo esc_html( $afoideli_card['match'] ); ?></span>
								<?php else : ?>
									<span class="mb-card-line"><?php echo esc_html( $afoideli_card['photo_only'] ? $afoideli_w['photo_only'] : $afoideli_card['categories'] ); ?></span>
								<?php endif; ?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( '' !== $afoideli_mb['next'] ) : ?>
			<p class="mb-more"><a class="mb-btn" href="<?php echo esc_url( $afoideli_mb['next'] ); ?>" data-mb-next><?php echo esc_html( $afoideli_w['next'] ); ?></a></p>
		<?php endif; ?>
	</section>
	<script type="application/json" id="mb-data"><?php echo wp_json_encode( $afoideli_mb['data'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON with every markup character escaped. ?></script>
</div>
