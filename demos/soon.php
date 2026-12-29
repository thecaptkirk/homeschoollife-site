<?php
/** The coming soon page: a phone that shows the planner's screens, one after another. The pictures come from assets/planner, so retake.sh keeps them new. */
defined( 'ABSPATH' ) || exit;
$l = array( 'home', 'calendar', 'food', 'lists', 'school', 'child' );
echo '<div class="d-phone">';
foreach ( $l as $i => $n ) {
	echo tmc_planner_fresh( '<img class="' . ( $i ? '' : 'on' ) . '" data-d="' . $n . '" src="' . esc_url( TMC_URL . "assets/planner/show-$n-phone.webp" ) . '" alt="" width="780" height="1560"' . ( $i ? ' loading="lazy"' : '' ) . '>' ); // phpcs:ignore
}
echo '</div>';
$do = array( array( 2600, 'wait' ) );
foreach ( array_slice( $l, 1 ) as $n ) {
	$do[] = array( 0, 'off', '.d-phone img' );
	$do[] = array( 2800, 'on', $n );
}
return array( 'says' => 'The planner on a phone: Home, the calendar, meals, lists, school, and a child’s own screen.', 'steps' => array( 'Screens' => $do ) );
