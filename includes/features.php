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
		'calendar' => array( 'Calendar', 'forest', 'Who Needs to Be Where', 'Everyone’s plans on one calendar, each in their own color.', 'More About the Calendar', array(
			'Type It One Time' => 'Lessons and practices can repeat every week, every two weeks, every month, or every year.',
			'A Color for Everyone' => 'You can tell whose event it is before you read it.',
			'The Whole Day Together' => 'Tap a day to see its events, meals, and bills in one place.',
			'See It on Your Phone' => 'It can show up in the calendar app you already use.',
			'A Nudge in Time' => 'Get a reminder an hour before, or the day before.',
			'Works With No Signal' => 'In the app, your calendar still opens when you’re out of range.',
		), 'calendar', false ),
		'meals' => array( 'Meals', 'flowers', 'Dinner, Figured Out', 'Pick the meals. The planner works out what to buy.', 'More About Meals', array(
			'Hundreds of Recipes' => 'Every recipe on this site is ready to add, with photos, steps, and how long it takes.',
			'Your Own, Too' => 'Type in the family favorites. Only your family sees them, unless you share one.',
			'Cooking for More?' => 'Change the servings, and every amount changes with it.',
			'Use What You Have' => 'Keep a pantry, and find dinners you can make without a trip to the store.',
			'A Nudge to Start' => 'Get a reminder when it’s time to start cooking, so dinner is ready on time.',
			'Works at the Store' => 'Your list still opens on your phone when there’s no signal.',
		), 'food', false ),
		'lists' => array( 'Lists', 'lake', 'One List, Everyone’s On It', 'Groceries, to-dos, packing, and goals. Change one, and the whole family sees it.', 'More About Lists', array(
			'It Sorts Itself' => 'Type a few things with commas between them. They land under the right part of the store.',
			'Shop Together' => 'Two people can work on the same list at once.',
			'A List for Each Person' => 'Everyone can have their own to-dos, grouped by today and this week.',
			'Make Any List' => 'Packing for a trip, a project, or goals for the year.',
			'Fill the Pantry' => 'After you shop, send what you bought to your pantry in one tap.',
			'No Signal? No Problem' => 'In the app, your lists still open at the back of the store.',
		), 'lists', false ),
		'school' => array( 'School', 'fall', 'Your Records, Done as You Go', 'Check off lessons. The hours, days, and grades add up on their own.', 'More About School', array(
			'Each Child, Each Subject' => 'Pick the days and how long it usually takes. Today’s lessons show up by themselves.',
			'Count the Extras' => 'Books, field trips, and life skills belong in the record too.',
			'Someone Sick?' => 'Move the lessons ahead, and nothing gets lost.',
			'Grades If You Want Them' => 'Add a grade or a note to a lesson, or skip it.',
			'Use Last Year Again' => 'Copy an earlier year’s subjects. Grades and checkmarks stay behind.',
			'Check Your State’s Rules' => 'Each state asks for different things, so find out what yours wants first.',
		), 'school', true ),
		'rewards' => array( 'Jobs and Rewards', 'woods', 'They Know What to Do', 'Children see their own jobs, earn points, and trade them for something good.', 'More About Rewards', array(
			'Their Own Screen' => 'Each child gets a simple screen. An adult code keeps them on it.',
			'You Say Yes' => 'Check each job before the points count, or let them count right away.',
			'You Pick the Prizes' => 'Fill the shop with things you’re happy to give, like picking the movie.',
			'Something to Save For' => 'They can see how close they are to the big one.',
			'Bonus Points' => 'Give a few extra for kindness, or for help you didn’t ask for.',
			'Turn It Off' => 'No children at home? One switch hides all of it.',
		), 'rewards', false ),
		'budget' => array( 'Budget', 'winter', 'Know What’s Left Before You Spend', 'Give every dollar a job, then watch what’s left.', 'More About the Budget', array(
			'Paid Every Two Weeks?' => 'Put in each paycheck and when it comes. It’s fine if it changes.',
			'Quick Buttons' => 'Pick up to 10 categories you use the most, so they’re always in front.',
			'Bills on the Calendar' => 'Each one shows up on the day it’s due.',
			'Went Over?' => 'Move money from a category that has some left.',
			'Look Back' => 'See the whole month on one page, or print it.',
			'It Never Touches Your Bank' => 'You type in what you spend. It only keeps track.',
		), 'budget', true ),
		'family-info' => array( 'Family Info and Sitters', 'dock', 'Ready for the Sitter', 'Who to call, bedtime, and tonight’s dinner, in one text you can copy.', 'More About Family Info', array(
			'Fill It In One Time' => 'Bedtime, snacks, screen time, and house rules. Say which child each one is for.',
			'You Pick What Goes' => 'Turn parts on or off, and check the text before you send it.',
			'Private Notes Stay Put' => 'Allergies, medicine, and door codes stay on your device. We never get them.',
			'Share the Calendar' => 'Send a grandparent a link. They don’t need an account, and they can’t change anything.',
			'Links Can Stop' => 'Pick how long a link works, or turn it off any time.',
			'One for the Fridge' => 'Print it for anyone who’d rather have paper.',
		), 'family-info', false ),
		'ai' => array( 'Your Own AI', 'ocean', 'Just Ask for It', 'Connect the AI you already use. Tell it what you need, and it fills in your planner.', 'You Stay in Charge', array(
			'Use the One You Like' => 'It works with Claude, ChatGPT, Gemini, Grok, Perplexity, and Mistral. You need your own account with them.',
			'You Pick What It Sees' => 'For each part of the planner, choose Off, See, or See and change.',
			'Undo Anything' => 'Each change is listed, and you can undo it for 30 days.',
			'Check Its Work' => 'AI makes mistakes. Look over what it added, especially dates and amounts.',
			'It Can’t Spend Money' => 'The budget only keeps track. Nothing here can pay a bill or reach your bank.',
			'Don’t Want It?' => 'Leave it off. Everything in the planner works without it.',
		), 'ai', true ),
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
	/* Shorthand for the files in demos/. */
	$app  = static fn( $photo, $title, $pill, $left, $right ) => '<div class="d-app is-style-hsl-' . $photo . '"><div class="d-top"><b data-d="title">' . $title . '</b><span class="d-pill" data-d="pill">' . $pill . '</span></div><div class="d-cols">' . $left . '<div class="d-side" data-d="side">' . $right . '</div></div></div>';
	$pane = static fn( $k, $in, $on = false ) => '<div class="d-card d-pane' . ( $on ? ' on' : '' ) . '" data-d="' . $k . '">' . $in . '</div>';
	$face = static fn( $n, $c ) => '<i class="d-face" style="--c:' . $c . ';font-style:normal">' . $n[0] . '</i>';
	$img  = static fn( $f ) => '<img src="' . $pic( $f ) . '" alt="" width="200" height="200">';
	$show = static fn( $p ) => array( array( 0, 'off', '.d-pane' ), array( 0, 'on', $p ), array( 620, 'on', 'side' ) );
	$tap  = static fn( $k, $ms = 60 ) => array( $ms, 'tap', $k );
	$cam  = static fn( $k = '', $z = 1, $ms = 500 ) => array( $ms, 'cam', $k, $z );
	ob_start();
	$d = include $file; // Prints the screen. Returns what it shows and the steps.
	$screen = ob_get_clean();
	$flat   = static function ( $l ) use ( &$flat ) {
		$o = array();
		foreach ( $l as $x ) {
			$o = is_array( $x[0] ?? null ) ? array_merge( $o, $flat( $x ) ) : array_merge( $o, $x ? array( $x ) : array() );
		}
		return $o;
	};
	$d['steps'] = array_map( $flat, $d['steps'] );
	$around = '';
	foreach ( $d['around'] ?? array() as $x ) {
		$around .= '<div class="d-side-card" aria-hidden="true"><b>' . esc_html( $x[0] ) . '</b>' . esc_html( $x[1] ) . '</div>';
	}
	$air = '';
	if ( $around ) { // Light in the air, or snow. The places are always the same, so nothing jumps on a new visit.
		for ( $i = 0; $i < 22; $i++ ) {
			$n    = static fn( $k, $lo, $hi ) => $lo + ( ( $i * $k + 11 ) % 97 ) / 97 * ( $hi - $lo );
			$air .= sprintf( '<i style="--x:%d%%;--y:%d%%;--s:%dpx;--b:%.1fpx;--t:%.1fs;--w:-%.1fs;--dr:%dpx"></i>', $n( 37, 1, 98 ), $n( 53, 22, 98 ), $n( 29, 4, 13 ), $n( 41, .4, 3 ), $n( 23, 9, 18 ), $n( 61, 0, 18 ), $n( 47, -70, 70 ) );
		}
		$air = '<div class="d-air" aria-hidden="true">' . $air . '</div>';
	}
	$tabs   = '';
	foreach ( array_keys( $d['steps'] ) as $i => $n ) {
		$tabs .= '<button type="button" data-go="' . $i . '"' . ( $i ? '' : ' aria-current="step"' ) . '>' . esc_html( $n ) . '<i></i></button>';
	}
	return '<div class="hsl-demo is-' . $name . ( 'budget' === $name ? ' is-winter' : '' ) . '" data-steps="' . esc_attr( wp_json_encode( array_values( $d['steps'] ) ) ) . '">' . $air . '<div class="hsl-demo-in">' . $around . '<div class="hsl-demo-stage" role="img" aria-label="' . esc_attr( $d['says'] ) . '"><div class="hsl-demo-screen" aria-hidden="true">' . $screen . '</div></div>'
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
