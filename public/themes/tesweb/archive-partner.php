<?php
/**
 * The template for displaying partners archive.
 *
 * @package TES
 */

get_header();
?>

<main id="main" class="site-main mt-5" role="main">
	<div class="container-xxl">
		<div class="archive-title mb-4 d-flex align-items-center">
			<h1 class="fw-bold">
				<?php esc_html_e( 'X TES', 'tes' ); ?>
			</h1>
		</div>

		<?php
		if ( have_posts() ) {
			?>
			<div class="row">
				<?php
				while ( have_posts() ) {
					the_post();
                    $image = get_field( 'image', get_the_ID() );
					?>
					<div class="col-6 col-md-3">
						<a href="<?php echo esc_url( get_permalink( get_the_ID() ) ); ?>" class="d-inline-block mb-3">
                            <img class="img-fluid" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
                            <h5 class="mt-2">
                                <?php echo esc_html( get_the_title() ); ?>
                            </h5>
                        </a>
					</div>
					<?php
				}

				echo do_shortcode( '[tes-pagination]' );
				?>
			</div>
			<?php
		}
		?>
	</div>
</main>

<?php
get_footer();
