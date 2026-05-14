<?php
/**
 * Template Name: About page
 * 
 * @package TES
 */

get_header();
?>

<main id="main" class="site-main mt-5" role="main">
	<div class="container-xxl">
		<div class="row">
			<div class="col-12 col-xl-6 mb-4">
				<h1 class="fw-bold"><?php the_title(); ?></h1>

				<div class="entry-content mt-4">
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
    </div>
</main>

<?php
get_footer();
