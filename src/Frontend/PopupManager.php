<?php

declare( strict_types = 1 );

namespace KMDAuth\Frontend;

use KMDAuth\Core\AppearanceAttributes;
use KMDAuth\Core\Registrable;
use KMDAuth\Renderer\TemplateRenderer;
use KMDAuth\Settings\SettingsManager;

/**
 * Prints a single hidden popup shell (login/register/forgot panels) into
 * the footer, once, only when the "Enable Auth Popup" setting is on.
 * assets/js/popup.js opens it from any element carrying
 * `data-kmd-auth="login|register|forgot"` anywhere on the page — no
 * markup duplication per trigger.
 */
final class PopupManager implements Registrable {

	// Reset password isn't offered as a popup trigger — it only makes
	// sense reached via the emailed link, not a "sign in" button.
	private const PANELS = [ 'login', 'register', 'forgot-password' ];

	public function __construct(
		private readonly TemplateRenderer $renderer,
		private readonly AppearanceAttributes $appearance
	) {}

	public function register(): void {
		add_action( 'wp_footer', [ $this, 'maybe_render' ] );
	}

	public function maybe_render(): void {
		if ( ! (bool) SettingsManager::get( 'frontend', 'popup_enabled', false ) ) {
			return;
		}

		$animation = (string) SettingsManager::get( 'frontend', 'popup_animation', 'fade' );
		?>
		<div
			id="kmd-auth-popup"
			class="kmd-auth kmd-auth-popup<?php echo $this->appearance->animations_enabled() ? '' : ' kmd-auth--no-animations'; ?>"
			data-kmd-popup-animation="<?php echo esc_attr( $animation ); ?>"
			data-kmd-button-style="<?php echo esc_attr( $this->appearance->button_style() ); ?>"
			style="<?php echo esc_attr( $this->appearance->inline_style() ); ?>"
			hidden
		>
			<div class="kmd-auth-popup__backdrop" data-kmd-popup-close></div>
			<div class="kmd-auth-popup__dialog" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Sign in', 'kmd-auth' ); ?>">
				<button type="button" class="kmd-auth-popup__close" data-kmd-popup-close aria-label="<?php esc_attr_e( 'Close', 'kmd-auth' ); ?>">&times;</button>
				<?php foreach ( self::PANELS as $form ) : ?>
					<div class="kmd-auth-popup__panel" data-kmd-auth-panel="<?php echo esc_attr( $form ); ?>" hidden>
						<?php echo $this->renderer->render( $form ); // phpcs:ignore -- pre-escaped component markup ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
