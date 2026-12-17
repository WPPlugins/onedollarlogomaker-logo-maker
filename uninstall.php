<?php
/**
 * Clean up on uninstall: remove the plugin's cached search results and artwork.
 * The plugin stores no settings and no personal data.
 *
 * @package OneDollarLogoMaker
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- one-off cleanup of our own transients.
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_odlm_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_odlm_' ) . '%'
	)
);
