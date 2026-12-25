<?php
/**
 * Shared form markup for every layout template. Submission is handled by
 * assets/js/auth-forms.js via AJAX against the controllers in
 * src/Controllers/ — nothing here processes `$_POST` directly.
 *
 * @var string $form
 * @var \KMDAuth\UI\ComponentManager $components
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use KMDAuth\Core\Wording;
use KMDAuth\Models\NavigationLink;
use KMDAuth\Providers\Google\GoogleAuthController;
use KMDAuth\Routing\UrlManager;
use KMDAuth\Settings\SettingsManager;

$redirect_to = isset( $_GET['redirect_to'] ) && is_string( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : '';
$oauth_error = isset( $_GET['kmd_oauth_error'] ) && is_string( $_GET['kmd_oauth_error'] ) ? sanitize_key( wp_unslash( $_GET['kmd_oauth_error'] ) ) : '';
// Captured now, at page-load — by the time the form is AJAX-submitted the
// browser's own referer would just be this login page itself.
$referer = (string) wp_get_referer();
$wording = new Wording();
$urls    = new UrlManager();
$general = SettingsManager::all()['general'];

$registration_open = (bool) $general['registration_enabled'];

// Someone sent here from a protected page should still end up there if
// they switch between signing in and signing up.
$keep_redirect = static fn ( string $url ): string => '' !== $redirect_to ? add_query_arg( 'redirect_to', rawurlencode( $redirect_to ), $url ) : $url;

// Not wp_nonce_field(): its fixed `id` would repeat for every form on the page.
$nonce_field = sprintf( '<input type="hidden" name="kmd_auth_nonce" value="%s">', esc_attr( wp_create_nonce( 'kmd_auth' ) ) );
?>
<?php if ( 'login' === $form ) : ?>
	<form class="kmd-form" method="post" novalidate data-kmd-auth-form="login">
		<div data-kmd-auth-alert><?php if ( '' !== $oauth_error ) : echo $components->render( 'alert', [ 'type' => 'error', 'message' => GoogleAuthController::describe_error( $oauth_error ) ] ); endif; ?></div>
		<?php echo $nonce_field; // phpcs:ignore -- escaped above ?>
		<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>">
		<input type="hidden" name="referer" value="<?php echo esc_attr( $referer ); ?>">
		<?php if ( $general['allow_username_login'] ) : ?>
			<?php echo $components->render( 'text_input', [ 'name' => 'email', 'type' => 'text', 'label' => __( 'Email or username', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'username' ] ); ?>
		<?php else : ?>
			<?php echo $components->render( 'text_input', [ 'name' => 'email', 'type' => 'email', 'label' => __( 'Email', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'username' ] ); ?>
		<?php endif; ?>
		<?php echo $components->render( 'password_input', [ 'name' => 'password', 'label' => __( 'Password', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'current-password' ] ); ?>
		<div class="kmd-form__row">
			<?php echo $components->render( 'checkbox', [ 'name' => 'remember', 'label' => __( 'Remember me', 'kmd-auth' ) ] ); ?>
			<a class="kmd-link" href="<?php echo esc_url( $urls->forgot_password_url() ); ?>"><?php esc_html_e( 'Forgot password?', 'kmd-auth' ); ?></a>
		</div>
		<?php echo $components->render( 'button', [ 'type' => 'submit', 'label' => $wording->button( 'sign_in_button' ), 'variant' => 'primary', 'full_width' => true ] ); ?>
	</form>
	<?php include KMD_AUTH_PATH . 'templates/partials/oauth-buttons.php'; ?>
	<?php if ( $registration_open ) : ?>
		<?php echo $components->render( 'footer_links', [ 'links' => [ new NavigationLink( __( 'Create an account', 'kmd-auth' ), $keep_redirect( $urls->register_url() ) ) ] ] ); ?>
	<?php endif; ?>
<?php elseif ( 'register' === $form && ! $registration_open ) : ?>
	<?php echo $components->render( 'alert', [ 'type' => 'info', 'message' => __( 'New account registration is currently closed.', 'kmd-auth' ) ] ); ?>
	<?php echo $components->render( 'footer_links', [ 'links' => [ new NavigationLink( __( 'Back to sign in', 'kmd-auth' ), $keep_redirect( $urls->login_url() ) ) ] ] ); ?>
<?php elseif ( 'register' === $form ) : ?>
	<form class="kmd-form" method="post" novalidate data-kmd-auth-form="register">
		<div data-kmd-auth-alert></div>
		<?php echo $nonce_field; // phpcs:ignore -- escaped above ?>
		<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>">
		<?php echo $components->render( 'text_input', [ 'name' => 'name', 'type' => 'text', 'label' => __( 'Full name', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'name' ] ); ?>
		<?php if ( ! $general['generate_username_from_email'] ) : ?>
			<?php echo $components->render( 'text_input', [ 'name' => 'username', 'type' => 'text', 'label' => __( 'Username', 'kmd-auth' ), 'autocomplete' => 'username' ] ); ?>
		<?php endif; ?>
		<?php echo $components->render( 'text_input', [ 'name' => 'email', 'type' => 'email', 'label' => __( 'Email', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'email' ] ); ?>
		<?php echo $components->render( 'password_input', [ 'name' => 'password', 'label' => __( 'Password', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'new-password' ] ); ?>
		<?php echo $components->render( 'password_input', [ 'name' => 'password_confirm', 'label' => __( 'Confirm password', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'new-password' ] ); ?>
		<?php echo $components->render( 'button', [ 'type' => 'submit', 'label' => $wording->button( 'create_account_button' ), 'variant' => 'primary', 'full_width' => true ] ); ?>
	</form>
	<?php include KMD_AUTH_PATH . 'templates/partials/oauth-buttons.php'; ?>
	<?php echo $components->render( 'footer_links', [ 'links' => [ new NavigationLink( __( 'Already have an account? Sign in', 'kmd-auth' ), $keep_redirect( $urls->login_url() ) ) ] ] ); ?>
<?php elseif ( 'forgot-password' === $form ) : ?>
	<form class="kmd-form" method="post" novalidate data-kmd-auth-form="forgot-password">
		<div data-kmd-auth-alert></div>
		<?php echo $nonce_field; // phpcs:ignore -- escaped above ?>
		<?php echo $components->render( 'text_input', [ 'name' => 'email', 'type' => 'email', 'label' => __( 'Email', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'email' ] ); ?>
		<?php echo $components->render( 'button', [ 'type' => 'submit', 'label' => $wording->button( 'send_reset_link_button' ), 'variant' => 'primary', 'full_width' => true ] ); ?>
	</form>
	<?php echo $components->render( 'footer_links', [ 'links' => [ new NavigationLink( __( 'Back to sign in', 'kmd-auth' ), $urls->login_url() ) ] ] ); ?>
<?php elseif ( 'reset-password' === $form ) : ?>
	<?php
	$reset_key   = isset( $_GET['key'] ) && is_string( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : '';
	$reset_login = isset( $_GET['login'] ) && is_string( $_GET['login'] ) ? sanitize_text_field( wp_unslash( $_GET['login'] ) ) : '';
	?>
	<?php if ( '' === $reset_key || '' === $reset_login ) : ?>
		<?php echo $components->render( 'alert', [ 'type' => 'error', 'message' => __( 'This reset link is invalid or has expired.', 'kmd-auth' ) ] ); ?>
		<?php echo $components->render( 'footer_links', [ 'links' => [ new NavigationLink( __( 'Request a new link', 'kmd-auth' ), $urls->forgot_password_url() ) ] ] ); ?>
	<?php else : ?>
		<form class="kmd-form" method="post" novalidate data-kmd-auth-form="reset-password">
			<div data-kmd-auth-alert></div>
			<?php echo $nonce_field; // phpcs:ignore -- escaped above ?>
			<input type="hidden" name="key" value="<?php echo esc_attr( $reset_key ); ?>">
			<input type="hidden" name="login" value="<?php echo esc_attr( $reset_login ); ?>">
			<?php echo $components->render( 'password_input', [ 'name' => 'password', 'label' => __( 'New password', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'new-password' ] ); ?>
			<?php echo $components->render( 'password_input', [ 'name' => 'password_confirm', 'label' => __( 'Confirm password', 'kmd-auth' ), 'required' => true, 'autocomplete' => 'new-password' ] ); ?>
			<?php echo $components->render( 'button', [ 'type' => 'submit', 'label' => $wording->button( 'reset_password_button' ), 'variant' => 'primary', 'full_width' => true ] ); ?>
		</form>
	<?php endif; ?>
<?php endif; ?>
<?php
$branding   = SettingsManager::all()['branding'];
$fine_print = array_filter( [ (string) $branding['footer_text'], (string) $branding['copyright_text'] ], 'strlen' );
?>
<?php if ( $fine_print ) : ?>
	<div class="kmd-fine-print">
		<?php foreach ( $fine_print as $line ) : ?>
			<p><?php echo esc_html( $line ); ?></p>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
