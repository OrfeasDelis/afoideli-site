<?php
/** The shared readers and the registry's check of a mapping. */

$good = static function (): array {
	return array(
		'family'    => 'example-category',
		'category'  => 'radiators',
		'version'   => 1,
		'page_type' => 'category',
		'kinds'     => array( 'product' => 'product' ),
		'facets'    => array(
			'maker' => array(
				'id'    => 1,
				'label' => array(
					'el' => 'Εργοστάσιο',
					'en' => 'Brand',
				),
			),
		),
		'reads'     => array( 'product' => array( 'name' ) ),
		'project'   => 'strval',
		'rank'      => 'strval',
	);
};

return array(
	'a text is read in its language, with Greek as the fallback' => static function () {
		afd_same( 'Ματ', afoideli_listing_text( array( 'el' => 'Ματ', 'en' => 'Matt' ), 'el' ) );
		afd_same( 'Matt', afoideli_listing_text( array( 'el' => 'Ματ', 'en' => 'Matt' ), 'en' ) );
		afd_same( 'Ματ', afoideli_listing_text( array( 'el' => 'Ματ', 'en' => null ), 'en' ) );
		afd_same( 'Florim', afoideli_listing_text( 'Florim', 'en' ) );
		afd_same( '', afoideli_listing_text( array( 'x' => 1 ), 'en' ) );
	},
	'a value key joins case and spacing variants' => static function () {
		afd_same( afoideli_listing_value_key( 'GLOSS,  MATT' ), afoideli_listing_value_key( 'Gloss, Matt' ) );
		afd_same( afoideli_listing_value_key( "60x120\u{00A0}cm" ), afoideli_listing_value_key( '60x120 cm' ) );
	},
	'a search key ignores accents, capitals, punctuation and the final sigma' => static function () {
		afd_same( afoideli_listing_plain_key( 'Αφοί Δελή' ), afoideli_listing_plain_key( 'ΑΦΟΙ-ΔΕΛΗ' ) );
		afd_same( afoideli_listing_plain_key( 'κόσμος' ), afoideli_listing_plain_key( 'ΚΟΣΜΟΣ' ) );
		afd_same( 'sensiterre', afoideli_listing_plain_key( 'Sensi-Terre!' ) );
	},
	'the original wording is not the key' => static function () {
		afd_true( 'SensiTerre' !== afoideli_listing_plain_key( 'SensiTerre' ), 'the key is lower case; the card keeps the name as written' );
	},
	'a choice id is stable and apart by family, language, group and value' => static function () {
		$id = afoideli_listing_choice_id( 'tile-category', 'el', 'colour', 'mattone' );
		afd_same( $id, afoideli_listing_choice_id( 'tile-category', 'el', 'colour', 'mattone' ) );
		afd_true( $id > 0 && $id < 2 ** 48, 'fits 48 bits, so a browser reads it exactly' );
		foreach ( array( array( 'tap-category', 'el', 'colour', 'mattone' ), array( 'tile-category', 'en', 'colour', 'mattone' ), array( 'tile-category', 'el', 'size', 'mattone' ), array( 'tile-category', 'el', 'colour', 'cotone' ) ) as $other ) {
			afd_true( $id !== afoideli_listing_choice_id( ...$other ), 'differs for ' . implode( '/', $other ) );
		}
	},
	'one of each group in turn' => static function () {
		afd_same( array( 'a1', 'b1', 'c1', 'a2', 'c2', 'a3' ), afoideli_listing_round_robin( array( array( 'a1', 'a2', 'a3' ), array( 'b1' ), array( 'c1', 'c2' ) ) ) );
	},
	'a thickness is printed in the language' => static function () {
		afd_same( "8,5\u{00A0}mm", afoideli_listing_mm( 8.5, 'el' ) );
		afd_same( "8.5\u{00A0}mm", afoideli_listing_mm( 8.5, 'en' ) );
		afd_same( '', afoideli_listing_mm( null, 'en' ) );
	},
	'a valid mapping has no problem' => static function () use ( $good ) {
		afd_same( array(), afoideli_listing_definition_problems( $good() ) );
	},
	'a broken mapping fails: no project function' => static function () use ( $good ) {
		$definition = $good();
		unset( $definition['project'] );
		afd_true( array() !== afoideli_listing_definition_problems( $definition ), 'a mapping without `project` must be refused' );
	},
	'a broken mapping fails: a group without an English label' => static function () use ( $good ) {
		$definition = $good();
		unset( $definition['facets']['maker']['label']['en'] );
		afd_true( in_array( 'facets: "maker" has no label in en', afoideli_listing_definition_problems( $definition ), true ), 'a label is needed in both languages' );
	},
	'a broken mapping fails: two groups with one id, no reads, an unknown page type' => static function () use ( $good ) {
		$definition                    = $good();
		$definition['facets']['colour'] = $definition['facets']['maker'];
		$definition['reads']           = array();
		$definition['page_type']       = 'catalogue';
		afd_true( count( afoideli_listing_definition_problems( $definition ) ) >= 3, 'each is a problem' );
	},
	'every registered family is valid and its groups have both labels' => static function () {
		foreach ( afoideli_listing_families() as $family => $definition ) {
			afd_same( array(), afoideli_listing_definition_problems( $definition ), $family );
		}
	},
	'the budgets file gives every listing family a page size' => static function () {
		foreach ( array_keys( afoideli_listing_families() ) as $family ) {
			afd_true( afoideli_listing_budget( $family, 'batch', 0 ) >= 1, $family . ' has a batch' );
		}
		afd_true( afoideli_listing_budgets()['page_types']['category']['batch'] >= 1, 'the category page type has a batch' );
	},
	'a kind matched through another must name two kinds of the family; a group may be listed under groups' => static function () use ( $good ) {
		$definition            = $good();
		$kinds                 = array_keys( $definition['kinds'] );
		$definition['through'] = array( $kinds[0] => $kinds[0] );
		afd_true( array() !== afoideli_listing_definition_problems( $definition ), 'a kind through itself is refused' );
		$definition['through'] = array( 'nothing' => $kinds[0] );
		afd_true( array() !== afoideli_listing_definition_problems( $definition ), 'an unknown kind is refused' );
		$definition = $good();
		foreach ( $definition['facets'] as $facet => $settings ) {
			$definition['facets'][ $facet ]['order'] = 'group';
		}
		afd_same( array(), afoideli_listing_definition_problems( $definition ), 'group is an order' );
	},
	'a stored label parts into its group and its words' => static function () {
		afd_same( array( 'Ceramica Cielo', 'Agave' ), afoideli_listing_label( 'Ceramica Cielo' . AFOIDELI_LISTING_GROUP_MARK . 'Agave' ) );
		afd_same( array( '', 'Agave' ), afoideli_listing_label( 'Agave' ) );
	},
);
