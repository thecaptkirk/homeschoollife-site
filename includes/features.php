<?php
/**
 * A page for each part of the planner, at /family-planner/<name>/, and the
 * coming soon page. Each has a demo that plays by itself, like a short video.
 *
 * TO CHANGE A PAGE: edit it in WordPress. The words below are what a new page
 * starts with (Patterns > Homeschool Life > "Feature: ...").
 * TO CHANGE A DEMO: edit demos/<name>.php. It holds the screen and the steps.
 *   - [hsl_demo name="meals"] shows one anywhere.
 *   - [hsl_features] lists every page under /family-planner/, except this one.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The pages, by address: name, photo, heading, line under it, heading for the cards, the cards, its guide, and paid or not.
 *
 * @return array<string, array>
 */
function tmc_features() {
	return array(
		'meals' => array( 'Meals', 'flowers', 'Dinner, Figured Out', 'Pick the meals. The planner works out what to buy.', 'More About Meals', array(
			'Hundreds of Recipes' => 'Every recipe on this site is ready to add, with photos, steps, and how long it takes.',
			'Your Own, Too'       => 'Type in the family favorites. Only your family sees them, unless you share one.',
			'Cooking for More?'   => 'Change the servings, and every amount changes with it.',
			'Use What You Have'   => 'Keep a pantry, and find dinners you can make without a trip to the store.',
			'A Nudge to Start'    => 'Get a reminder when it’s time to start cooking, so dinner is ready on time.',
			'Works at the Store'  => 'Your list still opens on your phone when there’s no signal.',
		), 'food', false ),
		'ai'    => array( 'Your Own AI', 'ocean', 'Just Ask for It', 'Connect the AI you already use. Tell it what you need, and it fills in your planner.', 'You Stay in Charge', array(
			'Use the One You Like'  => 'It works with Claude, ChatGPT, Gemini, Grok, Perplexity, and Mistral. You need your own account with them.',
			'You Pick What It Sees' => 'For each part of the planner, choose Off, See, or See and change.',
			'Undo Anything'         => 'Each change is listed, and you can undo it for 30 days.',
			'Check Its Work'        => 'AI makes mistakes. Look over what it added, especially dates and amounts.',
			'It Can’t Spend Money'  => 'The budget only keeps track. Nothing here can pay a bill or reach your bank.',
			'Don’t Want It?'        => 'Leave it off. Everything in the planner works without it.',
		), 'ai', false ),
	);
}

/** The top of a feature page: words, two buttons, and the demo. */
function tmc_feature_page( $slug ) {
	list( , $photo, $title, $line, $more, $cards, $guide, $paid ) = tmc_features()[ $slug ];
	$buttons = "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">" . tmc_tip_button( 'Tell Me When It Opens', '#opening' ) . tmc_tip_button( 'How to Use It', "/tips/$guide/", true ) . "</div>\n<!-- /wp:buttons -->\n";
	return tmc_tip_box( "tmc-section hsl-plan-top hsl-feature-top is-style-hsl-$photo", tmc_tip_box( 'hsl-plan-copy', tmc_tip_head( $title, 1, $paid ? 'hsl-paid' : '' ) . tmc_tip_say( $line, 'tmc-lead' ) . $buttons ) . tmc_tip_code( 'hsl_demo name="' . $slug . '"' ), true )
		. tmc_tip_box( 'tmc-section hsl-plan-more hsl-feature-more', tmc_tip_head( $more ) . tmc_tip_cards( $cards ), true )
		. tmc_tip_code( 'hsl_features' )
		. WP_Block_Patterns_Registry::get_instance()->get_registered( 'tmc/planner-opening' )['content'];
}

