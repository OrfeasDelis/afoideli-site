<?php
/**
 * The Moodboards page (docs/design/pages/MOODBOARDS.md, docs/locks/moodboards.md, D-146): /moodboards and
 * /en/moodboards, built on the shared base (inc/family.php) from the frame proposal the owner merged (#76,
 * docs/design/proposals/frame/, its Moodboards, Layout and Material picker sections).
 *
 * What the page reads (D-103): one bounded page of the plugin's Moodboards index (afoideli_moodboards_find(), the
 * plugin's inc/moodboards.php, D-140), at most one batch of cards, and the index's filter choices. No record is read.
 * The first HTML holds the heading, the explanation and that batch of collection cards as plain links, with a plain
 * link to the next page (/moodboards/page/2) and a plain form for search, maker and category: everything is reachable
 * without script. The boards themselves are drawn by the page's script (assets/js/moodboards.js) from the visitor's
 * own browser storage (assets/js/moodboards-store.js): they are never in the HTML; what reaches the server is GET
 * requests for public choice ids, one collection at a time, never a layout or a board (docs/design/pages/MOODBOARDS.md); their
 * pictures are fetched from the index's routes when the visitor asks for them.
 *
 * Indexing: the page and its later pages are a catalogue list (their own title, description, canonical address and
 * links to the other language), indexed at the production stage like every list. A filtered or searched page
 * (?q=, ?brand=, ?category=) is never indexed and its canonical address is the unfiltered first page. A board has no
 * address at all.
 *
 * With the plugin inactive or its index not built, the router goes on as before (Not found).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family: its lock's id. */
const AFOIDELI_MOODBOARDS_FAMILY = 'moodboards';

/** The cards that load their picture at once. */
const AFOIDELI_MOODBOARDS_EAGER = 2;

/**
 * What each picture of the page asks for (D-121): the `sizes` of a card in the catalogue's grid, two columns on a
 * phone, three to four on wider screens (assets/css/moodboards.css).
 *
 * @return array<string, string>
 */
function afoideli_mbpage_sizes() {
	return array(
		'card' => '(max-width: 760px) calc(50vw - 30px), (max-width: 1200px) calc(33vw - 40px), 300px',
	);
}

