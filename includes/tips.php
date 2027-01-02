<?php
/**
 * "Get the Most Out of It": /tips/ and one short guide for each part of the planner.
 *
 * TO CHANGE A GUIDE: edit its page in WordPress. The words below are only what
 * a new page starts with (Patterns > Homeschool Life > "Tips: ...").
 *   - [hsl_tips] lists the guides: every page under /tips/, in the order set
 *     under Page Attributes. A guide's line is its excerpt.
 *   - [hsl_talk] is the comments (talk.php).
 *   - The "Paid" star: give a heading the class hsl-paid under Advanced.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_PAID_NOTE = 'Free while we’re in beta. Later, it’s part of the subscription.';

/**
 * The guides, by address: name, photo behind, picture, the planner's ?view=, one line, four steps, three tips, and paid or not.
 *
 * @return array<string, array>
 */
function tmc_tips() {
	return array(
		'start'       => array( 'Getting Started', 'lake', 'home', '', 'Ten minutes now, and the planner is ready for your week.',
			array( 'Add Your Family' => 'Open More, then Family. First names are enough. Everyone gets a color, and it follows them through the planner.', 'Put One Thing on the Calendar' => 'Start with whatever is next, like a lesson or a dentist visit. One is enough to see how it works.', 'Pick Tonight’s Dinner' => 'Open Food and tap a day. Choose a recipe, or just type what you’re having.', 'Get the App' => 'Put the planner on your home screen. It opens fast, and it can remind you.' ),
			array( 'Start Small' => 'Use the calendar for a week before you add anything else. You can skip the parts you don’t need.', 'Move the Buttons' => 'Under More, open Buttons. The first four sit at the bottom of your phone.', 'Tidy Up Home' => 'Open Home page under More, then drag the boxes and turn off the ones you don’t use.' ), false ),
		'calendar'    => array( 'Calendar', 'forest', 'calendar', 'calendar', 'See who needs to be where, without asking around.',
			array( 'Add an Event' => 'Tap the plus button, name it, and pick who’s going. It takes on their color.', 'Let It Repeat' => 'Set lessons and practices to every week, every two weeks, every month, or every year. You only type them one time.', 'Look at One Day' => 'Tap any day to see its events, meals, and bills together.', 'Show Only What You Need' => 'Use the filter at the top to see one person, or hide the meals.' ),
			array( 'Put Travel in the Notes' => 'Add the address and what to bring. Notes stay in the planner.', 'See It on Your Phone' => 'Under More, open Reminders and phones to see it in the calendar app you already use.', 'Set a Reminder' => 'You can get a nudge an hour before, or the day before.' ), false ),
		'food'        => array( 'Meals and Recipes', 'flowers', 'food', 'plan', 'Plan the week once, and stop asking what’s for dinner.',
			array( 'Fill In a Few Dinners' => 'Tap a day and pick a recipe. Leave a night or two open for leftovers.', 'Tap a Meal to Cook It' => 'The recipe opens right there, with the ingredients and steps.', 'Send What You Need to the List' => 'The planner adds up the week’s ingredients. Tap what you’re missing, and it goes on your grocery list.', 'List Your Essentials' => 'Put in what you keep at home, so you can tell what you still need to buy.' ),
			array( 'Add Your Own Recipes' => 'Family recipes sit next to ours, and only your family sees them unless you share one.', 'Change the Servings' => 'Cooking for company? Change the number, and the amounts change with it.', 'Get a Nudge to Start' => 'Turn on cooking reminders, and we’ll tell you when it’s time to start.' ), false ),
		'lists'       => array( 'Lists', 'flowers', 'lists', 'lists', 'Groceries, to-dos, packing, and goals, all in one spot.',
			array( 'Add Your Groceries' => 'Type a few at a time with commas between them. They sort themselves by aisle.', 'Check Things Off' => 'Everyone sees the same list, so two people can shop at once.', 'Give Everyone a To-Do List' => 'Each person can have their own. Group it by today and this week to keep it short.', 'Make a New One' => 'Tap the plus button. Try packing for a trip, a project, or goals for the year.' ),
			array( 'Put It Away' => 'After you shop, send the checked-off groceries to Essentials in one tap.', 'Shop With No Signal' => 'In the app, your lists still open when the store has no signal.', 'Know When It Changes' => 'Turn on list reminders to hear when someone adds something.' ), false ),
		'school'      => array( 'School', 'fall', 'school', 'school', 'Check off lessons as you go, and your records build themselves.',
			array( 'Add Each Child’s Subjects' => 'Pick the days, and how long it usually takes. Today’s lessons show up on their own.', 'Plan the Week' => 'Open Plan and drag lessons onto each day. On a phone, tap Add. Tap a lesson to give it assignments.', 'Check Off the Day' => 'Tap a lesson when it’s done. Add a note or a grade if you want one.', 'Add the Extras' => 'Books, field trips, and life skills count too. Put them in the record the day they happen.', 'Print Your Record' => 'Open Records for hours, school days, and grades, then print it or save it as a PDF.' ),
			array( 'Someone Sick?' => 'Move the lessons ahead, and nothing gets lost.', 'Use Last Year Again' => 'Copy an earlier year’s subjects to a new one. Grades and checkmarks stay behind.', 'Check Your State’s Rules' => 'Each state asks for different things, so find out what yours wants before the year starts.' ), true ),
		'rewards'     => array( 'Jobs and Rewards', 'fall', 'child', 'kids', 'Children see what to do, and you stop repeating yourself.',
			array( 'Add a Few Jobs' => 'Start with two or three for each child. Pick the days and how many points each one earns.', 'Fill the Shop' => 'Add rewards you’re happy to give, like picking the movie or an ice cream trip.', 'Hand Them Their Screen' => 'Each child gets a simple screen of their own. An adult code keeps them on it.', 'Say Yes to Finished Jobs' => 'You can check each job before the points count, or let them count right away.' ),
			array( 'Mix Small and Big' => 'Have one reward they can reach this week, and one to save up for.', 'Give Bonus Points' => 'Use them for kindness, or for help you didn’t ask for.', 'Keep Jobs Short' => '“Clear the table” gets done more often than “clean the kitchen.”' ), false ),
		'budget'      => array( 'Budget', 'winter', 'budget', 'budget', 'Know what’s left before you spend it.',
			array( 'Add What Comes In' => 'Put in each paycheck and when it comes. It’s fine if it changes.', 'Give Every Dollar a Job' => 'On Plan, set an amount for each category. The number at the top shows what you haven’t planned yet.', 'Add Your Bills' => 'Put in when each one is due. They show up on your calendar too.', 'Write Down What You Spend' => 'On Now, tap I spent money. Type the amount and pick the category. It takes a few seconds while you’re still at the store.' ),
			array( 'Choose Your Quick Buttons' => 'Pick up to 10 categories you use the most, so they’re always in front.', 'Move Money, Don’t Quit' => 'Went over on groceries? Move some from a category with money left.', 'Look Back Once a Month' => 'Tap See the whole month at the end of Now. You can print it, too. It only keeps track, and it never touches your bank.' ), true ),
		'family-info' => array( 'Family Info and Sitters', 'forest', 'info', 'info', 'The things a sitter always asks, ready to send.',
			array( 'Add Who to Call' => 'Put in a grandparent, a neighbor, and anyone else who can help.', 'Write Down How Things Work' => 'Bedtime, snacks, screen time, and house rules. Say which child each one is for.', 'Copy It for the Sitter' => 'Pick what to put in, check it, and copy it. Then paste it in a text.', 'Print One for the Fridge' => 'It’s handy for grandparents who’d rather have paper.' ),
			array( 'Keep Private Things Private' => 'Allergies, medicine, and door codes go in Private notes. They stay on your device, and we never get them.', 'Check It Before You Send It' => 'Sizes, phone numbers, and medicine change, so take a quick look first.', 'Keep Your Own Copy' => 'Clearing your browser erases Private notes, and we can’t bring them back.' ), false ),
		'sharing'     => array( 'Sharing the Calendar', 'lake', 'share', 'share', 'Let a grandparent or a sitter see the plan, and nothing else.',
			array( 'Say Who It’s For' => 'Name the link, so you’ll know whose it is later.', 'Pick What They See' => 'Choose which people to show. You can show names and times, or just times.', 'Pick How Long It Works' => 'It can stop on its own, or keep working until you turn it off.', 'Send the Link' => 'They don’t need an account, and they can’t change anything.' ),
			array( 'One Link for Each Person' => 'Then you can turn one off without bothering anyone else.', 'Treat It Like a House Key' => 'Anyone who has the link can open it, so only send it to people you trust.', 'Turn Off Old Ones' => 'Look at the list now and then, and turn off any you don’t need.' ), false ),
		'app'         => array( 'The App and Reminders', 'ocean', 'getapp', 'getapp', 'Put it on your phone, and let it do the remembering.',
			array( 'Open It on Your Phone' => 'Go to Get the app under More. Follow the steps for your iPhone or Android phone.', 'Sign In Once' => 'Open the new icon and sign in. You only do that one time.', 'Turn On Reminders' => 'Open Reminders and phones, then pick what’s worth a nudge.', 'Do It on Each Phone' => 'Everyone can choose their own reminders.' ),
			array( 'It Works With No Signal' => 'You still have your calendar, meals, lists, and jobs.', 'It Stays Up to Date' => 'There’s nothing to update. New things are just there the next time you open it.', 'iPhone? App First' => 'On an iPhone or iPad, reminders only work after you add it to your home screen.' ), false ),
		'looks'       => array( 'Make It Yours', 'lake', 'looks', 'themes', 'Pick a photo and a look you like opening every day.',
			array( 'Pick a Photo' => 'Open Themes under More. Choose the lake, the forest, the ocean, wildflowers, fall leaves, or winter.', 'Pick a Look' => 'Try each one. It changes right away, so you can see what you like.', 'Put Your Buttons in Order' => 'Drag the parts you use the most to the front.', 'Choose What’s on Home' => 'Turn boxes on and off until it shows what you check every morning.' ),
			array( 'It’s Just for You' => 'Each adult picks their own, and nobody else’s changes.', 'Change With the Season' => 'Nothing moves when you switch, so change it as often as you like.', 'No Children at Home?' => 'Turn off children’s stuff under Family. Nothing is deleted.' ), false ),
		'ai'          => array( 'Connect an AI', 'ocean', 'ai', 'ai', 'Ask for a week of dinners, and it’s on the calendar.',
			array( 'Pick the One You Use' => 'It works with Claude, ChatGPT, Gemini, and a few others. You need your own account with them.', 'Follow the Steps' => 'Open Connect an AI under More, and the steps are right there.', 'Pick What It Can Do' => 'For each part, choose off, see, or change. Start with meals and lists.', 'Just Ask' => 'Try “Plan five dinners for next week and put what we need on the list.”' ),
			array( 'Look It Over' => 'AI makes mistakes, so check what it added. You can undo a change for 30 days.', 'Give It Details' => 'Tell it how many you’re feeding, what you don’t like, and which nights are busy.', 'Know Where It Goes' => 'What it reads goes to the AI company you picked, under their rules. Turn on only what you need.' ), true ),
	);
}

