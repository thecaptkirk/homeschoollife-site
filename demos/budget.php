<?php
/** The Budget demo. The amounts add up: $5,200 in, and every dollar has a place. */
defined( 'ABSPATH' ) || exit;
$cat = static fn( $k, $n ) => '<div class="d-line" data-d="' . $k . '"><span>' . $n . '</span><b data-d="' . $k . 'v">$0</b></div>';
$c   = static fn( $k, $n ) => '<div class="d-c" data-d="' . $k . '">' . $n . '</div>';
$bil = static fn( $k, $n, $s, $v ) => '<div class="d-les" data-d="' . $k . '"><span><b>' . $n . '</b><small>' . $s . '</small></span><b>' . $v . '</b><i class="d-ck"></i></div>';
echo $app( 'winter', 'Budget', 'March', // phpcs:ignore
	'<div class="d-card d-bud" data-d="bud"><div class="d-left"><small data-d="top">Left to plan</small><b data-d="left">$5,200</b></div>' . $cat( 'c1', 'Rent' ) . $cat( 'c2', 'Groceries' ) . $cat( 'c3', 'Gas' ) . $cat( 'c4', 'School' ) . $cat( 'c5', 'Savings' ) . $cat( 'c6', 'Everything else' ) . '</div>',
	$pane( 'p-in', '<h4>Money coming in</h4><div class="d-job"><span>Paycheck<small>March 5</small></span><b>$2,600</b></div><div class="d-job"><span>Paycheck<small>March 19</small></span><b>$2,600</b></div><div class="d-job"><span>This month</span><b>$5,200</b></div>', true )
	. $pane( 'p-quick', '<h4>Add spending</h4><div class="d-field d-money"><span data-d="amt">$0</span></div><div class="d-chips">' . $c( 'q1', 'Groceries' ) . $c( 'q2', 'Gas' ) . $c( 'q3', 'School' ) . $c( 'q4', 'Eating out' ) . $c( 'q5', 'Clothes' ) . $c( 'q6', 'Fun' ) . '</div><div class="d-btn" data-d="add">Add it</div>' )
	. $pane( 'p-bills', '<h4>Bills</h4>' . $bil( 'b1', 'Rent', 'Paid March 1', '$1,450' ) . $bil( 'b2', 'Electric', 'Due March 11', '$142' ) . $bil( 'b3', 'Internet', 'Due March 23', '$65' ) . $bil( 'b4', 'Water', 'Due March 27', '$48' ) )
);
$plan = array();
$left = 5200;
foreach ( array( 1450, 850, 240, 300, 1000, 1360 ) as $i => $v ) {
	$left  -= $v;
	$k      = 'c' . ( $i + 1 );
	$plan[] = array( array( 0, 'add', $k, 'is-hot' ), array( 0, 'count', $k . 'v', (string) $v ), array( 60, 'count', 'left', (string) $left ), array( 0, 'cut', $k, 'is-hot' ) );
}
return array(
	'says'  => 'A demo of the budget. Someone plans $5,200 until nothing is left over, adds a grocery trip, and gets a reminder about a bill.',
	'around' => array( array( 'Not tied to your bank', 'It only keeps track' ), array( 'Quick buttons', 'For what you buy most' ), array( 'Bills', 'They’re on the calendar too' ) ),
	'steps' => array(
		'Give Every Dollar a Job' => array( array( 700, 'wait' ), $cam( 'bud', 1.2, 700 ), $plan, array( 0, 'burst', 'left' ), array( 1100, 'wait' ), $cam( '', 1, 900 ) ),
		'Add What You Spend'      => array( array( 0, 'text', 'top', 'Left to spend on groceries' ), array( 0, 'text', 'left', '$850' ), $show( 'p-quick' ), $cam( 'p-quick', 1.28, 700 ), array( 250, 'count', 'amt', '64.20' ), $tap( 'q1', 0 ), array( 250, 'on', 'q1' ), $tap( 'add' ), array( 0, 'off', 'side' ), $cam( '', 1, 0 ), array( 0, 'fly', 'amt', 'c2v' ), array( 0, 'add', 'c2', 'is-hot' ), array( 0, 'count', 'c2v', '785.80' ), array( 700, 'count', 'left', '785.80' ), array( 1100, 'cut', 'c2', 'is-hot' ) ),
		'Remember the Bills'      => array( array( 0, 'on', 'b1' ), $show( 'p-bills' ), array( 2300, 'toast', '', array( 'Electric is due tomorrow', 'Bills' ) ), array( 0, 'toast', '', '' ), $cam( 'p-bills', 1.25, 700 ), $tap( 'b2', 0 ), array( 900, 'on', 'b2' ), $cam( '', 1, 1500 ) ),
	),
);
