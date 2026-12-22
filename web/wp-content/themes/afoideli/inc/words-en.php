<?php
/**
 * The English interface words decided since the messages were built (D-217): they replace the same keys of
 * data/messages-en.json. The keys are those of inc/words-el.php.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

return array(
	'ds'   => array(
		'shortlist'    => 'List',
		'save'         => 'Add to list',
		'saved'        => 'In your list',
		'removeFrom'   => 'Remove from list',
		'addedToast'   => 'Added to your list',
		'removedToast' => 'Removed from your list',
		'models'       => 'products',
	),
	'tpl'  => array(
		'searchPanel' => array(
			'groupModels' => 'Products',
		),
		'infoPanel'   => array(
			'askAbout' => 'Request information about {name}',
		),
	),
	'site' => array(
		'nav'      => array(
			'moodboards' => 'Moodboards',
		),
		'shell'    => array(
			'logoLabel'    => 'Afoi Deli Floor + Bath, home page',
			'library'      => 'Pages',
			'panelSearch'  => 'Search',
			'openCategory' => 'Open: {name}',
			'startEnquiry' => 'Send an enquiry',
			'planVisit'    => 'Book a visit',
			'contactLink'  => 'Contact',
		),
		'common'   => array(
			'yourEnquiry' => 'Send an enquiry',
			'askAbout'    => 'Send an enquiry about {name}',
		),
		'home'     => array(
			'allCollections' => 'All collections',
			'seeCategories'  => 'See the categories',
		),
		'listing'  => array(
			'askUs' => 'Request information about {label}',
		),
		'enquiry'  => array(
			'listEmpty' => 'Your list is empty. Add products with “+”.',
		),
		'configurator' => array(
			'askAbout' => 'Request information',
		),
	),
);
