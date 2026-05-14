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

use Tes\ACF;
use Tes\Admin;
use Tes\Cron;
use Tes\Shortcodes;
use Tes\Rest;
use WP_Query;

/**
 * The main Init class.
 */
class Init {

	/**
	 * Theme Version.
	 *
	 * @var string
	 * @since 1.0.0
	 */
	public string $version = '1.0.0';

	/**
	 * Load dependencies.
	 *
	 * @var array
	 * @since 1.0.0
	 */
	public array $dependencies = [];

	/**
	 * Localisation files directory.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	public string $languages_dir = '';

	/**
	 * Setup class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {

		$this->languages_dir = get_template_directory() . '/languages';

		/**
		 * Add actions.
		 */
		add_action( 'after_setup_theme', [ $this, 'setup' ] );
		add_action( 'after_setup_theme', [ $this, 'init_dependencies' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'scripts' ] );
		add_action( 'init', [ $this, 'test' ] );
		add_action( 'pre_get_posts', [ $this, 'date_meta_query' ] );
		add_action( 'template_redirect', [ $this, 'redirect_verification_page' ] );
	}

	/**
	 * Sets up theme defaults and registers support for various WordPress features
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function setup() : void {

		/**
		 * Load Localization files.
		 */
		load_theme_textdomain( 'tes', $this->languages_dir );

		/**
		 * Disable admin bar on front.
		 *
		 * @since 1.0.0
		 */
		show_admin_bar( false );

		/**
		 * Let WordPress manage the document title.
		 */
		add_theme_support( 'title-tag' );

		/**
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @since 1.0.0
		 */
		add_theme_support( 'post-thumbnails' );

		/**
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			[
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			]
		);

		/**
		 * Register navigation menus.
		 */
		register_nav_menus(
			[
				'primary' => esc_html__( 'Primary', 'tes' ),
				'footer'  => esc_html__( 'Footer', 'tes' ),
			]
		);
	}

	/**
	 * Enqueue scripts and styles.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function scripts() : void {

		$manifest_file = get_template_directory() . '/assets/manifest.json';

		if ( file_exists( $manifest_file ) ) {
			$manifest = json_decode( file_get_contents( $manifest_file ), true ); // phpcs:ignore

			wp_enqueue_style( 'tes-styles', get_template_directory_uri() . '/assets/' . $manifest['resources/js/index.css']['file'], [], $this->version );
			wp_enqueue_script( 'tes-scripts', get_template_directory_uri() . '/assets/' . $manifest['resources/js/index.js']['file'], [], $this->version, true );
			wp_enqueue_script( 'tes-recaptcha', 'https://www.google.com/recaptcha/api.js?render=' . env( 'RECAPTCHA_SITE_KEY', '' ), [], $this->version, false );

			$script_data = [
				'ajaxurl'          => home_url() . '/wp-json/api/v1',
				'nonce'            => wp_create_nonce( 'wp_rest' ),
				'apiUrl'           => env( 'API_URL', '' ),
				'invalidField'     => esc_html__( 'Invalid field', 'tes' ),
				'invalidFile'      => esc_html__( 'Invalid file', 'tes' ),
				'recaptchaSiteKey' => env( 'RECAPTCHA_SITE_KEY', '' ),
				'restUrl'          => home_url() . '/wp-json/' . env( 'REST_URL', '' ),
				'fbOrInstagram'    => esc_html__( 'Facebook or Instagram URL is required', 'tes' ),
			];
			wp_localize_script( 'tes-scripts', 'tes', $script_data );
		}
	}

	/**
	 * Custom date meta query.
	 *
	 * @param WP_Query $query WP_Query object.
	 * @return void
	 * @since 1.0.0
	 */
	public function date_meta_query( WP_Query $query ) : void {

		$start_date = isset( $_GET['start_date'] ) ? $_GET['start_date'] : null; // phpcs:ignore
		$start_date = $start_date ? wp_date( 'Y-m-d', strtotime( $start_date ) ) : '2000-01-01';
		$end_date   = isset( $_GET['end_date'] ) ? $_GET['end_date'] : null; // phpcs:ignore
		$end_date   = $end_date ? wp_date( 'Y-m-d', strtotime( $end_date ) ) : '2100-12-31';

		if ( $query->is_main_query() && $query->is_archive() ) {

			/**
			 * If radio post type.
			 */
			if ( $query->is_post_type_archive( 'radio' ) && ! is_admin() ) {

				$start_date = str_replace( '-', '', $start_date );
				$end_date   = str_replace( '-', '', $end_date );

				$meta_query = [
					'relation' => 'AND',
					[
						'key'     => 'date',
						'value'   => $start_date,
						'compare' => '>=',
					],
					[
						'key'     => 'date',
						'value'   => $end_date,
						'compare' => '<=',
					],
				];

				$query->set( 'meta_query', $meta_query );
			}

			/**
			 * If events post type.
			 */
			if ( $query->is_post_type_archive( 'event' ) && ! is_admin() ) {

				$type = isset( $_GET['type'] ) && 'prev' === $_GET['type'] ? 'prev' : 'upcoming'; // phpcs:ignore

				if ( 'prev' !== $type ) {

					$meta_query = [
						'relation' => 'AND',
						[
							'key'     => 'start_date',
							'value'   => wp_date( 'Y-m-d H:i:s' ),
							'compare' => '>',
							'type'    => 'DATETIME',
						],
						[
							'key'     => 'start_date',
							'value'   => $start_date,
							'compare' => '>=',
							'type'    => 'DATE',
						],
						[
							'key'     => 'start_date',
							'value'   => $end_date,
							'compare' => '<=',
							'type'    => 'DATE',
						],
					];
				} else {

					$meta_query = [
						'relation' => 'AND',
						[
							'key'     => 'start_date',
							'value'   => wp_date( 'Y-m-d H:i:s' ),
							'compare' => '<=',
							'type'    => 'DATETIME',
						],
						[
							'key'     => 'start_date',
							'value'   => $start_date,
							'compare' => '>=',
							'type'    => 'DATE',
						],
						[
							'key'     => 'start_date',
							'value'   => $end_date,
							'compare' => '<=',
							'type'    => 'DATE',
						],
					];
				}

				$query->set( 'meta_query', $meta_query );
			}

			/**
			 * If month post type.
			 */
			if ( $query->is_post_type_archive( 'month' ) && ! is_admin() ) {

				$year = isset( $_GET['yr'] ) ? (int) $_GET['yr'] : date( 'Y' ); // phpcs:ignore
				$meta_query = [
					'relation' => 'AND',
					[
						'key'     => 'year',
						'value'   => $year,
						'compare' => '=',
					],
				];

				$query->set( 'meta_query', $meta_query );
			}
		}

		/**
		 * If blog posts.
		 */
		if ( $query->is_home() ) {

			$date_query = [
				'relation' => 'AND',
				[
					'column'    => 'post_date',
					'after'     => $start_date,
					'before'    => $end_date,
					'inclusive' => true,
				],
			];

			$query->set( 'date_query', $date_query );
		}
	}

	/**
	 * Redirect two verification page if verification_only is turned on.
	 * 
	 * @return void
	 * @since 1.0.0
	 */
	public function redirect_verification_page() : void {

		/**
		 * Check if verification_only is turned on.
		 */
		if ( 1 != env( 'VERIFICATION_ONLY', 0 ) ) { // phpcs:ignore
			return;
		}

		/**
		 * Check if user is logged in.
		 */
		if ( is_user_logged_in() ) {
			return;
		}

		/**
		 * Check if it's not REST API request or AJAX request.
		 */
		if ( defined( 'REST_REQUEST' ) || defined( 'DOING_AJAX' ) ) {
			return;
		}

		/**
		 * Check if it's not wp-admin, wp-login.php or admin pages.
		 */
		if ( is_admin() || stripos( $_SERVER['REQUEST_URI'], 'wp-admin' ) || in_array( $GLOBALS['pagenow'], [ 'wp-login.php', 'wp-register.php' ], true ) ) {
			return;
		}

		if ( \Tes\Utils::is_template( 'tpl-verification-page.php' ) ) {
			return;
		}

		wp_safe_redirect( home_url( '/verification' ) );
		exit;
	}

	/**
	 * Test.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test() : void {

		if ( ! isset( $_GET['test'] ) ) { // phpcs:ignore
			return;
		}
		// phpcs:disable;

		$this->dependencies['cron']->events();

		// phpcs:enable
		exit;
	}

	/**
	 * Init dependencies.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function init_dependencies() : void {

		$this->dependencies = [
			'acf'        => new ACF(),
			'admin'      => new Admin(),
			'cron'       => new Cron(),
			'shortcodes' => new Shortcodes(),
			'rest'       => new Rest(),
		];
	}
}