/** The coming soon page. */
function tmc_soon_page() {
	$buttons = "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">" . tmc_tip_button( 'See What’s in It', '/family-planner/', true ) . "</div>\n<!-- /wp:buttons -->\n";
	$sign    = tmc_tip_code( 'tm_signup button="Save My Spot" list="Family planner" thanks="You’re on the list. We’ll email you when new accounts open." consent="We’ll email you about the family planner. Unsubscribe any time."' );
	return tmc_tip_box( 'tmc-section hsl-photo hsl-soon is-style-hsl-valley', tmc_tip_box( 'hsl-soon-copy', tmc_tip_say( 'Coming soon', 'hsl-soon-tag' ) . tmc_tip_head( 'One App for the Whole Homeschool Week', 1 ) . tmc_tip_say( 'School, dinner, jobs, and the budget, all in one place your family shares. We’re putting on the finishing touches now. Leave your email, and you’ll be the first to know.', 'tmc-lead' ) . $sign . $buttons ) . tmc_tip_code( 'hsl_demo name="soon"' ), true )
		. tmc_tip_box( 'tmc-section hsl-plan-more hsl-feature-more', tmc_tip_head( 'What to Expect' ) . tmc_tip_cards( array(
			'It Goes on Your Phone'  => 'Put it on your home screen, and it opens like any other app. iPhone, Android, tablet, or computer.',
			'It’s Free to Try'       => 'It’s free during testing. Later, it’s a subscription with a free 30-day trial first.',
			'It’s Private'           => 'What you put in belongs to your family. We don’t sell it or show ads.',
		) ), true )
		. tmc_tip_code( 'hsl_features' );
}

add_action( 'init', function () {
	foreach ( tmc_features() as $slug => $f ) {
		register_block_pattern( 'tmc/feature-' . $slug, array( 'title' => 'Feature: ' . $f[0], 'categories' => array( 'tmc' ), 'content' => tmc_feature_page( $slug ) ) );
	}
	register_block_pattern( 'tmc/coming-soon', array( 'title' => 'Coming soon', 'categories' => array( 'tmc' ), 'content' => tmc_soon_page() ) );
	add_shortcode( 'hsl_demo', 'tmc_demo' );
	add_shortcode( 'hsl_features', 'tmc_features_list' );
}, 12 );

/** [hsl_demo name="meals"]. The file gives the screen, what it shows in words, and the steps. */
function tmc_demo( $atts ) {
	$name = sanitize_key( $atts['name'] ?? '' );
	$file = TMC_PATH . "demos/$name.php";
	if ( ! $name || ! is_readable( $file ) ) {
		return '';
	}
	wp_enqueue_style( 'tmc-demo', TMC_URL . 'assets/demo.css', array( 'tmc-look' ), TMC_VERSION );
	wp_enqueue_script( 'tmc-demo', TMC_URL . 'assets/demo.js', array(), TMC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	$pic = static fn( $f ) => esc_url( TMC_URL . "assets/demo/$f.webp" );
	ob_start();
	$d = include $file; // Prints the screen. Returns what it shows and the steps.
	$screen = ob_get_clean();
	$tabs   = '';
	foreach ( array_keys( $d['steps'] ) as $i => $n ) {
		$tabs .= '<button type="button" data-go="' . $i . '"' . ( $i ? '' : ' aria-current="step"' ) . '>' . esc_html( $n ) . '<i></i></button>';
	}
	return '<div class="hsl-demo is-' . $name . '" data-steps="' . esc_attr( wp_json_encode( array_values( $d['steps'] ) ) ) . '"><div class="hsl-demo-in"><div class="hsl-demo-stage" role="img" aria-label="' . esc_attr( $d['says'] ) . '"><div class="hsl-demo-screen" aria-hidden="true">' . $screen . '</div></div>'
		. ( count( $d['steps'] ) > 1 ? '<div class="hsl-demo-bar" role="group" aria-label="Parts of the demo">' . $tabs . '<button type="button" class="hsl-demo-stop" data-stop aria-label="Pause the demo"></button></div>' : '' ) . '</div></div>';
}

/** [hsl_features]: the other feature pages that are up. */
function tmc_features_list() {
	$home = get_page_by_path( 'family-planner' );
	$h    = '';
	foreach ( $home ? get_pages( array( 'parent' => $home->ID, 'sort_column' => 'menu_order,post_title' ) ) : array() as $p ) {
		$f = tmc_features()[ $p->post_name ] ?? null;
		if ( $f && get_queried_object_id() !== $p->ID ) {
			$h .= '<li class="is-style-hsl-' . $f[1] . '"><a href="' . esc_url( get_permalink( $p ) ) . '"><b>' . esc_html( $f[0] ) . '</b><span>' . esc_html( $f[3] ) . '</span></a></li>';
		}
	}
	return $h ? '<section class="alignfull tmc-section hsl-features"><h2>See More of It</h2><ul role="list">' . $h . '</ul></section>' : '';
}
