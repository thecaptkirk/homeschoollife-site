<?php
/**
 * Who took a photo. Saved with the photo, so it follows it to any recipe, and
 * shown at the end of the recipe. Creative Commons "BY" photos may only be used
 * with the name, the license, and a link, so those can't be published without.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TMC_CREDIT = '_hsl_credit';

// Each license, and its address when it has to be linked.
const TMC_LICENSES = array(
	'Pexels license' => '',
	'Public domain'  => '',
	'CC0'            => 'https://creativecommons.org/publicdomain/zero/1.0/',
	'CC BY 2.0'      => 'https://creativecommons.org/licenses/by/2.0/',
	'CC BY 3.0'      => 'https://creativecommons.org/licenses/by/3.0/',
	'CC BY 4.0'      => 'https://creativecommons.org/licenses/by/4.0/',
	'CC BY-SA 2.0'   => 'https://creativecommons.org/licenses/by-sa/2.0/',
	'CC BY-SA 3.0'   => 'https://creativecommons.org/licenses/by-sa/3.0/',
	'CC BY-SA 4.0'   => 'https://creativecommons.org/licenses/by-sa/4.0/',
);

/** A credit with only what we know how to show: by, page, lic. */
function tmc_credit_clean( $c ) {
	$c    = is_array( $c ) ? $c : array();
	$page = is_string( $c['page'] ?? null ) ? esc_url_raw( trim( $c['page'] ), array( 'https' ) ) : '';
	$lic  = is_string( $c['lic'] ?? null ) && isset( TMC_LICENSES[ $c['lic'] ] ) ? $c['lic'] : '';
	return array( 'by' => tmc_line( $c['by'] ?? '', 120 ), 'page' => $page, 'lic' => $lic );
}

/** The credit saved with a photo. */
function tmc_credit( $photo ) {
	return tmc_credit_clean( $photo ? get_post_meta( $photo, TMC_CREDIT, true ) : null );
}

/** Whether the license says the name and link must be shown, and one is missing. */
function tmc_credit_short( $c ) {
	return str_starts_with( $c['lic'], 'CC BY' ) && ( '' === $c['by'] || '' === $c['page'] );
}

/** The line under a recipe: Photo: Jane Doe, Flickr, CC BY 2.0, cropped. */
function tmc_credit_html( $photo ) {
	$c = tmc_credit( $photo );
	if ( '' === $c['by'] ) {
		return '';
	}
	$link  = fn( $url, $say ) => $url ? '<a href="' . esc_url( $url ) . '" rel="noopener nofollow">' . esc_html( $say ) . '</a>' : esc_html( $say );
	$host  = (string) wp_parse_url( $c['page'], PHP_URL_HOST );
	$parts = array( $link( $c['page'], $c['by'] ) );
	foreach ( array( 'pexels.com' => 'Pexels', 'wikimedia.org' => 'Wikimedia Commons', 'flickr.com' => 'Flickr' ) as $h => $name ) {
		if ( $host === $h || str_ends_with( $host, '.' . $h ) ) {
			$parts[] = $name;
		}
	}
	if ( $c['lic'] && 'Pexels license' !== $c['lic'] ) {
		$parts[] = $link( TMC_LICENSES[ $c['lic'] ], $c['lic'] );
	}
	if ( str_starts_with( $c['lic'], 'CC BY' ) ) {
		$parts[] = 'cropped'; // These licenses ask us to say so.
	}
	return '<p class="rp-credit">Photo: ' . implode( ', ', $parts ) . '</p>';
}

/** Picking a photo on the Recipes screen brings its credit along. */
add_filter( 'wp_prepare_attachment_for_js', function ( $out, $photo ) {
	$out['hslCredit'] = tmc_credit( $photo->ID );
	return $out;
}, 10, 2 );
