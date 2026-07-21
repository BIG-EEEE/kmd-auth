<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\OAuth;

/**
 * Contract every OAuth provider (Google today, Facebook/Apple in future
 * milestones) implements. The Router and OAuthManager only ever talk to
 * this interface — no provider-specific logic lives outside its own
 * `src/Providers/<Name>/` folder.
 */
interface OAuthProviderInterface {

	public function id(): string;

	public function label(): string;

	public function is_configured(): bool;

	public function is_enabled(): bool;

	/** Virtual route path (no leading/trailing slash) that starts the flow. */
	public function start_path(): string;

	/** Virtual route path (no leading/trailing slash) the provider redirects back to. */
	public function callback_path(): string;

	/** Redirects the browser to the provider's consent screen, then exits. */
	public function start(): void;

	/** Processes the provider's redirect back, establishes a session, then exits. */
	public function handle_callback(): void;
}
