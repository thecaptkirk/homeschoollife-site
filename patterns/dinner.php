<?php defined( 'ABSPATH' ) || exit; ?>
<!-- wp:group {"align":"full","className":"tmc-section hsl-plan-more hsl-dinner","layout":{"type":"default"}} -->
<div id="dinner" class="wp-block-group alignfull tmc-section hsl-plan-more hsl-dinner"><!-- wp:heading -->
<h2 class="wp-block-heading">What’s for Dinner?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"tmc-lead"} -->
<p class="tmc-lead">Four ideas, and a new set every day.</p>
<!-- /wp:paragraph -->
<!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"tmc":"dinner"},"className":"hsl-four"} -->
<div class="wp-block-query hsl-four"><!-- wp:post-template -->
<!-- wp:post-featured-image {"isLink":true} /-->
<!-- wp:post-terms {"term":"category","className":"hsl-topic"} /-->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"excerptLength":40} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/recipes/dinner/">See All Dinners</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
