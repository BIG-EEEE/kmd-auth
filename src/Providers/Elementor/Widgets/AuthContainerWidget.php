<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Elementor\Widgets;

use Elementor\Controls_Manager;
use KMDAuth\Core\AppearanceAttributes;

/**
 * Renders login/register/forgot as tabs the visitor can switch between
 * without a page reload — see the generic `data-kmd-auth-switch` handler
 * in assets/js/auth-forms.js (not Elementor-specific, so Gutenberg's
 * equivalent block reuses the exact same markup and behaviour).
 */
final class AuthContainerWidget extends BaseAuthWidget {

	/**
	 * @return array<string, string> mode => label
	 */
	private function tabs(): array {
		return [
			'login'    => __( 'Login', 'kmd-auth' ),
			'register' => __( 'Register', 'kmd-auth' ),
			'forgot'   => __( 'Forgot Password', 'kmd-auth' ),
		];
	}

	public function get_name() {
		return 'kmd-auth-container';
	}

	public function get_title() {
		return __( 'KMD Auth Container', 'kmd-auth' );
	}

	public function get_icon() {
		return 'eicon-tabs';
	}

	protected function mode(): string {
		return 'login';
	}

	protected function register_controls() {
		$this->start_controls_section(
			'kmd_content',
			[ 'label' => __( 'Content', 'kmd-auth' ), 'tab' => Controls_Manager::TAB_CONTENT ]
		);

		$this->add_control(
			'default_tab',
			[
				'label'   => __( 'Default Tab', 'kmd-auth' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'login',
				'options' => $this->tabs(),
			]
		);

		$this->add_control(
			'template',
			[
				'label'   => __( 'Template', 'kmd-auth' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => $this->template_options(),
			]
		);

		$this->add_control(
			'redirect',
			[ 'label' => __( 'Redirect URL', 'kmd-auth' ), 'type' => Controls_Manager::TEXT ]
		);

		$this->end_controls_section();

		$this->register_style_controls();
	}

	protected function render() {
		$settings    = $this->get_settings_for_display();
		$default_tab = (string) ( $settings['default_tab'] ?? 'login' );
		$template    = (string) ( $settings['template'] ?? '' );
		$redirect    = (string) ( $settings['redirect'] ?? '' );

		echo '<div class="kmd-auth kmd-auth-container" data-kmd-auth-container data-kmd-auth-default="' . esc_attr( $default_tab ) . '" style="' . esc_attr( ( new AppearanceAttributes() )->inline_style() ) . '">';
		echo '<div class="kmd-auth-container__tabs" role="tablist">';

		foreach ( $this->tabs() as $tab => $label ) {
			printf(
				'<button type="button" role="tab" aria-selected="%4$s" class="kmd-auth-container__tab%1$s" data-kmd-auth-switch="%2$s">%3$s</button>',
				$tab === $default_tab ? ' is-active' : '',
				esc_attr( $tab ),
				esc_html( $label ),
				$tab === $default_tab ? 'true' : 'false'
			);
		}

		echo '</div>';

		foreach ( array_keys( $this->tabs() ) as $tab ) {
			$panel = $this->renderer()->render_instance(
				[ 'mode' => $tab, 'template' => $template, 'redirect' => $redirect ]
			);

			printf(
				'<div role="tabpanel" class="kmd-auth-container__panel" data-kmd-auth-panel="%1$s"%2$s>%3$s</div>',
				esc_attr( $tab ),
				$tab === $default_tab ? '' : ' hidden',
				$panel // phpcs:ignore -- pre-escaped, from our own render pipeline
			);
		}

		echo '</div>';
	}
}
