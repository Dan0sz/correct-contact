<?php
/**
 * Correct Contact - Email validation for WordPress
 *
 * @package   daandev/correct-contact
 * @author    Daan van den Bergh
 *            https://daan.dev
 * @copyright © 2023-2026 Daan van den Bergh
 */

namespace CorrectContact;

use WpOrg\Requests\Exception\InvalidArgument;

class Ajax {
	/**
	 * Ajax constructor.
	 *
	 * @return void
	 */
	public function __construct() {
		$this->init();
	}
	
	/**
	 * Initializes the class.
	 *
	 * @return void
	 */
	private function init() {
		add_action( 'wp_ajax_cc_verify_email', [ $this, 'verify' ] );
		add_action( 'wp_ajax_nopriv_cc_verify_email', [ $this, 'verify' ] );
	}
	
	/**
	 * Verifies an email address.
	 *
	 * @return void
	 *
	 * @throws InvalidArgument
	 */
	public function verify() {
		// Not sanitize_email(): it strips the non-ASCII characters of internationalized addresses.
		// Not sanitize_text_field() either: it strips %XX sequences, which are valid in the local part. Validator rejects
		// what isn't a valid address, and the address isn't output.
		$email     = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? trim( wp_unslash( $_POST['email'] ) ) : '';
		$validator = new Validator();
		$result    = $validator->verify( $email );
		$response  = [
			'code'    => $result['code'],
			'success' => false,
		];
		
		if ( ! $result['success'] && $result['code'] === 200 ) {
			$response['message'] = __( 'We couldn\'t verify your email address. Are you sure it\'s spelled correctly?', 'correct-contact' );
		}

		// A known typo: the script shows the address that was probably meant as a link, in place of %s.
		if ( isset( $result['suggestion'] ) ) {
			/* translators: %s: the email address that was probably meant, e.g. jan@gmail.com. */
			$response['message']    = __( 'Did you mean %s?', 'correct-contact' );
			$response['suggestion'] = $result['suggestion'];
		}
		
		if ( ! $result['success'] && $result['code'] === 400 ) {
			$response['message'] = __( 'Please enter a valid email address.', 'correct-contact' );
		}
		
		if ( $result['success'] && $result['code'] === 200 ) {
			$response['message'] = __( 'Email address verified.', 'correct-contact' );
			$response['success'] = true;
		}
		
		if ( ! $result['success'] ) {
			wp_send_json_error( $response );
		}
		
		wp_send_json_success( $response );
	}
}