/** The star, for a heading. */
function tmc_paid_tag() {
	return '<span class="hsl-paid-tag" title="' . esc_attr( TMC_PAID_NOTE ) . '"><i aria-hidden="true">★</i> Paid</span>';
}

/** A heading with the class hsl-paid gets it. */
add_filter( 'render_block_core/heading', function ( $html, $block ) {
	return preg_match( '/(^|\s)hsl-paid(\s|$)/', $block['attrs']['className'] ?? '' ) ? preg_replace( '#(?=</h[1-6]>\s*$)#', ' ' . tmc_paid_tag(), $html, 1 ) : $html;
}, 10, 2 );

/** Six small makers of block markup, so the pages read like any other in the editor. */
function tmc_tip_head( $t, $level = 2, $class = '' ) {
	$a = array_filter( array( 'level' => 2 === $level ? 0 : $level, 'className' => $class ) );
	return '<!-- wp:heading' . ( $a ? ' ' . wp_json_encode( $a ) : '' ) . " -->\n<h{$level} class=\"wp-block-heading" . ( $class ? " $class" : '' ) . '">' . esc_html( $t ) . "</h{$level}>\n<!-- /wp:heading -->\n";
}
function tmc_tip_say( $t, $class = '' ) {
	return '<!-- wp:paragraph' . ( $class ? ' {"className":"' . $class . '"}' : '' ) . " -->\n<p" . ( $class ? " class=\"$class\"" : '' ) . '>' . esc_html( $t ) . "</p>\n<!-- /wp:paragraph -->\n";
}
function tmc_tip_box( $class, $in, $full = false ) {
	return '<!-- wp:group {' . ( $full ? '"align":"full",' : '' ) . '"className":"' . $class . '","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group' . ( $full ? ' alignfull' : '' ) . " $class\">$in</div>\n<!-- /wp:group -->\n";
}
function tmc_tip_cards( $l, $class = '' ) {
	return tmc_tip_box( trim( "hsl-cards $class" ), implode( '', array_map( fn( $t, $say ) => tmc_tip_box( 'hsl-card', tmc_tip_head( $t, 3 ) . tmc_tip_say( $say ) ), array_keys( $l ), $l ) ) );
}
function tmc_tip_button( $t, $to, $line = false ) {
	return '<!-- wp:button' . ( $line ? ' {"className":"is-style-outline"}' : '' ) . " -->\n" . '<div class="wp-block-button' . ( $line ? ' is-style-outline' : '' ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $to ) . '">' . esc_html( $t ) . "</a></div>\n<!-- /wp:button -->\n";
}
function tmc_tip_pic( $class, $file, $alt ) {
	return '<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"' . $class . '"} -->' . "\n" . '<figure class="wp-block-image size-full ' . $class . '"><img src="' . esc_url( TMC_URL . "assets/planner/show-$file.webp" ) . '" alt="' . esc_attr( $alt ) . "\"/></figure>\n<!-- /wp:image -->\n";
}
function tmc_tip_code( $code ) {
	return "<!-- wp:shortcode -->\n[$code]\n<!-- /wp:shortcode -->\n";
}

