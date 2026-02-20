<?php
/**
 * Plugin Name: RK Performance Lab
 * Description: Performance experiments for WordPress style and script loading.
 * Version: 0.1.0
 * Author: Ravi Khadka
 * Text Domain: rk-performance-lab
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'RKPL_VERSION' ) ) {
	define( 'RKPL_VERSION', '0.1.0' );
}

if ( ! defined( 'RKPL_FILE' ) ) {
	define( 'RKPL_FILE', __FILE__ );
}

if ( ! defined( 'RKPL_PATH' ) ) {
	define( 'RKPL_PATH', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'RKPL_URL' ) ) {
	define( 'RKPL_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'RKPL_OPTION' ) ) {
	define( 'RKPL_OPTION', 'rkpl_options' );
}

require_once RKPL_PATH . 'includes/class-rkpl-plugin.php';
require_once RKPL_PATH . 'includes/class-rkpl-admin.php';
require_once RKPL_PATH . 'includes/class-rkpl-experiments.php';

RKPL_Plugin::init();
