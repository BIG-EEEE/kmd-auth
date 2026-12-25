<?php
declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_version;

$permalink_structure = get_option( 'permalink_structure' );
$google_provider      = kmd_auth()->container()->get( \KMDAuth\Providers\Google\GoogleProvider::class );

$rows = [
	__( 'PHP Version', 'kmd-auth' )          => PHP_VERSION,
	__( 'WordPress Version', 'kmd-auth' )    => $wp_version,
	__( 'Active Theme', 'kmd-auth' )         => wp_get_theme()->get( 'Name' ),
	__( 'Permalinks', 'kmd-auth' )           => '' !== $permalink_structure ? __( 'Pretty permalinks — required for /login style routes', 'kmd-auth' ) : __( 'Plain — /login style routes need pretty permalinks, so wp-admin keeps using wp-login.php', 'kmd-auth' ),
	__( 'REST API', 'kmd-auth' )             => function_exists( 'rest_get_url_prefix' ) ? __( 'Available', 'kmd-auth' ) : __( 'Unavailable', 'kmd-auth' ),
	__( 'Google OAuth', 'kmd-auth' )         => $google_provider->is_enabled() ? __( 'Connected', 'kmd-auth' ) : __( 'Not configured', 'kmd-auth' ),
	__( 'Outgoing Email (wp_mail)', 'kmd-auth' ) => function_exists( 'wp_mail' ) ? __( 'Available', 'kmd-auth' ) : __( 'Unavailable', 'kmd-auth' ),
	__( 'PHP Memory Limit', 'kmd-auth' )     => ini_get( 'memory_limit' ),
	__( 'Max Upload Size', 'kmd-auth' )      => size_format( wp_max_upload_size() ),
	__( 'KMD Auth Version', 'kmd-auth' )     => KMD_AUTH_VERSION,
];
?>
<div class="kmd-card">
	<h2><?php esc_html_e( 'Diagnostics', 'kmd-auth' ); ?></h2>
	<table class="kmd-table">
		<tbody>
			<?php foreach ( $rows as $label => $value ) : ?>
				<tr>
					<th scope="row"><?php echo esc_html( $label ); ?></th>
					<td><?php echo esc_html( (string) $value ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