/**
 * The page's words in a language. Interface words only: every name, label and picture comes from the index.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_mbpage_words( $lang ) {
	$el = array(
		'title'          => 'Moodboards',
		'business'       => 'Αφοί Δελή Floor + Bath',
		'intro'          => 'Συνδυάστε υλικά από τις συλλογές μας σε δύο συνθέσεις και συγκρίνετέ τες. Οι συνθέσεις σας μένουν μόνο σε αυτόν τον φυλλομετρητή.',
		'noscript'       => 'Για την επεξεργασία συνθέσεων χρειάζεται JavaScript. Οι συλλογές παρακάτω ανοίγουν κανονικά.',
		'description'    => 'Συνδυάστε δείγματα υλικών, πλακάκια, φινιρίσματα και προϊόντα από %s συλλογές %s εργοστασίων σε δικές σας συνθέσεις.',
		'catalogue'      => 'Συλλογές για τις συνθέσεις',
		'search'         => 'Υλικό, χρώμα ή εργοστάσιο',
		'search_label'   => 'Αναζήτηση υλικού',
		'brand'          => 'Εργοστάσιο',
		'all_brands'     => 'Όλα τα εργοστάσια',
		'category'       => 'Κατηγορία',
		'all_categories' => 'Όλες οι κατηγορίες',
		'apply'          => 'Αναζήτηση',
		'clear'          => 'Καθαρισμός φίλτρων',
		'count_one'      => '1 συλλογή',
		'count_other'    => '%d συλλογές',
		'none'           => 'Δεν βρέθηκαν συλλογές.',
		'next'           => 'Περισσότερες συλλογές',
		'page'           => 'σελίδα %d',
		'photo'          => 'Φωτογραφία συλλογής',
		'photo_only'     => 'Μόνο φωτογραφία συλλογής',
		'match'          => 'Φινίρισμα: %s',
		'choices_one'    => '1 επιλογή',
		'choices_other'  => '%d επιλογές',
		'home'           => 'Αρχική',
	);
	$en = array(
		'title'          => 'Moodboards',
		'business'       => 'Afoi Deli Floor + Bath',
		'intro'          => 'Combine materials from our collections on two boards and compare them. Your boards stay in this browser only.',
		'noscript'       => 'Editing boards needs JavaScript. The collections below open as usual.',
		'description'    => 'Combine material samples, tiles, finishes and products from %s collections by %s makers on boards of your own.',
		'catalogue'      => 'Collections for your boards',
		'search'         => 'Material, colour or maker',
		'search_label'   => 'Find a material',
		'brand'          => 'Maker',
		'all_brands'     => 'All makers',
		'category'       => 'Category',
		'all_categories' => 'All categories',
		'apply'          => 'Search',
		'clear'          => 'Clear filters',
		'count_one'      => '1 collection',
		'count_other'    => '%d collections',
		'none'           => 'No collections found.',
		'next'           => 'More collections',
		'page'           => 'page %d',
		'photo'          => 'Collection photo',
		'photo_only'     => 'Collection photo only',
		'match'          => 'Finish: %s',
		'choices_one'    => '1 choice',
		'choices_other'  => '%d choices',
		'home'           => 'Home',
	);
	return 'en' === $lang ? $en : $el;
}

/**
 * The words the script needs, in a language: the board editor's controls, states and announcements.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_mbpage_script_words( $lang ) {
	$el = array(
		'board'        => 'Σύνθεση %s',
		'boardShort'   => '%s',
		'layers_one'   => '1 υλικό',
		'layers_other' => '%d υλικά',
		'compare'      => 'Σύγκριση',
		'compareTitle' => 'Σύγκριση συνθέσεων',
		'add'          => 'Προσθήκη υλικού',
		'fresh'        => 'Νέα σύνθεση',
		'freshConfirm' => 'Αφαιρέθηκαν όλα τα υλικά της σύνθεσης. Επιλέξτε Αναίρεση για να επανέλθουν.',
		'undo'         => 'Αναίρεση',
		'redo'         => 'Επανάληψη',
		'arrange'      => 'Τακτοποίηση',
		'enlarge'      => 'Μεγέθυνση σύνθεσης',
		'close'        => 'Κλείσιμο',
		'help'         => 'Σύρετε τα δείγματα για να τα τακτοποιήσετε',
		'keys'         => 'Το Enter ή το Space επιλέγει ένα υλικό. Τα βέλη μετακινούν, τα + και − αλλάζουν μέγεθος, οι αγκύλες [ και ] αλλάζουν τη σειρά, το F2 ανοίγει τα φινιρίσματα, το Delete αφαιρεί.',
		'empty'        => 'Η σύνθεση είναι κενή. Προσθέστε υλικά από τις συλλογές.',
		'finish'       => 'Φινίρισμα',
		'editFinish'   => 'Αλλαγή φινιρίσματος',
		'finishesOf'   => 'Φινιρίσματα: %s',
		'move'         => 'Μετακίνηση',
		'left'         => 'Αριστερά',
		'right'        => 'Δεξιά',
		'up'           => 'Πάνω',
		'down'         => 'Κάτω',
		'smaller'      => 'Μικρότερο',
		'larger'       => 'Μεγαλύτερο',
		'back'         => 'Προς τα πίσω',
		'front'        => 'Προς τα εμπρός',
		'duplicate'    => 'Διπλότυπο',
		'replace'      => 'Αντικατάσταση',
		'remove'       => 'Αφαίρεση',
		'pin'          => 'Καρφίτσωμα θέσης',
		'unpin'        => 'Ξεκαρφίτσωμα θέσης',
		'pinned'       => 'Καρφιτσωμένο',
		'collection'   => 'Συλλογή',
		'exact'        => 'Συγκεκριμένο προϊόν',
		'part'         => 'Μέρος συγκεκριμένου προϊόντος',
		'reference'    => 'Οπτική αναφορά',
		'retired'      => 'Δεν διατίθεται πλέον',
		'photo'        => 'Φωτογραφία συλλογής',
		'illustration' => 'Εικονογράφηση',
		'save'         => 'Αποθήκευση προϊόντων στη λίστα',
		'quote'        => 'Ζητήστε προσφορά',
		'scopeAll'     => 'Όλα τα υλικά της σύνθεσης είναι συγκεκριμένα προϊόντα.',
		'scopeSome'    => 'Στη λίστα και στην προσφορά μπαίνουν μόνο τα %1$s συγκεκριμένα προϊόντα. Τα %2$s υλικά είναι οπτικές αναφορές και δεν μπαίνουν σε λίστα ή προσφορά.',
		'scopeNone'    => 'Η σύνθεση έχει μόνο οπτικές αναφορές: δεν μπαίνουν σε λίστα ή προσφορά. Ρωτήστε μας για τις συλλογές τους.',
		'saved'        => 'Προστέθηκαν %d προϊόντα στη λίστα σας.',
		'savedNone'    => 'Κανένα συγκεκριμένο προϊόν για αποθήκευση.',
		'picker'       => 'Προσθήκη υλικού',
		'replaceTitle' => 'Αντικατάσταση υλικού',
		'all'          => 'Όλα',
		'savedFilter'  => 'Αποθηκευμένα',
		'savedEmpty'   => 'Η λίστα σας δεν έχει ακόμη προϊόντα με φωτογραφία.',
		'more'         => 'Περισσότερα',
		'back2'        => 'Πίσω στις συλλογές',
		'allFinishes'  => 'Όλα τα φινιρίσματα',
		'addThis'      => 'Προσθήκη: %s',
		'added'        => 'Προστέθηκε στη σύνθεση %1$s: %2$s',
		'replaced'     => 'Αντικαταστάθηκε: %s',
		'removed'      => 'Αφαιρέθηκε: %s',
		'moved'        => 'Θέση %1$d, %2$d',
		'resized'      => 'Μέγεθος %d%%',
		'reordered'    => 'Σειρά %1$d από %2$d',
		'nothing'      => 'Δεν βρέθηκαν υλικά.',
		'loading'      => 'Φόρτωση…',
		'failed'       => 'Δεν ήταν δυνατή η φόρτωση. Δοκιμάστε ξανά.',
		'retry'        => 'Ξανά',
		'retiredNote'  => 'Το υλικό αυτό δεν υπάρχει πλέον στον κατάλογο. Μένει στη σύνθεση μέχρι να το αφαιρέσετε.',
		'storage'      => 'Ο φυλλομετρητής δεν επιτρέπει αποθήκευση: οι συνθέσεις χάνονται όταν κλείσει η σελίδα.',
	);
	$en = array(
		'board'        => 'Board %s',
		'boardShort'   => '%s',
		'layers_one'   => '1 material',
		'layers_other' => '%d materials',
		'compare'      => 'Compare',
		'compareTitle' => 'Compare boards',
		'add'          => 'Add material',
		'fresh'        => 'New board',
		'freshConfirm' => 'Every material of the board was removed. Choose Undo to bring them back.',
		'undo'         => 'Undo',
		'redo'         => 'Redo',
		'arrange'      => 'Arrange',
		'enlarge'      => 'Enlarge board',
		'close'        => 'Close',
		'help'         => 'Drag the samples to arrange them',
		'keys'         => 'Enter or Space selects a material. Arrow keys move, + and − resize, [ and ] change the stacking order, F2 opens the finishes, Delete removes.',
		'empty'        => 'This board is empty. Add materials from the collections.',
		'finish'       => 'Finish',
		'editFinish'   => 'Change finish',
		'finishesOf'   => 'Finishes: %s',
		'move'         => 'Move',
		'left'         => 'Left',
		'right'        => 'Right',
		'up'           => 'Up',
		'down'         => 'Down',
		'smaller'      => 'Smaller',
		'larger'       => 'Larger',
		'back'         => 'Send backward',
		'front'        => 'Bring forward',
		'duplicate'    => 'Duplicate',
		'replace'      => 'Replace',
		'remove'       => 'Remove',
		'pin'          => 'Pin in place',
		'unpin'        => 'Unpin',
		'pinned'       => 'Pinned',
		'collection'   => 'Collection',
		'exact'        => 'Exact product',
		'part'         => 'Part of an exact product',
		'reference'    => 'Visual reference',
		'retired'      => 'No longer available',
		'photo'        => 'Collection photo',
		'illustration' => 'Illustration',
		'save'         => 'Save products to list',
		'quote'        => 'Request a quote',
		'scopeAll'     => 'Every material on this board is an exact product.',
		'scopeSome'    => 'Only the %1$s exact products go into the list and a quote. The other %2$s materials are visual references and never enter a list or a quote.',
		'scopeNone'    => 'This board holds visual references only: they never enter a list or a quote. Ask us about their collections.',
		'saved'        => '%d products added to your list.',
		'savedNone'    => 'No exact product to save.',
		'picker'       => 'Add material',
		'replaceTitle' => 'Replace material',
		'all'          => 'All',
		'savedFilter'  => 'Saved',
		'savedEmpty'   => 'Your list holds no product with a picture yet.',
		'more'         => 'More',
		'back2'        => 'Back to collections',
		'allFinishes'  => 'All finishes',
		'addThis'      => 'Add: %s',
		'added'        => 'Added to board %1$s: %2$s',
		'replaced'     => 'Replaced: %s',
		'removed'      => 'Removed: %s',
		'moved'        => 'Position %1$d, %2$d',
		'resized'      => 'Size %d%%',
		'reordered'    => 'Layer %1$d of %2$d',
		'nothing'      => 'No materials found.',
		'loading'      => 'Loading…',
		'failed'       => 'This could not be loaded. Try again.',
		'retry'        => 'Try again',
		'retiredNote'  => 'This material is no longer in the catalogue. It stays on the board until you remove it.',
		'storage'      => 'This browser does not allow storage: the boards are lost when the page closes.',
	);
	return 'en' === $lang ? $en : $el;
}

/**
 * The page's request: the filters of its address, read as text and checked against the index's choices.
 *
 * @param string $lang "el" or "en".
 * @return array{q: string, brand: string, category: string}
 */
