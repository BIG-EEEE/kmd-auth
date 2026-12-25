<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Elementor\Widgets;

final class LoginWidget extends BaseAuthWidget {

	public function get_name() {
		return 'kmd-login-form';
	}

	public function get_title() {
		return __( 'KMD Login Form', 'kmd-auth' );
	}

	public function get_icon() {
		return 'eicon-lock-user';
	}

	protected function mode(): string {
		return 'login';
	}

	protected function register_controls() {
		$this->register_common_controls();

		$this->start_controls_section(
			'kmd_visibility',
			[ 'label' => __( 'Visibility', 'kmd-auth' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ]
		);

		$this->add_toggle( 'show_logo', __( 'Show Logo', 'kmd-auth' ) );
		$this->add_toggle( 'show_social_login', __( 'Show Social Login', 'kmd-auth' ) );
		$this->add_toggle( 'show_remember_me', __( 'Show Remember Me', 'kmd-auth' ) );
		$this->add_toggle( 'show_register_link', __( 'Show Register Link', 'kmd-auth' ) );

		$this->end_controls_section();

		$this->register_style_controls();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$hide     = [];

		if ( 'yes' !== ( $settings['show_logo'] ?? 'yes' ) ) {
			$hide[] = '.kmd-logo';
		}

		if ( 'yes' !== ( $settings['show_social_login'] ?? 'yes' ) ) {
			array_push( $hide, '.kmd-oauth-group', '.kmd-divider' );
		}

		if ( 'yes' !== ( $settings['show_remember_me'] ?? 'yes' ) ) {
			$hide[] = '.kmd-checkbox';
		}

		if ( 'yes' !== ( $settings['show_register_link'] ?? 'yes' ) ) {
			$hide[] = '.kmd-footer-links';
		}

		$this->render_auth( $hide );
	}
}
