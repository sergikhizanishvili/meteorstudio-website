<?php
/**
 * Theme partials: Dynamic logo for the theme.
 *
 * @package TES
 */

$rand          = 'default';
$default_logos = [
	'dark'  => get_option( 'tes_header_logo_dark', null ),
	'light' => get_option( 'tes_header_logo_light', null ),
];

$alternative_logos = [
	'1' => get_option( 'tes_logo_alt_1', null ),
	'2' => get_option( 'tes_logo_alt_2', null ),
	'3' => get_option( 'tes_logo_alt_3', null ),
];

$alternative_logos = array_filter( $alternative_logos );
$alternative_logo  = count( $alternative_logos ) > 0 ? $alternative_logos[ array_rand( $alternative_logos, 1 ) ] : null;

if ( $alternative_logo ) {
	$random_number = wp_rand( 1, 2 );
	if ( 2 === $random_number ) {
		$rand = 'alternative';
	}
}

?>

<?php
if ( 'default' === $rand ) {
	?>
	<a href="<?php echo esc_url( home_url() ); ?>" class="d-flex d-xl-block">
		<div><img class="img-fluid logo object-dark" src="<?php echo esc_url( $default_logos['dark'] ); ?>" alt="TES Club dark logo" /></div>
	</a>

	<div class="d-flex">
		<a href="<?php echo esc_url( get_option( 'tes_lust_tes_page', '' ) ); ?>">
			<img class="img-fluid lust object-dark mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-tes-dark-svg.svg' ) ); ?>" alt="TES Club dark Lust" />
		</a>

		<a href="<?php echo esc_url( get_option( 'tes_lust_lust_page', '' ) ); ?>">
			<img class="img-fluid lust object-dark mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-lust-dark-svg.svg' ) ); ?>" alt="TES Club dark Lust" />
		</a>

		<a href="<?php echo esc_url( get_option( 'tes_lust_garden_page', '' ) ); ?>">
			<img class="img-fluid lust object-dark mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-garden-dark-svg.svg' ) ); ?>" alt="TES Club dark Lust" />
		</a>
	</div>

	<a href="<?php echo esc_url( home_url() ); ?>" class="d-flex d-xl-block">
		<div><img class="img-fluid logo object-light" src="<?php echo esc_url( $default_logos['light'] ); ?>" alt="TES Club light logo" /></div>
	</a>

	<div class="d-flex">
		<a href="<?php echo esc_url( get_option( 'tes_lust_tes_page', '' ) ); ?>">
			<img class="img-fluid lust object-light mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-tes-light-svg.svg' ) ); ?>" alt="TES Club light Lust" />
		</a>

		<a href="<?php echo esc_url( get_option( 'tes_lust_lust_page', '' ) ); ?>">
			<img class="img-fluid lust object-light mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-lust-light-svg.svg' ) ); ?>" alt="TES Club light Lust" />
		</a>

		<a href="<?php echo esc_url( get_option( 'tes_lust_garden_page', '' ) ); ?>">
			<img class="img-fluid lust object-light mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-garden-light-svg.svg' ) ); ?>" alt="TES Club light Lust" />
		</a>
	</div>
	<?php
} else {
	?>
	<a href="<?php echo esc_url( home_url() ); ?>" class="d-flex d-xl-block">
		<div><img class="img-fluid logo" src="<?php echo esc_url( $alternative_logo ); ?>" alt="TES Club alternative logo" /></div>
	</a>

	<div class="d-flex">
		<a href="<?php echo esc_url( get_option( 'tes_lust_tes_page', '' ) ); ?>">
			<img class="img-fluid lust object-dark mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-tes-dark-svg.svg' ) ); ?>" alt="TES Club dark Lust" />
		</a>

		<a href="<?php echo esc_url( get_option( 'tes_lust_lust_page', '' ) ); ?>">
			<img class="img-fluid lust object-dark mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-lust-dark-svg.svg' ) ); ?>" alt="TES Club dark Lust" />
		</a>

		<a href="<?php echo esc_url( get_option( 'tes_lust_garden_page', '' ) ); ?>">
			<img class="img-fluid lust object-dark mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-garden-dark-svg.svg' ) ); ?>" alt="TES Club dark Lust" />
		</a>
	</div>

	<div class="d-flex">
		<a href="<?php echo esc_url( get_option( 'tes_lust_tes_page', '' ) ); ?>">
			<img class="img-fluid lust object-light mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-tes-light-svg.svg' ) ); ?>" alt="TES Club light Lust" />
		</a>

		<a href="<?php echo esc_url( get_option( 'tes_lust_lust_page', '' ) ); ?>">
			<img class="img-fluid lust object-light mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-lust-light-svg.svg' ) ); ?>" alt="TES Club light Lust" />
		</a>

		<a href="<?php echo esc_url( get_option( 'tes_lust_garden_page', '' ) ); ?>">
			<img class="img-fluid lust object-light mt-0 mt-xl-3 ms-3 ms-xl-0" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lust-garden-light-svg.svg' ) ); ?>" alt="TES Club light Lust" />
		</a>
	</div>
	<?php
}
?>
