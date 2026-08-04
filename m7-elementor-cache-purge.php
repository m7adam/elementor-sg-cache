<?php
/**
 * Plugin Name: M7 Elementor Cache Purge
 * Plugin URI: https://m7webstudios.com
 * Description: Purges the SiteGround Speed Optimizer cache for a page whenever it is saved in the Elementor editor.
 * Version: 1.0.2
 * Author: M7 Web Studios
 * Author URI: https://m7webstudios.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'elementor/editor/after_save', 'm7_elementor_cache_purge', 10, 1 );

function m7_elementor_cache_purge( $post_id ) {
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache( get_permalink( $post_id ) );
	}
}

require __DIR__ . '/vendor/plugin-update-checker/plugin-update-checker.php';

use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$m7_ecp_updater = PucFactory::buildUpdateChecker(
	'https://github.com/m7adam/elementor-sg-cache/',
	__FILE__,
	'm7-elementor-cache-purge'
);

$m7_ecp_updater->getVcsApi()->enableReleaseAssets( '/m7-elementor-cache-purge\.zip$/' );
