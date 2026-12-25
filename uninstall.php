<?php

declare( strict_types = 1 );

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'kmd_auth_options' );
delete_metadata( 'post', 0, '_kmd_auth_template', '', true );
delete_metadata( 'user', 0, 'kmd_google_id', '', true );
delete_metadata( 'user', 0, 'kmd_google_avatar', '', true );
