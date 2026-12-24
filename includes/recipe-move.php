<?php
/**
 * Moves the recipes written as plain posts into saved details, once. It reads
 * the words on the site, so changes the owner made come along. The post as it
 * was is kept in _hsl_recipe_was, and tmc_recipe_unmove() puts it back.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Say it our way: "Adult", and no "The stove is a grown-up's job" now that the
 * step itself is marked.
 */
function tmc_adult_words( $s ) {
	$s = preg_replace( '#\s*The (?:stove|oven) is a grown-up[’\']s job\.#u', '', $s );
	return trim( str_replace( array( 'A grown-up', 'a grown-up', 'Grown-up', 'grown-up' ), array( 'An adult', 'an adult', 'Adult', 'adult' ), $s ) );
}

/**
 * Move one.
 *
 * @param WP_Post $post The post.
 * @return bool Whether it moved.
 */
function tmc_recipe_move( $post ) {
	if ( tmc_recipe_saved( $post->ID ) ) {
		return false;
	}
	$old = tmc_recipe( $post );
	if ( ! $old ) {
		return false; // Not one we can read. It keeps showing as it is.
	}
	$more = ( require TMC_PATH . 'includes/recipe-extras.php' )[ $post->post_name ] ?? array();
	$ings = array_map( function ( $i ) use ( $more ) {
		$level = 0;
		foreach ( $more['levels'] ?? array() as $word => $n ) {
			$level = false !== stripos( $i['text'], $word ) ? $n : $level;
		}
		return array( 'text' => $i['text'], 'level' => $level );
	}, $old['ingredients'] );

	// Each step keeps its bold start as its name.
	$steps = array();
	foreach ( parse_blocks( $old['method'] ) as $group ) {
		foreach ( $group['innerBlocks'] as $list ) {
			foreach ( tmc_block_has( $list, 'hsl-steps' ) ? $list['innerBlocks'] : array() as $item ) {
				$html = render_block( $item );
				$name = preg_match( '#^\s*<li[^>]*>\s*<strong>(.*?)</strong>#s', $html, $m ) ? tmc_plain( $m[1] ) : '';
				$text = tmc_plain( $html );
				if ( '' !== $text ) {
					$steps[] = array(
						'name'  => tmc_adult_words( $name ),
						'text'  => tmc_adult_words( substr( $text, strlen( $name ) ) ),
						'adult' => isset( $more['adult'] ) ? in_array( count( $steps ) + 1, $more['adult'], true ) : false !== stripos( $text, 'grown-up' ),
					);
				}
			}
		}
	}
	if ( count( $steps ) !== count( $old['steps'] ) ) {
		return false;
	}
	$jobs = array_map( fn( $j ) => array( 'job' => tmc_adult_words( $j['job'] ), 'practices' => ucfirst( preg_replace( '#^Practices\s+#', '', $j['practices'] ) ) ), array_slice( $old['jobs'], 0, 3 ) );
	$tools = array();
	foreach ( $more['tools'] ?? array() as $id => $x ) {
		$tools[] = array( 'id' => $id, 'level' => is_int( $x ) ? $x : 0, 'or' => is_int( $x ) ? '' : $x );
	}
	$r = array_merge(
		array( 'hands' => $old['minutes'] ),
		array_intersect_key( $more, array_flip( array( 'meal', 'kind', 'tags', 'cuisine', 'hands', 'cook', 'wait', 'skills', 'ahead', 'keep', 'swap', 'fact', 'source' ) ) ),
		array( 'serves' => $old['serves'], 'makes' => $old['makes'], 'makes_what' => $old['makes_what'], 'makes_about' => $old['makes_about'], 'ings' => $ings, 'steps' => $steps, 'jobs' => $jobs, 'tools' => $tools )
	);
	$photo = (int) get_post_thumbnail_id( $post );
	if ( $photo ) {
		update_post_meta( $photo, '_wp_attachment_image_alt', wp_slash( tmc_adult_words( (string) get_post_meta( $photo, '_wp_attachment_image_alt', true ) ) ) );
	}
	add_post_meta( $post->ID, '_hsl_recipe_was', wp_slash( $post->post_content ), true );
	tmc_recipe_save( $post->ID, $r, $more['groups'] ?? array() );
	wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => str_replace( array( 'a grown-up', 'A grown-up', 'grown-up' ), array( 'an adult', 'An adult', 'adult' ), trim( $old['rest'] ) ) ) ) );
	return true;
}

