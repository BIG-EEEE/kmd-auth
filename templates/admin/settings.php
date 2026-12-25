<?php
/**
 * @var array<string, array{label:string, fields:array<string, array<string, mixed>>}> $sections
 * @var array<string, mixed> $values
 * @var string $active_tab
 * @var bool $is_custom_tab
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section = $sections[ $active_tab ];
?>
<div class="kmd-admin-app">
	<?php include __DIR__ . '/partials/sidebar.php'; ?>

	<main class="kmd-admin-main">
		<header class="kmd-admin-topbar">
			<div>
				<h1 class="kmd-admin-topbar__title"><?php echo esc_html( $section['label'] ); ?></h1>
			</div>
		</header>

		<?php settings_errors(); // Outcome of a save made without JavaScript. ?>

		<div class="kmd-admin-content" data-kmd-admin-content>
			<?php include __DIR__ . '/partials/settings-content.php'; ?>
		</div>
	</main>
</div>
