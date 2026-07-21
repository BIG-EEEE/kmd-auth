<?php

declare( strict_types = 1 );

namespace KMDAuth\Database;

use KMDAuth\Config\Defaults;
use KMDAuth\Settings\SettingsManager;

/**
 * Activation seeds default options so the plugin works immediately without
 * visiting the settings page first. No rewrite rules or database tables
 * are needed yet — routing is virtual and matched directly against the
 * request path.
 */
final class Installer {

	public static function activate(): void {
		if ( false === get_option( SettingsManager::OPTION_KEY, false ) ) {
			add_option( SettingsManager::OPTION_KEY, Defaults::all() );
		}
	}

	public static function deactivate(): void {
		// Nothing to tear down: no rewrite rules, no scheduled events.
	}
}
