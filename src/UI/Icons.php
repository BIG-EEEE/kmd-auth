<?php

declare( strict_types = 1 );

namespace KMDAuth\UI;

/**
 * Inline SVG icon set. Kept as raw markup (not files under assets/icons/)
 * so every icon inherits `currentColor` and needs no extra HTTP request
 * or build step — consistent with the "no external assets" design-system
 * rule from M1.
 */
final class Icons {

	private const ICONS = [
		'eye'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/><circle cx="12" cy="12" r="3"/></svg>',
		'eye-off'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.3 21.3 0 0 1 5.06-5.94M9.9 4.24A10.94 10.94 0 0 1 12 5c7 0 11 7 11 7a21.3 21.3 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>',
		'google'     => '<svg viewBox="0 0 24 24"><path fill="#4285F4" d="M23.52 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.47a5.53 5.53 0 0 1-2.4 3.63v3h3.87c2.27-2.09 3.58-5.17 3.58-8.66Z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.9l-3.87-3a7.15 7.15 0 0 1-10.66-3.76H1.4v3.09A12 12 0 0 0 12 24Z"/><path fill="#FBBC05" d="M5.41 14.34a7.2 7.2 0 0 1 0-4.68V6.57H1.4a12 12 0 0 0 0 10.86l4.01-3.09Z"/><path fill="#EA4335" d="M12 4.75c1.76 0 3.34.6 4.58 1.79l3.44-3.44C17.94 1.19 15.24 0 12 0A12 12 0 0 0 1.4 6.57l4.01 3.09A7.15 7.15 0 0 1 12 4.75Z"/></svg>',
		'facebook'   => '<svg viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.07C24 5.71 18.63.5 12 .5S0 5.71 0 12.07c0 5.74 4.39 10.5 10.13 11.36v-8.04H7.08v-3.32h3.05V9.41c0-2.98 1.8-4.63 4.53-4.63 1.31 0 2.68.23 2.68.23v2.91h-1.51c-1.49 0-1.95.92-1.95 1.86v2.24h3.32l-.53 3.32h-2.79v8.04C19.61 22.57 24 17.81 24 12.07Z"/></svg>',
		'apple'      => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M16.36 1.43c0 1.14-.42 2.2-1.24 3.15-.94 1.08-2.16 1.75-3.49 1.65a3.6 3.6 0 0 1-.03-.45c0-1.1.5-2.24 1.31-3.13.86-.95 2.28-1.62 3.42-1.66.02.15.03.3.03.44ZM20.6 17.24c-.53 1.23-.78 1.78-1.46 2.87-.95 1.53-2.29 3.44-3.95 3.46-1.47.02-1.85-.96-3.84-.95-1.99.01-2.4.97-3.88.95-1.66-.02-2.93-1.75-3.88-3.28-2.66-4.28-2.94-9.31-1.3-11.99 1.16-1.9 2.99-3.02 4.71-3.02 1.75 0 2.86 1.01 4.31 1.01 1.4 0 2.27-1.01 4.31-1.01 1.53 0 3.15.83 4.31 2.27-3.79 2.07-3.18 7.46 1.67 9.69Z"/></svg>',
		'users'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
		'shield'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>',
		'sparkles'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg>',
	];

	public static function get( string $name ): string {
		return self::ICONS[ $name ] ?? self::ICONS['sparkles'];
	}
}
