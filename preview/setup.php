<?php
/** Runs only in the local preview: builds the pages and posts. Photos load from Pexels here; the live site gets real copies. */
if ( ! file_exists( '/wordpress/wp-load.php' ) ) {
	exit;
}
require '/wordpress/wp-load.php';
file_put_contents( WPMU_PLUGIN_DIR . '/preview-photos.php', '<?php add_filter( "post_thumbnail_html", function ( $h, $id ) { $u = get_post_meta( $id, "_preview_photo", true ); return $u ? sprintf( "<img src=\"%s\" alt=\"%s\">", esc_url( $u ), esc_attr( get_post_meta( $id, "_preview_alt", true ) ) ) : $h; }, 10, 2 );' );
update_option( 'blogname', 'Homeschool Life' );
update_option( 'blogdescription', 'Education Begins At Home' );
global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%category%/%postname%/' );
foreach ( get_posts( array( 'numberposts' => -1 ) ) as $old ) {
	wp_delete_post( $old->ID, true );
}
foreach ( json_decode( file_get_contents( TMC_PATH . 'content/posts.json' ), true ) as $p ) {
	$cat = term_exists( $p['cat'], 'category' );
	$cat = $cat ? $cat : wp_insert_term( $p['cat'], 'category' );
	$id  = wp_insert_post( wp_slash( array( 'post_title' => $p['title'], 'post_name' => $p['slug'], 'post_status' => 'publish', 'post_date' => $p['date'], 'post_excerpt' => $p['excerpt'], 'post_content' => $p['content'], 'post_category' => array( (int) $cat['term_id'] ) ) ) );
	update_post_meta( $id, '_preview_photo', 'https://images.pexels.com/photos/' . $p['photo'] . '/pexels-photo-' . $p['photo'] . '.jpeg?auto=compress&cs=tinysrgb&w=1300' );
	update_post_meta( $id, '_preview_alt', $p['alt'] );
}
$make = function ( $title, $keys ) {
	$c = '';
	foreach ( $keys as $k ) {
		$c .= WP_Block_Patterns_Registry::get_instance()->get_registered( 'tmc/' . $k )['content'] . "\n\n";
	}
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_title' => $title, 'post_status' => 'publish', 'post_content' => wp_slash( $c ) ) );
	if ( $keys ) {
		update_post_meta( $id, '_wp_page_template', 'full-page' );
	}
	return $id;
};
update_option( 'page_on_front', $make( 'Home', array( 'hero', 'skills', 'recipe', 'planner', 'by-age', 'blog', 'printables', 'signup', 'ask' ) ) );
$make( 'Family planner', array( 'planner-hero', 'planner-tour', 'planner-steps', 'feature-list', 'planner-opening', 'support', 'feedback' ) );
update_option( 'page_for_posts', $make( 'Blog', array() ) );
update_option( 'show_on_front', 'page' );
$pid = $make( 'Printables', array( 'printables', 'ask' ) );
$c   = get_post( $pid )->post_content;
$c   = preg_replace( '#<!-- wp:heading -->\s*<h2 class="wp-block-heading">(.*?)</h2>#s', '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">$1</h1>', $c, 1 );
wp_update_post( wp_slash( array( 'ID' => $pid, 'post_content' => $c ) ) );
flush_rewrite_rules();

// The privacy policy, when the preview is given one to try.
if ( is_readable( '/tmp/policy-blocks/blocks.html' ) ) {
	$pp = (int) get_option( 'wp_page_for_privacy_policy' );
	$pp = $pp ? $pp : $make( 'Privacy policy', array() );
	wp_update_post( array( 'ID' => $pp, 'post_title' => 'Privacy policy', 'post_name' => 'privacy-policy', 'post_status' => 'publish', 'post_content' => wp_slash( file_get_contents( '/tmp/policy-blocks/blocks.html' ) ) ) );
	update_post_meta( $pp, '_wp_page_template', 'full-page' );
	update_option( 'wp_page_for_privacy_policy', $pp );
}

// Planner tips, as they are made on the live site.
$tips = $make( 'Get the Most Out of It', array( 'tips' ) );
wp_update_post( array( 'ID' => $tips, 'post_name' => 'tips', 'post_excerpt' => 'A short guide for each part of the Homeschool Life family planner.' ) );
$n = 0;
foreach ( tmc_tips() as $slug => $t ) {
	$id = $make( $t[0], array( 'tips-' . $slug ) );
	wp_update_post( wp_slash( array( 'ID' => $id, 'post_name' => $slug, 'post_parent' => $tips, 'menu_order' => ++$n, 'post_excerpt' => $t[4] ) ) );
}

// A page for each part of the planner, and the coming soon page.
$fp = get_page_by_path( 'family-planner' );
$n  = 0;
foreach ( tmc_features() as $slug => $f ) {
	$id = $make( $f[0], array( 'feature-' . $slug ) );
	wp_update_post( wp_slash( array( 'ID' => $id, 'post_name' => $slug, 'post_parent' => $fp->ID, 'menu_order' => ++$n, 'post_excerpt' => $f[3] ) ) );
}
$make( 'Coming Soon', array( 'coming-soon' ) );
$make( 'Plans', array( 'plans' ) );
$make( 'Terms', array( 'terms' ) );

// Made-up visitor numbers, only in this practice copy.
tmc_visits_make_table();
update_option( 'tmc_visits_on', '1' );
global $wpdb;
mt_srand( 7 );
for ( $i = 75; $i >= 0; $i-- ) {
	$d = gmdate( 'Y-m-d', strtotime( current_time( 'Y-m-d' ) . " -$i days" ) );
	$v = (int) ( ( 76 - $i ) * .55 + mt_rand( 4, 26 ) );
	foreach ( array( array( 'visit', '', 1 ), array( 'on', 'Phone', .62 ), array( 'on', 'Computer', .3 ), array( 'on', 'Tablet', .08 ), array( 'from', 'Google', .4 ), array( 'from', 'Pinterest', .25 ), array( 'from', 'Facebook', .2 ), array( 'from', 'Typed it in, or an app', .15 ), array( 'page', '/', .7 ), array( 'page', '/family-planner/', .5 ), array( 'page', '/family-planner/meals/', .3 ), array( 'page', '/printables/', .25 ), array( 'page', '/tips/', .2 ) ) as $x ) {
		$wpdb->insert( tmc_visits_table(), array( 'day' => $d, 'kind' => $x[0], 'name' => $x[1], 'n' => max( 1, round( $v * $x[2] ) ) ) );
	}
}
