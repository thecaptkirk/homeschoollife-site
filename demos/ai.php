<?php
/** The AI demo: five things to ask, and what lands in the planner. Everything here is something the planner's AI connection can really do. */
defined( 'ABSPATH' ) || exit;
$say  = static fn( $k ) => '<div class="d-say" data-d="' . $k . '"></div>';
$back = static fn( $k, $t, $l ) => '<div class="d-back" data-d="' . $k . '"><span class="d-dots"><i></i><i></i><i></i></span><div class="d-re"><p>' . $t . '</p>' . implode( '', array_map( fn( $x ) => '<span class="d-did">' . $x . '</span>', $l ) ) . '</div></div>';
$meal = static fn( $day, $n, $img ) => '<div class="d-row"><b class="d-day">' . $day . '</b><span class="d-dish d-in"><img src="' . $pic( $img ) . '" alt="" width="200" height="200">' . $n . '</span></div>';
$buy  = static fn( $n ) => '<div class="d-need d-in"><i class="d-ck"></i>' . $n . '</div>';
$cmp  = static fn( $n, $size, $l ) => '<div class="d-cmp"><b>' . $n . '<small>' . $size . '</small></b><div>' . implode( '', array_map( fn( $s, $p, $i ) => '<span class="d-in' . ( $i ? '' : ' is-low' ) . '">' . $s . '<b>' . $p . '</b></span>', array_keys( $l ), $l, range( 0, count( $l ) - 1 ) ) ) . '</div></div>';
$line = static fn( $n, $v, $w ) => '<div class="d-line"><span>' . $n . '<small>' . $w . '</small></span><b class="d-in">' . $v . '</b></div>';
$day  = static fn( $n, $d, $in ) => '<div class="d-cal"><b class="d-day">' . $n . '<small>' . $d . '</small></b><div>' . $in . '</div></div>';
?>
<div class="d-app d-two is-style-hsl-ocean">
<div class="d-card d-chat" data-d="chat"><div class="d-chat-top"><i></i><b>Your AI</b><small>Connected to Homeschool Life</small></div>
	<div class="d-talk"><div class="d-hello">What can I help with?</div><?php
	echo '<div class="d-turn on" data-d="t1">', $say( 's1' ), $back( 'a1', 'Pasta night, three ways. They’re in your planner, and what you need is on your list.', array( 'Planned 3 dinners', 'Added 6 things to Groceries' ) ), '</div><div class="d-turn" data-d="t2">', $say( 's2' ), $back( 'a2', 'Saved. It’s with your family’s recipes now.', array( 'Saved Grandma’s Banana Bread' ) ), '</div><div class="d-turn" data-d="t3">', $say( 's3' ), $back( 'a3', 'Your budget is filled in. You have $2,500 left to plan.', array( 'Set 4 amounts', 'Added 1 bill' ) ), '</div><div class="d-turn" data-d="t4">', $say( 's4' ), $back( 'a4', 'Both are on the calendar. Eli’s checkup doesn’t run into anything.', array( 'Moved Piano to Thursday', 'Added Dentist, March 16' ) ), '</div><div class="d-turn" data-d="t5">', $say( 's5' ), $back( 'a5', 'Aldi, for most of it. I used the prices you saved.', array( 'Compared 3 stores' ) ), '</div>'; // phpcs:ignore ?></div>
	<div class="d-ask"><span data-d="ask" data-ph="Ask for anything"></span><i data-d="send"></i></div>
