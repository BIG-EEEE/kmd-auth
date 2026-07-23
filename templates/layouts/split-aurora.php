<?php
/**
 * Template 3 — Aurora Serif. An animated gradient/aurora panel on the
 * left with a serif quote, minimalist form on the right. Adapted from an
 * imported reference design; every piece of copy/imagery below comes
 * from the `marketing` and `wording` settings sections.
 *
 * @var string $form
 * @var \KMDAuth\UI\ComponentManager $components
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use KMDAuth\Core\AppearanceAttributes;
use KMDAuth\Core\MarketingContent;
use KMDAuth\Core\Wording;

$text      = ( new Wording() )->for_form( $form );
$marketing = ( new MarketingContent() )->get();
?>
<div class="kmd-layout kmd-layout--aurora">
	<div
		class="kmd-layout__marketing-panel kmd-marketing kmd-marketing--aurora"
		style="background-color:<?php echo esc_attr( $marketing['background_color'] ); ?>;"
	>
		<?php if ( '' !== $marketing['illustration_image'] ) : ?>
			<img src="<?php echo esc_url( $marketing['illustration_image'] ); ?>" alt="" class="kmd-marketing__illustration">
		<?php else : ?>
			<div class="kmd-aurora__blur" aria-hidden="true"></div>
		<?php endif; ?>

		<?php if ( '' !== $marketing['subheading'] ) : ?>
			<div class="kmd-aurora__eyebrow">
				<span><?php echo esc_html( $marketing['subheading'] ); ?></span>
				<span class="kmd-aurora__rule" aria-hidden="true"></span>
			</div>
		<?php endif; ?>

		<div class="kmd-aurora__content">
			<?php if ( '' !== $marketing['heading'] ) : ?>
				<h2 class="kmd-aurora__heading"><?php echo nl2br( esc_html( $marketing['heading'] ) ); // phpcs:ignore -- escaped, then nl2br for line breaks ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $marketing['description'] ) : ?>
				<p class="kmd-aurora__description"><?php echo esc_html( $marketing['description'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="kmd-layout__form-panel kmd-layout__form-panel--aurora">
		<div class="kmd-layout__form-inner">
			<?php echo $components->render( 'logo', [ 'url' => ( new AppearanceAttributes() )->logo_url() ] ); ?>
			<?php echo $components->render( 'heading', [ 'text' => $text['heading'], 'level' => 1 ] ); ?>
			<?php echo $components->render( 'subtitle', [ 'text' => $text['subheading'] ] ); ?>

			<?php include KMD_AUTH_PATH . 'templates/partials/auth-form.php'; ?>
		</div>
	</div>
</div>
