<?php defined( 'ABSPATH' ) || exit; ?>
<!-- wp:group {"align":"full","className":"tmc-section hsl-show","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tmc-section hsl-show"><?php echo implode( "\n", array_map( 'tmc_planner_spot', tmc_planner_spots() ) ); // phpcs:ignore -- escaped in the function. ?></div>
<!-- /wp:group -->
