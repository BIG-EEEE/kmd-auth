<?php

declare( strict_types = 1 );

namespace KMDAuth\Services;

/**
 * A minimal dependency container. Services are registered as factory
 * closures and resolved (and cached) lazily on first use.
 */
final class Container {

	/** @var array<string, callable> */
	private array $factories = [];

	/** @var array<string, mixed> */
	private array $resolved = [];

	public function set( string $id, callable $factory ): void {
		$this->factories[ $id ] = $factory;
		unset( $this->resolved[ $id ] );
	}

	public function get( string $id ): mixed {
		if ( array_key_exists( $id, $this->resolved ) ) {
			return $this->resolved[ $id ];
		}

		if ( ! isset( $this->factories[ $id ] ) ) {
			throw new \RuntimeException( sprintf( 'KMD Auth: no service registered for "%s".', $id ) );
		}

		$instance = ( $this->factories[ $id ] )( $this );

		$this->resolved[ $id ] = $instance;

		return $instance;
	}

	public function has( string $id ): bool {
		return isset( $this->factories[ $id ] );
	}
}
