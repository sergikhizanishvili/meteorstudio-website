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
<div class="wrap">
	<h2 class="wp-heading-inline">
		<?php esc_html_e( 'TES Settings', 'tes' ); ?>
	</h2>

	<form method="post" action="" style="margin-top: 25px;">
		<?php wp_nonce_field( 'tes-settings' ); ?>

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Dark Logo', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_header_logo_dark" id="tes_header_logo_dark" value="<?php echo esc_attr( $data['tes_header_logo_dark'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Light Logo', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_header_logo_light" id="tes_header_logo_light" value="<?php echo esc_attr( $data['tes_header_logo_light'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'TES URL', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_lust_tes_page" id="tes_lust_tes_page" value="<?php echo esc_attr( $data['tes_lust_tes_page'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Lust URL', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_lust_lust_page" id="tes_lust_lust_page" value="<?php echo esc_attr( $data['tes_lust_lust_page'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Garden URL', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_lust_garden_page" id="tes_lust_garden_page" value="<?php echo esc_attr( $data['tes_lust_garden_page'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Header Theme', 'tes' ); ?></th>
				<td>
					<select name="tes_header_theme" id="tes_header_theme">
						<option value=""><?php esc_html_e( 'Auto', 'tes' ); ?></option>
						<option value="header-light" <?php echo ( 'header-light' === $data['tes_header_theme'] ) ? 'selected' : ''; ?>><?php esc_html_e( 'Light', 'tes' ); ?></option>
						<option value="header-dark" <?php echo ( 'header-dark' === $data['tes_header_theme'] ) ? 'selected' : ''; ?>><?php esc_html_e( 'Dark', 'tes' ); ?></option>
					</select>
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Header Background', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_header_bg" id="tes_header_bg" value="<?php echo esc_attr( $data['tes_header_bg'] ); ?>">
					<p><?php esc_html_e( 'Image or video URL', 'tes' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 1', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_1" id="tes_logo_alt_1" value="<?php echo esc_attr( $data['tes_logo_alt_1'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 2', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_2" id="tes_logo_alt_2" value="<?php echo esc_attr( $data['tes_logo_alt_2'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 3', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_3" id="tes_logo_alt_3" value="<?php echo esc_attr( $data['tes_logo_alt_3'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 4', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_4" id="tes_logo_alt_4" value="<?php echo esc_attr( $data['tes_logo_alt_4'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 5', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_5" id="tes_logo_alt_5" value="<?php echo esc_attr( $data['tes_logo_alt_5'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 6', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_6" id="tes_logo_alt_6" value="<?php echo esc_attr( $data['tes_logo_alt_6'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 7', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_7" id="tes_logo_alt_7" value="<?php echo esc_attr( $data['tes_logo_alt_7'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 8', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_8" id="tes_logo_alt_8" value="<?php echo esc_attr( $data['tes_logo_alt_8'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 9', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_9" id="tes_logo_alt_9" value="<?php echo esc_attr( $data['tes_logo_alt_9'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 10', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_10" id="tes_logo_alt_10" value="<?php echo esc_attr( $data['tes_logo_alt_10'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 11', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_11" id="tes_logo_alt_11" value="<?php echo esc_attr( $data['tes_logo_alt_11'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 12', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_12" id="tes_logo_alt_12" value="<?php echo esc_attr( $data['tes_logo_alt_12'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 13', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_13" id="tes_logo_alt_13" value="<?php echo esc_attr( $data['tes_logo_alt_13'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 14', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_14" id="tes_logo_alt_14" value="<?php echo esc_attr( $data['tes_logo_alt_14'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 15', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_15" id="tes_logo_alt_15" value="<?php echo esc_attr( $data['tes_logo_alt_15'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 16', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_16" id="tes_logo_alt_16" value="<?php echo esc_attr( $data['tes_logo_alt_16'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 17', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_17" id="tes_logo_alt_17" value="<?php echo esc_attr( $data['tes_logo_alt_17'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 18', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_18" id="tes_logo_alt_18" value="<?php echo esc_attr( $data['tes_logo_alt_18'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 19', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_19" id="tes_logo_alt_19" value="<?php echo esc_attr( $data['tes_logo_alt_19'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Alternative Logo 20', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_logo_alt_20" id="tes_logo_alt_20" value="<?php echo esc_attr( $data['tes_logo_alt_20'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Club Address', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_address" id="tes_address" value="<?php echo esc_attr( $data['tes_address'] ); ?>">
					<p><?php esc_html_e( 'TES Club address', 'tes' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Instagram URL', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_instagram" id="tes_instagram" value="<?php echo esc_attr( $data['tes_instagram'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Facebook URL', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_fb" id="tes_fb" value="<?php echo esc_attr( $data['tes_fb'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Youtube URL', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_youtube" id="tes_youtube" value="<?php echo esc_attr( $data['tes_youtube'] ); ?>">
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Soundcloud URL', 'tes' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="tes_soundcloud" id="tes_soundcloud" value="<?php echo esc_attr( $data['tes_soundcloud'] ); ?>">
				</td>
			</tr>
		</table>

		<p>
			<input type="submit" name="update_tes_settings" id="update_tes_settings" class="button button-primary" value="<?php esc_attr_e( 'Save Changes', 'tes' ); ?>">
		</p>
	</form>
</div>
