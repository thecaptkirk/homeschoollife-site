<?php
/**
 * Visitors: how many people come to the website, what they read, and which
 * sites send them. Counted here, by us, with nothing kept about anyone.
 *
 * HOW IT WORKS: each page tells the site "someone opened this" once. That adds
 * one to today's number for the page, the kind of device, and, when they came
 * from another site, that site's name. Only those totals are saved.
 * NOT KEPT: IP addresses, cookies, IDs, exact times, or what one person did.
 * NOT COUNTED: the planner at /account/, anyone who can edit the site, and robots.
 *
 * It is OFF until someone presses Start counting on the Visitors screen, because
 * the privacy policy has to say it first.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_VISITS_KEEP = 25; // Months of totals, so a month can be compared with the year before.

function tmc_visits_on() {
	return '1' === get_option( 'tmc_visits_on' );
}

/** One row for each day and thing counted. */
function tmc_visits_table() {
	global $wpdb;
	return $wpdb->prefix . 'hsl_visits';
}

function tmc_visits_make_table() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( 'CREATE TABLE ' . tmc_visits_table() . " (
  day date NOT NULL,
  kind varchar(8) NOT NULL,
  name varchar(180) NOT NULL,
  n int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY  (day,kind,name)
) " . $wpdb->get_charset_collate() );
}

function tmc_visits_add( $kind, $name ) {
	global $wpdb;
	$t = tmc_visits_table();
	$wpdb->query( $wpdb->prepare( "INSERT INTO $t (day, kind, name, n) VALUES (%s, %s, %s, 1) ON DUPLICATE KEY UPDATE n = n + 1", current_time( 'Y-m-d' ), $kind, $name ) ); // phpcs:ignore
}

/** Someone who works on the site. Their own looking around is not traffic. */
function tmc_visits_ours() {
	$id = get_current_user_id() ?: (int) wp_validate_auth_cookie( '', 'logged_in' );
	return $id && user_can( $id, 'edit_posts' );
}

