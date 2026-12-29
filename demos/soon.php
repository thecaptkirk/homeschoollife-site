<?php
/** The coming soon page: a phone that moves through the planner's screens. The pictures come from assets/planner, so retake.sh keeps them new. */
defined( 'ABSPATH' ) || exit;
$l = array( 'home' => array( 'Good morning', 'Here’s your day', 'l', 74 ), 'calendar' => array( 'Science', 'Tomorrow at 9:30 AM. Ava', 'r', 22 ), 'food' => array( 'Start Ground Beef Tacos', 'Dinner is at 6:00 PM', 'l', 60 ), 'lists' => array( 'Dad added bread', 'Groceries', 'r', 30 ), 'school' => array( 'Math is done', '117 school days', 'l', 24 ), 'child' => array( '85 points', 'Saving for a sleepover', 'r', 62 ) );
echo '<div class="d-phone">';
foreach ( $l as $n => $x ) {
	echo tmc_planner_fresh( '<img class="' . ( 'home' === $n ? 'on' : '' ) . '" data-d="' . $n . '" src="' . esc_url( TMC_URL . "assets/planner/show-$n-phone.webp" ) . '" alt="" width="780" height="1560">' ); // phpcs:ignore
}
echo '</div>';
$do = array( array( 700, 'wait' ) );
$was = '';
foreach ( $l as $n => $x ) {
	echo '<div class="d-chip is-' . $x[2] . '" data-d="chip-' . $n . '" style="top:' . (int) $x[3] . '%"><b>' . $x[0] . '</b>' . $x[1] . '</div>'; // phpcs:ignore
	if ( $was ) {
		array_push( $do, array( 0, 'off', '.d-chip' ), array( 0, 'cut', '.d-phone img', 'was' ), array( 0, 'add', $was, 'was' ), array( 0, 'off', $was ), array( 620, 'on', $n ) );
	}
	$do[] = array( 2500, 'on', "chip-$n" );
	$was  = $n;
}
return array( 'says' => 'The planner on a phone: Home, the calendar, meals, lists, school, and a child’s own screen.', 'steps' => array( 'Screens' => $do ) );
