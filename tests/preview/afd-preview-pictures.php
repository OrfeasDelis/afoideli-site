<?php
/**
 * For the browser preview only (blueprint.json, docs/runbook.md, "Preview in the browser"): never deployed. The sixteen
 * kitchen pictures of D-230 are the approved design's own files, which the picture store holds only once the owner has
 * uploaded them. Until then the preview copies them from the design's folders and shows them in the store's place, whole at
 * every width. A picture the store holds by then is shown just the same. To be removed, with its three steps of
 * blueprint.json, once `npm run media:widths -- --check-store` finds them all.
 */

// The preview opens signed in: without WordPress's bar the page stands as a visitor sees it.
add_filter( 'show_admin_bar', '__return_false' );

add_action(
	'template_redirect',
	static function () {
		$files = array(
			'poetica/interior'            => 'rooms/arch.webp',
			'poetica/detail-pecan-ash'    => 'doors/detail-pecan-ash.webp',
			'poetica/detail-ribbed-glass' => 'doors/detail-ribbed-glass.webp',
			'poetica/detail-rice-ash'     => 'doors/detail-rice-ash.webp',
			'poetica/detail-iron-grey-ash' => 'doors/detail-iron-grey-ash.webp',
			'scavolini-poetica-1/portrait' => 'rooms/garden.webp',
			'scavolini-poetica-5/detail'  => 'rooms/table.webp',
		);
		foreach ( array( '1', '2', '3', '3-1', '4', '4-1', '5', '6', '7' ) as $kitchen ) {
			$files[ 'scavolini-poetica-' . $kitchen . '/room' ] = 'rooms/' . $kitchen . '.webp';
		}
		ob_start(
			static function ( $html ) use ( $files ) {
				// The pictures the page draws, not the scripts' data: a saved item keeps the store's address.
				$parts = preg_split( '#(<script\b.*?</script>)#s', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
				foreach ( $parts as $i => $part ) {
					if ( 0 === $i % 2 ) {
						$parts[ $i ] = preg_replace_callback(
							'#https://[a-z0-9]+\.public\.blob\.vercel-storage\.com/media/scavolini/([a-z0-9-]+/[a-z-]+?)(?:\.w[0-9]+)?\.webp#',
							static fn( $match ) => isset( $files[ $match[1] ] ) ? home_url( '/afd-preview-media/' . $files[ $match[1] ] ) : $match[0],
							$part
						);
					}
				}
				// What a script draws from the store's address (the saved list, a search result) is replaced when it fails.
				$script = '<script>(()=>{const files=' . wp_json_encode( $files ) . ',base=' . wp_json_encode( home_url( '/afd-preview-media/' ) ) . ';'
					. 'document.addEventListener("error",(event)=>{const img=event.target;const name=img instanceof HTMLImageElement&&/\\/media\\/scavolini\\/([a-z0-9-]+\\/[a-z-]+?)(?:\\.w[0-9]+)?\\.webp$/.exec(img.currentSrc||img.src);'
					. 'if(!name||!files[name[1]])return;event.stopImmediatePropagation();img.removeAttribute("srcset");img.src=base+files[name[1]];},true);})();</script>';
				return str_replace( '</head>', $script . '</head>', implode( '', $parts ) );
			}
		);
	},
	0
);
