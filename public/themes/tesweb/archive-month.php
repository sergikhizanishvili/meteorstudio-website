<?php
/**
 * The template for displaying event archive.
 *
 * @package TES
 */

$year = isset( $_GET['yr'] ) ? (int) $_GET['yr'] : date( 'Y' ); // phpcs:ignore

get_header();
?>

<main id="main" class="site-main mt-4" role="main">
	<div class="container-xxl">
		<div class="row mb-4">
			<div class="col-12 text-center">
				<div class="d-flex align-items-center justify-content-center">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'month' ) . '?yr=' . $year - 1 ); ?>" class="swiper-custom-button-prev icon-btn me-2">
						<i class="fas fa-arrow-left"></i>
					</a>

					<h3 class="m-0 p-0"><?php echo esc_html( $year ); ?></h3>

					<a href="<?php echo esc_url( get_post_type_archive_link( 'month' ) . '?yr=' . $year + 1 ); ?>" class="swiper-custom-button-next icon-btn ms-2">
						<i class="fas fa-arrow-right"></i>
					</a>
				</div>
			</div>
		</div>

		<?php
		if ( have_posts() ) {
			?>
			<div class="row">
				<?php
				while ( have_posts() ) {
					the_post();
					?>
					<div class="col-6 col-md-3 mb-3">
						<a href="<?php echo esc_url( get_permalink( get_the_ID() ) ); ?>" class="d-inline-block position-relative overflow-hidden">
							<div class="overflow-hidden d-inline-block">
								<img class="img-fluid list-poster" src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>" alt="<?php echo esc_attr( get_the_title( get_the_ID() ) ); ?>" />
							</div>
						</a>

						<a href="<?php echo esc_url( get_permalink( get_the_ID() ) ); ?>" class="d-inline-block">
							<h5 class="fw-bold">
								<?php echo esc_html( Tes\Utils::month_name( get_field( 'month', get_the_ID() ) ) ); ?>
							</h5>
						</a>
					</div>
					<?php
				}
				?>
			</div>
			<?php
		} else {
			?>

			<div class="row mt-4">
				<div class="col-12">
					<h5>
						<?php esc_html_e( 'Sorry! No items found for your query', 'tes' ); ?>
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
