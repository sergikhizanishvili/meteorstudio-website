<?php
/**
 * Intellectual property rights, and copyright, reserved by TES Club as allowed by law include,
 * but are not limited to, the working concept, function, and behavior of this software,
 * the logical code structure and expression as written.
 *
 * @package     TES
 * @author      Sergi Khizanishvili https://sweb.ge/
 * @copyright   Copyright (c) TES Club, Inc (https://tes-club.com/)
 * @since       1.0.0
 */

namespace Tes;

use Tes\Utils;

/**
 * Cron events class.
 */
class Cron {

	/**
	 * Setup class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {

		add_filter( 'cron_schedules', [ $this, 'cron_schedule_fifteen_minutes' ] );
		add_action( 'init', [ $this, 'sync_residents' ] );
		add_action( 'init', [ $this, 'sync_events' ] );
		add_action( 'sync_residents_event', [ $this, 'residents' ] );
		add_action( 'sync_events_event', [ $this, 'events' ] );
		add_action( 'sync_partners_event', [ $this, 'partners' ] );
	}

	/**
	 * Create custom cron schedule.
	 *
	 * @param array $schedules Schedules.
	 * @return array
	 * @since 1.0.0
	 */
	public function cron_schedule_fifteen_minutes( array $schedules ) : array {

		$schedules['fifteen'] = [
			'interval' => 60 * 15,
			'display'  => __( 'Every 15 Minutes', 'tes' ),
		];

		return $schedules;
	}

