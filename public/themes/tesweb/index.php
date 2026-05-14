<?php
/**
 * Theme Archive Template.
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
					<?php
					if ( ! is_category() ) {
						esc_html_e( 'Blog', 'tes' );
					} else {
						echo get_the_archive_title(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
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
			<div class="row">
				<?php
				while ( have_posts() ) {
					the_post();
					?>
					<div class="col-6 col-xl-3 mb-3">
						<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
							<a href="<?php the_permalink(); ?>">
								<div class="d-inline-block overflow-hidden">
									<img src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>" alt="<?php the_title(); ?>" class="img-fluid list-poster" />
								</div>
							</a>

							<?php
							$categories = get_the_category();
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
								<?php echo esc_html( get_the_date() ); ?>
							</div>

							<a href="<?php the_permalink(); ?>">
								<h6 class="fw-bold mt-2"><?php the_title(); ?></h6>
							</a>
						</article>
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
						<?php esc_html_e( 'Sorry! No articles found for your query', 'tes' ); ?>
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
