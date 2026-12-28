<?php
/**
 * Our header and footer on every page, whatever theme is active, plus a "Full
 * page" template with no theme title for pages made of our sections.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Show patterns/header.php or patterns/footer.php in place of the theme's.
 *
 * @param string|null $html  Ready-made output, or null.
 * @param array       $block The block about to render.
 * @return string|null
 */
function tmc_swap_part( $html, $block ) {
	if ( 'core/template-part' !== ( $block['blockName'] ?? '' ) ) {
		return $html;
	}
	$slug = $block['attrs']['slug'] ?? '';
	if ( ! in_array( $slug, array( 'header', 'footer' ), true ) ) {
		return $html;
	}
	ob_start();
	include TMC_PATH . 'patterns/' . $slug . '.php';
	return sprintf( '<%1$s class="hsl-%1$s"><div class="hsl-bar">%2$s</div></%1$s>', $slug, do_blocks( (string) ob_get_clean() ) );
}
add_filter( 'pre_render_block', 'tmc_swap_part', 10, 2 );

/**
 * Our page layouts: ours win over the theme's, so a new post or recipe looks
 * right without any setup.
 *
 * @return array<string, array{0:string, 1:string}> Title and block markup by slug.
 */
function tmc_templates() {
	return array(
		'full-page' => array( 'Full page', '<!-- wp:template-part {"slug":"header","tagName":"header"} /--><!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} --><main class="wp-block-group"><!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /--></main><!-- /wp:group --><!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' ),
		'hsl-post' => array( 'Blog post', '<!-- wp:template-part {"slug":"header","tagName":"header"} /--><!-- wp:group {"tagName":"main","className":"hsl-article","layout":{"type":"constrained"}} --><main class="wp-block-group hsl-article"><!-- wp:group {"align":"full","className":"tmc-section hsl-own-photo hsl-post-head","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-own-photo hsl-post-head"><!-- wp:group {"align":"full","className":"hsl-post-words","layout":{"type":"default"}} --><div class="wp-block-group alignfull hsl-post-words"><!-- wp:post-terms {"term":"category","className":"hsl-topic"} /--><!-- wp:post-title {"level":1} /--><!-- wp:post-excerpt {"excerptLength":60,"className":"tmc-lead"} /--></div><!-- /wp:group --><!-- wp:post-featured-image /--></div><!-- /wp:group --><!-- wp:post-content {"align":"full","layout":{"type":"constrained","contentSize":"720px"}} /--><!-- wp:group {"align":"full","className":"tmc-section hsl-more","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-more"><!-- wp:heading --><h2 class="wp-block-heading">More to Teach</h2><!-- /wp:heading --><!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hsl-cards hsl-skip-current"} --><div class="wp-block-query hsl-cards hsl-skip-current"><!-- wp:post-template --><!-- wp:post-featured-image {"isLink":true} /--><!-- wp:post-terms {"term":"category","className":"hsl-topic"} /--><!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt {"excerptLength":40} /--><!-- /wp:post-template --></div><!-- /wp:query --></div><!-- /wp:group --></main><!-- /wp:group --><!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' ),
		'hsl-recipe' => array( 'Recipe', '<!-- wp:template-part {"slug":"header","tagName":"header"} /--><!-- wp:group {"tagName":"main","className":"hsl-article is-recipe","layout":{"type":"constrained"}} --><main class="wp-block-group hsl-article is-recipe"><!-- wp:group {"align":"full","className":"tmc-section hsl-recipe-head","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-recipe-head"><!-- wp:post-title {"level":1} /--></div><!-- /wp:group --><!-- wp:post-content {"align":"full","layout":{"type":"constrained","contentSize":"720px"}} /--><!-- wp:group {"align":"full","className":"tmc-section hsl-more","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-more"><!-- wp:heading --><h2 class="wp-block-heading">More to Teach</h2><!-- /wp:heading --><!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hsl-cards hsl-skip-current"} --><div class="wp-block-query hsl-cards hsl-skip-current"><!-- wp:post-template --><!-- wp:post-featured-image {"isLink":true} /--><!-- wp:post-terms {"term":"category","className":"hsl-topic"} /--><!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt {"excerptLength":40} /--><!-- /wp:post-template --></div><!-- /wp:query --></div><!-- /wp:group --></main><!-- /wp:group --><!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' ),
		'hsl-recipe-page' => array( 'Recipe page', '<!-- wp:template-part {"slug":"header","tagName":"header"} /--><!-- wp:group {"tagName":"main","className":"hsl-article is-recipe is-new","layout":{"type":"constrained"}} --><main class="wp-block-group hsl-article is-recipe is-new"><!-- wp:post-content {"align":"full","layout":{"type":"constrained","contentSize":"720px"}} /--><!-- wp:group {"align":"full","className":"tmc-section hsl-more","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-more"><!-- wp:heading --><h2 class="wp-block-heading">More Like This</h2><!-- /wp:heading --><!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hsl-cards hsl-skip-current"} --><div class="wp-block-query hsl-cards hsl-skip-current"><!-- wp:post-template --><!-- wp:post-featured-image {"isLink":true} /--><!-- wp:post-terms {"term":"category","className":"hsl-topic"} /--><!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt {"excerptLength":40} /--><!-- /wp:post-template --></div><!-- /wp:query --></div><!-- /wp:group --></main><!-- /wp:group --><!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' ),
		'hsl-recipes' => array( 'Recipe list', '<!-- wp:template-part {"slug":"header","tagName":"header"} /--><!-- wp:group {"tagName":"main","className":"hsl-list","layout":{"type":"constrained"}} --><main class="wp-block-group hsl-list"><!-- wp:group {"align":"full","className":"tmc-section hsl-photo hsl-page-top has-finder is-style-hsl-berries","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-photo hsl-page-top has-finder is-style-hsl-berries"><!-- wp:query-title {"type":"archive","showPrefix":false} /--><!-- wp:term-description {"className":"tmc-lead"} /--></div><!-- /wp:group --><!-- wp:group {"align":"full","className":"tmc-section hsl-list-body","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-list-body"><!-- wp:tmc/recipe-finder /--><!-- wp:group {"className":"hsl-found","layout":{"type":"default"}} --><div class="wp-block-group hsl-found"><!-- wp:query {"query":{"perPage":12,"inherit":true},"className":"hsl-cards"} --><div class="wp-block-query hsl-cards"><!-- wp:post-template --><!-- wp:post-featured-image {"isLink":true} /--><!-- wp:post-terms {"term":"category","className":"hsl-topic"} /--><!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt {"excerptLength":40} /--><!-- /wp:post-template --><!-- wp:query-pagination --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination --><!-- wp:query-no-results --><!-- wp:paragraph --><p>No recipes match that. Try fewer filters.</p><!-- /wp:paragraph --><!-- /wp:query-no-results --></div><!-- /wp:query --></div><!-- /wp:group --></div><!-- /wp:group --></main><!-- /wp:group --><!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' ),
		'hsl-list' => array( 'Blog list', '<!-- wp:template-part {"slug":"header","tagName":"header"} /--><!-- wp:group {"tagName":"main","className":"hsl-list","layout":{"type":"constrained"}} --><main class="wp-block-group hsl-list"><!-- wp:group {"align":"full","className":"tmc-section hsl-photo hsl-page-top is-style-hsl-valley","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-photo hsl-page-top is-style-hsl-valley"><!-- wp:query-title {"type":"archive","showPrefix":false} /--><!-- wp:term-description {"className":"tmc-lead"} /--></div><!-- /wp:group --><!-- wp:group {"align":"full","className":"tmc-section hsl-list-body","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-list-body"><!-- wp:query {"query":{"perPage":12,"inherit":true},"className":"hsl-cards"} --><div class="wp-block-query hsl-cards"><!-- wp:post-template --><!-- wp:post-featured-image {"isLink":true} /--><!-- wp:post-terms {"term":"category","className":"hsl-topic"} /--><!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt {"excerptLength":40} /--><!-- /wp:post-template --><!-- wp:query-pagination --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination --><!-- wp:query-no-results --><!-- wp:paragraph --><p>Nothing here yet. Check back soon.</p><!-- /wp:paragraph --><!-- /wp:query-no-results --></div><!-- /wp:query --></div><!-- /wp:group --></main><!-- /wp:group --><!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' ),
		'hsl-blog' => array( 'Blog page', '<!-- wp:template-part {"slug":"header","tagName":"header"} /--><!-- wp:group {"tagName":"main","className":"hsl-list hsl-blog","layout":{"type":"constrained"}} --><main class="wp-block-group hsl-list hsl-blog"><!-- wp:group {"align":"full","className":"tmc-section hsl-photo hsl-page-top is-style-hsl-woods","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-photo hsl-page-top is-style-hsl-woods"><!-- wp:heading {"level":1} --><h1 class="wp-block-heading">The Blog</h1><!-- /wp:heading --><!-- wp:paragraph {"className":"tmc-lead"} --><p class="tmc-lead">How-tos and weekend projects that get children ready for real life.</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:group {"align":"full","className":"tmc-section hsl-list-body","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-list-body"><!-- wp:query {"query":{"perPage":12,"inherit":true},"className":"hsl-cards"} --><div class="wp-block-query hsl-cards"><!-- wp:post-template --><!-- wp:post-featured-image {"isLink":true} /--><!-- wp:post-terms {"term":"category","className":"hsl-topic"} /--><!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt {"excerptLength":40} /--><!-- /wp:post-template --><!-- wp:query-pagination --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination --><!-- wp:query-no-results --><!-- wp:paragraph --><p>Nothing here yet. Check back soon.</p><!-- /wp:paragraph --><!-- /wp:query-no-results --></div><!-- /wp:query --></div><!-- /wp:group --><!-- wp:group {"align":"full","className":"tmc-section hsl-more","layout":{"type":"default"}} --><div class="wp-block-group alignfull tmc-section hsl-more"><!-- wp:heading --><h2 class="wp-block-heading">Looking for Recipes?</h2><!-- /wp:heading --><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hsl-cards"} --><div class="wp-block-query hsl-cards"><!-- wp:post-template --><!-- wp:post-featured-image {"isLink":true} /--><!-- wp:post-terms {"term":"category","className":"hsl-topic"} /--><!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt {"excerptLength":40} /--><!-- /wp:post-template --></div><!-- /wp:query --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/recipes/">See All Recipes</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group --></main><!-- /wp:group --><!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' ),
	);
}

