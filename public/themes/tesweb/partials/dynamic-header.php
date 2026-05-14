<?php
/**
 * Theme partials: Dynamic header for the theme.
 *
 * @package TES
 */

$header_theme = get_option( 'tes_header_theme', null );
$header_theme = $header_theme ? $header_theme : '';

$header_bg = get_option( 'tes_header_bg', null );
$header_bg = $header_bg ? $header_bg : '';

if ( $header_bg ) {
	$extenstion  = pathinfo( $header_bg, PATHINFO_EXTENSION );
	$image_types = [ 'jpg', 'jpeg', 'png' ];
	$bg_type     = in_array( $extenstion, $image_types, true ) ? 'image' : 'video';
}

?>

<header class="<?php echo esc_attr( $header_theme ); ?>">
	<div class="header-bg">
		<?php
		if ( $header_bg ) {
			if ( 'video' === $bg_type ) {
				?>
				<video autoplay loop muted>
					<source src="<?php echo esc_url( $header_bg ); ?>" type="video/mp4">
				</video>
				<?php
			} else {
				?>
				<img src="<?php echo esc_url( $header_bg ); ?>" alt="Header background" />
				<?php
			}
		}
		?>
	</div>

	<div class="container-xxl">
		<div class="header-inner d-flex flex-column justify-content-center">
			<div class="row">
				<div class="col-8 col-xl-9 d-flex align-items-start">
					<button class="icon-btn d-block d-xl-none me-3" id="openMobileMenu">
						<img class="img-fluid object-dark position-relative" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/bars-dark.svg' ) ); ?>" alt="Burger dark icon" />
						<img class="img-fluid object-light position-relative" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/bars-light.svg' ) ); ?>" alt="Burger ligh icon" />
					</button>

					<div class="d-flex d-xl-block">
						<?php
						/**
						 * Include dynamic logo partial.
						 */
						require get_theme_file_path( 'partials/dynamic-logo.php' );
						?>
					</div>

					<nav class="primary-navigation position-relative ms-5 d-none d-xl-block">
						<ul class="m-0 p-0 list-unstyled list-inline">
							<?php
							$primary_menu = \Tes\Utils::menu_tree( get_nav_menu_locations()['primary'] );
							foreach ( $primary_menu as $item ) {
								?>
								<li class="list-inline-item">
									<a href="<?php echo esc_url( $item->url ); ?>" class="fw-bold fs-5"><?php echo esc_html( $item->title ); ?></a>
								</li>
								<?php
							}
							?>
						</ul>
						<p class="m-0"><?php echo esc_html( get_option( 'tes_address' ) ); ?></p>
					</nav>
				</div>

				<div class="col-4 col-xl-3 d-flex align-items-start justify-content-end">
					<div class="text-end position-relative header-right">
						<button class="icon-btn fw-bold verification-btn shuffle" data-bs-toggle="modal" data-bs-target="#verification"><?php esc_html_e( 'Verification', 'tes' ); ?></button>
						<a class="d-inline-block fw-bold verification-btn shuffle btn btn-primary" href="<?php echo esc_url( env( 'APP_URL', '#' ) ); ?>"><?php esc_html_e( 'Login', 'tes' ); ?></a>

						<?php
						/**
						 * Include social icons partial.
						 */
						require get_theme_file_path( 'partials/social-icons.php' );
						?>

						<div class="d-flex justify-content-end d-none d-xl-block">
							<button class="icon-btn fw-bold fs-2 light-mode switcher-btn">+</button>
							<button class="icon-btn fw-bold fs-2 dark-mode ms-2 switcher-btn">-</button>
						</div>
					</div>
				</div>
			</div>
		</div>

		<?php
		if ( ! $header_bg ) {
			?>
			<div class="seperator-wrapper overflow-hidden">
				<div class="seperator gradient"></div>
			</div>
			<?php
		}
		?>
	</div>
</header>
