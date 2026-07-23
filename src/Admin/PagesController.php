<?php

declare( strict_types = 1 );

namespace KMDAuth\Admin;

use KMDAuth\Core\Registrable;
use KMDAuth\Database\PageInstaller;

final class PagesController implements Registrable {

	public function __construct( private readonly PageInstaller $pages ) {}

	public function register(): void {
		add_action( 'admin_post_kmd_auth_create_pages', [ $this, 'handle' ] );
	}

	public function handle(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'kmd-auth' ) );
		}

		check_admin_referer( 'kmd_auth_create_pages' );

		$this->pages->create_pages();

		wp_safe_redirect(
			add_query_arg(
				[ 'page' => SettingsPage::MENU_SLUG . '-pages', 'kmd_pages_created' => '1' ],
				admin_url( 'admin.php' )
			)
		);
		exit;
	}
}