/**
 * A post's own photo, small and blurred, to sit behind its title.
 *
 * @param int $id The post.
 * @return string
 */
function tmc_own_photo( $id ) {
	return '<div class="hsl-own" aria-hidden="true">' . preg_replace( '/ alt="[^"]*"/', ' alt=""', get_the_post_thumbnail( $id, 'medium', array( 'loading' => 'eager' ) ) ) . '</div>';
}
add_filter( 'render_block_core/group', function ( $html, $block ) {
	return str_contains( $block['attrs']['className'] ?? '', 'hsl-own-photo' ) ? preg_replace( '/>/', '>' . str_replace( '$', '\\$', tmc_own_photo( get_queried_object_id() ) ), $html, 1 ) : $html;
}, 10, 2 );

/**
 * Register them.
 */
function tmc_register_templates() {
	if ( ! function_exists( 'register_block_template' ) ) {
		return;
	}
	foreach ( tmc_templates() as $slug => $t ) {
		$args = array( 'title' => $t[0], 'content' => $t[1] );
		if ( 'full-page' === $slug ) {
			$args['post_types'] = array( 'page' );
		}
		register_block_template( TMC_SLUG . '//' . $slug, $args );
	}
}
add_action( 'init', 'tmc_register_templates' );

/**
 * Put our layout first in line for posts, recipes, the blog, and categories.
 */
