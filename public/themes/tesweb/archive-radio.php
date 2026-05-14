<?php
/**
 * The template for displaying radio archive.
 *
 * @package TES
 */

get_header();
?>

<main id="main" class="site-main mt-5" role="main">
	<div class="container-xxl">
		<div class="row mb-4">
			<div class="col-6 d-flex align-items-center">
				<h1 class="fw-bold">
					<?php esc_html_e( 'Radio', 'tes' ); ?>
				</h1>
			</div>

			<div class="d-none d-xl-block col-12 col-xl-3"></div>

			<div class="col-12 col-xl-3 d-flex align-items-center justify-content-start justify-content-xl-end">
				<?php
				echo do_shortcode( '[date-filter]' );
				?>
			</div>
		</div>

		<?php
		if ( have_posts() ) {
			?>
			<div class="row radio-videos">
				<?php
				while ( have_posts() ) {
					the_post();
					$video = get_field( 'youtube_url', get_the_ID() );
					?>
					<div class="col-6 col-md-6 col-xl-3 mb-3">
						<?php echo $video; ?>
						<h6 class="mt-2 greyed"><?php echo wp_date( 'd F Y', strtotime( get_field( 'date', $event->ID ) ) ); ?></h6>
						<h6 class="fw-bold">
							<?php echo esc_html( get_the_title() ); ?>
						</h6>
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
						<?php esc_html_e( 'Sorry! No radios found for your query', 'tes' ); ?>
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