function afoideli_mbpage_request_filters( $lang ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput -- read as text, checked, printed escaped.
	$q        = isset( $_GET['q'] ) && is_string( $_GET['q'] ) ? mb_substr( trim( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ), 0, 100, 'UTF-8' ) : '';
	$brand    = isset( $_GET['brand'] ) && is_string( $_GET['brand'] ) ? sanitize_key( wp_unslash( $_GET['brand'] ) ) : '';
	$category = isset( $_GET['category'] ) && is_string( $_GET['category'] ) ? sanitize_key( wp_unslash( $_GET['category'] ) ) : '';
	// phpcs:enable
	$facets = afoideli_moodboards_facets( $lang );
	if ( '' !== $brand && ! in_array( $brand, array_column( $facets['brands'], 'id' ), true ) ) {
		$brand = '';
	}
	if ( '' !== $category && ! in_array( $category, array_column( $facets['categories'], 'id' ), true ) ) {
		$category = '';
	}
	return array(
		'q'        => $q,
		'brand'    => $brand,
		'category' => $category,
	);
}

/**
 * The router's hit: /moodboards and its later pages /moodboards/page/<n>, in each language, while the plugin's index
 * is built. A page past the end, or /page/1, is not a page (Not found).
 *
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_mbpage_route( $request ) {
	if ( ! function_exists( 'afoideli_moodboards_find' ) || ! is_array( $request ) || ! preg_match( '#^/moodboards(?:/page/([1-9][0-9]{0,4}))?$#', (string) ( $request['key'] ?? '' ), $match ) ) {
		return null;
	}
	$lang   = (string) $request['lang'];
	$number = isset( $match[1] ) ? (int) $match[1] : 1;
	if ( ( isset( $match[1] ) && 1 === $number ) || 0 === afoideli_moodboards_build( $lang ) ) {
		return null;
	}
	$filters = afoideli_mbpage_request_filters( $lang );
	$found   = afoideli_moodboards_find(
		$lang,
		array_merge(
			$filters,
			array(
				'offset' => ( $number - 1 ) * AFOIDELI_MOODBOARDS_LIMIT,
				'limit'  => AFOIDELI_MOODBOARDS_LIMIT,
			)
		)
	);
	if ( $number > 1 && array() === $found['entries'] ) {
		return null;
	}
	return array(
		'number'  => $number,
		'filters' => $filters,
		'found'   => $found,
	);
}

/** Whether a request the route did not answer is Not found: a later page past the end, or /page/1. */
function afoideli_mbpage_missing( $request ) {
	return is_array( $request ) && (bool) preg_match( '#^/moodboards/page/[0-9]+$#', (string) ( $request['key'] ?? '' ) );
}

