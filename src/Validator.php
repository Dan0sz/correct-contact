<?php
/**
 * @package   daandev/correct-contact
 * @author    Daan van den Bergh
 *            https://daan.dev
 * @copyright © 2023-2026 Daan van den Bergh
 */

namespace CorrectContact;

use CorrectContact\Admin\Settings;

/**
 * Validates email addresses on this server: no data leaves the site, except a DNS lookup of the domain.
 *
 * An address is valid when:
 * - it's syntactically valid,
 * - its domain isn't blocked (common typos of free email providers' domains, plus the ones in the settings),
 * - its domain accepts mail: it has MX records, or else an A/AAAA record (RFC 5321), and no null MX (RFC 7505).
 *
 * Whether a mailbox exists can't be checked reliably (SMTP on port 25 is blocked by most hosts, and many mail servers
 * accept any address), so it isn't.
 */
class Validator {
	/**
	 * Common typos of free email providers' domains. They exist and accept mail (often typosquatters), so the DNS
	 * check lets them through. Domains that don't resolve are left out: the DNS check already rejects them.
	 */
	const BLOCKED_DOMAINS = [
		'gmial.com',
		'gmali.com',
		'gamil.com',
		'gnail.com',
		'gmeil.com',
		'gimail.com',
		'gmail.co',
		'gmail.cm',
		'gmail.nl',
		'hotmial.com',
		'hotmal.com',
		'hotmil.com',
		'hotnail.com',
		'hotmaill.com',
		'homail.com',
		'hotamil.com',
		'hotmial.nl',
		'outlok.com',
		'outllook.com',
		'otlook.com',
		'outloo.com',
		'outlook.co',
		'live.co',
		'yaho.com',
		'yahooo.com',
		'yhoo.com',
		'yahho.com',
		'yahoo.co',
		'iclod.com',
		'icoud.com',
		'iclould.com',
	];

	/**
	 * How long a domain's DNS check is cached. A failed check is retried sooner: it may have been a temporary DNS error.
	 */
	const DNS_CACHE_EXPIRATION = DAY_IN_SECONDS;
	
	const DNS_CACHE_EXPIRATION_FAILED = 15 * MINUTE_IN_SECONDS;
	
	/**
	 * A domain that always has MX records, to tell a domain that doesn't accept mail from a resolver that doesn't work.
	 */
	const DNS_CANARY = 'gmail.com';

	const DNS_CACHE_LABEL = 'cc_domain_%s';

	/**
	 * @param string $email
	 *
	 * @return array{success: bool, code: int} Code 400 if the address isn't a valid email address, 408 if the DNS lookup
	 *                                         didn't work on this server (so it couldn't be checked), else 200.
	 */
	public function verify( $email ) {
		$email = trim( (string) $email );
		$at    = strrpos( $email, '@' );

		if ( $at === false ) {
			// Bad Request
			return [
				'success' => false,
				'code'    => 400,
			];
		}

		$domain = $this->to_ascii( strtolower( substr( $email, $at + 1 ) ) );

		if ( $domain === false ) {
			return [
				'success' => false,
				'code'    => 400,
			];
		}

		if ( $domain === null ) {
			// An internationalized domain name, but this server can't convert it: like a timeout, don't stop anyone.
			return [
				'success' => false,
				'code'    => 408,
			];
		}

		// Not sanitize_email(): it strips the non-ASCII characters of internationalized addresses.
		if ( ! filter_var( substr( $email, 0, $at ) . '@' . $domain, FILTER_VALIDATE_EMAIL, FILTER_FLAG_EMAIL_UNICODE ) ) {
			return [
				'success' => false,
				'code'    => 400,
			];
		}

		if ( $this->is_blocked( $domain ) ) {
			return [
				'success' => false,
				'code'    => 200,
			];
		}

		$accepts_mail = $this->accepts_mail( $domain );

		if ( $accepts_mail === null ) {
			// Request Timeout: like a timeout, this shouldn't stop anyone from submitting a form.
			return [
				'success' => false,
				'code'    => 408,
			];
		}

		return [
			'success' => $accepts_mail,
			'code'    => 200,
		];
	}

	/**
	 * @param string $domain
	 *
	 * @return string|false|null The domain in ASCII (punycode for an internationalized domain name), false if it isn't a
	 *                           valid internationalized domain name, null if it needs converting but the intl extension
	 *                           isn't available.
	 */
	private function to_ascii( $domain ) {
		if ( ! preg_match( '/[^\x00-\x7F]/', $domain ) ) {
			return $domain;
		}

		if ( ! function_exists( 'idn_to_ascii' ) ) {
			return null;
		}

		return idn_to_ascii( $domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46 );
	}

	/**
	 * @param string $domain
	 *
	 * @return bool
	 */
	public function is_blocked( $domain ) {
		$custom  = preg_split( '/[\s,]+/', strtolower( (string) Options::get( Settings::BLOCKED_DOMAINS ) ), - 1, PREG_SPLIT_NO_EMPTY );
		$blocked = apply_filters( 'correct_contact_blocked_domains', array_merge( self::BLOCKED_DOMAINS, $custom ) );

		return in_array( $domain, (array) $blocked, true );
	}

	/**
	 * @param string $domain
	 *
	 * @return bool|null Null if DNS lookups don't work on this server.
	 */
	private function accepts_mail( $domain ) {
		$cache_label = sprintf( self::DNS_CACHE_LABEL, md5( $domain ) );
		$cached      = get_transient( $cache_label );

		if ( $cached !== false ) {
			return $cached === 'yes';
		}

		if ( $this->lookup( $domain ) ) {
			set_transient( $cache_label, 'yes', self::DNS_CACHE_EXPIRATION );

			return true;
		}

		// The canary can't tell a failing resolver apart from its own failed lookup.
		if ( $domain === self::DNS_CANARY || ! $this->lookup( self::DNS_CANARY ) ) {
			return null;
		}

		set_transient( $cache_label, 'no', self::DNS_CACHE_EXPIRATION_FAILED );

		return false;
	}

	/**
	 * @param string $domain
	 *
	 * @return bool
	 */
	private function lookup( $domain ) {
		// The trailing dot makes it a fully qualified name, so the resolver doesn't append the server's search domain.
		$fqdn  = rtrim( $domain, '.' ) . '.';
		$hosts = [];

		if ( getmxrr( $fqdn, $hosts ) ) {
			// A null MX (a single MX record pointing to ".") means the domain doesn't accept mail.
			return array_filter( $hosts, function ( $host ) {
					return ! in_array( $host, [ '', '.' ], true );
				} ) !== [];
		}

		return checkdnsrr( $fqdn, 'A' ) || checkdnsrr( $fqdn, 'AAAA' );
	}
}
