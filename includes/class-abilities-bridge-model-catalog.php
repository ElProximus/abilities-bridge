<?php
/**
 * Authoritative model catalog.
 *
 * Single source of truth for every model Abilities Bridge can call: identity,
 * provider, settings grouping, context/output limits, request shape (output
 * floor, reasoning effort, thinking-binding behaviour) and refusal fallback.
 * The provider API classes, the AI provider facade, the token calculator and
 * the admin UI all read from here - adding a model is a one-file change.
 *
 * Kept independent of Beacon Campaign Sender's catalog on purpose: neither
 * plugin may require the other.
 *
 * @package Abilities_Bridge
 * @since   1.4.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Abilities_Bridge_Model_Catalog
 */
class Abilities_Bridge_Model_Catalog {

	const PROVIDER_ANTHROPIC = 'anthropic';
	const PROVIDER_OPENAI    = 'openai';

	/**
	 * Settings groups, in display order.
	 *
	 * @var string[]
	 */
	const GROUP_ORDER = array( 'recommended', 'premium', 'economical', 'more', 'previous' );

	/**
	 * Full catalog.
	 *
	 * Keys per model:
	 * - label         (string) Dropdown label, including the group hint.
	 * - name          (string) Plain display name.
	 * - provider      (string) anthropic|openai.
	 * - group         (string) recommended|premium|economical|more|previous.
	 * - input_limit   (int)    Max input tokens.
	 * - output_limit  (int)    Max output tokens.
	 * - output_floor  (int)    Minimum max_tokens when a caller passes the legacy 4096 budget
	 *                          (reasoning/thinking tokens share the output allowance). 0 = none.
	 * - effort        (string) Reasoning effort to send explicitly, '' to omit.
	 * - reasoning     (bool)   OpenAI: reasoning model (output floor applies).
	 * - thinking_binding (bool) Claude: send block_binding drop_block (preserved-thinking models).
	 * - fallback_to   (string) Claude: model to retry once on a safety refusal.
	 * - guidance      (string) Optional admin guidance shown under the model picker.
	 *
	 * @return array<string, array>
	 */
	public static function models() {
		$claude_5 = array(
			'provider'     => self::PROVIDER_ANTHROPIC,
			'input_limit'  => 1000000,
			'output_limit' => 128000,
			'output_floor' => 16000,
			'effort'       => '',
		);
		$gpt_6    = array(
			'provider'     => self::PROVIDER_OPENAI,
			'input_limit'  => 922000,
			'output_limit' => 128000,
			'output_floor' => 16000,
			'reasoning'    => true,
			'effort'       => 'medium',
		);

		return array(
			// ------------------------------------------------------ Anthropic --
			'claude-opus-5-5'           => array_merge(
				$claude_5,
				array(
					'label'            => 'Opus 5.5 (Recommended)',
					'name'             => 'Claude Opus 5.5',
					'group'            => 'recommended',
					// Opus 5.5 defaults to medium; high keeps Opus 5 behaviour.
					'effort'           => 'high',
					'thinking_binding' => true,
					'guidance'         => __( 'Claude Opus 5.5 is the recommended balance of quality and cost for WordPress work. Start a new conversation after switching models.', 'abilities-bridge' ),
				)
			),
			'claude-fable-5-2'          => array_merge(
				$claude_5,
				array(
					'label'            => 'Fable 5.2 (Premium — higher pricing, slower)',
					'name'             => 'Claude Fable 5.2',
					'group'            => 'premium',
					'thinking_binding' => true,
					'fallback_to'      => 'claude-opus-5-5',
					'guidance'         => __( 'Claude Fable 5.2 is the premium Claude option for the hardest tasks. It costs about twice as much as Opus 5.5 and takes longer to answer. Start a new conversation after switching models.', 'abilities-bridge' ),
				)
			),
			'claude-sonnet-5-5'         => array_merge(
				$claude_5,
				array(
					'label'            => 'Sonnet 5.5 (Economical)',
					'name'             => 'Claude Sonnet 5.5',
					'group'            => 'economical',
					'thinking_binding' => true,
					'guidance'         => __( 'Claude Sonnet 5.5 is fast and costs about half as much as Opus 5.5. Start a new conversation after switching models.', 'abilities-bridge' ),
				)
			),
			'claude-haiku-5-5'          => array_merge(
				$claude_5,
				array(
					'label'            => 'Haiku 5.5 (Lowest cost)',
					'name'             => 'Claude Haiku 5.5',
					'group'            => 'more',
					'thinking_binding' => true,
					'guidance'         => __( 'Claude Haiku 5.5 is the lowest-cost Claude option, best for simple tasks. Start a new conversation after switching models.', 'abilities-bridge' ),
				)
			),
			'claude-opus-5'             => array_merge(
				$claude_5,
				array(
					'label' => 'Opus 5 (Previous generation)',
					'name'  => 'Claude Opus 5',
					'group' => 'previous',
				)
			),
			'claude-fable-5-1'          => array_merge(
				$claude_5,
				array(
					'label'            => 'Fable 5.1 (Previous generation)',
					'name'             => 'Claude Fable 5.1',
					'group'            => 'previous',
					'thinking_binding' => true,
					'fallback_to'      => 'claude-opus-5-5',
				)
			),
			'claude-sonnet-5'           => array_merge(
				$claude_5,
				array(
					'label' => 'Sonnet 5 (Previous generation)',
					'name'  => 'Claude Sonnet 5',
					'group' => 'previous',
				)
			),
			'claude-fable-5'            => array_merge(
				$claude_5,
				array(
					'label'       => 'Fable 5 (Previous generation)',
					'name'        => 'Claude Fable 5',
					'group'       => 'previous',
					'fallback_to' => 'claude-opus-5-5',
				)
			),
			'claude-opus-4-8'           => array(
				'label'        => 'Opus 4.8 (Previous generation)',
				'name'         => 'Claude Opus 4.8',
				'provider'     => self::PROVIDER_ANTHROPIC,
				'group'        => 'previous',
				'input_limit'  => 200000,
				'output_limit' => 128000,
			),
			'claude-opus-4-7'           => array(
				'label'        => 'Opus 4.7 (Previous generation)',
				'name'         => 'Claude Opus 4.7',
				'provider'     => self::PROVIDER_ANTHROPIC,
				'group'        => 'previous',
				'input_limit'  => 200000,
				'output_limit' => 128000,
			),
			'claude-opus-4-6'           => array(
				'label'        => 'Opus 4.6 (Previous generation)',
				'name'         => 'Claude Opus 4.6',
				'provider'     => self::PROVIDER_ANTHROPIC,
				'group'        => 'previous',
				'input_limit'  => 200000,
				'output_limit' => 128000,
			),
			'claude-sonnet-4-6'         => array(
				'label'        => 'Sonnet 4.6 (Previous generation)',
				'name'         => 'Claude Sonnet 4.6',
				'provider'     => self::PROVIDER_ANTHROPIC,
				'group'        => 'previous',
				'input_limit'  => 200000,
				'output_limit' => 64000,
			),
			'claude-haiku-4-5-20251001' => array(
				'label'        => 'Haiku 4.5 (Previous generation)',
				'name'         => 'Claude Haiku 4.5',
				'provider'     => self::PROVIDER_ANTHROPIC,
				'group'        => 'previous',
				'input_limit'  => 200000,
				'output_limit' => 64000,
			),

			// --------------------------------------------------------- OpenAI --
			'gpt-6.2-sol'               => array_merge(
				$gpt_6,
				array(
					'label'    => 'GPT-6.2 Sol (Recommended)',
					'name'     => 'GPT-6.2 Sol',
					'group'    => 'recommended',
					'guidance' => __( 'GPT-6.2 Sol is the recommended balance of quality and cost for WordPress work. Durable chats run it in OpenAI background mode. Start a new conversation after switching models.', 'abilities-bridge' ),
				)
			),
			'gpt-6.3-astra'             => array_merge(
				$gpt_6,
				array(
					'label'        => 'GPT-6.3 Astra (Premium — higher pricing, slower)',
					'name'         => 'GPT-6.3 Astra',
					'group'        => 'premium',
					// OpenAI recommends at least 25,000 output tokens for Astra.
					'output_floor' => 25000,
					'guidance'     => __( 'GPT-6.3 Astra is the premium OpenAI option for the hardest tasks. It costs about four times as much as GPT-6.2 Sol and takes longer to answer. Durable chats run it in OpenAI background mode. Start a new conversation after switching models.', 'abilities-bridge' ),
				)
			),
			'gpt-6-luna'                => array_merge(
				$gpt_6,
				array(
					'label'    => 'GPT-6 Luna (Economical)',
					'name'     => 'GPT-6 Luna',
					'group'    => 'economical',
					'guidance' => __( 'GPT-6 Luna is the fastest and lowest-cost OpenAI option, best for simple tasks. Durable chats run it in OpenAI background mode. Start a new conversation after switching models.', 'abilities-bridge' ),
				)
			),
			'gpt-6.1-terra'             => array_merge(
				$gpt_6,
				array(
					'label' => 'GPT-6.1 Terra (Fast)',
					'name'  => 'GPT-6.1 Terra',
					'group' => 'more',
				)
			),
			'gpt-6-astra'               => array_merge(
				$gpt_6,
				array(
					'label'        => 'GPT-6 Astra (Previous generation)',
					'name'         => 'GPT-6 Astra',
					'group'        => 'previous',
					'output_floor' => 25000,
				)
			),
			'gpt-5.6-terra'             => array(
				'label'        => 'GPT-5.6 Terra (Previous generation)',
				'name'         => 'GPT-5.6 Terra',
				'provider'     => self::PROVIDER_OPENAI,
				'group'        => 'previous',
				'input_limit'  => 1050000,
				'output_limit' => 128000,
				'output_floor' => 16000,
				'reasoning'    => true,
			),
			'gpt-5.6-sol'               => array(
				'label'        => 'GPT-5.6 Sol (Previous generation)',
				'name'         => 'GPT-5.6 Sol',
				'provider'     => self::PROVIDER_OPENAI,
				'group'        => 'previous',
				'input_limit'  => 1050000,
				'output_limit' => 128000,
				'output_floor' => 16000,
				'reasoning'    => true,
			),
			'gpt-5.6-luna'              => array(
				'label'        => 'GPT-5.6 Luna (Previous generation)',
				'name'         => 'GPT-5.6 Luna',
				'provider'     => self::PROVIDER_OPENAI,
				'group'        => 'previous',
				'input_limit'  => 1050000,
				'output_limit' => 128000,
				'output_floor' => 16000,
				'reasoning'    => true,
			),
			'gpt-5.5'                   => array(
				'label'        => 'GPT-5.5 (Previous generation)',
				'name'         => 'GPT-5.5',
				'provider'     => self::PROVIDER_OPENAI,
				'group'        => 'previous',
				'input_limit'  => 1050000,
				'output_limit' => 128000,
			),
			'gpt-5.4'                   => array(
				'label'        => 'GPT-5.4 (Previous generation)',
				'name'         => 'GPT-5.4',
				'provider'     => self::PROVIDER_OPENAI,
				'group'        => 'previous',
				'input_limit'  => 1050000,
				'output_limit' => 128000,
			),
			'gpt-5.2'                   => array(
				'label'        => 'GPT-5.2 (Previous generation)',
				'name'         => 'GPT-5.2',
				'provider'     => self::PROVIDER_OPENAI,
				'group'        => 'previous',
				'input_limit'  => 1050000,
				'output_limit' => 128000,
			),
			'gpt-5.1'                   => array(
				'label'        => 'GPT-5.1 (Previous generation)',
				'name'         => 'GPT-5.1',
				'provider'     => self::PROVIDER_OPENAI,
				'group'        => 'previous',
				'input_limit'  => 1050000,
				'output_limit' => 128000,
			),
			'gpt-5'                     => array(
				'label'        => 'GPT-5 (Previous generation)',
				'name'         => 'GPT-5',
				'provider'     => self::PROVIDER_OPENAI,
				'group'        => 'previous',
				'input_limit'  => 1050000,
				'output_limit' => 128000,
			),
		);
	}