afoideli_family_register(
	AFOIDELI_MOODBOARDS_FAMILY,
	array(
		'route'   => 'afoideli_mbpage_route',
		'page'    => 'afoideli_mbpage_page',
		'missing' => 'afoideli_mbpage_missing',
	)
);

/**
 * The board's storage, loaded before the page's script (and later by the pages that add to a board, D-146).
 *
 * @param string[]   $files  The page's scripts.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_mbpage_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_MOODBOARDS_FAMILY === ( $record['family'] ?? null ) ) {
		$at = array_search( 'assets/js/moodboards.js', $files, true );
		array_splice( $files, false === $at ? count( $files ) : $at, 0, array( 'assets/js/moodboards-store.js' ) );
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_mbpage_scripts', 20, 2 );

/**
 * The page's address with its filters and page number.
 *
 * @param string $lang    "el" or "en".
 * @param int    $number  The page's number.
 * @param array  $filters afoideli_mbpage_request_filters().
 */
function afoideli_mbpage_path( $lang, $number, $filters = array() ) {
	$path  = ( 'en' === $lang ? '/en' : '' ) . '/moodboards' . ( $number > 1 ? '/page/' . $number : '' );
	$query = array_filter(
		array(
			'q'        => (string) ( $filters['q'] ?? '' ),
			'brand'    => (string) ( $filters['brand'] ?? '' ),
			'category' => (string) ( $filters['category'] ?? '' ),
		),
		'strlen'
	);
	return $path . ( array() === $query ? '' : '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ) );
}

/**
 * The model the view prints: the words, the filters and their choices, the cards of this page, the next page.
 *
 * @param array  $hit  The route's hit.
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_mbpage_model( $hit, $lang ) {
	$words    = afoideli_mbpage_words( $lang );
	$found    = $hit['found'];
	$filters  = $hit['filters'];
	$filtered = '' !== $filters['q'] || '' !== $filters['brand'] || '' !== $filters['category'];
	$sizes    = afoideli_mbpage_sizes();
	$cards    = array();
	foreach ( $found['entries'] as $index => $entry ) {
		$cover   = is_array( $entry['cover'] ?? null ) ? $entry['cover'] : null;
		$match   = is_array( $entry['match'] ?? null ) ? $entry['match'] : null;
		$picture = null !== $match ? $match['image'] : $cover;
		$url     = null !== $picture ? afoideli_family_media( (string) $picture['src'] ) : '';
		$cards[] = array(
			'id'         => (string) $entry['id'],
			'name'       => (string) $entry['name'],
			'brand'      => (string) $entry['brandName'],
			'href'       => (string) $entry['href'],
			'categories' => implode( ' · ', array_column( (array) $entry['categories'], 'label' ) ),
			'choices'    => (int) $entry['choices'],
			'photo_only' => ! empty( $entry['photoOnly'] ),
			'match'      => null !== $match ? sprintf( $words['match'], (string) $match['label'] ) : '',
			'picture'    => null === $picture ? null : array(
				'url'    => $url,
				'width'  => (int) $picture['width'],
				'height' => (int) $picture['height'],
				'alt'    => (string) $picture['alt'],
				'attrs'  => afoideli_family_srcset_attrs( $url, (int) $picture['width'], $sizes['card'], $index >= AFOIDELI_MOODBOARDS_EAGER ),
				'photo'  => null === $match,
				'lazy'   => $index >= AFOIDELI_MOODBOARDS_EAGER,
			),
		);
	}
	$total  = (int) $found['total'];
	$number = (int) $hit['number'];
	$more   = $number * AFOIDELI_MOODBOARDS_LIMIT < $total;
	return array(
		'lang'     => $lang,
		'words'    => $words,
		'number'   => $number,
		'filters'  => $filters,
		'filtered' => $filtered,
		'facets'   => afoideli_moodboards_facets( $lang ),
		'total'    => $total,
		'count'    => 1 === $total ? $words['count_one'] : sprintf( $words['count_other'], $total ),
		'cards'    => $cards,
		'action'   => afoideli_url( ( 'en' === $lang ? '/en' : '' ) . '/moodboards' ),
		'clear'    => $filtered ? afoideli_url( afoideli_mbpage_path( $lang, 1 ) ) : '',
		'next'     => $more ? afoideli_url( afoideli_mbpage_path( $lang, $number + 1, $filters ) ) : '',
		'data'     => array(
			'lang'    => $lang,
			'build'   => (int) $found['build'],
			'routes'  => array(
				'find'    => rest_url( 'afd/v1/moodboards' ),
				'choices' => rest_url( 'afd/v1/moodboards/choices' ),
				'entry'   => rest_url( 'afd/v1/moodboards/' ),
			),
			'contact' => afoideli_url( ( 'en' === $lang ? '/en' : '' ) . '/contact' ) . '?type=project&quote=1',
			'facets'  => afoideli_moodboards_facets( $lang ),
			'limit'   => AFOIDELI_MOODBOARDS_LIMIT,
			'words'   => afoideli_mbpage_script_words( $lang ),
		),
	);
}

/**
 * The page.
 *
 * @param array $hit     The route's hit.
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_mbpage_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_MOODBOARDS_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_mbpage_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'moodboards', array( 'afoideli_mb' => $model ) ),
				'head'    => afoideli_mbpage_head( $model, $frame ),
				'islands' => new stdClass(),
			);
		}
	);
}

/**
 * Whether a page of the catalogue may be indexed, the stage apart (inc/family.php adds the stage): the unfiltered list
 * and its later pages, when they hold anything; never a filtered or searched page.
 *
 * @param bool $filtered Whether the address carries ?q=, ?brand= or ?category=.
 * @param int  $total    The cards the page's list holds.
 */
function afoideli_mbpage_indexable( $filtered, $total ) {
	return ! $filtered && $total > 0;
}

/**
 * The page's head: a catalogue list's (D-103), each later page its own; a filtered page is never indexed and points
 * to the unfiltered first page.
 *
 * @param array $model afoideli_mbpage_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_mbpage_head( $model, $frame ) {
	$words  = $model['words'];
	$lang   = $model['lang'];
	$number = $model['filtered'] ? 1 : $model['number'];
	$title  = $words['title'] . ( $number > 1 ? ' · ' . sprintf( $words['page'], $number ) : '' ) . ' · ' . $words['business'];
	$counts = afoideli_moodboards_facets( $lang );
	$all    = array_sum( array_column( $counts['brands'], 'count' ) );
	$desc   = sprintf( $words['description'], number_format_i18n( $all ), number_format_i18n( count( $counts['brands'] ) ) );
	$langs  = array();
	foreach ( array( 'el', 'en' ) as $other ) {
		if ( afoideli_moodboards_build( $other ) > 0 && ( 1 === $number || ( $number - 1 ) * AFOIDELI_MOODBOARDS_LIMIT < array_sum( array_column( afoideli_moodboards_facets( $other )['brands'], 'count' ) ) ) ) {
			$langs[] = $other;
		}
	}
	$picture = null;
	foreach ( $model['cards'] as $card ) {
		if ( null === $picture && null !== $card['picture'] && $card['picture']['photo'] ) {
			$picture = array(
				'url'    => $card['picture']['url'],
				'width'  => $card['picture']['width'],
				'height' => $card['picture']['height'],
				'alt'    => $card['picture']['alt'],
			);
		}
	}
	$path = afoideli_mbpage_path( $lang, $number );
	return afoideli_family_head(
		$frame,
		array(
			'title'       => $title,
			'description' => $desc,
			'path'        => $path,
			'alternates'  => afoideli_family_alternates(
				array(
					'el' => afoideli_mbpage_path( 'el', $number ),
					'en' => afoideli_mbpage_path( 'en', $number ),
				),
				$langs
			),
			'picture'     => $picture,
			'og'          => 'list',
			'hidden'      => ! afoideli_mbpage_indexable( $model['filtered'], $model['total'] ),
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model, $words, $lang ) {
				return afoideli_mbpage_structured_data( $model, $words, $lang, $description, $canonical );
			},
		)
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the collections the page shows, each by its
 * name and address, with the list's length; and the trail. Nothing sold. No board is ever described.
 *
 * @param array  $model       afoideli_mbpage_model().
 * @param array  $words       The page's words.
 * @param string $lang        "el" or "en".
 * @param string $description The page's description.
 * @param string $canonical   The page's address.
 * @return array
 */
function afoideli_mbpage_structured_data( $model, $words, $lang, $description, $canonical ) {
	$prefix  = 'en' === $lang ? '/en' : '';
	$entries = array();
	foreach ( $model['cards'] as $card ) {
		$entries[] = array(
			'name' => trim( $card['brand'] . ' ' . $card['name'] ),
			'path' => $card['href'],
		);
	}
	$crumbs = array(
		array(
			'label' => $words['home'],
			'path'  => '' === $prefix ? '/' : $prefix,
		),
		array(
			'label' => $words['title'],
			'path'  => null,
		),
	);
	return afoideli_family_graph(
		array(
			array(
				'@type'       => 'CollectionPage',
				'@id'         => $canonical . '#page',
				'url'         => $canonical,
				'name'        => $words['title'],
				'description' => $description,
				'inLanguage'  => $lang,
				'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
				'mainEntity'  => array(
					'@type'           => 'ItemList',
					'numberOfItems'   => $model['total'],
					'itemListElement' => afoideli_family_list_items( $entries, ( $model['number'] - 1 ) * AFOIDELI_MOODBOARDS_LIMIT ),
				),
			),
			afoideli_family_breadcrumb( $crumbs, $canonical ),
		)
	);
}

/**
 * Gives each picture of an answer of the index's routes its address on the picture store and its widths (D-121), so
 * that the script shows what the server names and never makes an address of its own.
 *
 * @param array $body The answer.
 * @return array
 */
function afoideli_mbpage_answer( $body ) {
	$picture = static function ( $image ) {
		if ( ! is_array( $image ) || ! is_string( $image['src'] ?? null ) ) {
			return $image;
		}
		$url             = afoideli_family_media( $image['src'] );
		$image['url']    = $url;
		$image['srcset'] = afoideli_family_srcset( $url, (int) ( $image['width'] ?? 0 ) );
		return $image;
	};
	foreach ( (array) ( $body['entries'] ?? array() ) as $i => $entry ) {
		$body['entries'][ $i ]['cover'] = $picture( $entry['cover'] ?? null );
		if ( is_array( $entry['match'] ?? null ) ) {
			$body['entries'][ $i ]['match']['image'] = $picture( $entry['match']['image'] ?? null );
		}
	}
	if ( is_array( $body['cover'] ?? null ) ) {
		$body['cover']['image'] = $picture( $body['cover']['image'] ?? null );
	}
	foreach ( (array) ( $body['choices'] ?? array() ) as $key => $choice ) {
		if ( is_array( $choice ) ) {
			$body['choices'][ $key ]['image'] = $picture( $choice['image'] ?? null );
		}
	}
	return $body;
}
add_filter( 'afoideli_moodboards_answer', 'afoideli_mbpage_answer' );

// ------------------------------------------------------------------------------------------------- add to board (D-160)

/** The families whose pages offer «Add to board»: a product's current choice, a tile collection's chosen article, a maker's collection previews (D-165). */
const AFOIDELI_MBPAGE_ADD_FAMILIES = array( 'product-sheet', 'tile-collection', 'tile-picker', 'tap-product', 'sanitary-product', 'brand' );

/**
 * The action's words in a language.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_mbpage_add_words( $lang ) {
	$el = array(
		'add'            => 'Προσθήκη σε σύνθεση',
		'to'             => 'Στη σύνθεση %s',
		'view'           => 'Δείτε τη σύνθεση',
		'loading'        => 'Φόρτωση…',
		'exact'          => 'Η επιλογή σας είναι συγκεκριμένο προϊόν: μπορεί να μπει στη λίστα και σε προσφορά από τη σύνθεση.',
		'whole'          => 'Όλα τα μέρη έχουν επιλεγεί: μπαίνουν ως χωριστά υλικά που μαζί είναι ένα συγκεκριμένο προϊόν.',
		'partial'        => 'Δεν έχουν επιλεγεί όλα τα μέρη: τα μέρη μπαίνουν ως οπτικές αναφορές, όχι σε λίστα ή προσφορά.',
		'reference'      => 'Η επιλογή δεν αντιστοιχεί σε ένα συγκεκριμένο προϊόν: μπαίνει ως οπτική αναφορά, όχι σε λίστα ή προσφορά.',
		'none'           => 'Η επιλογή αυτή δεν έχει ακόμη εικόνα για τις συνθέσεις.',
		'full'           => 'Η σύνθεση είναι γεμάτη.',
		'added'          => 'Προστέθηκε στη σύνθεση %s.',
		'addedReference' => 'Προστέθηκε στη σύνθεση %s ως οπτική αναφορά.',
	);
	$en = array(
		'add'            => 'Add to board',
		'to'             => 'To board %s',
		'view'           => 'View board',
		'loading'        => 'Loading…',
		'exact'          => 'Your choice is an exact product: from the board it can enter your list and a quote.',
		'whole'          => 'Every part is chosen: they go as separate materials that together are one exact product.',
		'partial'        => 'Not every part is chosen: the parts go as visual references, never into a list or a quote.',
		'reference'      => 'This choice is not one exact product: it goes as a visual reference, never into a list or a quote.',
		'none'           => 'This choice has no picture for the boards yet.',
		'full'           => 'This board is full.',
		'added'          => 'Added to board %s.',
		'addedReference' => 'Added to board %s as a visual reference.',
	);
	return 'en' === $lang ? $en : $el;
}

/** Whether the current page offers «Add to board». */
function afoideli_mbpage_add_here( $record = null ) {
	$record = null === $record ? afoideli_page() : $record;
	return is_array( $record ) && in_array( $record['family'] ?? null, AFOIDELI_MBPAGE_ADD_FAMILIES, true ) && function_exists( 'afoideli_moodboards_build' ) && afoideli_moodboards_build( (string) ( $record['lang'] ?? 'el' ) ) > 0;
}

/**
 * The action's scripts on those pages: the boards' storage, then the action, after the family's own.
 *
 * @param string[]   $files  The page's scripts.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_mbpage_add_scripts( $files, $record ) {
	if ( afoideli_mbpage_add_here( $record ) ) {
		$files[] = 'assets/js/moodboards-store.js';
		$files[] = 'assets/js/moodboards-add.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_mbpage_add_scripts', 30, 2 );

/**
 * What the action reads: its words, the route, the build, the board's address.
 *
 * @param array $config The config.
 * @return array
 */
function afoideli_mbpage_add_config( $config ) {
	if ( afoideli_mbpage_add_here() ) {
		$lang                 = afoideli_lang();
		$config['moodboards'] = array(
			'lang'  => $lang,
			'build' => afoideli_moodboards_build( $lang ),
			'route' => rest_url( 'afd/v1/moodboards/selection' ),
			'board' => afoideli_url( ( 'en' === $lang ? '/en' : '' ) . '/moodboards' ),
			'words' => afoideli_mbpage_add_words( $lang ),
		);
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_mbpage_add_config' );

/** The action's few rules, on those pages only. */
function afoideli_mbpage_add_style() {
	if ( afoideli_mbpage_add_here() ) {
		$sheet = 'assets/css/moodboards-add.css';
		wp_enqueue_style( 'afoideli-moodboards-add', get_template_directory_uri() . '/' . $sheet, array( 'afoideli-menu' ), afoideli_asset_version( $sheet ) );
	}
}
add_action( 'wp_enqueue_scripts', 'afoideli_mbpage_add_style', 22 );

/**
 * A sanitary product's selection as its own page saves it and its enquiry names it (D-126, D-164): the board asks this
 * before it decides whether a selection is one exact product, some of its parts, or a finish of a piece of one part.
 * The answer is afoideli_sanprod_enquiry_resolve()'s, the function the saved list and the enquiry read an item's address
 * with, so that the board, the page's save and the enquiry never disagree. A part is the page's palette (the basin, the
 * cabinet, the towel rail): the alternative finishes of one part (a lacquered or a wooden cabinet) are one part.
 *
 * @param array|false|null $verdict An earlier answer; null when no family has answered.
 * @param array            $record  The product's record.
 * @param array            $pairs   The selection: [key, finish id] in the address's order; a null key is the finish's
 *                                  own part, as the page would write it. ['sel', 'part'] as the page writes it.
 * @param string           $lang    "el" or "en".
 * @return array|false|null { partial, picked (key → finish id, the page's order), query, save, palettes }; false for a
 *                          selection the page cannot make; null when the product is not of this family.
 */
function afoideli_mbpage_sanitary_selection( $verdict, $record, $pairs, $lang ) {
	if ( null !== $verdict || ! is_array( $record ) || ! function_exists( 'afoideli_sanprod_enquiry_resolve' ) || ! afoideli_sanprod_is_family( $record ) ) {
		return $verdict;
	}
	$finishes = afoideli_sanprod_finishes( $record, 'el' );
	$parts    = array();
	foreach ( $finishes as $finish ) {
		$parts[ $finish['part'] ] = true;
	}
	$parted   = count( $parts ) > 1;
	$palettes = $parted ? count( $parts ) : 1;
	$asked    = array();
	$partial  = false;
	foreach ( $pairs as $pair ) {
		list( $key, $value ) = $pair;
		if ( 'sel' === $key ) {
			$partial = true;
			continue;
		}
		if ( null === $key ) {
			foreach ( $finishes as $finish ) {
				if ( $finish['id'] === $value ) {
					$key = $parted ? AFOIDELI_SANPROD_KEYS[ $finish['part'] ] : 'fin';
				}
			}
			if ( null === $key ) {
				return false;
			}
			$partial = $partial || count( $pairs ) < $palettes;
		}
		$asked[] = rawurlencode( (string) $key ) . '=' . rawurlencode( (string) $value );
	}
	if ( array() === $asked ) {
		return false;
	}
	if ( $partial ) {
		$asked[] = 'sel=part';
	}
	$found = afoideli_sanprod_enquiry_resolve( '/products/' . (string) ( $record['slug'] ?? '' ), implode( '&', $asked ), 'en' === $lang );
	if ( ! is_array( $found ) ) {
		return false;
	}
	$cut   = strpos( $found['key'], '?' );
	$query = false === $cut ? '' : substr( $found['key'], $cut + 1 );
	$picked = array();
	$whole  = true;
	foreach ( explode( '&', $query ) as $pair ) {
		$bits = explode( '=', $pair, 2 );
		if ( 'sel' === $bits[0] ) {
			$whole = false;
			continue;
		}
		$picked[ rawurldecode( $bits[0] ) ] = rawurldecode( $bits[1] ?? '' );
	}
	// The saved item's id, as the page writes it (assets/js/sanitary-product.js, syncSave()).
	$ids = array( (string) ( $record['id'] ?? '' ) );
	foreach ( $picked as $key => $id ) {
		$ids[] = ( $whole ? '' : 'part-' . $key . '-' ) . $id;
	}
	return array(
		'partial'  => ! $whole,
		'picked'   => $picked,
		'query'    => $query,
		'save'     => implode( '-', $ids ),
		'palettes' => $palettes,
	);
}
add_filter( 'afoideli_moodboards_page_selection', 'afoideli_mbpage_sanitary_selection', 10, 4 );
