<?php
/**
 * Core plugin bootstrap.
 *
 * @package RKPerformanceLab
 */

defined( 'ABSPATH' ) || exit;

class RKPL_Plugin {
	/**
	 * Start plugin hooks.
	 *
	 * @return void
	 */
	public static function init() {
		register_activation_hook( RKPL_FILE, array( __CLASS__, 'activate' ) );

		add_action( 'plugins_loaded', array( __CLASS__, 'bootstrap' ) );
	}

	/**
	 * Load components.
	 *
	 * @return void
	 */
	public static function bootstrap() {
		RKPL_Admin::init();
		RKPL_Experiments::init();
	}

	/**
	 * Seed defaults on activation.
	 *
	 * @return void
	 */
	public static function activate() {
		$existing = get_option( RKPL_OPTION, null );

		if ( null === $existing ) {
			add_option( RKPL_OPTION, self::default_options() );
			return;
		}

		if ( ! is_array( $existing ) ) {
			$existing = array();
		}

		update_option( RKPL_OPTION, wp_parse_args( $existing, self::default_options() ) );
	}

	/**
	 * Plugin defaults.
	 *
	 * @return array<string,int>
	 */
	public static function default_options() {
		$defaults = array();

		foreach ( RKPL_Experiments::get_definitions() as $key => $definition ) {
			$defaults[ $key ] = ! empty( $definition['default'] ) ? 1 : 0;
		}

		return $defaults;
	}

	/**
	 * Get merged options with defaults.
	 *
	 * @return array<string,int>
	 */
	public static function get_options() {
		$saved = get_option( RKPL_OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();

		return wp_parse_args( $saved, self::default_options() );
	}

	/**
	 * Check whether an experiment is enabled.
	 *
	 * @param string $key Option key.
	 *
	 * @return bool
	 */
	public static function is_enabled( $key ) {
		$options = self::get_options();

		return ! empty( $options[ $key ] );
	}
}
