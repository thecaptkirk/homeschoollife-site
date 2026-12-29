<?php
/**
 * Every page has one job, so nobody lands on a nearly empty one. Life Skills
 * took over from the Blog page, and holds the how-tos. A how-to topic gets a page
 * of its own once it has enough in it. Until then its address opens Life Skills.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_ENOUGH = 6; // How-tos a topic needs before it has its own page.

/** The Life Skills page, or an empty string while there isn't one. */
function tmc_life_skills_url() {
	$p = get_page_by_path( 'life-skills' );
	return $p && 'publish' === $p->post_status ? get_permalink( $p ) : '';
}

/** Is this a topic with too little in it to open? Recipe groups are never one. */
function tmc_small_topic( $term ) {
	return $term instanceof WP_Term && 'category' === $term->taxonomy && ! $term->parent && 'recipes' !== $term->slug && $term->count < TMC_ENOUGH;
}

/** Searching the site searches the recipes, which have a search page of their own. */
add_action( 'template_redirect', function () {
	if ( is_search() && ! is_feed() ) {
		wp_safe_redirect( add_query_arg( 'find', rawurlencode( mb_substr( get_search_query( false ), 0, 60 ) ), home_url( '/recipes/' ) ), 302 );
		exit;
	}
}, 5 );

add_filter( 'term_link', function ( $url, $term ) {
	return ! is_admin() && tmc_small_topic( $term ) && tmc_life_skills_url() ? tmc_life_skills_url() . '#how-tos' : $url;
}, 20, 2 );

add_action( 'template_redirect', function () {
	$to = is_feed() || is_preview() ? '' : tmc_life_skills_url();
	if ( ! $to ) {
		return;
	}
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( 'blog' === $path || str_starts_with( $path, 'blog/page/' ) ) {
		wp_safe_redirect( $to, 301 );
		exit;
	}
	if ( is_category() && tmc_small_topic( get_queried_object() ) ) {
		wp_safe_redirect( $to . '#how-tos', 302 ); // Not for good: the topic may grow.
		exit;
	}
	if ( is_date() ) {
		wp_safe_redirect( home_url( '/' ), 302 );
		exit;
	}
}, 5 );

/** Leave them out of the list Google reads, too. */
add_filter( 'wp_sitemaps_taxonomies_query_args', function ( $args, $tax ) {
	if ( 'category' === $tax && tmc_life_skills_url() ) {
		$small           = array_filter( get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) ), 'tmc_small_topic' );
		$args['exclude'] = array_merge( (array) ( $args['exclude'] ?? array() ), wp_list_pluck( $small, 'term_id' ) );
	}
	return $args;
}, 10, 2 );

/**
 * What our lists show. "dinner" is four dinners with photos, a new set each day.
 * "howto" is everything that isn't a recipe.
 */
add_filter( 'query_loop_block_query_vars', function ( $q, $block ) {
	$what    = $block->context['query']['tmc'] ?? '';
	$recipes = $what ? get_category_by_slug( 'recipes' ) : null;
	if ( ! $recipes ) {
		return $q;
	}
	if ( 'howto' === $what ) {
		$q['cat'] = '-' . $recipes->term_id;
	} elseif ( 'dinner' === $what ) {
		$dinner          = get_terms( array( 'taxonomy' => 'category', 'parent' => $recipes->term_id, 'slug' => 'dinner' ) );
		$q['cat']        = $dinner ? $dinner[0]->term_id : $recipes->term_id;
		$q['orderby']    = 'RAND(' . wp_date( 'Ymd' ) . ')';
		$q['meta_query'] = array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) );
	}
	return $q;
}, 10, 2 );
