<?php
/**
 * Reading recipes. tmc_recipe() is the one way to get a recipe: from its saved
 * details (recipe-data.php), or from the words of an older post that has none.
 * The family planner uses it too. This file also draws those older posts;
 * recipe-page.php draws the rest.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_FRACTIONS = array( '½' => 1 / 2, '¼' => 1 / 4, '¾' => 3 / 4, '⅓' => 1 / 3, '⅔' => 2 / 3, '⅛' => 1 / 8, '⅜' => 3 / 8, '⅝' => 5 / 8, '⅞' => 7 / 8 );

// How a unit may be typed, and its one and many forms.
const TMC_UNITS = array(
	'cup'        => array( 'cup', 'cups' ),
	'tablespoon' => array( 'tablespoon', 'tablespoons' ),
	'tbsp'       => array( 'tbsp', 'tbsp' ),
	'teaspoon'   => array( 'teaspoon', 'teaspoons' ),
	'tsp'        => array( 'tsp', 'tsp' ),
	'ounce'      => array( 'ounce', 'ounces' ),
	'oz'         => array( 'oz', 'oz' ),
	'pound'      => array( 'pound', 'pounds' ),
	'lb'         => array( 'lb', 'lb' ),
	'pint'       => array( 'pint', 'pints' ),
	'quart'      => array( 'quart', 'quarts' ),
	'can'        => array( 'can', 'cans' ),
	'jar'        => array( 'jar', 'jars' ),
	'box'        => array( 'box', 'boxes' ),
	'bag'        => array( 'bag', 'bags' ),
	'package'    => array( 'package', 'packages' ),
	'packet'     => array( 'packet', 'packets' ),
	'slice'      => array( 'slice', 'slices' ),
	'piece'      => array( 'piece', 'pieces' ),
	'clove'      => array( 'clove', 'cloves' ),
	'head'       => array( 'head', 'heads' ),
	'stalk'      => array( 'stalk', 'stalks' ),
	'stick'      => array( 'stick', 'sticks' ),
	'bunch'      => array( 'bunch', 'bunches' ),
	'handful'    => array( 'handful', 'handfuls' ),
	'pinch'      => array( 'pinch', 'pinches' ),
);

/**
 * Read a number at the start of some text: 2, 1.5, 1/2, 1 1/2, ½, or 1½.
 *
 * @param string $text Text to read.
 * @return array{0:float, 1:string}|null The number and what follows it.
 */
function tmc_read_number( $text ) {
	$glyphs = implode( '', array_keys( TMC_FRACTIONS ) );
	if ( preg_match( '#^(?:(\d+)\s+)?(\d+)\s*[/⁄]\s*(\d+)(?!\d)#u', $text, $m ) && (int) $m[3] ) {
		return array( (int) $m[1] + $m[2] / $m[3], substr( $text, strlen( $m[0] ) ) );
	}
	if ( preg_match( '#^(\d+)?\s*([' . $glyphs . '])#u', $text, $m ) ) {
		return array( (int) $m[1] + TMC_FRACTIONS[ $m[2] ], substr( $text, strlen( $m[0] ) ) );
	}
	if ( preg_match( '#^\d+(?:\.\d+)?#', $text, $m ) ) {
		return array( (float) $m[0], substr( $text, strlen( $m[0] ) ) );
	}
	return null;
}

/**
 * The one and many forms of a counted thing: "large egg, beaten" gives
 * "large egg, beaten" and "large eggs, beaten".
 *
 * @param string $name What follows the number.
 * @return array{0:string, 1:string}
 */
