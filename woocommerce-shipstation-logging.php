<?php
/**
 * Plugin Name: WooCommerce ShipStation Additional Logging
 * Plugin URI: https://github.com/nicdwilson/woocommerce-shipstation-logging
 * Description: Adds comprehensive logging for ShipStation export operations without modifying the core plugin.
 * Version: 1.0.0
 * Author: WooCommerce Growth Team
 * Author URI: https://woocommerce.com
 * Text Domain: woocommerce-shipstation-logging
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.8
 * Requires PHP: 7.4
 * WC requires at least: 9.9
 * WC tested up to: 10.1
 * Requires Plugins: woocommerce, woocommerce-shipstation-integration
 *
 * @package WC_ShipStation_Logging
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define plugin constants
define( 'WC_SHIPSTATION_LOGGING_VERSION', '1.0.0' );
define( 'WC_SHIPSTATION_LOGGING_PLUGIN_FILE', __FILE__ );
define( 'WC_SHIPSTATION_LOGGING_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Main plugin class
 */
class WC_ShipStation_Additional_Logging {

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize hooks
	 */
	private function init_hooks() {
		// API endpoint hook for comprehensive logging
		add_action( 'woocommerce_api_wc_shipstation', array( $this, 'log_api_request' ), 5 );
		
		// Per-order export logging
		add_filter( 'woocommerce_shipstation_export_order', array( $this, 'log_order_export' ), 10, 2 );
		
		// Export completion logging
		add_filter( 'woocommerce_shipstation_export_order_xml', array( $this, 'log_order_xml_generated' ), 10, 1 );
	}

	/**
	 * Log API request details
	 */
	public function log_api_request() {
		try {
			if ( ! isset( $_GET['action'] ) ) {
				return;
			}

			$action = sanitize_text_field( wp_unslash( $_GET['action'] ) );
			
			if ( $action === 'export' ) {
				$logger = wc_get_logger();
				$logger->info( 'ShipStation export request initiated', array( 'source' => 'shipstation-additional-logging' ) );
				
				// Log export parameters
				$params = array(
					'start_date' => isset( $_GET['start_date'] ) ? sanitize_text_field( wp_unslash( $_GET['start_date'] ) ) : 'not_set',
					'end_date' => isset( $_GET['end_date'] ) ? sanitize_text_field( wp_unslash( $_GET['end_date'] ) ) : 'not_set',
					'page' => isset( $_GET['page'] ) ? absint( $_GET['page'] ) : '1',
					'timestamp' => current_time( 'mysql' ),
					'user_agent' => isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : 'not_set'
				);
				
				$logger->info( 'Export parameters: ' . json_encode( $params ), array( 'source' => 'shipstation-additional-logging' ) );
			}
		} catch ( Exception $e ) {
			// Log error but don't interfere with operation
			if ( function_exists( 'wc_get_logger' ) ) {
				$logger = wc_get_logger();
				$logger->error( 'Error in ShipStation additional logging: ' . $e->getMessage(), array( 'source' => 'shipstation-additional-logging' ) );
			}
		}
	}

	/**
	 * Log individual order export
	 *
	 * @param bool $should_export Whether the order should be exported.
	 * @param int  $order_id      The order ID.
	 * @return bool
	 */
	public function log_order_export( $should_export, $order_id ) {
		try {
			$logger = wc_get_logger();
			$logger->info( "Processing order {$order_id} for ShipStation export", array( 'source' => 'shipstation-additional-logging' ) );
			
			// Log order details
			$order = wc_get_order( $order_id );
			if ( $order ) {
				$order_data = array(
					'order_id' => $order_id,
					'order_number' => $order->get_order_number(),
					'shipping_method' => $order->get_shipping_method()
				);
				
				$logger->info( 'Order details: ' . json_encode( $order_data ), array( 'source' => 'shipstation-additional-logging' ) );
			} else {
				$logger->warning( "Order {$order_id} not found during export logging", array( 'source' => 'shipstation-additional-logging' ) );
			}
		} catch ( Exception $e ) {
			// Log error but don't interfere with operation
			if ( function_exists( 'wc_get_logger' ) ) {
				$logger = wc_get_logger();
				$logger->error( 'Error in ShipStation order export logging: ' . $e->getMessage(), array( 'source' => 'shipstation-additional-logging' ) );
			}
		}
		
		return $should_export; // Must return the original value
	}

	/**
	 * Log order XML generation
	 *
	 * @param DOMElement $order_xml The order XML element.
	 * @return DOMElement
	 */
	public function log_order_xml_generated( $order_xml ) {
		try {
			static $order_count = 0;
			$order_count++;
			
			$logger = wc_get_logger();
			$logger->info( "Order XML generated for export", array( 'source' => 'shipstation-additional-logging' ) );
			
			// Log XML details if available
			if ( $order_xml instanceof DOMElement ) {
				$order_number = '';
				$order_id = '';
				
				// Try to extract order information from XML
				$order_number_nodes = $order_xml->getElementsByTagName( 'OrderNumber' );
				if ( $order_number_nodes->length > 0 ) {
					$order_number = $order_number_nodes->item( 0 )->textContent;
				}
				
				$order_id_nodes = $order_xml->getElementsByTagName( 'OrderID' );
				if ( $order_id_nodes->length > 0 ) {
					$order_id = $order_id_nodes->item( 0 )->textContent;
				}
				
				if ( $order_number || $order_id ) {
					$logger->info( "XML generated for Order #" . $order_number . " (ID: " . $order_id . ")", array( 'source' => 'shipstation-additional-logging' ) );
				}
			}
		} catch ( Exception $e ) {
			// Log error but don't interfere with operation
			if ( function_exists( 'wc_get_logger' ) ) {
				$logger = wc_get_logger();
				$logger->error( 'Error in ShipStation XML logging: ' . $e->getMessage(), array( 'source' => 'shipstation-additional-logging' ) );
			}
		}
		
		return $order_xml; // Must return the original XML
	}
}

// Initialize the plugin
add_action( 'plugins_loaded', function() {
	new WC_ShipStation_Additional_Logging();
} );

/**
 * Declare HPOS compatibility
 */
add_action( 'before_woocommerce_init', function() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );
