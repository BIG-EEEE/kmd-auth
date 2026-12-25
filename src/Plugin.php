<?php

declare( strict_types = 1 );

namespace KMDAuth;

use KMDAuth\Admin\Assets as AdminAssets;
use KMDAuth\Admin\AdminAjaxController;
use KMDAuth\Admin\ImportExportController;
use KMDAuth\Admin\PagesController;
use KMDAuth\Admin\PageTemplateMetaBox;
use KMDAuth\Admin\SettingsPage;
use KMDAuth\Assets\AssetLoader;
use KMDAuth\Blocks\BlockManager;
use KMDAuth\Controllers\AuthPageController;
use KMDAuth\Controllers\ForgotPasswordController;
use KMDAuth\Controllers\LoginController;
use KMDAuth\Controllers\LogoutController;
use KMDAuth\Controllers\RegisterController;
use KMDAuth\Controllers\ResetPasswordController;
use KMDAuth\Core\AppearanceAttributes;
use KMDAuth\Core\AuthShell;
use KMDAuth\Core\ThemeIsolation;
use KMDAuth\Database\PageInstaller;
use KMDAuth\Frontend\AuthApp;
use KMDAuth\Frontend\PopupManager;
use KMDAuth\Middleware\RedirectManager;
use KMDAuth\Providers\Elementor\ElementorIntegration;
use KMDAuth\Providers\Google\GoogleAuthController;
use KMDAuth\Providers\Google\GoogleClient;
use KMDAuth\Providers\Google\GoogleProvider;
use KMDAuth\Renderer\TemplateRenderer;
use KMDAuth\Routing\Router;
use KMDAuth\Routing\UrlManager;
use KMDAuth\Services\Auth\LoginService;
use KMDAuth\Services\Auth\PasswordService;
use KMDAuth\Services\Auth\RedirectResolver;
use KMDAuth\Services\Auth\RegistrationService;
use KMDAuth\Services\Auth\SecurityService;
use KMDAuth\Services\Auth\SessionService;
use KMDAuth\Services\Auth\UserService;
use KMDAuth\Services\Auth\ValidationService;
use KMDAuth\Services\Container;
use KMDAuth\Services\Email\EmailService;
use KMDAuth\Services\OAuth\OAuthManager;
use KMDAuth\Settings\SettingsManager;
use KMDAuth\Shortcodes\ShortcodeManager;
use KMDAuth\Templates\TemplateRegistry;
use KMDAuth\UI\ComponentManager;

/**
 * Plugin composition root. Wires the service container and boots each
 * subsystem on `plugins_loaded`. Individual services know how to hook
 * themselves into WordPress via `Registrable::register()` — this class
 * only knows how to build and start them.
 */
final class Plugin {

	private static ?self $instance = null;

	private Container $container;

	private bool $booted = false;

	private function __construct() {
		$this->container = new Container();
	}

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function container(): Container {
		return $this->container;
	}

	public function boot(): void {
		if ( $this->booted ) {
			return;
		}

		$this->booted = true;

		$this->register_services();

		add_action( 'plugins_loaded', [ $this, 'load_textdomain' ] );
		add_action( 'plugins_loaded', [ $this, 'init_services' ] );
	}

	public function load_textdomain(): void {
		load_plugin_textdomain( 'kmd-auth', false, dirname( KMD_AUTH_BASENAME ) . '/languages' );
	}

