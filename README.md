# KMD Auth

A WordPress plugin that replaces the default login, registration and password-recovery screens with a custom,
theme-independent authentication experience. It uses **native WordPress users and authentication APIs**
underneath: no separate user database and no custom tables.

**Version:** `1.0.1`

## Screenshots

Running on a live WordPress site (Split Testimonial template, fully branded through the plugin settings):

| Sign in | Create account |
|---|---|
| ![Sign in screen](docs/screenshots/login.png) | ![Create account screen](docs/screenshots/register.png) |

## Features

- **Two brandable templates:** Split Testimonial and Aurora Serif.
- **Native auth flows:** login, registration, forgot/reset password and logout, built on `wp_signon()`,
  `wp_insert_user()` and core's password-reset functions.
- **Google sign-in** (OAuth 2.0 authorization code flow), structured so other providers can be added later.
- **Use it anywhere:** shortcodes, Elementor widgets, Gutenberg blocks, or a popup opened from any button.
- **Fully configurable:** colors, fonts, logo, headings and marketing copy are all settings, not hardcoded.
- **Redirects:** role-based, or back to the previous page.
- **Security:** rate limiting, nonces, and no user enumeration on password reset.
- **Developer API:** actions, filters and a `KMD_Auth` PHP class. See [`docs/HOOKS.md`](docs/HOOKS.md).
- **RTL- and translation-ready**, with keyboard navigation, ARIA labels and reduced-motion support.

## Requirements

- WordPress 6.7 or newer
- PHP 8.1 or newer

## Installation

1. Copy the plugin folder to `/wp-content/plugins/kmd-auth`.
2. Activate the plugin. There is no build step; `composer install` is optional and only swaps in Composer's
   optimized autoloader.
3. Open **KMD Auth → Dashboard** in the admin sidebar to pick a template and set your branding.
4. Visit `/login`, `/register` or `/forgot-password`. No page setup is needed, because these are virtual
   routes the plugin handles itself. They need pretty permalinks (**Settings → Permalinks**, anything but
   "Plain").

Activating the plugin opens registration at `/register`, whatever **Settings → General → Membership** says.
Turn it off under **KMD Auth → General** if you don't want public sign-ups.

### Locked out?

While **Redirect wp-login.php** is on, `/wp-login.php?kmd_bypass=1` still shows WordPress's own login form.
The **Administrator Emergency Bypass** setting controls this.

## Shortcodes

```
[kmd_auth mode="login" template="1" redirect="/dashboard" class="my-class"]
```

Also available: `[kmd_login]`, `[kmd_register]`, `[kmd_forgot_password]`, `[kmd_reset_password]`, `[kmd_logout]`.

## Documentation

- [`docs/HOOKS.md`](docs/HOOKS.md): actions, filters and the `KMD_Auth` API
- [`readme.txt`](readme.txt): WordPress plugin readme with FAQ

## License

GPL-2.0-or-later. See the header in [`kmd-auth.php`](kmd-auth.php).
