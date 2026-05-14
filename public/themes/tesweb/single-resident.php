<?php
/**
 * Theme Single Resident Template.
 *
 * @package TES
 */

get_header();
?>

<main id="main" class="site-main mt-5" role="main">
	<div class="container-xxl">
		<div class="row">
			<div class="col-12 col-xl-6 mb-4">
				<h1 class="fw-bold entry-title"><?php the_title(); ?></h1>

				<?php
				$custom = get_field( 'custom', get_the_ID() );
				if ( $custom ) {
					?>
					<div class="mt-4">
						<?php echo get_field( 'custom', get_the_ID() ); // phpcs:ignore ?>
					</div>
					<?php
				}
				?>

				<div class="entry-content mt-4">
					<?php echo esc_html( get_field( 'bio', get_the_ID() ) ); ?>
				</div>

				<div class="mt-4">
					<a target="_blank" href="<?php echo esc_url( get_field( 'presskit', get_the_ID() ) ); ?>" class="icon-btn">
						<h5>
							<i class="fa-solid fa-download me-2"></i>
							<?php esc_html_e( 'Download Presskit', 'tes' ); ?>
						</h5>
					</a>
				</div>

				<div class="social-icons mt-4">
					<ul class="list-unstyled m-0 p-0">
						<?php
						$instagram_url = get_field( 'instagram_url', get_the_ID() );
						if ( $instagram_url ) {
							?>
							<li class="mb-3">
								<a href="<?php echo esc_url( $instagram_url ); ?>" target="_blank">
									<img class="img-fluid object-dark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/instagram-dark.svg' ) ); ?>" alt="Instagram" />
									<img class="img-fluid object-light" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/instagram-light.svg' ) ); ?>" alt="Instagram" />
									<span class="ms-2"><?php esc_html_e( 'Instagram', 'tes' ); ?></span>
								</a>
							</li>
							<?php
						}

						$soundcloud_url = get_field( 'soundcloud_url', get_the_ID() );
						if ( $soundcloud_url ) {
							?>
							<li class="mb-3">
								<a href="<?php echo esc_url( $soundcloud_url ); ?>" target="_blank">
									<img class="img-fluid object-dark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/soundcloud-dark.svg' ) ); ?>" alt="Soundcloud" />
									<img class="img-fluid object-light" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/soundcloud-light.svg' ) ); ?>" alt="Soundcloud" />
									<span class="ms-2"><?php esc_html_e( 'Soundcloud', 'tes' ); ?></span>
								</a>
							</li>
							<?php
						}
						?>
					</ul>
				</div>

				<button type="button" class="btn btn-primary w-100 mt-5" data-bs-toggle="modal" data-bs-target="#verification">
					<?php esc_html_e( 'Booking Request', 'tes' ); ?>
				</button>
			</div>

			<div class="col-12 col-xl-6 mb-3">
				<div class="row">
					<div class="col-12">
						<?php
						$image = get_field( 'image', get_the_ID() );
						if ( $image ) {
							?>
							<img class="img-fluid w-100 mb-3 mb-md-0" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
							<?php
						}
						?>
					</div>

					<div class="col-12 mt-3">
						<div class="row">
							<?php
							$gallery = get_field( 'gallery', get_the_ID() );
							if ( $gallery ) {
								foreach ( $gallery as $key => $image ) {
									if ( $key > 1 ) {
										break;
									}
									?>
									<div class="col-6">
										<img class="img-fluid w-100 h-100 mb-3 mb-md-0" src="<?php echo esc_url( $image['full_image_url'] ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
									</div>
									<?php
								}
							}
							?>
						</div>
					</div>

					<div class="col-12 mt-3 resident-video">
						<?php
						$youtube_video = get_field( 'youtube_video', get_the_ID() );
						if ( $youtube_video ) {
							echo $youtube_video; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
