<?php
/**
 * Finding recipes: /recipes/ and its groups (/recipes/dinner/), with a search
 * box and filters that also work without JavaScript, and "more like this".
 *
 * What people can filter by is kept in a private taxonomy, hsl_find, and two
 * post metas, filled by tmc_recipe_index() on every save. So a list stays quick
 * however many recipes there are. Nothing but that function writes to them.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_FIND = 'hsl_find';

// Tools that give off heat. "No cooking" is a recipe with none of them and no cooking time.
const TMC_HEAT = array( 70001, 70002, 70003, 70004, 70037, 70044, 70045 );

const TMC_GROUP_TITLES = array( 'breakfast' => 'Breakfast recipes', 'lunch' => 'Lunch recipes', 'dinner' => 'Dinner recipes', 'sides' => 'Side dishes', 'snacks' => 'Snacks', 'baking' => 'Baking', 'desserts' => 'Desserts' );

add_action( 'init', function () {
	register_taxonomy( TMC_FIND, 'post', array( 'public' => false, 'show_ui' => false, 'show_in_rest' => false, 'query_var' => false, 'rewrite' => false, 'hierarchical' => false ) );
	register_block_type( 'tmc/recipe-finder', array( 'render_callback' => 'tmc_recipe_finder' ) );
}, 5 );

/** Note what a recipe can be found by. */
function tmc_recipe_index( $id ) {
	$r     = tmc_recipe_saved( $id );
	$terms = array();
	if ( $r ) {
		$tools = array_column( $r['tools'], 'id' );
		foreach ( $tools as $t ) {
			$terms[ 't' . $t ] = TMC_TOOLS[ $t ];
		}
		foreach ( $r['skills'] as $s ) {
			$terms[ 's' . $s ] = TMC_SKILLS[ $s ];
		}
		foreach ( $r['tags'] ?? array() as $t ) {
			$terms[ 'g' . $t ] = TMC_TAGS[ $t ];
		}
		foreach ( $r['labels'] ?? array() as $t ) {
			$terms[ 'n' . $t ] = TMC_LABELS[ $t ];
		}
		if ( ! $r['cook'] && ! array_intersect( $tools, TMC_HEAT ) ) {
			$terms['nocook'] = 'No cooking';
		}
		$words = array_merge( array_column( $r['ings'], 'text' ), array_values( array_filter( $terms, fn( $k ) => ! str_starts_with( $k, 'n1' ), ARRAY_FILTER_USE_KEY ) ), array( $r['cuisine'] ) );
		if ( ! empty( $r['kind'] ) ) { // Not a search word: "Chicken and meat" would find steak.
			$terms[ 'k-' . sanitize_title( $r['kind'] ) ] = $r['kind'];
		}
		update_post_meta( $id, '_hsl_words', wp_slash( mb_strtolower( implode( ' | ', $words ) ) ) );
		update_post_meta( $id, '_hsl_minutes', $r['hands'] + $r['cook'] + $r['wait'] );
	} else {
		delete_post_meta( $id, '_hsl_words' );
		delete_post_meta( $id, '_hsl_minutes' );
	}
	$ids = array();
	foreach ( $terms as $slug => $name ) {
		$t     = get_term_by( 'slug', $slug, TMC_FIND );
		$t     = $t ? $t->term_id : wp_insert_term( $name, TMC_FIND, array( 'slug' => $slug ) );
		$ids[] = is_wp_error( $t ) ? 0 : (int) ( is_array( $t ) ? $t['term_id'] : $t );
	}
	wp_set_object_terms( $id, array_values( array_filter( $ids ) ), TMC_FIND );
}

