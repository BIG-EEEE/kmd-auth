<?php
/**
 * @var array<string, array{label:string, fields:array<string, mixed>}> $sections
 * @var string $active_tab
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use KMDAuth\Admin\SettingsPage;

$nav_groups = [
	__( 'Overview', 'kmd-auth' )      => [ 'dashboard' ],
	__( 'Design', 'kmd-auth' )        => [ 'templates', 'appearance', 'branding', 'wording', 'marketing' ],
	__( 'Authentication', 'kmd-auth' ) => [ 'general', 'routing', 'oauth', 'redirects', 'security' ],
	__( 'Integration', 'kmd-auth' )   => [ 'pages', 'frontend', 'email' ],
	__( 'System', 'kmd-auth' )        => [ 'advanced', 'import_export', 'system_status' ],
	__( 'Help', 'kmd-auth' )          => [ 'documentation', 'about' ],
];
?>
<nav class="kmd-admin-sidebar">
	<div class="kmd-admin-sidebar__brand">
		<span class="kmd-admin-sidebar__mark">K</span>
		<span class="kmd-admin-sidebar__name"><?php esc_html_e( 'KMD Auth', 'kmd-auth' ); ?></span>
	</div>

	<div class="kmd-admin-sidebar__scroll">
		<a
			href="<?php echo esc_url( admin_url( 'admin.php?page=' . SettingsPage::MENU_SLUG ) ); ?>"
			class="kmd-admin-sidebar__link <?php echo 'dashboard' === $active_tab ? 'is-active' : ''; ?>"
			data-kmd-nav
			data-kmd-tab="dashboard"
		>
			<span class="dashicons <?php echo esc_attr( SettingsPage::NAV_ICONS['dashboard'] ); ?>"></span>
			<?php esc_html_e( 'Dashboard', 'kmd-auth' ); ?>
		</a>

		<?php foreach ( $nav_groups as $group_label => $keys ) : ?>
			<?php
			$keys = array_values( array_intersect( $keys, array_merge( [ 'dashboard' ], array_keys( $sections ) ) ) );
			$keys = array_diff( $keys, [ 'dashboard' ] );

			if ( empty( $keys ) ) {
				continue;
			}
			?>
			<div class="kmd-admin-sidebar__group-label"><?php echo esc_html( $group_label ); ?></div>
			<?php foreach ( $keys as $key ) : ?>
				<?php if ( ! isset( $sections[ $key ] ) ) continue; ?>
				<a
					href="<?php echo esc_url( admin_url( 'admin.php?page=' . SettingsPage::MENU_SLUG . '-' . $key ) ); ?>"
					class="kmd-admin-sidebar__link <?php echo $active_tab === $key ? 'is-active' : ''; ?>"
					data-kmd-nav
					data-kmd-tab="<?php echo esc_attr( $key ); ?>"
				>
					<span class="dashicons <?php echo esc_attr( SettingsPage::NAV_ICONS[ $key ] ?? 'dashicons-admin-generic' ); ?>"></span>
					<?php echo esc_html( $sections[ $key ]['label'] ); ?>
				</a>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</div>

	<div class="kmd-admin-sidebar__footer">
		<span class="kmd-badge kmd-badge--muted">v<?php echo esc_html( KMD_AUTH_VERSION ); ?></span>
	</div>
</nav>
