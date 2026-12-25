<?php

declare( strict_types = 1 );

namespace KMDAuth\Core;

use KMDAuth\Assets\AssetLoader;

/**
 * Assembles the complete standalone HTML document for a matched virtual
 * route. The active theme's header/footer are never invoked — this is
 * the entire response.
 */
final class AuthShell {

	public function __construct(
		private readonly AssetLoader $assets,
		private readonly AppearanceAttributes $appearance
	) {}

	public function document( string $form, string $content ): string {
		/**
		 * Fires before a virtual auth route renders its document.
		 *
		 * @param string $form One of login, register, forgot-password, reset-password.
		 */
		do_action( 'kmd_auth_before_render', $form );

		$body_class = 'kmd-auth kmd-auth--' . $form . ( $this->appearance->animations_enabled() ? '' : ' kmd-auth--no-animations' );
		$favicon    = $this->appearance->favicon_url();

		ob_start();
		?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-kmd-button-style="<?php echo esc_attr( $this->appearance->button_style() ); ?>" style="<?php echo esc_attr( $this->appearance->inline_style() ); ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, noarchive">
<meta name="referrer" content="strict-origin-when-cross-origin">
<title><?php echo esc_html( $this->title( $form ) ); ?></title>
<?php if ( '' !== $favicon ) : ?>
<link rel="icon" href="<?php echo esc_url( $favicon ); ?>">
<?php endif; ?>
<?php echo $this->assets->head_markup(); // phpcs:ignore -- pre-escaped style tags ?>
</head>
<body class="<?php echo esc_attr( $body_class ); ?>">
<div id="kmd-auth-root"><?php echo $content; // phpcs:ignore -- pre-escaped component markup ?></div>
<?php echo $this->assets->footer_markup(); // phpcs:ignore -- pre-escaped script tags ?>
</body>
</html>
		<?php
		$html = (string) ob_get_clean();

		/**
		 * Fires after a virtual auth route's document has been assembled.
		 *
		 * @param string $form One of login, register, forgot-password, reset-password.
		 */
		do_action( 'kmd_auth_after_render', $form );

		return $html;
	}

	private function title( string $form ): string {
		$labels = [
			'login'           => __( 'Sign in', 'kmd-auth' ),
			'register'        => __( 'Create account', 'kmd-auth' ),
			'forgot-password' => __( 'Reset password', 'kmd-auth' ),
			'reset-password'  => __( 'Set new password', 'kmd-auth' ),
		];

		return sprintf( '%s — %s', $labels[ $form ] ?? __( 'Account', 'kmd-auth' ), $this->appearance->brand_name() );
	}
}
