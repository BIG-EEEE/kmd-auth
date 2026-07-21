<?php

declare( strict_types = 1 );

namespace KMDAuth\UI;

use KMDAuth\Components\Alert;
use KMDAuth\Components\BackgroundPanel;
use KMDAuth\Components\Button;
use KMDAuth\Components\Checkbox;
use KMDAuth\Components\Divider;
use KMDAuth\Components\FeatureCard;
use KMDAuth\Components\FeatureCarousel;
use KMDAuth\Components\FooterLinks;
use KMDAuth\Components\Heading;
use KMDAuth\Components\Logo;
use KMDAuth\Components\OAuthButton;
use KMDAuth\Components\PasswordInput;
use KMDAuth\Components\PasswordVisibilityToggle;
use KMDAuth\Components\Subtitle;
use KMDAuth\Components\TextInput;
use KMDAuth\Core\Component;

/**
 * Registry of every reusable UI component. Templates never instantiate a
 * component class directly — they ask the manager to render one by name,
 * which is what keeps every auth screen using the same building blocks.
 */
final class ComponentManager {

	/** @var array<string, Component> */
	private array $components = [];

	public function __construct() {
		$this->register( 'button', new Button() );
		$this->register( 'text_input', new TextInput() );
		$this->register( 'password_input', new PasswordInput() );
		$this->register( 'password_toggle', new PasswordVisibilityToggle() );
		$this->register( 'checkbox', new Checkbox() );
		$this->register( 'oauth_button', new OAuthButton() );
		$this->register( 'divider', new Divider() );
		$this->register( 'alert', new Alert() );
		$this->register( 'logo', new Logo() );
		$this->register( 'heading', new Heading() );
		$this->register( 'subtitle', new Subtitle() );
		$this->register( 'footer_links', new FooterLinks() );
		$this->register( 'feature_card', new FeatureCard() );
		$this->register( 'feature_carousel', new FeatureCarousel() );
		$this->register( 'background_panel', new BackgroundPanel() );
	}

	public function register( string $name, Component $component ): void {
		$this->components[ $name ] = $component;
	}

	/**
	 * @param array<string, mixed> $props
	 */
	public function render( string $name, array $props = [] ): string {
		return isset( $this->components[ $name ] ) ? $this->components[ $name ]->render( $props ) : '';
	}
}