	/**
	 * Limits for retired chat-latest aliases that may still sit on old
	 * conversations. Not selectable.
	 *
	 * @return array<string, array>
	 */
	private static function alias_limits() {
		return array(
			'gpt-5.5-chat-latest' => array( 1050000, 128000, 'GPT-5.5' ),
			'gpt-5.4-chat-latest' => array( 1050000, 128000, 'GPT-5.4' ),
			'gpt-5.2-chat-latest' => array( 128000, 16384, 'GPT-5.2 Chat' ),
			'gpt-5.1-chat-latest' => array( 128000, 16384, 'GPT-5.1 Chat' ),
		);
	}

	/**
	 * Default model per provider. Changing these only moves users who never
	 * picked a model themselves; saved selections are never rewritten.
	 *
	 * @param string $provider Provider key.
	 * @return string
	 */
	public static function default_model( $provider ) {
		return self::PROVIDER_OPENAI === $provider ? 'gpt-6.2-sol' : 'claude-opus-5-5';
	}

	/**
	 * One model's catalog entry.
	 *
	 * @param string $model Model ID.
	 * @return array|null
	 */
	public static function get( $model ) {
		$models = self::models();
		return isset( $models[ $model ] ) ? $models[ $model ] : null;
	}

	/**
	 * One field of a model's entry.
	 *
	 * @param string $model   Model ID.
	 * @param string $field   Field name.
	 * @param mixed  $fallback Value when the model or field is missing.
	 * @return mixed
	 */
	public static function field( $model, $field, $fallback = null ) {
		$entry = self::get( $model );
		return ( $entry && array_key_exists( $field, $entry ) ) ? $entry[ $field ] : $fallback;
	}

