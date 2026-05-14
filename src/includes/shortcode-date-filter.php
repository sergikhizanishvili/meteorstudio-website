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

$start_date = isset( $_GET['start_date'] ) ? $_GET['start_date'] : null; // phpcs:ignore
$start_date = $start_date ? wp_date( 'Y-m-d', strtotime( $start_date ) ) : '';
$end_date   = isset( $_GET['end_date'] ) ? $_GET['end_date'] : null; // phpcs:ignore
$end_date   = $end_date ? wp_date( 'Y-m-d', strtotime( $end_date ) ) : '';

?>

<div class="dropdown">
	<button type="button" data-bs-toggle="dropdown" class="btn btn-primary" >
		<?php
		if ( $start_date || $end_date ) {
			echo esc_html( wp_date( 'd.m.Y', strtotime( $start_date ) ) . ' - ' . wp_date( 'd.m.Y', strtotime( $end_date ) ) );
		} else {
			esc_html_e( 'Date filter', 'tes' );
		}
		?>
	</button>

	<div class="dropdown-menu bs dropdown-menu-end p-3 text-center">
		<form method="post" action="#" id="dateFilter">
			<input type="text" name="start_date" class="datepicker form-control mb-2" placeholder="<?php esc_attr_e( 'Start date', 'tes' ); ?>" value="<?php echo esc_attr( $start_date ); ?>">
			<input type="text" name="end_date" class="datepicker form-control mb-2" placeholder="<?php esc_attr_e( 'End date', 'tes' ); ?>" value="<?php echo esc_attr( $end_date ); ?>">
			<button type="submit" class="btn btn-primary w-100 mt-2"><?php esc_html_e( 'Filter', 'tes' ); ?></button>

			<button type="button" class="icon-btn mt-3" id="resetDateFilters">
				<i class="fas fa-times me-2"></i>
				<?php esc_html_e( 'Reset filters', 'tes' ); ?>
			</button>
		</form>
	</div>
</div>
