<?php
/**
 * The Family Planner page.
 *
 * TO CHANGE THE PAGE: edit it in WordPress like any other page. Each part of the
 * planner is a "Spotlight" block group:
 *   - Reword or reorder it, copy it, or delete it. The scrolling and the buttons
 *     at the bottom work themselves out.
 *   - Its photo is under Styles (Lake, Forest, Ocean, Flowers, Fall, Winter).
 *   - Its name on the bottom buttons is under Advanced > HTML anchor.
 *   - A new one: Patterns > Homeschool Life > "Planner spotlight".
 *
 * TO UPDATE THE PICTURES after the planner changes: run retake.sh (in
 * homeschoollife-notes/check-tools/planner-pictures) into assets/planner, and
 * release. The page picks up the new ones by itself.
 *
 * The starting words are below. The scrolling is assets/planner-page.js.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_PLANNER_PHOTOS = array( 'lake' => 'Lake', 'forest' => 'Forest', 'ocean' => 'Ocean', 'flowers' => 'Flowers', 'fall' => 'Fall', 'winter' => 'Winter' );

// The rest of the website's photos (look.css), to pick from in the same place.
const TMC_SITE_PHOTOS = array( 'kitchen' => 'Kitchen', 'pancakes' => 'Pancakes', 'desk' => 'Craft table', 'tree' => 'Tree at dusk', 'berries' => 'Berries', 'woods' => 'Woods', 'dock' => 'Lake dock', 'valley' => 'Valley' );

/**
 * The spotlights a new page starts with: name, photo, picture, heading, words, and what the picture shows.
 *
 * @return array<int, string[]>
 */
function tmc_planner_spots() {
	return array(
		array( 'calendar', 'forest', 'calendar', 'See the Whole Month at a Glance', 'Lessons, co-op, appointments, and birthdays, each in that person’s color. You can see it in your phone’s own calendar, too.', 'The family calendar for March' ),
		array( 'food', 'flowers', 'food', 'Plan Dinner Once, and the Shopping List Writes Itself', 'Pick recipes for the week. The planner adds up what you need, and you tap to put it on your grocery list.', 'A week of meals, with today’s breakfast, lunch, and dinner beside it' ),
		array( 'lists', 'flowers', 'lists', 'A List for Everything', 'Groceries sort themselves by aisle. Everyone can have a to-do list, and you can add more for packing, projects, or goals.', 'A grocery list sorted by aisle, next to what this week’s meals need' ),
		array( 'school', 'fall', 'school', 'Keep Track of School', 'Choose each child’s subjects and days, then check them off. Your record builds as you go.', 'Today’s school subjects for each child' ),
		array( 'rewards', 'fall', 'child', 'Children Check Off Their Own Jobs', 'Give jobs points, and let children trade them for rewards you choose. Each child gets a simple screen of their own.', 'A child’s screen that says Hi, Ava, with points, a goal, and today’s jobs' ),
		array( 'budget', 'winter', 'budget', 'See Where the Money Goes', 'Set a budget, write down what you spend, and see which bills are coming. It only keeps track. It never touches your bank or pays anyone.', 'A March budget showing what is left, which bills are due soon, and savings' ),
		array( 'looks', 'lake', 'looks', 'Make It Yours', 'Pick a photo and a look. Each adult can choose their own.', 'The planner’s Home screen in four different looks' ),
	);
}

/**
 * One spotlight, as blocks.
 *
 * @param string[] $s One row of tmc_planner_spots().
 * @return string
 */
function tmc_planner_spot( $s ) {
	list( $name, $photo, $pic, $title, $words, $alt ) = array_map( 'esc_html', $s );
	$img = static function ( $class, $file ) use ( $alt ) {
		return '<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"' . $class . '"} -->' . "\n" . '<figure class="wp-block-image size-full ' . $class . '"><img src="' . esc_url( TMC_URL . 'assets/planner/' . $file . '.webp' ) . '" alt="' . $alt . '"/></figure>' . "\n<!-- /wp:image -->";
	};
	return '<!-- wp:group {"anchor":"' . $name . '","className":"hsl-spot is-style-hsl-' . $photo . '","layout":{"type":"default"},"metadata":{"name":"Spotlight"}} -->' . "\n"
		. '<div id="' . $name . '" class="wp-block-group hsl-spot is-style-hsl-' . $photo . '"><!-- wp:group {"className":"hsl-spot-copy","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group hsl-spot-copy"><!-- wp:heading -->' . "\n<h2 class=\"wp-block-heading\">{$title}</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>{$words}</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->\n"
		. $img( 'hsl-spot-pic', "show-{$pic}" ) . "\n" . $img( 'hsl-spot-phone', "show-{$pic}-phone" ) . "</div>\n<!-- /wp:group -->\n";
}

/**
 * The photo choices, under Styles when a spotlight is selected.
 */
function tmc_planner_styles() {
	foreach ( TMC_PLANNER_PHOTOS + TMC_SITE_PHOTOS as $k => $n ) {
		register_block_style( 'core/group', array( 'name' => 'hsl-' . $k, 'label' => $n . ' photo' ) );
	}
}
add_action( 'init', 'tmc_planner_styles' );

/**
 * A retaken picture keeps its file name, so its age goes on the end of the address. No browser shows an old one.
 *
 * @param string $html The block.
 * @return string
 */
function tmc_planner_fresh( $html ) {
	return preg_replace_callback( '#/assets/planner/([a-z0-9-]+\.webp)(?=")#', static function ( $m ) {
		$at = @filemtime( TMC_PATH . 'assets/planner/' . $m[1] ); // phpcs:ignore
		return $m[0] . ( $at ? '?v=' . $at : '' );
	}, $html );
}
add_filter( 'render_block_core/image', 'tmc_planner_fresh' );

/**
 * The scrolling, only on a page that has spotlights. On other pages, just the cards that rise.
 *
 * @param string $html  The block.
 * @param array  $block Its details.
 * @return string
 */
function tmc_planner_script( $html, $block ) {
	if ( preg_match( '/hsl-show|hsl-tip-top|hsl-photo|hsl-own-photo/', $block['attrs']['className'] ?? '' ) ) {
		wp_enqueue_script( 'tmc-planner-page', TMC_URL . 'assets/planner-page.js', array(), TMC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
	return $html;
}
add_filter( 'render_block_core/group', 'tmc_planner_script', 10, 2 );
