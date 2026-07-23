<?php

declare( strict_types = 1 );

namespace KMDAuth\Core;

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
			'background_color'   => (string) $m['background_color'],
			'gradient_start'     => (string) $m['gradient_start'],
			'gradient_end'       => (string) $m['gradient_end'],
			'illustration_image' => (string) $m['illustration_image'],
			'testimonial'        => [
				'quote'  => (string) $m['testimonial_quote'],
				'name'   => (string) $m['testimonial_name'],
				'role'   => (string) $m['testimonial_role'],
				'avatar' => (string) $m['testimonial_avatar'],
			],
			'logos_label'        => (string) $m['logos_label'],
			'logos'              => $this->parse_lines( (string) $m['logos'] ),
		];
	}

	/**
	 * @return string[]
	 */
	private function parse_lines( string $raw ): array {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw ) ) ) );
	}
}
