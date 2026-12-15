<?php
/**
 * The request band of a catalogue page («Ρωτήστε για το <name>», #enquiry): the theme's own band, printed in PHP with the
 * markup the pack's pages carry (components/ui/EnquiryForm of the Node site, compact), so that the theme's scripts
 * (assets/js/enquiry-form.js, the island LiveEnquiryForm) and the form posted without scripts (inc/enquiry/nojs.php)
 * treat it as they treat the pack's. Every word comes from the site's messages, every choice from data/enquiry.json and
 * the showroom records. A page family includes it inside its main element, after setting $afoideli_band:
 *
 *   lang      "el" or "en"
 *   name      the name the band asks about
 *   page      the page's site path, which the server resolves (inc/enquiry/site.php)
 *   showrooms [ { id, name } ]
 *   consent   the consent sentence of the language
 *   title     the form's visually hidden heading
 *   chip      optional: the words of the page's chip, where they are not the name the band asks about
 *
 * It reads no record itself.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_band_l = $afoideli_band['lang'];
$afoideli_band_w = static function ( $key, $el, $en ) use ( $afoideli_band_l ) {
	return afoideli_word( $afoideli_band_l, $key, 'en' === $afoideli_band_l ? $en : $el );
};
$afoideli_band_id    = 'enquiry-form';
$afoideli_band_alert = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 2.75 18 16.75H2z"></path><path d="M10 8v4M10 14.25v.5"></path></svg>';
$afoideli_band_chev  = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M5 7.75 10 12.75 15 7.75"></path></svg>';
$afoideli_band_x     = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg>';
$afoideli_band_opt   = $afoideli_band_w( 'tpl.enquiryForm.optional', '(προαιρετικό)', '(optional)' );

/**
 * A field's error line, hidden until the script fills it.
 *
 * @param string $field The field's name.
 * @return string HTML.
 */
$afoideli_band_error = static function ( $field ) use ( $afoideli_band_id, $afoideli_band_alert ) {
	return '<p class="ad-field__error" id="' . esc_attr( $afoideli_band_id . '-' . $field . '-error' ) . '" hidden="">' . $afoideli_band_alert . '<span></span></p>';
};
$afoideli_band_types = array(
	'info'     => array( 'typeInfo', 'typeInfoDesc', 'Πληροφορίες', 'Για προϊόντα και διαθεσιμότητα', 'Information', 'On products and availability' ),
	'samples'  => array( 'typeSamples', 'typeSamplesDesc', 'Δείγματα', 'Δείγματα πλακιδίων και υλικών', 'Samples', 'Tile and material samples' ),
	'project'  => array( 'typeProject', 'typeProjectDesc', 'Μελέτη έργου', 'Επιλογές για ολόκληρο έργο', 'Project study', 'Choices for a whole project' ),
	'showroom' => array( 'typeShowroom', 'typeShowroomDesc', 'Ραντεβού showroom', 'Συνάντηση με σύμβουλο', 'Showroom appointment', 'Meet an adviser' ),
);
$afoideli_band_roles = array(
	'homeowner' => array( 'roleHomeowner', 'Ιδιώτης', 'Homeowner' ),
	'designer'  => array( 'roleDesigner', 'Αρχιτέκτονας ή διακοσμητής', 'Architect or designer' ),
	'engineer'  => array( 'roleEngineer', 'Μηχανικός ή κατασκευαστής', 'Engineer or builder' ),
	'hotel'     => array( 'roleHotel', 'Ξενοδοχείο ή developer', 'Hotel or developer' ),
	'other'     => array( 'roleOther', 'Άλλο', 'Other' ),
);
$afoideli_band_chip = isset( $afoideli_band['chip'] ) && is_string( $afoideli_band['chip'] ) && '' !== $afoideli_band['chip'] ? $afoideli_band['chip'] : $afoideli_band['name'];
$afoideli_band_ask  = str_replace( '{name}', $afoideli_band['name'], $afoideli_band_w( 'site.common.askAbout', 'Ρωτήστε για το {name}', 'Ask about {name}' ) );
?>
<section class="ad-section site-section--request site-enquiry-band" id="enquiry"><div class="ad-wrap"><div class="ad-enquiry"><div class="ad-stack"><div class="ad-stack site-sechead"><p class="ad-eyebrow"><?php echo esc_html( $afoideli_band_w( 'site.common.enquiry', 'Αίτημα', 'Enquiry' ) ); ?></p><h2 class="ad-h2"><?php echo esc_html( $afoideli_band_ask ); ?></h2></div></div><form class="ad-form site-enquiry--compact" novalidate="" aria-labelledby="<?php echo esc_attr( $afoideli_band_id ); ?>-title" action="#enquiry" enctype="multipart/form-data" method="POST" data-afd-form="enquiry" data-afd="LiveEnquiryForm" data-afd-i="0"><div class="ad-notice ad-notice--error" hidden="" tabindex="-1"><?php echo $afoideli_band_alert; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?><div><p class="ad-notice__title"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.errorSummaryTitle', 'Ελέγξτε τα παρακάτω:', 'Check the following:' ) ); ?></p><ul></ul></div></div><h2 class="ad-sr" id="<?php echo esc_attr( $afoideli_band_id ); ?>-title" tabindex="-1"><?php echo esc_html( $afoideli_band['title'] ); ?></h2><div class="ad-field site-enquiry__about"><p class="ad-field__label"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.about', 'Σχετικά με', 'About' ) ); ?></p><ul class="ad-chiprow"><li><button type="button" class="ad-chip ad-chip--context" aria-label="<?php echo esc_attr( str_replace( '{item}', $afoideli_band_chip, $afoideli_band_w( 'tpl.enquiryForm.removeItem', 'Αφαίρεση {item}', 'Remove {item}' ) ) ); ?>"><?php echo esc_html( $afoideli_band_chip ); ?><?php echo $afoideli_band_x; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></li></ul></div><fieldset class="ad-fieldset"><legend><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.typeLegend', 'Τι χρειάζεστε;', 'What do you need?' ) ); ?></legend><div class="ad-choices">
<?php
$afoideli_band_first = true;
foreach ( $afoideli_band_types as $afoideli_band_value => $afoideli_band_type ) :
	?>
