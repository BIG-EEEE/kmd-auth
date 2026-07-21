<?php
/**
 * @var array<string, array{label:string, fields:array<string, array<string, mixed>>}> $sections
 * @var array<string, mixed> $values
 * @var string $active_tab
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap kmd-auth-settings">
	<h1><?php esc_html_e( 'KMD Auth Settings', 'kmd-auth' ); ?></h1>

	<h2 class="nav-tab-wrapper">
		<?php foreach ( $sections as $key => $section ) : ?>
			<a
				href="<?php echo esc_url( add_query_arg( [ 'page' => 'kmd-auth', 'tab' => $key ], admin_url( 'options-general.php' ) ) ); ?>"
				class="nav-tab <?php echo $active_tab === $key ? 'nav-tab-active' : ''; ?>"
			><?php echo esc_html( $section['label'] ); ?></a>
		<?php endforeach; ?>
	</h2>

	<form method="post" action="options.php">
		<?php settings_fields( 'kmd_auth' ); ?>
		<?php $section = $sections[ $active_tab ]; ?>

		<table class="form-table" role="presentation">
			<?php foreach ( $section['fields'] as $key => $field ) : ?>
				<?php
				$name  = sprintf( 'kmd_auth_options[%s][%s]', $active_tab, $key );
				$value = $values[ $active_tab ][ $key ] ?? '';
				?>
				<tr>
					<th scope="row"><label><?php echo esc_html( $field['label'] ); ?></label></th>
					<td>
						<?php if ( 'checkbox' === $field['type'] ) : ?>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( $value, true ); ?>>
								<?php esc_html_e( 'Enabled', 'kmd-auth' ); ?>
							</label>
						<?php elseif ( 'select' === $field['type'] ) : ?>
							<select name="<?php echo esc_attr( $name ); ?>">
								<?php foreach ( $field['options'] as $option_value => $option_label ) : ?>
									<option value="<?php echo esc_attr( $option_value ); ?>" <?php selected( $value, $option_value ); ?>>
										<?php echo esc_html( $option_label ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						<?php elseif ( 'color' === $field['type'] ) : ?>
							<input type="color" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ?: '#6366f1' ); ?>">
						<?php elseif ( 'number' === $field['type'] ) : ?>
							<input type="number" class="small-text" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>">
						<?php elseif ( 'url' === $field['type'] ) : ?>
							<input type="url" class="regular-text" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>">
						<?php elseif ( 'oauth_group' === $field['type'] ) : ?>
							<?php $group = is_array( $value ) ? $value : []; ?>
							<?php if ( 'google' === $key ) : ?>
								<?php $google_provider = kmd_auth()->container()->get( \KMDAuth\Providers\Google\GoogleProvider::class ); ?>
								<p>
									<strong><?php esc_html_e( 'Status:', 'kmd-auth' ); ?></strong>
									<?php if ( $google_provider->is_enabled() ) : ?>
										<span style="color:#16a34a;"><?php esc_html_e( 'Connected', 'kmd-auth' ); ?></span>
									<?php else : ?>
										<span style="color:#dc2626;"><?php esc_html_e( 'Not configured', 'kmd-auth' ); ?></span>
									<?php endif; ?>
								</p>
							<?php endif; ?>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[enabled]" value="1" <?php checked( $group['enabled'] ?? false, true ); ?>>
								<?php esc_html_e( 'Enabled', 'kmd-auth' ); ?>
							</label>
							<br>
							<input type="text" class="regular-text" name="<?php echo esc_attr( $name ); ?>[client_id]" value="<?php echo esc_attr( $group['client_id'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Client ID', 'kmd-auth' ); ?>">
							<br>
							<input type="password" class="regular-text" name="<?php echo esc_attr( $name ); ?>[client_secret]" value="<?php echo esc_attr( $group['client_secret'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Client Secret', 'kmd-auth' ); ?>">
							<?php if ( 'google' === $key ) : ?>
								<p>
									<label><?php esc_html_e( 'Google OAuth Callback URL', 'kmd-auth' ); ?></label><br>
									<input type="text" class="regular-text" readonly onclick="this.select();" value="<?php echo esc_attr( $google_provider->callback_url() ); ?>">
								</p>
								<p>
									<button type="button" class="button" id="kmd-auth-test-google-config" data-nonce="<?php echo esc_attr( wp_create_nonce( 'kmd_auth_test_google_config' ) ); ?>">
										<?php esc_html_e( 'Test Configuration', 'kmd-auth' ); ?>
									</button>
									<span id="kmd-auth-test-google-config-result"></span>
								</p>
							<?php endif; ?>
						<?php else : ?>
							<input type="text" class="regular-text" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>">
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</table>

		<?php submit_button(); ?>
	</form>
</div>
