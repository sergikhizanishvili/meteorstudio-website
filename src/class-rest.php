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

use WP_REST_Response;
use Tes\Utils;

/**
 * REST API: User login and password reset.
 */
class Rest {

	/**
	 * Initialize the class and register all the hooks and set propeprties.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function __construct() {

		add_action( 'rest_api_init', [ $this, 'init_routes' ] );
	}

	/**
	 * Add the endpoints to the API.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function init_routes() : void {

		register_rest_route(
			env( 'REST_URL' ),
			'/tracks/random',
			[
				'methods'             => [ 'GET' ],
				'callback'            => [ $this, 'random_track' ],
				'permission_callback' => '__return_true',
			]
		);
	}

	/**
	 * Generate random track.
	 *
	 * @return WP_REST_Response
	 * @since 1.0.0
	 */
	public function random_track() : WP_REST_Response {

        $tracks = get_posts(
            [
                'post_type'      => 'track',
                'posts_per_page' => 1,
                'orderby'        => 'rand',
            ]
        );

        if ( ! $tracks ) {
            return Utils::response(
                404,
                [
                    'message' => __( 'No tracks found.', 'tes' ),
                ]
            );
        }

        $track  = $tracks[0];
        $oembed = get_field( 'soundcloud_url', $track->ID );

		return Utils::response(
			200,
			[ 'data' => $oembed ]
		);
	}
}
