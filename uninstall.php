<?php
/**
 * Uninstall handler for RK Performance Lab.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'rkpl_options' );
