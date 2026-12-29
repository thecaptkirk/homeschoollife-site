<?php
/** The Meals demo. Recipes, photos, and minutes are from this site. */
defined( 'ABSPATH' ) || exit;
$row = static fn( $k, $day, $n, $dish, $img ) => '<div class="d-row' . ( $dish ? '' : ' is-open' ) . '" data-d="' . $k . '"><b class="d-day">' . $day . '<small>' . $n . '</small></b><span class="d-dish"><img src="' . $pic( $img ) . '" alt="" width="200" height="200">' . $dish . '</span><span class="d-add">+ Add dinner</span></div>';
$rec = static fn( $k, $n, $m, $img ) => '<div class="d-rec" data-d="' . $k . '"><img src="' . $pic( $img ) . '" alt="" width="200" height="200"><span><b>' . $n . '</b><small>' . $m . '</small></span><i class="d-ck"></i></div>';
$buy = static fn( $k, $n ) => '<div class="d-buy" data-d="' . $k . '"><i class="d-plus"></i>' . $n . '</div>';
$got = static fn( $k, $n ) => '<div class="d-got" data-d="' . $k . '"><i class="d-ck"></i><span>' . $n . '</span></div>';
?>
<div class="d-app is-style-hsl-flowers"><div class="d-top"><b data-d="title">Food</b><span class="d-pill">March 8 to 12</span></div>
<div class="d-cols">
	<div class="d-card d-week"><?php
	echo $row( 'mon', 'Mon', '8', 'Spaghetti Carbonara', 'spaghetti-carbonara' ), $row( 'tue', 'Tue', '9', '', 'chicken-enchiladas-with-green-sauce' ), $row( 'wed', 'Wed', '10', 'Beef Lo Mein', 'beef-lo-mein' ), $row( 'thu', 'Thu', '11', '', 'salisbury-steak-with-gravy' ), $row( 'fri', 'Fri', '12', 'Margherita Flatbread Pizzas', 'margherita-flatbread-pizzas' ); // phpcs:ignore ?></div>
	<div class="d-side" data-d="side">
		<div class="d-card d-pane on" data-d="p-tonight"><h4>Tonight</h4><img class="d-big" src="<?php echo $pic( 'spaghetti-carbonara' ); // phpcs:ignore ?>" alt="" width="640" height="400"><b>Spaghetti Carbonara</b><small>Mon, 6:00 PM</small></div>
		<div class="d-card d-pane" data-d="p-pick"><h4>Add <span data-d="pick-day">Tuesday</span> dinner</h4><?php
		echo $rec( 'r1', 'Chicken Enchiladas', 'With green sauce', 'chicken-enchiladas-with-green-sauce' ), $rec( 'r2', 'Sheet Pan Kielbasa', 'With potatoes', 'sheet-pan-kielbasa-and-potatoes' ), $rec( 'r3', 'Salisbury Steak', 'With gravy', 'salisbury-steak-with-gravy' ), $rec( 'r4', 'Lemon Herb Chicken', 'Thighs, in the oven', 'lemon-herb-chicken-thighs' ); // phpcs:ignore ?></div>
		<div class="d-card d-pane" data-d="p-need"><h4>For your meals<span class="d-tag">7 days</span></h4><?php
		echo $buy( 'b1', '8 tortillas' ), $buy( 'b2', '2 cups shredded chicken' ), $buy( 'b3', '1 pound ground beef' ), $buy( 'b4', '1 onion' ), $buy( 'b5', '2 cups shredded cheese' ), $buy( 'b6', '1 pound spaghetti' ); // phpcs:ignore ?></div>
		<div class="d-card d-pane" data-d="p-shop"><h4>Groceries<span class="d-tag" data-d="left">6 left</span></h4><h5>Vegetables</h5><?php echo $got( 'g1', '1 onion' ); // phpcs:ignore ?><h5>Meat</h5><?php echo $got( 'g2', '2 cups shredded chicken' ), $got( 'g3', '1 pound ground beef' ); // phpcs:ignore ?><h5>Cheese</h5><?php echo $got( 'g4', '2 cups shredded cheese' ); // phpcs:ignore ?></div>
	</div>
</div></div>
<?php
// Each step is [ milliseconds to wait after, what to do, to what, with what ].
$pane = static fn( $p ) => array( array( 0, 'off', '.d-pane' ), array( 0, 'on', $p ), array( 700, 'on', 'side' ) );
$buys = array();
foreach ( range( 1, 6 ) as $n ) {
	$buys[] = array( $n < 3 ? 380 : 240, 'tap', "b$n" );
	$buys[] = array( 60, 'on', "b$n" );
}
return array(
	'says'  => 'A demo of the planner. Someone picks dinners for Tuesday and Thursday, the planner lists what to buy, and they check things off at the store.',
	'steps' => array(
		'Pick Your Dinners' => array_merge(
			array( array( 900, 'wait' ), array( 300, 'tap', 'tue' ), array( 0, 'text', 'pick-day', 'Tuesday' ) ), $pane( 'p-pick' ),
			array( array( 250, 'tap', 'r1' ), array( 550, 'on', 'r1' ), array( 0, 'off', 'side' ), array( 0, 'dish', 'tue', 'Chicken Enchiladas' ), array( 900, 'wait' ), array( 300, 'tap', 'thu' ), array( 0, 'off', 'r1' ), array( 0, 'text', 'pick-day', 'Thursday' ) ), $pane( 'p-pick' ),
			array( array( 250, 'tap', 'r3' ), array( 550, 'on', 'r3' ), array( 0, 'off', 'side' ), array( 1500, 'dish', 'thu', 'Salisbury Steak' ) ) ),
		'See What to Buy'   => array_merge( array( array( 0, 'text', 'title', 'Lists' ) ), $pane( 'p-need' ), array( array( 700, 'wait' ) ), $buys, array( array( 1100, 'wait' ) ) ),
		'Check It Off'      => array_merge( $pane( 'p-shop' ), array( array( 600, 'wait' ), array( 100, 'tap', 'g1' ), array( 0, 'on', 'g1' ), array( 450, 'text', 'left', '5 left' ), array( 100, 'tap', 'g2' ), array( 0, 'on', 'g2' ), array( 450, 'text', 'left', '4 left' ), array( 100, 'tap', 'g3' ), array( 0, 'on', 'g3' ), array( 2600, 'text', 'left', '3 left' ) ) ),
	),
);
