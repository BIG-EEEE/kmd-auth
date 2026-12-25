<?php

declare( strict_types = 1 );

namespace KMDAuth\Blocks;

use KMDAuth\Assets\AssetLoader;
use KMDAuth\Core\Registrable;
use KMDAuth\Shortcodes\ShortcodeManager;
use KMDAuth\Templates\TemplateRegistry;

/**
 * Three dynamic (server-rendered) Gutenberg blocks — registered directly
 * via `register_block_type()` rather than a block.json + build step,
 * since there's no JSX/webpack pipeline in this plugin. The editor-side
 * script (assets/js/blocks.js) uses the same global `wp.*` objects
 * (@wordpress/block-editor, @wordpress/components) a build step would
 * otherwise bundle. Every block renders through
 * ShortcodeManager::render_instance() — the same engine as the
 * shortcodes and Elementor widgets.
 */
final class BlockManager implements Registrable {

	private const ATTRIBUTES = [
		'template'    => [ 'type' => 'string', 'default' => '' ],
		'redirect'    => [ 'type' => 'string', 'default' => '' ],
		'socialLogin' => [ 'type' => 'boolean', 'default' => true ],
		'className'   => [ 'type' => 'string', 'default' => '' ],
	];

	public function __construct(
		private readonly ShortcodeManager $renderer,
		private readonly AssetLoader $assets,
		private readonly TemplateRegistry $templates
	) {}

	public function register(): void {
		add_action( 'init', [ $this, 'register_blocks' ] );
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_editor_assets' ] );
	}

	public function register_blocks(): void {
		$mode = [ 'mode' => [ 'type' => 'string', 'default' => 'login' ] ];

		$this->register_block( 'kmd-auth/login', self::ATTRIBUTES, fn ( array $atts ): string => $this->render( 'login', $atts ) );
		$this->register_block( 'kmd-auth/register', self::ATTRIBUTES, fn ( array $atts ): string => $this->render( 'register', $atts ) );
		$this->register_block( 'kmd-auth/auth', self::ATTRIBUTES + $mode, fn ( array $atts ): string => $this->render( (string) ( $atts['mode'] ?? 'login' ), $atts ) );
	}

	/**
	 * @param array<string, array<string, mixed>> $attributes
	 */
	private function register_block( string $name, array $attributes, callable $render ): void {
		register_block_type(
			$name,
			[
				'api_version'          => 3,
				'attributes'           => $attributes,
				'render_callback'      => $render,
				'editor_style_handles' => $this->assets->style_handles(),
			]
		);
	}

	/**
	 * @param array<string, mixed> $atts
	 */
	private function render( string $mode, array $atts ): string {
		// Dynamic (render_callback-only) blocks get no automatic wrapper
		// class, so a unique class is generated here to scope the
		// "hide social login" override to this instance only — otherwise
		// two blocks with different toggle settings on the same page
		// would collide.
		$scope_class = 'kmd-block-' . substr( md5( wp_json_encode( $atts ) . microtime() ), 0, 10 );
		$classes     = trim( $scope_class . ' ' . (string) ( $atts['className'] ?? '' ) );

		$html = $this->renderer->render_instance(
			[
				'mode'     => $mode,
				'template' => (string) ( $atts['template'] ?? '' ),
				'redirect' => (string) ( $atts['redirect'] ?? '' ),
				'class'    => $classes,
			]
		);

		if ( empty( $atts['socialLogin'] ) ) {
			$html .= '<style>.' . esc_attr( $scope_class ) . ' .kmd-oauth-group, .' . esc_attr( $scope_class ) . ' .kmd-divider { display: none; }</style>';
		}

		return $html;
	}

	public function enqueue_editor_assets(): void {
		wp_enqueue_script(
			'kmd-auth-blocks',
			KMD_AUTH_URL . 'assets/js/blocks.js',
			[ 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ],
			KMD_AUTH_VERSION,
			true
		);

		$templates = [ [ 'label' => __( 'Site Default', 'kmd-auth' ), 'value' => '' ] ];

		foreach ( $this->templates->all() as $key => $template ) {
			$templates[] = [ 'label' => $template['label'], 'value' => $key ];
		}

		wp_localize_script( 'kmd-auth-blocks', 'KMDAuthBlocks', [ 'templates' => $templates ] );
		wp_set_script_translations( 'kmd-auth-blocks', 'kmd-auth' );
	}
}
