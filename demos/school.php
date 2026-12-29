<?php
/** The School demo: lessons, the record, and printing it. The new Plan tab is not here because it is not up yet. */
defined( 'ABSPATH' ) || exit;
$les = static fn( $k, $n, $t ) => '<div class="d-les" data-d="' . $k . '"><span><b>' . $n . '</b><small>' . $t . '</small></span><i class="d-ck"></i></div>';
$sum = static fn( $k, $n, $v ) => '<div><b data-d="' . $k . '">' . $v . '</b><small>' . $n . '</small></div>';
$c   = static fn( $k, $n ) => '<div class="d-c" data-d="' . $k . '">' . $n . '</div>';
echo $app( 'fall', 'School', 'Wed, March 10', // phpcs:ignore
	'<div class="d-card d-less" data-d="less"><h4><span>' . $face( 'Ava', '#b4492f' ) . ' Ava</span></h4>' . $les( 's1', 'Math', '45 minutes' ) . $les( 's2', 'Reading', '30 minutes' ) . $les( 's3', 'Science', '45 minutes' ) . '<h4><span>' . $face( 'Eli', '#c98a14' ) . ' Eli</span></h4>' . $les( 's4', 'Math', '30 minutes' ) . $les( 's5', 'Art', '30 minutes' ) . '</div>',
	$pane( 'p-rec', '<h4>Ava’s year</h4><div class="d-sum">' . $sum( 'hours', 'Hours', '412' ) . $sum( 'days', 'School days', '117' ) . '</div><div class="d-recs" data-d="recs"><div class="d-job d-in" data-d="trip"><span>Science museum<small>Field trip, March 10</small></span><b class="d-tag">3 hours</b></div><div class="d-job"><span>Charlotte’s Web<small>Book, March 6</small></span><b class="d-tag">Read</b></div><div class="d-job"><span>Baked bread<small>Life skill, March 4</small></span><b class="d-tag">1 hour</b></div></div>', true )
	. $pane( 'p-add', '<h4>Add to the record</h4><div class="d-chips">' . $c( 'k1', 'Book' ) . $c( 'k2', 'Field trip' ) . $c( 'k3', 'Life skill' ) . $c( 'k4', 'Other' ) . '</div><div class="d-lab">What was it?</div><div class="d-field" data-d="what"></div><div class="d-lab">Hours</div><div class="d-field" data-d="hrs"></div><div class="d-btn" data-d="save">Save</div>' )
	. $pane( 'p-print', '<div class="d-paper" data-d="paper"><h4>School Record</h4><small>Ava, 2026 to 2027</small><div class="d-line"><span>School days</span><b>118</b></div><div class="d-line"><span>Hours</span><b>417</b></div><div class="d-line"><span>Math</span><b>A</b></div><div class="d-line"><span>Reading</span><b>A</b></div><div class="d-line"><span>Science</span><b>B</b></div><div class="d-line"><span>Field trips</span><b>6</b></div></div><div class="d-btn" data-d="print">Print or save as a PDF</div>' )
);
$did = static fn( $k ) => array( $tap( $k, 0 ), array( 330, 'on', $k ) );
return array(
	'says'  => 'A demo of school. Someone checks off lessons and the hours go up, adds a field trip to the record, and prints it.',
	'around' => array( array( 'The hours add up', 'You just check it off' ), array( 'Sick day?', 'Move the lessons ahead' ), array( 'Grades', 'Only if you want them' ) ),
	'steps' => array(
		'Check Off the Day' => array( array( 700, 'wait' ), $cam( 'less', 1.22, 800 ), $did( 's1' ), $did( 's2' ), $did( 's3' ), array( 500, 'burst', 's3' ), $cam( '', 1, 300 ), array( 500, 'on', 'side' ), $cam( 'p-rec', 1.25, 700 ), array( 0, 'count', 'hours', '414' ), array( 1500, 'count', 'days', '118' ) ),
		'Add the Extras'    => array( $show( 'p-add' ), $cam( 'p-add', 1.28, 700 ), $tap( 'k2', 0 ), array( 250, 'on', 'k2' ), array( 200, 'type', 'what', 'Science museum' ), array( 250, 'type', 'hrs', '3' ), $tap( 'save' ), $show( 'p-rec' ), array( 700, 'on', 'trip' ), array( 1800, 'count', 'hours', '417' ) ),
		'Print Your Record' => array( $show( 'p-print' ), $cam( 'p-print', 1.25, 1700 ), $tap( 'print' ), array( 700, 'add', 'paper', 'is-out' ), $show( 'p-rec' ), $cam( '', 1, 1700 ) ),
	),
);