function tmc_one_many( $name ) {
	if ( ! preg_match( '#^(.*?)([A-Za-z]+)((?:,| \(| of | for | to | with | plus | or | and ).*)?$#u', $name, $m ) || preg_match( '#(ed|ly)$#i', $m[2] ) ) {
		return array( $name, $name );
	}
	$word = $m[2];
	$tail = $m[3] ?? '';
	if ( preg_match( '#(?<!s)s$#i', $word ) ) {
		$many = $word;
		$one  = $word;
		foreach ( array( '#leaves$#i' => 'leaf', '#loaves$#i' => 'loaf', '#halves$#i' => 'half', '#(cook|brown|smooth|vegg|^p)ies$#i' => '$1ie', '#ies$#i' => 'y', '#(tomato|potato)es$#i' => '$1', '#(ch|sh|ss|x)es$#i' => '$1', '#s$#i' => '' ) as $rule => $to ) {
			if ( preg_match( $rule, $word ) ) {
				$one = preg_replace( $rule, $to, $word );
				break;
			}
		}
	} else {
		$one = $word;
		if ( preg_match( '#(leaf|loaf|half)$#i', $word ) ) {
			$many = substr( $word, 0, -1 ) . 'ves';
		} elseif ( preg_match( '#[^aeiou]y$#i', $word ) ) {
			$many = substr( $word, 0, -1 ) . 'ies';
		} else {
			$many = $word . ( preg_match( '#(ch|sh|ss|x|tomato|potato)$#i', $word ) ? 'es' : 's' );
		}
	}
	return array( $m[1] . $one . $tail, $m[1] . $many . $tail );
}

/**
 * Break one ingredient line into its amount, unit, and name.
 *
 * @param string $line Such as "1½ cups all-purpose flour".
 * @return array{text:string, name:string, q?:float, q2?:float, unit?:string, note?:string, amount?:string, names?:string[]}
 */
function tmc_ingredient( $line ) {
	$line  = trim( preg_replace( '#\s+#u', ' ', $line ) );
	$plain = array( 'text' => $line, 'name' => $line );
	$read  = tmc_read_number( $line );
	// "14-ounce can" starts with a size, not a count.
	if ( ! $read || $read[0] <= 0 || preg_match( '#^\s*(?:-\s*[A-Za-z]|%|°)#u', $read[1] ) ) {
		return $plain;
	}
	list( $q, $rest ) = $read;
	$out = array( 'text' => $line, 'q' => $q );
	if ( preg_match( '#^\s*(?:to|-|–)\s*(?=[\d½¼¾⅓⅔⅛⅜⅝⅞])#u', $rest, $m ) ) {
		$second = tmc_read_number( substr( $rest, strlen( $m[0] ) ) );
		if ( $second && $second[0] > $q ) {
			$out['q2'] = $second[0];
			$rest      = $second[1];
		}
	}
	$rest = ltrim( $rest );
	if ( preg_match( '#^\([^)]*\)\s*#', $rest, $m ) ) {
		$out['note'] = trim( $m[0] );
		$rest        = substr( $rest, strlen( $m[0] ) );
	}
	foreach ( TMC_UNITS as $key => $forms ) {
		if ( preg_match( '#^(?:' . $forms[1] . '|' . $forms[0] . '|' . $key . 's)\b\.?\s*#i', $rest, $m ) ) {
			$out['unit'] = $key;
			$rest        = substr( $rest, strlen( $m[0] ) );
			break;
		}
	}
	if ( '' === $rest ) {
		return $plain;
	}
	$out['name']   = $rest;
	$out['amount'] = trim( substr( $line, 0, strlen( $line ) - strlen( $rest ) ) );
	if ( empty( $out['unit'] ) ) {
		$out['names'] = tmc_one_many( $rest );
	}
	return $out;
}

/**
 * Whether a block has one of our class names.
 *
 * @param array  $block Parsed block.
 * @param string $class Class name.
 */
function tmc_block_has( $block, $class ) {
	return in_array( $class, preg_split( '#\s+#', $block['attrs']['className'] ?? '' ), true );
}

/**
 * The inside of each item in a list block, and its plain words.
 *
 * @param array $block A core/list block.
 * @return string[]
 */
function tmc_list_items( $block ) {
	$items = array();
	foreach ( $block['innerBlocks'] as $item ) {
		$text = tmc_plain( render_block( $item ) );
		if ( '' !== $text ) {
			$items[] = $text;
		}
	}
	return $items;
}

/**
 * Plain words from HTML.
 *
 * @param string $html HTML.
 */
