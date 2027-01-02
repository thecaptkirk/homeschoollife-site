<?php
/**
 * DRAFTS for when the planner opens to everyone: Plans and Prices, and the
 * Terms of Use. They are only patterns, so nothing shows on the site until
 * someone makes a page from one (Patterns > Homeschool Life).
 *
 * The price, the trial, and the refund days are set here, once. They are
 * suggestions until the owner picks them.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_PLAN_MONTH  = '6.99';
const TMC_PLAN_YEAR   = '59';
const TMC_PLAN_TRIAL  = 30; // Days.
const TMC_PLAN_REFUND = 14; // Days after a yearly payment.

/** A list in blocks. */
function tmc_open_list( $l ) {
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( '', array_map( static fn( $x ) => "<!-- wp:list-item -->\n<li>" . esc_html( $x ) . "</li>\n<!-- /wp:list-item -->", $l ) ) . "</ul>\n<!-- /wp:list -->\n";
}

function tmc_plans_page() {
	$card = static fn( $class, $name, $price, $under, $l, $button ) => tmc_tip_box( "hsl-card hsl-plan-card $class", tmc_tip_head( $name, 2 ) . tmc_tip_say( $price, 'hsl-plan-price' ) . tmc_tip_say( $under, 'hsl-plan-under' ) . tmc_open_list( $l ) . "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">" . $button . "</div>\n<!-- /wp:buttons -->\n" );
	return tmc_tip_box( 'tmc-section hsl-photo hsl-plans is-style-hsl-valley', tmc_tip_head( 'One Price for the Whole Family', 1 ) . tmc_tip_say( 'The everyday parts are free. Add school, the budget, and your own AI when you want them.', 'tmc-lead' )
		. tmc_tip_box( 'hsl-plan-two',
			$card( '', 'Free', '$0', 'For as long as you like', array( 'Shared family calendar', 'Meal planner and every recipe', 'Groceries, to-dos, and lists', 'Jobs, points, and rewards', 'Family info and sitter notes', 'Everyone in your family' ), tmc_tip_button( 'Start Free', '/account/', true ) )
			. $card( 'is-paid', 'Everything', '$' . TMC_PLAN_MONTH . ' a month', 'Or $' . TMC_PLAN_YEAR . ' a year. Free for the first ' . TMC_PLAN_TRIAL . ' days.', array( 'All the free parts', 'School planner, records, and transcripts', 'Budget, bills, savings, and debts', 'Connect the AI you already use' ), tmc_tip_button( 'Try It Free', '/account/' ) )
		), true )
		. tmc_tip_box( 'tmc-section hsl-plan-more hsl-feature-more', tmc_tip_head( 'Good to Know' ) . tmc_tip_cards( array(
			'One Price, Not Per Person' => 'Add everyone at home. It costs the same.',
			'Cancel Any Time'           => 'Cancel in the planner, in a few taps. You keep what you paid for until the end of that month or year.',
			'Your Records Stay Yours'   => 'If you stop paying, you can still open, print, and save your school and budget records.',
			'Invite a Family'           => 'When a family joins with your code, you both get a free month.',
		) ), true );
}

function tmc_terms_page() {
	$part = static fn( $t, ...$say ) => tmc_tip_head( $t ) . implode( '', array_map( static fn( $x ) => is_array( $x ) ? tmc_open_list( $x ) : tmc_tip_say( $x ), $say ) );
	return tmc_tip_box( 'tmc-section hsl-policy', tmc_tip_head( 'Terms of Use', 1 ) . tmc_tip_say( 'Last updated: add the date this goes up', 'hsl-fine' )
		. tmc_tip_say( 'These are the rules for using homeschoollife.com and the family planner. By using them, you agree to these terms. If you don’t agree, please don’t use them.', 'tmc-lead' )
		. tmc_tip_box( 'hsl-short', $part( 'The Short Version', array(
			'An adult makes the account and is in charge of it.',
			'What you put in the planner is yours.',
			'The free parts are free. The paid parts renew until you cancel, and you can cancel any time.',
			'The planner helps you keep track. It isn’t advice about school rules, money, or health.',
		) ) )
		. $part( 'Your Account', 'You must be 18 or older to make an account. You’re in charge of what happens in it, including on your children’s screens. Keep your password and codes to yourself, and tell us if you think someone else got in.' )
		. $part( 'What You Put In', 'Your calendar, recipes, records, and everything else you type stays yours. You let us store it and show it to you and the people you share it with, only so the planner can work. Our Privacy Policy says how we handle it.', 'If you share a recipe with everyone, you let us show it on our website and in the planner until you stop sharing it. Share only words and photos that are yours to share.' )
		. $part( 'Please Don’t', array(
			'Break the law, or use the planner to hurt or bother anyone.',
			'Put in someone else’s private information without their okay.',
			'Type in card numbers, account numbers, Social Security numbers, or passwords.',
			'Try to break in, slow the site down, or copy it in bulk.',
			'Sell the planner, or our printables and recipes, as your own.',
		), 'You may print our pages and recipes for your own family, class, or co-op.' )
		. $part( 'Paying for It', 'Some parts need a subscription. It costs $' . TMC_PLAN_MONTH . ' a month or $' . TMC_PLAN_YEAR . ' a year, plus any sales tax, for your whole family.', array(
			'It starts with a free trial of ' . TMC_PLAN_TRIAL . ' days. We show you the date it ends and what you’ll pay before you sign up.',
			'After the trial, it renews each month or year, and the card you gave is charged, until you cancel.',
			'You can cancel in the planner any time. You keep the paid parts until the end of the time you paid for.',
			'We email you before a free trial ends and before a yearly plan renews.',
			'If you forget to cancel a yearly plan, tell us within ' . TMC_PLAN_REFUND . ' days of the charge and we’ll refund it.',
			'If the price changes, we email you at least 30 days before. You can cancel first.',
		), 'If you stop paying, the free parts keep working. You can still open, print, and save your school and budget records.' )
		. $part( 'It Helps You Keep Track', 'Each state has its own homeschool rules. Our records can help you keep up, but we don’t promise they meet your state’s rules, so please check what yours asks for.', 'The budget is not money advice, and it can’t pay a bill. Recipe times, costs, and food labels are our best guess. Always read the package if someone has an allergy.', 'Reminders can come late or not at all, so don’t count on them for anything where being late could hurt someone.' )
		. $part( 'Your Own AI', 'If you connect an AI, you have your own agreement with that company. AI makes mistakes. Check what it adds.' )
		. $part( 'When Things Go Wrong', 'We work to keep the planner running and your information safe. Still, we offer it as it is, and we can’t promise it will always be up or free of mistakes. Print or save a copy of anything you can’t afford to lose.', 'As far as the law allows, we aren’t responsible for losses that come from using the site or the planner, and the most we would owe you is what you paid us in the last 12 months. Some states don’t allow limits like these, so they may not apply to you.' )
		. $part( 'Ending It', 'You can delete your account any time in the planner. We may close an account that breaks these terms. If we do that, or if we ever shut the planner down, we’ll email you first and give you time to save your information, unless keeping it open could hurt someone. If you paid for time you can’t use because we shut down, we’ll refund it.' )
		. $part( 'Changes', 'If we change these terms in a way that matters, we’ll email account holders at least 30 days before. Using the planner after that means you agree.' )
		. $part( 'Reach Us', 'Homeschool Life. Email: info@targetmarketeer.com' ), true );
}

add_action( 'init', function () {
	register_block_pattern( 'tmc/plans', array( 'title' => 'Draft: Plans and Prices', 'categories' => array( 'tmc' ), 'content' => tmc_plans_page() ) );
	register_block_pattern( 'tmc/terms', array( 'title' => 'Draft: Terms of Use', 'categories' => array( 'tmc' ), 'content' => tmc_terms_page() ) );
}, 12 );
