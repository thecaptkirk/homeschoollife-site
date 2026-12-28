<?php defined( 'ABSPATH' ) || exit; ?>
<!-- wp:html -->
<div class="hsl-foot-brand"><a class="hsl-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( TMC_URL . 'assets/logo.png' ); ?>" width="1000" height="307" alt="Homeschool Life home"></a>
<p class="hsl-fine">Recipes, how-tos, and lessons for real life, taught at home.</p>
<p class="hsl-fine">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Homeschool Life</p></div>
<nav class="hsl-foot-links" aria-label="Learn"><b>Learn</b><a href="/#skills">Life Skills</a><a href="/recipes/">Recipes</a><a href="/#ages">By Age</a><a href="/blog/">Blog</a><a href="/printables/">Printables</a></nav>
<nav class="hsl-foot-links" aria-label="Planner"><b>Planner</b><a href="/family-planner/">Family Planner</a><?php echo tmc_tips_home() ? '<a href="/tips/">Planner Tips</a>' : ''; ?><a href="/account/">Sign In</a></nav>
<nav class="hsl-foot-links" aria-label="Help"><b>Help</b><a href="/family-planner/#feedback">Feedback and Help</a><?php echo get_privacy_policy_url() ? '<a href="' . esc_url( get_privacy_policy_url() ) . '">Privacy Policy</a>' : ''; ?></nav>
<!-- /wp:html -->
