<?php
/**
 * Regression tests for the model catalog and the request shapes it drives.
 *
 * @package Abilities_Bridge
 */

use Brain\Monkey;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Model catalog tests.
 */
final class ModelCatalogTest extends TestCase {

	/**
	 * Captured wp_remote_post() arguments.
	 *
	 * @var array|null
	 */
	private $captured = null;

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
		Functions\stubTranslationFunctions();
		Functions\when( 'get_option' )->alias(
			static function ( $name, $default = false ) {
				if ( 'abilities_bridge_api_key' === $name ) {
					return 'test-key';
				}
				if ( 'abilities_bridge_system_prompt' === $name ) {
					return 'System prompt.';
				}
				return $default;
			}
		);
		$this->captured = null;
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	/**
	 * Every entry is complete and points at a known provider and group.
	 */
	public function test_entries_are_complete() {
		foreach ( Abilities_Bridge_Model_Catalog::models() as $id => $entry ) {
			foreach ( array( 'label', 'name', 'provider', 'group', 'input_limit', 'output_limit' ) as $key ) {
				$this->assertArrayHasKey( $key, $entry, "$id is missing $key" );
			}
			$this->assertContains( $entry['provider'], array( 'anthropic', 'openai' ), $id );
			$this->assertContains( $entry['group'], Abilities_Bridge_Model_Catalog::GROUP_ORDER, $id );
			$this->assertStringNotContainsStringIgnoringCase( 'most capable', $entry['label'], $id );
		}
	}

	/**
	 * The picker leads with Recommended, Premium, Economical for each provider.
	 */
	public function test_picker_order() {
		$claude = array_keys( Abilities_Bridge_Model_Catalog::for_provider( 'anthropic' ) );
		$openai = array_keys( Abilities_Bridge_Model_Catalog::for_provider( 'openai' ) );

		$this->assertSame( array( 'claude-opus-5-5', 'claude-fable-5-2', 'claude-sonnet-5-5' ), array_slice( $claude, 0, 3 ) );
		$this->assertSame( array( 'gpt-6.2-sol', 'gpt-6.3-astra', 'gpt-6-luna' ), array_slice( $openai, 0, 3 ) );
	}

	/**
	 * Every model selectable in 1.4.2 is still selectable, so no saved choice
	 * silently falls back to the default.
	 */
	public function test_previous_models_stay_selectable() {
		$claude = Abilities_Bridge_Model_Catalog::for_provider( 'anthropic' );
		$openai = Abilities_Bridge_Model_Catalog::for_provider( 'openai' );

		foreach ( array( 'claude-opus-5', 'claude-fable-5-1', 'claude-sonnet-5', 'claude-fable-5', 'claude-opus-4-8', 'claude-opus-4-7', 'claude-opus-4-6', 'claude-sonnet-4-6', 'claude-haiku-4-5-20251001' ) as $id ) {
			$this->assertArrayHasKey( $id, $claude );
		}
		foreach ( array( 'gpt-5.6-terra', 'gpt-6-astra', 'gpt-5.6-sol', 'gpt-5.6-luna', 'gpt-5.5', 'gpt-5.4', 'gpt-5.2', 'gpt-5.1', 'gpt-5' ) as $id ) {
			$this->assertArrayHasKey( $id, $openai );
		}
	}

	/**
	 * Defaults are the Recommended models, and provider classes agree.
	 */
	public function test_defaults() {
		$this->assertSame( 'claude-opus-5-5', Abilities_Bridge_Claude_API::get_default_model() );
		$this->assertSame( 'gpt-6.2-sol', Abilities_Bridge_OpenAI_API::get_default_model() );
	}

	/**
	 * Fallback targets exist, belong to Anthropic, and are not themselves fallback models.
	 */
	public function test_fallback_targets() {
		$eligible = Abilities_Bridge_Claude_API::get_fallback_eligible_models();
		$this->assertContains( 'claude-fable-5-2', $eligible );
		foreach ( $eligible as $id ) {
			$target = Abilities_Bridge_Model_Catalog::field( $id, 'fallback_to' );
			$this->assertSame( 'anthropic', Abilities_Bridge_Model_Catalog::field( $target, 'provider' ) );
			$this->assertNull( Abilities_Bridge_Model_Catalog::field( $target, 'fallback_to' ) );
		}
	}

