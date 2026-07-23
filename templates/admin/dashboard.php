<?php
/**
 * @var array<string, mixed> $values
 * @var array<string, array{label:string, fields:array<string, mixed>}> $sections
 * @var string $active_tab
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="kmd-admin-app">
	<?php include __DIR__ . '/partials/sidebar.php'; ?>

	<main class="kmd-admin-main">
		<header class="kmd-admin-topbar">
			<div>
				<h1 class="kmd-admin-topbar__title"><?php esc_html_e( 'Dashboard', 'kmd-auth' ); ?></h1>
				<p><?php esc_html_e( 'Your authentication experience, at a glance.', 'kmd-auth' ); ?></p>
			</div>
		</header>

		<div class="kmd-admin-content" data-kmd-admin-content>
			<?php include __DIR__ . '/partials/dashboard-content.php'; ?>
		</div>
	</main>
</div>