/** The page says it was opened. A reload or the Back button is not a new look. */
add_action( 'wp_footer', function () {
	if ( ! tmc_visits_on() || is_preview() || is_404() || is_search() || tmc_visits_ours() || 0 === strpos( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/account' ) ) { // phpcs:ignore
		return;
	}
	$to = wp_json_encode( esc_url_raw( rest_url( 'hsl/v1/seen' ) ) );
	echo "<script>(()=>{const n=performance.getEntriesByType('navigation')[0],go=()=>{let f='';try{f=document.referrer?new URL(document.referrer).hostname:''}catch(e){}fetch($to,{method:'POST',keepalive:true,credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({page:location.pathname,from:f,on:innerWidth<700?'Phone':innerWidth<1100?'Tablet':'Computer'})}).catch(()=>{})};if(navigator.webdriver||(n&&n.type!=='navigate'))return;document.prerendering?document.addEventListener('prerenderingchange',go,{once:true}):go()})()</script>\n"; // phpcs:ignore
}, 99 );

add_action( 'rest_api_init', function () {
	register_rest_route( 'hsl/v1', '/seen', array( 'methods' => 'POST', 'permission_callback' => '__return_true', 'callback' => 'tmc_visits_seen' ) );
} );

/** Count one page. Only our own real pages count, so nobody can fill the list with made-up ones. */
function tmc_visits_seen( WP_REST_Request $r ) {
	$no   = new WP_REST_Response( null, 204 );
	$home = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$ask  = strtolower( (string) wp_parse_url( (string) $r->get_header( 'origin' ), PHP_URL_HOST ) );
	if ( ! tmc_visits_on() || $ask !== $home || tmc_visits_ours() || preg_match( '/bot|crawl|spider|slurp|preview|headless|lighthouse|monitor|curl|python/i', (string) $r->get_header( 'user_agent' ) ) ) {
		return $no;
	}
	$page = (string) $r->get_param( 'page' );
	$from = strtolower( (string) $r->get_param( 'from' ) );
	$on   = $r->get_param( 'on' );
	if ( strlen( $page ) > 170 || ! preg_match( '#^/[a-z0-9/_-]*$#', $page ) ) {
		return $no;
	}
	$page = trailingslashit( $page );
	if ( '/' !== $page && ! url_to_postid( home_url( $page ) ) && ! tmc_visits_group( $page ) ) {
		return $no;
	}
	tmc_visits_add( 'page', $page );
	$bare = static fn( $h ) => preg_replace( '/^www\./', '', $h );
	if ( '' !== $from && $bare( $from ) === $bare( $home ) ) {
		return $no; // They were already here. It is another page of the same visit.
	}
	tmc_visits_add( 'visit', '' );
	tmc_visits_add( 'on', in_array( $on, array( 'Phone', 'Tablet', 'Computer' ), true ) ? $on : 'Computer' );
	tmc_visits_add( 'from', tmc_visits_site( $bare( $from ) ) );
	return $no;
}

/** A list page for a topic, like Dinner. */
function tmc_visits_group( $page ) {
	return get_term_by( 'slug', basename( $page ), 'category' ) || get_term_by( 'slug', basename( $page ), 'post_tag' );
}

/** The name people know a site by. No more than 40 new names a day are kept. */
function tmc_visits_site( $host ) {
	if ( '' === $host ) {
		return 'Typed it in, or an app';
	}
	foreach ( array( 'Google' => '/(^|\.)google\./', 'Bing' => '/(^|\.)bing\.com$/', 'DuckDuckGo' => '/duckduckgo\.com$/', 'Yahoo' => '/(^|\.)yahoo\./', 'Facebook' => '/(^|\.)(facebook|fb)\.(com|me)$/', 'Instagram' => '/(^|\.)instagram\.com$/', 'Pinterest' => '/(^|\.)pinterest\./', 'YouTube' => '/(^|\.)(youtube\.com|youtu\.be)$/', 'X' => '/^(t\.co|x\.com|twitter\.com)$/', 'Reddit' => '/(^|\.)reddit\.com$/', 'ChatGPT' => '/(^|\.)(chatgpt|openai)\.com$/', 'Claude' => '/(^|\.)claude\.ai$/', 'Perplexity' => '/(^|\.)perplexity\.ai$/' ) as $name => $is ) {
		if ( preg_match( $is, $host ) ) {
			return $name;
		}
	}
	global $wpdb;
	$t = tmc_visits_table();
	return preg_match( '/^[a-z0-9.-]{4,80}$/', $host ) && $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE day = %s AND kind = 'from'", current_time( 'Y-m-d' ) ) ) < 40 ? $host : 'Other sites'; // phpcs:ignore
}

add_action( 'tmc_sweep', function () {
	global $wpdb;
	if ( tmc_visits_on() ) {
		$wpdb->query( $wpdb->prepare( 'DELETE FROM ' . tmc_visits_table() . ' WHERE day < %s', gmdate( 'Y-m-d', strtotime( '-' . TMC_VISITS_KEEP . ' months' ) ) ) ); // phpcs:ignore
	}
} );

/* ---- The Visitors screen ---- */

add_action( 'admin_menu', function () {
	add_menu_page( 'Visitors', 'Visitors', 'edit_others_posts', 'hsl-visitors', 'tmc_visits_screen', 'dashicons-chart-bar', 7 );
} );

add_action( 'admin_post_hsl_visits', function () {
	check_admin_referer( 'hsl_visits' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Only an administrator can change this.' );
	}
	$on = ! empty( $_POST['on'] );
	if ( $on ) {
		tmc_visits_make_table();
	}
	update_option( 'tmc_visits_on', $on ? '1' : '0', true );
	wp_safe_redirect( admin_url( 'admin.php?page=hsl-visitors' ) );
	exit;
} );

/** Totals by name for some days, biggest first. */
function tmc_visits_sum( $kind, $from, $to, $by = 'name', $most = 12 ) {
	global $wpdb;
	$t = tmc_visits_table();
	$o = 'day' === $by ? 'day' : 'n DESC, name';
	$c = 'day' === $by ? 'day' : 'name';
	return array_map( 'intval', array_column( (array) $wpdb->get_results( $wpdb->prepare( "SELECT $c AS k, SUM(n) AS n FROM $t WHERE kind = %s AND day BETWEEN %s AND %s GROUP BY $c ORDER BY $o LIMIT %d", $kind, $from, $to, $most ), ARRAY_A ), 'n', 'k' ) ); // phpcs:ignore
}

function tmc_visits_screen() {
	$form = static function ( $on, $label, $class ) {
		if ( current_user_can( 'manage_options' ) ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="hsl_visits"><input type="hidden" name="on" value="' . ( $on ? 1 : '' ) . '">' . wp_nonce_field( 'hsl_visits', '_wpnonce', true, false ) . '<button class="button ' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>'; // phpcs:ignore
		}
	};
	wp_enqueue_style( 'tmc-visits', TMC_URL . 'assets/visits.css', array(), TMC_VERSION );
	echo '<div class="wrap hsl-v"><div class="hsl-v-top"><h1>Visitors</h1>';
	if ( false === get_option( 'tmc_visits_on' ) ) {
		echo '</div><div class="hsl-v-card"><h2>Counting is off</h2><p>Turn it on to see how many people visit, what they read, and which sites send them. It uses no cookies and keeps nothing about any one person.</p><p>Update the privacy policy first, so it says so.</p>';
		$form( true, 'Start counting', 'button-primary' );
		echo '</div></div>';
		return;
	}
	$spans = array( 7 => '7 days', 30 => '30 days', 90 => '90 days', 365 => '1 year' );
	$span  = (int) ( $_GET['days'] ?? 30 ); // phpcs:ignore
	$span  = isset( $spans[ $span ] ) ? $span : 30;
	$day   = static fn( $ago ) => gmdate( 'Y-m-d', strtotime( current_time( 'Y-m-d' ) . " -$ago days" ) );
	$to    = $day( 0 );
	$from  = $day( $span - 1 );
	echo '<nav aria-label="How far back">';
	foreach ( $spans as $n => $l ) {
		echo '<a href="' . esc_url( admin_url( "admin.php?page=hsl-visitors&days=$n" ) ) . '"' . ( $n === $span ? ' aria-current="true"' : '' ) . '>' . esc_html( $l ) . '</a>';
	}
	echo '</nav></div>';
	if ( ! tmc_visits_on() ) {
		echo '<p class="hsl-v-off">Counting is off. These are the numbers from before.</p>';
	}

	$by    = tmc_visits_sum( 'visit', $from, $to, 'day', 400 );
	$pages = tmc_visits_sum( 'page', $from, $to );
	$views = array_sum( tmc_visits_sum( 'page', $from, $to, 'day', 400 ) );
	$was_v = array_sum( tmc_visits_sum( 'visit', $day( 2 * $span - 1 ), $day( $span ), 'day', 400 ) );
	$was_p = array_sum( tmc_visits_sum( 'page', $day( 2 * $span - 1 ), $day( $span ), 'day', 400 ) );
	$all   = array_sum( $by );
	$tile  = static function ( $name, $n, $was ) use ( $span ) {
		$d = $n - $was;
		echo '<div class="hsl-v-card hsl-v-tile"><span>' . esc_html( $name ) . '</span><b>' . esc_html( number_format_i18n( $n ) ) . '</b><small>' . esc_html( ! $was ? 'Nothing before this to compare' : ( $d ? number_format_i18n( abs( $d ) ) . ( $d > 0 ? ' more' : ' fewer' ) : 'The same as' ) . ( $d ? ' than' : '' ) . " the $span days before" ) . '</small></div>';
	};
	echo '<div class="hsl-v-tiles">';
	$tile( 'Visits', $all, $was_v );
	$tile( 'Pages opened', $views, $was_p );
	echo '</div>';

	// One bar for each day, or each week over 90 days.
	$week = $span > 90;
	$bars = array();
	for ( $i = $span - 1; $i >= 0; $i-- ) {
		$d                = $day( $i );
		$k                = $week ? gmdate( 'Y-m-d', strtotime( $d ) - DAY_IN_SECONDS * (int) gmdate( 'w', strtotime( $d ) ) ) : $d;
		$bars[ $k ]       = ( $bars[ $k ] ?? 0 ) + ( $by[ $d ] ?? 0 );
	}
	$top  = max( 1, max( $bars ) );
	$step = 10 ** floor( log10( $top ) );
	foreach ( array( 1, 2, 2.5, 5, 10 ) as $m ) {
		if ( $top <= $m * $step && ( $m * $step ) == (int) ( $m * $step ) ) { // phpcs:ignore
			$top = (int) ( $m * $step );
			break;
		}
	}
	$n     = count( $bars );
	$every = max( 1, (int) ceil( $n / 7 ) );
	echo '<div class="hsl-v-card"><h2>Visits each ' . ( $week ? 'week' : 'day' ) . '</h2><div class="hsl-v-plot" style="--n:' . (int) $n . '"><span class="hsl-v-max">' . esc_html( number_format_i18n( $top ) ) . '</span><div class="hsl-v-bars">';
	$i = 0;
	foreach ( $bars as $d => $v ) {
		$name = ( $week ? 'Week of ' : '' ) . gmdate( $week ? 'M j' : 'D, M j', strtotime( $d ) );
		echo '<div class="hsl-v-bar" tabindex="0" aria-label="' . esc_attr( "$name: $v" ) . '"><i style="--h:' . esc_attr( round( 100 * $v / $top, 2 ) ) . '%"></i><span class="hsl-v-tip"><b>' . esc_html( number_format_i18n( $v ) ) . '</b> ' . esc_html( $name ) . '</span>' . ( 0 === $i % $every ? '<em>' . esc_html( gmdate( 'M j', strtotime( $d ) ) ) . '</em>' : '' ) . '</div>';
		$i++;
	}
	echo '</div></div></div>';

	$list = static function ( $title, $rows, $of, $none ) {
		echo '<div class="hsl-v-card"><h2>' . esc_html( $title ) . '</h2>';
		if ( ! $rows ) {
			echo '<p>' . esc_html( $none ) . '</p></div>';
			return;
		}
		echo '<table><thead><tr><th scope="col">' . esc_html( $of ) . '</th><th scope="col">Count</th></tr></thead><tbody>';
		foreach ( $rows as $k => $v ) {
			echo '<tr><td>' . $k . '</td><td>' . esc_html( number_format_i18n( $v ) ) . '</td></tr>'; // phpcs:ignore
		}
		echo '</tbody></table></div>';
	};
	$named = array();
	foreach ( $pages as $p => $v ) {
		$id = '/' === $p ? 0 : url_to_postid( home_url( $p ) );
		$named[ '<a href="' . esc_url( home_url( $p ) ) . '">' . esc_html( '/' === $p ? 'Home' : ( $id ? wp_specialchars_decode( get_the_title( $id ), ENT_QUOTES ) : $p ) ) . '</a>' ] = $v;
	}
	$plain = static fn( $a ) => array_combine( array_map( 'esc_html', array_keys( $a ) ), $a );
	echo '<div class="hsl-v-two">';
	$list( 'Most opened pages', $named, 'Page', 'Nothing yet. Check back tomorrow.' );
	echo '<div>';
	$list( 'Where they came from', $plain( tmc_visits_sum( 'from', $from, $to ) ), 'Site', 'Nothing yet.' );
	$list( 'What they used', $plain( tmc_visits_sum( 'on', $from, $to ) ), 'Device', 'Nothing yet.' );
	echo '</div></div><div class="hsl-v-foot"><p>A visit is someone arriving from outside the site. Your own visits aren’t counted while you’re signed in. No cookies, and nothing is kept about any one person.</p>';
	tmc_visits_on() ? $form( false, 'Stop counting', '' ) : $form( true, 'Start counting', 'button-primary' );
	echo '</div></div>';
}
