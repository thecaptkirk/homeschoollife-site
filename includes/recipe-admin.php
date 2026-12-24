<?php
/**
 * Recipes in the dashboard menu: every recipe with what it still needs, and one
 * form to add or change one. The form itself is drawn by assets/recipe-admin.js.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_RECIPE_PAGE = 'hsl-recipes';

add_action( 'admin_menu', function () {
	add_menu_page( 'Recipes', 'Recipes', 'edit_posts', TMC_RECIPE_PAGE, 'tmc_recipes_screen', 'dashicons-food', 6 );
} );

/** Where to add (0) or change a recipe. */
function tmc_recipe_edit_url( $id = 0 ) {
	return admin_url( 'admin.php?page=' . TMC_RECIPE_PAGE . '&recipe=' . ( $id ? $id : 'new' ) );
}

/** The recipe being edited, 0 for a new one, or null for the list. */
function tmc_recipe_asked() {
	$x = isset( $_GET['recipe'] ) && is_string( $_GET['recipe'] ) ? sanitize_key( $_GET['recipe'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	return '' === $x ? null : (int) $x;
}

/** Everything the form shows, checked. */
function tmc_recipe_for_form( $id ) {
	$p     = $id ? get_post( $id ) : null;
	$photo = $p ? (int) get_post_thumbnail_id( $p ) : 0;
	return array(
		'id'      => $p ? $p->ID : 0,
		'status'  => $p ? $p->post_status : 'new',
		'title'   => $p ? html_entity_decode( $p->post_title, ENT_QUOTES, 'UTF-8' ) : '',
		'summary' => $p ? html_entity_decode( $p->post_excerpt, ENT_QUOTES, 'UTF-8' ) : '',
		'photo'   => $photo,
		'img'     => $photo ? (string) wp_get_attachment_image_url( $photo, 'medium_large' ) : '',
		'alt'     => $photo ? (string) get_post_meta( $photo, '_wp_attachment_image_alt', true ) : '',
		'credit'  => tmc_credit( $photo ),
		'groups'  => $p ? tmc_recipe_groups( $p->ID ) : array(),
		'r'       => tmc_recipe_clean( $p ? (array) tmc_recipe_saved( $p->ID ) : array( 'serves' => 4 ) ),
		'view'    => $p ? ( 'publish' === $p->post_status ? get_permalink( $p ) : get_preview_post_link( $p ) ) : '',
		'lesson'  => $p ? (string) get_edit_post_link( $p->ID, 'raw' ) : '',
	);
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_' . TMC_RECIPE_PAGE !== $hook ) {
		return;
	}
	wp_enqueue_style( 'tmc-recipe-admin', TMC_URL . 'assets/recipe-admin.css', array(), TMC_VERSION );
	$id = tmc_recipe_asked();
	if ( null === $id && current_user_can( 'edit_others_posts' ) ) {
		wp_enqueue_script( 'tmc-recipe-bring', TMC_URL . 'assets/recipe-bring.js', array(), TMC_VERSION, array( 'in_footer' => true ) );
		wp_add_inline_script( 'tmc-recipe-bring', 'window.TMC_BRING=' . wp_json_encode( array( 'ajax' => admin_url( 'admin-ajax.php' ), 'nonce' => wp_create_nonce( 'tmc_recipe_bring' ), 'drafts' => admin_url( 'admin.php?page=' . TMC_RECIPE_PAGE . '&show=drafts' ) ) ) . ';', 'before' );
	}
	if ( null === $id || ( $id && ( ! current_user_can( 'edit_post', $id ) || ! tmc_recipe_saved( $id ) ) ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'tmc-recipe-admin', TMC_URL . 'assets/recipe-admin.js', array( 'media-editor' ), TMC_VERSION, array( 'in_footer' => true ) );
	wp_add_inline_script( 'tmc-recipe-admin', 'window.TMC_RECIPE=' . wp_json_encode( array(
		'ajax'    => admin_url( 'admin-ajax.php' ),
		'edit'    => tmc_recipe_edit_url( 99 ),
		'nonce'   => wp_create_nonce( 'tmc_recipe' ),
		'publish' => current_user_can( 'publish_posts' ),
		'meals'   => TMC_MEALS,
		'groups'  => TMC_GROUPS,
		'levels'  => TMC_LEVELS,
		'ages'    => TMC_AGES,
		'tools'   => TMC_TOOLS,
		'skills'  => TMC_SKILLS,
		'tags'    => TMC_TAGS,
		'labels'  => TMC_LABELS,
		'lics'    => array_keys( TMC_LICENSES ),
		'kinds'   => tmc_recipe_kinds(),
		'foods'   => function_exists( 'hslf_catalog' ) ? array_values( array_map( fn( $f ) => $f[0], hslf_catalog()['items'] ?? array() ) ) : array(),
		'recipe'  => tmc_recipe_for_form( $id ),
	), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ) . ';', 'before' );
} );

/** Every "most like" in use, drafts too. */
function tmc_recipe_kinds() {
	$k = array_filter( get_terms( array( 'taxonomy' => TMC_FIND, 'hide_empty' => false ) ), fn( $t ) => str_starts_with( $t->slug, 'k-' ) );
	return array_values( array_map( fn( $t ) => html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' ), $k ) );
}

/** The list, or the form. */
function tmc_recipes_screen() {
	$id = tmc_recipe_asked();
	if ( null !== $id ) {
		if ( $id && ( ! current_user_can( 'edit_post', $id ) || ! tmc_recipe_saved( $id ) ) ) {
			echo '<div class="wrap"><h1>Recipes</h1><p>That recipe is not here. <a href="' . esc_url( admin_url( 'admin.php?page=' . TMC_RECIPE_PAGE ) ) . '">See all recipes</a></p></div>';
			return;
		}
		echo '<div class="wrap"><div id="hsl-recipe-form"><noscript>This screen needs JavaScript.</noscript></div></div>';
		return;
	}
	$drafts = array( 'draft', 'pending', 'future', 'private' );
	$show   = isset( $_GET['show'] ) && in_array( $_GET['show'], array( 'public', 'drafts' ), true ) ? $_GET['show'] : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$q      = new WP_Query( array(
		'post_type'      => 'post',
		'category_name'  => 'recipes',
		'post_status'    => 'public' === $show ? 'publish' : ( $show ? $drafts : array_merge( array( 'publish' ), $drafts ) ),
		'orderby'        => 'title',
		'order'          => 'ASC',
		'posts_per_page' => 50,
		'paged'          => max( 1, absint( $_GET['paged'] ?? 1 ) ), // phpcs:ignore WordPress.Security.NonceVerification
		's'              => isset( $_GET['s'] ) && is_string( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
	) );
	echo '<div class="wrap hsl-recipes"><h1 class="wp-heading-inline">Recipes</h1> <a class="page-title-action" href="' . esc_url( tmc_recipe_edit_url() ) . '">Add a recipe</a>' . ( current_user_can( 'edit_others_posts' ) ? ' <label class="page-title-action hsl-bring">Bring in drafts<input type="file" multiple accept=".json,application/json"></label>' : '' ) . '<hr class="wp-header-end"><p id="hsl-brought" role="status"></p>';
	$tab = fn( $k, $name ) => '<a href="' . esc_url( admin_url( 'admin.php?page=' . TMC_RECIPE_PAGE . ( $k ? '&show=' . $k : '' ) ) ) . '"' . ( $k === $show ? ' aria-current="page"' : '' ) . '>' . $name . '</a>';
	echo '<nav class="hsl-show">' . $tab( '', 'All' ) . $tab( 'public', 'On the site' ) . $tab( 'drafts', 'Drafts' ) . '<span>' . (int) $q->found_posts . ( 1 === (int) $q->found_posts ? ' recipe' : ' recipes' ) . '</span></nav>';
	echo '<form class="hsl-find"><input type="hidden" name="page" value="' . esc_attr( TMC_RECIPE_PAGE ) . '"><input type="hidden" name="show" value="' . esc_attr( $show ) . '"><input type="search" name="s" aria-label="Find a recipe" placeholder="Find a recipe" value="' . esc_attr( $q->get( 's' ) ) . '"> <button class="button">Find</button></form><ul class="hsl-all">';
	foreach ( $q->posts as $p ) {
		$saved = tmc_recipe_saved( $p->ID );
		$may   = current_user_can( 'edit_post', $p->ID );
		$x     = $saved ? tmc_recipe_for_form( $p->ID ) : null;
		$need  = $x ? tmc_recipe_missing( $x ) : array();
		$new   = $saved ? count( array_filter( $saved['ings'], fn( $i ) => ! $i['food'] ) ) : 0;
		$say   = 'publish' === $p->post_status ? '' : '<b class="hsl-draft">' . esc_html( get_post_status_object( $p->post_status )->label ) . '</b> ';
		$say  .= $saved ? esc_html( implode( ', ', array_map( fn( $g ) => TMC_GROUPS[ $g ], $x['groups'] ) ) ) : 'Written as a plain post';
		$say  .= $need ? '<br><span class="hsl-needs">Still needed: ' . esc_html( implode( ', ', $need ) ) . '</span>' : '';
		$say  .= $new && function_exists( 'hslf_find' ) ? '<br><span class="hsl-needs">' . sprintf( '%d %s the planner does not know yet', $new, 1 === $new ? 'food' : 'foods' ) . '</span>' : '';
		$url   = $saved ? tmc_recipe_edit_url( $p->ID ) : get_edit_post_link( $p->ID, 'raw' );
		printf(
			'<li>%s<div><h2>%s</h2><p>%s</p><p class="hsl-do">%s<a href="%s">%s</a></p></div></li>',
			get_the_post_thumbnail( $p, 'medium', array( 'alt' => '' ) ) ?: '<span class="hsl-none">No photo</span>', // phpcs:ignore WordPress.Security.EscapeOutput
			$may ? '<a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $p ) ) . '</a>' : esc_html( get_the_title( $p ) ),
			$say, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
			$may ? '<a href="' . esc_url( $url ) . '">Change</a>' : '',
			esc_url( 'publish' === $p->post_status ? get_permalink( $p ) : get_preview_post_link( $p ) ),
			'publish' === $p->post_status ? 'See it' : 'Preview'
		);
	}
	echo '</ul>' . ( $q->posts ? '' : '<p>No recipes found.</p>' );
	$links = paginate_links( array( 'base' => add_query_arg( 'paged', '%#%' ), 'format' => '', 'current' => max( 1, (int) $q->get( 'paged' ) ), 'total' => $q->max_num_pages ) );
	echo $links ? '<div class="tablenav"><div class="tablenav-pages">' . $links . '</div></div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div>';
}

/** Save from the form. Nothing half-done is ever published. */
add_action( 'wp_ajax_tmc_recipe_save', function () {
	check_ajax_referer( 'tmc_recipe', 'nonce' );
	$in = json_decode( wp_unslash( $_POST['recipe'] ?? '' ), true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- every part is checked below.
	$id = (int) ( $in['id'] ?? 0 );
	$old = $id ? get_post( $id ) : null;
	if ( ! is_array( $in ) || ! current_user_can( 'edit_posts' ) || ( $id && ( ! $old || 'post' !== $old->post_type || ! tmc_recipe_saved( $id ) || ! current_user_can( 'edit_post', $id ) ) ) ) {
		wp_send_json_error( 'You cannot change this recipe.', 403 );
	}
	$live  = $old && in_array( $old->post_status, array( 'publish', 'future', 'private' ), true );
	$go    = ! empty( $in['publish'] ) && current_user_can( 'publish_posts' );
	$photo = (int) ( $in['photo'] ?? 0 );
	$x     = array(
		'title'   => tmc_line( $in['title'] ?? '', 90 ),
		'summary' => tmc_line( $in['summary'] ?? '', 160 ),
		'photo'   => $photo && wp_attachment_is_image( $photo ) ? $photo : 0,
		'alt'     => tmc_line( $in['alt'] ?? '', 200 ),
		'credit'  => tmc_credit_clean( $in['credit'] ?? null ),
		'r'       => tmc_recipe_clean( $in['r'] ?? array() ),
	);
	// New food means the labels may be wrong. They stay only when somebody picked them again after that.
	$had = $id ? tmc_recipe_saved( $id ) : null;
	if ( $had && empty( $in['labels_ok'] ) && array_column( $had['ings'], 'text' ) !== array_column( $x['r']['ings'], 'text' ) ) {
		$x['r']['labels'] = array();
	}
	$need = tmc_recipe_missing( $x );
	if ( $need && ( $go || $live ) ) {
		wp_send_json_error( 'Still needed: ' . implode( ', ', $need ) . '.', 422 );
	}
	if ( '' === $x['title'] || ! $x['r']['ings'] ) {
		wp_send_json_error( 'To save it for later, give it a name and at least one ingredient.', 422 );
	}
	$p = array( 'post_title' => $x['title'], 'post_excerpt' => $x['summary'], 'post_type' => 'post' );
	if ( ! $live ) {
		$p['post_status'] = $go ? 'publish' : 'draft';
	}
	// The details go in first, so the page is whole the moment it is public.
	if ( ! $id ) {
		$id = wp_insert_post( wp_slash( array( 'post_status' => 'draft' ) + $p ), true );
		if ( is_wp_error( $id ) ) {
			wp_send_json_error( 'It did not save. Try again.', 500 );
		}
	}
	$groups = is_array( $in['groups'] ?? null ) ? array_filter( $in['groups'], 'is_string' ) : array();
	tmc_recipe_save( $id, $x['r'], $groups );
	if ( $x['photo'] ) {
		set_post_thumbnail( $id, $x['photo'] );
		if ( current_user_can( 'edit_post', $x['photo'] ) ) {
			update_post_meta( $x['photo'], '_wp_attachment_image_alt', wp_slash( $x['alt'] ) );
			update_post_meta( $x['photo'], TMC_CREDIT, wp_slash( $x['credit'] ) );
		}
	} else {
		delete_post_thumbnail( $id );
	}
	$done = wp_update_post( wp_slash( array( 'ID' => $id ) + $p ), true );
	if ( is_wp_error( $done ) ) {
		wp_send_json_error( 'It did not save. Try again.', 500 );
	}
	wp_send_json_success( tmc_recipe_for_form( $id ) );
} );

/**
 * Bring in recipes written somewhere else, a few at a time. They are always
 * drafts, and one that is already here is never changed.
 */
add_action( 'wp_ajax_tmc_recipe_bring', function () {
	check_ajax_referer( 'tmc_recipe_bring', 'nonce' );
	$list = json_decode( wp_unslash( $_POST['recipes'] ?? '' ), true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- every part is checked below.
	if ( ! current_user_can( 'edit_others_posts' ) || ! is_array( $list ) || count( $list ) > 20 ) {
		wp_send_json_error( 'That did not work.', 403 );
	}
	$say = array( 'new' => 0, 'here' => 0, 'bad' => array() );
	foreach ( $list as $x ) {
		$x     = is_array( $x ) ? $x : array();
		$title = tmc_line( $x['title'] ?? '', 90 );
		$slug  = sanitize_title( tmc_line( $x['slug'] ?? '', 90 ) ?: $title );
		$in    = is_array( $x['r'] ?? null ) ? $x['r'] : array();
		$in   += array( 'by' => 'Anonymous', 'cost' => $x['cost'] ?? 0, 'labels' => array_keys( array_intersect( TMC_LABELS, is_array( $x['labels'] ?? null ) ? array_filter( $x['labels'], 'is_string' ) : array() ) ), 'kind' => $x['family'] ?? '', 'tags' => $x['tags'] ?? array() );
		$r     = tmc_recipe_clean( $in );
		if ( '' === $title || '' === $slug || isset( TMC_GROUPS[ $slug ] ) || ! $r['ings'] || ! $r['steps'] ) {
			$say['bad'][] = $title ? $title : 'One with no name';
			continue;
		}
		if ( get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'draft', 'pending', 'future', 'private', 'trash' ), 'fields' => 'ids', 'numberposts' => 1 ) ) ) {
			++$say['here'];
			continue;
		}
		$id = wp_insert_post( wp_slash( array( 'post_title' => $title, 'post_name' => $slug, 'post_excerpt' => tmc_line( $x['summary'] ?? '', 160 ), 'post_status' => 'draft' ) ), true );
		if ( is_wp_error( $id ) ) {
			$say['bad'][] = $title;
			continue;
		}
		tmc_recipe_save( $id, $r, is_array( $x['groups'] ?? null ) ? array_filter( $x['groups'], 'is_string' ) : array() );
		++$say['new'];
	}
	wp_send_json_success( $say );
} );

/** In the page editor, point to the right place for a recipe's details. */
add_action( 'enqueue_block_editor_assets', function () {
	$p = get_post();
	if ( $p && tmc_recipe_saved( $p->ID ) ) {
		wp_enqueue_script( 'wp-notices' );
		wp_add_inline_script( 'wp-notices', 'wp.data.dispatch("core/notices").createInfoNotice("This is only what shows under the recipe, such as the lesson. The food, steps, and tools are on the Recipes screen.",{isDismissible:false,actions:[{label:"Change the recipe",url:' . wp_json_encode( tmc_recipe_edit_url( $p->ID ) ) . '}]});', 'after' );
	}
} );
