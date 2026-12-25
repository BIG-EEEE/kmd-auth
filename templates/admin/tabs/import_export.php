<?php
declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php if ( isset( $_GET['kmd_import_result'] ) ) : ?>
	<?php if ( 'success' === $_GET['kmd_import_result'] ) : ?>
		<div class="kmd-notice kmd-notice--success"><?php esc_html_e( 'Settings imported successfully.', 'kmd-auth' ); ?></div>
	<?php else : ?>
		<div class="kmd-notice kmd-notice--error"><?php esc_html_e( 'That file could not be imported. Make sure it is a KMD Auth export.', 'kmd-auth' ); ?></div>
	<?php endif; ?>
<?php endif; ?>

<?php if ( isset( $_GET['kmd_reset'] ) ) : ?>
	<div class="kmd-notice kmd-notice--success"><?php esc_html_e( 'Settings reset to defaults.', 'kmd-auth' ); ?></div>
<?php endif; ?>

<div class="kmd-card">
	<h2><?php esc_html_e( 'Export', 'kmd-auth' ); ?></h2>
	<p class="kmd-card__intro"><?php esc_html_e( 'Download every KMD Auth setting — branding, templates, colors, typography, emails, social login, redirects — as a single JSON file. The file includes your Google client secret, so store it safely.', 'kmd-auth' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="kmd_auth_export">
		<?php wp_nonce_field( 'kmd_auth_export' ); ?>
		<button type="submit" class="kmd-btn-admin"><?php esc_html_e( 'Download Export', 'kmd-auth' ); ?></button>
	</form>
</div>

<div class="kmd-card">
	<h2><?php esc_html_e( 'Import', 'kmd-auth' ); ?></h2>
	<p class="kmd-card__intro"><?php esc_html_e( 'Restore settings from a previously exported JSON file. This overwrites current settings.', 'kmd-auth' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" class="kmd-action-row">
		<input type="hidden" name="action" value="kmd_auth_import">
		<?php wp_nonce_field( 'kmd_auth_import' ); ?>
		<input type="file" name="kmd_auth_import_file" accept="application/json" required>
		<button type="submit" class="kmd-btn-admin"><?php esc_html_e( 'Import Settings', 'kmd-auth' ); ?></button>
	</form>
</div>

<div class="kmd-card kmd-card--danger">
	<h2><?php esc_html_e( 'Reset to Defaults', 'kmd-auth' ); ?></h2>
	<p class="kmd-card__intro"><?php esc_html_e( 'Resets every KMD Auth setting back to its default value. This cannot be undone.', 'kmd-auth' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Reset all KMD Auth settings to defaults? This cannot be undone.', 'kmd-auth' ) ); ?>');">
		<input type="hidden" name="action" value="kmd_auth_reset">
		<?php wp_nonce_field( 'kmd_auth_reset' ); ?>
		<button type="submit" class="kmd-btn-admin kmd-btn-admin--danger"><?php esc_html_e( 'Reset Everything', 'kmd-auth' ); ?></button>
	</form>
</div>
