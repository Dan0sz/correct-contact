<?php
/**
 * @package   daandev/correct-contact
 * @author    Daan van den Bergh
 *            https://daan.dev
 * @copyright © 2023-2026 Daan van den Bergh
 */

namespace CorrectContact;

/**
 * Limits the DNS lookups of domains that aren't cached yet. Looking up a domain whose name servers don't answer keeps a
 * PHP worker waiting for the resolver's timeout, and a new subdomain isn't cached, so without a limit anyone could tie
 * up the site's workers.
 *
 * Over the limit, an address is treated as one that couldn't be checked: nobody is stopped, and nobody is told.
 */
class RateLimiter {
	/**
	 * Lookups per minute, per IP address and for the whole site.
	 */
	const LIMITS = [
		'ip'   => 10,
		'site' => 30,
	];

	const WINDOW = MINUTE_IN_SECONDS;

	const CACHE_LABEL = 'cc_rate_%s';

	/**
	 * Count a lookup, if it's within the limits.
	 *
	 * @return bool Whether the lookup is allowed.
	 */
	public function allow() {
		/**
		 * @param array{ip: int, site: int} $limits Lookups per minute of domains that aren't cached yet.
		 */
		$limits  = wp_parse_args( apply_filters( 'correct_contact_rate_limits', self::LIMITS ), self::LIMITS );
		$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$windows = [
			sprintf( self::CACHE_LABEL, 'site' ) => (int) $limits['site'],
			sprintf( self::CACHE_LABEL, md5( $ip ) ) => (int) $limits['ip'],
		];

		foreach ( $windows as $cache_label => $limit ) {
			if ( $this->get_window( $cache_label )['count'] >= $limit ) {
				return false;
			}
		}

		foreach ( array_keys( $windows ) as $cache_label ) {
			$this->increment( $cache_label );
		}

		return true;
	}

	/**
	 * A window starts with the first lookup and lasts a minute. Its start is stored with the count: updating a transient
	 * also moves its expiration.
	 *
	 * @param string $cache_label
	 *
	 * @return array{start: int, count: int}
	 */
	private function get_window( $cache_label ) {
		$window = get_transient( $cache_label );

		if ( ! is_array( $window ) || ( $window['start'] ?? 0 ) + self::WINDOW <= time() ) {
			return [
				'start' => time(),
				'count' => 0,
			];
		}

		return $window;
	}

	/**
	 * @param string $cache_label
	 *
	 * @return void
	 */
	private function increment( $cache_label ) {
		$window = $this->get_window( $cache_label );

		$window['count']++;

		set_transient( $cache_label, $window, $window['start'] + self::WINDOW - time() );
	}
}
