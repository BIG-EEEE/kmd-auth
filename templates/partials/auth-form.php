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

$redirect_to = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : '';
$oauth_error = isset( $_GET['kmd_oauth_error'] ) ? sanitize_key( wp_unslash( $_GET['kmd_oauth_error'] ) ) : '';
// Captured now, at page-load — by the time the form is AJAX-submitted the
// browser's own referer would just be this login page itself.
$referer = (string) wp_get_referer();
$wording = new \KMDAuth\Core\Wording();
?>
<?php if ( 'login' === $form ) : ?>
	<form class="kmd-form" method="post" novalidate data-kmd-auth-form="login">
		<div data-kmd-auth-alert><?php if ( '' !== $oauth_error ) : echo $components->render( 'alert', [ 'type' => 'error', 'message' => \KMDAuth\Providers\Google\GoogleAuthController::describe_error( $oauth_error ) ] ); endif; ?></div>
		<?php wp_nonce_field( 'kmd_auth', 'kmd_auth_nonce' ); ?>
		<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>">
		<input type="hidden" name="referer" value="<?php echo esc_attr( $referer ); ?>">
		<?php echo $components->render( 'text_input', [ 'name' => 'email', 'type' => 'email', 'label' => __( 'Email', 'kmd-auth' ), 'required' => true ] ); ?>
		<?php echo $components->render( 'password_input', [ 'name' => 'password', 'label' => __( 'Password', 'kmd-auth' ), 'required' => true ] ); ?>
		<div class="kmd-form__row">
			<?php echo $components->render( 'checkbox', [ 'name' => 'remember', 'label' => __( 'Remember me', 'kmd-auth' ) ] ); ?>
			<a class="kmd-link" href="<?php echo esc_url( ( new \KMDAuth\Routing\UrlManager() )->forgot_password_url() ); ?>"><?php esc_html_e( 'Forgot password?', 'kmd-auth' ); ?></a>
		</div>
		<?php echo $components->render( 'button', [ 'type' => 'submit', 'label' => $wording->button( 'sign_in_button' ), 'variant' => 'primary', 'full_width' => true ] ); ?>
	</form>
	<?php include KMD_AUTH_PATH . 'templates/partials/oauth-buttons.php'; ?>
	<?php echo $components->render( 'footer_links', [ 'links' => [ new \KMDAuth\Models\NavigationLink( __( 'Create an account', 'kmd-auth' ), ( new \KMDAuth\Routing\UrlManager() )->register_url() ) ] ] ); ?>
<?php elseif ( 'register' === $form ) : ?>
	<form class="kmd-form" method="post" novalidate data-kmd-auth-form="register">
		<div data-kmd-auth-alert></div>
		<?php wp_nonce_field( 'kmd_auth', 'kmd_auth_nonce' ); ?>
		<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>">
		<?php echo $components->render( 'text_input', [ 'name' => 'name', 'type' => 'text', 'label' => __( 'Full name', 'kmd-auth' ), 'required' => true ] ); ?>
		<?php echo $components->render( 'text_input', [ 'name' => 'username', 'type' => 'text', 'label' => __( 'Username', 'kmd-auth' ), 'required' => true ] ); ?>
		<?php echo $components->render( 'text_input', [ 'name' => 'email', 'type' => 'email', 'label' => __( 'Email', 'kmd-auth' ), 'required' => true ] ); ?>
		<?php echo $components->render( 'password_input', [ 'name' => 'password', 'label' => __( 'Password', 'kmd-auth' ), 'required' => true ] ); ?>
		<?php echo $components->render( 'password_input', [ 'name' => 'password_confirm', 'label' => __( 'Confirm password', 'kmd-auth' ), 'required' => true ] ); ?>
		<?php echo $components->render( 'button', [ 'type' => 'submit', 'label' => $wording->button( 'create_account_button' ), 'variant' => 'primary', 'full_width' => true ] ); ?>
	</form>
	<?php include KMD_AUTH_PATH . 'templates/partials/oauth-buttons.php'; ?>
	<?php echo $components->render( 'footer_links', [ 'links' => [ new \KMDAuth\Models\NavigationLink( __( 'Already have an account? Sign in', 'kmd-auth' ), ( new \KMDAuth\Routing\UrlManager() )->login_url() ) ] ] ); ?>
<?php elseif ( 'forgot-password' === $form ) : ?>
	<form class="kmd-form" method="post" novalidate data-kmd-auth-form="forgot-password">
		<div data-kmd-auth-alert></div>
		<?php wp_nonce_field( 'kmd_auth', 'kmd_auth_nonce' ); ?>
		<?php echo $components->render( 'text_input', [ 'name' => 'email', 'type' => 'email', 'label' => __( 'Email', 'kmd-auth' ), 'required' => true ] ); ?>
		<?php echo $components->render( 'button', [ 'type' => 'submit', 'label' => $wording->button( 'send_reset_link_button' ), 'variant' => 'primary', 'full_width' => true ] ); ?>
	</form>
	<?php echo $components->render( 'footer_links', [ 'links' => [ new \KMDAuth\Models\NavigationLink( __( 'Back to sign in', 'kmd-auth' ), ( new \KMDAuth\Routing\UrlManager() )->login_url() ) ] ] ); ?>
<?php elseif ( 'reset-password' === $form ) : ?>
	<?php
	$reset_key   = sanitize_text_field( wp_unslash( $_GET['key'] ?? '' ) );
	$reset_login = sanitize_text_field( wp_unslash( $_GET['login'] ?? '' ) );
	?>
	<?php if ( '' === $reset_key || '' === $reset_login ) : ?>
		<?php echo $components->render( 'alert', [ 'type' => 'error', 'message' => __( 'This reset link is invalid or has expired.', 'kmd-auth' ) ] ); ?>
		<?php echo $components->render( 'footer_links', [ 'links' => [ new \KMDAuth\Models\NavigationLink( __( 'Request a new link', 'kmd-auth' ), ( new \KMDAuth\Routing\UrlManager() )->forgot_password_url() ) ] ] ); ?>
	<?php else : ?>
		<form class="kmd-form" method="post" novalidate data-kmd-auth-form="reset-password">
			<div data-kmd-auth-alert></div>
			<?php wp_nonce_field( 'kmd_auth', 'kmd_auth_nonce' ); ?>
			<input type="hidden" name="key" value="<?php echo esc_attr( $reset_key ); ?>">
			<input type="hidden" name="login" value="<?php echo esc_attr( $reset_login ); ?>">
			<?php echo $components->render( 'password_input', [ 'name' => 'password', 'label' => __( 'New password', 'kmd-auth' ), 'required' => true ] ); ?>
			<?php echo $components->render( 'password_input', [ 'name' => 'password_confirm', 'label' => __( 'Confirm password', 'kmd-auth' ), 'required' => true ] ); ?>
			<?php echo $components->render( 'button', [ 'type' => 'submit', 'label' => $wording->button( 'reset_password_button' ), 'variant' => 'primary', 'full_width' => true ] ); ?>
		</form>
	<?php endif; ?>
<?php endif; ?>
