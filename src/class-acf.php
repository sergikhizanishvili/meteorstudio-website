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

/**
 * Class for handling advanced custom fields
 */
class ACF {

	/**
	 * ACF json files directory.
	 *
	 * @var string
	 * @since 1.0.0
	 */
	public string $acf_json_dir = '';

	/**
	 * Setup class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {

		$this->acf_json_dir = dirname( __FILE__, 2 ) . '/resources/acf-json';

		/**
		 * Add filters.
		 */
		add_filter( 'acf/settings/show_admin', [ $this, 'show_admin' ] );
		add_filter( 'acf/settings/save_json', [ $this, 'json_save_path' ] );
		add_filter( 'acf/settings/load_json', [ $this, 'json_load_paths' ] );
	}

	/**
	 * Show ACF admin menu only in development mode.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public function show_admin() : bool {

		return 'local' === env( 'WP_ENVIRONMENT_TYPE', 'production' );
	}

	/**
	 * Save acf-json to path.
	 *
	 * @param string $path Path.
	 * @return string
	 * @since 1.0.0
	 */
	public function json_save_path( string $path ) : string {

		$path = $this->acf_json_dir;
		return $path;
	}

	/**
	 * Load acf-json from path.
	 *
	 * @param array $paths Paths.
	 * @return array
	 * @since 1.0.0
	 */
	public function json_load_paths( array $paths ) : array {

		unset( $paths[0] );
		$paths[] = $this->acf_json_dir;

		return $paths;
	}
}
