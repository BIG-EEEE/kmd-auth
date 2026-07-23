<?php
/**
 * @var array<string, mixed> $values
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use KMDAuth\Admin\SettingsPage;
use KMDAuth\Templates\TemplateRegistry;

$templates       = new TemplateRegistry();
$active_template = $templates->get( (string) ( $values['templates']['active_template'] ?? 'split-screen' ) );

$providers = [
	'google'   => __( 'Google', 'kmd-auth' ),
	'facebook' => __( 'Facebook', 'kmd-auth' ),
	'apple'    => __( 'Apple', 'kmd-auth' ),
];

$connected_count = 0;

foreach ( $providers as $key => $label ) {
	if ( ! empty( $values['oauth'][ $key ]['enabled'] ) && '' !== ( $values['oauth'][ $key ]['client_id'] ?? '' ) ) {
		++$connected_count;
	}
}

$setup_steps = [
	'template'     => 'split-screen' !== ( $values['templates']['active_template'] ?? 'split-screen' ) || '' !== ( $values['marketing']['heading'] ?? '' ),
	'branding'     => '' !== ( $values['branding']['logo_url'] ?? '' ) || '' !== ( $values['branding']['light_logo_url'] ?? '' ),
	'social_login' => $connected_count > 0,
	'pages'        => (int) ( $values['pages']['login_page_id'] ?? 0 ) > 0,
];
$setup_done  = count( array_filter( $setup_steps ) );
$setup_total = count( $setup_steps );

if ( ! function_exists( 'kmd_dash_url' ) ) {
	function kmd_dash_url( string $tab ): string { // phpcs:ignore -- template-local helper
		return admin_url( 'admin.php?page=' . SettingsPage::MENU_SLUG . '-' . $tab );
	}
}
?>
<div class="kmd-stat-grid">
	<div class="kmd-card kmd-stat-card">
		<span class="kmd-stat-card__label"><?php esc_html_e( 'Version', 'kmd-auth' ); ?></span>
		<span class="kmd-stat-card__value"><?php echo esc_html( KMD_AUTH_VERSION ); ?></span>
	</div>

	<div class="kmd-card kmd-stat-card">
		<span class="kmd-stat-card__label"><?php esc_html_e( 'Active Template', 'kmd-auth' ); ?></span>
		<span class="kmd-stat-card__value kmd-stat-card__value--sm"><?php echo esc_html( $active_template['label'] ); ?></span>
		<a class="kmd-card__link" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'templates' ) ); ?>"><?php esc_html_e( 'Change template', 'kmd-auth' ); ?> &rarr;</a>
	</div>

	<div class="kmd-card kmd-stat-card">
		<span class="kmd-stat-card__label"><?php esc_html_e( 'Social Login', 'kmd-auth' ); ?></span>
		<span class="kmd-stat-card__value"><?php echo esc_html( sprintf( /* translators: %d: connected provider count. */ __( '%d connected', 'kmd-auth' ), $connected_count ) ); ?></span>
		<a class="kmd-card__link" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'oauth' ) ); ?>"><?php esc_html_e( 'Manage providers', 'kmd-auth' ); ?> &rarr;</a>
	</div>

	<div class="kmd-card kmd-stat-card">
		<span class="kmd-stat-card__label"><?php esc_html_e( 'Setup Progress', 'kmd-auth' ); ?></span>
		<span class="kmd-stat-card__value"><?php echo esc_html( sprintf( '%d/%d', $setup_done, $setup_total ) ); ?></span>
		<div class="kmd-progress"><div class="kmd-progress__bar" style="width:<?php echo esc_attr( (string) ( 0 === $setup_total ? 0 : round( $setup_done / $setup_total * 100 ) ) ); ?>%;"></div></div>
	</div>
</div>

<div class="kmd-card">
	<h2><?php esc_html_e( 'Quick Actions', 'kmd-auth' ); ?></h2>
	<div class="kmd-action-row">
		<a class="kmd-btn-admin kmd-btn-admin--primary" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'templates' ) ); ?>"><?php esc_html_e( 'Choose a Template', 'kmd-auth' ); ?></a>
		<a class="kmd-btn-admin" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'branding' ) ); ?>"><?php esc_html_e( 'Set Up Branding', 'kmd-auth' ); ?></a>
		<a class="kmd-btn-admin" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'oauth' ) ); ?>"><?php esc_html_e( 'Connect Google', 'kmd-auth' ); ?></a>
		<a class="kmd-btn-admin" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'pages' ) ); ?>"><?php esc_html_e( 'Create Pages', 'kmd-auth' ); ?></a>
	</div>
</div>

<div class="kmd-two-col">
	<div class="kmd-card">
		<h2><?php esc_html_e( 'Brand Overview', 'kmd-auth' ); ?></h2>
		<table class="kmd-table">
			<tbody>
				<tr><th><?php esc_html_e( 'Brand Name', 'kmd-auth' ); ?></th><td><?php echo esc_html( (string) ( $values['general']['brand_name'] ?? '' ) ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Accent Color', 'kmd-auth' ); ?></th><td><span class="kmd-dash-swatch" style="background:<?php echo esc_attr( (string) ( $values['appearance']['accent_color'] ?? '' ) ); ?>;"></span> <?php echo esc_html( (string) ( $values['appearance']['accent_color'] ?? '' ) ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Dark Mode', 'kmd-auth' ); ?></th><td><?php echo ! empty( $values['appearance']['dark_mode'] ) ? esc_html__( 'On', 'kmd-auth' ) : esc_html__( 'Off', 'kmd-auth' ); ?></td></tr>
			</tbody>
		</table>
	</div>

	<div class="kmd-card">
		<h2><?php esc_html_e( 'System Health', 'kmd-auth' ); ?></h2>
		<table class="kmd-table">
			<tbody>
				<tr><th><?php esc_html_e( 'PHP', 'kmd-auth' ); ?></th><td><?php echo esc_html( PHP_VERSION ); ?></td></tr>
				<tr><th><?php esc_html_e( 'WordPress', 'kmd-auth' ); ?></th><td><?php echo esc_html( $GLOBALS['wp_version'] ?? '' ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Rate Limiting', 'kmd-auth' ); ?></th><td><?php echo ! empty( $values['security']['rate_limit_enabled'] ) ? esc_html__( 'Enabled', 'kmd-auth' ) : esc_html__( 'Disabled', 'kmd-auth' ); ?></td></tr>
			</tbody>
		</table>
		<a class="kmd-card__link" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'system_status' ) ); ?>"><?php esc_html_e( 'Full diagnostics', 'kmd-auth' ); ?> &rarr;</a>
	</div>
</div>

<div class="kmd-card">
	<h2><?php esc_html_e( 'Documentation & Links', 'kmd-auth' ); ?></h2>
	<div class="kmd-action-row">
		<a class="kmd-btn-admin" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'documentation' ) ); ?>"><?php esc_html_e( 'Documentation', 'kmd-auth' ); ?></a>
		<a class="kmd-btn-admin" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'import_export' ) ); ?>"><?php esc_html_e( 'Import / Export', 'kmd-auth' ); ?></a>
		<a class="kmd-btn-admin" data-kmd-nav href="<?php echo esc_url( kmd_dash_url( 'about' ) ); ?>"><?php esc_html_e( 'About', 'kmd-auth' ); ?></a>
	</div>
</div>
