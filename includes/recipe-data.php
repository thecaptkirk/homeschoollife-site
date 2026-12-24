<?php
/**
 * What a recipe is made of: the fixed lists, and the one place a recipe's
 * details are checked and saved. They live in one post meta, hsl_recipe.
 *
 * Tools and skills are saved by number. A number is for good: change the words
 * freely, add new ones at the end, and never reuse or renumber one.
 * Foods are numbered by the planner (10001 and up), brands from 500, tools from
 * 70001, skills from 80001, and tags from 90001, so no two kinds can be mixed up.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_RECIPE = 'hsl_recipe';

const TMC_MEALS = array( 'breakfast' => 'Breakfast', 'lunch' => 'Lunch', 'dinner' => 'Dinner', 'dessert' => 'Dessert', 'snack' => 'Snack' );

// Categories under Recipes. A recipe can be in several.
const TMC_GROUPS = array( 'breakfast' => 'Breakfast', 'lunch' => 'Lunch', 'dinner' => 'Dinner', 'sides' => 'Sides', 'snacks' => 'Snacks', 'baking' => 'Baking', 'desserts' => 'Desserts' );

// How much a food or a tool matters. The place in the list is what is saved.
const TMC_LEVELS = array( 'Needed', 'Recommended', 'Optional' );

const TMC_AGES = array( 'Ages 4 to 7', 'Ages 8 to 11', 'Ages 12 and up' );

const TMC_TOOLS = array(
	70001 => 'Stove',
	70002 => 'Oven',
	70003 => 'Microwave',
	70004 => 'Toaster',
	70005 => 'Refrigerator',
	70006 => 'Freezer',
	70007 => 'Skillet',
	70008 => 'Saucepan',
	70009 => 'Large pot',
	70010 => 'Baking sheet',
	70011 => '9x13 baking dish',
	70012 => 'Muffin pan',
	70013 => '9x5 loaf pan',
	70014 => 'Mixing bowl',
	70015 => 'Small bowls',
	70016 => 'Measuring cups',
	70017 => 'Measuring spoons',
	70018 => 'Whisk',
	70019 => 'Spatula',
	70020 => 'Large spoon',
	70021 => 'Tongs',
	70022 => 'Ladle',
	70023 => 'Fork',
	70024 => 'Knife',
	70025 => 'Cutting board',
	70026 => 'Vegetable peeler',
	70027 => 'Can opener',
	70028 => 'Strainer',
	70029 => 'Grater',
	70030 => 'Food thermometer',
	70031 => 'Timer',
	70032 => 'Paper liners',
	70033 => 'Jars with lids',
	70034 => 'Parchment paper',
	70035 => 'Blender',
	70036 => 'Hand mixer',
	70037 => 'Slow cooker',
	70038 => 'Rolling pin',
	70039 => 'Pizza cutter',
	70040 => 'Oven mitts',
	70041 => 'Cooling rack',
	70042 => 'Potato masher',
	70043 => '8x8 baking pan',
	70044 => 'Griddle',
	70045 => 'Air fryer',
);

const TMC_SKILLS = array(
	80001 => 'Measuring',
	80002 => 'Fractions',
	80003 => 'Cracking an egg',
	80004 => 'Reading a recipe',
	80005 => 'Telling when food is done',
	80006 => 'Kneading',
	80007 => 'Washing produce',
	80008 => 'Cleaning up',
	80009 => 'Telling time',
	80010 => 'Planning ahead',
	80011 => 'Reading food labels',
	80012 => 'Budgeting',
	80013 => 'Handling raw meat safely',
	80014 => 'Counting and sorting',
	80015 => 'Making a chart',
	80016 => 'Dividing evenly',
	80017 => 'Ratios',
	80018 => 'Kitchen science',
	80019 => 'Geography',
	80020 => 'Converting measurements',
);

// When and what a recipe is good for. Holidays, seasons, and plain facts only: nothing about health or allergies.
const TMC_TAGS = array(
	90001 => 'One pot',
	90002 => 'Packed lunches',
	90003 => 'Freezer friendly',
	90004 => 'Make ahead',
	90005 => 'Feeding a crowd',
	90006 => 'Picnics',
	90007 => 'Birthdays',
	90008 => 'Spring',
	90009 => 'Summer',
	90010 => 'Fall',
	90011 => 'Winter',
	90012 => 'Thanksgiving',
	90013 => 'Christmas',
	90014 => 'Valentine’s Day',
	90015 => 'Easter',
	90016 => 'Fourth of July',
	90017 => 'Halloween',
	90018 => 'St. Patrick’s Day',
	90019 => 'New Year',
);

// What the ingredient list does not have. People with allergies may lean on these, so they are never
// worked out here, never filled in for a recipe somebody sends in, and always shown with TMC_LABEL_NOTE.
const TMC_LABELS = array(
	100001 => 'No meat',
	100002 => 'No dairy',
	100003 => 'No eggs',
	100004 => 'No soy',
	100005 => 'No peanuts or tree nuts',
	100006 => 'No gluten',
);
const TMC_LABEL_NOTE = 'Labels are based on the ingredient list only. Check your packages.';

/** A recipe's saved details, or null for a post that has none. */
function tmc_recipe_saved( $id ) {
	$r = get_post_meta( $id, TMC_RECIPE, true );
	return is_array( $r ) && ! empty( $r['ings'] ) ? $r : null;
}

