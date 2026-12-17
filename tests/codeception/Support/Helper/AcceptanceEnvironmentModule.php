<?php

declare( strict_types = 1 );

namespace Tests\Support\Helper;

use Codeception\Module;

/**
 * Abstract base Codeception module for Local and Remote acceptance environments.
 *
 * Subclasses must define REMOTE_OR_LOCAL, ADMIN_POST_ID_TESTS,
 * ADMIN_POST_AUTOTITLEWIDGET_ID, and BAN_BOTS_MSG constants.
 */
abstract class AcceptanceEnvironmentModule extends Module {

	/**
	 * Environment identifier: 'local' or 'remote'
	 */
	protected const REMOTE_OR_LOCAL = '';

	/**
	 * Admin edit URL for the main test post
	 */
	protected const ADMIN_POST_ID_TESTS = '';

	/**
	 * Admin edit URL for the auto-title widget test post
	 */
	protected const ADMIN_POST_AUTOTITLEWIDGET_ID = '';

	/**
	 * Expected bot-ban message in this environment
	 */
	protected const BAN_BOTS_MSG = '';

	/**
	 * Base WordPress URL
	 */
	public string $baseUrl = '';

	/**
	 * Root filesystem path to WordPress
	 */
	public string $basePath = '';

	/**
	 * Constructor
	 */
	public function __construct() {
		$env_key        = strtoupper( static::REMOTE_OR_LOCAL );
		$this->baseUrl  = (string) ( $_ENV[ 'TEST_' . $env_key . '_WP_URL' ] ?? '' );
		$this->basePath = (string) ( $_ENV[ 'WP_ROOT_' . $env_key . '_FOLDER' ] ?? '' );
	}

	/**
	 * Get the base WordPress URL for the active environment
	 */
	public function getCustomBaseUrl(): string {
		return $this->baseUrl;
	}

	/**
	 * Get the WordPress root filesystem path for the active environment
	 */
	public function getCustomBasePath(): string {
		return $this->basePath;
	}

	/**
	 * Get the active environment identifier ('local' or 'remote')
	 */
	public function getRemoteOrLocal(): string {
		return static::REMOTE_OR_LOCAL;
	}

	/**
	 * Get the admin edit URL for the main test post
	 */
	public function getAdminPostIdTests(): string {
		return static::ADMIN_POST_ID_TESTS;
	}

	/**
	 * Get the admin edit URL for the auto-title widget test post
	 */
	public function getAdminPostAutotitleWidgetId(): string {
		return static::ADMIN_POST_AUTOTITLEWIDGET_ID;
	}

	/**
	 * Get the expected bot-ban message for the active environment
	 */
	public function getBanBotsMsg(): string {
		return static::BAN_BOTS_MSG;
	}
}