/** Put a moved recipe back the way it was. */
function tmc_recipe_unmove( $id ) {
	$was = get_post_meta( $id, '_hsl_recipe_was', true );
	if ( ! is_string( $was ) || '' === $was ) {
		return false;
	}
	delete_post_meta( $id, TMC_RECIPE );
	delete_post_meta( $id, '_hsl_recipe_was' );
	tmc_recipe_index( $id );
	wp_set_post_categories( $id, array( tmc_recipes_term() ) );
	wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $was ) ) );
	delete_transient( 'hslf_recipes' );
	return true;
}

/**
 * Move them all, the first time somebody who may edit them opens the dashboard.
 * One that fails goes back the way it was, and the reason shows on the dashboard.
 * If the page dies, the next visits carry on, three tries at most.
 */
function tmc_recipes_move_all() {
	$did = (array) get_option( 'tmc_recipes_move', array() );
	if ( ! empty( $did['bad'] ) && TMC_VERSION !== ( $did['ver'] ?? '' ) ) {
		$did = array(); // An update may have fixed what stopped them.
	}
	$did += array( 'done' => 0, 'tries' => 0, 'at' => '', 'bad' => array(), 'ver' => TMC_VERSION );
	if ( $did['done'] || $did['tries'] > 2 || wp_doing_ajax() || ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	if ( get_transient( 'tmc_recipes_moving' ) ) { // Two tabs at once: only one does it.
		return;
	}
	set_transient( 'tmc_recipes_moving', 1, 2 * MINUTE_IN_SECONDS );
	++$did['tries'];
	register_shutdown_function(
		function () { // The page died: keep why.
			$e   = error_get_last();
			$did = (array) get_option( 'tmc_recipes_move', array() );
			if ( $e && empty( $did['done'] ) && ( $e['type'] & ( E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR | E_RECOVERABLE_ERROR ) ) ) {
				$did['bad'][ $did['at'] ?? '' ] = substr( $e['message'], 0, 500 ) . ' (' . basename( $e['file'] ) . ':' . $e['line'] . ')';
				update_option( 'tmc_recipes_move', $did, false );
				delete_transient( 'tmc_recipes_moving' );
				tmc_recipe_unmove( (int) ( $did['id'] ?? 0 ) );
			}
		}
	);
	foreach ( get_posts( array( 'category_name' => 'recipes', 'numberposts' => 200, 'post_status' => array( 'publish', 'draft', 'pending', 'future', 'private' ) ) ) as $p ) {
		if ( tmc_recipe_saved( $p->ID ) || isset( $did['bad'][ $p->post_name ] ) ) {
			continue;
		}
		$did['at'] = $p->post_name;
		$did['id'] = $p->ID;
		update_option( 'tmc_recipes_move', $did, false );
		try {
			tmc_recipe_move( $p );
		} catch ( Throwable $e ) {
			$did['bad'][ $p->post_name ] = substr( $e->getMessage(), 0, 500 ) . ' (' . basename( $e->getFile() ) . ':' . $e->getLine() . ')';
			tmc_recipe_unmove( $p->ID );
		}
	}
	$did['done'] = time();
	update_option( 'tmc_recipes_move', $did, false );
	delete_transient( 'tmc_recipes_moving' );
}
add_action( 'admin_init', 'tmc_recipes_move_all' );

/** Say which ones could not move, on the Recipes screen. */
add_action(
	'admin_notices',
	function () {
		$did = (array) get_option( 'tmc_recipes_move', array() );
		if ( empty( $did['bad'] ) || ! current_user_can( 'edit_others_posts' ) || 'hsl-recipes' !== ( $_GET['page'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		echo '<div class="notice notice-warning"><p>These recipes still use the old page. They work as before.</p><ul>';
		foreach ( $did['bad'] as $name => $why ) {
			echo '<li>' . esc_html( $name . ': ' . $why ) . '</li>';
		}
		echo '</ul></div>';
	}
);
