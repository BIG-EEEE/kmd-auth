<?php
declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="kmd-card">
	<h2><?php esc_html_e( 'KMD Auth', 'kmd-auth' ); ?></h2>
	<p><?php
		printf(
			/* translators: %s: plugin version. */
			esc_html__( 'Version %s', 'kmd-auth' ),
			esc_html( KMD_AUTH_VERSION )
		);
	?></p>
	<p class="description"><?php esc_html_e( 'A premium, SaaS-grade authentication experience for WordPress — native login, registration, password recovery, Google sign-in, and full builder integration (Elementor, Gutenberg, shortcodes, popups).', 'kmd-auth' ); ?></p>
	<p>
		<a href="https://kwesimooredigital.com" target="_blank" rel="noopener">KMD</a>
	</p>
</div>
