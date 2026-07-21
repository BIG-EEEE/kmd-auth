<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Google;

use WP_Error;

/**
 * All raw HTTP calls to Google, via the WordPress HTTP API. No business
 * logic — GoogleAuthController decides what to do with the results.
 */
final class GoogleClient {

	public const AUTHORIZE_ENDPOINT = 'https://accounts.google.com/o/oauth2/v2/auth';

	private const TOKEN_ENDPOINT     = 'https://oauth2.googleapis.com/token';
	private const TOKENINFO_ENDPOINT = 'https://oauth2.googleapis.com/tokeninfo';
	private const USERINFO_ENDPOINT  = 'https://www.googleapis.com/oauth2/v3/userinfo';

	/**
	 * @return array<string, mixed>|WP_Error
	 */
	public function exchange_code( string $code, string $client_id, string $client_secret, string $redirect_uri ) {
		$response = wp_remote_post(
			self::TOKEN_ENDPOINT,
			[
				'timeout' => 15,
				'body'    => [
					'code'          => $code,
					'client_id'     => $client_id,
					'client_secret' => $client_secret,
					'redirect_uri'  => $redirect_uri,
					'grant_type'    => 'authorization_code',
				],
			]
		);

		return $this->decode_response( $response, 'token_exchange_failed' );
	}

	/**
	 * Validates the ID token against Google's own tokeninfo endpoint —
	 * this offloads signature/issuer/audience/expiry verification to
	 * Google itself instead of hand-rolling JWT/JWKS verification, which
	 * is Google's own documented approach for server-side apps that don't
	 * need offline/local verification at very high request volume.
	 *
	 * @return array<string, mixed>|WP_Error
	 */
	public function verify_id_token( string $id_token, string $client_id ) {
		$response = wp_remote_get(
			add_query_arg( 'id_token', $id_token, self::TOKENINFO_ENDPOINT ),
			[ 'timeout' => 15 ]
		);

		$claims = $this->decode_response( $response, 'token_verification_failed' );

		if ( is_wp_error( $claims ) ) {
			return $claims;
		}

		if ( ! in_array( $claims['iss'] ?? '', [ 'accounts.google.com', 'https://accounts.google.com' ], true ) ) {
			return new WP_Error( 'invalid_issuer', __( 'The Google token issuer could not be verified.', 'kmd-auth' ) );
		}

		if ( ( $claims['aud'] ?? '' ) !== $client_id ) {
			return new WP_Error( 'invalid_audience', __( 'The Google token was not issued for this site.', 'kmd-auth' ) );
		}

		if ( (int) ( $claims['exp'] ?? 0 ) < time() ) {
			return new WP_Error( 'token_expired', __( 'The Google token has expired.', 'kmd-auth' ) );
		}

		return $claims;
	}

	/**
	 * @return array<string, mixed>|WP_Error
	 */
	public function fetch_profile( string $access_token ) {
		$response = wp_remote_get(
			self::USERINFO_ENDPOINT,
			[
				'timeout' => 15,
				'headers' => [ 'Authorization' => 'Bearer ' . $access_token ],
			]
		);

		return $this->decode_response( $response, 'profile_fetch_failed' );
	}

	/**
	 * @param array<string, mixed>|WP_Error $response
	 * @return array<string, mixed>|WP_Error
	 */
	private function decode_response( $response, string $error_code ) {
		if ( is_wp_error( $response ) ) {
			return new WP_Error( $error_code, __( 'Could not reach Google. Please try again.', 'kmd-auth' ) );
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );

		if ( $code < 200 || $code >= 300 || ! is_array( $body ) ) {
			return new WP_Error( $error_code, __( 'Google rejected the request.', 'kmd-auth' ) );
		}

		return $body;
	}
}