/** One guide, as blocks. */
function tmc_tip_page( $slug ) {
	list( $name, $photo, $pic, $view, $line, $steps, $tips, $paid ) = tmc_tips()[ $slug ];
	$buttons = "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">" . tmc_tip_button( 'Open It in the Planner', $view ? "/account/?view=$view" : '/account/' ) . tmc_tip_button( 'All the Guides', '/tips/', true ) . "</div>\n<!-- /wp:buttons -->\n";
	$copy    = tmc_tip_head( $name, 1, $paid ? 'hsl-paid' : '' ) . tmc_tip_say( $line, 'tmc-lead' ) . $buttons . ( $paid ? tmc_tip_say( TMC_PAID_NOTE, 'hsl-fine' ) : '' );
	return tmc_tip_box( "tmc-section hsl-plan-top hsl-tip-top is-style-hsl-$photo", tmc_tip_box( 'hsl-plan-copy', $copy ) . tmc_tip_box( 'hsl-plan-pics', tmc_tip_pic( 'hsl-spot-pic', $pic, "$name in the planner" ) . tmc_tip_pic( 'hsl-spot-phone', "$pic-phone", 'The same page on a phone' ) ), true )
		. tmc_tip_box( 'tmc-section hsl-plan-more', tmc_tip_head( 'How to Use It' ) . tmc_tip_cards( $steps, 'hsl-cards-steps' ) . tmc_tip_head( 'Good to Know' ) . tmc_tip_cards( $tips ), true )
		. tmc_tip_code( 'hsl_talk' ) . tmc_tip_code( 'hsl_tips' );
}

