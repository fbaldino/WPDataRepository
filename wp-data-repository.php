<?php
/**
 * Plugin Name: WP Data Repository
 * Description: A plugin to get and distribute data for WordPress.
 * Version: 0.1.0
 * Author: fbaldino
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'rest_api_init', 'wp_data_repository_register_routes' );

/**
 * Registers plugin REST routes.
 */
function wp_data_repository_register_routes() {
	register_rest_route(
		'wp-data-repository/v1',
		'/data',
		array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => 'wp_data_repository_get_data',
				'permission_callback' => '__return_true',
			),
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => 'wp_data_repository_set_data',
				'permission_callback' => 'wp_data_repository_can_manage_data',
			),
		)
	);
}

/**
 * Determines whether current user can write data.
 *
 * @return bool
 */
function wp_data_repository_can_manage_data() {
	return current_user_can( 'manage_options' );
}

/**
 * Returns current repository data.
 *
 * @return WP_REST_Response
 */
function wp_data_repository_get_data() {
	$data = get_option( 'wp_data_repository_payload', array() );

	return rest_ensure_response(
		array(
			'data' => $data,
		)
	);
}

/**
 * Stores repository data.
 *
 * @param WP_REST_Request $request The current REST request.
 * @return WP_REST_Response
 */
function wp_data_repository_set_data( WP_REST_Request $request ) {
	$payload = $request->get_json_params();

	if ( null === $payload ) {
		$payload = $request->get_body_params();
	}

	if ( ! is_array( $payload ) ) {
		return new WP_REST_Response(
			array(
				'message' => 'Payload must be an object or array.',
			),
			400
		);
	}

	update_option( 'wp_data_repository_payload', wp_data_repository_sanitize_payload( $payload ), false );

	return rest_ensure_response(
		array(
			'message' => 'Data updated.',
		)
	);
}

/**
 * Sanitizes payload values recursively.
 *
 * @param mixed $value Data to sanitize.
 * @return mixed
 */
function wp_data_repository_sanitize_payload( $value ) {
	if ( is_array( $value ) ) {
		return array_map( 'wp_data_repository_sanitize_payload', $value );
	}

	if ( is_string( $value ) ) {
		return sanitize_text_field( $value );
	}

	return $value;
}
