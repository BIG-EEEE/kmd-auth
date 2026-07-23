<?php
/**
 * Template 1 — Modern Split Screen. The default template.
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
<div class="kmd-layout kmd-layout--split">
	<div class="kmd-layout__form-panel">
		<div class="kmd-layout__form-inner">
			<?php echo $components->render( 'logo', [ 'url' => ( new AppearanceAttributes() )->logo_url() ] ); ?>
			<?php echo $components->render( 'heading', [ 'text' => $text['heading'], 'level' => 1 ] ); ?>
			<?php echo $components->render( 'subtitle', [ 'text' => $text['subheading'] ] ); ?>

			<?php include KMD_AUTH_PATH . 'templates/partials/auth-form.php'; ?>
		</div>
	</div>
	<div class="kmd-layout__marketing-panel">
		<?php
		$panel_content = '';

		if ( '' !== $marketing['heading'] || '' !== $marketing['description'] ) {
			$panel_content .= '<div class="kmd-marketing__intro">';

			if ( '' !== $marketing['heading'] ) {
				$panel_content .= $components->render( 'heading', [ 'text' => $marketing['heading'], 'level' => 2 ] );
			}

			if ( '' !== $marketing['description'] ) {
				$panel_content .= $components->render( 'subtitle', [ 'text' => $marketing['description'] ] );
			}

			$panel_content .= '</div>';
		}

		$panel_content .= $components->render( 'feature_carousel', [ 'slides' => $marketing['slides'] ] );

		if ( '' !== $marketing['cta']['title'] ) {
			$panel_content .= sprintf(
				'<div class="kmd-marketing__cta"><h3>%1$s</h3><p>%2$s</p>%3$s</div>',
				esc_html( $marketing['cta']['title'] ),
				esc_html( $marketing['cta']['description'] ),
				'' !== $marketing['cta']['button_text']
					? sprintf( '<a class="kmd-btn kmd-btn--secondary" href="%1$s">%2$s</a>', esc_url( $marketing['cta']['button_link'] ), esc_html( $marketing['cta']['button_text'] ) )
					: ''
			);
		}

		echo $components->render( 'background_panel', [ 'content' => $panel_content ] ); // phpcs:ignore -- built entirely from already-escaped component output above
		?>
	</div>
</div>
