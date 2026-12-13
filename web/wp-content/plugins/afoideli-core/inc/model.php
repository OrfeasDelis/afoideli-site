<?php
/**
 * The data model: what a record becomes in WordPress.
 *
 *   brand              a term of afd_brand                 /brands/{slug}/
 *   category, sub      a term of afd_category (hierarchy)  /categories/{category}/{sub}/
 *   collection         a post of type afd_collection       /collections/{slug}/
 *   product            a post of type afd_product          /products/{slug}/
 *   showroom           a post of type afd_showroom         /showrooms/{slug}/
 *
 * Every facet a listing can be filtered by is a real taxonomy, so that filtering is a tax_query and a filter plugin,
 * should one ever be wanted, changes no data. Every type and taxonomy is registered with 'with_front' => false: the
 * permalink structure carries the Moodboard's prefix (/moodboard/%postname%/), which must not reach these addresses.
 */

defined( 'ABSPATH' ) || exit;

/** The catalogue's post types, each with its address segment and whether it has an index page. */
function afoideli_post_types(): array {
	return array(
		'afd_collection' => array(
			'singular' => __( 'Collection', 'afoideli' ),
			'plural'   => __( 'Collections', 'afoideli' ),
			'slug'     => 'collections',
			'archive'  => 'collections',
			'icon'     => 'dashicons-screenoptions',
		),
		'afd_product'    => array(
			'singular' => __( 'Product', 'afoideli' ),
			'plural'   => __( 'Products', 'afoideli' ),
			'slug'     => 'products',
			// The /products index is deferred by the owner's decision: no archive until it is built.
			'archive'  => false,
			'icon'     => 'dashicons-archive',
		),
		'afd_showroom'   => array(
			'singular' => __( 'Showroom', 'afoideli' ),
			'plural'   => __( 'Showrooms', 'afoideli' ),
			'slug'     => 'showrooms',
			'archive'  => 'showrooms',
			'icon'     => 'dashicons-store',
		),
	);
}

/** The taxonomies with a page of their own: the brand and the category tree. */
function afoideli_page_taxonomies(): array {
	return array(
		'afd_brand'    => array(
			'singular'     => __( 'Brand', 'afoideli' ),
			'plural'       => __( 'Brands', 'afoideli' ),
			'slug'         => 'brands',
			'hierarchical' => false,
			'types'        => array( 'afd_collection', 'afd_product' ),
		),
		'afd_category' => array(
			'singular'     => __( 'Category', 'afoideli' ),
			'plural'       => __( 'Categories', 'afoideli' ),
			'slug'         => 'categories',
			'hierarchical' => true,
			'types'        => array( 'afd_collection', 'afd_product' ),
		),
	);
}

/**
 * The facets: taxonomies a listing is filtered by and no visitor ever opens as a page. Adding a row adds a facet.
 * afd_finish, afd_install and afd_function are registered and still empty: the importer fills them once each product
 * family's key facts are mapped (docs/STATE.md).
 */
function afoideli_facet_taxonomies(): array {
	return array(
		'afd_use'          => __( 'Use', 'afoideli' ),
		'afd_format_group' => __( 'Format group', 'afoideli' ),
		'afd_thickness'    => __( 'Thickness', 'afoideli' ),
		'afd_finish'       => __( 'Finish', 'afoideli' ),
		'afd_install'      => __( 'Installation', 'afoideli' ),
		'afd_function'     => __( 'Function', 'afoideli' ),
	);
}

/** Every taxonomy of the catalogue, by name. */
function afoideli_taxonomy_names(): array {
	return array_merge( array_keys( afoideli_page_taxonomies() ), array_keys( afoideli_facet_taxonomies() ) );
}

/** Registers the post types and the taxonomies. Runs on init, and once on activation before the rules are flushed. */
function afoideli_register_model() {
	foreach ( afoideli_post_types() as $type => $def ) {
		register_post_type(
			$type,
			array(
				'labels'       => array(
					'name'          => $def['plural'],
					'singular_name' => $def['singular'],
				),
				'public'       => true,
				'show_in_rest' => true,
				'has_archive'  => $def['archive'],
				'rewrite'      => array(
					'slug'       => $def['slug'],
					'with_front' => false,
				),
				// No editor: a record is read-only in wp-admin and changes only in Git.
				'supports'     => array( 'title', 'excerpt', 'thumbnail' ),
				'menu_icon'    => $def['icon'],
			)
		);
	}

	foreach ( afoideli_page_taxonomies() as $taxonomy => $def ) {
		register_taxonomy(
			$taxonomy,
			$def['types'],
			array(
				'labels'            => array(
					'name'          => $def['plural'],
					'singular_name' => $def['singular'],
				),
				'public'            => true,
				'hierarchical'      => $def['hierarchical'],
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'         => $def['slug'],
					'with_front'   => false,
					'hierarchical' => $def['hierarchical'],
				),
			)
		);
	}

	foreach ( afoideli_facet_taxonomies() as $taxonomy => $label ) {
		register_taxonomy(
			$taxonomy,
			array( 'afd_collection', 'afd_product' ),
			array(
				'labels'             => array(
					'name'          => $label,
					'singular_name' => $label,
				),
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => true,
				'show_in_rest'       => true,
				'hierarchical'       => false,
				'rewrite'            => false,
				'query_var'          => false,
			)
		);
	}
}
add_action( 'init', 'afoideli_register_model' );

/** The catalogue's types are never edited in the block editor: their screens are read-only summaries of the record. */
function afoideli_no_block_editor( $use, $post_type ) {
	return array_key_exists( $post_type, afoideli_post_types() ) ? false : $use;
}
add_filter( 'use_block_editor_for_post_type', 'afoideli_no_block_editor', 10, 2 );