function tmc_plain( $html ) {
	return trim( html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Read a recipe out of a post. The family planner uses this too.
 *
 * @param WP_Post $post The post.
 * @return array|null Null when the post has no ingredients or no steps.
 */
function tmc_recipe( $post ) {
	$saved = tmc_recipe_saved( $post->ID );
	if ( $saved ) {
		$saved['minutes']     = $saved['hands'] + $saved['cook'] + $saved['wait'];
		$saved['ingredients'] = array_map( fn( $i ) => tmc_ingredient( $i['text'] ) + $i, $saved['ings'] );
		$saved['method']      = $saved['steps']; // Each with its name, words, and whether an adult does it.
		$saved['steps']       = array_map( fn( $s ) => trim( $s['name'] . ' ' . $s['text'] ), $saved['method'] );
		return $saved;
	}
	$r = array( 'serves' => 0, 'makes' => 0, 'makes_what' => '', 'makes_about' => false, 'minutes' => 0, 'ingredients' => array(), 'steps' => array(), 'jobs' => array(), 'need' => array(), 'method' => '', 'rest' => '' );
	$blocks = array_values( array_filter( parse_blocks( $post->post_content ), function ( $b ) {
		return $b['blockName'] || '' !== trim( $b['innerHTML'] );
	} ) );
	foreach ( $blocks as $i => $b ) {
		if ( tmc_block_has( $b, 'hsl-recipe-card' ) && ! $r['need'] ) {
			foreach ( $b['innerBlocks'] as $part ) {
				if ( tmc_block_has( $part, 'hsl-ingredients' ) ) {
					$r['need'] = $part['innerBlocks'];
				} else {
					$r['method'] .= serialize_block( $part );
					foreach ( tmc_block_has( $part, 'hsl-method' ) ? $part['innerBlocks'] : array() as $in ) {
						if ( tmc_block_has( $in, 'hsl-steps' ) ) {
							$r['steps'] = array_merge( $r['steps'], tmc_list_items( $in ) );
						}
					}
				}
			}
			continue;
		}
		// The jobs list, with the heading right above it.
		$next = $blocks[ $i + 1 ] ?? null;
		if ( 'core/heading' === $b['blockName'] && $next && 'core/list' === $next['blockName'] && preg_match( '#\bjobs?\b#i', tmc_plain( $b['innerHTML'] ) ) ) {
			continue;
		}
		$prev = $blocks[ $i - 1 ] ?? null;
		if ( 'core/list' === $b['blockName'] && ! $r['jobs'] && $prev && 'core/heading' === $prev['blockName'] && preg_match( '#\bjobs?\b#i', tmc_plain( $prev['innerHTML'] ) ) ) {
			$r['jobs_title'] = tmc_plain( $prev['innerHTML'] );
			foreach ( tmc_list_items( $b ) as $line ) {
				preg_match( '#^([^:]{1,40}):\s*(.*?)\s*(Practices\s.+)?$#su', $line, $m );
				$r['jobs'][] = $m ? array( 'who' => $m[1], 'job' => $m[2], 'practices' => rtrim( $m[3] ?? '', '. ' ) ) : array( 'who' => '', 'job' => $line, 'practices' => '' );
			}
			continue;
		}
		$r['rest'] .= serialize_block( $b );
	}
	foreach ( $r['need'] as $b ) {
		if ( 'core/list' === $b['blockName'] ) {
			$r['ingredients'] = array_merge( $r['ingredients'], array_map( 'tmc_ingredient', tmc_list_items( $b ) ) );
		} elseif ( tmc_block_has( $b, 'hsl-day-time' ) ) {
			$say = tmc_plain( $b['innerHTML'] );
			if ( preg_match( '#\b(?:serves|servings:?)\s+(?:about\s+)?(\d+)#i', $say, $m ) ) {
				$r['serves'] = min( 100, (int) $m[1] );
			}
			if ( preg_match( '#\bmakes\s+(about\s+)?(\d+)\s+([^.,]+)#i', $say, $m ) ) {
				$r['makes_about'] = '' !== $m[1];
				$r['makes']       = min( 500, (int) $m[2] );
				$r['makes_what']  = trim( $m[3] );
			}
			if ( preg_match_all( '#(\d+)\s*(hours?|minutes?|mins?)\b#i', $say, $m, PREG_SET_ORDER ) ) {
				foreach ( $m as $t ) {
					$r['minutes'] += (int) $t[1] * ( 'h' === strtolower( $t[2][0] ) ? 60 : 1 );
				}
			}
		}
	}
	return $r['ingredients'] && $r['steps'] ? $r : null;
}

/**
 * Minutes in words.
 *
 * @param int $n Minutes.
 */
function tmc_minutes( $n ) {
	$h = intdiv( $n, 60 );
	$m = $n % 60;
	return trim( ( $h ? $h . ( 1 === $h ? ' hour ' : ' hours ' ) : '' ) . ( $m ? $m . ( 1 === $m ? ' minute' : ' minutes' ) : '' ) );
}

/**
 * One ingredient as a line to check off. The data is what site.js needs to
 * work out other amounts; the words are exactly what was typed.
 *
 * @param array $i From tmc_ingredient().
 */
function tmc_ingredient_html( $i ) {
	$data = '';
	if ( isset( $i['q'] ) ) {
		$forms = isset( $i['unit'] ) ? TMC_UNITS[ $i['unit'] ] : null;
		$data  = sprintf( ' data-q="%s"', esc_attr( round( $i['q'], 5 ) ) )
			. ( isset( $i['q2'] ) ? sprintf( ' data-q2="%s"', esc_attr( round( $i['q2'], 5 ) ) ) : '' )
			. ( isset( $i['note'] ) ? sprintf( ' data-note="%s"', esc_attr( $i['note'] ) ) : '' )
			. ( $forms ? sprintf( ' data-unit="%s" data-units="%s"', esc_attr( $forms[0] ), esc_attr( $forms[1] ) ) : '' )
			. ( isset( $i['names'] ) ? sprintf( ' data-one="%s" data-many="%s"', esc_attr( $i['names'][0] ), esc_attr( $i['names'][1] ) ) : '' );
	}
	return '<li' . $data . '><label><input type="checkbox"><span>'
		. ( isset( $i['amount'] ) ? '<b>' . esc_html( $i['amount'] ) . '</b> <span>' . esc_html( $i['name'] ) . '</span>' : esc_html( $i['text'] ) )
		. '</span></label></li>';
}

/**
 * Wrap our own HTML so WordPress leaves it alone.
 *
 * @param string $html HTML.
 */
function tmc_raw( $html ) {
	return "<!-- wp:html -->\n" . $html . "\n<!-- /wp:html -->\n";
}

/**
 * Draw a recipe. Runs before WordPress turns blocks into HTML, so anything the
 * owner added to the post still goes through the normal steps.
 *
 * @param string $content Post content.
 * @return string
 */
function tmc_recipe_page( $content ) {
	$post = get_post();
	if ( ! $post || ! is_singular( 'post' ) || is_feed() || doing_filter( 'get_the_excerpt' ) || get_queried_object_id() !== $post->ID || ! has_category( 'recipes', $post ) || post_password_required( $post ) || $content !== $post->post_content ) {
		return $content;
	}
	if ( tmc_recipe_saved( $post->ID ) ) {
		return $content; // recipe-page.php draws it.
	}
	$photo = get_the_post_thumbnail( $post, 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) );
	$photo = $photo ? '<figure class="hsl-recipe-photo">' . $photo . '</figure>' : '';
	$r     = tmc_recipe( $post );
	if ( ! $r ) {
		return ( $photo ? tmc_raw( $photo ) : '' ) . $content;
	}

	// The serving control counts people, or what it makes when people are not given.
	$base    = $r['serves'] ? $r['serves'] : $r['makes'];
	$control = '';
	if ( $base ) {
		$what    = $r['serves'] ? '' : ' ' . esc_html( $r['makes_what'] );
		$control = sprintf(
			'<div class="hsl-serves" data-base="%1$d" data-step="%2$d"><span>%3$s</span> <span class="hsl-stepper"><button type="button" data-by="-1" aria-label="Make less" hidden>&minus;</button><output aria-live="polite">%1$d</output><button type="button" data-by="1" aria-label="Make more" hidden>+</button></span>%4$s</div>',
			$base,
			$r['serves'] ? 1 : max( 1, (int) round( $base / 4 ) ),
			$r['serves'] ? 'Serves' : 'Makes',
			$what
		);
	}

	$out   = '';
	$title = false;
	foreach ( $r['need'] as $b ) {
		if ( ! $title && 'core/heading' === $b['blockName'] ) {
			$out  .= tmc_raw( '<div class="hsl-need-top"><h2>' . esc_html( tmc_plain( $b['innerHTML'] ) ) . '</h2>' . $control . '</div>' );
			$title = true;
		} elseif ( 'core/list' === $b['blockName'] ) {
			$out .= tmc_raw( '<ul class="hsl-check">' . implode( '', array_map( function ( $line ) {
				return tmc_ingredient_html( tmc_ingredient( $line ) );
			}, tmc_list_items( $b ) ) ) . '</ul>' );
		} elseif ( ! tmc_block_has( $b, 'hsl-day-time' ) || ( ! $base && ! $r['minutes'] ) ) {
			$out .= serialize_block( $b );
		}
	}
	if ( ! $title ) {
		$out = tmc_raw( '<div class="hsl-need-top"><h2>What you need</h2>' . $control . '</div>' ) . $out;
	}

	$meta = array_filter( array(
		$r['minutes'] ? esc_html( tmc_minutes( $r['minutes'] ) ) : '',
		$r['serves'] && $r['makes'] ? sprintf( 'Makes %s<span class="hsl-makes" data-base="%2$d">%2$d</span> %3$s', $r['makes_about'] ? 'about ' : '', $r['makes'], esc_html( $r['makes_what'] ) ) : '',
	) );
	$html = tmc_raw( '<div class="hsl-recipe">' . ( $meta ? '<p class="hsl-recipe-meta"><span>' . implode( '</span><span>', $meta ) . '</span></p>' : '' ) . '<div class="hsl-recipe-top' . ( $photo ? '' : ' no-photo' ) . '"><section class="hsl-need">' )
		. $out
		. tmc_raw( '<button type="button" class="hsl-print-btn">Print this recipe</button></section>' . $photo . '</div>' );
	if ( $r['jobs'] ) {
		$html .= tmc_raw( '<section class="hsl-jobs"><h2>' . esc_html( $r['jobs_title'] ) . '</h2><div>' . implode( '', array_map( function ( $j ) {
			return '<div>' . ( $j['who'] ? '<h3>' . esc_html( $j['who'] ) . '</h3>' : '' ) . '<p>' . esc_html( ucfirst( $j['job'] ) ) . '</p>' . ( $j['practices'] ? '<small>' . esc_html( $j['practices'] ) . '</small>' : '' ) . '</div>';
		}, $r['jobs'] ) ) . '</div></section>' );
	}
	return $html . $r['method'] . tmc_raw( '</div>' ) . $r['rest'];
}
add_filter( 'the_content', 'tmc_recipe_page', 5 );

/**
 * A recipe goes in Recipes, even when nobody picked
 * a category. A category somebody did pick is left alone.
 *
 * @param WP_Post $post The saved post.
 */
function tmc_recipe_category( $post ) {
	$recipes = get_category_by_slug( 'recipes' );
	$now     = wp_get_post_categories( $post->ID );
	if ( $recipes && ( false !== strpos( $post->post_content, 'hsl-recipe-card' ) || tmc_recipe_saved( $post->ID ) ) && ( ! $now || array( (int) get_option( 'default_category' ) ) === array_map( 'intval', $now ) ) ) {
		wp_set_post_categories( $post->ID, array( $recipes->term_id ) );
	}
}
add_action( 'rest_after_insert_post', 'tmc_recipe_category' );

/**
 * Print the recipe details for search engines.
 */
function tmc_recipe_schema() {
	if ( ! is_singular( 'post' ) || ! has_category( 'recipes' ) ) {
		return;
	}
	$post = get_queried_object();
	$r    = post_password_required( $post ) ? null : tmc_recipe( $post );
	if ( ! $r ) {
		return;
	}
	$data  = array(
		'@context'           => 'https://schema.org',
		'@type'              => 'Recipe',
		'name'               => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
		'description'        => wp_strip_all_tags( get_the_excerpt( $post ) ),
		'datePublished'      => get_the_date( 'c', $post ),
		'author'             => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ) ),
		'recipeIngredient'   => wp_list_pluck( $r['ingredients'], 'text' ),
		'recipeInstructions' => array_map( function ( $t ) {
			return array( '@type' => 'HowToStep', 'text' => $t );
		}, $r['steps'] ),
	);
	if ( $r['serves'] || $r['makes'] ) {
		$data['recipeYield'] = $r['serves'] ? $r['serves'] . ' servings' : $r['makes'] . ' ' . $r['makes_what'];
	}
	if ( $r['minutes'] ) {
		$data['totalTime'] = 'PT' . $r['minutes'] . 'M';
	}
	if ( isset( $r['hands'] ) ) {
		$data = tmc_recipe_schema_more( $data, $r, $post );
	}
	$image = get_the_post_thumbnail_url( $post, 'full' );
	if ( $image ) {
		$data['image'] = array( $image );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
}
add_action( 'wp_head', 'tmc_recipe_schema' );
