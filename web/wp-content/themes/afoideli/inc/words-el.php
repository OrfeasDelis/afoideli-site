<?php
/**
 * The Greek interface words decided since the messages were built (D-217): they replace the same keys of
 * data/messages-el.json, which is a build's output and is not edited. One word for one thing on every surface.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

return array(
	'ds'   => array(
		'shortlist'    => 'Λίστα',
		'save'         => 'Προσθήκη στη λίστα',
		'saved'        => 'Στη λίστα',
		'removeFrom'   => 'Αφαίρεση από τη λίστα',
		'addedToast'   => 'Προστέθηκε στη λίστα',
		'removedToast' => 'Αφαιρέθηκε από τη λίστα',
		'models'       => 'προϊόντα',
	),
	'tpl'  => array(
		'searchPanel' => array(
			'groupModels' => 'Προϊόντα',
		),
		'infoPanel'   => array(
			'askAbout' => 'Ζητήστε πληροφορίες για {name}',
		),
	),
	'site' => array(
		'nav'      => array(
			'moodboards' => 'Moodboards',
		),
		'shell'    => array(
			'logoLabel'    => 'Αφοί Δελή Floor + Bath, αρχική σελίδα',
			'library'      => 'Σελίδες',
			'panelSearch'  => 'Αναζήτηση',
			'openCategory' => 'Άνοιγμα: {name}',
			'startEnquiry' => 'Στείλτε αίτημα',
			'planVisit'    => 'Κλείστε ραντεβού',
			'contactLink'  => 'Επικοινωνία',
		),
		'common'   => array(
			'yourEnquiry' => 'Στείλτε αίτημα',
			'askAbout'    => 'Στείλτε αίτημα για {name}',
		),
		'home'     => array(
			'allCollections' => 'Όλες οι συλλογές',
			'seeCategories'  => 'Δείτε τις κατηγορίες',
		),
		'listing'  => array(
			'askUs' => 'Ζητήστε πληροφορίες για {label}',
		),
		'enquiry'  => array(
			'listEmpty' => 'Η λίστα είναι άδεια. Προσθέστε προϊόντα με το «+».',
		),
		'configurator' => array(
			'askAbout' => 'Ζητήστε πληροφορίες',
		),
	),
);
