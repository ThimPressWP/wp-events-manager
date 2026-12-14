<?php
/**
 * Shortcode injection tests.
 *
 * @package WPEMS\Tests\Unit\Security
 */

namespace WPEMS\Tests\Unit\Security;

use Brain\Monkey\Functions;
use WPEMS\Tests\Unit\TestCase;

/**
 * Request values echoed into page content must not carry shortcode syntax.
 */
class ShortcodeInjectionTest extends TestCase {

	/**
	 * It strips raw and entity-encoded brackets.
	 *
	 * @return void
	 */
	public function test_echo_value_cannot_form_shortcode(): void {
		Functions\when( 'add_action' )->justReturn( true );
		Functions\when( 'add_filter' )->justReturn( true );
		Functions\when( 'is_multisite' )->justReturn( false );
		require_once WPEMS_INC . 'wpems-core-functions.php';

		$this->assertSame( 'gallery', wpems_sanitize_echo_value( '[gallery]' ) );
		$this->assertSame( '#91;gallery#93;', wpems_sanitize_echo_value( '&#91;gallery&#93;' ) );
		$this->assertSame( 'john.doe@example.com', wpems_sanitize_echo_value( 'john.doe@example.com' ) );
	}
}
