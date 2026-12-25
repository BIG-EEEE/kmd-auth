<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\OAuth;

/**
 * Registry of OAuth providers. The Router asks it to match a path; it
 * asks the matched provider to handle the request. Holds no
 * provider-specific logic itself.
 */
final class OAuthManager {

	/** @var array<string, OAuthProviderInterface> */
	private array $providers = [];

	public function register_provider( OAuthProviderInterface $provider ): void {
		$this->providers[ $provider->id() ] = $provider;
	}

	/** @return array<string, OAuthProviderInterface> */
	public function providers(): array {
		return $this->providers;
	}

	/** @return array<string, OAuthProviderInterface> */
	public function enabled_providers(): array {
		return array_filter(
			$this->providers,
			static fn ( OAuthProviderInterface $provider ): bool => $provider->is_enabled()
		);
	}

	public function get( string $id ): ?OAuthProviderInterface {
		return $this->providers[ $id ] ?? null;
	}

	/**
	 * Paths of disabled providers don't match, so they 404 like any other
	 * unknown URL.
	 *
	 * @return array{id:string, type:'start'|'callback'}|null
	 */
	public function match_path( string $path ): ?array {
		$path = trim( $path, '/' );

		foreach ( $this->enabled_providers() as $id => $provider ) {
			if ( $provider->callback_path() === $path ) {
				return [ 'id' => $id, 'type' => 'callback' ];
			}

			if ( $provider->start_path() === $path ) {
				return [ 'id' => $id, 'type' => 'start' ];
			}
		}

		return null;
	}

	public function dispatch( string $id, string $type ): void {
		$provider = $this->providers[ $id ] ?? null;

		if ( null === $provider ) {
			return;
		}

		if ( 'callback' === $type ) {
			$provider->handle_callback();
		} else {
			$provider->start();
		}
	}

	/**
	 * Builds the link an OAuthButton points at — not the provider's own
	 * consent-screen URL, which is only built once the visitor actually
	 * clicks through and the start route fires.
	 */
	public function start_url( string $id, string $redirect_to = '' ): string {
		$provider = $this->providers[ $id ] ?? null;

		if ( null === $provider ) {
			return '';
		}

		$url = home_url( '/' . $provider->start_path() . '/' );

		return '' !== $redirect_to ? add_query_arg( 'redirect_to', rawurlencode( $redirect_to ), $url ) : $url;
	}
}
