<?php
/**
 * The header for the theme.
 *
 * @package TES
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'min-vh-100 d-flex flex-column ' . TES_THEME ); ?>>
	<?php wp_body_open(); ?>

	<?php
	/**
	 * Include dynamic header partial.
	 */
	require get_theme_file_path( 'partials/dynamic-header.php' );

	/**
	 * Include mobile menu partial.
	 */
	require get_theme_file_path( 'partials/mobile-navigation.php' );
