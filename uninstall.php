<?php
/**
 * Uninstall file for WooCommerce ShipStation Additional Logging
 *
 * This file is executed when the plugin is uninstalled.
 *
 * @package WC_ShipStation_Logging
 */

// If uninstall not called from WordPress, exit
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Clean up any plugin-specific options or data
// Note: This plugin doesn't create any database tables or options,
// so there's nothing to clean up, but the file is included for completeness.

// You can add cleanup code here if needed in future versions
// For example:
// delete_option( 'wc_shipstation_logging_settings' );
// delete_option( 'wc_shipstation_logging_version' );
