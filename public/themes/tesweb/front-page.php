<?php
/**
 * Front page template.
 *
 * @package TES
 */

get_header();
?>

<main id="main" class="site-main mt-4" role="main">
	<div class="container-xxl">
		<div class="row">
			<div class="col-12 col-xl-3">
				<div class="swiper week-program-swiper d-none d-xl-block">
					<div class="d-flex align-items-center justify-content-between mb-4">
						<h3 class="fw-bold  m-0 p-0">
							<?php echo esc_html_e( 'Week Program', 'tes' ); ?>
						</h3>

						<div class="d-flex align-items-center justify-content-end">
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
						$upcoming_events = Tes\Utils::get_next_weeks_events();
						foreach ( $upcoming_events as $key => $events ) {
							if ( empty( $events ) ) {
								continue;
							}
							?>
							<div class="swiper-slide">
								<?php
								foreach ( $events as $event ) {
									$poster = get_field( 'poster', $event->ID );
									?>
									<a href="<?php echo esc_url( get_permalink( $event->ID ) ); ?>" class="d-inline-block w-100">
										<div class="single-week-event" data-poster="<?php echo esc_url( $poster ); ?>">
											<div class="d-flex align-items-center justify-content-between">
												<h6 class="mt-2 shuffle front-5"><?php echo esc_html( wp_date( 'd F Y', strtotime( get_field( 'start_date', $event->ID ) ) ) ); ?></h6>
												<h6 class="opacity-50 shuffle front-5 m-0 p-0"><?php echo esc_html( wp_date( 'H:i', strtotime( get_field( 'start_date', $event->ID ) ) ) ); ?></h6>
											</div>
											<?php echo Tes\Utils::event_front_title( $event ); // phpcs:ignore ?>
											<div class="sep my-3"></div>
										</div>
									</a>
									<?php
								}
								?>
							</div>
							<?php
						}
						?>
					</div>
				</div>

				<div class="swiper week-program-swiper-mob d-block d-xl-none">
					<div class="d-flex align-items-center justify-content-between mb-4">
						<h3 class="fw-bold  m-0 p-0">
							<?php echo esc_html_e( 'Week Program', 'tes' ); ?>
						</h3>

						<div class="d-flex align-items-center justify-content-end">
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
						$upcoming_events_mobile = [];
						foreach ( $upcoming_events as $key => $events ) {
							if ( empty( $events ) ) {
								continue;
							}

							foreach ( $events as $event ) {
								$upcoming_events_mobile[] = $event;
							}
						}
						foreach ( $upcoming_events_mobile as $key => $event ) {
							?>
							<div class="swiper-slide">
								<a href="<?php echo esc_url( get_permalink( $event->ID ) ); ?>" class="d-inline-block w-100">
									<div class="single-week-event" data-poster="<?php echo esc_url( $poster ); ?>">
										<div class="d-flex align-items-center justify-content-between">
											<h6 class="shuffle front-5 me-2"><?php echo esc_html( wp_date( 'd F Y', strtotime( get_field( 'start_date', $event->ID ) ) ) ); ?></h6>
											<h6 class="opacity-50 shuffle front-5 me-2 mb-0 p-0"><?php echo esc_html( wp_date( 'H:i', strtotime( get_field( 'start_date', $event->ID ) ) ) ); ?></h6>
										</div>
										<?php echo Tes\Utils::event_front_title( $event ); // phpcs:ignore ?>
									</div>
								</a>
							</div>
							<?php
						}
						?>
					</div>
				</div>
			</div>

			<div class="col-12 col-xl-5 mt-4 mt-xl-0">
				<div class="mb-4">
					<h3 class="fw-bold m-0 p-0">
						<?php echo esc_html_e( 'Upcoming event', 'tes' ); ?>
					</h3>
				</div>

				<img class="w-100 img-fluid single-week-event-poster" src="<?php echo esc_url( get_field( 'poster', $upcoming_events[0][0]->ID ) ); ?>" data-poster="<?php echo esc_url( get_field( 'poster', $upcoming_events[0][0]->ID ) ); ?>" />

				<h5 class="fw-bold mt-3"><?php esc_html_e( 'Events', 'tes' ); ?></h5>
			</div>

			<div class="col-12 col-xl-4">
				<div class="swiper months-swiper">
					<div class="d-flex align-items-center justify-content-between mb-4">
						<h3 class="fw-bold  m-0 p-0">
							&nbsp;
						</h3>

						<div class="d-flex align-items-center justify-content-end">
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
						$months = get_posts(
							[
								'post_type'   => 'month',
								'post_status' => 'publish',
								'numberposts' => -1,
								'order'       => 'ASC',
								'orderby'     => 'date',
							]
						);

						foreach ( $months as $key => $month ) {
							$month_number = get_field( 'month', $month->ID );
							$month_number = $month_number ? (int) $month_number : 0;
							$active       = (int) wp_date( 'm' ) === $month_number ? 'active' : '';
							?>
							<div class="swiper-slide <?php echo esc_attr( $active ); ?>" data-index="<?php echo esc_attr( $key ); ?>">
								<a href="<?php echo esc_url( get_post_type_archive_link( 'month' ) . '?yr=' . get_field( 'year', $month->ID ) ); ?>">
									<img class="w-100 img-fluid" src="<?php echo esc_url( get_the_post_thumbnail_url( $month->ID, 'full' ) ); ?>" />
									<h5 class="fw-bold mt-3"><?php esc_html_e( 'Featured art of', 'tes' ); ?> <?php echo esc_html( Tes\Utils::month_name( $month_number ) ); ?></h5>
								</a>
							</div>
							<?php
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
