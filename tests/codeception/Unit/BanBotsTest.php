<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Exception;
use Lumiere\Tools\Ban_Bots;

/**
 * Unit tests for {@see \Lumiere\Tools\Ban_Bots}.
 */
class BanBotsTest extends \Codeception\Test\Unit {

	/**
	 * Reset superglobals before each test.
	 */
	protected function _before(): void {
		$_SERVER = [];
		$GLOBALS['is_user_logged_in'] = false;
	}

	/**
	 * Test maybe_ban_bots_general() allows legitimate visitors.
	 */
	public function test_maybe_ban_bots_general_allows_normal_visitor(): void {
		$_SERVER['REMOTE_ADDR'] = '192.0.2.10';
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36';

		$ban_bots = new Ban_Bots();
		$ban_bots->maybe_ban_bots_general();

		$this->assertTrue( true );
	}

	/**
	 * Test maybe_ban_bots_general() bans blacklisted IP addresses.
	 */
	public function test_maybe_ban_bots_general_bans_blacklisted_ip(): void {
		$_SERVER['REMOTE_ADDR'] = '47.76.35.19';
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0';

		$this->expectException( Exception::class );
		$this->expectExceptionMessage( 'wp_die called:' );

		( new Ban_Bots() )->maybe_ban_bots_general();
	}

	/**
	 * Test maybe_ban_bots_general() bans blacklisted user agents case-insensitively.
	 */
	public function test_maybe_ban_bots_general_bans_blacklisted_user_agent(): void {
		$_SERVER['REMOTE_ADDR'] = '192.0.2.10';
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (compatible; GPTBot/1.0)';

		$this->expectException( Exception::class );
		$this->expectExceptionMessage( 'wp_die called:' );

		( new Ban_Bots() )->maybe_ban_bots_general();
	}

	/**
	 * Test maybe_ban_noreferrer() bans anonymous requests without HTTP_REFERER.
	 */
	public function test_maybe_ban_noreferrer_bans_anonymous_without_referer(): void {
		$GLOBALS['is_user_logged_in'] = false;

		$this->expectException( Exception::class );
		$this->expectExceptionMessage( 'wp_die called:' );

		( new Ban_Bots() )->maybe_ban_noreferrer();
	}

	/**
	 * Test maybe_ban_noreferrer() allows logged-in users even without HTTP_REFERER.
	 */
	public function test_maybe_ban_noreferrer_allows_logged_in_user_without_referer(): void {
		$GLOBALS['is_user_logged_in'] = true;

		( new Ban_Bots() )->maybe_ban_noreferrer();
		$this->assertTrue( true );
	}

	/**
	 * Test maybe_ban_noreferrer() allows anonymous requests when HTTP_REFERER is set.
	 */
	public function test_maybe_ban_noreferrer_allows_visitor_with_referer(): void {
		$GLOBALS['is_user_logged_in'] = false;
		$_SERVER['HTTP_REFERER'] = 'https://example.org/movie/';

		( new Ban_Bots() )->maybe_ban_noreferrer();
		$this->assertTrue( true );
	}
}
