=== KMD Auth ===
Contributors: kmd
Tags: login, registration, authentication, google login, elementor
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A premium, SaaS-grade authentication experience for WordPress — native login, registration, password recovery, Google sign-in, and full page-builder integration.

== Description ==

KMD Auth replaces the default WordPress login, registration, and password
recovery screens with a fully custom, theme-independent authentication
experience — inspired by products like Clerk, Linear, and Stripe — while
using **native WordPress users and authentication APIs** underneath. No
separate user database, no custom tables.

= Highlights =

* Two built-in, fully brandable templates (Split Testimonial, Aurora Serif)
* Native login, registration, forgot/reset password, and logout via `wp_signon()`, `wp_insert_user()`, and core's password-reset primitives
* Google sign-in (OAuth 2.0 authorization code flow), architected to support Facebook/Apple in future releases
* Place authentication anywhere: shortcodes, native Elementor widgets, Gutenberg blocks, or an auth popup triggerable from any button
* Every color, font, logo, heading, and piece of marketing copy is configurable — nothing is hardcoded
* Role-based and "return to previous page" redirects
* Rate limiting, nonces, and no user-enumeration on password reset
* Developer hooks/filters and a `KMD_Auth` PHP API for custom integrations
* RTL-ready, translation-ready, accessible (keyboard nav, ARIA, reduced-motion support)

= Shortcodes =

`[kmd_auth mode="login" template="1" redirect="/dashboard" class="my-class"]`

Also available: `[kmd_login]`, `[kmd_register]`, `[kmd_forgot_password]`, `[kmd_reset_password]`, `[kmd_logout]`.

= Developer API =

See `docs/HOOKS.md` in the plugin folder for the full list of actions, filters, and the `KMD_Auth` static API class.

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/kmd-auth`, or install through the WordPress plugins screen.
2. Activate the plugin.
3. Go to **KMD Auth → Dashboard** in the WordPress admin sidebar to choose a template and configure branding.
4. Visit `/login`, `/register`, or `/forgot-password` on your site — no page setup required. Pretty permalinks must be enabled (Settings → Permalinks, anything but "Plain").

Activating the plugin opens registration at `/register`, whatever Settings → General → Membership says. Turn it off under KMD Auth → General if you don't want public sign-ups.

== Frequently Asked Questions ==

= Does this replace my WordPress users with something else? =

No. Every account created or signed in through KMD Auth is a normal WordPress
user in `wp_users`/`wp_usermeta`. There are no custom database tables.

= Do I need to create pages for /login, /register, etc.? =

No. These are virtual routes the plugin intercepts directly. Real pages are
only needed if you want to edit an auth screen with a page builder like
Elementor — KMD Auth → Pages can create those for you.

= I'm locked out. How do I reach the normal WordPress login? =

Visit `/wp-login.php?kmd_bypass=1`. This works as long as "Administrator
Emergency Bypass" is enabled, which it is by default.

= Can I use my own design instead of the built-in templates? =

Yes — both templates ship with full content/branding controls, and every
template renders through the same shared component system, so a custom
template only needs to change presentation, not logic.

= Does Google sign-in create duplicate accounts? =

No. It matches an existing account first by a stored Google ID, then by
email address, before creating a new user.

== Screenshots ==

1. Template 1 — Split Testimonial
2. Template 2 — Aurora Serif
3. Admin dashboard
4. Template & branding settings with live preview

== Changelog ==

= 1.0.1 =
* Fixed: auth pages were served with a 404 status. They now return 200 and are never cached.
* Fixed: Google sign-in and "sign in after registration" didn't actually sign the user in.
* Fixed: settings toggles couldn't be switched off.
* Fixed: the Elementor widgets never registered, and block previews failed in the editor.
* Fixed: accent color, button style and corner radius had no visible effect.
* Fixed: popup layout, dashboard shortcuts, duplicate field ids, and redirects to URLs containing `&`.
* Fixed: sender name/email, wording fallbacks, footer text and the emergency bypass now do what their settings say.
* Security: Google sign-in is tied to the browser that started it, and respects closed registration and disabled accounts.
* Security: disabled accounts are also blocked on wp-login.php and XML-RPC.
* Security: signing in to one account no longer resets the attempt limit for others, and login errors no longer reveal whether an account exists.
* Security: links on other sites can't sign users out; `/logout` asks for confirmation instead.
* Security: every setting is validated when saved or imported.
* Changed: Composer is no longer needed to run the plugin.
* Added: `kmd_auth_client_ip` filter.

= 1.0.0 =
* First stable release.
* Two production templates, adapted from reference designs, fully settings-driven (headings, colors, images, testimonials, logo strip).
* Fully dynamic branding engine (logo, favicon, support links, wording, email sender identity).
* Redesigned admin: top-level "KMD Auth" menu, SaaS-style dashboard, per-page template override, import/export, system status, documentation.
* Developer hooks/filters and a `KMD_Auth` PHP API facade.
* RTL stylesheet, translation-ready strings throughout.

= 0.1.0 =
* Foundation architecture: router, theme isolation, UI component system, design system, settings architecture.

== Upgrade Notice ==

= 1.0.1 =
Security and reliability fixes. Settings that had no effect before (accent color, button style, corner radius, email sender) now apply, so check your sign-in page after updating.

= 1.0.0 =
First stable release. If you customized the old "Modern Split Screen" template directly, note it has been retired — reselect Split Testimonial or Aurora Serif under KMD Auth → Templates after updating.
