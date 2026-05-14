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

?>
<div class="modal fade" id="verification" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content p-2 p-xl-4">
			<div class="modal-header d-flex align-items-center justify-content-between">
				<h1 class="modal-title fs-5">
					<?php esc_html_e( 'Verification', 'tes' ); ?>
				</h1>

				<button type="button" class="icon-btn" data-bs-dismiss="modal">
					<img class="img-fluid object-dark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/xmark-dark.svg' ) ); ?>" />
					<img class="img-fluid object-light" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/xmark-light.svg' ) ); ?>" />
				</button>
			</div>

			<div class="modal-body py-4">
				<?php require __DIR__ . '/partial-verification-form.php'; ?>
			</div>
		</div>
	</div>
</div>
