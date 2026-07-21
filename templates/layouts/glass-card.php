<?php
/**
 * Template 2 — Centered Glass Card. Dark, glassmorphism, floating shapes.
 *
 * @var string $form
 * @var \KMDAuth\UI\ComponentManager $components
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$copy = [
	'login'           => [ 'title' => __( 'Welcome back', 'kmd-auth' ), 'subtitle' => __( 'Sign in to continue.', 'kmd-auth' ) ],
	'register'        => [ 'title' => __( 'Create your account', 'kmd-auth' ), 'subtitle' => __( 'Start your journey in a few seconds.', 'kmd-auth' ) ],
	'forgot-password' => [ 'title' => __( 'Forgot your password?', 'kmd-auth' ), 'subtitle' => __( 'We will send you a reset link.', 'kmd-auth' ) ],
	'reset-password'  => [ 'title' => __( 'Set a new password', 'kmd-auth' ), 'subtitle' => __( 'Make it strong and memorable.', 'kmd-auth' ) ],
];
$text = $copy[ $form ] ?? $copy['login'];
?>
<div class="kmd-layout kmd-layout--glass">
	<div class="kmd-layout__shape kmd-layout__shape--one" aria-hidden="true"></div>
	<div class="kmd-layout__shape kmd-layout__shape--two" aria-hidden="true"></div>
	<div class="kmd-layout__shape kmd-layout__shape--three" aria-hidden="true"></div>

	<div class="kmd-glass-card">
		<?php echo $components->render( 'logo', [ 'url' => ( new \KMDAuth\Core\AppearanceAttributes() )->logo_url() ] ); ?>
		<?php echo $components->render( 'heading', [ 'text' => $text['title'], 'level' => 1 ] ); ?>
		<?php echo $components->render( 'subtitle', [ 'text' => $text['subtitle'] ] ); ?>

		<?php include KMD_AUTH_PATH . 'templates/partials/auth-form.php'; ?>
	</div>
</div>
