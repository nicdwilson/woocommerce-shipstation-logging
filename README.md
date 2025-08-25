# WooCommerce ShipStation Additional Logging

A WordPress plugin that adds comprehensive logging for WooCommerce ShipStation export operations without modifying the core plugin.

## Description

This plugin enhances the logging capabilities of the WooCommerce ShipStation Integration by adding detailed logging for:
- API export requests
- Individual order processing during export
- XML generation for each order
- Export parameters and metadata

## Requirements

- WordPress 5.0 or higher
- WooCommerce 9.9 or higher
- WooCommerce ShipStation Integration plugin
- PHP 7.4 or higher

## Installation

1. Upload the `woocommerce-shipstation-logging` folder to your `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. The plugin will automatically start logging ShipStation export operations

## Features

### 1. API Request Logging
Logs when ShipStation export requests are initiated, including:
- Export parameters (start_date, end_date, page)
- Timestamp
- User agent information

### 2. Order Export Logging
Logs details for each individual order during export:
- Order ID and number

### 3. XML Generation Logging
Tracks when order XML is generated for export, including:
- Order count during export
- Order number and ID from XML

## Log Location

All logs are stored using WooCommerce's built-in logging system:
- **Admin**: WooCommerce → Status → Logs
- **Source**: `shipstation-additional-logging`
- **File location**: `wp-content/uploads/wc-logs/`

## Log Examples

### API Request Log
```
[2025-01-27 10:30:15] shipstation-additional-logging.INFO: ShipStation export request initiated
[2025-01-27 10:30:15] shipstation-additional-logging.INFO: Export parameters: {"start_date":"2025-01-01","end_date":"2025-01-27","page":"1","timestamp":"2025-01-27 10:30:15","user_agent":"ShipStation/1.0"}
```

### Order Export Log
```
[2025-01-27 10:30:16] shipstation-additional-logging.INFO: Processing order 12345 for ShipStation export
[2025-01-27 10:30:16] shipstation-additional-logging.INFO: Order details: {"order_id":12345,"order_number":"#12345"}
```

### XML Generation Log
```
[2025-01-27 10:30:17] shipstation-additional-logging.INFO: Order XML generated for export (order #1)
[2025-01-27 10:30:17] shipstation-additional-logging.INFO: XML generated for Order #12345 (ID: 12345)
```

## Error Handling

The plugin includes comprehensive error handling:
- All logging operations are wrapped in try-catch blocks
- Errors are logged but never interfere with ShipStation operations
- If logging fails, the export process continues normally

## Compatibility

- **HPOS**: Declares compatibility with WooCommerce High-Performance Order Storage
- **WooCommerce**: Compatible with WooCommerce 9.9+
- **WordPress**: Compatible with WordPress 5.0+

## Support

For support or feature requests, please create an issue on the GitHub repository.

## Changelog

### 1.0.0
- Initial release
- API request logging
- Order export logging
- XML generation logging
- HPOS compatibility
- Comprehensive error handling

## License

This plugin is licensed under the GPL v2 or later.

## Credits

Developed to enhance the WooCommerce ShipStation Integration plugin without modifying core functionality.
