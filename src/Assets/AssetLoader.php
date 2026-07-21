<?php

declare( strict_types = 1 );

namespace KMDAuth\Assets;

use KMDAuth\Core\Registrable;
use KMDAuth\Routing\UrlManager;

/**
 * Registers the design-system CSS/JS and loads it only where an auth
 * screen is actually rendered — a matched virtual route, or a page
 * embedding the [kmd_auth] shortcode. Nothing is enqueued anywhere else.
 */
final class AssetLoader implements Registrable {

	private const STYLES = [
		'kmd-auth-variables' => [ 'variables.css', [] ],
		'kmd-auth-base'      => [ 'base.css', [ 'kmd-auth-variables' ] ],
		'kmd-auth-components' => [ 'components.css', [ 'kmd-auth-base' ] ],
		'kmd-auth-layouts'   => [ 'layouts.css', [ 'kmd-auth-components' ] ],
		'kmd-auth-utilities' => [ 'utilities.css', [ 'kmd-auth-layouts' ] ],
		'kmd-auth-animations' => [ 'animations.css', [ 'kmd-auth-utilities' ] ],
	];

	private const SCRIPTS = [
		'kmd-auth-app'   => [ 'app.js', [] ],
		'kmd-auth-forms' => [ 'auth-forms.js', [ 'kmd-auth-app' ] ],
	];

	public function __construct( private readonly UrlManager $urls ) {}

	public function register(): void {
		add_action( 'wp_enqueue_scripts', [ $this, 'maybe_enqueue' ] );
	}

	public function maybe_enqueue(): void {
		if ( $this->is_auth_context() ) {
			$this->enqueue();
		}
	}

	private function is_auth_context(): bool {
		global $post;

		if ( $post instanceof \WP_Post && has_shortcode( $post->post_content, 'kmd_auth' ) ) {
			return true;
		}

		$path = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );

		return null !== $this->urls->match( $path );
	}

	public function enqueue(): void {
		foreach ( self::STYLES as $handle => [ $file, $deps ] ) {
			wp_enqueue_style( $handle, KMD_AUTH_URL . 'assets/css/' . $file, $deps, KMD_AUTH_VERSION );
		}

		foreach ( self::SCRIPTS as $handle => [ $file, $deps ] ) {
			wp_enqueue_script( $handle, KMD_AUTH_URL . 'assets/js/' . $file, $deps, KMD_AUTH_VERSION, true );
		}

		wp_localize_script(
			'kmd-auth-forms',
			'KMDAuthConfig',
			[ 'ajaxUrl' => admin_url( 'admin-ajax.php' ) ]
		);
	}

	/**
	 * Used by the Authentication Shell for full-document virtual routes,
	 * where `wp_head()` never runs — styles have to be printed directly.
	 */
	public function head_markup(): string {
		$this->enqueue();

		ob_start();
		wp_print_styles( array_keys( self::STYLES ) );

		return (string) ob_get_clean();
	}

	public function footer_markup(): string {
		ob_start();
		wp_print_scripts( array_keys( self::SCRIPTS ) );

		return (string) ob_get_clean();
	}
}