</div>
<div class="d-side on">
	<div class="d-pane d-both on" data-d="p1"><div class="d-card"><h4>Planner<span class="d-tag">March 15 to 19</span></h4><?php echo $meal( 'Mon', 'Baked Ziti', 'baked-ziti' ), $meal( 'Wed', 'Fettuccine Alfredo', 'fettuccine-alfredo' ), $meal( 'Fri', 'Spaghetti with Meat Sauce', 'spaghetti-with-meat-sauce' ); // phpcs:ignore ?></div>
		<div class="d-card"><h4>Groceries</h4><div class="d-two-up"><?php echo $buy( 'Ziti' ), $buy( 'Fettuccine' ), $buy( 'Spaghetti' ), $buy( 'Ground beef' ), $buy( 'Pasta sauce' ), $buy( 'Cream' ); // phpcs:ignore ?></div></div></div>
	<div class="d-card d-pane" data-d="p2"><h4>Our recipes</h4><div class="d-in d-name">Grandma’s Banana Bread<small>Only your family sees it</small></div><h5>Ingredients</h5><div class="d-ing d-in"><span>3 bananas</span><span>2 cups flour</span></div><div class="d-ing d-in"><span>1 cup sugar</span><span>2 eggs</span></div><div class="d-ing d-in"><span>1 stick butter</span></div><h5>Steps</h5><div class="d-in d-step">Mash the bananas, and mix in the rest.</div><div class="d-in d-step">Bake at 350° for 1 hour.</div></div>
	<div class="d-card d-pane" data-d="p3"><h4>Budget<span class="d-tag">March</span></h4><div class="d-left"><small>Left to plan</small><b data-d="money">$0</b></div><?php echo $line( 'Money coming in', '$5,200', 'Each month' ), $line( 'Groceries', '$850', 'Everyday' ), $line( 'Gas', '$240', 'Everyday' ), $line( 'Eating out', '$160', 'Everyday' ), $line( 'Rent', '$1,450', 'Bill, due on the 1st' ); // phpcs:ignore ?></div>
	<div class="d-card d-pane" data-d="p4"><h4>Calendar<span class="d-tag">March 15 to 19</span></h4><?php
	echo $day( 'Mon', '15', '<span class="d-ev" style="--c:#1f7683">Co-op, 9:00 AM</span>' ), $day( 'Tue', '16', '<span class="d-ev d-gone" data-d="old" style="--c:#b4492f">Piano, 4:00 PM</span><span class="d-ev d-in" style="--c:#c98a14">Eli, Dentist, 10:00 AM</span>' ), $day( 'Wed', '17', '<span class="d-ev" style="--c:#12415f">Library, 1:00 PM</span>' ), $day( 'Thu', '18', '<span class="d-ev d-in" style="--c:#b4492f">Piano, 4:00 PM</span>' ), $day( 'Fri', '19', '<span class="d-ev" style="--c:#4f8a4b">Park day, 11:00 AM</span>' ); // phpcs:ignore ?></div>
	<div class="d-card d-pane" data-d="p5"><h4>Where It Costs Less</h4><?php echo $cmp( 'Milk', '1 gallon', array( 'Aldi' => '$2.99', 'Walmart' => '$3.49' ) ), $cmp( 'Eggs', '18 count', array( 'Aldi' => '$3.60', 'Walmart' => '$4.32' ) ), $cmp( 'Flour', '5 pounds', array( 'Sam’s Club' => '$1.80', 'Walmart' => '$2.38' ) ), $cmp( 'Butter', '1 pound', array( 'Aldi' => '$3.79', 'Walmart' => '$4.24' ) ); // phpcs:ignore ?><p class="d-fine">Example prices. It uses the ones you save.</p></div>
</div></div>
<?php
$ask = static fn( $n, $t, $after = array() ) => array(
	array( 0, 'off', '.d-turn' ), array( 0, 'on', "t$n" ), array( 0, 'off', '.d-pane' ), array( 500, 'on', "p$n" ),
	$cam( 'ask', 150 ), array( 250, 'type', 'ask', $t ), $tap( 'send' ), array( 0, 'text', "s$n", $t ), array( 0, 'text', 'ask', '' ), array( 350, 'on', "s$n" ),
	$cam( '', 0 ), array( 0, 'add', "p$n", 'd-busy' ), array( 1300, 'on', "a$n" ), array( 0, 'cut', "p$n", 'd-busy' ), array( 700, 'done', "a$n" ), array( 700, 'fill', "p$n", "a$n" ), $after, array( 2600, 'wait' ),
);
return array(
	'says'  => 'A demo of asking an AI to fill in the planner. It plans three pasta dinners and adds what they need to the grocery list, finds which store costs less, saves a recipe, sets up a budget, and updates the calendar.',
	'steps' => array(
		'Plan Dinners'        => $ask( 1, 'Make me a pasta dinner plan for next week. Add it to my planner and my lists.' ),
		'Compare Stores'      => $ask( 5, 'Which store has better prices for milk, eggs, flour, and butter?' ),
		'Save a Recipe'       => $ask( 2, 'Save Grandma’s banana bread. 3 bananas, 2 cups flour, 1 cup sugar, 2 eggs, and a stick of butter. Bake at 350 for an hour.' ),
		'Fill In the Budget'  => $ask( 3, 'We bring in $5,200 a month. Plan $850 for groceries, $240 for gas, and $160 for eating out. Rent is $1,450, due on the 1st.', array( array( 0, 'count', 'money', '2500' ) ) ),
		'Update the Calendar' => $ask( 4, 'Piano moved to Thursday at 4. Eli has the dentist on Tuesday at 10.', array( array( 0, 'on', 'old' ) ) ),
	),
);
