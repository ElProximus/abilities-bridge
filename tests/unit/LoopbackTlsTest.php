<?php
/**
 * Regression tests for the chat-job loopback TLS hardening.
 *
 * @package Abilities_Bridge
 */

use Brain\Monkey;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Loopback TLS tests.
 */
final class LoopbackTlsTest extends TestCase {

	/**
	 * Stored option value.
	 *
	 * @var mixed
	 */
	private $option = false;

	/**
	 * Scheduled probe events.
	 *
	 * @var int
	 */
	private $scheduled = 0;

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
		$this->option    = false;
		$this->scheduled = 0;
		$test            = $this;
		Functions\when( 'admin_url' )->justReturn( 'https://example.test/wp-admin/admin-ajax.php' );
		Functions\when( 'wp_parse_url' )->alias( 'parse_url' );
		Functions\when( 'get_option' )->alias(
			static function () use ( $test ) {
				return $test->option_value();
			}
		);
		Functions\when( 'wp_next_scheduled' )->justReturn( false );
		Functions\when( 'wp_schedule_single_event' )->alias(
			static function () use ( $test ) {
				$test->bump();
				return true;
			}
		);
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	/**
	 * Current fake option value.
	 *
	 * @return mixed
	 */
	public function option_value() {
		return $this->option;
	}

	/**
	 * Count a scheduled probe.
	 */
	public function bump() {
		++$this->scheduled;
	}

	/**
	 * Redirects are never followed on a token-carrying loopback.
	 */
	public function test_loopback_never_follows_redirects() {
		$this->assertSame( 0, Abilities_Bridge_Chat_Job_Runner::loopback_request_args()['redirection'] );
	}

	/**
	 * Unknown state: core default (false) now, probe scheduled in the background.
	 */
	public function test_unknown_state_uses_core_default_and_schedules_probe() {
		$this->assertFalse( Abilities_Bridge_Chat_Job_Runner::loopback_sslverify() );
		$this->assertSame( 1, $this->scheduled );
	}

	/**
	 * A fresh successful probe turns verification on.
	 */
	public function test_verified_site_verifies() {
		$this->option = array(
			'verified' => true,
			'checked'  => time() - 60,
		);
		$this->assertTrue( Abilities_Bridge_Chat_Job_Runner::loopback_sslverify() );
		$this->assertSame( 0, $this->scheduled );
	}

	/**
	 * A self-signed site keeps the core default instead of breaking.
	 */
	public function test_unverifiable_site_keeps_core_default() {
		$this->option = array(
			'verified' => false,
			'checked'  => time() - 60,
		);
		$this->assertFalse( Abilities_Bridge_Chat_Job_Runner::loopback_sslverify() );
		$this->assertSame( 0, $this->scheduled );
	}

	/**
	 * A week-old good result is re-checked, and keeps verifying meanwhile.
	 */
	public function test_stale_verified_result_keeps_verifying_while_rechecked() {
		$this->option = array(
			'verified' => true,
			'checked'  => time() - 8 * DAY_IN_SECONDS,
		);
		$this->assertTrue( Abilities_Bridge_Chat_Job_Runner::loopback_sslverify() );
		$this->assertSame( 1, $this->scheduled );
	}

	/**
	 * A week-old failed result is re-checked and keeps the core default.
	 */
	public function test_stale_unverified_result_is_rechecked() {
		$this->option = array(
			'verified' => false,
			'checked'  => time() - 8 * DAY_IN_SECONDS,
		);
		$this->assertFalse( Abilities_Bridge_Chat_Job_Runner::loopback_sslverify() );
		$this->assertSame( 1, $this->scheduled );
	}

	/**
	 * Plain-HTTP sites never schedule a TLS probe.
	 */
	public function test_http_site_skips_probe() {
		Functions\when( 'admin_url' )->justReturn( 'http://example.test/wp-admin/admin-ajax.php' );
		Abilities_Bridge_Chat_Job_Runner::loopback_sslverify();
		$this->assertSame( 0, $this->scheduled );
	}
}
