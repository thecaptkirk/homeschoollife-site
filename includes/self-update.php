<?php
/**
 * Update this plugin from its own GitHub repository, the same way TM Core and
 * Site Tools do. The site asks GitHub; nothing reaches into the server.
 *
 * PRIVATE REPOSITORY: add a token to the site's wp-config.php:
 *     define( 'TMC_GH_TOKEN', 'github_pat_...' );
 * Fine-grained, Contents: Read-only, this ONE repository. A public repository
 * needs nothing.
 *
 * "Receive updates" in Settings > Site Tools switches this off too, so one
 * untick covers both plugins when a client leaves.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wire up the update checker. On `init`, so a broken library cannot take the
 * site down before WordPress can show an error.
 */
function tmc_selfupdate_boot() {
	$loader = TMC_PATH . 'lib/plugin-update-checker/plugin-update-checker.php';
	if ( '0' === (string) get_option( 'tmst_updates', '1' ) || ! is_readable( $loader ) ) {
		return;
	}
	require_once $loader;
	if ( ! class_exists( '\\YahnisElsts\\PluginUpdateChecker\\v5\\PucFactory' ) ) {
		return;
	}
	$checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker( TMC_REPO, TMC_FILE, TMC_SLUG );
	if ( defined( 'TMC_GH_TOKEN' ) && TMC_GH_TOKEN ) {
		$checker->setAuthentication( TMC_GH_TOKEN );
	}
	$checker->setBranch( 'main' );
}
add_action( 'init', 'tmc_selfupdate_boot' );

/**
 * After an update, clear the page cache once so visitors get the new design.
 */
function tmc_after_update() {
	if ( get_option( 'tmc_version' ) === TMC_VERSION ) {
		return;
	}
	update_option( 'tmc_version', TMC_VERSION, true );
	if ( function_exists( 'tmst_purge_page_caches' ) ) {
		tmst_purge_page_caches();
	}
}
add_action( 'admin_init', 'tmc_after_update' );
