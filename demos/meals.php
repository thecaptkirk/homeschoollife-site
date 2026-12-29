<?php
/** The Meals demo. Recipes and photos are from this site. Each step is [ milliseconds to wait after, what to do, to what, with what ]. */
defined( 'ABSPATH' ) || exit;
$row = static fn( $k, $day, $n, $dish, $f ) => '<div class="d-row' . ( $dish ? '' : ' is-open' ) . '" data-d="' . $k . '"><b class="d-day">' . $day . '<small>' . $n . '</small></b><span class="d-dish">' . $img( $f ) . $dish . '</span><span class="d-add">+ Add dinner</span></div>';
$rec = static fn( $k, $n, $m, $f ) => '<div class="d-rec" data-d="' . $k . '">' . $img( $f ) . '<span><b>' . $n . '</b><small>' . $m . '</small></span><i class="d-ck"></i></div>';
$buy = static fn( $k, $n ) => '<div class="d-buy" data-d="' . $k . '"><i class="d-plus"></i>' . $n . '</div>';
$got = static fn( $k, $n ) => '<div class="d-got" data-d="' . $k . '"><i class="d-ck"></i><span>' . $n . '</span></div>';
echo $app( 'flowers', 'Food', 'March 8 to 12', // phpcs:ignore
	'<div class="d-card d-week" data-d="week">' . $row( 'mon', 'Mon', '8', 'Spaghetti Carbonara', 'spaghetti-carbonara' ) . $row( 'tue', 'Tue', '9', '', 'chicken-enchiladas-with-green-sauce' ) . $row( 'wed', 'Wed', '10', 'Beef Lo Mein', 'beef-lo-mein' ) . $row( 'thu', 'Thu', '11', '', 'salisbury-steak-with-gravy' ) . $row( 'fri', 'Fri', '12', 'Margherita Flatbread Pizzas', 'margherita-flatbread-pizzas' ) . '</div>',
	$pane( 'p-tonight', '<h4>Tonight</h4><img class="d-big" src="' . $pic( 'spaghetti-carbonara' ) . '" alt="" width="640" height="400"><b>Spaghetti Carbonara</b><small>Mon, 6:00 PM</small>', true )
	. $pane( 'p-pick', '<h4>Add <span data-d="pick-day">Tuesday</span> dinner</h4>' . $rec( 'r1', 'Chicken Enchiladas', 'With green sauce', 'chicken-enchiladas-with-green-sauce' ) . $rec( 'r2', 'Sheet Pan Kielbasa', 'With potatoes', 'sheet-pan-kielbasa-and-potatoes' ) . $rec( 'r3', 'Salisbury Steak', 'With gravy', 'salisbury-steak-with-gravy' ) . $rec( 'r4', 'Lemon Herb Chicken', 'Thighs, in the oven', 'lemon-herb-chicken-thighs' ) )
	. $pane( 'p-need', '<h4>For your meals<span class="d-tag"><span data-d="sent">0</span> added</span></h4>' . $buy( 'b1', '8 tortillas' ) . $buy( 'b2', '2 cups shredded chicken' ) . $buy( 'b3', '1 pound ground beef' ) . $buy( 'b4', '1 onion' ) . $buy( 'b5', '2 cups shredded cheese' ) . $buy( 'b6', '1 pound spaghetti' ) )
	. $pane( 'p-shop', '<h4>Groceries<span class="d-tag"><span data-d="left">6</span> left</span></h4><h5>Vegetables</h5>' . $got( 'g1', '1 onion' ) . '<h5>Meat</h5>' . $got( 'g2', '1 pound ground beef' ) . '<h5>Chicken and turkey</h5>' . $got( 'g3', '2 cups shredded chicken' ) . '<h5>Cheese</h5>' . $got( 'g4', '2 cups shredded cheese' ) )
);
$pick = static fn( $day, $name, $r, $dish ) => array( $tap( $day ), array( 0, 'off', '.d-rec' ), array( 0, 'text', 'pick-day', $name ), $show( 'p-pick' ), $cam( 'p-pick', 1.35, 900 ), $tap( $r ), array( 420, 'on', $r ), array( 0, 'off', 'side' ), $cam( '', 1, 0 ), array( 0, 'fly', $r, $day ), array( 800, 'dish', $day, $dish ) );
$buys = array();
foreach ( range( 1, 6 ) as $n ) {
	$buys[] = $tap( "b$n", 0 );
	$buys[] = array( 0, 'on', "b$n" );
	$buys[] = array( $n < 3 ? 200 : 60, 'text', 'sent', (string) $n );
}
$off = static fn( $g, $n ) => array( $tap( $g, 0 ), array( 0, 'on', $g ), array( 280, 'text', 'left', (string) $n ) );
return array(
	'says'  => 'A demo of the planner. Someone picks dinners for Tuesday and Thursday, the planner lists what to buy, and they check things off at the store.',
	'around' => array( array( 'Hundreds of recipes', 'With photos and steps' ), array( 'Cooking for more?', 'The amounts change too' ), array( 'Use your pantry', 'Cook what you have' ) ),
	'steps' => array(
		'Pick Your Dinners' => array( array( 900, 'wait' ), $pick( 'tue', 'Tuesday', 'r1', 'Chicken Enchiladas' ), $pick( 'thu', 'Thursday', 'r3', 'Salisbury Steak' ), array( 900, 'wait' ) ),
		'See What to Buy'   => array( array( 0, 'text', 'title', 'Lists' ), $show( 'p-need' ), $cam( 'p-need', 1.3, 900 ), $buys, $cam( '', 1, 1300 ) ),
		'Check It Off'      => array( $show( 'p-shop' ), $cam( 'p-shop', 1.3, 900 ), $off( 'g1', 5 ), $off( 'g2', 4 ), $off( 'g3', 3 ), $off( 'g4', 2 ), array( 300, 'wait' ), array( 0, 'off', 'side' ), $cam( '', 1, 900 ), array( 3400, 'toast', '', array( 'Start Chicken Enchiladas', 'Dinner is at 6:00 PM' ) ) ),
	),
);
