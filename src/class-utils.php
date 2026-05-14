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

use WP_Post;
use WP_REST_Response;

/**
 * Utilities class.
 */
class Utils {

	/**
	 * Handle WordPress REST responses
	 *
	 * @param integer $status Status.
	 * @param array   $body Body.
	 * @return WP_REST_Response
	 * @since 1.0.0
	 */
	public static function response( int $status, array $body ) : WP_REST_Response {

		return new WP_REST_Response(
			$body,
			$status
		);
	}

	/**
	 * Build menu tree.
	 *
	 * @param array   $elements Array of menu objects.
	 * @param integer $parent_id Parent id for the menu.
	 * @return array
	 * @since 1.0.0
	 */
	public static function build_menu_tree( array &$elements, int $parent_id = 0 ) : array {
		$branch = [];

		foreach ( $elements as &$element ) {
			if ( $element->menu_item_parent == $parent_id ) { // phpcs:ignore
				$children = self::build_menu_tree( $elements, $element->ID );

				if ( $children ) {
					$element->wpse_children = $children;
				}

				$branch[ $element->ID ] = $element;
				unset( $element );
			}
		}

		return $branch;
	}

	/**
	 * Transform a navigational menu to it's tree structure.
	 *
	 * @param integer $menu_id Id of the menu.
	 * @return mixed
	 * @since 1.0.0
	 */
	public static function menu_tree( int $menu_id ) : mixed {

		$items = wp_get_nav_menu_items( $menu_id );
		return $items ? self::build_menu_tree( $items, 0 ) : null;
	}

	/**
	 * Upload file from url.
	 *
	 * @param string $url File url.
	 * @return int|bool
	 * @since 1.0.0
	 */
	public static function upload_file_from_url( string $url ) : int|bool {

		$file = wp_remote_get( $url );
		if ( ! $file || is_wp_error( $file ) ) {
			return false;
		}

		$file = wp_remote_retrieve_body( $file );
		if ( ! $file ) {
			return false;
		}

		$filetype = wp_check_filetype( basename( $url ), null );
		if ( ! $filetype ) {
			return false;
		}

		$upload = wp_upload_bits( basename( $url ), null, $file );
		if ( ! $upload['file'] || ! $upload['url'] ) {
			return false;
		}

		$attach_id = wp_insert_attachment(
			[
				'guid'           => $upload['url'],
				'post_mime_type' => $filetype['type'],
				'post_title'     => sanitize_file_name( basename( $url ) ),
				'post_content'   => '',
				'post_status'    => 'inherit',
			],
			$upload['file']
		);

		/**
		 * Require image.php to use the wp_generate_attachment_metadata() function.
		 */
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
		wp_update_attachment_metadata( $attach_id, $attach_data );

		return $attach_id;
	}

	/**
	 * Get post by API ID.
	 *
	 * @param int    $id Resident API ID.
	 * @param string $post_type Post type.
	 * @return object|bool
	 * @since 1.0.0
	 */
	public static function get_post_by_api_id( int $id, string $post_type ) : object|bool {

		$posts = get_posts(
			[
				'post_type'   => $post_type,
				'meta_key'    => 'api_id',
				'meta_value'  => $id,
				'numberposts' => -1,
			]
		);

		if ( empty( $posts ) ) {
			return false;
		}

		if ( count( $posts ) > 1 ) {
			foreach ( $posts as $post ) {
				wp_delete_post( $post->ID, true );
			}

			return false;
		}

		return $posts[0];
	}

	/**
	 * Generate random event title.
	 *
	 * @param WP_Post $event Event post object.
	 * @return string
	 * @since 1.0.0
	 */
	public static function event_list_title( WP_Post $event ) : string {

		$artists = json_decode( get_field( 'artists', $event->ID ), true );
		if ( ! $artists ) {
			return __( 'TES Event', 'tes' );
		}

		$locations = [];
		$names     = [];
		foreach ( $artists as $artist ) {

			$locations[] = $artist['location'];
			$names[]     = $artist['name'];
		}

		$location_string = implode( ' &plusmn; ', $locations );
		$name_string     = implode( ' | ', $names );

		return $location_string . ' | ' . $name_string;
	}

	/**
	 * Generate title for front page.
	 *
	 * @param WP_Post $event Event post object.
	 * @return string
	 * @since 1.0.0
	 */
	public static function event_front_title( WP_Post $event ) : string {

		$artists = json_decode( get_field( 'artists', $event->ID ), true );
		if ( ! $artists ) {
			return '';
		}

		$title = '';
		foreach ( $artists as $artist ) {

			$title .= '<h6 class="front-5 py-1"><span class="shuffle">' . $artist['name'] . '</span> | <span class="shuffle greyed">' . $artist['location'] . '</span></h6>';
		}

		return $title;
	}

	/**
	 * Get next 10 week start and end dates.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_next_weeks() : array {

		$weeks = [];
		for ( $i = 0; $i < 10; $i++ ) {

			$weeks[] = [
				'start' => wp_date( 'Y-m-d', strtotime( 'monday this week +' . $i . ' weeks' ) ),
				'end'   => wp_date( 'Y-m-d', strtotime( 'sunday this week +' . $i . ' weeks' ) ),
			];
		}

		return $weeks;
	}

	/**
	 * Get next 10 week upcomming events.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_next_weeks_events() : array {

		$weeks  = self::get_next_weeks();
		$events = [];
		foreach ( $weeks as $key => $week ) {

			$posts = get_posts(
				[
					'post_type'   => 'event',
					'numberposts' => -1,
					'meta_query'  => [
						[
							'key'     => 'start_date',
							'value'   => $week['start'],
							'compare' => '>=',
							'type'    => 'DATE',
						],
						[
							'key'     => 'start_date',
							'value'   => $week['end'],
							'compare' => '<=',
							'type'    => 'DATE',
						],
					],
					'meta_key'    => 'start_date',
					'orderby'     => 'meta_value',
					'order'       => 'ASC',
				]
			);

			$posts          = array_slice( $posts, 0, 4 );
			$events[ $key ] = $posts;
		}

		return $events;
	}

	/**
	 * Month name.
	 *
	 * @param int $month Month number.
	 * @return string
	 * @since 1.0.0
	 */
	public static function month_name( int $month ) : string {

		$months = [
			__( 'January', 'tes' ),
			__( 'February', 'tes' ),
			__( 'March', 'tes' ),
			__( 'April', 'tes' ),
			__( 'May', 'tes' ),
			__( 'June', 'tes' ),
			__( 'July', 'tes' ),
			__( 'August', 'tes' ),
			__( 'September', 'tes' ),
			__( 'October', 'tes' ),
			__( 'November', 'tes' ),
			__( 'December', 'tes' ),
		];

		if ( $month > 12 || $month < 1 ) {
			return '';
		}

		return $months[ $month - 1 ];
	}

	/**
	 * Check if page is specific template.
	 * 
	 * @param string $template Template name.
	 * @return bool
	 * @since 1.0.0
	 */
	public static function is_template( string $template ) : bool {

		if ( ! is_singular( 'page' ) ) {
			return false;
		}

		return get_post_meta( get_the_ID(), '_wp_page_template', true ) === $template;
	}
}
