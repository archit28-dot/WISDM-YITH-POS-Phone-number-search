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



/**
 * Adds WooCommerce billing phone to the searchable user fields.
 *
 * The WordPress `user_search_columns` filter allows additional
 * SQL expressions to be included in the user search conditions.
 *
 * A correlated subquery retrieves the billing phone number from
 * the usermeta table for each user. This allows partial phone-number
 * searches while retaining the existing name and email search.
 *
 * This modification is applied only to customer queries previously
 * identified as originating from YITH POS.
 *
 * @since 1.0.0
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 *
 * @param string[]     $search_columns Columns included in the user search.
 * @param string       $search         Search term entered by the user.
 * @param WP_User_Query $query         Current user query instance.
 * @return string[] Modified search columns.
 */
function wisdm_yith_pos_phone_search_add_billing_phone_column(
	$search_columns,
	$search,
	$query
) {
	global $wpdb;

	// Ensure that the current query is a WP_User_Query instance.
	if ( ! ( $query instanceof WP_User_Query ) ) {
		return $search_columns;
	}

	// Apply phone-number searching only to YITH POS customer queries.
	if ( empty( $query->query_vars['wisdm_yith_pos_phone_search'] ) ) {
		return $search_columns;
	}

	// Prepare a subquery to retrieve the user's billing phone number.
	$phone_column = $wpdb->prepare(
		"(SELECT meta_value
		FROM {$wpdb->usermeta}
		WHERE {$wpdb->usermeta}.user_id = {$wpdb->users}.ID
		AND {$wpdb->usermeta}.meta_key = %s
		LIMIT 1)",
		'billing_phone'
	);

	// Include billing phone in the existing OR-based search conditions.
	$search_columns[] = $phone_column;

	return $search_columns;
}
add_filter(
	'user_search_columns',
	'wisdm_yith_pos_phone_search_add_billing_phone_column',
	10,
	3
);