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


/**
 * Styles and script on the site.
 */
function tmc_assets() {
	wp_enqueue_style( 'tmc-fonts', TMC_URL . 'assets/fonts.css', array(), TMC_VERSION );
	wp_enqueue_style( 'tmc-site', TMC_URL . 'assets/site.css', array(), TMC_VERSION );
	wp_enqueue_style( 'tmc-look', TMC_URL . 'assets/look.css', array( 'tmc-site' ), TMC_VERSION );
	wp_enqueue_script( 'tmc-site', TMC_URL . 'assets/site.js', array(), TMC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'tmc_assets', 20 );

/**
 * The same styles inside the page editor, so owners see what visitors see.
 */
function tmc_editor_assets() {
	if ( is_admin() ) {
		wp_enqueue_style( 'tmc-fonts', TMC_URL . 'assets/fonts.css', array(), TMC_VERSION );
		wp_enqueue_style( 'tmc-site', TMC_URL . 'assets/site.css', array(), TMC_VERSION );
		wp_enqueue_style( 'tmc-look', TMC_URL . 'assets/look.css', array( 'tmc-site' ), TMC_VERSION );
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
		'hero'        => array( 'title' => 'Homepage: top' ),
		'dinner'      => array( 'title' => 'Homepage: what’s for dinner' ),
		'recipe'      => array( 'title' => 'Homepage: every recipe is a lesson' ),
		'ages'        => array( 'title' => 'Homepage: pick an age' ),
		'planner'     => array( 'title' => 'Family planner, for the homepage' ),
		'planner-hero' => array( 'title' => 'Family planner: top' ),
		'planner-tour' => array( 'title' => 'Family planner: every spotlight' ),
		'planner-spot' => array( 'title' => 'Planner spotlight' ),
		'planner-steps' => array( 'title' => 'Family planner: also in there, and how it works' ),
		'planner-opening' => array( 'title' => 'Family planner: still building' ),
		'feedback'    => array( 'title' => 'Feedback and help form' ),
		'by-age'      => array( 'title' => 'Life Skills: skills by age' ),
		'how-tos'     => array( 'title' => 'Life Skills: how-tos' ),
		'printables'  => array( 'title' => 'Printables' ),
		'signup'      => array( 'title' => 'Email sign-up' ),
		'support'     => array( 'title' => 'Support button' ),
		'ask'         => array( 'title' => 'Share an idea' ),
		// Offered when starting a new post. Recipes have their own screen: Recipes in the dashboard menu.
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