	/**
	 * Selectable models for a provider, ordered by group, as ID => label.
	 *
	 * @param string $provider Provider key.
	 * @return array<string, string>
	 */
	public static function for_provider( $provider ) {
		$by_group = array_fill_keys( self::GROUP_ORDER, array() );
		foreach ( self::models() as $id => $entry ) {
			if ( $provider !== $entry['provider'] ) {
				continue;
			}
			$group                     = isset( $by_group[ $entry['group'] ] ) ? $entry['group'] : 'previous';
			$by_group[ $group ][ $id ] = $entry['label'];
		}

		$out = array();
		foreach ( $by_group as $models ) {
			$out += $models;
		}
		return $out;
	}

	/**
	 * The front-row models for a provider (Recommended, Premium, Economical),
	 * in display order. Everything else sits behind "More models".
	 *
	 * @param string $provider Provider key.
	 * @return string[]
	 */
	public static function primary_ids( $provider ) {
		$ids = array();
		foreach ( array_keys( self::for_provider( $provider ) ) as $id ) {
			if ( in_array( self::field( $id, 'group' ), array( 'recommended', 'premium', 'economical' ), true ) ) {
				$ids[] = $id;
			}
		}
		return $ids;
	}

	/**
	 * Model IDs whose entry has a truthy value for a field.
	 *
	 * @param string $field    Field name.
	 * @param string $provider Optional provider filter.
	 * @return string[]
	 */
	public static function ids_with( $field, $provider = '' ) {
		$ids = array();
		foreach ( self::models() as $id => $entry ) {
			if ( '' !== $provider && $provider !== $entry['provider'] ) {
				continue;
			}
			if ( ! empty( $entry[ $field ] ) ) {
				$ids[] = $id;
			}
		}
		return $ids;
	}

	/**
	 * Context limits for a model, falling back to the provider default.
	 *
	 * @param string $model    Model ID.
	 * @param string $provider Provider key.
	 * @return array{input:int, output:int, name:string}
	 */
	public static function limits( $model, $provider ) {
		$entry = self::get( $model );
		if ( $entry && $provider === $entry['provider'] ) {
			return array(
				'input'  => (int) $entry['input_limit'],
				'output' => (int) $entry['output_limit'],
				'name'   => $entry['name'],
			);
		}

		$aliases = self::alias_limits();
		if ( self::PROVIDER_OPENAI === $provider && isset( $aliases[ $model ] ) ) {
			return array(
				'input'  => $aliases[ $model ][0],
				'output' => $aliases[ $model ][1],
				'name'   => $aliases[ $model ][2],
			);
		}

		return self::limits( self::default_model( $provider ), $provider );
	}
}