/** What somebody asked for, from the address. Anything unknown is left out. */
function tmc_recipe_ask() {
	static $ask = null;
	if ( null === $ask ) {
		$get = fn( $k ) => isset( $_GET[ $k ] ) && is_string( $_GET[ $k ] ) ? tmc_line( wp_unslash( $_GET[ $k ] ), 60 ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$ok  = fn( $k, $like ) => preg_match( $like, $get( $k ) ) ? $get( $k ) : '';
		$no  = isset( $_GET['no'] ) ? wp_unslash( $_GET['no'] ) : array(); // phpcs:ignore WordPress.Security -- only known numbers are kept. Checked boxes, or one line with commas.
		$no  = array_filter( is_array( $no ) ? $no : explode( ',', (string) $no ), 'is_string' );
		$ask = array_filter( array(
			'no'    => implode( ',', array_intersect( array_keys( TMC_LABELS ), $no ) ),
			'find'  => $get( 'find' ),
			'time'  => $ok( 'time', '/^(15|30|60)$/' ),
			'how'   => $ok( 'how', '/^(nocook|t70\d{3})$/' ),
			'for'   => $ok( 'for', '/^g90\d{3}$/' ),
			'skill' => $ok( 'skill', '/^s80\d{3}$/' ),
			'kind'  => $ok( 'kind', '/^[a-z0-9-]{1,60}$/' ),
		) );
	}
	return $ask;
}

/** Whether a query is for the Recipes list or one of its groups. */
function tmc_is_recipe_list( $q = null ) {
	$q = $q ? $q : $GLOBALS['wp_query'];
	$c = explode( '/', (string) $q->get( 'category_name' ) );
	return $q->is_category() && ( 'recipes' === $c[0] || ( isset( TMC_GROUPS[ end( $c ) ] ) && $q->get_queried_object()?->parent ) );
}

add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_category() || $q->is_feed() || ! tmc_is_recipe_list( $q ) ) {
		return;
	}
	$ask = tmc_recipe_ask();
	$tax = array();
	foreach ( array( $ask['how'] ?? '', $ask['for'] ?? '', $ask['skill'] ?? '', isset( $ask['kind'] ) ? 'k-' . $ask['kind'] : '' ) as $slug ) {
		if ( $slug ) {
			$tax[] = array( 'taxonomy' => TMC_FIND, 'field' => 'slug', 'terms' => $slug );
		}
	}
	foreach ( array_filter( explode( ',', $ask['no'] ?? '' ) ) as $n ) {
		$tax[] = array( 'taxonomy' => TMC_FIND, 'field' => 'slug', 'terms' => 'n' . $n );
	}
	if ( $tax ) {
		$q->set( 'tax_query', array_merge( array( 'relation' => 'AND' ), $tax ) );
	}
	if ( isset( $ask['time'] ) ) {
		$q->set( 'meta_query', array( array( 'key' => '_hsl_minutes', 'value' => (int) $ask['time'], 'compare' => '<=', 'type' => 'NUMERIC' ) ) );
	}
	if ( isset( $ask['find'] ) ) {
		$q->set( 'tmc_find', $ask['find'] );
	}
}, 20 );

/** Every word has to be in the name, the one-line description, the food, or the tools. */
add_filter( 'posts_where', function ( $where, $q ) {
	global $wpdb;
	foreach ( array_slice( preg_split( '/[\s,]+/u', mb_strtolower( (string) $q->get( 'tmc_find' ) ), -1, PREG_SPLIT_NO_EMPTY ), 0, 6 ) as $w ) {
		$w      = '%' . $wpdb->esc_like( mb_strlen( $w ) > 3 ? preg_replace( '/(?<!s)s$/u', '', $w ) : $w ) . '%'; // "tacos" finds "taco".
		$where .= $wpdb->prepare( " AND ( {$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s OR EXISTS ( SELECT 1 FROM {$wpdb->postmeta} hw WHERE hw.post_id = {$wpdb->posts}.ID AND hw.meta_key = '_hsl_words' AND hw.meta_value LIKE %s ) )", $w, $w, $w );
	}
	return $where;
}, 10, 2 );

