<?php

declare( strict_types = 1 );

namespace KMDAuth\Renderer;

use KMDAuth\Templates\TemplateRegistry;
use KMDAuth\UI\ComponentManager;
use KMDAuth\Views\View;

/**
 * Renders the active layout template's body markup for a given form.
 * Produces a content fragment only — the full standalone document is
 * assembled separately by the Authentication Shell.
 */
final class TemplateRenderer {

	public function __construct(
		private readonly TemplateRegistry $templates,
		private readonly ComponentManager $components
	) {}

	/**
	 * @param string $template_override Explicit template key (e.g. from a
	 *   shortcode/widget/block attribute), bypassing the global appearance
	 *   setting. Empty string means "use the site's configured template."
	 */
	public function render( string $form, string $template_override = '' ): string {
		$layout = '' !== $template_override
			? $this->templates->get( $template_override )
			: $this->templates->active();

		return View::render(
			$layout['path'],
			[
				'form'       => $form,
				'components' => $this->components,
			]
		);
	}
}
