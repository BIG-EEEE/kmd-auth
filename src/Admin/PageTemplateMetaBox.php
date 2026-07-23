<?php

declare( strict_types = 1 );

namespace KMDAuth\Admin;

use KMDAuth\Core\Registrable;
use KMDAuth\Templates\TemplateRegistry;

/**
 * Adds a "KMD Auth Template" meta box to pages/posts, letting an editor
 * force a specific template for any KMD Auth content on that one page —
 * read by ShortcodeManager::page_template_override() when no explicit
 * shortcode/widget/block attribute is set.
 */
final class PageTemplateMetaBox implements Registrable {

	private const META_KEY = '_kmd_auth_template';
	private const NONCE     = 'kmd_auth_template_meta';

	public function __construct( private readonly TemplateRegistry $templates ) {}

	public function register(): void {
		add_action( 'add_meta_boxes', [ $this, 'add_box' ] );
		add_action( 'save_post', [ $this, 'save' ] );
	}

	public function add_box(): void {
		foreach ( [ 'page', 'post' ] as $post_type ) {
			add_meta_box(
				'kmd-auth-template',
				__( 'KMD Auth Template', 'kmd-auth' ),
				[ $this, 'render' ],
				$post_type,
				'side'
			);
		}
	}

	public function render( \WP_Post $post ): void {
		wp_nonce_field( self::NONCE, self::NONCE . '_nonce' );

		$current = (string) get_post_meta( $post->ID, self::META_KEY, true );
		?>
		<label for="kmd-auth-template-select" class="screen-reader-text"><?php esc_html_e( 'KMD Auth Template', 'kmd-auth' ); ?></label>
		<select id="kmd-auth-template-select" name="<?php echo esc_attr( self::META_KEY ); ?>" style="width:100%;">
			<option value=""><?php esc_html_e( 'Site Default', 'kmd-auth' ); ?></option>
			<?php foreach ( $this->templates->all() as $key => $template ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current, $key ); ?>><?php echo esc_html( $template['label'] ); ?></option>
			<?php endforeach; ?>
		</select>
		<p class="description"><?php esc_html_e( 'Overrides the site-wide template for any KMD Auth shortcode/block on this page only.', 'kmd-auth' ); ?></p>
		<?php
	}

	public function save( int $post_id ): void {
		if ( ! isset( $_POST[ self::NONCE . '_nonce' ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE . '_nonce' ] ) ), self::NONCE ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$value = sanitize_key( (string) ( $_POST[ self::META_KEY ] ?? '' ) );

		if ( '' === $value ) {
			delete_post_meta( $post_id, self::META_KEY );
		} else {
			update_post_meta( $post_id, self::META_KEY, $value );
		}
	}
}
