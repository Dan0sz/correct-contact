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
	 * Common typos of free email providers' domains, and the domain that was meant. They exist and accept mail (often
	 * typosquatters), so the DNS check lets them through. Domains that don't resolve are left out: the DNS check already
	 * rejects them.
	 */
	const BLOCKED_DOMAINS = [
		'gmial.com'    => 'gmail.com',
		'gmali.com'    => 'gmail.com',
		'gamil.com'    => 'gmail.com',
		'gnail.com'    => 'gmail.com',
		'gmeil.com'    => 'gmail.com',
		'gimail.com'   => 'gmail.com',
		'gmail.co'     => 'gmail.com',
		'gmail.cm'     => 'gmail.com',
		'gmail.nl'     => 'gmail.com',
		'hotmial.com'  => 'hotmail.com',
		'hotmal.com'   => 'hotmail.com',
		'hotmil.com'   => 'hotmail.com',
		'hotnail.com'  => 'hotmail.com',
		'hotmaill.com' => 'hotmail.com',
		'homail.com'   => 'hotmail.com',
		'hotamil.com'  => 'hotmail.com',
		'hotmial.nl'   => 'hotmail.nl',
		'outlok.com'   => 'outlook.com',
		'outllook.com' => 'outlook.com',
		'otlook.com'   => 'outlook.com',
		'outloo.com'   => 'outlook.com',
		'outlook.co'   => 'outlook.com',
		'live.co'      => 'live.com',
		'yaho.com'     => 'yahoo.com',
		'yahooo.com'   => 'yahoo.com',
		'yhoo.com'     => 'yahoo.com',
		'yahho.com'    => 'yahoo.com',
		'yahoo.co'     => 'yahoo.com',
		'iclod.com'    => 'icloud.com',
		'icoud.com'    => 'icloud.com',
		'iclould.com'  => 'icloud.com',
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
	 * The cached results of a domain's DNS check.
	 */
	const CACHED_RESULTS = [
		'yes'     => true,
		'no'      => false,
		'unknown' => null,
	];

	/** @var bool|null Whether DNS lookups work on this server; null until it's checked. */
	private $resolver_working = null;

	/** @var RateLimiter|null */
	private $rate_limiter;

	/**
	 * @param bool $rate_limited Whether lookups of domains that aren't cached yet are limited (see RateLimiter). Leave it
	 *                           on for anything a visitor can trigger.
	 */
	public function __construct( $rate_limited = true ) {
		$this->rate_limiter = $rate_limited ? new RateLimiter() : null;
	}

	/**
	 * @param string $email
	 *
	 * @return array{success: bool, code: int, suggestion?: string} Code 400 if the address isn't a valid email address,
	 *                                                             408 if the DNS lookup didn't work on this server (so
	 *                                                             it couldn't be checked), else 200. A suggestion is the
	 *                                                             address that was probably meant, if its domain is a
	 *                                                             known typo.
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
			] + $this->get_suggestion( substr( $email, 0, $at ), $domain );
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
		$blocked = apply_filters( 'correct_contact_blocked_domains', array_merge( array_keys( self::BLOCKED_DOMAINS ), $custom ) );

		return in_array( $domain, (array) $blocked, true );
	}

	/**
	 * @param string $local  The part before the @.
	 * @param string $domain A blocked domain.
	 *
	 * @return array{suggestion?: string} Empty if it isn't a known typo (e.g. a domain from the settings).
	 */
	private function get_suggestion( $local, $domain ) {
		if ( ! isset( self::BLOCKED_DOMAINS[ $domain ] ) ) {
			return [];
		}

		return [ 'suggestion' => $local . '@' . self::BLOCKED_DOMAINS[ $domain ] ];
	}

	/**
	 * @param string $domain
	 *
	 * @return bool|null Null if DNS lookups don't work on this server, or the lookup is over the limit.
	 */
	private function accepts_mail( $domain ) {
		$cache_label = sprintf( self::DNS_CACHE_LABEL, md5( $domain ) );
		$cached      = get_transient( $cache_label );

		if ( $cached !== false ) {
			return self::CACHED_RESULTS[ $cached ] ?? null;
		}

		// Over the limit, the domain couldn't be checked. That isn't cached: it's this visitor's or this minute's limit.
		if ( $this->rate_limiter && ! $this->rate_limiter->allow() ) {
			return null;
		}

		$accepts_mail = $this->lookup( $domain );

		if ( $accepts_mail === true ) {
			set_transient( $cache_label, 'yes', self::DNS_CACHE_EXPIRATION );

			return true;
		}

		// The domain's name servers didn't answer: try again later, instead of waiting for them on every check.
		if ( $accepts_mail === null ) {
			set_transient( $cache_label, 'unknown', self::DNS_CACHE_EXPIRATION_FAILED );

			return null;
		}

		if ( ! $this->is_resolver_working( $domain ) ) {
			return null;
		}

		set_transient( $cache_label, 'no', self::DNS_CACHE_EXPIRATION_FAILED );

		return false;
	}

	/**
	 * Whether DNS lookups work on this server, so a domain without records really has none. Checked once per request.
	 *
	 * @param string $domain The domain that had no records: if it's the canary, it can't tell.
	 *
	 * @return bool
	 */
	private function is_resolver_working( $domain ) {
		if ( $domain === self::DNS_CANARY ) {
			return false;
		}

		if ( $this->resolver_working === null ) {
			$this->resolver_working = $this->lookup( self::DNS_CANARY ) === true;
		}

		return $this->resolver_working;
	}

	/**
	 * Each record type is looked up only if the previous one had no records: a domain whose name servers don't answer
	 * makes every lookup wait for the resolver's timeout, so it's only waited for once.
	 *
	 * @param string $domain
	 *
	 * @return bool|null Null if the domain's name servers didn't answer (a timeout or a server failure).
	 */
	private function lookup( $domain ) {
		// The trailing dot makes it a fully qualified name, so the resolver doesn't append the server's search domain.
		$fqdn = rtrim( $domain, '.' ) . '.';

		foreach ( [ DNS_MX, DNS_A, DNS_AAAA ] as $type ) {
			// False (with a warning) if the lookup failed; an empty array if there are no records of this type.
			$records = @dns_get_record( $fqdn, $type ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged

			if ( $records === false ) {
				return null;
			}

			if ( $records ) {
				return $type !== DNS_MX || $this->has_mail_server( $records );
			}
		}

		return false;
	}

	/**
	 * A null MX (a single MX record pointing to ".") means the domain doesn't accept mail.
	 *
	 * @param array[] $records MX records, as dns_get_record() returns them.
	 *
	 * @return bool
	 */
	private function has_mail_server( $records ) {
		return array_filter( $records, function ( $record ) {
			return ! in_array( $record['target'] ?? '', [ '', '.' ], true );
		} ) !== [];
	}
}
