<?php
/** The Lists demo: one list, two people. */
defined( 'ABSPATH' ) || exit;
$got = static fn( $k, $n, $in = '' ) => '<div class="d-got' . $in . '" data-d="' . $k . '"><i class="d-ck"></i><span>' . $n . '</span></div>';
$sec = static fn( $n, $l ) => '<h5>' . $n . '</h5>' . $l;
$do  = static fn( $k, $n, $s ) => '<div class="d-got" data-d="' . $k . '"><i class="d-ck"></i><span>' . $n . '</span><small>' . $s . '</small></div>';
$ph  = static fn( $k, $n ) => '<div class="d-got" data-d="' . $k . '"><i class="d-ck"></i><span>' . $n . '</span></div>';
echo $app( 'lake', 'Lists', '<span data-d="left">0</span> left', // phpcs:ignore
	'<div class="d-card d-list" data-d="list"><div class="d-ask"><span data-d="ask" data-ph="Add to Groceries"></span><i data-d="send"></i></div><div class="d-secs">' . $sec( 'Fruit', $got( 'l1', 'Bananas', ' d-in' ) . $got( 'l2', 'Apples', ' d-in' ) ) . $sec( 'Milk, eggs, and butter', $got( 'l3', 'Milk', ' d-in' ) . $got( 'l4', 'Eggs', ' d-in' ) ) . $sec( 'Bread and bakery', $got( 'l5', 'Bread', ' d-in' ) ) . '</div></div>',
	$pane( 'p-more', '<h4>Your lists</h4><div class="d-job"><span>Groceries<small>Family</small></span></div><div class="d-job"><span>Camping trip<small>Family</small></span><b class="d-tag">12</b></div><div class="d-job"><span>Garden<small>Mom</small></span><b class="d-tag">4</b></div><div class="d-job"><span>Goals for the year<small>Family</small></span><b class="d-tag">3</b></div>', true )
	. $pane( 'p-dad', '<div class="d-hand"><h4>Dad’s phone</h4>' . $ph( 'x1', 'Bananas' ) . $ph( 'x2', 'Apples' ) . $ph( 'x3', 'Milk' ) . $ph( 'x4', 'Eggs' ) . $ph( 'x5', 'Bread' ) . '</div>' )
	. $pane( 'p-todo', '<h4>To-dos</h4><div class="d-chips"><div class="d-c on" data-d="t-mom">Mom</div><div class="d-c" data-d="t-ava">Ava</div></div><div class="d-swap"><div class="on" data-d="mom-l">' . $do( 'm1', 'Call the co-op', 'Today' ) . $do( 'm2', 'Order math books', 'This week' ) . $do( 'm3', 'Return library books', 'This week' ) . '</div><div data-d="ava-l">' . $do( 'a1', 'Pack for piano', 'Today' ) . $do( 'a2', 'Feed the fish', 'Today' ) . $do( 'a3', 'Finish the volcano', 'This week' ) . '</div></div>' )
);
$both = static fn( $a, $b, $n ) => array( $tap( $a, 0 ), array( 0, 'on', $a ), array( 0, 'add', $b, 'ok' ), array( 380, 'text', 'left', (string) $n ) );
return array(
	'says'  => 'A demo of lists. Groceries typed in one line sort themselves, Dad checks things off on his phone and the list at home changes too, and each person has their own to-dos.',
	'around' => array( array( 'It sorts itself', 'By part of the store' ), array( 'Two can shop', 'On the same list' ), array( 'Make any list', 'Packing, projects, goals' ) ),
	'steps' => array(
		'Add a Few at Once' => array( array( 600, 'wait' ), $cam( 'ask', 1.35, 700 ), array( 250, 'type', 'ask', 'bananas, milk, bread, eggs, apples' ), $tap( 'send', 0 ), array( 0, 'text', 'ask', '' ), $cam( '', 1, 200 ), array( 500, 'fill', 'list', 'send' ), array( 1900, 'count', 'left', '5' ) ),
		'Shop Together'     => array( $show( 'p-dad' ), $cam( 'p-dad', 1.1, 700 ), $both( 'x1', 'l1', 4 ), $both( 'x2', 'l2', 3 ), $both( 'x3', 'l3', 2 ), $both( 'x4', 'l4', 1 ), $both( 'x5', 'l5', 0 ), array( 0, 'burst', 'x5' ), array( 1100, 'burst', 'l5' ), array( 0, 'off', 'side' ), $cam( '', 1, 1300 ) ),
		'Give Everyone One' => array( $show( 'p-todo' ), $cam( 'p-todo', 1.3, 1000 ), $tap( 'm1', 0 ), array( 600, 'on', 'm1' ), $tap( 't-ava', 0 ), array( 0, 'off', 't-mom' ), array( 0, 'on', 't-ava' ), array( 0, 'off', 'mom-l' ), array( 700, 'on', 'ava-l' ), $tap( 'a1', 0 ), array( 300, 'on', 'a1' ), $tap( 'a2', 0 ), array( 900, 'on', 'a2' ), $cam( '', 1, 1800 ) ),
	),
);