add_filter( 'single_template_hierarchy', function ( $t ) {
	if ( is_singular( 'post' ) ) {
		array_unshift( $t, tmc_recipe_saved( get_queried_object_id() ) ? 'hsl-recipe-page' : ( has_category( 'recipes' ) ? 'hsl-recipe' : 'hsl-post' ) );
	}
	return $t;
} );
add_filter( 'home_template_hierarchy', function ( $t ) {
	return array_merge( array( 'hsl-blog' ), $t );
} );
foreach ( array( 'category', 'tag', 'date', 'archive' ) as $tmc_type ) {
	add_filter( $tmc_type . '_template_hierarchy', function ( $t ) {
		return array_merge( array( 'hsl-list' ), $t );
	} );
}
unset( $tmc_type );

/**
 * [tm_form ask="..."] puts our own question over the message box.
 */
add_filter( 'do_shortcode_tag', function ( $html, $tag, $atts ) {
	return 'tm_form' === $tag && ! empty( $atts['ask'] ) ? str_replace( '>How can we help?<', '>' . esc_html( $atts['ask'] ) . '<', $html ) : $html;
}, 10, 3 );

/**
 * "More to teach" never lists the post being read, and shows three.
 */
add_filter( 'query_loop_block_query_vars', function ( $q ) {
	if ( is_singular( 'post' ) ) {
		$q['post__not_in']   = array( get_queried_object_id() );
		$q['posts_per_page'] = 3;
	}
	return $q;
} );

/**
 * Topic lists show 24 at a time: rows of three always fill, and a visitor sees
 * most of a topic without turning a page.
 */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && ! $q->is_feed() && ( $q->is_home() || $q->is_archive() ) ) {
		$q->set( 'posts_per_page', 24 );
	}
} );

/**
 * Post addresses start with their topic (/recipes/pancakes/), so WordPress
 * reads /recipes/page/2/ as a post named "page". Send it to page 2 of the
 * topic, and /recipes/feed/ to the topic's feed.
 */
add_filter( 'request', function ( $q ) {
	if ( empty( $q['category_name'] ) || empty( $q['name'] ) ) {
		return $q;
	}
	$n = (int) trim( $q['page'] ?? '', '/' );
	if ( 'page' === $q['name'] && $n ) {
		$q['paged'] = $n;
	} elseif ( 'feed' === $q['name'] && ! $n ) {
		$q['feed'] = 'feed';
	} else {
		return $q;
	}
	unset( $q['name'], $q['page'] );
	return $q;
} );

/**
 * Recipes have a page of their own, so the blog leaves them out. The row under
 * it shows the newest three.
 */
add_action( 'pre_get_posts', function ( $q ) {
	$recipes = ! is_admin() && $q->is_main_query() && $q->is_home() && ! $q->is_feed() ? get_category_by_slug( 'recipes' ) : null;
	if ( $recipes ) {
		$q->set( 'cat', '-' . $recipes->term_id );
	}
} );
add_filter( 'query_loop_block_query_vars', function ( $q ) {
	$recipes = is_home() ? get_category_by_slug( 'recipes' ) : null;
	if ( $recipes ) {
		$q['cat']            = $recipes->term_id;
		$q['posts_per_page'] = 3;
	}
	return $q;
} );
