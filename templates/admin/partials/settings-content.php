<?php
/**
 * The tab's actual content — reused by the full-page render AND the AJAX
 * panel loader, so both share one source of markup.
 *
 * @var array<string, array{label:string, fields:array<string, array<string, mixed>>}> $sections
 * @var array<string, mixed> $values
 * @var string $active_tab
 * @var bool $is_custom_tab
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section = $sections[ $active_tab ];
?>
<?php if ( $is_custom_tab ) : ?>
	<?php
	$custom_tab_path = KMD_AUTH_PATH . 'templates/admin/tabs/' . $active_tab . '.php';

	if ( is_file( $custom_tab_path ) ) {
		include $custom_tab_path;
	}
	?>
<?php else : ?>
	<form
		method="post"
		action="options.php"
		class="kmd-card kmd-settings-form"
		data-kmd-settings-form
		data-kmd-settings-tab="<?php echo esc_attr( $active_tab ); ?>"
	>
		<?php settings_fields( 'kmd_auth' ); ?>
		<input type="hidden" name="kmd_auth_save_nonce" value="<?php echo esc_attr( wp_create_nonce( 'kmd_auth_save_settings' ) ); ?>">

		<?php foreach ( $section['fields'] as $key => $field ) : ?>
			<?php
			$name  = sprintf( 'kmd_auth_options[%s][%s]', $active_tab, $key );
			$value = $values[ $active_tab ][ $key ] ?? '';
			?>
			<div class="kmd-field-row">
				<div class="kmd-field-row__label">
					<label for="kmd-field-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
					<?php if ( ! empty( $field['description'] ) && 'url_map' !== $field['type'] ) : ?>
						<p class="kmd-field-row__hint"><?php echo esc_html( $field['description'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="kmd-field-row__control">
					<?php if ( 'checkbox' === $field['type'] ) : ?>
						<label class="kmd-toggle">
							<?php // Unchecked boxes submit nothing; the 0 is what lets a setting be switched off. ?>
							<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0">
							<input type="checkbox" class="kmd-toggle__input" id="kmd-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( $value, true ); ?>>
							<span class="kmd-toggle__track"><span class="kmd-toggle__thumb"></span></span>
						</label>
					<?php elseif ( 'select' === $field['type'] ) : ?>
						<select class="kmd-input" id="kmd-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>">
							<?php foreach ( $field['options'] as $option_value => $option_label ) : ?>
								<option value="<?php echo esc_attr( $option_value ); ?>" <?php selected( $value, $option_value ); ?>>
									<?php echo esc_html( $option_label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					<?php elseif ( 'color' === $field['type'] ) : ?>
						<input type="color" class="kmd-input kmd-input--color" id="kmd-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ?: '#6366f1' ); ?>">
					<?php elseif ( 'number' === $field['type'] ) : ?>
						<input type="number" class="kmd-input kmd-input--sm" min="<?php echo esc_attr( (string) ( $field['min'] ?? 0 ) ); ?>" id="kmd-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>">
					<?php elseif ( 'url' === $field['type'] ) : ?>
						<input type="url" class="kmd-input" id="kmd-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>">
					<?php elseif ( 'email' === $field['type'] ) : ?>
						<input type="email" class="kmd-input" id="kmd-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>">
					<?php elseif ( in_array( $field['type'], [ 'textarea', 'url_map' ], true ) ) : ?>
						<textarea class="kmd-input kmd-input--textarea" rows="4" id="kmd-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( (string) $value ); ?></textarea>
						<?php if ( 'url_map' === $field['type'] && ! empty( $field['description'] ) ) : ?>
							<p class="kmd-field-row__hint"><?php echo esc_html( $field['description'] ); ?></p>
						<?php endif; ?>
					<?php elseif ( 'media' === $field['type'] ) : ?>
						<div class="kmd-media-field">
							<input type="hidden" class="kmd-media-field__input" id="kmd-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>">
							<div class="kmd-media-field__preview" <?php echo '' === $value ? 'hidden' : ''; ?>>
								<img src="<?php echo esc_url( (string) $value ); ?>" alt="">
							</div>
							<button type="button" class="kmd-btn-admin kmd-btn-admin--sm kmd-media-field__choose"><?php esc_html_e( 'Choose Image', 'kmd-auth' ); ?></button>
							<button type="button" class="kmd-btn-admin kmd-btn-admin--sm kmd-btn-admin--ghost kmd-media-field__remove" <?php echo '' === $value ? 'hidden' : ''; ?>><?php esc_html_e( 'Remove', 'kmd-auth' ); ?></button>
						</div>
					<?php elseif ( 'oauth_group' === $field['type'] && null === kmd_auth()->container()->get( \KMDAuth\Services\OAuth\OAuthManager::class )->get( $key ) ) : ?>
						<span class="kmd-badge kmd-badge--muted"><?php esc_html_e( 'Not available yet', 'kmd-auth' ); ?></span>
					<?php elseif ( 'oauth_group' === $field['type'] ) : ?>
						<?php $group = is_array( $value ) ? $value : []; ?>
						<div class="kmd-oauth-group-fields">
							<?php if ( 'google' === $key ) : ?>
								<?php $google_provider = kmd_auth()->container()->get( \KMDAuth\Providers\Google\GoogleProvider::class ); ?>
								<p class="kmd-status-line">
									<strong><?php esc_html_e( 'Status:', 'kmd-auth' ); ?></strong>
									<?php if ( $google_provider->is_enabled() ) : ?>
										<span class="kmd-badge kmd-badge--success"><?php esc_html_e( 'Connected', 'kmd-auth' ); ?></span>
									<?php else : ?>
										<span class="kmd-badge kmd-badge--muted"><?php esc_html_e( 'Not configured', 'kmd-auth' ); ?></span>
									<?php endif; ?>
								</p>
							<?php endif; ?>
							<label class="kmd-toggle kmd-toggle--inline">
								<input type="hidden" name="<?php echo esc_attr( $name ); ?>[enabled]" value="0">
								<input type="checkbox" class="kmd-toggle__input" name="<?php echo esc_attr( $name ); ?>[enabled]" value="1" <?php checked( $group['enabled'] ?? false, true ); ?>>
								<span class="kmd-toggle__track"><span class="kmd-toggle__thumb"></span></span>
								<span><?php esc_html_e( 'Enabled', 'kmd-auth' ); ?></span>
							</label>

							<label class="kmd-oauth-group-fields__label" for="kmd-field-<?php echo esc_attr( $key ); ?>-client-id"><?php esc_html_e( 'Client ID', 'kmd-auth' ); ?></label>
							<input type="text" class="kmd-input" id="kmd-field-<?php echo esc_attr( $key ); ?>-client-id" name="<?php echo esc_attr( $name ); ?>[client_id]" value="<?php echo esc_attr( $group['client_id'] ?? '' ); ?>">

							<label class="kmd-oauth-group-fields__label" for="kmd-field-<?php echo esc_attr( $key ); ?>-client-secret"><?php esc_html_e( 'Client Secret', 'kmd-auth' ); ?></label>
							<input type="password" class="kmd-input" id="kmd-field-<?php echo esc_attr( $key ); ?>-client-secret" name="<?php echo esc_attr( $name ); ?>[client_secret]" value="<?php echo esc_attr( $group['client_secret'] ?? '' ); ?>">

							<label class="kmd-oauth-group-fields__label" for="kmd-field-<?php echo esc_attr( $key ); ?>-button-label"><?php esc_html_e( 'Button Label (optional)', 'kmd-auth' ); ?></label>
							<input type="text" class="kmd-input" id="kmd-field-<?php echo esc_attr( $key ); ?>-button-label" name="<?php echo esc_attr( $name ); ?>[button_label]" value="<?php echo esc_attr( $group['button_label'] ?? '' ); ?>" placeholder="<?php echo esc_attr( sprintf( /* translators: %s: provider name. */ __( 'Continue with %s', 'kmd-auth' ), ucfirst( $key ) ) ); ?>">

							<label class="kmd-inline-label">
								<?php esc_html_e( 'Display order:', 'kmd-auth' ); ?>
								<input type="number" class="kmd-input kmd-input--sm" name="<?php echo esc_attr( $name ); ?>[order]" value="<?php echo esc_attr( (string) ( $group['order'] ?? 1 ) ); ?>" min="1">
							</label>

							<?php if ( 'google' === $key ) : ?>
								<label class="kmd-oauth-group-fields__label"><?php esc_html_e( 'Google OAuth Callback URL', 'kmd-auth' ); ?></label>
								<input type="text" class="kmd-input" readonly onclick="this.select();" value="<?php echo esc_attr( $google_provider->callback_url() ); ?>">
								<div class="kmd-action-row">
									<button type="button" class="kmd-btn-admin kmd-btn-admin--sm" id="kmd-auth-test-google-config" data-nonce="<?php echo esc_attr( wp_create_nonce( 'kmd_auth_test_google_config' ) ); ?>">
										<?php esc_html_e( 'Test Configuration', 'kmd-auth' ); ?>
									</button>
									<span id="kmd-auth-test-google-config-result"></span>
								</div>
							<?php endif; ?>
						</div>
					<?php else : ?>
						<input type="text" class="kmd-input" id="kmd-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>">
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>

		<div class="kmd-settings-form__footer">
			<button type="submit" class="kmd-btn-admin kmd-btn-admin--primary">
				<?php esc_html_e( 'Save Changes', 'kmd-auth' ); ?>
			</button>
		</div>
	</form>
<?php endif; ?>
