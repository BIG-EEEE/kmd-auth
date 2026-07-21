<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;
use KMDAuth\Models\FeatureSlide;

final class FeatureCarousel implements Component {

	public function render( array $props = [] ): string {
		$slides = $props['slides'] ?? [];

		if ( empty( $slides ) ) {
			return '';
		}

		$card  = new FeatureCard();
		$items = '';

		foreach ( $slides as $index => $slide ) {
			$title       = $slide instanceof FeatureSlide ? $slide->title : (string) ( $slide['title'] ?? '' );
			$description = $slide instanceof FeatureSlide ? $slide->description : (string) ( $slide['description'] ?? '' );
			$icon        = $slide instanceof FeatureSlide ? $slide->icon : (string) ( $slide['icon'] ?? 'sparkles' );
			$active      = 0 === $index ? ' is-active' : '';

			$items .= sprintf(
				'<div class="kmd-carousel__slide%s">%s</div>',
				$active,
				$card->render( [ 'title' => $title, 'description' => $description, 'icon' => $icon ] )
			);
		}

		return sprintf( '<div class="kmd-carousel" data-kmd-carousel>%s</div>', $items );
	}
}
