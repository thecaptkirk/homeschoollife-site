<?php
/**
 * Keeps page addresses working. The server needs one rule, in .htaccess, that
 * hands every address to WordPress. On 2026-12-23 it went missing and every page
 * but the homepage said 404. When it is gone, this puts it back.
 *
 * It runs on any visit WordPress still sees without the rule: the homepage, the
 * dashboard, and scheduled jobs. It writes only WordPress's own part of the file.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Is the rule that hands addresses to WordPress in this text? A line that is commented out does not count. */
function tmc_has_page_rule( $text ) {
	return 1 === preg_match( '/^\s*RewriteEngine\s+On\b/mi', $text ) && 1 === preg_match( '/^\s*RewriteRule\s+\.\s+\S*index\.php\b/mi', $text );
}

/** After the page is sent, look, and put the rule back if it is gone. */
function tmc_keep_page_rule() {
	if ( is_multisite() || ! get_option( 'permalink_structure' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	$file = get_home_path() . '.htaccess';
	$was  = is_readable( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( tmc_has_page_rule( $was ) || ( is_file( $file ) && ! is_readable( $file ) ) || ! got_mod_rewrite() ) {
		return;
	}
	$log = (array) get_option( 'tmc_page_rule', array() );
	if ( $log && end( $log )['at'] > time() - 5 * MINUTE_IN_SECONDS ) {
		return; // Just tried. Don't fight whatever is taking it out.
	}
	clearstatcache( true, $file );
	$there = is_file( $file );
	$new   = array(
		'at'      => time(),
		'found'   => ! $there ? 'the file was gone' : ( '' === trim( $was ) ? 'the file was empty' : ( str_contains( $was, '# BEGIN WordPress' ) ? 'the WordPress part was blank' : 'the WordPress part was gone' ) ),
		'changed' => $there ? (int) filemtime( $file ) : 0, // When something last wrote to it.
	);
	if ( ! $there && is_writable( dirname( $file ) ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
		touch( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	save_mod_rewrite_rules();
	clearstatcache( true, $file );
	$new['fixed'] = is_readable( $file ) && tmc_has_page_rule( (string) file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$log[]        = $new;
	update_option( 'tmc_page_rule', array_slice( $log, -10 ), true );
}
add_action( 'shutdown', 'tmc_keep_page_rule', 10, 0 );

/** Say so on the Dashboard for a week, with what helps find out who did it. */
function tmc_page_rule_notice() {
	$log = (array) get_option( 'tmc_page_rule', array() );
	$x   = $log ? end( $log ) : null;
	if ( ! $x || $x['at'] < time() - WEEK_IN_SECONDS || ! current_user_can( 'manage_options' ) || 'dashboard' !== get_current_screen()->id ) {
		return;
	}
	$when = fn( $t ) => wp_date( 'F j \a\t g:i A', $t );
	$n    = count( array_filter( $log, fn( $l ) => $l['at'] > time() - WEEK_IN_SECONDS ) );
	$say  = $x['fixed']
		? sprintf( 'The site’s pages stopped opening, and this site fixed it by itself on %s.', $when( $x['at'] ) )
		: 'The site’s pages may not be opening, and this site could not fix it by itself. Go to Settings, Permalinks, and click Save Changes.';
	$say .= ' The server’s .htaccess file lost its rule: ' . $x['found'] . ( $x['changed'] ? ', last changed ' . $when( $x['changed'] ) : '' ) . '.';
	$say .= $n > 1 ? " This happened $n times in the past week, so something keeps removing it. Ask the hosting company what is changing that file." : '';
	printf( '<div class="notice notice-%s"><p>%s</p></div>', $x['fixed'] ? 'warning' : 'error', esc_html( $say ) );
}
add_action( 'admin_notices', 'tmc_page_rule_notice' );
