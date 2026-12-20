<?php
/**
 * For disposable test sites only (tests/v2/README.md): never deployed. Every email WordPress would send is written to
 * a file instead and reported as sent, so an enquiry can be tested end to end with no real mail leaving the machine.
 * The file is AFD_V2_MAIL_LOG when defined, else wp-content/afd-mail-capture.jsonl.
 */

add_filter(
	'pre_wp_mail',
	static function ( $sent, $atts ) {
		$log = defined( 'AFD_V2_MAIL_LOG' ) ? AFD_V2_MAIL_LOG : WP_CONTENT_DIR . '/afd-mail-capture.jsonl';
		$to  = is_array( $atts['to'] ) ? $atts['to'] : explode( ',', (string) $atts['to'] );
		$row = array(
			'at'      => gmdate( 'c' ),
			'to'      => array_map( 'trim', $to ),
			'subject' => (string) $atts['subject'],
			'message' => (string) $atts['message'],
			'headers' => $atts['headers'],
		);
		file_put_contents( $log, wp_json_encode( $row, JSON_UNESCAPED_UNICODE ) . "\n", FILE_APPEND | LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		return true;
	},
	10,
	2
);
