<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Elementor;

use KMDAuth\Core\Registrable;
use KMDAuth\Providers\Elementor\Widgets\AuthContainerWidget;
use KMDAuth\Providers\Elementor\Widgets\ForgotPasswordWidget;
use KMDAuth\Providers\Elementor\Widgets\LoginWidget;
use KMDAuth\Providers\Elementor\Widgets\RegisterWidget;
use KMDAuth\Shortcodes\ShortcodeManager;

/**
 * Registers native Elementor widgets — only once Elementor itself has
 * confirmed it's loaded, so the widget classes (which extend
 * \Elementor\Widget_Base) are never autoloaded on a site without
 * Elementor installed.
 */
final class ElementorIntegration implements Registrable {

	public function __construct( private readonly ShortcodeManager $renderer ) {}

	public function register(): void {
		add_action(
			'elementor/loaded',
			function (): void {
				add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
				add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
			}
		);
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
		$widgets_manager->register( new LoginWidget( $this->renderer ) );
		$widgets_manager->register( new RegisterWidget( $this->renderer ) );
		$widgets_manager->register( new ForgotPasswordWidget( $this->renderer ) );
		$widgets_manager->register( new AuthContainerWidget( $this->renderer ) );
	}
}