	private function register_services(): void {
		$c = $this->container;

		$c->set( UrlManager::class, static fn (): UrlManager => new UrlManager() );
		$c->set( TemplateRegistry::class, static fn (): TemplateRegistry => new TemplateRegistry() );
		$c->set( ComponentManager::class, static fn (): ComponentManager => new ComponentManager() );

		$c->set(
			TemplateRenderer::class,
			static fn (): TemplateRenderer => new TemplateRenderer(
				$c->get( TemplateRegistry::class ),
				$c->get( ComponentManager::class )
			)
		);

		$c->set(
			AssetLoader::class,
			static fn (): AssetLoader => new AssetLoader( $c->get( UrlManager::class ) )
		);

		$c->set(
			AppearanceAttributes::class,
			static fn (): AppearanceAttributes => new AppearanceAttributes()
		);

		$c->set(
			AuthShell::class,
			static fn (): AuthShell => new AuthShell(
				$c->get( AssetLoader::class ),
				$c->get( AppearanceAttributes::class )
			)
		);

		$c->set(
			AuthPageController::class,
			static fn (): AuthPageController => new AuthPageController(
				$c->get( TemplateRenderer::class ),
				$c->get( AuthShell::class )
			)
		);

		$c->set(
			Router::class,
			static fn (): Router => new Router(
				$c->get( UrlManager::class ),
				$c->get( AuthPageController::class ),
				$c->get( LogoutController::class ),
				$c->get( OAuthManager::class )
			)
		);

		$c->set(
			ThemeIsolation::class,
			static fn (): ThemeIsolation => new ThemeIsolation( $c->get( UrlManager::class ) )
		);

		$c->set(
			RedirectManager::class,
			static fn (): RedirectManager => new RedirectManager( $c->get( UrlManager::class ) )
		);

		$c->set(
			AuthApp::class,
			static fn (): AuthApp => new AuthApp(
				$c->get( ThemeIsolation::class ),
				$c->get( Router::class ),
				$c->get( RedirectManager::class )
			)
		);

		$c->set(
			ShortcodeManager::class,
			static fn (): ShortcodeManager => new ShortcodeManager(
				$c->get( TemplateRenderer::class ),
				$c->get( AppearanceAttributes::class ),
				$c->get( AssetLoader::class )
			)
		);

		$c->set( SettingsManager::class, static fn (): SettingsManager => new SettingsManager() );

		$c->set(
			SettingsPage::class,
			static fn (): SettingsPage => new SettingsPage()
		);

		$c->set( AdminAssets::class, static fn (): AdminAssets => new AdminAssets() );

		$this->register_auth_services();
		$this->register_frontend_integrations();
	}

	private function register_frontend_integrations(): void {
		$c = $this->container;

		$c->set(
			PopupManager::class,
			static fn (): PopupManager => new PopupManager(
				$c->get( TemplateRenderer::class ),
				$c->get( AppearanceAttributes::class )
			)
		);

		$c->set(
			ElementorIntegration::class,
			static fn (): ElementorIntegration => new ElementorIntegration()
		);

		$c->set(
			BlockManager::class,
			static fn (): BlockManager => new BlockManager(
				$c->get( ShortcodeManager::class ),
				$c->get( AssetLoader::class ),
				$c->get( TemplateRegistry::class )
			)
		);

		$c->set( PageInstaller::class, static fn (): PageInstaller => new PageInstaller() );

		$c->set(
			PagesController::class,
			static fn (): PagesController => new PagesController( $c->get( PageInstaller::class ) )
		);

		$c->set(
			PageTemplateMetaBox::class,
			static fn (): PageTemplateMetaBox => new PageTemplateMetaBox( $c->get( TemplateRegistry::class ) )
		);

		$c->set( ImportExportController::class, static fn (): ImportExportController => new ImportExportController( $c->get( SettingsManager::class ) ) );

		$c->set(
			AdminAjaxController::class,
			static fn (): AdminAjaxController => new AdminAjaxController( $c->get( SettingsManager::class ) )
		);
	}

