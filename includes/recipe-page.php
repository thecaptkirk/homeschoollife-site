<?php
/**
 * The recipe page: photo and facts, what you need beside the steps, jobs for the
 * kids, and a fun fact. Anything else written in the post, such as a lesson to
 * open, shows under it.
 *
 * Pages are cached for everybody, so nothing here may depend on who is looking.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The look: 'flat' is the approved one, 'soft' has more color and raised boxes.
 * Kirk picks one on the test copy. Then the other one and this go away.
 */
function tmc_recipe_look() {
	return 'soft' === apply_filters( 'tmc_recipe_look', 'flat' ) ? 'soft' : 'flat';
}

/** Someone turned off Show kid stuff in their planner, on this device. It runs first, so nothing flashes. */
add_action( 'wp_head', function () {
	wp_print_inline_script_tag( "try{if(localStorage.getItem('hslfNoKids')==='1')document.documentElement.classList.add('no-kids')}catch(e){}" );
}, 1 );

/** Whether the page being shown is one of these. */
function tmc_on_recipe_page() {
	return is_singular( 'post' ) && tmc_recipe_saved( get_queried_object_id() ) && ! post_password_required( get_queried_object_id() );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( tmc_on_recipe_page() ) {
		wp_enqueue_style( 'tmc-recipe', TMC_URL . 'assets/recipe.css', array( 'tmc-site' ), TMC_VERSION );
		wp_enqueue_script( 'tmc-recipe', TMC_URL . 'assets/recipe.js', array(), TMC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}, 21 );

/** Minutes, short: 45 min, 1 hr, 1 hr 45 min. */
function tmc_time( $n ) {
	$h = intdiv( $n, 60 );
	return trim( ( $h ? "$h hr " : '' ) . ( $n % 60 ? $n % 60 . ' min' : '' ) );
}

/** What is not in the ingredients. The note always comes with them. */
function tmc_recipe_labels( $ids ) {
	return $ids ? '<div class="rp-tools rp-labels"><h2>Not in the Ingredients</h2><ul>' . implode( '', array_map( fn( $id ) => '<li>' . esc_html( TMC_LABELS[ $id ] ) . '</li>', $ids ) ) . '</ul><p class="rp-guess">' . esc_html( TMC_LABEL_NOTE ) . '</p></div>' : '';
}

/** What it costs a serving, to the nearest 50 cents, so it reads as the guess it is. */
function tmc_recipe_cost( $r ) {
	$each = ! empty( $r['cost'] ) && $r['serves'] ? $r['cost'] / $r['serves'] : 0;
	if ( ! $each ) {
		return '';
	}
	$n = round( $each * 2 ) / 2;
	return ( $n < 1 ? ( $each < 0.5 ? 'under 50¢' : 'about 50¢' ) : 'about $' . ( floor( $n ) === $n ? (int) $n : number_format( $n, 2 ) ) ) . ' a serving';
}

/**
 * What you need, in order: needed (with its parts, such as Sauce), then
 * recommended, then optional.
 *
 * @param array[] $all From tmc_recipe().
 */
function tmc_recipe_foods( $all ) {
	$out = '';
	foreach ( array( '', 'better with it', 'if you like' ) as $level => $why ) {
		$rows = array_filter( $all, fn( $i ) => $level === $i['level'] );
		$out .= $rows && $level ? '<h3>' . TMC_LEVELS[ $level ] . ' <small>' . $why . '</small></h3>' : '';
		$by   = array();
		foreach ( $rows as $i ) {
			$by[ $level ? '' : $i['part'] ][] = tmc_ingredient_html( $i );
		}
		foreach ( $by as $part => $lines ) {
			$out .= ( '' !== $part ? '<h3>' . esc_html( $part ) . '</h3>' : '' ) . '<ul class="hsl-check">' . implode( '', $lines ) . '</ul>';
		}
	}
	return $out;
}

/** The tools, as short labels. */
function tmc_recipe_tools( $all ) {
	$out = '';
	foreach ( TMC_LEVELS as $level => $name ) {
		$rows = array_filter( $all, fn( $t ) => $level === $t['level'] );
		if ( $rows ) {
			$out .= ( $level ? "<h3>$name</h3>" : '' ) . '<ul>' . implode( '', array_map( fn( $t ) => '<li>' . esc_html( TMC_TOOLS[ $t['id'] ] ) . ( $t['or'] ? ' <small>' . esc_html( $t['or'] ) . '</small>' : '' ) . '</li>', $rows ) ) . '</ul>';
		}
	}
	return $out ? '<div class="rp-tools"><h2>Tools</h2>' . $out . '</div>' : '';
}

/**
 * Draw it, above whatever else the post says.
 *
 * @param string $content Post content.
 * @return string
 */
function tmc_draw_recipe( $content ) {
	$post = get_post();
	if ( ! $post || ! tmc_on_recipe_page() || is_feed() || doing_filter( 'get_the_excerpt' ) || get_queried_object_id() !== $post->ID || $content !== $post->post_content ) {
		return $content;
	}
	$r     = tmc_recipe( $post );
	$photo = get_the_post_thumbnail( $post, 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 100vw, 600px' ) );
	$sum   = $post->post_excerpt;
	$makes = $r['makes'] ? ( $r['makes_about'] ? 'about ' : '' ) . '<span class="hsl-makes" data-base="' . $r['makes'] . '">' . $r['makes'] . '</span> ' . esc_html( $r['makes_what'] ) : '';
	$facts = array_filter( array(
		'Hands-on' => tmc_time( $r['hands'] ),
		'Cooking'  => tmc_time( $r['cook'] ),
		'Waiting'  => tmc_time( $r['wait'] ),
		'Total'    => $r['cook'] + $r['wait'] ? tmc_time( $r['minutes'] ) : '',
		'Serves'   => $r['serves'] ? (string) $r['serves'] : '',
		'Makes'    => $makes,
		'Cost'     => tmc_recipe_cost( $r ),
	) );
	$path = implode( ' <span aria-hidden="true">/</span> ', array_map( fn( $p ) => '<a href="' . esc_url( $p[1] ) . '">' . esc_html( $p[0] ) . '</a>', tmc_recipe_path( $post->ID ) ) );
	$h    = '<div class="hsl-recipe hsl-rp is-' . tmc_recipe_look() . '"><div class="rp-hero' . ( $photo ? '' : ' no-photo' ) . '">' . tmc_own_photo( $post->ID )
		. ( $photo ? '<figure>' . $photo . '</figure>' : '' )
		. '<div><nav class="rp-path" aria-label="Where this is">' . $path . '</nav><h1>' . esc_html( get_the_title( $post ) ) . '</h1>' . ( $sum ? '<p class="rp-sum">' . esc_html( $sum ) . '</p>' : '' ) . ( ! empty( $r['by'] ) ? '<p class="rp-by">By ' . esc_html( $r['by'] ) . '</p>' : '' ) . '<dl class="rp-facts">';
	$stars = apply_filters( 'tmc_recipe_stars', null, $post->ID ); // Average and how many, from the family planner. Real ones only.
	if ( $stars ) {
		$h = str_replace( '<dl class="rp-facts">', '<p class="rp-stars"><b aria-hidden="true">★</b> ' . number_format_i18n( $stars[0], 1 ) . ' out of 5 <small>' . sprintf( '%s %s', number_format_i18n( $stars[1] ), 1 === $stars[1] ? 'rating' : 'ratings' ) . '</small></p><dl class="rp-facts">', $h );
	}
	foreach ( $facts as $name => $say ) {
		$h .= "<div><dt>$name</dt><dd>$say</dd></div>";
	}
	$h .= '</dl>' . ( isset( $facts['Cost'] ) ? '<p class="rp-guess">The cost is just an idea, from ' . esc_html( wp_date( 'F Y', strtotime( $r['cost_on'] . '-15' ) ) ) . '. Prices can vary a lot.</p>' : '' ) . '<div class="rp-acts"><button type="button" class="hsl-print-btn">Print</button><button type="button" class="hsl-print-btn rp-share" hidden>Share</button><button type="button" class="hsl-print-btn rp-awake" aria-pressed="false" hidden>Keep screen on</button><span class="rp-said" role="status"></span></div><div class="rp-plan" data-recipe="' . $post->ID . '" data-meal="' . esc_attr( TMC_MEALS[ $r['meal'] ] ?? '' ) . '" hidden></div></div></div>';

	$base = $r['serves'] ? $r['serves'] : $r['makes'];
	$h   .= '<div class="rp-cook"><section class="rp-need"><div class="hsl-need-top"><h2>What You Need</h2>' . ( $base ? sprintf(
		'<div class="hsl-serves" data-base="%1$d" data-step="%2$d"><span>%3$s</span> <span class="hsl-stepper"><button type="button" data-by="-1" aria-label="Make less" hidden>&minus;</button><output aria-live="polite">%1$d</output><button type="button" data-by="1" aria-label="Make more" hidden>+</button></span></div>',
		$base,
		$r['serves'] ? 1 : max( 1, (int) round( $base / 4 ) ),
		$r['serves'] ? 'Serves' : 'Makes'
	) : '' ) . '</div>' . tmc_recipe_foods( $r['ingredients'] ) . tmc_recipe_tools( $r['tools'] ) . tmc_recipe_labels( $r['labels'] ?? array() ) . '</section>';

	$h .= '<section><h2>How to Make It</h2><ol class="rp-steps">';
	foreach ( $r['method'] as $n => $s ) {
		$h .= '<li id="step-' . ( $n + 1 ) . '"><label><input type="checkbox"><span>' . ( '' !== $s['name'] ? '<strong>' . esc_html( $s['name'] ) . '</strong> ' : '' ) . esc_html( $s['text'] ) . ( $s['adult'] ? ' <em>Adult step</em>' : '' ) . '</span></label></li>';
	}
	$h   .= '</ol>';
	$good = array_filter( array( 'Make ahead' => $r['ahead'], 'Storing' => $r['keep'], 'Swaps' => $r['swap'] ) );
	if ( $good ) {
		$h .= '<h2 class="rp-good-top">Good to Know</h2><dl class="rp-good">';
		foreach ( $good as $name => $say ) {
			$h .= "<dt>$name</dt><dd>" . esc_html( $say ) . '</dd>';
		}
		$h .= '</dl>';
	}
	$h .= '</section></div>';

	$jobs = array_filter( $r['jobs'], fn( $j ) => '' !== $j['job'] );
	if ( $jobs || $r['skills'] ) {
		$h .= '<section class="rp-kids"><div class="rp-kids-top"><h2>Jobs for the Children</h2><label class="rp-switch" hidden>Show children’s jobs<input type="checkbox" role="switch" checked></label></div><div class="rp-fold"><div>';
		if ( $jobs ) {
			$h .= '<div class="rp-ages">';
			foreach ( $jobs as $n => $j ) {
				$h .= '<div><h3>' . TMC_AGES[ $n ] . '</h3><p>' . esc_html( $j['job'] ) . '</p>' . ( $j['practices'] ? '<small>' . esc_html( $j['practices'] ) . '</small>' : '' ) . '</div>';
			}
			$h .= '</div>';
		}
		if ( $r['skills'] ) {
			$h .= '<div class="rp-skills"><b>Skills they practice:</b>' . implode( '', array_map( fn( $id ) => '<button type="button" data-skill="' . $id . '" aria-pressed="false">' . esc_html( TMC_SKILLS[ $id ] ) . '</button>', $r['skills'] ) ) . '</div>';
		}
		$h .= '</div></div></section>';
	}
	if ( $r['fact'] ) {
		$bulb = 'soft' === tmc_recipe_look() ? '' : '<svg viewBox="0 0 24 24" fill="none" stroke="#8a5a00" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.4.9 1.1.9 1.8V16h5.2v-.3c0-.7.3-1.4.9-1.8A6 6 0 0 0 12 3z"/></svg>';
		$h   .= '<section class="rp-fact">' . $bulb . '<div><h2>Fun Fact</h2><p>' . esc_html( $r['fact'] ) . '</p></div></section>';
	}
	return tmc_raw( $h . tmc_credit_html( get_post_thumbnail_id( $post ) ) . '</div>' ) . $content;
}
add_filter( 'the_content', 'tmc_draw_recipe', 5 );

/** For a background that covers the whole page. */
add_filter( 'body_class', function ( $c ) {
	if ( tmc_on_recipe_page() ) {
		$c[] = 'hsl-recipe-' . tmc_recipe_look();
	}
	return $c;
} );

/**
 * Everything more that Google can use about a recipe.
 *
 * @param array   $data What there is already.
 * @param array   $r    From tmc_recipe().
 * @param WP_Post $post The post.
 */
function tmc_recipe_schema_more( $data, $r, $post ) {
	$url = get_permalink( $post );
	$pt  = fn( $n ) => 'PT' . $n . 'M';

	$data['dateModified']     = get_the_modified_date( 'c', $post );
	$data['mainEntityOfPage'] = $url;
	if ( $r['hands'] ) {
		$data['prepTime'] = $pt( $r['hands'] );
	}
	if ( $r['cook'] ) {
		$data['cookTime'] = $pt( $r['cook'] );
	}
	if ( $r['serves'] && $r['makes'] ) {
		$data['recipeYield'] = array( (string) $r['serves'], $r['makes'] . ' ' . $r['makes_what'] );
	}
	$stars = apply_filters( 'tmc_recipe_stars', null, $post->ID );
	if ( $stars ) {
		$data['aggregateRating'] = array( '@type' => 'AggregateRating', 'ratingValue' => $stars[0], 'ratingCount' => $stars[1] );
	}
	if ( $r['meal'] ) {
		$data['recipeCategory'] = TMC_MEALS[ $r['meal'] ];
	}
	if ( $r['cuisine'] ) {
		$data['recipeCuisine'] = $r['cuisine'];
	}
	$data['keywords']           = implode( ', ', array_merge( array( 'cooking with children' ), array_map( fn( $id ) => strtolower( TMC_SKILLS[ $id ] ), $r['skills'] ) ) );
	$data['tool']               = array_map( fn( $t ) => array( '@type' => 'HowToTool', 'name' => TMC_TOOLS[ $t['id'] ] ), $r['tools'] );
	$data['recipeInstructions'] = array_map( fn( $s, $n ) => array_filter( array( '@type' => 'HowToStep', 'name' => rtrim( $s['name'], '.' ), 'text' => trim( $s['name'] . ' ' . $s['text'] ), 'url' => $url . '#step-' . ( $n + 1 ) ) ), $r['method'], array_keys( $r['method'] ) );
	return $data;
}
