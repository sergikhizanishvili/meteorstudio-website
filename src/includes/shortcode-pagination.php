<?php
/**
 * Intellectual property rights, and copyright, reserved by TES Club as allowed by law include,
 * but are not limited to, the working concept, function, and behavior of this software,
 * the logical code structure and expression as written.
 *
 * @package     TES
 * @author      Sergi Khizanishvili https://sweb.ge/
 * @copyright   Copyright (c) TES Club, Inc (https://tes-club.com/)
 * @since       1.0.0
 */

global $wp_query;

if ( $wp_query->max_num_pages <= 1 ) {
	return;
}

$pagen          = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
$total          = (int) $wp_query->max_num_pages;
$prev           = $pagen > 1 ? get_pagenum_link( $pagen - 1 ) : false;
$first          = $pagen > 1 ? get_pagenum_link( 1 ) : false;
$ellipsis_start = $pagen > 3 ? true : false;
$current_prev   = $pagen > 2 ? get_pagenum_link( $pagen - 1 ) : false;
$current_page   = get_pagenum_link( $pagen );
$current_next   = $pagen < $total ? get_pagenum_link( $pagen + 1 ) : false;
$ellipsis_end   = $pagen < $total - 2 ? true : false;
$last           = $pagen < $total ? get_pagenum_link( $total ) : false;
$next           = $pagen < $total ? get_pagenum_link( $pagen + 1 ) : false;
?>

<div class="text-center mt-4">
	<ul class="list-inline m-0 p-0 list-unstyled tes-pagination">
		<!-- Previous page -->
		<li class="list-inline-item">
			<a href="<?php echo ( $prev ) ? esc_url( $prev ) : '#'; ?>" class="fw-bold me-2 prev-next <?php echo ( $prev ) ? '' : 'dis'; ?>">
				<i class="fas fa-arrow-left me-2"></i>
				<?php esc_html_e( 'Prev', 'tes' ); ?>
			</a>
		</li>

		<?php
		if ( 1 !== $pagen ) {
			?>
			<!-- First page -->
			<li class="list-inline-item">
				<a href="<?php echo ( $first ) ? esc_url( $first ) : '#'; ?>" class="<?php echo ( $first ) ? '' : 'dis active'; ?>">
					<?php echo esc_html( 1 ); ?>
				</a>
			</li>
			<?php
		}
		?>

		<?php
		if ( $ellipsis_start ) {
			?>
			<!-- Ellipsis -->
			<li class="list-inline-item">
				<a href="#" class="prev-start">
					...
				</a>
			</li>
			<?php
		}
		?>

		<?php
		if ( $current_prev ) {
			?>
			<!-- Current prev page -->
			<li class="list-inline-item">
				<a href="<?php echo esc_url( $current_prev ); ?>" class="">
					<?php echo esc_html( $pagen - 1 ); ?>
				</a>
			</li>
			<?php
		}
		?>
		
		<!-- Current page -->
		<li class="list-inline-item">
			<a href="#" class="dis btn btn-primary">
				<?php echo esc_html( $pagen ); ?>
			</a>
		</li>

		<?php
		if ( $current_next && $pagen + 1 !== $total ) {
			?>
			<!-- Current prev page -->
			<li class="list-inline-item">
				<a href="<?php echo esc_url( $current_next ); ?>" class="">
					<?php echo esc_html( $pagen + 1 ); ?>
				</a>
			</li>
			<?php
		}
		?>

		<?php
		if ( $ellipsis_end ) {
			?>
			<!-- Ellipsis end -->
			<li class="list-inline-item">
				<a href="#" class="prev-end">
					...
				</a>
			</li>
			<?php
		}
		?>

		<!-- Last page -->
		<?php
		if ( $last ) {
			?>
			<li class="list-inline-item">
				<a href="<?php echo esc_url( $last ); ?>" class="">
					<?php echo esc_html( $total ); ?>
				</a>
			</li>
			<?php
		}
		?>

		<!-- Next page -->
		<li class="list-inline-item">
			<a href="<?php echo ( $next ) ? esc_url( $next ) : '#'; ?>" class="fw-bold ms-2 prev-next <?php echo ( $next ) ? '' : 'dis'; ?>">
				<?php esc_html_e( 'Next', 'tes' ); ?>
				<i class="fas fa-arrow-right ms-2"></i>
			</a>
		</li>
	</ul>
</div>
