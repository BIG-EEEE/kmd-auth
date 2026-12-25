<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use KMDAuth\Shortcodes\ShortcodeManager;
use KMDAuth\Templates\TemplateRegistry;

/**
 * Shared plumbing for every KMD Auth Elementor widget: template/redirect
 * controls, the design controls (typography/background/border/shadow),
 * and rendering through ShortcodeManager::render_instance() — the exact
 * same engine the shortcodes and Gutenberg blocks use. No widget here
 * re-implements any auth logic; they only build props and hand off.
 */
abstract class BaseAuthWidget extends Widget_Base {

	/**
	 * Looked up rather than injected: Elementor creates every placed widget
	 * itself, as `new $class( $data, $args )`, so the constructor signature
	 * has to stay the one it inherits.
	 */
	protected function renderer(): ShortcodeManager {
		return kmd_auth()->container()->get( ShortcodeManager::class );
	}

	/**
	 * @return array<string, string>
	 */
	protected function template_options(): array {
		$templates = kmd_auth()->container()->get( TemplateRegistry::class )->all();

		return [ '' => __( 'Site Default', 'kmd-auth' ) ] + array_map( static fn ( array $template ): string => $template['label'], $templates );
	}

	public function get_categories() {
		return [ 'kmd-auth' ];
	}

	public function get_keywords() {
		return [ 'login', 'register', 'auth', 'kmd' ];
	}

	/**
	 * The `mode` value passed to ShortcodeManager::render_instance().
	 */
	abstract protected function mode(): string;

	protected function register_common_controls(): void {
		$this->start_controls_section(
			'kmd_content',
			[ 'label' => __( 'Content', 'kmd-auth' ), 'tab' => Controls_Manager::TAB_CONTENT ]
		);

		$this->add_control(
			'template',
			[
				'label'   => __( 'Template', 'kmd-auth' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => $this->template_options(),
			]
		);

		$this->add_control(
			'redirect',
			[
				'label'       => __( 'Redirect URL', 'kmd-auth' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'https://example.com/dashboard', 'kmd-auth' ),
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Renders a "show/hide" checkbox and returns the CSS selector to hide
	 * when it's off — the widget itself decides which selectors matter.
	 */
	protected function add_toggle( string $id, string $label, bool $default = true ): void {
		$this->add_control(
			$id,
			[
				'label'        => $label,
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'kmd-auth' ),
				'label_off'    => __( 'Hide', 'kmd-auth' ),
				'return_value' => 'yes',
				'default'      => $default ? 'yes' : '',
			]
		);
	}

	protected function register_style_controls(): void {
		$this->start_controls_section(
			'kmd_style',
			[ 'label' => __( 'Auth Card', 'kmd-auth' ), 'tab' => Controls_Manager::TAB_STYLE ]
		);

		$this->add_responsive_control(
			'kmd_padding',
			[
				'label'      => __( 'Padding', 'kmd-auth' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ '{{WRAPPER}} .kmd-layout__form-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'kmd_typography', 'selector' => '{{WRAPPER}} .kmd-form, {{WRAPPER}} .kmd-field__label' ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[ 'name' => 'kmd_background', 'types' => [ 'classic', 'gradient' ], 'selector' => '{{WRAPPER}} .kmd-layout__form-panel' ]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'kmd_border', 'selector' => '{{WRAPPER}} .kmd-layout__form-panel' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'kmd_shadow', 'selector' => '{{WRAPPER}} .kmd-layout__form-panel' ]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'kmd_button_style',
			[ 'label' => __( 'Button', 'kmd-auth' ), 'tab' => Controls_Manager::TAB_STYLE ]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'kmd_button_typography', 'selector' => '{{WRAPPER}} .kmd-btn' ]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'kmd_button_border', 'selector' => '{{WRAPPER}} .kmd-btn' ]
		);

		$this->end_controls_section();
	}

	/**
	 * @param string[] $hide_selectors CSS selectors (e.g. `.kmd-oauth-group`)
	 *   to hide for this instance only — scoped to Elementor's own unique
	 *   `.elementor-element-{id}` wrapper so two widgets with different
	 *   toggle settings on the same page never collide.
	 */
	protected function render_auth( array $hide_selectors = [] ): void {
		$settings = $this->get_settings_for_display();

		$html = $this->renderer()->render_instance(
			[
				'mode'     => $this->mode(),
				'template' => (string) ( $settings['template'] ?? '' ),
				'redirect' => (string) ( $settings['redirect'] ?? '' ),
				'class'    => 'kmd-elementor-widget',
			]
		);

		if ( ! empty( $hide_selectors ) ) {
			$scope = '.elementor-element-' . $this->get_id();
			$rules = array_map( static fn( string $selector ): string => $scope . ' ' . $selector . '{display:none;}', $hide_selectors );
			$html .= '<style>' . implode( "\n", $rules ) . '</style>';
		}

		echo $html; // phpcs:ignore -- pre-escaped, built entirely from our own render pipeline
	}
}
