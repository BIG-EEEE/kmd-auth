# KMD Auth — Hooks, Filters & Developer API

## Actions

| Hook | Fires | Args |
|---|---|---|
| `kmd_auth_before_login` | Before a login attempt is validated | `string $login` |
| `kmd_auth_after_login` | After a successful login (form or Google), session established | `WP_User $user` |
| `kmd_auth_before_register` | Before registration data is validated | `array $data` |
| `kmd_auth_after_register` | After a new account is created (form or Google) | `WP_User $user` |
| `kmd_auth_before_logout` | Before the current user is logged out | `WP_User\|null $user` |
| `kmd_auth_after_logout` | After logout | `WP_User\|null $user` |
| `kmd_auth_before_render` | Before a virtual auth route renders its document | `string $form` |
| `kmd_auth_after_render` | After a virtual auth route's document is assembled | `string $form` |

## Filters

| Filter | Purpose | Args | Default |
|---|---|---|---|
| `kmd_auth_login_redirect` | Final redirect URL after login | `string $url, WP_User $user` | Resolved by `RedirectResolver` |
| `kmd_auth_register_redirect` | Final redirect URL after registration | `string $url, WP_User $user` | Resolved by `RedirectResolver` |
| `kmd_auth_template` | Which template key is used to render a form | `string $key, string $context` | The requested/configured key |
| `kmd_auth_button_text` | Any button's visible label | `string $label, array $props` | The label passed to the component |
| `kmd_auth_user_is_disabled` | Whether a specific user should be blocked from signing in — through the plugin, `wp-login.php`, XML-RPC or Google | `bool $disabled, WP_User $user` | `false` |
| `kmd_auth_client_ip` | The visitor's IP address, as used for rate limiting. Behind a proxy or CDN, return the real address from a header **your proxy sets**; otherwise all visitors share one limit | `string $ip` | `$_SERVER['REMOTE_ADDR']` |

## Developer API — `KMD_Auth`

A thin static facade over the same services the plugin's own controllers use — nothing here duplicates authentication logic.

```php
KMD_Auth::login( string $login, string $password, bool $remember = false ); // WP_User|WP_Error
KMD_Auth::logout(): void;
KMD_Auth::register( array $data ); // WP_User|WP_Error
KMD_Auth::is_logged_in(): bool;
KMD_Auth::current_user(): ?WP_User;
KMD_Auth::redirect( string $url ): void; // validated, then exits
KMD_Auth::render( string $mode, array $args = [] ): string; // same engine as shortcodes/widgets/blocks
KMD_Auth::popup( string $mode = 'login', string $label = '' ): string; // trigger button markup
```

Passwords passed to `login()` and `register()` follow WordPress's own convention for `wp_signon()`: they are
expected **slashed**, as they arrive in `$_POST`. For a password from any other source, pass
`wp_slash( $password )`; it only matters if the password contains a quote or a backslash.

## Procedural helpers

```php
kmd_auth(): \KMDAuth\Plugin           // the composition root / DI container accessor
kmd_is_logged_in(): bool
kmd_current_user(): ?WP_User
kmd_user_can( string $capability ): bool
```
