<?php
/**
 * "How Do You Use It?": the comments under a planner guide. [hsl_talk]
 *
 * What the privacy policy promises:
 *   - Nothing shows until we approve it, under Comments in the dashboard.
 *   - We keep a first name or nickname and the words. No email, no internet
 *     address, and nothing about the browser.
 *   - Adults only. No links, email addresses, or phone numbers.
 *   - One we never approve is deleted after 12 months.
 *
 * WordPress's own comment form stays closed on the whole site, recipes too, so
 * this is the only way in.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_TALK_MAX  = 800; // Letters in one comment.
const TMC_TALK_HOUR = 3;   // Comments from one place in an hour.
const TMC_TALK_WAIT = 200; // Most waiting at once. Past this, a robot got through, so we stop taking them.

add_filter( 'comments_open', '__return_false', 99 );
add_filter( 'pings_open', '__return_false', 99 );

/** How many of these came from this place in the last hour. Only a scrambled mark is kept, for that hour. */
function tmc_talk_slow() {
	$k = 'tmc_talk_' . substr( hash_hmac( 'sha256', (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ), wp_salt() ), 0, 32 ); // phpcs:ignore
	$n = (int) get_transient( $k );
	set_transient( $k, $n + 1, HOUR_IN_SECONDS );
	return $n >= TMC_TALK_HOUR;
}

/** Whether these words have a link, an email address, or a phone number in them. */
function tmc_talk_has_link( $s ) {
	return (bool) preg_match( '#https?:|www\.|\[url|<\s*a\b|[^\s@]+@[^\s@]+\.[a-z]|\b[a-z0-9-]+\.(com|net|org|info|biz|io|co|me|shop|site|online|xyz|top|ru|cn|club|app|link|store)\b|(?:\d[\s().-]{0,2}){10,}|\b\d{3}[\s.-]\d{4}\b#i', $s );
}

/** Keep one. True, or what to fix. */
function tmc_talk_save( $page, $in ) {
	$get = fn( $k ) => is_string( $in[ $k ] ?? null ) ? trim( wp_unslash( $in[ $k ] ) ) : '';
	if ( '' !== $get( 'website' ) ) { // Only a robot fills in the box nobody sees. It hears a thank you.
		return true;
	}
	$name = mb_substr( sanitize_text_field( $get( 'who' ) ), 0, 30 );
	$say  = sanitize_textarea_field( $get( 'say' ) );
	if ( '' === $name || '' === $say ) {
		return 'Please fill in your name and your comment.';
	}
	if ( mb_strlen( $say ) > TMC_TALK_MAX ) {
		return 'That’s a little long. Please keep it under ' . TMC_TALK_MAX . ' letters.';
	}
	if ( tmc_talk_has_link( $name . ' ' . $say ) ) {
		return 'Please leave out links, email addresses, and phone numbers.';
	}
	if ( '1' !== $get( 'adult' ) ) {
		return 'Please check the box to say you’re 18 or older.';
	}
	if ( tmc_talk_slow() ) {
		return 'That’s a few in a row. Please try again in an hour.';
	}
	if ( (int) get_comments( array( 'status' => 'hold', 'count' => true ) ) >= TMC_TALK_WAIT ) {
		return 'We’re catching up on comments. Please try again in a few days.';
	}
	if ( get_comments( array( 'post_id' => $page, 'status' => 'all', 'search' => $say, 'count' => true ) ) ) {
		return true; // Sent twice.
	}
	$id = wp_insert_comment( wp_slash( array( 'comment_post_ID' => $page, 'comment_author' => $name, 'comment_content' => $say, 'comment_approved' => 0, 'comment_type' => 'comment', 'comment_author_IP' => '', 'comment_agent' => '' ) ) );
	if ( ! $id ) {
		return 'That didn’t send. Please try again.';
	}
	wp_new_comment_notify_moderator( $id );
	return true;
}