	/**
	 * Sync partners.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function sync_partners() {

		if ( ! wp_next_scheduled( 'sync_partners_event' ) ) {
			wp_schedule_event( time(), 'fifteen', 'sync_partners_event' );
		}
	}

	/**
	 * Sync residents.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function sync_residents() {

		if ( ! wp_next_scheduled( 'sync_residents_event' ) ) {
			wp_schedule_event( time(), 'fifteen', 'sync_residents_event' );
		}
	}

	/**
	 * Sync events.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function sync_events() {

		if ( ! wp_next_scheduled( 'sync_events_event' ) ) {
			wp_schedule_event( time(), 'fifteen', 'sync_events_event' );
		}
	}

	/**
	 * Retreive partners from TES API.
	 * 
	 * @return void
	 * @since 1.0.0
	 */
	public function partners() : void {

		$endpoint = env( 'API_URL', '' ) . '/webapi/partners';
		$response = wp_remote_get(
			$endpoint,
			[
				'headers' => [
					'Content-Type' => 'application/json',
					'Accept'       => 'application/json',
					'X-Web-Key'    => env( 'API_SECRET', '' ),
				],
			]
		);

		if ( ! $response || is_wp_error( $response ) ) {
			return;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( empty( $data['data'] ) ) {
			return;
		}

		$partner_ids = [];
		foreach ( $data['data'] as $single ) {

			$partner_ids[] = $single['id'];
			$post          = Utils::get_post_by_api_id( $single['id'], 'partner' );
			$last_update   = $post ? get_field( 'last_update', $post->ID ) : null;

			if ( $post && $last_update == $single['modified_at'] ) { // phpcs:ignore
				continue;
			}

			$args = [
				'api_id'      => $single['id'],
				'name'        => $single['name'],
				'description' => $single['description'],
				'image'       => $single['image'] ? Utils::upload_file_from_url( $single['image'] ) : null,
				'last_update' => $single['modified_at'],
			];

			if ( ! $post ) {

				$post_id = wp_insert_post(
					[
						'post_type'   => 'partner',
						'post_title'  => $single['name'],
						'post_status' => 'publish',
					]
				);
			} else {

				$post_id = wp_update_post(
					[
						'ID'         => $post->ID,
						'post_title' => $single['name'],
					]
				);
			}

			foreach ( $args as $key => $value ) {
				update_field( $key, $value, $post_id );
			}
		}

		/**
		 * Delete partners that are not in API response.
		 */
		$posts = get_posts(
			[
				'post_type'   => 'partner',
				'numberposts' => -1,
			]
		);

		foreach ( $posts as $post ) {

			$api_id = get_field( 'api_id', $post->ID );
			if ( ! in_array( $api_id, $partner_ids ) ) { // phpcs:ignore
				wp_delete_post( $post->ID, true );
			}
		}
	}

	/**
	 * Retreive residents from TES API.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function residents() : void {

		$endpoint = env( 'API_URL', '' ) . '/webapi/residents';
		$response = wp_remote_get(
			$endpoint,
			[
				'headers' => [
					'Content-Type' => 'application/json',
					'Accept'       => 'application/json',
					'X-Web-Key'    => env( 'API_SECRET', '' ),
				],
			]
		);

		if ( ! $response || is_wp_error( $response ) ) {
			return;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( empty( $data['data'] ) ) {
			return;
		}

		$resident_ids = [];
		foreach ( $data['data'] as $single ) {

			$resident_ids[] = $single['id'];
			$post           = Utils::get_post_by_api_id( $single['id'], 'resident' );
			$last_update    = $post ? get_field( 'last_update', $post->ID ) : null;

			if ( $post && $last_update == $single['modified_at'] ) { // phpcs:ignore
				continue;
			}

			$image   = $single['image'] ? Utils::upload_file_from_url( $single['image'] ) : null;
			$gallery = [];

			if ( is_array( $single['gallery'] ) ) {
				foreach ( $single['gallery'] as $item ) {

					$upload = Utils::upload_file_from_url( $item );
					if ( ! $upload ) {
						continue;
					}

					$gallery[] = $upload;
				}
			}

			$args = [
				'api_id'         => $single['id'],
				'instagram_url'  => $single['instagram_url'],
				'soundcloud_url' => $single['soundcloud_url'],
				'bio'            => $single['bio'],
				'image'          => $image,
				'gallery'        => implode( ',', $gallery ),
				'last_update'    => $single['modified_at'],
			];

			if ( ! $post ) {

				$post_id = wp_insert_post(
					[
						'post_type'   => 'resident',
						'post_title'  => $single['name'],
						'post_status' => 'publish',
					]
				);
			} else {

				$post_id = wp_update_post(
					[
						'ID'         => $post->ID,
						'post_title' => $single['name'],
					]
				);
			}

			foreach ( $args as $key => $value ) {
				update_field( $key, $value, $post_id );
			}
		}

		$posts = get_posts(
			[
				'post_type'   => 'resident',
				'numberposts' => -1,
			]
		);

		foreach ( $posts as $post ) {

			$api_id = get_field( 'api_id', $post->ID );
			if ( ! in_array( $api_id, $resident_ids ) ) { // phpcs:ignore
				wp_delete_post( $post->ID, true );
			}
		}
	}

	/**
	 * Retreive events from TES API.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function events() : void {

		$endpoint = env( 'API_URL', '' ) . '/webapi/events';
		$response = wp_remote_get(
			$endpoint,
			[
				'headers' => [
					'Content-Type' => 'application/json',
					'Accept'       => 'application/json',
					'X-Web-Key'    => env( 'API_SECRET', '' ),
				],
			]
		);

		if ( ! $response || is_wp_error( $response ) ) {
			return;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( empty( $data['data'] ) ) {
			return;
		}

		$event_ids = [];
		foreach ( $data['data'] as $single ) {

			$event_ids[] = $single['id'];
			$post        = Utils::get_post_by_api_id( $single['id'], 'event' );
			$last_update = $post ? get_field( 'last_update', $post->ID ) : null;

			if ( $post && $last_update == $single['modified_at'] ) { // phpcs:ignore
				continue;
			}

			$args = [
				'api_id'      => $single['id'],
				'start_date'  => $single['start'],
				'end_date'    => $single['end'],
				'description' => $single['description'],
				'poster'      => $single['poster'] ? Utils::upload_file_from_url( $single['poster'] ) : null,
				'list_poster' => $single['list_poster'] ? Utils::upload_file_from_url( $single['list_poster'] ) : null,
				'price'       => $single['price'],
				'artists'     => wp_json_encode( $single['artists'] ),
				'partner'     => $single['partner'],
				'last_update' => $single['modified_at'],
			];

			if ( ! $post ) {

				$post_id = wp_insert_post(
					[
						'post_type'   => 'event',
						'post_title'  => $single['name'],
						'post_status' => 'publish',
					]
				);
			} else {

				$post_id = wp_update_post(
					[
						'ID'         => $post->ID,
						'post_title' => $single['name'],
					]
				);
			}

			foreach ( $args as $key => $value ) {
				update_field( $key, $value, $post_id );
			}
		}

		$posts = get_posts(
			[
				'post_type'   => 'event',
				'numberposts' => -1,
			]
		);

		foreach ( $posts as $post ) {

			$api_id = get_field( 'api_id', $post->ID );
			if ( ! in_array( $api_id, $event_ids ) ) {
				wp_delete_post( $post->ID, true );
			}
		}
	}
}