	/**
	 * Limits resolve for catalog models, legacy aliases and unknown IDs.
	 */
	public function test_limits() {
		$this->assertSame( 922000, Abilities_Bridge_Model_Catalog::limits( 'gpt-6.2-sol', 'openai' )['input'] );
		$this->assertSame( 16384, Abilities_Bridge_Model_Catalog::limits( 'gpt-5.1-chat-latest', 'openai' )['output'] );
		$this->assertSame( 'Claude Opus 5.5', Abilities_Bridge_Model_Catalog::limits( 'no-such-model', 'anthropic' )['name'] );
		$this->assertSame( 'Claude Fable 5.2', Abilities_Bridge_Claude_API::get_model_display_name( 'claude-fable-5-2' ) );
	}

	/**
	 * OpenAI request shape for new models: reasoning floor and explicit effort.
	 */
	public function test_openai_reasoning_settings() {
		$this->assertContains( 'gpt-6.2-sol', Abilities_Bridge_OpenAI_API::get_reasoning_models() );
		$this->assertSame( 25000, Abilities_Bridge_OpenAI_API::get_reasoning_output_floor( 'gpt-6.3-astra' ) );
		$this->assertSame( 16000, Abilities_Bridge_OpenAI_API::get_reasoning_output_floor( 'gpt-6-luna' ) );
		$this->assertSame( 'medium', Abilities_Bridge_OpenAI_API::get_reasoning_effort( 'gpt-6.2-sol' ) );
		$this->assertSame( '', Abilities_Bridge_OpenAI_API::get_reasoning_effort( 'gpt-5.6-terra' ) );
	}

	/**
	 * Claude 5.5 / Fable 5.2 requests carry drop_block, its beta header, and effort.
	 */
	public function test_claude_new_model_request_shape() {
		$body = $this->capture_claude_request( 'claude-opus-5-5' );

		$this->assertSame( 16000, $body['max_tokens'] );
		$this->assertSame( 'drop_block', $body['thinking']['block_binding']['prefix_mismatch_behavior'] );
		$this->assertSame( 'adaptive', $body['thinking']['type'] );
		$this->assertSame( 'high', $body['output_config']['effort'] );
		$this->assertStringContainsString( 'thinking-binding-controls-2026-08-01', $this->captured['headers']['anthropic-beta'] );
		$this->assertStringContainsString( 'context-management-2025-06-27', $this->captured['headers']['anthropic-beta'] );

		$fable = $this->capture_claude_request( 'claude-fable-5-2' );
		$this->assertArrayHasKey( 'thinking', $fable );
		$this->assertArrayNotHasKey( 'output_config', $fable );
	}

	/**
	 * Older models keep their exact 1.4.2 request shape.
	 */
	public function test_claude_previous_model_request_unchanged() {
		$body = $this->capture_claude_request( 'claude-opus-5' );
		$this->assertArrayNotHasKey( 'thinking', $body );
		$this->assertArrayNotHasKey( 'output_config', $body );
		$this->assertSame( 16000, $body['max_tokens'] );
		$this->assertSame( 'context-management-2025-06-27', $this->captured['headers']['anthropic-beta'] );

		$legacy = $this->capture_claude_request( 'claude-sonnet-4-6' );
		$this->assertSame( 4096, $legacy['max_tokens'] );
		$this->assertArrayNotHasKey( 'thinking', $legacy );
	}

	/**
	 * Send one Claude request with HTTP stubbed and return the decoded body.
	 *
	 * @param string $model Model ID.
	 * @return array
	 */
	private function capture_claude_request( $model ) {
		$test = $this;
		Functions\when( 'wp_json_encode' )->alias( 'json_encode' );
		Functions\when( 'wp_remote_post' )->alias(
			static function ( $url, $args ) use ( $test ) {
				$test->record( $args );
				return new WP_Error( 'stubbed', 'stubbed' );
			}
		);

		$client = new Abilities_Bridge_Claude_API();
		$client->send_message( array( array( 'role' => 'user', 'content' => 'Hi' ) ), array(), 4096, $model );

		return json_decode( $this->captured['body'], true );
	}

	/**
	 * Record captured request args (called from the HTTP stub).
	 *
	 * @param array $args Request args.
	 */
	public function record( $args ) {
		$this->captured = $args;
	}

	/**
	 * The picker's front row is exactly Recommended, Premium, Economical.
	 */
	public function test_primary_ids_are_the_front_row() {
		$this->assertSame( array( 'claude-opus-5-5', 'claude-fable-5-2', 'claude-sonnet-5-5' ), Abilities_Bridge_Model_Catalog::primary_ids( 'anthropic' ) );
		$this->assertSame( array( 'gpt-6.2-sol', 'gpt-6.3-astra', 'gpt-6-luna' ), Abilities_Bridge_Model_Catalog::primary_ids( 'openai' ) );
	}
}