	private function register_auth_services(): void {
		$c = $this->container;

		$c->set( ValidationService::class, static fn (): ValidationService => new ValidationService() );
		$c->set( SecurityService::class, static fn (): SecurityService => new SecurityService() );
		$c->set( UserService::class, static fn (): UserService => new UserService() );
		$c->set( SessionService::class, static fn (): SessionService => new SessionService() );
		$c->set( RedirectResolver::class, static fn (): RedirectResolver => new RedirectResolver( $c->get( UrlManager::class ) ) );

		$c->set(
			LoginService::class,
			static fn (): LoginService => new LoginService( $c->get( SessionService::class ) )
		);

		$c->set(
			RegistrationService::class,
			static fn (): RegistrationService => new RegistrationService(
				$c->get( UserService::class ),
				$c->get( ValidationService::class ),
				$c->get( SessionService::class )
			)
		);

		$c->set(
			PasswordService::class,
			static fn (): PasswordService => new PasswordService( $c->get( UrlManager::class ) )
		);

		$c->set( EmailService::class, static fn (): EmailService => new EmailService() );

		$c->set(
			LoginController::class,
			static fn (): LoginController => new LoginController(
				$c->get( SecurityService::class ),
				$c->get( LoginService::class ),
				$c->get( ValidationService::class ),
				$c->get( RedirectResolver::class )
			)
		);

		$c->set(
			RegisterController::class,
			static fn (): RegisterController => new RegisterController(
				$c->get( SecurityService::class ),
				$c->get( RegistrationService::class ),
				$c->get( ValidationService::class ),
				$c->get( RedirectResolver::class )
			)
		);

		$c->set(
			ForgotPasswordController::class,
			static fn (): ForgotPasswordController => new ForgotPasswordController(
				$c->get( SecurityService::class ),
				$c->get( PasswordService::class )
			)
		);

		$c->set(
			ResetPasswordController::class,
			static fn (): ResetPasswordController => new ResetPasswordController(
				$c->get( SecurityService::class ),
				$c->get( PasswordService::class ),
				$c->get( ValidationService::class ),
				$c->get( UrlManager::class )
			)
		);

		$c->set(
			LogoutController::class,
			static fn (): LogoutController => new LogoutController(
				$c->get( SessionService::class ),
				$c->get( UrlManager::class )
			)
		);

		$this->register_oauth_services();
	}

	private function register_oauth_services(): void {
		$c = $this->container;

		$c->set( GoogleClient::class, static fn (): GoogleClient => new GoogleClient() );

		$c->set(
			GoogleAuthController::class,
			static fn (): GoogleAuthController => new GoogleAuthController(
				$c->get( GoogleClient::class ),
				$c->get( UserService::class ),
				$c->get( SessionService::class ),
				$c->get( UrlManager::class ),
				$c->get( RedirectResolver::class ),
				$c->get( LoginService::class )
			)
		);

		$c->set(
			GoogleProvider::class,
			static fn (): GoogleProvider => new GoogleProvider( $c->get( GoogleAuthController::class ) )
		);

		$c->set(
			OAuthManager::class,
			static function () use ( $c ): OAuthManager {
				$manager = new OAuthManager();
				$manager->register_provider( $c->get( GoogleProvider::class ) );

				return $manager;
			}
		);
	}

	public function init_services(): void {
		$c = $this->container;

		$c->get( AssetLoader::class )->register();
		$c->get( AuthApp::class )->register();
		$c->get( ShortcodeManager::class )->register();
		$c->get( SettingsManager::class )->register();
		$c->get( LoginService::class )->register();
		$c->get( PasswordService::class )->register();
		$c->get( EmailService::class )->register();
		$c->get( LoginController::class )->register();
		$c->get( RegisterController::class )->register();
		$c->get( ForgotPasswordController::class )->register();
		$c->get( ResetPasswordController::class )->register();
		$c->get( GoogleAuthController::class )->register();
		$c->get( PopupManager::class )->register();
		$c->get( ElementorIntegration::class )->register();
		$c->get( BlockManager::class )->register();

		if ( is_admin() ) {
			$c->get( SettingsPage::class )->register();
			$c->get( AdminAssets::class )->register();
			$c->get( PagesController::class )->register();
			$c->get( PageTemplateMetaBox::class )->register();
			$c->get( ImportExportController::class )->register();
			$c->get( AdminAjaxController::class )->register();
		}
	}
}
