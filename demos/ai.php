<?php
/** The AI demo: four things to ask, and what lands in the planner. Everything here is something the planner's AI connection can really do. */
defined( 'ABSPATH' ) || exit;
$say  = static fn( $k ) => '<div class="d-say" data-d="' . $k . '"></div>';
$back = static fn( $k, $t, $l ) => '<div class="d-back" data-d="' . $k . '"><span class="d-dots"><i></i><i></i><i></i></span><div class="d-re"><p>' . $t . '</p>' . implode( '', array_map( fn( $x ) => '<span class="d-did">' . $x . '</span>', $l ) ) . '</div></div>';
$meal = static fn( $day, $n, $img ) => '<div class="d-row"><b class="d-day">' . $day . '</b><span class="d-dish d-in"><img src="' . $pic( $img ) . '" alt="" width="200" height="200">' . $n . '</span></div>';
$line = static fn( $n, $v, $w ) => '<div class="d-line"><span>' . $n . '<small>' . $w . '</small></span><b class="d-in">' . $v . '</b></div>';
$day  = static fn( $n, $d, $in ) => '<div class="d-cal"><b class="d-day">' . $n . '<small>' . $d . '</small></b><div>' . $in . '</div></div>';
?>
<div class="d-app d-two is-style-hsl-ocean">
<div class="d-card d-chat" data-d="chat"><div class="d-chat-top"><i></i><b>Your AI</b><small>Connected to Homeschool Life</small></div>
	<div class="d-talk"><div class="d-hello">What can I help with?</div><?php
	echo '<div class="d-turn on" data-d="t1">', $say( 's1' ), $back( 'a1', 'Done. Next week’s dinners are planned, and I put what you need on your list.', array( 'Planned 5 dinners', 'Added 14 things to Groceries' ) ), '</div><div class="d-turn" data-d="t2">', $say( 's2' ), $back( 'a2', 'Saved. It’s with your family’s recipes now.', array( 'Saved Grandma’s Banana Bread' ) ), '</div><div class="d-turn" data-d="t3">', $say( 's3' ), $back( 'a3', 'Your budget is filled in. You have $2,500 left to plan.', array( 'Set 4 amounts', 'Added 1 bill' ) ), '</div><div class="d-turn" data-d="t4">', $say( 's4' ), $back( 'a4', 'Both are on the calendar. Eli’s checkup doesn’t run into anything.', array( 'Moved Piano to Thursday', 'Added Dentist, March 16' ) ), '</div>'; // phpcs:ignore ?></div>
	<div class="d-ask"><span data-d="ask" data-ph="Ask for anything"></span><i data-d="send"></i></div>
</div>
<div class="d-side on">
	<div class="d-card d-pane on" data-d="p1"><h4>Food<span class="d-tag">March 15 to 19</span></h4><?php echo $meal( 'Mon', 'Lemon Herb Chicken', 'lemon-herb-chicken-thighs' ), $meal( 'Tue', 'Beef Lo Mein', 'beef-lo-mein' ), $meal( 'Wed', 'Chicken Enchiladas', 'chicken-enchiladas-with-green-sauce' ), $meal( 'Thu', 'Sheet Pan Kielbasa', 'sheet-pan-kielbasa-and-potatoes' ), $meal( 'Fri', 'Flatbread Pizzas', 'margherita-flatbread-pizzas' ); // phpcs:ignore ?></div>
	<div class="d-card d-pane" data-d="p2"><h4>Our recipes</h4><div class="d-in d-name">Grandma’s Banana Bread<small>Only your family sees it</small></div><h5>Ingredients</h5><div class="d-ing d-in"><span>3 bananas</span><span>2 cups flour</span></div><div class="d-ing d-in"><span>1 cup sugar</span><span>2 eggs</span></div><div class="d-ing d-in"><span>1 stick butter</span></div><h5>Steps</h5><div class="d-in d-step">Mash the bananas, and mix in the rest.</div><div class="d-in d-step">Bake at 350° for 1 hour.</div></div>
	<div class="d-card d-pane" data-d="p3"><h4>Budget<span class="d-tag">March</span></h4><div class="d-left"><small>Left to plan</small><b data-d="money">$0</b></div><?php echo $line( 'Money coming in', '$5,200', 'Each month' ), $line( 'Groceries', '$850', 'Everyday' ), $line( 'Gas', '$240', 'Everyday' ), $line( 'Eating out', '$160', 'Everyday' ), $line( 'Rent', '$1,450', 'Bill, due on the 1st' ); // phpcs:ignore ?></div>
	<div class="d-card d-pane" data-d="p4"><h4>Calendar<span class="d-tag">March 15 to 19</span></h4><?php
	echo $day( 'Mon', '15', '<span class="d-ev" style="--c:#1f7683">Co-op, 9:00 AM</span>' ), $day( 'Tue', '16', '<span class="d-ev d-gone" data-d="old" style="--c:#b4492f">Piano, 4:00 PM</span><span class="d-ev d-in" style="--c:#c98a14">Eli, Dentist, 10:00 AM</span>' ), $day( 'Wed', '17', '<span class="d-ev" style="--c:#12415f">Library, 1:00 PM</span>' ), $day( 'Thu', '18', '<span class="d-ev d-in" style="--c:#b4492f">Piano, 4:00 PM</span>' ), $day( 'Fri', '19', '<span class="d-ev" style="--c:#4f8a4b">Park day, 11:00 AM</span>' ); // phpcs:ignore ?></div>
</div></div>
<?php
$ask = static fn( $n, $t, $after = array() ) => array(
	array( 0, 'off', '.d-turn' ), array( 0, 'on', "t$n" ), array( 0, 'off', '.d-pane' ), array( 500, 'on', "p$n" ),
	$cam( 'ask', 1.25, 700 ), array( 250, 'type', 'ask', $t ), $tap( 'send' ), array( 0, 'text', "s$n", $t ), array( 0, 'text', 'ask', '' ), array( 350, 'on', "s$n" ),
	$cam( '', 1, 0 ), array( 0, 'add', "p$n", 'd-busy' ), array( 1300, 'on', "a$n" ), array( 0, 'cut', "p$n", 'd-busy' ), array( 700, 'done', "a$n" ), array( 700, 'fill', "p$n", "a$n" ), $after, $cam( "p$n", 1.22, 2100 ), $cam( '', 1, 1100 ),
);
return array(
	'says'  => 'A demo of asking an AI to fill in the planner. It plans five dinners, saves a recipe, sets up a budget, and updates the calendar.',
	'around' => array( array( 'Undo anything', 'For 30 days' ), array( 'You decide', 'What it sees and changes' ), array( 'Six to pick from', 'Use the AI you like' ) ),
	'steps' => array(
		'Plan Dinners'        => $ask( 1, 'Plan five easy dinners for next week, and put what we need on the list.' ),
		'Save a Recipe'       => $ask( 2, 'Save Grandma’s banana bread. 3 bananas, 2 cups flour, 1 cup sugar, 2 eggs, and a stick of butter. Bake at 350 for an hour.' ),
		'Fill In the Budget'  => $ask( 3, 'We bring in $5,200 a month. Plan $850 for groceries, $240 for gas, and $160 for eating out. Rent is $1,450, due on the 1st.', array( array( 0, 'count', 'money', '2500' ) ) ),
		'Update the Calendar' => $ask( 4, 'Piano moved to Thursday at 4. Eli has the dentist on Tuesday at 10.', array( array( 0, 'on', 'old' ) ) ),
	),
);
