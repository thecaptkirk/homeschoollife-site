<?php
/**
 * What the privacy policy promises about the website: messages from our forms
 * go after 12 months, and pages do not call outside companies for small extras.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_KEEP_MESSAGES = 12; // Months. The privacy policy says this number.

/**
 * Delete old form messages, once a day, after the page is sent.
 */
function tmc_old_messages() {
	if ( (int) get_option( 'tmc_swept' ) > time() - DAY_IN_SECONDS ) {
		return;
	}
	update_option( 'tmc_swept', time(), true );
	do_action( 'tmc_sweep' ); // Comments we never approved, in talk.php.
	if ( ! defined( 'TMST_MSG_TYPE' ) ) {
		return;
	}
	$old = get_posts(
		array(
			'post_type'        => TMST_MSG_TYPE,
			'post_status'      => array_keys( get_post_stati() ),
			'date_query'       => array( array( 'before' => TMC_KEEP_MESSAGES . ' months ago' ) ),
			'posts_per_page'   => 100,
			'fields'           => 'ids',
			'suppress_filters' => true,
		)
	);
	foreach ( $old as $id ) {
		wp_delete_post( $id, true );
	}
	if ( 100 === count( $old ) ) {
		update_option( 'tmc_swept', 0, true ); // More to go. Carry on with the next visit.
	}
}
add_action( 'shutdown', 'tmc_old_messages' );

// Browsers draw emoji themselves. WordPress would otherwise ask s.w.org for them.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_filter( 'emoji_svg_url', '__return_false' );
