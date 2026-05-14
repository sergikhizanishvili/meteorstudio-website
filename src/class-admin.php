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

use WP_Admin_Bar;
use WP_Roles;

/**
 * Admin class.
 */
class Admin {

	/**
	 * Setup class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {

		/**
		 * Add actions.
		 */
		add_action( 'admin_menu', [ $this, 'remove_admin_menu_items' ] );
		add_action( 'admin_bar_menu', [ $this, 'remove_admin_toolbar_items' ], 999 );
		add_action( 'wp_dashboard_setup', [ $this, 'remove_admin_dashboard_widgets' ] );
		add_action( 'admin_init', [ $this, 'restrict_admin_access' ] );
		add_action( 'admin_menu', [ $this, 'add_admin_submenu' ] );
	}

	/**
	 * Add admin menu inside settings menu.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function add_admin_submenu() : void {

		add_submenu_page(
			'options-general.php',
			__( 'TES Settings', 'tes' ),
			__( 'TES Settings', 'tes' ),
			'manage_options',
			'tes-settings',
			[ $this, 'tes_settings_callback' ]
		);
	}

	/**
	 * TES settings callback.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function tes_settings_callback() : void {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html( __( 'You do not have sufficient permissions to access this page.', 'tes' ) ) );
			exit;
		}

		if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['update_tes_settings'] ) ) { // phpcs:ignore

			if ( ! wp_verify_nonce( $_REQUEST['_wpnonce'], 'tes-settings' ) ) {
				wp_die( esc_html( __( 'Failed security check', 'tes' ) ) );
				exit;
			}

			$data = [
				'tes_header_logo_dark'  => isset( $_POST['tes_header_logo_dark'] ) ? sanitize_textarea_field( $_POST['tes_header_logo_dark'] ) : null,
				'tes_header_logo_light' => isset( $_POST['tes_header_logo_light'] ) ? sanitize_textarea_field( $_POST['tes_header_logo_light'] ) : null,
				'tes_lust_tes_page'     => isset( $_POST['tes_lust_tes_page'] ) ? sanitize_textarea_field( $_POST['tes_lust_tes_page'] ) : null,
				'tes_lust_lust_page'    => isset( $_POST['tes_lust_lust_page'] ) ? sanitize_textarea_field( $_POST['tes_lust_lust_page'] ) : null,
				'tes_lust_garden_page'  => isset( $_POST['tes_lust_garden_page'] ) ? sanitize_textarea_field( $_POST['tes_lust_garden_page'] ) : null,
				'tes_header_theme'      => isset( $_POST['tes_header_theme'] ) ? sanitize_textarea_field( $_POST['tes_header_theme'] ) : null,
				'tes_header_bg'         => isset( $_POST['tes_header_bg'] ) ? sanitize_textarea_field( $_POST['tes_header_bg'] ) : null,
				'tes_logo_alt_1'        => isset( $_POST['tes_logo_alt_1'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_1'] ) : null,
				'tes_logo_alt_2'        => isset( $_POST['tes_logo_alt_2'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_2'] ) : null,
				'tes_logo_alt_3'        => isset( $_POST['tes_logo_alt_3'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_3'] ) : null,
				'tes_logo_alt_4'        => isset( $_POST['tes_logo_alt_4'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_4'] ) : null,
				'tes_logo_alt_5'        => isset( $_POST['tes_logo_alt_5'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_5'] ) : null,
				'tes_logo_alt_6'        => isset( $_POST['tes_logo_alt_6'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_6'] ) : null,
				'tes_logo_alt_7'        => isset( $_POST['tes_logo_alt_7'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_7'] ) : null,
				'tes_logo_alt_8'        => isset( $_POST['tes_logo_alt_8'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_8'] ) : null,
				'tes_logo_alt_9'        => isset( $_POST['tes_logo_alt_9'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_9'] ) : null,
				'tes_logo_alt_10'       => isset( $_POST['tes_logo_alt_10'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_10'] ) : null,
				'tes_logo_alt_11'       => isset( $_POST['tes_logo_alt_11'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_11'] ) : null,
				'tes_logo_alt_12'       => isset( $_POST['tes_logo_alt_12'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_12'] ) : null,
				'tes_logo_alt_13'       => isset( $_POST['tes_logo_alt_13'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_13'] ) : null,
				'tes_logo_alt_14'       => isset( $_POST['tes_logo_alt_14'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_14'] ) : null,
				'tes_logo_alt_15'       => isset( $_POST['tes_logo_alt_15'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_15'] ) : null,
				'tes_logo_alt_16'       => isset( $_POST['tes_logo_alt_16'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_16'] ) : null,
				'tes_logo_alt_17'       => isset( $_POST['tes_logo_alt_17'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_17'] ) : null,
				'tes_logo_alt_18'       => isset( $_POST['tes_logo_alt_18'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_18'] ) : null,
				'tes_logo_alt_19'       => isset( $_POST['tes_logo_alt_19'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_19'] ) : null,
				'tes_logo_alt_20'       => isset( $_POST['tes_logo_alt_20'] ) ? sanitize_textarea_field( $_POST['tes_logo_alt_20'] ) : null,
				'tes_address'           => isset( $_POST['tes_address'] ) ? sanitize_textarea_field( $_POST['tes_address'] ) : null,
				'tes_instagram'         => isset( $_POST['tes_instagram'] ) ? sanitize_textarea_field( $_POST['tes_instagram'] ) : null,
				'tes_fb'                => isset( $_POST['tes_fb'] ) ? sanitize_textarea_field( $_POST['tes_fb'] ) : null,
				'tes_youtube'           => isset( $_POST['tes_youtube'] ) ? sanitize_textarea_field( $_POST['tes_youtube'] ) : null,
				'tes_soundcloud'        => isset( $_POST['tes_soundcloud'] ) ? sanitize_textarea_field( $_POST['tes_soundcloud'] ) : null,
			];

			foreach ( $data as $key => $single ) {

				update_option( $key, $single );
			}
		}

		$data = [
			'tes_header_logo_dark'  => get_option( 'tes_header_logo_dark' ),
			'tes_header_logo_light' => get_option( 'tes_header_logo_light' ),
			'tes_lust_tes_page'     => get_option( 'tes_lust_tes_page' ),
			'tes_lust_lust_page'    => get_option( 'tes_lust_lust_page' ),
			'tes_lust_garden_page'  => get_option( 'tes_lust_garden_page' ),
			'tes_header_theme'      => get_option( 'tes_header_theme' ),
			'tes_header_bg'         => get_option( 'tes_header_bg' ),
			'tes_logo_alt_1'        => get_option( 'tes_logo_alt_1' ),
			'tes_logo_alt_2'        => get_option( 'tes_logo_alt_2' ),
			'tes_logo_alt_3'        => get_option( 'tes_logo_alt_3' ),
			'tes_logo_alt_4'        => get_option( 'tes_logo_alt_4' ),
			'tes_logo_alt_5'        => get_option( 'tes_logo_alt_5' ),
			'tes_logo_alt_6'        => get_option( 'tes_logo_alt_6' ),
			'tes_logo_alt_7'        => get_option( 'tes_logo_alt_7' ),
			'tes_logo_alt_8'        => get_option( 'tes_logo_alt_8' ),
			'tes_logo_alt_9'        => get_option( 'tes_logo_alt_9' ),
			'tes_logo_alt_10'       => get_option( 'tes_logo_alt_10' ),
			'tes_logo_alt_11'       => get_option( 'tes_logo_alt_11' ),
			'tes_logo_alt_12'       => get_option( 'tes_logo_alt_12' ),
			'tes_logo_alt_13'       => get_option( 'tes_logo_alt_13' ),
			'tes_logo_alt_14'       => get_option( 'tes_logo_alt_14' ),
			'tes_logo_alt_15'       => get_option( 'tes_logo_alt_15' ),
			'tes_logo_alt_16'       => get_option( 'tes_logo_alt_16' ),
			'tes_logo_alt_17'       => get_option( 'tes_logo_alt_17' ),
			'tes_logo_alt_18'       => get_option( 'tes_logo_alt_18' ),
			'tes_logo_alt_19'       => get_option( 'tes_logo_alt_19' ),
			'tes_logo_alt_20'       => get_option( 'tes_logo_alt_20' ),
			'tes_address'           => get_option( 'tes_address' ),
			'tes_instagram'         => get_option( 'tes_instagram' ),
			'tes_fb'                => get_option( 'tes_fb' ),
			'tes_youtube'           => get_option( 'tes_youtube' ),
			'tes_soundcloud'        => get_option( 'tes_soundcloud' ),
		];

		include __DIR__ . '/includes/admin-options.php';
	}

	/**
	 * Remove admin menu items.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function remove_admin_menu_items() : void {

		/**
		 * Remove menus.
		 *
		 * @since 1.0.0
		 */
		remove_menu_page( 'edit-comments.php' );
		remove_menu_page( 'index.php' );

		/**
		 * Remove submenus.
		 *
		 * @since 1.0.0
		 */
		remove_submenu_page( 'tools.php', 'site-health.php' );
		remove_submenu_page( 'tools.php', 'export.php' );
		remove_submenu_page( 'tools.php', 'import.php' );
		remove_submenu_page( 'tools.php', 'tools.php' );
		remove_submenu_page( 'options-general.php', 'options-writing.php' );
		remove_submenu_page( 'options-general.php', 'options-discussion.php' );
		remove_submenu_page( 'options-general.php', 'options-media.php' );

		/**
		 * Remove welcome panel.
		 *
		 * @since 1.0.0
		 */
		remove_action( 'welcome_panel', 'wp_welcome_panel' );
	}

	/**
	 * Remove admin toolbar menu items.
	 *
	 * @param WP_Admin_Bar $menu Admin bar menu object.
	 * @return void
	 * @since 1.0.0
	 */
	public function remove_admin_toolbar_items( WP_Admin_Bar $menu ) : void {

		$menu->remove_node( 'comments' );
		$menu->remove_node( 'customize' );
		$menu->remove_node( 'dashboard' );
		$menu->remove_node( 'edit' );
		$menu->remove_node( 'menus' );
		$menu->remove_node( 'new-content' );
		$menu->remove_node( 'search' );
		$menu->remove_node( 'themes' );
		$menu->remove_node( 'updates' );
		$menu->remove_node( 'view-site' );
		$menu->remove_node( 'view' );
		$menu->remove_node( 'widgets' );
		$menu->remove_node( 'wp-logo' );
	}

	/**
	 * Remove admin dashboard widgets.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function remove_admin_dashboard_widgets() : void {

		global $wp_meta_boxes;

		unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_activity'] );
		unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now'] );
		unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_site_health'] );
		unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_primary'] );
		unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press'] );

		remove_meta_box( 'e-dashboard-overview', 'dashboard', 'normal');
	}

	/**
	 * Restrict access to admin area for non-admin users.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function restrict_admin_access() : void {

		if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_safe_redirect( home_url() );
			exit;
		}
	}
}