/** One line of plain words, no longer than it should be. */
function tmc_line( $s, $max = 200 ) {
	return is_scalar( $s ) ? mb_substr( trim( sanitize_text_field( (string) $s ) ), 0, $max ) : '';
}

/**
 * Make sure of every detail. Anything unknown is left out, so what is saved can
 * be trusted by the page, the planner, and Google.
 *
 * @param array $in From the edit screen or the move from old posts.
 * @return array
 */
function tmc_recipe_clean( $in ) {
	$in    = is_array( $in ) ? $in : array();
	$num   = fn( $k, $max ) => max( 0, min( $max, (int) ( is_scalar( $in[ $k ] ?? 0 ) ? $in[ $k ] ?? 0 : 0 ) ) );
	$list  = fn( $k ) => array_filter( is_array( $in[ $k ] ?? null ) ? array_slice( $in[ $k ], 0, 80 ) : array(), 'is_array' );
	$level = fn( $x ) => max( 0, min( 2, (int) ( $x['level'] ?? 0 ) ) );
	$out   = array(
		'v'           => 1,
		'meal'        => isset( TMC_MEALS[ tmc_line( $in['meal'] ?? '' ) ] ) ? tmc_line( $in['meal'] ) : '',
		'serves'      => $num( 'serves', 100 ),
		'makes'       => $num( 'makes', 500 ),
		'makes_what'  => tmc_line( $in['makes_what'] ?? '', 40 ),
		'makes_about' => ! empty( $in['makes_about'] ),
		'hands'       => $num( 'hands', 2880 ),
		'cook'        => $num( 'cook', 2880 ),
		'wait'        => $num( 'wait', 2880 ), // Rising, chilling: nobody is working.
		'kind'        => tmc_line( $in['kind'] ?? '', 40 ), // Tacos, Soups: what it is most like.
		'by'          => tmc_line( $in['by'] ?? '', 60 ), // Who wrote it, shown on the page. Anonymous when they don't share their name.
		'cost'        => is_numeric( $in['cost'] ?? null ) && $in['cost'] > 0 ? min( 500, round( (float) $in['cost'], 2 ) ) : '', // Dollars for all of it, only what it uses. A guess.
		'cost_on'     => preg_match( '/^20\d\d-(0[1-9]|1[0-2])$/', is_string( $in['cost_on'] ?? null ) ? $in['cost_on'] : '' ) ? $in['cost_on'] : '', // When it was worked out.
		'cuisine'     => tmc_line( $in['cuisine'] ?? '', 40 ),
		'ings'        => array(),
		'tools'       => array(),
		'steps'       => array(),
		'jobs'        => array(),
		'skills'      => array(),
		'tags'        => array(),
		'labels'      => array(),
		'fact'        => tmc_line( $in['fact'] ?? '', 400 ),
		'source'      => tmc_line( $in['source'] ?? '', 300 ), // Where the fun fact was checked. Never shown.
		'ahead'       => tmc_line( $in['ahead'] ?? '', 300 ),
		'keep'        => tmc_line( $in['keep'] ?? '', 300 ),
		'swap'        => tmc_line( $in['swap'] ?? '', 300 ),
	);
	foreach ( $list( 'ings' ) as $i ) {
		$text = tmc_line( $i['text'] ?? '' );
		if ( '' !== $text ) {
			// A food somebody picked by hand stays picked while its words stay the same. said marks those.
			$auto = tmc_food_id( $text );
			$food = ( $i['said'] ?? null ) === $text && function_exists( 'hslf_ing_food' ) ? (int) hslf_ing_food( array( 'text' => $text ) + $i )['item'] : $auto;
			$out['ings'][] = array( 'text' => $text, 'food' => $food, 'level' => $level( $i ), 'part' => tmc_line( $i['part'] ?? '', 40 ) ) + ( $food === $auto ? array() : array( 'said' => $text ) ) + ( $food || ! $auto ? array() : array( 'none' => true ) );
		}
	}
	foreach ( $list( 'tools' ) as $t ) {
		$id = (int) ( $t['id'] ?? 0 );
		if ( isset( TMC_TOOLS[ $id ] ) && ! in_array( $id, array_column( $out['tools'], 'id' ), true ) ) {
			$out['tools'][] = array( 'id' => $id, 'level' => $level( $t ), 'or' => tmc_line( $t['or'] ?? '', 60 ) );
		}
	}
	foreach ( $list( 'steps' ) as $s ) {
		$s = array( 'name' => tmc_line( $s['name'] ?? '', 120 ), 'text' => tmc_line( $s['text'] ?? '', 900 ), 'adult' => ! empty( $s['adult'] ) );
		if ( '' !== $s['name'] . $s['text'] ) {
			$out['steps'][] = $s;
		}
	}
	$jobs = is_array( $in['jobs'] ?? null ) ? array_values( $in['jobs'] ) : array();
	foreach ( TMC_AGES as $n => $age ) {
		$out['jobs'][] = array( 'job' => tmc_line( $jobs[ $n ]['job'] ?? '', 300 ), 'practices' => tmc_line( $jobs[ $n ]['practices'] ?? '', 120 ) );
	}
	foreach ( array( 'skills' => TMC_SKILLS, 'tags' => TMC_TAGS, 'labels' => TMC_LABELS ) as $k => $all ) {
		foreach ( is_array( $in[ $k ] ?? null ) ? $in[ $k ] : array() as $id ) {
			if ( is_scalar( $id ) && isset( $all[ (int) $id ] ) && ! in_array( (int) $id, $out[ $k ], true ) ) {
				$out[ $k ][] = (int) $id;
			}
		}
	}
	return $out;
}

