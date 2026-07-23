<?php
declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$docs_url    = (string) \KMDAuth\Settings\SettingsManager::get( 'branding', 'docs_url', '' );
$support_url = (string) \KMDAuth\Settings\SettingsManager::get( 'branding', 'support_url', '' );
$support_email = (string) \KMDAuth\Settings\SettingsManager::get( 'branding', 'support_email', '' );
?>
<div class="kmd-card">
	<h2><?php esc_html_e( 'Documentation', 'kmd-auth' ); ?></h2>
	<p class="kmd-card__intro"><?php esc_html_e( 'Shortcodes: [kmd_auth mode="login|register|forgot|reset" template="1|2|3" redirect="/dashboard" class="my-class"], plus [kmd_login], [kmd_register], [kmd_forgot_password], [kmd_reset_password], [kmd_logout].', 'kmd-auth' ); ?></p>
	<p class="kmd-card__intro"><?php esc_html_e( 'Elementor: drag in "KMD Login Form", "KMD Register Form", "KMD Forgot Password", or "KMD Auth Container" from the KMD Auth widget category.', 'kmd-auth' ); ?></p>
	<p class="kmd-card__intro"><?php esc_html_e( 'Gutenberg: insert the "KMD Login", "KMD Register", or "KMD Auth" block.', 'kmd-auth' ); ?></p>
	<p class="kmd-card__intro"><?php esc_html_e( 'Developer hooks/filters and the KMD_Auth API class are documented in docs/HOOKS.md inside the plugin folder.', 'kmd-auth' ); ?></p>
	<?php if ( '' !== $docs_url ) : ?>
		<p><a class="kmd-btn-admin kmd-btn-admin--primary" href="<?php echo esc_url( $docs_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Full Documentation', 'kmd-auth' ); ?></a></p>
	<?php endif; ?>
</div>

<?php if ( '' !== $support_url || '' !== $support_email ) : ?>
	<div class="kmd-card">
		<h2><?php esc_html_e( 'Support', 'kmd-auth' ); ?></h2>
		<?php if ( '' !== $support_url ) : ?>
			<p><a href="<?php echo esc_url( $support_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $support_url ); ?></a></p>
		<?php endif; ?>
		<?php if ( '' !== $support_email ) : ?>
			<p><a href="mailto:<?php echo esc_attr( $support_email ); ?>"><?php echo esc_html( $support_email ); ?></a></p>
		<?php endif; ?>
	</div>
<?php endif; ?>
