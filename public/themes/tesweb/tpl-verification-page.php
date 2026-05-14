<?php
/**
 * Template Name: Verification Page
 * 
 * @package TES
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'min-vh-100 d-flex flex-column ' . TES_THEME ); ?>>
	<?php wp_body_open(); ?>

    <header class="<?php echo esc_attr( $header_theme ); ?> py-3">
	    <div class="container-xxl">
            <div class="row mb-3">
                <div class="col">
                    <?php
                    /**
                     * Include dynamic logo partial.
                     */
                    require get_theme_file_path( 'partials/dynamic-logo.php' );
                    ?>
                </div>

                <div class="col d-flex align-items-center justify-content-end">
                    <div>
                        <a class="d-inline-block fw-bold verification-btn shuffle btn btn-primary" href="<?php echo esc_url( env( 'APP_URL', '#' ) ); ?>"><?php esc_html_e( 'Login', 'tes' ); ?></a>

                        <div class="d-flex justify-content-end">
                            <button class="icon-btn fw-bold fs-2 light-mode switcher-btn">+</button>
                            <button class="icon-btn fw-bold fs-2 dark-mode ms-2 switcher-btn">-</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="seperator-wrapper overflow-hidden">
				<div class="seperator gradient"></div>
			</div>
        </div>
    </header>

    <main id="main" class="site-main mt-3" role="main">
        <div class="container-xxl" style="margin-bottom: 8rem;">
            <h1 class="fw-bold me-3 mb-5">
                <?php echo esc_html( get_the_title() ); ?>
            </h1>

            <?php echo do_shortcode( '[tes-verification-form]' ); ?>
        </div>
    </main>

    <?php wp_footer(); ?>
</body>
</html>