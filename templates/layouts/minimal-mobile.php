<?php
/**
 * Template 3 — Minimal Mobile App. Apple-inspired, large card, rounded.
 *
 * @var string $form
 * @var \KMDAuth\UI\ComponentManager $components
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$copy = [
	'login'           => [ 'title' => __( 'Sign in', 'kmd-auth' ), 'subtitle' => __( 'Welcome back.', 'kmd-auth' ) ],
	'register'        => [ 'title' => __( 'Sign up', 'kmd-auth' ), 'subtitle' => __( 'Create your account.', 'kmd-auth' ) ],
	'forgot-password' => [ 'title' => __( 'Reset password', 'kmd-auth' ), 'subtitle' => __( 'We will email you a link.', 'kmd-auth' ) ],
	'reset-password'  => [ 'title' => __( 'New password', 'kmd-auth' ), 'subtitle' => __( 'Choose something secure.', 'kmd-auth' ) ],
];
$text = $copy[ $form ] ?? $copy['login'];
?>
<div class="kmd-layout kmd-layout--minimal">
	<div class="kmd-minimal-card">
		<?php echo $components->render( 'logo', [ 'url' => ( new \KMDAuth\Core\AppearanceAttributes() )->logo_url() ] ); ?>
		<?php echo $components->render( 'heading', [ 'text' => $text['title'], 'level' => 1 ] ); ?>
		<?php echo $components->render( 'subtitle', [ 'text' => $text['subtitle'] ] ); ?>

		<?php include KMD_AUTH_PATH . 'templates/partials/auth-form.php'; ?>
	</div>
</div>
