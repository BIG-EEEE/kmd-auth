<?php
/**
 * @var array<string, mixed> $values
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pages = $values['pages'] ?? [];

$rows = [
	'login_page_id'    => __( 'Login Page', 'kmd-auth' ),
	'register_page_id' => __( 'Register Page', 'kmd-auth' ),
	'forgot_page_id'   => __( 'Forgot Password Page', 'kmd-auth' ),
];
?>
<div class="kmd-card">
	<p class="kmd-card__intro"><?php esc_html_e( 'KMD Auth works without any pages — /login, /register, etc. are virtual routes handled directly by the plugin. Create real WordPress pages here only if you want to edit the auth screens with a page builder like Elementor, which needs an actual page to attach to.', 'kmd-auth' ); ?></p>

	<?php if ( isset( $_GET['kmd_pages_created'] ) ) : ?>
		<div class="kmd-notice kmd-notice--success"><?php esc_html_e( 'Pages created.', 'kmd-auth' ); ?></div>
	<?php endif; ?>

	<table class="kmd-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Page', 'kmd-auth' ); ?></th>
				<th><?php esc_html_e( 'Status', 'kmd-auth' ); ?></th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $rows as $key => $label ) : ?>
				<?php
				$page_id = (int) ( $pages[ $key ] ?? 0 );
				$post    = $page_id > 0 ? get_post( $page_id ) : null;
				?>
				<tr>
					<td><?php echo esc_html( $label ); ?></td>
					<td>
						<?php if ( $post ) : ?>
							<span class="kmd-badge kmd-badge--success"><?php esc_html_e( 'Created', 'kmd-auth' ); ?></span>
						<?php else : ?>
							<span class="kmd-badge kmd-badge--muted"><?php esc_html_e( 'Not created', 'kmd-auth' ); ?></span>
						<?php endif; ?>
					</td>
					<td>
						<?php if ( $post ) : ?>
							<a href="<?php echo esc_url( get_edit_post_link( $page_id ) ); ?>"><?php esc_html_e( 'Edit', 'kmd-auth' ); ?></a>
							&nbsp;|&nbsp;
							<a href="<?php echo esc_url( get_permalink( $page_id ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View', 'kmd-auth' ); ?></a>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="kmd-action-row" style="margin-top:16px;">
		<input type="hidden" name="action" value="kmd_auth_create_pages">
		<?php wp_nonce_field( 'kmd_auth_create_pages' ); ?>
		<button type="submit" class="kmd-btn-admin kmd-btn-admin--primary"><?php esc_html_e( 'Create / Refresh Pages', 'kmd-auth' ); ?></button>
	</form>
</div>