<label class="ad-choice"><input type="radio"<?php echo $afoideli_band_first ? ' id="' . esc_attr( $afoideli_band_id ) . '-type"' : ''; ?> name="type" value="<?php echo esc_attr( $afoideli_band_value ); ?>"><span class="ad-choice__title"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.' . $afoideli_band_type[0], $afoideli_band_type[2], $afoideli_band_type[4] ) ); ?></span><span class="ad-choice__desc"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.' . $afoideli_band_type[1], $afoideli_band_type[3], $afoideli_band_type[5] ) ); ?></span></label>
	<?php
	$afoideli_band_first = false;
endforeach;
?>
</div></fieldset><input type="hidden" name="lang" value="<?php echo esc_attr( $afoideli_band_l ); ?>"><input type="hidden" name="token" value=""><input type="hidden" name="page" value="<?php echo esc_attr( $afoideli_band['page'] ); ?>"><input type="hidden" name="item" value="<?php echo esc_attr( '{"kind":"page"}' ); ?>"><div class="ad-sr" aria-hidden="true"><label for="<?php echo esc_attr( $afoideli_band_id ); ?>-website"><?php echo esc_html( $afoideli_band_w( 'site.enquiry.trapLabel', 'Αφήστε αυτό το πεδίο κενό', 'Leave this field empty' ) ); ?></label><input type="text" id="<?php echo esc_attr( $afoideli_band_id ); ?>-website" tabindex="-1" autocomplete="off" name="website" value=""></div><div class="site-enquiry__fields"><div class="ad-form__row ad-form__row--2"><div class="ad-field"><label class="ad-field__label" for="<?php echo esc_attr( $afoideli_band_id ); ?>-room"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.showroom', 'Showroom', 'Showroom' ) ); ?></label><div class="ad-select ad-select--block"><select id="<?php echo esc_attr( $afoideli_band_id ); ?>-room" name="showroom">
<?php foreach ( $afoideli_band['showrooms'] as $afoideli_band_room ) : ?>
<option value="<?php echo esc_attr( $afoideli_band_room['id'] ); ?>"><?php echo esc_html( $afoideli_band_room['name'] ); ?></option>
<?php endforeach; ?>
<option value="any" selected=""><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.showroomAny', 'Όποιο εξυπηρετεί', 'Either' ) ); ?></option></select><?php echo $afoideli_band_chev; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><?php echo $afoideli_band_error( 'room' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></div><div class="ad-field"><label class="ad-field__label" for="<?php echo esc_attr( $afoideli_band_id ); ?>-role"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.role', 'Είστε', 'You are' ) ); ?></label><div class="ad-select ad-select--block"><select id="<?php echo esc_attr( $afoideli_band_id ); ?>-role" name="role">
<?php foreach ( $afoideli_band_roles as $afoideli_band_value => $afoideli_band_role ) : ?>
<option value="<?php echo esc_attr( $afoideli_band_value ); ?>"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.' . $afoideli_band_role[0], $afoideli_band_role[1], $afoideli_band_role[2] ) ); ?></option>
<?php endforeach; ?>
</select><?php echo $afoideli_band_chev; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><?php echo $afoideli_band_error( 'role' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></div><div class="ad-form__row ad-form__row--2"><div class="ad-field"><label class="ad-field__label" for="<?php echo esc_attr( $afoideli_band_id ); ?>-name"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.name', 'Ονοματεπώνυμο', 'Full name' ) ); ?></label><input class="ad-input" type="text" autocomplete="name" id="<?php echo esc_attr( $afoideli_band_id ); ?>-name" maxlength="120" name="name" value=""><?php echo $afoideli_band_error( 'name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><div class="ad-field"><label class="ad-field__label" for="<?php echo esc_attr( $afoideli_band_id ); ?>-email"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.email', 'Email', 'Email' ) ); ?></label><p class="ad-field__hint" id="<?php echo esc_attr( $afoideli_band_id ); ?>-email-hint"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.emailHint', 'Θα σας απαντήσουμε σε αυτή τη διεύθυνση.', 'We will answer at this address.' ) ); ?></p><input class="ad-input" type="email" autocomplete="email" id="<?php echo esc_attr( $afoideli_band_id ); ?>-email" aria-describedby="<?php echo esc_attr( $afoideli_band_id ); ?>-email-hint" maxlength="254" name="email" value=""><?php echo $afoideli_band_error( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></div><div class="ad-form__row ad-form__row--2"><div class="ad-field"><label class="ad-field__label" for="<?php echo esc_attr( $afoideli_band_id ); ?>-phone"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.phone', 'Τηλέφωνο', 'Phone' ) ); ?> <span class="ad-field__opt"><?php echo esc_html( $afoideli_band_opt ); ?></span></label><input class="ad-input" type="tel" autocomplete="tel" id="<?php echo esc_attr( $afoideli_band_id ); ?>-phone" maxlength="40" name="phone" value=""><?php echo $afoideli_band_error( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><div class="ad-field"><label class="ad-field__label" for="<?php echo esc_attr( $afoideli_band_id ); ?>-area"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.area', 'Περιοχή έργου', 'Project area' ) ); ?> <span class="ad-field__opt"><?php echo esc_html( $afoideli_band_opt ); ?></span></label><input class="ad-input" type="text" id="<?php echo esc_attr( $afoideli_band_id ); ?>-area" maxlength="120" name="area" value=""><?php echo $afoideli_band_error( 'area' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></div><div class="ad-field"><label class="ad-field__label" for="<?php echo esc_attr( $afoideli_band_id ); ?>-message"><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.message', 'Μήνυμα', 'Message' ) ); ?> <span class="ad-field__opt"><?php echo esc_html( $afoideli_band_opt ); ?></span></label><textarea class="ad-textarea" id="<?php echo esc_attr( $afoideli_band_id ); ?>-message" name="message" maxlength="5000"></textarea><?php echo $afoideli_band_error( 'message' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><div class="ad-field"><label class="ad-consent"><input type="checkbox" id="<?php echo esc_attr( $afoideli_band_id ); ?>-consent" aria-describedby="<?php echo esc_attr( $afoideli_band_id ); ?>-consent-error" name="consent"><span><?php echo esc_html( $afoideli_band['consent'] ); ?></span></label><?php echo $afoideli_band_error( 'consent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><div class="ad-btnrow"><button type="submit" class="ad-btn ad-btn--primary ad-btn--lg"><span class="ad-spinner" aria-hidden="true"></span><span><?php echo esc_html( $afoideli_band_w( 'tpl.enquiryForm.submit', 'Αποστολή αιτήματος', 'Send enquiry' ) ); ?></span></button></div></div><div class="ad-notice ad-notice--error" role="status" hidden=""><?php echo $afoideli_band_alert; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><div><p class="ad-notice__title"><?php echo esc_html( $afoideli_band_w( 'site.enquiry.notSentTitle', 'Το αίτημα δεν στάλθηκε.', 'The enquiry was not sent.' ) ); ?></p><p><?php echo esc_html( $afoideli_band_w( 'site.enquiry.failed', 'Ο διακομιστής αλληλογραφίας δεν το δέχτηκε ή δεν απάντησε. Δοκιμάστε ξανά σε λίγο.', 'The mail server did not accept it or did not answer. Try again shortly.' ) ); ?></p></div></div></form></div></div></section>
