<?php defined( 'ABSPATH' ) || exit; ?>
<!-- wp:html -->
<a class="hsl-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( TMC_URL . 'assets/logo.png' ); ?>" width="1000" height="307" alt="Homeschool Life home"></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"never","className":"hsl-footer-nav","layout":{"type":"flex","justifyContent":"left"}} --><!-- wp:navigation-link {"label":"Life skills","url":"/#skills","kind":"custom"} /--><!-- wp:navigation-link {"label":"Recipes","url":"/recipes/","kind":"custom"} /--><!-- wp:navigation-link {"label":"By age","url":"/#ages","kind":"custom"} /--><!-- wp:navigation-link {"label":"Blog","url":"/blog/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Printables","url":"/printables/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Family planner","url":"/family-planner/","kind":"custom"} /--><?php echo tmc_tips_home() ? '<!-- wp:navigation-link {"label":"Planner tips","url":"/tips/","kind":"custom"} /-->' : ''; ?><!-- wp:navigation-link {"label":"Feedback and help","url":"/family-planner/#feedback","kind":"custom"} /--><!-- wp:navigation-link {"label":"Sign in","url":"/account/","kind":"custom"} /--><!-- /wp:navigation -->
<!-- wp:paragraph {"className":"hsl-fine"} -->
<p class="hsl-fine">Recipes, how-tos, and lessons for real life, taught at home.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hsl-fine"} -->
<p class="hsl-fine">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Homeschool Life<?php echo get_privacy_policy_url() ? ' &nbsp; <a href="' . esc_url( get_privacy_policy_url() ) . '">Privacy policy</a>' : ''; ?></p>
<!-- /wp:paragraph -->