/** The form posts to its own page. */
add_action( 'template_redirect', function () {
	if ( ! isset( $_POST['hsl_talk'] ) || ! is_page() || ! tmc_is_tip( get_queried_object_id() ) || post_password_required( get_queried_object_id() ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- open to everyone, and nothing is done as a signed-in person.
		return;
	}
	nocache_headers();
	$ok = tmc_talk_save( get_queried_object_id(), $_POST ); // phpcs:ignore WordPress.Security
	if ( 'json' === ( $_POST['hsl_talk'] ?? '' ) ) { // phpcs:ignore WordPress.Security
		wp_send_json( array( 'ok' => true === $ok, 'say' => true === $ok ? '' : $ok ) );
	}
	if ( true === $ok ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', get_permalink( get_queried_object_id() ) ) . '#talk', 303 );
		exit;
	}
	$GLOBALS['tmc_talk_no'] = $ok;
} );

/** [hsl_talk]: what others said, and the form. */
function tmc_talk() {
	$page = get_queried_object_id();
	if ( ! is_page() || ! tmc_is_tip( $page ) ) {
		return '';
	}
	wp_enqueue_script( 'tmc-talk', TMC_URL . 'assets/talk.js', array(), TMC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	$all  = get_comments( array( 'post_id' => $page, 'status' => 'approve', 'type' => 'comment', 'orderby' => 'comment_date_gmt', 'order' => 'DESC', 'number' => 50, 'parent' => 0 ) );
	$back = $all ? get_comments( array( 'post_id' => $page, 'status' => 'approve', 'type' => 'comment', 'parent__in' => array_map( fn( $c ) => (int) $c->comment_ID, $all ), 'orderby' => 'comment_date_gmt', 'order' => 'ASC' ) ) : array();
	$one  = fn( $c ) => '<p class="hsl-said-by"><b>' . esc_html( $c->user_id ? 'Homeschool Life' : $c->comment_author ) . '</b> <time datetime="' . esc_attr( get_comment_date( 'Y-m-d', $c ) ) . '">' . esc_html( get_comment_date( 'F j, Y', $c ) ) . '</time></p>' . wpautop( esc_html( $c->comment_content ) );
	$list = '';
	foreach ( $all as $c ) {
		$list .= '<li>' . $one( $c );
		foreach ( $back as $r ) {
			$list .= (int) $r->comment_parent === (int) $c->comment_ID ? '<div class="hsl-said-back">' . $one( $r ) . '</div>' : '';
		}
		$list .= '</li>';
	}
	$was    = fn( $k ) => isset( $GLOBALS['tmc_talk_no'] ) && is_string( $_POST[ $k ] ?? null ) ? wp_unslash( $_POST[ $k ] ) : ''; // phpcs:ignore WordPress.Security
	$policy = get_privacy_policy_url();
	ob_start();
	?>
<section class="alignfull tmc-section hsl-talk" id="talk"><div class="hsl-talk-in">
	<div class="hsl-talk-say"><h2>How Do You Use It?</h2><p>Found a trick that helps your family? Share it with others.</p></div>
	<?php if ( isset( $_GET['sent'] ) ) : // phpcs:ignore WordPress.Security ?>
	<p class="hsl-talk-thanks" role="status"><b>Thank you.</b> We read each comment before it shows here.</p>
	<?php else : ?>
	<form method="post" action="#talk"><input type="hidden" name="hsl_talk" value="1">
		<p><label for="talk-who">First name or nickname</label><input id="talk-who" name="who" maxlength="30" required autocomplete="off" value="<?php echo esc_attr( $was( 'who' ) ); ?>"></p>
		<p class="hsl-talk-hp" aria-hidden="true"><label for="talk-web">Leave this empty</label><input id="talk-web" name="website" tabindex="-1" autocomplete="off"></p>
		<p><label for="talk-say">Your comment</label><textarea id="talk-say" name="say" rows="4" maxlength="<?php echo (int) TMC_TALK_MAX; ?>" required aria-describedby="talk-note"><?php echo esc_textarea( $was( 'say' ) ); ?></textarea><small id="talk-note">Please don’t name your children, and leave out links and phone numbers.</small></p>
		<p><label class="hsl-talk-tick"><input type="checkbox" name="adult" value="1" required<?php echo $was( 'adult' ) ? ' checked' : ''; ?>><span>I’m 18 or older, and it’s okay to show this on the site<?php echo $policy ? '. <a href="' . esc_url( $policy ) . '">Privacy policy</a>' : '.'; ?></span></label></p>
		<p class="hsl-talk-err" role="alert"><?php echo esc_html( $GLOBALS['tmc_talk_no'] ?? '' ); ?></p>
		<button class="wp-element-button">Send It</button>
	</form>
	<?php endif; ?>
	<?php echo $list ? '<ul class="hsl-said" role="list">' . $list . '</ul>' : ''; // phpcs:ignore -- escaped above. ?>
</div></section>
	<?php
	return (string) ob_get_clean();
}
add_action( 'init', fn() => add_shortcode( 'hsl_talk', 'tmc_talk' ) );

/** Ones we never approved go after 12 months. Runs with the old messages, once a day. */
add_action( 'tmc_sweep', function () {
	foreach ( get_comments( array( 'status' => 'hold', 'date_query' => array( array( 'before' => TMC_KEEP_MESSAGES . ' months ago' ) ), 'number' => 100, 'fields' => 'ids' ) ) as $id ) {
		wp_delete_comment( $id, true );
	}
} );
