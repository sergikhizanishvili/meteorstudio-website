<?php
/**
 * Theme Single Template.
 *
 * @package TES
 */

get_header();
?>

<main id="main" class="site-main mt-5" role="main">
	<div class="container-xxl">
		<div class="row">
			<div class="col-12 col-xl-6 mb-4">
				<?php
				$categories = get_the_category();
				if ( $categories ) {
					?>
					<div class="entry-categories mb-3">
						<?php
						foreach ( $categories as $category ) {
							?>
							<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="badge bg-secondary text-light p-2 fs-6"><?php echo esc_html( $category->name ); ?></a>
							<?php
						}
						?>
					</div>
					<?php
				} else {
					?>
					<a class="badge bg-secondary"><?php esc_html_e( 'Blog', 'tes' ); ?></a>
					<?php
				}
				?>

				<h1 class="fw-bold"><?php the_title(); ?></h1>

				<div class="entry-date mt-3 greyed">
					<?php echo esc_html( get_the_date() ); ?>
				</div>

				<div class="entry-content mt-5">
					<?php the_content(); ?>
				</div>
			</div>

			<div class="col-12 col-xl-6 mb-3">
				<div class="row">
					<div class="col-12 mb-3">
						<?php
						$image = get_the_post_thumbnail_url( get_the_ID(), 'full' );
						if ( $image ) {
							?>
							<img class="img-fluid w-100" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
							<?php
						}
						?>
					</div>

					<div class="col-12">
						<?php
						$gallery = get_field( 'gallery', get_the_ID() );
						if ( $gallery ) {
							?>
							<div class="row">
								<?php
								foreach ( $gallery as $key => $image ) {
									if ( $key > 1 ) {
										break;
									}
									?>
									<div class="col-6">
										<img class="img-fluid h-100" src="<?php echo esc_url( $image['full_image_url'] ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
									</div>
									<?php
								}
								?>
							</div>
							<?php
						}
						?>
					</div>
				</div>
			</div>
		</div>

		<div class="row mt-4 d-none d-xl-flex">
			<div class="col-12">
				<div class="swiper related-posts-swiper">
					<div class="d-flex align-items-center justify-content-between mb-3">
						<h1 class="fw-bold"><?php esc_html_e( 'Related blogs', 'tes' ); ?></h1>

						<div class="d-flex align-items-center justify-content-end">
							<div class="swiper-custom-pagination ms-2"></div>

							<button type="button" class="swiper-custom-button-prev icon-btn ms-2">
								<i class="fas fa-arrow-left"></i>
							</button>

							<button type="button" class="swiper-custom-button-next icon-btn ms-2">
								<i class="fas fa-arrow-right"></i>
							</button>
						</div>
					</div>

					<div class="swiper-wrapper">
						<?php
						$related_posts = get_posts(
							[
								'category__in' => wp_get_post_categories( get_the_ID() ),
								'numberposts'  => 5,
								'exclude'      => get_the_ID(),
							]
						);

						foreach ( $related_posts as $single ) {
							?>
							<div class="swiper-slide">
								<article id="post-<?php $single->ID; ?>" <?php post_class( $single->ID ); ?>>
									<a href="<?php the_permalink( $single->ID ); ?>">
										<div class="d-inline-block overflow-hidden">
											<img src="<?php echo esc_url( get_the_post_thumbnail_url( $single->ID, 'full' ) ); ?>" alt="<?php get_the_title( $single->ID ); ?>" class="img-fluid list-poster" />
										</div>
									</a>

									<?php
									$categories = get_the_category( $single->ID );
									if ( $categories ) {
										?>
										<div class="entry-categories mt-2">
											<?php
											foreach ( $categories as $category ) {
												?>
												<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="badge bg-secondary text-light p-2"><?php echo esc_html( $category->name ); ?></a>
												<?php
											}
											?>
										</div>
										<?php
									} else {
										?>
										<a class="badge bg-secondary"><?php esc_html_e( 'Blog', 'tes' ); ?></a>
										<?php
									}
									?>

									<div class="entry-date mt-2 greyed">
										<?php echo esc_html( get_the_date( 'd F Y', $single->ID ) ); ?>
									</div>

									<a href="<?php the_permalink( $single->ID ); ?>">
										<h6 class="fw-bold mt-2"><?php echo esc_html( get_the_title( $single->ID ) ); ?></h6>
									</a>
								</article>
							</div>
							<?php
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="swiper related-posts-swiper d-block d-xl-none mt-4 ps-3">
		<div class="d-flex align-items-center justify-content-between mb-3 pe-3">
			<h1 class="fw-bold"><?php esc_html_e( 'Related blogs', 'tes' ); ?></h1>

			<div class="d-flex align-items-center justify-content-end">
				<div class="swiper-custom-pagination ms-2"></div>

				<button type="button" class="swiper-custom-button-prev icon-btn ms-2">
					<i class="fas fa-arrow-left"></i>
				</button>

				<button type="button" class="swiper-custom-button-next icon-btn ms-2">
					<i class="fas fa-arrow-right"></i>
				</button>
			</div>
		</div>

		<div class="swiper-wrapper">
			<?php
			$related_posts = get_posts(
				[
					'category__in' => wp_get_post_categories( get_the_ID() ),
					'numberposts'  => 5,
					'exclude'      => get_the_ID(),
				]
			);

			foreach ( $related_posts as $single ) {
				?>
				<div class="swiper-slide">
					<article id="post-<?php $single->ID; ?>" <?php post_class( $single->ID ); ?>>
						<a href="<?php the_permalink( $single->ID ); ?>">
							<div class="d-inline-block overflow-hidden">
								<img src="<?php echo esc_url( get_the_post_thumbnail_url( $single->ID, 'full' ) ); ?>" alt="<?php get_the_title( $single->ID ); ?>" class="img-fluid list-poster" />
							</div>
						</a>

						<?php
						$categories = get_the_category( $single->ID );
						if ( $categories ) {
							?>
							<div class="entry-categories mt-2">
								<?php
								foreach ( $categories as $category ) {
									?>
									<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="badge bg-secondary text-light p-2"><?php echo esc_html( $category->name ); ?></a>
									<?php
								}
								?>
							</div>
							<?php
						} else {
							?>
							<a class="badge bg-secondary"><?php esc_html_e( 'Blog', 'tes' ); ?></a>
							<?php
						}
						?>

						<div class="entry-date mt-2 greyed">
							<?php echo esc_html( get_the_date( 'd F Y', $single->ID ) ); ?>
						</div>

						<a href="<?php the_permalink( $single->ID ); ?>">
							<h6 class="fw-bold mt-2"><?php echo esc_html( get_the_title( $single->ID ) ); ?></h6>
						</a>
					</article>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</main>

<?php
get_footer();
