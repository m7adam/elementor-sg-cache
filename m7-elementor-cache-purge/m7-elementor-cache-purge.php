<?php
/**
 * Plugin Name: M7 Elementor Cache Purge
 * Plugin URI: https://m7webstudios.com
 * Description: Purges the SiteGround Speed Optimizer cache for a page whenever it is saved in the Elementor editor.
 * Version: 1.0.0
 * Author: M7 Web Studios
 * Author URI: https://m7webstudios.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI: https://github.com/m7adam/elementor-sg-cache
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const M7_ECP_GITHUB_REPO = 'm7adam/elementor-sg-cache';

add_action( 'elementor/editor/after_save', 'm7_elementor_cache_purge', 10, 1 );

function m7_elementor_cache_purge( $post_id ) {
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache( get_permalink( $post_id ) );
	}
}

/*
 * Self-updater: checks GitHub Releases for a newer tagged version and lets
 * WordPress install it via the normal plugin-update UI. No third-party
 * libraries involved, so there's nothing to keep in sync or that can
 * conflict with other plugins bundling their own update-checker copies.
 */

add_filter( 'pre_set_site_transient_update_plugins', 'm7_ecp_check_for_update' );
add_filter( 'plugins_api', 'm7_ecp_plugins_api', 10, 3 );
add_filter( 'upgrader_source_selection', 'm7_ecp_fix_source_dir', 10, 4 );
add_action( 'delete_site_transient_update_plugins', 'm7_ecp_clear_release_cache' );

function m7_ecp_plugin_basename() {
	return plugin_basename( __FILE__ );
}

function m7_ecp_get_version() {
	static $version = null;

	if ( null === $version ) {
		$data    = get_file_data( __FILE__, array( 'Version' => 'Version' ) );
		$version = $data['Version'];
	}

	return $version;
}

function m7_ecp_get_latest_release() {
	$cached = get_site_transient( 'm7_ecp_latest_release' );

	if ( false !== $cached ) {
		return $cached;
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/' . M7_ECP_GITHUB_REPO . '/releases/latest',
		array(
			'headers' => array( 'Accept' => 'application/vnd.github+json' ),
			'timeout' => 10,
		)
	);

	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return false;
	}

	$release = json_decode( wp_remote_retrieve_body( $response ) );

	if ( empty( $release->tag_name ) ) {
		return false;
	}

	set_site_transient( 'm7_ecp_latest_release', $release, 6 * HOUR_IN_SECONDS );

	return $release;
}

function m7_ecp_clear_release_cache() {
	delete_site_transient( 'm7_ecp_latest_release' );
}

function m7_ecp_check_for_update( $transient ) {
	if ( empty( $transient->checked ) ) {
		return $transient;
	}

	$release = m7_ecp_get_latest_release();

	if ( ! $release ) {
		return $transient;
	}

	$latest_version = ltrim( $release->tag_name, 'v' );
	$plugin_file    = m7_ecp_plugin_basename();

	if ( version_compare( $latest_version, m7_ecp_get_version(), '>' ) ) {
		$item               = new stdClass();
		$item->slug         = dirname( $plugin_file );
		$item->plugin       = $plugin_file;
		$item->new_version  = $latest_version;
		$item->url          = 'https://github.com/' . M7_ECP_GITHUB_REPO;
		$item->package      = $release->zipball_url;

		$transient->response[ $plugin_file ] = $item;
	}

	return $transient;
}

function m7_ecp_plugins_api( $result, $action, $args ) {
	if ( 'plugin_information' !== $action || empty( $args->slug ) || dirname( m7_ecp_plugin_basename() ) !== $args->slug ) {
		return $result;
	}

	$release = m7_ecp_get_latest_release();

	if ( ! $release ) {
		return $result;
	}

	$info                 = new stdClass();
	$info->name           = 'M7 Elementor Cache Purge';
	$info->slug           = $args->slug;
	$info->version        = ltrim( $release->tag_name, 'v' );
	$info->author         = '<a href="https://m7webstudios.com">M7 Web Studios</a>';
	$info->homepage       = 'https://github.com/' . M7_ECP_GITHUB_REPO;
	$info->sections       = array(
		'description' => 'Purges the SiteGround Speed Optimizer cache for a page whenever it is saved in the Elementor editor.',
		'changelog'   => wp_kses_post( wpautop( $release->body ) ),
	);
	$info->download_link = $release->zipball_url;

	return $info;
}

function m7_ecp_fix_source_dir( $source, $remote_source, $upgrader, $hook_extra ) {
	global $wp_filesystem;

	if ( empty( $hook_extra['plugin'] ) || m7_ecp_plugin_basename() !== $hook_extra['plugin'] ) {
		return $source;
	}

	$target = trailingslashit( $remote_source ) . dirname( m7_ecp_plugin_basename() );

	if ( trailingslashit( $source ) === trailingslashit( $target ) ) {
		return $source;
	}

	if ( $wp_filesystem->move( $source, $target ) ) {
		return trailingslashit( $target );
	}

	return $source;
}