/** The page that lists them. */
function tmc_tips_page() {
	return tmc_tip_box( 'tmc-section hsl-plan-top hsl-tip-top is-hub is-style-hsl-lake', tmc_tip_box( 'hsl-plan-copy', tmc_tip_head( 'Get the Most Out of It', 1 ) . tmc_tip_say( 'A short guide for each part of your family planner. Start with the one you use the most.', 'tmc-lead' ) ), true ) . tmc_tip_code( 'hsl_tips' );
}

add_action( 'init', function () {
	register_block_pattern( 'tmc/tips', array( 'title' => 'Tips: the page that lists the guides', 'categories' => array( 'tmc' ), 'content' => tmc_tips_page() ) );
	foreach ( tmc_tips() as $slug => $t ) {
		register_block_pattern( 'tmc/tips-' . $slug, array( 'title' => 'Tips: ' . $t[0], 'categories' => array( 'tmc' ), 'content' => tmc_tip_page( $slug ) ) );
	}
	add_post_type_support( 'page', 'excerpt' );
	add_shortcode( 'hsl_tips', 'tmc_tips_list' );
}, 11 );

/** The page at /tips/, or null until it is up. */
function tmc_tips_home() {
	$p = get_page_by_path( 'tips' );
	return $p && 'publish' === $p->post_status ? $p : null;
}

