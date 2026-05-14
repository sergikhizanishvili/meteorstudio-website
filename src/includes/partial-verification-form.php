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

$params = wp_remote_get( env( 'API_URL' ) . '/params' );
$params = json_decode( wp_remote_retrieve_body( $params ), true )['data'];
?>

<form method="post" action="#" id="verificationForm">
    <div class="row">
        <div class="col-12 col-md-6 mb-4">
            <input class="form-control" type="text" id="first_name" name="first_name" placeholder="<?php esc_attr_e( 'First Name', 'tes' ); ?>" data-type="text" data-required="true" />
        </div>

        <div class="col-12 col-md-6 mb-4">
            <input class="form-control" type="text" id="last_name" name="last_name" placeholder="<?php esc_attr_e( 'Last Name', 'tes' ); ?>" data-type="text" data-required="true" />
        </div>

        <div class="col-12 col-md-6 mb-4 position-relative">
            <input class="form-control datepicker" type="text" id="birth_date" name="birth_date" class="datepicker" placeholder="<?php esc_attr_e( 'Birth Date (YYYY-mm-dd)', 'tes' ); ?>" data-type="birthdate" data-required="true" />
            <img class="calendar-icon object-dark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/calendar-dark.svg' ) ); ?>" alt="Calendar" />
            <img class="calendar-icon object-light" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/calendar-light.svg' ) ); ?>" alt="Calendar" />
        </div>

        <div class="col-12 col-md-6 mb-4">
            <input class="form-control" type="text" id="email" name="email" placeholder="<?php esc_attr_e( 'Email Address', 'tes' ); ?>" data-type="email" data-required="true" />
        </div>

        <div class="col-4 col-md-2 mb-4">
            <select class="form-select" name="phone_code" id="phone_code" data-type="integer" data-required="true">
                <option value=""><?php esc_attr_e( 'Code', 'tes' ); ?></option>
                <?php
                foreach ( $params['phone_codes'] as $phone_code ) {
                    ?>
                    <option value="<?php echo esc_attr( $phone_code['value'] ); ?>" <?php echo ( 995 == $phone_code['value'] ) ? 'selected' : ''; // phpcs:ignore ?>>
                        <?php echo esc_html( $phone_code['label'] ); ?>
                    </option>
                    <?php
                }
                ?>
            </select>
        </div>

        <div class="col-8 col-md-4 mb-4">
            <input class="form-control" type="text" id="phone" name="phone" placeholder="<?php esc_attr_e( 'Phone number', 'tes' ); ?>" data-type="integer" data-required="true" />
        </div>

        <div class="col-12 col-md-6 mb-4">
            <select class="form-select" name="country" id="country" data-type="text">
                <option value=""><?php esc_attr_e( 'Country', 'tes' ); ?></option>
                <?php
                foreach ( $params['countries'] as $country ) {
                    ?>
                    <option value="<?php echo esc_attr( $country['value'] ); ?>" <?php echo ( 'GE' === $country['value'] ) ? 'selected' : ''; ?>>
                        <?php echo esc_html( $country['label'] ); ?>
                    </option>
                    <?php
                }
                ?>
            </select>
        </div>

        <div class="col-12 col-md-6 mb-4">
            <input class="form-control" type="text" id="pid" name="pid" placeholder="<?php esc_attr_e( 'Personal / Passport #', 'tes' ); ?>" data-type="text" data-required="true" />
        </div>

        <div class="col-12 col-md-6 mb-4">
            <input class="form-control" type="text" id="instagram_url" name="instagram_url" placeholder="<?php esc_attr_e( 'Instagram URL', 'tes' ); ?>" data-type="url" data-required="false" />
        </div>

        <div class="col-12 col-md-6 mb-4">
            <input class="form-control" type="text" id="facebook_url" name="facebook_url" placeholder="<?php esc_attr_e( 'Facebook URL', 'tes' ); ?>" data-type="url" data-required="false" />
        </div>

        <div class="col-12 col-md-6 mb-4">
            <input class="form-control" type="text" name="bio" id="bio" placeholder="<?php esc_attr_e( 'Additional Information (optional)', 'tes' ); ?>" data-type="text" data-required="false" />
        </div>

        <div class="col-12 mb-4">
            <label for="avatar"><?php esc_attr_e( 'Select your photo', 'tes' ); ?></label>
            <input class="form-control" type="file" name="avatar" id="avatar" data-type="image" data-required="true" />
        </div>

        <div class="col-12 mt-4">
            <h3><?php esc_attr_e( 'LET\'S PLAY A GAME', 'tes' ); ?></h3>
            <p><?php esc_attr_e( 'This is not a quiz. It\'s a mirror. Don\'t perform. Just respond.', 'tes' ); ?>
            <ul>
                <li><?php esc_attr_e( 'Write your answers in English or Georgian — one language only.', 'tes' ); ?></li>
                <li><?php esc_attr_e( 'Minimum 160 characters per answer. No shortcuts. No lies.', 'tes' ); ?></li>
            </ul>

            <div class="col-12 mt-4 mb-4">
                <textarea
                    class="form-control"
                    name="quiz"
                    id="question1"
                    rows="3"
                    data-type="text"
                    data-required="true"
                    placeholder="<?php esc_attr_e( 'What\'s something that always makes you stay longer than planned—be it a place, a sound, or a person? Describe the feeling.', 'tes' ); ?>"
                ></textarea>
            </div>

            <div class="col-12 mb-4">
                <textarea
                    class="form-control"
                    name="quiz"
                    id="question2"
                    rows="3"
                    data-type="text"
                    data-required="true"
                    placeholder="<?php esc_attr_e( 'What\'s something that always makes you stay longer than planned—be it a place, a sound, or a person? Describe the feeling.', 'tes' ); ?>"
                ></textarea>
            </div>

            <div class="col-12 mb-4">
                <textarea
                    class="form-control"
                    name="quiz"
                    id="question3"
                    rows="3"
                    data-type="text"
                    data-required="true"
                    placeholder="<?php esc_attr_e( 'If your energy tonight had a color, texture, and temperature—what would it be, and why?', 'tes' ); ?>"
                ></textarea>
            </div>

            <div class="col-12 mb-4">
                <textarea
                    class="form-control"
                    name="quiz"
                    id="question4"
                    rows="3"
                    data-type="text"
                    data-required="true"
                    placeholder="<?php esc_attr_e( 'Describe a scene that lives in your memory like a movie. It can be dreamy, raw, stupid, or magic. What makes it unforgettable?', 'tes' ); ?>"
                ></textarea>
            </div>
        </div>

        <div class="col-12 mb-5 mt-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="consent" id="consent" data-type="checkbox" data-required="true" />
                <label class="form-check-label" for="consent"><?php echo esc_html_e( 'By Ticking, you agree with our', 'tes' ); ?> <a href="#" class="text-decoration-underline"><?php esc_html_e( 'Privacy policy', 'tes' ); ?></a></label>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">
                <?php esc_html_e( 'Submit Form', 'tes' ); ?>
            </button>
        </div>
    </div>
</form>

<div id="verificationFormSuccess" class="d-none">
    <div class="d-flex align-items-center justify-content-center mt-5">
        <img class="img-fluid" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/check-gradient.svg' ) ); ?>" alt="Success" />
        <span class="ms-2 fs-5 fw-bold"><?php esc_html_e( 'Verification form sent successfully', 'tes' ); ?></span>
    </div>

    <a href="<?php echo esc_url( home_url() ); ?>" class="btn btn-primary w-100 mt-5">
        <?php esc_html_e( 'Back to Home', 'tes' ); ?>
    </a>
</div>