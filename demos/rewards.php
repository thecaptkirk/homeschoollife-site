<?php
/** The Jobs and Rewards demo: the child's screen on the left, the adult's on the right. */
defined( 'ABSPATH' ) || exit;
$job  = static fn( $k, $n, $p ) => '<div class="d-job d-jb" data-d="' . $k . '"><span><b>' . $n . '</b><small data-d="' . $k . 's">' . $p . ' points</small></span><i class="d-ck"></i></div>';
$shop = static fn( $k, $n, $p ) => '<div class="d-job" data-d="' . $k . '"><span>' . $n . '<small>' . $p . ' points</small></span><b class="d-tag" data-d="' . $k . 't">Get it</b></div>';
echo $app( 'woods', 'Hi, Ava!', '<span data-d="to-go">2</span> to go', // phpcs:ignore
	'<div class="d-card d-child" data-d="child"><div class="d-pts"><i class="d-star" data-d="star"></i><b data-d="pts">85</b><span>points</span></div><div class="d-save"><small>Saving for</small><b>Ice cream trip</b><i class="d-bar"><i data-d="bar" style="--w:85%"></i></i></div>' . $job( 'j0', 'Empty the dishwasher', 10 ) . $job( 'j1', 'Practice piano', 15 ) . $job( 'j2', 'Walk the dog', 10 ) . '</div>',
	$pane( 'p-wait', '<h4>Waiting for you<span class="d-tag" data-d="wait-n">0</span></h4><p class="d-none">Nothing right now.</p><div class="d-job d-ok" data-d="ok-row">' . $face( 'Ava', '#b4492f' ) . '<span>Practice piano<small>15 points</small></span><i class="d-star" data-d="ok-star"></i></div><div class="d-btn" data-d="yes">Yes, it’s done</div>', true )
	. $pane( 'p-shop', '<h4>Shop</h4>' . $shop( 'r1', 'Pick the movie', 40 ) . $shop( 'r2', 'Ice cream trip', 100 ) . $shop( 'r3', 'Friend sleepover', 150 ) . $shop( 'r4', 'Stay up 30 minutes', 30 ) )
);
return array(
	'says'  => 'A demo of jobs and rewards. Ava checks off piano practice, an adult says yes, the points go up, and Ava trades them for an ice cream trip.',
	'around' => array( array( 'You pick the prizes', 'Big ones and small ones' ), array( 'Bonus points', 'For being kind' ), array( 'An adult code', 'Keeps them on their screen' ) ),
	'steps' => array(
		'Finish a Job'       => array( array( 0, 'on', 'j0' ), array( 0, 'text', 'j0s', 'Done!' ), array( 700, 'wait' ), $cam( 'child', 1.22, 700 ), $tap( 'j1', 0 ), array( 0, 'on', 'j1' ), array( 0, 'text', 'j1s', 'Waiting for an adult' ), array( 900, 'text', 'to-go', '1' ), $cam( '', 1, 1300 ) ),
		'An Adult Says Yes'  => array( array( 0, 'text', 'wait-n', '1' ), array( 0, 'add', 'p-wait', 'has' ), $show( 'p-wait' ), $cam( 'p-wait', 1.25, 900 ), $tap( 'yes' ), array( 0, 'off', 'side' ), $cam( '', 1, 0 ), array( 0, 'fly', 'ok-star', 'star' ), array( 0, 'burst', 'star' ), array( 0, 'text', 'j1s', 'Done!' ), array( 0, 'text', 'wait-n', '0' ), array( 0, 'cut', 'p-wait', 'has' ), array( 0, 'css', 'bar', '--w:100%' ), array( 1700, 'count', 'pts', '100' ) ),
		'Trade for a Reward' => array( $show( 'p-shop' ), $cam( 'p-shop', 1.25, 900 ), $tap( 'r2' ), array( 0, 'text', 'r2t', 'Yours!' ), array( 0, 'on', 'r2' ), array( 0, 'burst', 'r2' ), array( 700, 'wait' ), array( 0, 'off', 'side' ), $cam( '', 1, 500 ), array( 0, 'css', 'bar', '--w:0%' ), array( 2500, 'count', 'pts', '0' ) ),
	),
);
