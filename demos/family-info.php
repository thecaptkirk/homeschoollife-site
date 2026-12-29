<?php
/** The Family Info demo: fill it in, copy it for the sitter, and share the calendar. */
defined( 'ABSPATH' ) || exit;
$inf = static fn( $n, $v ) => '<div class="d-line"><span>' . $n . '</span><b class="d-in">' . $v . '</b></div>';
$sw  = static fn( $k, $n ) => '<div class="d-job" data-d="' . $k . '"><span>' . $n . '</span><i class="d-ck"></i></div>';
$c   = static fn( $k, $n ) => '<div class="d-c" data-d="' . $k . '">' . $n . '</div>';
echo $app( 'lake', 'Family Info', 'Copy for the sitter', // phpcs:ignore
	'<div class="d-card d-info" data-d="info"><h5>Who to call</h5>' . $inf( 'Grandma Ruth', '555-0142' ) . $inf( 'Mrs. Patel, next door', '555-0178' ) . '<h5>About the children</h5>' . $inf( 'Bedtime, Eli', '8:00, one story' ) . $inf( 'Bedtime, Ava', '8:30' ) . $inf( 'Screen time', '30 minutes' ) . '<h5>Private notes <span class="d-tag">Only on this device</span></h5><div class="d-line"><span>Door code</span><b>••••</b></div></div>',
	$pane( 'p-start', '<h4>Is a sitter coming?</h4><p>Copy the important things, then paste them in a text.</p><div class="d-btn">Copy for the sitter</div><h4 class="d-next">Share the calendar</h4><p>Send a grandparent a link. They can look, and they can’t change anything.</p><div class="d-btn">Make a link</div>', true )
	. $pane( 'p-pick', '<h4>What goes in it?</h4>' . $sw( 'k1', 'Who to call' ) . $sw( 'k2', 'About the children' ) . $sw( 'k3', 'Tonight’s dinner' ) . $sw( 'k4', 'Tonight’s plans' ) . '<div class="d-btn" data-d="copy">Copy</div>' )
	. $pane( 'p-text', '<div class="d-hand"><h4>Text to Jenna</h4><div class="d-sms d-in" data-d="long"><b>WHO TO CALL</b>Grandma Ruth 555-0142<br>Mrs. Patel 555-0178<b>THE CHILDREN</b>Bedtime (Eli): 8:00, one story<br>Bedtime (Ava): 8:30<b>MEALS</b>Dinner at 6:00 PM: Beef Lo Mein</div><div class="d-sms is-them" data-d="reply">Perfect, that’s everything I need!</div></div>' )
	. $pane( 'p-link', '<h4>Share the calendar</h4><div class="d-lab">Who is it for?</div><div class="d-field" data-d="for"></div><div class="d-lab">What do they see?</div><div class="d-chips">' . $c( 'v1', 'Names and times' ) . $c( 'v2', 'Just times' ) . '</div><div class="d-lab">How long?</div><div class="d-chips">' . $c( 'h1', '30 days' ) . $c( 'h2', 'Until I stop it' ) . '</div><div class="d-btn" data-d="make">Make the link</div>' )
);
$on = static fn( $k ) => array( $tap( $k, 0 ), array( 160, 'on', $k ) );
return array(
	'says'  => 'A demo of family info. Someone fills in who to call and bedtimes, copies it into a text for the sitter, and makes a calendar link for Grandma.',
	'around' => array( array( 'Private notes', 'They stay on your device' ), array( 'Links can stop', 'Whenever you say' ), array( 'Print one', 'For the fridge' ) ),
	'steps' => array(
		'Fill It In One Time' => array( array( 600, 'wait' ), $cam( 'info', 1.18, 800 ), array( 2300, 'fill', 'info' ), $cam( '', 1, 700 ) ),
		'Copy It for the Sitter' => array( $tap( 'pill' ), $show( 'p-pick' ), $cam( 'p-pick', 1.28, 700 ), $on( 'k1' ), $on( 'k2' ), $on( 'k3' ), $tap( 'copy' ), $show( 'p-text' ), array( 1500, 'fill', 'p-text' ), array( 2600, 'on', 'reply' ), $cam( '', 1, 500 ) ),
		'Share the Calendar'  => array( $show( 'p-link' ), $cam( 'p-link', 1.25, 700 ), array( 200, 'type', 'for', 'Grandma' ), $on( 'v1' ), $on( 'h2' ), $tap( 'make' ), array( 0, 'text', 'make', 'Link copied' ), array( 1300, 'add', 'make', 'is-done' ), $cam( '', 1, 1500 ) ),
	),
);
