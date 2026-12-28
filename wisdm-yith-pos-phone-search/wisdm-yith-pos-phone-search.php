<?php
/**
 * Plugin Name: WISDM - YITH POS Phone Customer Search
 * Description: Extends YITH POS customer search to include WooCommerce billing phone numbers.
 * Version: 1.0.0
 * Author: WISDM
 * Text Domain: wisdm-yith-pos-phone-search
 *
 * @package WISDM_YITH_POS_Phone_Search
 */


defined( 'ABSPATH' ) || exit;

/**
 * Identifies customer search requests originating from YITH POS.
 *
 * WooCommerce applies the `woocommerce_rest_customer_query` filter
 * before executing the customer query. This function adds a custom
 * query variable so that the phone-search functionality can be
 * restricted to YITH POS customer search requests.
 *
 * @since 1.0.0
 *
 * @param array           $args    Arguments passed to WP_User_Query.
 * @param WP_REST_Request $request The REST API request object.
 * @return array Modified customer query arguments.
 */
function wisdm_yith_pos_phone_search_mark_query( $args, $request ) {

	// Ensure that the request is a valid REST API request.
	if ( ! $request instanceof WP_REST_Request ) {
		return $args;
	}

	// Check whether the request originated from YITH POS customer search.
	if ( 'search-customers' !== $request->get_param( 'yith_pos_request' ) ) {
		return $args;
	}

	// Add a custom query variable to identify this request.
	$args['wisdm_yith_pos_phone_search'] = true;

	return $args;
}
add_filter(
	'woocommerce_rest_customer_query',
	'wisdm_yith_pos_phone_search_mark_query',
	10,
	2
);