/** The search box, the groups, and the filters. */
function tmc_recipe_finder() {
	if ( ! tmc_is_recipe_list() ) {
		return '';
	}
	$ask  = tmc_recipe_ask();
	$here = get_queried_object();
	$args = array_map( 'rawurlencode', $ask );
	$link = fn( $term, $name ) => sprintf( '<a href="%s"%s>%s</a>', esc_url( add_query_arg( $args, get_term_link( $term ) ) ), $term->term_id === $here->term_id ? ' aria-current="page"' : '', esc_html( $name ) );
	$all  = get_term( tmc_recipes_term() );
	$tabs = $link( $all, 'All' );
	foreach ( TMC_GROUPS as $slug => $name ) {
		foreach ( get_terms( array( 'taxonomy' => 'category', 'parent' => $all->term_id, 'name' => $name, 'hide_empty' => true ) ) as $t ) {
			$tabs .= $link( $t, $name );
		}
	}
	$has = array(); // Only offer what finds something.
	foreach ( get_terms( array( 'taxonomy' => TMC_FIND, 'hide_empty' => true ) ) as $t ) {
		$has[ $t->slug ] = $t->name;
	}
	$pick = function ( $key, $label, $any, $options ) use ( $ask ) {
		$h = '';
		foreach ( $options as $v => $name ) {
			$h .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $v ), selected( $ask[ $key ] ?? '', (string) $v, false ), esc_html( $name ) );
		}
		return $h ? "<label><span>$label</span><select name=\"$key\"><option value=\"\">$any</option>$h</select></label>" : '';
	};
	$only = function ( $letter, $names ) use ( $has ) {
		$out = array();
		foreach ( $names as $id => $name ) {
			if ( isset( $has[ $letter . $id ] ) ) {
				$out[ $letter . $id ] = $name;
			}
		}
		return $out;
	};
	$how  = ( isset( $has['nocook'] ) ? array( 'nocook' => 'No cooking' ) : array() ) + $only( 't', array_intersect_key( TMC_TOOLS, array_flip( array( 70037, 70045 ) ) ) );
	$n    = (int) $GLOBALS['wp_query']->found_posts;
	$no   = '';
	foreach ( $only( 'n', TMC_LABELS ) as $slug => $name ) {
		$v   = substr( $slug, 1 );
		$no .= sprintf( '<label><input type="checkbox" name="no[]" value="%s"%s><span>%s</span></label>', $v, checked( in_array( $v, explode( ',', $ask['no'] ?? '' ), true ), true, false ), esc_html( $name ) );
	}
	$kind = isset( $ask['kind'] ) ? $has[ 'k-' . $ask['kind'] ] ?? '' : '';
	return '<form class="hsl-finder" method="get" action="' . esc_url( get_term_link( $here ) ) . '" role="search" aria-label="Find a recipe">'
		. '<nav class="hsl-groups" aria-label="Kinds of recipes">' . $tabs . '</nav><div class="hsl-filters">'
		. '<label class="hsl-find-box"><span>Find a recipe</span><input type="search" name="find" maxlength="60" placeholder="Name or food" value="' . esc_attr( $ask['find'] ?? '' ) . '"></label>'
		. $pick( 'time', 'Time', 'Any time', array( 15 => '15 minutes or less', 30 => '30 minutes or less', 60 => '1 hour or less' ) )
		. $pick( 'how', 'How', 'Any way', $how )
		. $pick( 'for', 'Good for', 'Anything', $only( 'g', TMC_TAGS ) )
		. $pick( 'skill', 'Children practice', 'Any skill', $only( 's', TMC_SKILLS ) )
		. ( $kind ? '<input type="hidden" name="kind" value="' . esc_attr( $ask['kind'] ) . '">' : '' )
		. '<button type="submit">Find</button></div>' . ( $no ? '<fieldset class="hsl-no"><legend>Show only</legend>' . $no . '<p' . ( empty( $ask['no'] ) ? ' hidden' : '' ) . '>' . esc_html( TMC_LABEL_NOTE ) . ' Recipes with no labels are not shown.</p></fieldset>' : '' ) . '<p class="hsl-count" role="status">' . sprintf( '%s %s', number_format_i18n( $n ), 1 === $n ? 'recipe' : 'recipes' ) . ( $kind ? ' in ' . esc_html( $kind ) : '' )
		. ( $ask ? ' <a href="' . esc_url( get_term_link( $here ) ) . '">Clear</a>' : '' ) . '</p></form>';
}

