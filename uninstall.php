<?php
/**
 * Removes Correct Contact's settings and cached DNS checks when the plugin is deleted.
 *
 * @package   daandev/correct-contact
 * @author    Daan van den Bergh
 *            https://daan.dev
 * @copyright © 2023-2026 Daan van den Bergh
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * @return void
 */
function correct_contact_uninstall_site() {
	global $wpdb;

	delete_option( 'correct_contact_options' );

	// The cached DNS checks, the rate limits' counts, and the results per address that older versions stored. With a
	// persistent object cache they aren't in the database: they expire there.
	foreach ( [ 'cc_domain_', 'cc_rate_', 'cc_valid_' ] as $prefix ) {
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM $wpdb->options WHERE option_name LIKE %s OR option_name LIKE %s",
				$wpdb->esc_like( '_transient_' . $prefix ) . '%',
				$wpdb->esc_like( '_transient_timeout_' . $prefix ) . '%'
			)
		);
	}
}

if ( ! is_multisite() ) {
	correct_contact_uninstall_site();

	return;
}

foreach ( get_sites( [ 'fields' => 'ids', 'number' => 0 ] ) as $site_id ) {
	switch_to_blog( $site_id );
	correct_contact_uninstall_site();
	restore_current_blog();
}
