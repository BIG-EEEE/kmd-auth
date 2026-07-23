<?php

declare( strict_types = 1 );

namespace KMDAuth\Core;

use KMDAuth\Models\FeatureSlide;
use KMDAuth\Settings\SettingsManager;

/**
 * Parses the `marketing` settings section into structured content every
 * template's marketing/side panel reads from — the single place that
 * understands the "one per line" text formats, so no template file
 * duplicates that parsing.
 */
final class MarketingContent {

	/**
	 * @return array<string, mixed>
	 */
	public function get(): array {
		$m = SettingsManager::all()['marketing'];

		return [
			'heading'            => (string) $m['heading'],
			'subheading'         => (string) $m['subheading'],
			'description'        => (string) $m['description'],
			'background_image'   => (string) $m['background_image'],
			'background_color'   => (string) $m['background_color'],
			'gradient_start'     => (string) $m['gradient_start'],
			'gradient_end'       => (string) $m['gradient_end'],
			'overlay_opacity'    => max( 0, min( 100, (int) $m['overlay_opacity'] ) ),
			'illustration_image' => (string) $m['illustration_image'],
			'hero_image'         => (string) $m['hero_image'],
			'testimonial'        => [
				'quote'  => (string) $m['testimonial_quote'],
				'name'   => (string) $m['testimonial_name'],
				'role'   => (string) $m['testimonial_role'],
				'avatar' => (string) $m['testimonial_avatar'],
			],
			'logos_label'        => (string) $m['logos_label'],
			'logos'              => $this->parse_lines( (string) $m['logos'] ),
			'cta'                => [
				'title'       => (string) $m['cta_title'],
				'description' => (string) $m['cta_description'],
				'button_text' => (string) $m['cta_button_text'],
				'button_link' => (string) $m['cta_button_link'],
			],
			'slides'             => $this->parse_slides( (string) $m['slides'] ),
			'footer_text'        => (string) $m['footer_text'],
		];
	}

	public function gradient_css(): string {
		$content = $this->get();

		return sprintf( 'linear-gradient(160deg, %s, %s)', $content['gradient_start'], $content['gradient_end'] );
	}

	/**
	 * @return string[]
	 */
	private function parse_lines( string $raw ): array {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw ) ) ) );
	}

	/**
	 * @return FeatureSlide[]
	 */
	private function parse_slides( string $raw ): array {
		$slides = [];

		foreach ( $this->parse_lines( $raw ) as $line ) {
			$parts = explode( '::', $line );

			$slides[] = new FeatureSlide(
				trim( $parts[0] ?? '' ),
				trim( $parts[1] ?? '' ),
				'' !== trim( $parts[2] ?? '' ) ? trim( $parts[2] ) : 'sparkles'
			);
		}

		return $slides;
	}
}
