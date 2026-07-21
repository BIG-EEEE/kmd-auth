<?php
/**
 * Shared OAuth button group — included from the login and register
 * branches of auth-form.php. Renders nothing if no provider is enabled.
 * Adding a new provider (Facebook, Apple, ...) later means registering
 * it with OAuthManager; this partial never needs to change.
 *
 * @var string $redirect_to
 * @var \KMDAuth\UI\ComponentManager $components
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$oauth_manager   = kmd_auth()->container()->get( \KMDAuth\Services\OAuth\OAuthManager::class );
$oauth_providers = $oauth_manager->enabled_providers();
?>
<?php if ( ! empty( $oauth_providers ) ) : ?>
	<?php echo $components->render( 'divider', [] ); ?>
	<div class="kmd-oauth-group">
		<?php foreach ( $oauth_providers as $id => $provider ) : ?>
			<?php
			echo $components->render(
				'oauth_button',
				[
					'provider' => $id,
					'label'    => sprintf(
						/* translators: %s: OAuth provider name. */
						__( 'Continue with %s', 'kmd-auth' ),
						$provider->label()
					),
					'enabled'  => true,
					'href'     => $oauth_manager->start_url( $id, $redirect_to ),
				]
			);
			?>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
