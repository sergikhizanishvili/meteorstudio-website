<?php
/**
 * Theme Archive Resident Template.
 *
 * @package TES
 */

get_header();
?>

<main id="main" class="site-main mt-5" role="main">
	<div class="container-xxl">
		<h1 class="fw-bold mb-5">
			<?php esc_html_e( 'Residents', 'tes' ); ?>
		</h1>

		<?php
		if ( have_posts() ) {
			?>
			<ul class="list-inline list-unstyled m-0 p-0">
				<?php
				while ( have_posts() ) {
					the_post();
					?>
					<li class="list-inline-item me-5 mb-3">
						<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
							<a href="<?php the_permalink(); ?>">
								<h5 class="fw-bold d-flex">
									<img class="img-fluid resident-icon me-2" src="<?php echo esc_url( get_field( 'icon', get_the_ID() ) ); ?>" alt="<?php the_title(); ?>" />
									<span class="shuffle"><?php the_title(); ?></span>
								</h5>
							</a>
						</article>
					</li>
					<?php
				}
				?>
			</ul>
			<?php
		}
		?>

		<div class="d-block d-xl-flex align-items-center justify-content-between" style="margin-top: 4rem;">
			<h5 class="m-0 p-0">
				<?php esc_html_e( 'Generate random tracks of our residents', 'tes' ); ?>
			</h5>

			<button type="button" class="btn btn-primary mt-2 mt-xl-0" id="generateTrack">
				<?php esc_html_e( 'Generate', 'tes' ); ?>
			</button>
		</div>

		<div class="random-track mt-3">
			<?php
			$tracks = get_posts(
				[
					'post_type'      => 'track',
					'posts_per_page' => 1,
					'orderby'        => 'rand',
				]
			);

			if ( ! $tracks ) {
				return Utils::response(
					404,
					[
						'message' => __( 'No tracks found.', 'tes' ),
					]
				);
			}

			$track  = $tracks[0];
			$oembed = get_field( 'soundcloud_url', $track->ID );
			echo $oembed; // phpcs:ignore
			?>
		</div>
	</div>
</main>

<?php
get_footer();
