<?php
/**
 * Tells Google a post is a recipe, reading the ingredients and steps straight
 * from the post so there is nothing extra to fill in.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The text of each list item in the first list matching a pattern.
 *
 * @param string $html    Post content.
 * @param string $pattern Regex whose first group is the inside of the list.
 * @return string[]
 */
function tmc_list_items( $html, $pattern ) {
	if ( ! preg_match( $pattern, $html, $m ) || ! preg_match_all( '#<li[^>]*>(.*?)</li>#s', $m[1], $li ) ) {
		return array();
	}
	return array_map( function ( $t ) {
		return trim( html_entity_decode( wp_strip_all_tags( $t ), ENT_QUOTES, 'UTF-8' ) );
	}, $li[1] );
}

/**
 * Print the recipe details for search engines.
 */
function tmc_recipe_schema() {
	if ( ! is_singular( 'post' ) || ! has_category( 'recipes' ) ) {
		return;
	}
	$post  = get_queried_object();
	$need  = tmc_list_items( $post->post_content, '#hsl-ingredients.*?<ul[^>]*>(.*?)</ul>#s' );
	$steps = tmc_list_items( $post->post_content, '#<ol[^>]*hsl-steps[^>]*>(.*?)</ol>#s' );
	if ( ! $need || ! $steps ) {
		return;
	}
	$data  = array(
		'@context'           => 'https://schema.org',
		'@type'              => 'Recipe',
		'name'               => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
		'description'        => wp_strip_all_tags( get_the_excerpt( $post ) ),
		'datePublished'      => get_the_date( 'c', $post ),
		'author'             => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ) ),
		'recipeIngredient'   => $need,
		'recipeInstructions' => array_map( function ( $t ) {
			return array( '@type' => 'HowToStep', 'text' => $t );
		}, $steps ),
	);
	$image = get_the_post_thumbnail_url( $post, 'full' );
	if ( $image ) {
		$data['image'] = array( $image );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
}
add_action( 'wp_head', 'tmc_recipe_schema' );
