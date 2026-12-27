<?php
/**
 * The little icon in browser tabs, bookmarks, and search results.
 *
 * WordPress has its own setting for this (Settings, General, Site Icon). When
 * one is picked there, that one wins and this file does nothing.
 *
 * To change the picture, edit assets/icon/icon.svg and make the PNG files again.
 *
 * @package TMC
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'get_site_icon_url',
	static function ( $url, $size ) {
		if ( get_option( 'site_icon' ) ) {
			return $url;
		}
		foreach ( array( 32, 180, 192, 270, 512 ) as $have ) {
			if ( $have >= (int) $size ) {
				break;
			}
		}
		return TMC_URL . "assets/icon/icon-{$have}.png?v=" . TMC_VERSION;
	},
	10,
	2
);

// The family planner prints these itself and has its own home screen icon, so it only takes the tab ones.
add_filter(
	'site_icon_meta_tags',
	static function ( $tags ) {
		if ( doing_action( 'wp_head' ) || doing_action( 'login_head' ) || doing_action( 'admin_head' ) ) {
			return $tags;
		}
		return array_filter( $tags, static fn( $tag ) => false !== strpos( $tag, 'rel="icon"' ) );
	}
);
