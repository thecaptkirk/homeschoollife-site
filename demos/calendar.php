<?php
/** The Calendar demo: March 2027. */
defined( 'ABSPATH' ) || exit;
$who = array( 'mom' => '#12415f', 'dad' => '#1f7683', 'ava' => '#b4492f', 'eli' => '#c98a14' );
$has = array( 2 => array( array( 'ava', 'Library' ) ), 3 => array( array( 'dad', 'Dentist' ) ), 5 => array( array( 'ava', 'Piano' ) ), 8 => array( array( 'mom', 'Co-op' ) ), 11 => array( array( 'ava', 'Science' ) ), 12 => array( array( 'ava', 'Piano' ) ), 13 => array( array( 'dad', 'Park' ) ), 16 => array( array( 'mom', 'Library' ) ), 17 => array( array( 'eli', 'Chess' ) ), 19 => array( array( 'ava', 'Piano' ) ), 22 => array( array( 'mom', 'Co-op' ) ), 25 => array( array( 'eli', 'Museum' ) ), 26 => array( array( 'ava', 'Piano' ) ), 27 => array( array( 'dad', 'Camp' ) ) );
$g   = '';
foreach ( array( 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat' ) as $d ) {
	$g .= '<b class="d-wd">' . $d . '</b>';
}
for ( $i = 0; $i < 35; $i++ ) {
	$n  = 0 === $i ? 28 : ( $i > 31 ? $i - 31 : $i );
	$in = $i >= 1 && $i <= 31;
	$g .= '<div class="d-day2' . ( $in ? '' : ' is-out' ) . ( 10 === $i ? ' is-now' : '' ) . '"' . ( 9 === $i ? ' data-d="d9"' : '' ) . '><b>' . $n . '</b>';
	foreach ( $in ? $has[ $n ] ?? array() : array() as $e ) {
		$g .= '<span class="d-e is-' . $e[0] . '" style="--c:' . $who[ $e[0] ] . '">' . $e[1] . '</span>';
	}
	$g .= $in && 2 === $i % 7 && $i > 7 ? '<span class="d-e is-eli d-in" style="--c:' . $who['eli'] . '">Soccer</span>' : '';
	$g .= '</div>';
}
$c   = static fn( $k, $n ) => '<div class="d-c" data-d="' . $k . '">' . $n . '</div>';
$ag  = static fn( $t, $n, $s, $col, $k = '' ) => '<div class="d-ag d-in"' . ( $k ? ' data-d="' . $k . '"' : '' ) . '><small>' . $t . '</small><i style="--c:' . $col . '"></i><span><b>' . $n . '</b><small>' . $s . '</small></span></div>';
echo $app( 'forest', 'March 2027', '+ Event', // phpcs:ignore
	'<div class="d-card d-cal2"><div class="d-who">' . '<span class="d-c on" data-d="w-all">Everyone</span><span class="d-c" data-d="w-ava">Ava</span><span class="d-c" data-d="w-eli">Eli</span></div><div class="d-grid" data-d="grid">' . $g . '</div></div>',
	$pane( 'p-day0', '<h4>Wed, March 10</h4>' . str_replace( ' d-in', '', $ag( '8:00', 'Breakfast', 'Blueberry Muffins', '#e0a52c' ) . $ag( '12:00', 'Lunch', 'Cheese Quesadillas', '#e0a52c' ) . $ag( '6:00', 'Dinner', 'Ground Beef Tacos', '#e0a52c' ) ), true )
	. $pane( 'p-new', '<h4>New event</h4><div class="d-field" data-d="name"></div><div class="d-lab">Who’s going?</div><div class="d-chips">' . $c( 'n-ava', 'Ava' ) . $c( 'n-eli', 'Eli' ) . '</div><div class="d-lab">When?</div><div class="d-chips"><div class="d-c on">Tuesday</div><div class="d-c on">4:00 PM</div></div><div class="d-lab">Repeat?</div><div class="d-chips">' . $c( 'n-no', 'One time' ) . $c( 'n-week', 'Every week' ) . '</div><div class="d-btn" data-d="save">Save</div>' )
	. $pane( 'p-day', '<h4>Tue, March 9</h4>' . $ag( '9:00', 'School', 'Math, Reading, Science', $who['mom'] ) . $ag( '4:00', 'Soccer', 'Eli, every week', $who['eli'], 'soc' ) . $ag( '6:00', 'Dinner', 'Chicken Enchiladas', '#e0a52c' ) . $ag( 'Bill', 'Water', 'Due today', '#5c7683' ) )
);
return array(
	'says'  => 'A demo of the calendar. Someone adds soccer for Eli every week, looks at one person’s plans, and gets a reminder.',
	'around' => array( array( 'It repeats by itself', 'Every week, or every year' ), array( 'A color for everyone', 'So you know whose it is' ), array( 'No signal?', 'It still opens in the app' ) ),
	'steps' => array(
		'Add It One Time' => array( array( 800, 'wait' ), $tap( 'pill' ), $show( 'p-new' ), $cam( 'p-new', 1.3, 800 ), array( 200, 'type', 'name', 'Soccer' ), $tap( 'n-eli', 0 ), array( 260, 'on', 'n-eli' ), $tap( 'n-week', 0 ), array( 360, 'on', 'n-week' ), $tap( 'save' ), array( 0, 'off', 'side' ), $cam( '', 1, 350 ), array( 2300, 'fill', 'grid', 'save' ) ),
		'See One Person'  => array( array( 0, 'off', '.d-pane' ), array( 0, 'on', 'p-day0' ), array( 0, 'off', 'side' ), $cam( 'grid', 1.12, 600 ), $tap( 'w-ava', 0 ), array( 0, 'off', '.d-who .d-c' ), array( 0, 'on', 'w-ava' ), array( 0, 'add', 'grid', 'only-ava' ), array( 1500, 'wait' ), $tap( 'w-eli', 0 ), array( 0, 'off', '.d-who .d-c' ), array( 0, 'on', 'w-eli' ), array( 0, 'cut', 'grid', 'only-ava' ), array( 1700, 'add', 'grid', 'only-eli' ), $tap( 'w-all', 0 ), array( 0, 'off', '.d-who .d-c' ), array( 0, 'on', 'w-all' ), array( 900, 'cut', 'grid', 'only-eli' ) ),
		'Look at One Day' => array( $cam( '', 1, 500 ), $tap( 'd9' ), array( 0, 'add', 'd9', 'is-pick' ), $show( 'p-day' ), array( 700, 'fill', 'p-day', 'd9' ), $cam( 'p-day', 1.3, 1900 ), array( 0, 'off', 'side' ), $cam( '', 1, 600 ), array( 3400, 'toast', '', array( 'Soccer', 'Today at 4:00 PM. Eli' ) ) ),
	),
);
