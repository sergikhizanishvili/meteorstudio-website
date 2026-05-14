<?php
/**
 * Theme partials: Mobile navigation.
 *
 * @package TES
 */

?>

<div class="mobile-menu-wrapper">
	<header>
		<div class="container-xxl">
			<div class="header-inner d-flex flex-column justify-content-center">
				<div class="row">
					<div class="col-8 col-xl-9 d-flex align-items-center align-items-xl-start">
						<button class="icon-btn mobile-menu d-block d-xl-none me-3" id="closeMobileMenu">
							<img class="img-fluid object-dark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/xmark-dark.svg' ) ); ?>" alt="Menu" />
							<img class="img-fluid object-light" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/xmark-light.svg' ) ); ?>" alt="Menu" />
						</button>

						<?php
						/**
						 * Include dynamic logo partial.
						 */
						require get_theme_file_path( 'partials/dynamic-logo.php' );
						?>
					</div>

					<div class="col-4 col-xl-3 d-flex align-items-start justify-content-end">
						<div class="text-end position-relative header-right">
							<button class="icon-btn verification-btn fw-bold"><?php esc_html_e( 'Verification', 'tes' ); ?></button>
						</div>
					</div>
				</div>
			</div>

			<div class="seperator-wrapper overflow-hidden">
				<div class="seperator gradient"></div>
			</div>
		</div>
	</header>

	<nav class="mt-4">
		<ul class="m-0 p-0 list-unstyled">
			<?php
			$primary_menu = \Tes\Utils::menu_tree( get_nav_menu_locations()['primary'] );
			foreach ( $primary_menu as $item ) {
				?>
				<li class="text-center my-3">
					<a href="<?php echo esc_url( $item->url ); ?>" class="fw-bold fs-3">
						<?php echo esc_html( $item->title ); ?>
					</a>
				</li>
				<?php
			}
			?>

			<div class="d-flex justify-content-center mt-4 mb-5">
				<a class="fw-bold verification-btn shuffle btn btn-primary" href="<?php echo esc_url( env( 'APP_URL', '#' ) ); ?>"><?php esc_html_e( 'Login', 'tes' ); ?></a>
			</div>

			<div class="d-flex justify-content-center mt-4 mb-5">
				<button class="icon-btn fw-bold fs-2 light-mode switcher-btn">+</button>
				<button class="icon-btn fw-bold fs-2 dark-mode ms-2 switcher-btn">-</button>
			</div>
		</ul>
	</nav>

	<div class="text-center mt-4">
		<small class="m-0"><?php echo esc_html( get_option( 'tes_address' ) ); ?></small>
	</div>

	<div class="text-center mt-2">
		<?php
		/**
		 * Include social icons partial.
		 */
		require get_theme_file_path( 'partials/social-icons.php' );
		?>
	</div>
</div>
