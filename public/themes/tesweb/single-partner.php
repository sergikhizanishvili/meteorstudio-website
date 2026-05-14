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
        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <div class="single-title mb-4 d-flex align-items-center">
                    <h1 class="fw-bold">
                        <?php echo esc_html( get_the_title() ); ?>
                    </h1>
                </div>

                <div class="single-content fw-bold">
                    <?php echo esc_html( get_field( 'description', get_the_ID() ) ); ?>
                </div>
            </div>

            <div class="col-12 col-md-6 mb-3">
                <div class="single-image">
                    <img class="img-fluid w-100" src="<?php echo esc_url( get_field( 'image', get_the_ID() ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
                </div>
            </div>

            <div class="col-12 mt-4">
                <div class="row mb-4">
                    <div class="col-6 d-flex align-items-center">
                        <h1 class="fw-bold">
                            <?php esc_html_e( 'Events', 'tes' ); ?>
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
                $partner    = get_field( 'api_id', get_the_ID() );
                $partner    = $partner ? $partner : 0;
                $start_date = isset( $_GET['start_date'] ) ? $_GET['start_date'] : null;
                $start_date = $start_date ? wp_date( 'Y-m-d', strtotime( $start_date ) ) : '2000-01-01';
                $end_date   = isset( $_GET['end_date'] ) ? $_GET['end_date'] : null;
                $end_date   = $end_date ? wp_date( 'Y-m-d', strtotime( $end_date ) ) : '2100-12-31';

                $args = [
                    'post_type'      => 'event',
                    'posts_per_page' => 12,
                    'orderby'        => 'meta_value',
                    'order'          => 'ASC',
                    'meta_key'       => 'start_date',
                    'meta_query'     => [
                        [
                            'key'     => 'partner',
                            'value'   => $partner,
                            'compare' => '=',
                        ],
                        [
                            'key'     => 'start_date',
                            'value'   => $start_date,
                            'compare' => '>=',
                        ],
                        [
                            'key'     => 'start_date',
                            'value'   => $end_date,
                            'compare' => '<=',
                        ],
                    ],
                ];

                $events = new WP_Query( $args );
                if ( $events->have_posts() ) {
                    ?>
                    <div class="row">
                        <?php
                        while ( $events->have_posts() ) {
                            $events->the_post();

                            $event       = get_post( get_the_ID() );
                            $list_poster = get_field( 'list_poster', get_the_ID() );
                            ?>
                            <div class="col-6 col-md-3 mb-3">
                                <a href="<?php echo esc_url( get_permalink( get_the_ID() ) ); ?>" class="d-inline-block mb-3 position-relative overflow-hidden">
                                    <div class="overflow-hidden d-inline-block">
                                        <img class="img-fluid list-poster" src="<?php echo esc_url( $list_poster ); ?>" alt="<?php echo esc_attr( get_the_title( get_the_ID() ) ); ?>" />
                                    </div>
                                </a>

                                <a href="<?php echo esc_url( get_permalink( get_the_ID() ) ); ?>" class="d-inline-block">
                                    <h5 class="mt-2 greyed"><?php echo wp_date( 'd F Y', strtotime( get_field( 'start_date', get_the_ID() ) ) ); ?></h5>
                                    <h5 class="fw-bold">
                                        <?php echo esc_html( Tes\Utils::event_list_title( $event ) ); ?>
                                    </h5>
                                </a>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                    <?php
                }

                wp_reset_postdata();
                ?>
            </div>
        </div>
	</div>
</main>

<?php
get_footer();
