<?php
/**
 * The template for displaying event archive.
 *
 * @package TES
 */

$type = isset( $_GET['type'] ) && 'prev' === $_GET['type'] ? 'prev' : 'upcoming'; // phpcs:ignore

get_header();
?>

<main id="main" class="site-main mt-5" role="main">
	<div class="container-xxl">
		<div class="row mb-4">
			<div class="col-12 col-md-6 d-flex align-items-center">
				<h1 class="fw-bold me-3">
					<?php esc_html_e( 'Events', 'tes' ); ?>
				</h1>

				<?php
				echo do_shortcode( '[date-filter]' );
				?>
			</div>

			<div class="col-12 col-md-6 d-flex align-items-center justify-content-start justify-content-md-end mt-3 mt-md-0">
				<a href="<?php echo esc_url( add_query_arg( 'type', 'upcoming', get_post_type_archive_link( 'event' ) ) ); ?>" class="btn <?php echo 'prev' !== $type ? 'btn-primary' : 'btn-secondary'; ?>">
					<?php esc_html_e( 'Upcoming Events', 'tes' ); ?>
				</a>

				<a href="<?php echo esc_url( add_query_arg( 'type', 'prev', get_post_type_archive_link( 'event' ) ) ); ?>" class="btn <?php echo 'prev' === $type ? 'btn-primary' : 'btn-secondary'; ?>">
					<?php esc_html_e( 'Previous Events', 'tes' ); ?>
				</a>
			</div>
		</div>

		<?php
		if ( have_posts() ) {
			?>
			<div class="row">
				<?php
				while ( have_posts() ) {
					the_post();
					$event       = get_post( get_the_ID() );
					$list_poster = get_field( 'list_poster', get_the_ID() );
					?>
					<div class="col-6 col-md-3 mb-3">
						<a href="<?php echo esc_url( get_permalink( get_the_ID() ) ); ?>" class="d-inline-block mb-3 position-relative overflow-hidden">
							<div class="overflow-hidden d-inline-block">
								<img class="img-fluid list-poster" src="<?php echo esc_url( $list_poster ); ?>" alt="<?php echo esc_attr( get_the_title( get_the_ID() ) ); ?>" />
							</div>
						</a>

						<a href="<?php echo esc_url( get_permalink( get_the_ID() ) ); ?>" class="d-inline-block">
							<h5 class="mt-2 greyed"><?php echo esc_html( wp_date( 'd F Y', strtotime( get_field( 'start_date', get_the_ID() ) ) ) ); ?></h5>
							<h5 class="fw-bold">
								<?php echo esc_html( Tes\Utils::event_list_title( $event ) ); ?>
							</h5>
						</a>
					</div>
					<?php
				}

				echo do_shortcode( '[tes-pagination]' );
				?>
			</div>
			<?php
		} else {
			?>

			<div class="row mt-4">
				<div class="col-12">
					<h5>
						<?php esc_html_e( 'Sorry! No events found for your query', 'tes' ); ?>
					</h5>
				</div>
			</div>

			<?php
		}
		?>
	</div>
</main>

<?php
get_footer();
