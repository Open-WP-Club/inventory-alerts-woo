<?php
/**
 * Uninstall script for Inventory Alerts for WooCommerce
 *
 * This file runs when the plugin is deleted from the WordPress admin.
 * It removes all options created by the plugin.
 *
 * @package Inventory_Alerts_For_WooCommerce
 */

// Exit if not called by WordPress
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Keep everything when the site owner chose to keep the data.
if ( 'yes' === get_option( 'wia_keep_data' ) ) {
	return;
}

// Delete plugin options
delete_option( 'wia_stock_threshold' );
delete_option( 'wia_hide_alerts' );

delete_option( 'wia_keep_data' );
