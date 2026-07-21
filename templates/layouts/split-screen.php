<?php
/**
 * Template 1 — Split Screen (SocietyHub Pro style). The default template.
 *
 * @var string $form
 * @var \KMDAuth\UI\ComponentManager $components
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use KMDAuth\Models\FeatureSlide;

$copy = [
	'login'           => [ 'title' => __( 'Welcome back', 'kmd-auth' ), 'subtitle' => __( 'Sign in to continue to your dashboard.', 'kmd-auth' ) ],
	'register'        => [ 'title' => __( 'Create your account', 'kmd-auth' ), 'subtitle' => __( 'Start your journey in a few seconds.', 'kmd-auth' ) ],
	'forgot-password' => [ 'title' => __( 'Forgot your password?', 'kmd-auth' ), 'subtitle' => __( 'We will send you a reset link.', 'kmd-auth' ) ],
	'reset-password'  => [ 'title' => __( 'Set a new password', 'kmd-auth' ), 'subtitle' => __( 'Make it strong and memorable.', 'kmd-auth' ) ],
];
$text = $copy[ $form ] ?? $copy['login'];

$slides = [
	new FeatureSlide( __( 'Built for teams', 'kmd-auth' ), __( 'Everything your community needs in one place.', 'kmd-auth' ), 'users' ),
	new FeatureSlide( __( 'Secure by default', 'kmd-auth' ), __( 'Enterprise-grade authentication out of the box.', 'kmd-auth' ), 'shield' ),
	new FeatureSlide( __( 'Beautiful by design', 'kmd-auth' ), __( 'A premium experience your members will love.', 'kmd-auth' ), 'sparkles' ),
];
?>
<div class="kmd-layout kmd-layout--split">
	<div class="kmd-layout__form-panel">
		<div class="kmd-layout__form-inner">
			<?php echo $components->render( 'logo', [ 'url' => ( new \KMDAuth\Core\AppearanceAttributes() )->logo_url() ] ); ?>
			<?php echo $components->render( 'heading', [ 'text' => $text['title'], 'level' => 1 ] ); ?>
			<?php echo $components->render( 'subtitle', [ 'text' => $text['subtitle'] ] ); ?>

			<?php include KMD_AUTH_PATH . 'templates/partials/auth-form.php'; ?>
		</div>
	</div>
	<div class="kmd-layout__marketing-panel">
		<?php echo $components->render( 'background_panel', [ 'content' => $components->render( 'feature_carousel', [ 'slides' => $slides ] ) ] ); ?>
	</div>
</div>