/** Whether this page is one of the guides. */
function tmc_is_tip( $id ) {
	$home = tmc_tips_home();
	return $home && (int) wp_get_post_parent_id( $id ) === $home->ID;
}

/** [hsl_tips]: every guide. On a guide, the three after it. */
function tmc_tips_list() {
	$home = tmc_tips_home();
	$all  = $home ? get_pages( array( 'parent' => $home->ID, 'sort_column' => 'menu_order,post_title' ) ) : array();
	$here = get_queried_object_id();
	$at   = array_search( $here, array_column( $all, 'ID' ), true );
	if ( false !== $at ) {
		$all = array_slice( array_merge( array_slice( $all, $at + 1 ), array_slice( $all, 0, $at ) ), 0, 3 );
	}
	if ( ! $all ) {
		return '';
	}
	$know = tmc_tips();
	$h    = '';
	foreach ( $all as $p ) {
		$t = $know[ $p->post_name ] ?? null;
		$h .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">'
			. ( $t ? '<span class="hsl-tip-pic is-style-hsl-' . $t[1] . '">' . tmc_planner_fresh( '<img src="' . esc_url( TMC_URL . 'assets/planner/show-' . $t[2] . '.webp' ) . '" alt="" loading="lazy" decoding="async" width="1920" height="1200">' ) . '</span>' : '' )
			. '<span class="hsl-tip-say"><span class="hsl-tip-name">' . esc_html( get_the_title( $p ) ) . '</span>' . ( $t && $t[7] ? tmc_paid_tag() : '' ) . '<span>' . esc_html( $p->post_excerpt ) . '</span></span></a></li>';
	}
	return '<section class="alignfull tmc-section hsl-tips">' . ( false !== $at ? '<h2>More Guides</h2>' : '' ) . '<ul role="list">' . $h . '</ul></section>';
}

/** The line under a guide in a search. The excerpt says it. */
add_action( 'wp_head', function () {
	$p = is_page() ? get_queried_object() : null;
	if ( $p && '' !== $p->post_excerpt && ! defined( 'RANK_MATH_VERSION' ) && ! defined( 'WPSEO_VERSION' ) ) {
		echo '<meta name="description" content="' . esc_attr( $p->post_excerpt ) . '">' . "\n";
	}
} );
