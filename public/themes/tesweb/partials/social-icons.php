<?php
/**
 * Theme partials: Social icons for the theme.
 *
 * @package TES
 */

?>

<ul class="list-inline list-unstyled m-0 p-0 d-none d-xl-block">
	<li class="list-inline-item">
		<a target="_blank" href="<?php echo esc_url( get_option( 'tes_instagram' ) ); ?>">
			<img class="img-fluid object-dark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/instagram-dark.svg' ) ); ?>" alt="Instagram" />
			<img class="img-fluid object-light" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/instagram-light.svg' ) ); ?>" alt="Instagram" />
		</a>
	</li>

	<li class="list-inline-item">
		<a target="_blank" href="<?php echo esc_url( get_option( 'tes_fb' ) ); ?>">
			<img class="img-fluid object-dark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/fb-dark.svg' ) ); ?>" alt="Facebook" />
			<img class="img-fluid object-light" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/fb-light.svg' ) ); ?>" alt="Facebook" />
		</a>
	</li>

	<li class="list-inline-item">
		<a target="_blank" href="<?php echo esc_url( get_option( 'tes_youtube' ) ); ?>">
			<img class="img-fluid object-dark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/youtube-dark.svg' ) ); ?>" alt="Youtube" />
			<img class="img-fluid object-light" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/youtube-light.svg' ) ); ?>" alt="Youtube" />
		</a>
	</li>

	<li class="list-inline-item">
		<a target="_blank" href="<?php echo esc_url( get_option( 'tes_soundcloud' ) ); ?>">
			<img class="img-fluid object-dark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/soundcloud-dark.svg' ) ); ?>" alt="Soundcloud" />
			<img class="img-fluid object-light" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/soundcloud-light.svg' ) ); ?>" alt="Soundcloud" />
		</a>
	</li>
</ul>
