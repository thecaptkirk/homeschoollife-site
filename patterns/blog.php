<?php defined( 'ABSPATH' ) || exit; ?>
<!-- wp:group {"align":"full","className":"tmc-section hsl-plan-more is-white","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tmc-section hsl-plan-more is-white" id="blog"><!-- wp:heading -->
<h2 class="wp-block-heading">New on the Site</h2>
<!-- /wp:heading -->

<!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hsl-four"} -->
<div class="wp-block-query hsl-four"><!-- wp:post-template -->
<!-- wp:post-featured-image {"isLink":true} /-->
<!-- wp:post-terms {"term":"category","className":"hsl-topic"} /-->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"excerptLength":40} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
