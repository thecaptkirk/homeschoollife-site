<?php
/**
 * Plugin Name:       Homeschool Life Site
 * Plugin URI:        https://homeschoollife.com
 * Description:       The design and custom features of the Homeschool Life website, by Target Marketeer.
 * Version:           0.1.30
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Target Marketeer
 * License:           GPL-2.0-or-later
 * Text Domain:       homeschoollife-site
 *
 * ---------------------------------------------------------------------------
 * THIS SITE ONLY
 *
 * This plugin holds what is special about homeschoollife.com. The parts every client
 * shares (hours, notices, SEO, forms, support link) are in Target Marketeer
 * Site Tools; never copy them here. When a second client wants something from
 * this plugin, move it into Site Tools as a module.
 *
 * WHERE THINGS GO
 *   assets/site.css     the look: colors and fonts at the top, then sections
 *   assets/site.js      small behavior
 *   patterns/*.php      ready-made sections to insert on a page
 *   includes/*.php      custom features, one file each, named in the list below
 *
 * WORDS AND PHOTOS LIVE IN WORDPRESS, NOT HERE. The owner edits pages with the
 * Owner login, and anything locked in this plugin is something they must ask
 * for. A pattern only gives a page its starting words; changing the pattern
 * later does not change pages that already use it. Changing site.css does.
 *
 * SHIPPING: node client-plugin/tools/client-site.mjs release homeschoollife-site "What changed"
 * It bumps the version, checks the PHP, commits, and pushes. Then on the site:
 * Plugins > "Check for updates" > "update now".
 *
 * The folder name (homeschoollife-site) must never change; WordPress knows a plugin by it.
 *
 * @package TM_Client_Site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TMC_VERSION', '0.1.30' );
define( 'TMC_FILE', __FILE__ );
define( 'TMC_PATH', plugin_dir_path( __FILE__ ) );
define( 'TMC_URL', plugin_dir_url( __FILE__ ) );
define( 'TMC_SLUG', 'homeschoollife-site' );
define( 'TMC_REPO', 'https://github.com/thecaptkirk/homeschoollife-site' );

// Every file that runs is named here. Adding a file to the folder is not enough.
foreach ( array(
	'self-update',
	'design',
	'layout',
	'places',
	'recipe-data',
	'recipe',
	'recipe-page',
	'photo-credit',
	'recipe-find',
	'recipe-admin',
	'recipe-move',
	'freshness',
	'privacy',
	'page-rule',
	'planner-page',
	'tips',
	'talk',
	'features',
	'opening-pages', // Drafts, not on the site.
	'visits',
	'site-icon',
) as $tmc_file ) {
	require_once TMC_PATH . 'includes/' . $tmc_file . '.php';
}
unset( $tmc_file );
