<?php
/**
 * Template 2 — Split Testimonial. Form on the left, a gradient marketing
 * panel with a testimonial and logo strip on the right. Adapted from an
 * imported reference design; every piece of copy/imagery below comes
 * from the `marketing` and `wording` settings sections — nothing here
 * is hardcoded content.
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
<div class="kmd-layout kmd-layout--testimonial">
	<div class="kmd-layout__form-panel">
		<div class="kmd-layout__form-inner">
			<?php echo $components->render( 'logo', [ 'url' => ( new AppearanceAttributes() )->logo_url() ] ); ?>
			<?php echo $components->render( 'heading', [ 'text' => $text['heading'], 'level' => 1 ] ); ?>
			<?php echo $components->render( 'subtitle', [ 'text' => $text['subheading'] ] ); ?>

			<?php include KMD_AUTH_PATH . 'templates/partials/auth-form.php'; ?>
		</div>
	</div>

	<div
		class="kmd-layout__marketing-panel kmd-marketing kmd-marketing--testimonial"
		style="background-image:linear-gradient(160deg, <?php echo esc_attr( $marketing['gradient_start'] ); ?>, <?php echo esc_attr( $marketing['gradient_end'] ); ?>);"
	>
		<?php if ( '' !== $marketing['heading'] ) : ?>
			<h2 class="kmd-marketing__heading"><?php echo esc_html( $marketing['heading'] ); ?></h2>
		<?php endif; ?>

		<?php if ( '' !== $marketing['testimonial']['quote'] ) : ?>
			<div class="kmd-marketing__quote-block">
				<div class="kmd-marketing__quote-mark" aria-hidden="true">&#8220;</div>
				<p class="kmd-marketing__quote"><?php echo esc_html( $marketing['testimonial']['quote'] ); ?></p>
				<div class="kmd-marketing__testimonial">
					<?php if ( '' !== $marketing['testimonial']['avatar'] ) : ?>
						<img src="<?php echo esc_url( $marketing['testimonial']['avatar'] ); ?>" alt="" class="kmd-marketing__avatar">
					<?php else : ?>
						<span class="kmd-marketing__avatar kmd-marketing__avatar--placeholder" aria-hidden="true"></span>
					<?php endif; ?>
					<div>
						<?php if ( '' !== $marketing['testimonial']['name'] ) : ?>
							<div class="kmd-marketing__testimonial-name"><?php echo esc_html( $marketing['testimonial']['name'] ); ?></div>
						<?php endif; ?>
						<?php if ( '' !== $marketing['testimonial']['role'] ) : ?>
							<div class="kmd-marketing__testimonial-role"><?php echo esc_html( $marketing['testimonial']['role'] ); ?></div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $marketing['logos'] ) ) : ?>
			<div class="kmd-marketing__logos">
				<?php if ( '' !== $marketing['logos_label'] ) : ?>
					<div class="kmd-marketing__logos-label">
						<span><?php echo esc_html( $marketing['logos_label'] ); ?></span>
						<span class="kmd-marketing__logos-rule" aria-hidden="true"></span>
					</div>
				<?php endif; ?>
				<div class="kmd-marketing__logos-grid">
					<?php foreach ( $marketing['logos'] as $logo ) : ?>
						<span class="kmd-marketing__logo"><?php echo esc_html( $logo ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