/** The planner's number for a food, or 0 when it does not know the words or is not here. */
function tmc_food_id( $text ) {
	return function_exists( 'hslf_find' ) ? (int) ( hslf_find( $text )['item'] ?? 0 ) : 0;
}

/**
 * Save a recipe's details and its groups, and have everything that shows it look again.
 *
 * @param int      $id     Post.
 * @param array    $r      Details, checked or not.
 * @param string[] $groups Keys of TMC_GROUPS.
 */
function tmc_recipe_save( $id, $r, $groups ) {
	$was = tmc_recipe_saved( $id );
	if ( ! empty( $r['cost'] ) && ( empty( $r['cost_on'] ) || ( $was && (float) ( $was['cost'] ?? 0 ) !== (float) $r['cost'] ) ) ) {
		$r['cost_on'] = wp_date( 'Y-m' );
	}
	$recipes = tmc_recipes_term();
	$terms   = array( $recipes ); // Always in Recipes itself: its address and the planner count on it.
	foreach ( array_intersect( array_keys( TMC_GROUPS ), $groups ) as $g ) {
		$terms[] = tmc_group_term( $g );
	}
	update_post_meta( $id, TMC_RECIPE, wp_slash( tmc_recipe_clean( $r ) ) );
	wp_set_post_categories( $id, array_values( array_filter( $terms ) ) );
	tmc_recipe_index( $id );
	delete_transient( 'hslf_recipes' ); // The planner's copy.
	clean_post_cache( $id );
}

