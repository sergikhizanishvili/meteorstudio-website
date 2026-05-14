<?php
/**
 * Theme footer template.
 *
 * @package TES
 */

?>

<?php
echo do_shortcode( '[verification-modal]' ); ?>

<footer class="mt-auto">
	<div class="container-xl mt-5">
		<div class="seperator-wrapper overflow-hidden">
			<div class="seperator gradient"></div>
		</div>
	</div>

	<div class="container-xl py-3">
		<nav>
			<ul class="m-0 p-0 list-unstyled list-inline d-flex align-items-center justify-content-between justify-content-md-start">
				<?php
				$primary_menu = \Tes\Utils::menu_tree( get_nav_menu_locations()['footer'] );
				foreach ( $primary_menu as $item ) {
					?>
					<li class="list-inline-item me-0 me-md-4">
						<a href="<?php echo esc_url( $item->url ); ?>" class="fw-bold greyed">
							<?php echo esc_html( $item->title ); ?>
						</a>
					</li>
					<?php
				}
				?>
			</ul>
		</nav>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
