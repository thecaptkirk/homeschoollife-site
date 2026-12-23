<?php
/**
 * The look of the site: loads site.css and site.js, and offers the sections in
 * patterns/ under Patterns > "Homeschool Life" in the page editor.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Before launch: move these fonts into assets/ so pages do not call Google.
const TMC_FONTS = 'https://fonts.googleapis.com/css2?family=Albert+Sans:ital,wght@0,400;0,600;0,700;1,400&family=Young+Serif&display=swap';

/**
 * Styles and script on the site.
 */
function tmc_assets() {
	wp_enqueue_style( 'tmc-fonts', TMC_FONTS, array(), null );
	wp_enqueue_style( 'tmc-site', TMC_URL . 'assets/site.css', array(), TMC_VERSION );
	wp_enqueue_script( 'tmc-site', TMC_URL . 'assets/site.js', array(), TMC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'tmc_assets', 20 );

/**
 * The same styles inside the page editor, so owners see what visitors see.
 */
function tmc_editor_assets() {
	if ( is_admin() ) {
		wp_enqueue_style( 'tmc-fonts', TMC_FONTS, array(), null );
		wp_enqueue_style( 'tmc-site', TMC_URL . 'assets/site.css', array(), TMC_VERSION );
	}
}
add_action( 'enqueue_block_assets', 'tmc_editor_assets' );

/**
 * Sections to insert. Each patterns/<key>.php prints block markup.
 *
 * @return array<string, array{title:string, blockTypes?:string[]}>
 */
function tmc_patterns() {
	return array(
		'hero'        => array( 'title' => 'Hero with house photo' ),
		'skills'      => array( 'title' => 'Skills to teach' ),
		'recipe'      => array( 'title' => 'Recipe card with photo' ),
		'planner'     => array( 'title' => 'Family planner, for the homepage' ),
		'planner-hero' => array( 'title' => 'Family planner: top' ),
		'planner-tour' => array( 'title' => 'Family planner: what it does' ),
		'planner-steps' => array( 'title' => 'Family planner: how it works' ),
		'planner-opening' => array( 'title' => 'Family planner: still building' ),
		'feedback'    => array( 'title' => 'Feedback and help form' ),
		'by-age'      => array( 'title' => 'Skills by age' ),
		'blog'        => array( 'title' => 'From the blog' ),
		'printables'  => array( 'title' => 'Printables' ),
		'signup'      => array( 'title' => 'Email sign-up' ),
		'support'     => array( 'title' => 'Support button' ),
		'ask'         => array( 'title' => 'Share an idea' ),
		// Offered when starting a new post.
		'new-recipe'  => array( 'title' => 'A recipe', 'blockTypes' => array( 'core/post-content' ), 'postTypes' => array( 'post' ) ),
		'new-post'    => array( 'title' => 'A how-to', 'blockTypes' => array( 'core/post-content' ), 'postTypes' => array( 'post' ) ),
	);
}

/**
 * Register them.
 */
function tmc_register_patterns() {
	register_block_pattern_category( 'tmc', array( 'label' => 'Homeschool Life' ) );
	foreach ( tmc_patterns() as $key => $p ) {
		ob_start();
		include TMC_PATH . 'patterns/' . $key . '.php';
		$p['content']    = trim( (string) ob_get_clean() );
		$p['categories'] = array( 'tmc' );
		register_block_pattern( 'tmc/' . $key, $p );
	}
}
add_action( 'init', 'tmc_register_patterns' );
