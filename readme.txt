=== KMD Auth ===
Contributors: kmd
Tags: login, registration, authentication, google login, elementor
Requires at least: 6.7
Tested up to: 6.7
Requires PHP: 8.1
Stable tag: 1.0.0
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

* Three built-in, fully brandable templates (Split Screen, Split Testimonial, Aurora Serif)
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
2. Run `composer install` inside the plugin folder if a `vendor/autoload.php` file is not already present.
3. Activate the plugin.
4. Go to **KMD Auth → Dashboard** in the WordPress admin sidebar to choose a template and configure branding.
5. Visit `/login`, `/register`, or `/forgot-password` on your site — no page setup required.

== Frequently Asked Questions ==

= Does this replace my WordPress users with something else? =

No. Every account created or signed in through KMD Auth is a normal WordPress
user in `wp_users`/`wp_usermeta`. There are no custom database tables.

= Do I need to create pages for /login, /register, etc.? =

No. These are virtual routes the plugin intercepts directly. Real pages are
only needed if you want to edit an auth screen with a page builder like
Elementor — KMD Auth → Pages can create those for you.

= Can I use my own design instead of the built-in templates? =

Yes — three templates ship with full content/branding controls, and every
template renders through the same shared component system, so a custom
template only needs to change presentation, not logic.

= Does Google sign-in create duplicate accounts? =

No. It matches an existing account first by a stored Google ID, then by
email address, before creating a new user.

== Screenshots ==

1. Template 1 — Modern Split Screen
2. Template 2 — Split Testimonial
3. Template 3 — Aurora Serif
4. Admin dashboard
5. Template & branding settings with live preview

== Changelog ==

= 1.0.0 =
* First stable release.
* Three production templates, two of them newly adapted from reference designs, fully settings-driven (headings, colors, images, testimonials, CTAs, footer).
* Fully dynamic branding engine (logos, favicon, support links, wording, email sender identity).
* Redesigned admin: top-level "KMD Auth" menu, SaaS-style dashboard, per-page template override, import/export, system status, documentation.
* Developer hooks/filters and a `KMD_Auth` PHP API facade.
* RTL stylesheet, translation-ready strings throughout.

= 0.1.0 =
* Foundation architecture: router, theme isolation, UI component system, design system, settings architecture.

== Upgrade Notice ==

= 1.0.0 =
First stable release. If you customized Template 2 (Glass Card) or Template 3 (Minimal Mobile) directly, note those two templates have been replaced by Split Testimonial and Aurora Serif — reselect a template under KMD Auth → Templates after updating.
