<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Elementor;

use KMDAuth\Core\Registrable;
use KMDAuth\Providers\Elementor\Widgets\AuthContainerWidget;
use KMDAuth\Providers\Elementor\Widgets\ForgotPasswordWidget;
use KMDAuth\Providers\Elementor\Widgets\LoginWidget;
use KMDAuth\Providers\Elementor\Widgets\RegisterWidget;

/**
 * Registers native Elementor widgets. Both hooks are Elementor's own, so
 * the widget classes (which extend \Elementor\Widget_Base) are never
 * autoloaded on a site without it. Waiting for `elementor/loaded` first
 * would be too late: Elementor fires that before this plugin is loaded.
 */
final class ElementorIntegration implements Registrable {

	public function register(): void {
		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
	}

	/** @param \Elementor\Elements_Manager $elements_manager */
	public function register_category( $elements_manager ): void {
		$elements_manager->add_category(
			'kmd-auth',
			[ 'title' => __( 'KMD Auth', 'kmd-auth' ), 'icon' => 'eicon-lock-user' ]
		);
	}

	/** @param \Elementor\Widgets_Manager $widgets_manager */
	public function register_widgets( $widgets_manager ): void {
		$widgets_manager->register( new LoginWidget() );
		$widgets_manager->register( new RegisterWidget() );
		$widgets_manager->register( new ForgotPasswordWidget() );
		$widgets_manager->register( new AuthContainerWidget() );
	}
}
