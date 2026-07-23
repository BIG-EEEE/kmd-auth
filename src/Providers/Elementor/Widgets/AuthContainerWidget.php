<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Elementor\Widgets;

use Elementor\Controls_Manager;

/**
 * Renders login/register/forgot as tabs the visitor can switch between
 * without a page reload — see the generic `data-kmd-auth-switch` handler
 * in assets/js/auth-forms.js (not Elementor-specific, so Gutenberg's
 * equivalent block reuses the exact same markup and behaviour).
 */
final class AuthContainerWidget extends BaseAuthWidget {

	private const TABS = [
		'login'    => 'login',
		'register' => 'register',
		'forgot'   => 'forgot-password',
	];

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
				'options' => [
					'login'    => __( 'Login', 'kmd-auth' ),
					'register' => __( 'Register', 'kmd-auth' ),
					'forgot'   => __( 'Forgot Password', 'kmd-auth' ),
				],
			]
		);

		$this->add_control(
			'template',
			[
				'label'   => __( 'Template', 'kmd-auth' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => [
					''       => __( 'Site Default', 'kmd-auth' ),
					'split'  => __( 'Split Screen', 'kmd-auth' ),
					'glass'  => __( 'Glass Card', 'kmd-auth' ),
					'mobile' => __( 'Minimal Mobile', 'kmd-auth' ),
				],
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

		echo '<div class="kmd-auth-container" data-kmd-auth-container data-kmd-auth-default="' . esc_attr( $default_tab ) . '">';
		echo '<div class="kmd-auth-container__tabs">';

		foreach ( array_keys( self::TABS ) as $tab ) {
			printf(
				'<button type="button" class="kmd-auth-container__tab%1$s" data-kmd-auth-switch="%2$s">%3$s</button>',
				$tab === $default_tab ? ' is-active' : '',
				esc_attr( $tab ),
				esc_html( ucfirst( str_replace( '-', ' ', $tab ) ) )
			);
		}

		echo '</div>';

		foreach ( array_keys( self::TABS ) as $tab ) {
			$panel = $this->renderer->render_instance(
				[ 'mode' => $tab, 'template' => $template, 'redirect' => $redirect ]
			);

			printf(
				'<div class="kmd-auth-container__panel" data-kmd-auth-panel="%1$s"%2$s>%3$s</div>',
				esc_attr( $tab ),
				$tab === $default_tab ? '' : ' hidden',
				$panel // phpcs:ignore -- pre-escaped, from our own render pipeline
			);
		}

		echo '</div>';
	}
}
