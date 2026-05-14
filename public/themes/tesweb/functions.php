<?php
/**
 * Theme functions and definitions.
 *
 * @package Tes
 */

/**
 * Set the template theme constant.
 */
$theme = 'theme-light';
if ( isset( $_COOKIE['theme'] ) ) {
	$theme = 'dark' === $_COOKIE['theme'] ? 'theme-dark' : 'theme-light';
}

/**
 * Theme.
 *
 * @var string
 * @since 1.0.0
 */
define( 'TES_THEME', $theme );

/**
 * Initialize the theme.
 *
 * @since 1.0.0
 */
$tes_init = new \Tes\Init();
