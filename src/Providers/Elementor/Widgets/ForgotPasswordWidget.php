<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Elementor\Widgets;

final class ForgotPasswordWidget extends BaseAuthWidget {

	public function get_name() {
		return 'kmd-forgot-password';
	}

	public function get_title() {
		return __( 'KMD Forgot Password', 'kmd-auth' );
	}

	public function get_icon() {
		return 'eicon-key-o';
	}

	protected function mode(): string {
		return 'forgot';
	}

	protected function register_controls() {
		$this->register_common_controls();
		$this->register_style_controls();
	}

	protected function render() {
		$this->render_auth();
	}
}
