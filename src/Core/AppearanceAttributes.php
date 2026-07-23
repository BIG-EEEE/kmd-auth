<?php

declare( strict_types = 1 );

namespace KMDAuth\Core;

use KMDAuth\Settings\SettingsManager;

/**
 * Single source of truth for the appearance settings that must be
 * reflected in *every* rendering surface (virtual routes and the
 * shortcode alike). Read once, applied identically everywhere — the
 * previous inconsistency was AuthShell and ShortcodeManager each
 * building their own wrapper attributes independently.
 */
final class AppearanceAttributes {

	private const RADIUS_SCALE = [
		'sm' => [ 'md' => '6px', 'lg' => '10px' ],
		'md' => [ 'md' => '8px', 'lg' => '12px' ],
		'lg' => [ 'md' => '10px', 'lg' => '16px' ],
		'xl' => [ 'md' => '14px', 'lg' => '22px' ],
	];

	public function theme(): string {
		return (bool) SettingsManager::get( 'appearance', 'dark_mode', false ) ? 'dark' : 'light';
	}

	public function animations_enabled(): bool {
		return (bool) SettingsManager::get( 'appearance', 'animations', true );
	}

	public function button_style(): string {
		$style = (string) SettingsManager::get( 'appearance', 'button_style', 'solid' );

		return in_array( $style, [ 'solid', 'soft', 'outline' ], true ) ? $style : 'solid';
	}

	/**
	 * Inline `style` attribute value carrying the accent color and radius
	 * scale as CSS custom properties, so they cascade to every descendant
	 * without touching the static stylesheet.
	 */
	public function inline_style(): string {
		$accent = (string) SettingsManager::get( 'appearance', 'accent_color', '#6366f1' );
		$radius = (string) SettingsManager::get( 'appearance', 'border_radius', 'lg' );
		$scale  = self::RADIUS_SCALE[ $radius ] ?? self::RADIUS_SCALE['lg'];

		return sprintf(
			'--kmd-color-accent:%s;--kmd-radius-md:%s;--kmd-radius-lg:%s;',
			$accent,
			$scale['md'],
			$scale['lg']
		);
	}

	/**
	 * Prefers the theme-matched light/dark logo when set; falls back to
	 * the single default logo for backward compatibility with sites that
	 * only ever configured that one field.
	 */
	public function logo_url(): string {
		$themed_key = 'dark' === $this->theme() ? 'dark_logo_url' : 'light_logo_url';
		$themed     = (string) SettingsManager::get( 'branding', $themed_key, '' );

		return '' !== $themed ? $themed : (string) SettingsManager::get( 'branding', 'logo_url', '' );
	}

	public function favicon_url(): string {
		return (string) SettingsManager::get( 'branding', 'favicon_url', '' );
	}
}