add_action( 'wp_enqueue_scripts', function () {
	if ( tmc_is_recipe_list() ) {
		wp_enqueue_style( 'tmc-recipe-find', TMC_URL . 'assets/recipe-find.css', array( 'tmc-site' ), TMC_VERSION );
		wp_enqueue_script( 'tmc-recipe-find', TMC_URL . 'assets/recipe-find.js', array(), TMC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}, 21 );

/** Google keeps the plain lists, not every mix of filters. */
add_filter( 'wp_robots', function ( $r ) {
	return tmc_is_recipe_list() && tmc_recipe_ask() ? array( 'noindex' => true, 'follow' => true ) : $r;
} );

add_filter( 'single_cat_title', function ( $title ) {
	$t = get_queried_object();
	return $t instanceof WP_Term && $t->parent && isset( TMC_GROUP_TITLES[ $t->slug ] ) ? TMC_GROUP_TITLES[ $t->slug ] : $title;
} );

add_filter( 'category_template_hierarchy', fn( $t ) => tmc_is_recipe_list() ? array_merge( array( 'hsl-recipes' ), $t ) : $t, 20 );

/* Addresses: /recipes/ and /recipes/dinner/, with no /category/ in front. ---- */
add_filter( 'term_link', function ( $url, $term ) {
	if ( 'category' !== $term->taxonomy || ! get_option( 'permalink_structure' ) ) {
		return $url;
	}
	if ( 'recipes' === $term->slug && ! $term->parent ) {
		return home_url( '/recipes/' );
	}
	return $term->parent && isset( TMC_GROUPS[ $term->slug ] ) && tmc_recipes_term() === (int) $term->parent ? home_url( '/recipes/' . $term->slug . '/' ) : $url;
}, 10, 2 );

/** /recipes/dinner/ looks like a post named "dinner". It is a group, unless there is such a post. */
add_filter( 'request', function ( $q ) {
	if ( 'recipes' === ( $q['category_name'] ?? '' ) && isset( TMC_GROUPS[ $q['name'] ?? '' ] ) && ! get_page_by_path( $q['name'], OBJECT, 'post' ) ) {
		$q['category_name'] = 'recipes/' . $q['name'];
		unset( $q['name'], $q['page'] );
	}
	return $q;
}, 5 );

add_action( 'template_redirect', function () {
	$path = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( tmc_is_recipe_list() && ! is_feed() && str_contains( $path, '/category/' ) ) {
		$paged = (int) get_query_var( 'paged' );
		wp_safe_redirect( add_query_arg( array_map( 'rawurlencode', tmc_recipe_ask() ), get_term_link( get_queried_object() ) . ( $paged > 1 ? "page/$paged/" : '' ) ), 301 );
		exit;
	}
} );

/* On a card, how long it takes. */
add_filter( 'render_block_core/post-terms', function ( $html, $block, $it ) {
	$n = $html ? (int) get_post_meta( $it->context['postId'] ?? 0, '_hsl_minutes', true ) : 0;
	return $n ? preg_replace( '#</div>\s*$#', ' <span class="hsl-mins">' . tmc_time( $n ) . '</span></div>', $html ) : $html;
}, 10, 3 );

/**
 * More like this one: the same kind first, then the same group, then any recipe.
 *
 * @return int[]
 */
function tmc_recipe_like( $id, $n = 3 ) {
	$out  = array();
	$ask  = array( 'post_type' => 'post', 'post_status' => 'publish', 'fields' => 'ids', 'has_password' => false, 'no_found_rows' => true );
	$kind = array_values( array_filter( (array) wp_get_object_terms( $id, TMC_FIND ), fn( $t ) => str_starts_with( $t->slug, 'k-' ) ) );
	$cats = array_filter( array_map( 'tmc_group_term', tmc_recipe_groups( $id ) ) );
	foreach ( array( $kind ? array( 'tax_query' => array( array( 'taxonomy' => TMC_FIND, 'terms' => $kind[0]->term_id ) ) ) : null, $cats ? array( 'category__in' => $cats ) : null, array( 'cat' => tmc_recipes_term() ) ) as $q ) {
		if ( $q && count( $out ) < $n ) {
			$out = array_merge( $out, get_posts( $ask + $q + array( 'numberposts' => $n - count( $out ), 'post__not_in' => array_merge( array( $id ), $out ) ) ) );
		}
	}
	return $out;
}
add_filter( 'query_loop_block_query_vars', function ( $q ) {
	if ( tmc_on_recipe_page() ) {
		$ids = tmc_recipe_like( get_queried_object_id() );
		if ( $ids ) {
			unset( $q['post__not_in'] );
			$q['post__in']       = $ids;
			$q['orderby']        = 'post__in';
			$q['posts_per_page'] = count( $ids );
		}
	}
	return $q;
}, 20 );

/** Where a recipe sits: Recipes, then its first group. Also for Google. */
function tmc_recipe_path( $id ) {
	$path   = array( array( 'Recipes', get_term_link( tmc_recipes_term() ) ) );
	$groups = tmc_recipe_groups( $id );
	$r      = tmc_recipe_saved( $id );
	$first  = in_array( $r['meal'] ?? '', $groups, true ) ? $r['meal'] : ( $groups[0] ?? '' );
	if ( $first ) {
		$path[] = array( TMC_GROUPS[ $first ], get_term_link( tmc_group_term( $first ) ) );
	}
	return $path;
}
add_action( 'wp_head', function () {
	if ( tmc_on_recipe_page() ) {
		$all = array_merge( tmc_recipe_path( get_queried_object_id() ), array( array( html_entity_decode( get_the_title( get_queried_object_id() ), ENT_QUOTES, 'UTF-8' ), get_permalink( get_queried_object_id() ) ) ) );
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array_map( fn( $x, $n ) => array( '@type' => 'ListItem', 'position' => $n + 1, 'name' => $x[0], 'item' => $x[1] ), $all, array_keys( $all ) ) ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
	}
} );
