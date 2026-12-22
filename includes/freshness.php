<?php
/**
 * Visitors always get the newest page.
 *
 * The hosting (Apache mod_expires) tells browsers to keep every page for 30
 * days, so an edit or a removed post stays visible to anyone who has been here
 * before. mod_expires leaves a response alone when it already has an Expires
 * header, so pages send their own. Images, CSS, and fonts keep the 30 days.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ask browsers to check for a newer page on every visit.
 */
function tmc_fresh_pages() {
	if ( headers_sent() || is_user_logged_in() ) {
		return; // WordPress already sends stricter headers to signed-in people.
	}
	header( 'Cache-Control: no-cache, must-revalidate, max-age=0' );
	header( 'Expires: Wed, 11 Jan 1984 05:00:00 GMT' );
}
add_action( 'send_headers', 'tmc_fresh_pages' );

/**
 * Give the printables a new address with each version, so a changed PDF is
 * never the old one from the browser.
 *
 * @param string $html Page content.
 * @return string
 */
function tmc_fresh_printables( $html ) {
	return preg_replace( '#(/assets/printables/[a-z0-9-]+\.(?:pdf|png))(?=")#', '$1?ver=' . TMC_VERSION, $html );
}
add_filter( 'the_content', 'tmc_fresh_printables', 20 );
