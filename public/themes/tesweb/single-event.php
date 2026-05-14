<?php
/**
 * Theme Single Template for events.
 *
 * @package TES
 */

get_header();
?>

<main id="main" class="site-main mt-5" role="main">
	<div class="container-xxl">
		<div class="row">
			<div class="col-12 col-xl-6 mb-4">
				<h1 class="fw-bold"><?php echo esc_html( Tes\Utils::event_list_title( get_post( get_the_ID() ) ) ); ?></h1>

				<div class="entry-date mt-3 greyed">
					<h5 class="fw-bold"><?php echo esc_html( wp_date( 'd F Y H:i', strtotime( get_field( 'start_date' ) ) ) ); ?></h5>
				</div>

				<div class="entry-content mt-4 fw-bold">
					<?php echo esc_html( get_field( 'description' ) ); ?>
				</div>

				<div class="entry-content mt-4">
					<h3 class="fw-bold mb-3"><?php esc_html_e( 'LINEUP', 'tes' ); ?></h3>

					<ul class="list-unstyled m-0 p-0">
						<?php
						$artists = json_decode( get_field( 'artists' ), true );
						foreach ( $artists as $artist ) {
							?>
							<li class="fw-bold fs-5"><?php echo esc_html( $artist['name'] ); ?></li>
							<?php
						}
						?>
					</ul>
				</div>

				<div class="entry-content mt-4">
					<h3 class="fw-bold mb-3"><?php esc_html_e( 'PRICE', 'tes' ); ?></h3>

					<p class="fs-5 fw-bold">
						<?php echo esc_html( get_field( 'price' ) ); ?> ₾
					</p>
				</div>
			</div>

			<div class="col-12 col-xl-6 mb-3">
				<?php
				$poster = get_field( 'poster', get_the_ID() );
				if ( $poster ) {
					?>
					<img class="img-fluid w-100" src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
					<?php
				}
				?>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
