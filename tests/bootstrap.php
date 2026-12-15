<?php
/**
 * PHPUnit bootstrap for Abilities Bridge.
 *
 * @package Abilities_Bridge
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! defined( 'ABILITIES_BRIDGE_VERSION' ) ) {
	define( 'ABILITIES_BRIDGE_VERSION', '1.3.0' );
}

if ( ! defined( 'ABILITIES_BRIDGE_PLUGIN_DIR' ) ) {
	define( 'ABILITIES_BRIDGE_PLUGIN_DIR', dirname( __DIR__ ) . '/' );
}

if ( ! defined( 'ABILITIES_BRIDGE_PLUGIN_URL' ) ) {
	define( 'ABILITIES_BRIDGE_PLUGIN_URL', 'https://example.test/wp-content/plugins/abilities-bridge/' );
}

if ( ! defined( 'ABILITIES_BRIDGE_CONTENT_DIR' ) ) {
	define( 'ABILITIES_BRIDGE_CONTENT_DIR', sys_get_temp_dir() . '/abilities-bridge-test/' );
}

// Same class-file convention as the plugin's own autoloader.
spl_autoload_register(
	static function ( $class_name ) {
		$prefix = 'Abilities_Bridge_';
		if ( 0 !== strncmp( $prefix, $class_name, strlen( $prefix ) ) ) {
			return;
		}
		$file = ABILITIES_BRIDGE_PLUGIN_DIR . 'includes/class-abilities-bridge-' . str_replace( '_', '-', strtolower( substr( $class_name, strlen( $prefix ) ) ) ) . '.php';
		if ( file_exists( $file ) ) {
			require_once $file;
		}
	}
);

if ( ! defined( 'MINUTE_IN_SECONDS' ) ) {
	define( 'MINUTE_IN_SECONDS', 60 );
}
if ( ! defined( 'HOUR_IN_SECONDS' ) ) {
	define( 'HOUR_IN_SECONDS', 60 * MINUTE_IN_SECONDS );
}
if ( ! defined( 'DAY_IN_SECONDS' ) ) {
	define( 'DAY_IN_SECONDS', 24 * HOUR_IN_SECONDS );
}
if ( ! defined( 'WEEK_IN_SECONDS' ) ) {
	define( 'WEEK_IN_SECONDS', 7 * DAY_IN_SECONDS );
}
if ( ! defined( 'MONTH_IN_SECONDS' ) ) {
	define( 'MONTH_IN_SECONDS', 30 * DAY_IN_SECONDS );
}
if ( ! defined( 'YEAR_IN_SECONDS' ) ) {
	define( 'YEAR_IN_SECONDS', 365 * DAY_IN_SECONDS );
}

if ( ! function_exists( 'wp_slash' ) ) {
	/**
	 * Add WordPress-style request slashes in unit tests.
	 *
	 * @param mixed $value Value to slash.
	 * @return mixed
	 */
	function wp_slash( $value ) {
		if ( is_array( $value ) ) {
			return array_map( 'wp_slash', $value );
		}

		return is_string( $value ) ? addslashes( $value ) : $value;
	}
}

if ( ! function_exists( 'wp_unslash' ) ) {
	/**
	 * Remove one layer of WordPress-style request slashes in unit tests.
	 *
	 * @param mixed $value Value to unslash.
	 * @return mixed
	 */
	function wp_unslash( $value ) {
		if ( is_array( $value ) ) {
			return array_map( 'wp_unslash', $value );
		}

		return is_string( $value ) ? stripslashes( $value ) : $value;
	}
}

if ( ! class_exists( 'WP_Hook' ) ) {
	/**
	 * Minimal WP_Hook test double for read-only callback iteration tests.
	 */
	class WP_Hook {
		/**
		 * Registered callbacks.
		 *
		 * @var array
		 */
		public $callbacks = array();
	}
}

if ( ! class_exists( 'WP_Error' ) ) {
	/**
	 * Minimal WP_Error test double.
	 */
	class WP_Error {
		/**
		 * Error code.
		 *
		 * @var string
		 */
		private $code;

		/**
		 * Error message.
		 *
		 * @var string
		 */
		private $message;

		/**
		 * Constructor.
		 *
		 * @param string $code Error code.
		 * @param string $message Error message.
		 */
		public function __construct( $code = '', $message = '' ) {
			$this->code    = $code;
			$this->message = $message;
		}

		/**
		 * Get error code.
		 *
		 * @return string
		 */
		public function get_error_code() {
			return $this->code;
		}

		/**
		 * Get error message.
		 *
		 * @return string
		 */
		public function get_error_message() {
			return $this->message;
		}
	}
}

require_once ABILITIES_BRIDGE_PLUGIN_DIR . 'admin/class-abilities-bridge-integrations-page.php';