/** The Recipes category, made if it is missing. */
function tmc_recipes_term() {
	$t = get_term_by( 'slug', 'recipes', 'category' );
	$t = $t ? $t->term_id : wp_insert_term( 'Recipes', 'category', array( 'slug' => 'recipes' ) );
	return is_wp_error( $t ) ? 0 : (int) ( is_array( $t ) ? $t['term_id'] : $t );
}

/** One group's category under Recipes, made the first time it is used. */
function tmc_group_term( $key ) {
	$parent = tmc_recipes_term();
	$found  = get_terms( array( 'taxonomy' => 'category', 'parent' => $parent, 'name' => TMC_GROUPS[ $key ], 'hide_empty' => false, 'fields' => 'ids' ) );
	if ( $found && ! is_wp_error( $found ) ) {
		return (int) $found[0];
	}
	$t = wp_insert_term( TMC_GROUPS[ $key ], 'category', array( 'slug' => $key, 'parent' => $parent ) );
	return is_wp_error( $t ) ? 0 : (int) $t['term_id'];
}

/** Which groups a recipe is in. */
function tmc_recipe_groups( $id ) {
	return array_keys( array_intersect( TMC_GROUPS, wp_get_post_categories( $id, array( 'fields' => 'names' ) ) ) );
}

/**
 * What a recipe still needs before the public can see it.
 *
 * @param array $x title, summary, photo, alt, and the checked recipe as r.
 * @return string[]
 */
function tmc_recipe_missing( $x ) {
	$r = $x['r'];
	return array_keys( array_filter( array(
		'a name'                      => '' === $x['title'],
		'the one-line description'    => '' === $x['summary'],
		'a photo'                     => ! $x['photo'],
		'words that describe the photo' => $x['photo'] && '' === $x['alt'],
		'who took the photo, and a link to it' => $x['photo'] && tmc_credit_short( tmc_credit_clean( $x['credit'] ?? null ) ),
		'which meal'                  => '' === $r['meal'],
		'how many it serves'          => ! $r['serves'],
		'the minutes'                 => ! ( $r['hands'] + $r['cook'] ),
		'at least one ingredient'     => ! $r['ings'],
		'the tools'                   => ! $r['tools'],
		'at least one step'           => ! $r['steps'],
	) ) );
}

add_action( 'init', function () {
	register_post_meta( 'post', TMC_RECIPE, array( 'type' => 'object', 'single' => true, 'show_in_rest' => false, 'revisions_enabled' => true, 'auth_callback' => fn( $ok, $key, $id ) => current_user_can( 'edit_post', $id ) ) );
} );
add_filter( 'is_protected_meta', fn( $yes, $key ) => TMC_RECIPE === $key ? true : $yes, 10, 2 );

/** A recipe's address is always /recipes/name/, whatever groups it is in. */
add_filter( 'post_link_category', function ( $cat, $cats ) {
	foreach ( (array) $cats as $c ) {
		if ( 'recipes' === $c->slug && ! $c->parent ) {
			return $c;
		}
	}
	return $cat;
}, 10, 2 );

/** On cards, a recipe says its groups. "Recipes" shows only when it has none. */
add_filter( 'get_the_terms', function ( $terms, $id, $tax ) {
	if ( 'category' !== $tax || ! is_array( $terms ) || ! TMC_Topic::$on ) {
		return $terms;
	}
	$groups = array_values( array_filter( $terms, fn( $t ) => isset( TMC_GROUPS[ $t->slug ] ) && $t->parent ) );
	usort( $groups, fn( $a, $b ) => array_search( $a->slug, array_keys( TMC_GROUPS ), true ) <=> array_search( $b->slug, array_keys( TMC_GROUPS ), true ) );
	return $groups ? $groups : $terms;
}, 10, 3 );

/** Notes when a card's topic line is being drawn, so nothing else sees a shorter list. */
final class TMC_Topic {
	public static bool $on = false;
}
add_filter( 'pre_render_block', function ( $html, $block ) {
	TMC_Topic::$on = 'core/post-terms' === ( $block['blockName'] ?? '' );
	return $html;
}, 10, 2 );
add_filter( 'render_block', function ( $html ) {
	TMC_Topic::$on = false;
	return $html;
}, 1 );
