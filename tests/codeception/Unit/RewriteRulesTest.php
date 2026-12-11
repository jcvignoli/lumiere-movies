<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Lumiere\Alteration\Rewrite_Rules;
use Lumiere\Config\Get_Options;
use WP_Rewrite;

/**
 * Unit tests for {@see \Lumiere\Alteration\Rewrite_Rules}.
 */
class RewriteRulesTest extends \Codeception\Test\Unit {

	/**
	 * Reset globals before each test.
	 */
	protected function _before(): void {
		$GLOBALS['wp_options'] = [];
		$GLOBALS['wp_filters'] = [];
		$GLOBALS['wp_rewrite_rules_added'] = [];
		$GLOBALS['wp_rewrite_flushed'] = false;
	}

	/**
	 * Test lum_add_query_vars() appends Lumiere popup query var.
	 */
	public function test_lum_add_query_vars_appends_popup_string(): void {
		$rewrite_rules = new Rewrite_Rules();
		$result = $rewrite_rules->lum_add_query_vars( [ 'pagename', 'p' ] );

		$this->assertSame( [ 'pagename', 'p', Get_Options::LUM_POPUP_STRING ], $result );
	}

	/**
	 * Test lum_add_rewrite_rules() prepends Lumiere rewrite rules to WP_Rewrite rules.
	 */
	public function test_lum_add_rewrite_rules_prepends_lumiere_rules(): void {
		$wp_rewrite = new WP_Rewrite();
		$wp_rewrite->rules = [ 'existing/rule/?$' => 'index.php?p=1' ];

		$rewrite_rules = new Rewrite_Rules();
		$result = $rewrite_rules->lum_add_rewrite_rules( $wp_rewrite );

		foreach ( Get_Options::LUM_REWRITE_RULES as $pattern => $target ) {
			$this->assertArrayHasKey( $pattern, $result );
			$this->assertSame( $target, $result[ $pattern ] );
		}
		$this->assertArrayHasKey( 'existing/rule/?$', $result );
	}

	/**
	 * Test lum_add_rewrite_rules_if_admin() registers missing rules and flushes when DB rules lack Lumiere rules.
	 */
	public function test_lum_add_rewrite_rules_if_admin_adds_missing_rules_and_flushes(): void {
		$GLOBALS['wp_options']['rewrite_rules'] = [ 'existing/?$' => 'index.php?p=1' ];

		$rewrite_rules = new Rewrite_Rules();
		$added = $rewrite_rules->lum_add_rewrite_rules_if_admin();

		$this->assertSame( array_keys( Get_Options::LUM_REWRITE_RULES ), $added );
		$this->assertTrue( $GLOBALS['wp_rewrite_flushed'] );
		foreach ( Get_Options::LUM_REWRITE_RULES as $pattern => $target ) {
			$this->assertArrayHasKey( $pattern, $GLOBALS['wp_rewrite_rules_added'] );
			$this->assertSame( $target, $GLOBALS['wp_rewrite_rules_added'][ $pattern ]['query'] );
		}
	}
}
