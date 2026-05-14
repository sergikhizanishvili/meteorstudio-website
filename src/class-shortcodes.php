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

namespace Tes;

/**
 * Shortcodes class.
 */
class Shortcodes {

    /**
     * Setup class.
     * 
     * @since 1.0.0
     */
    public function __construct() {

        add_shortcode( 'verification-modal', [ $this, 'verification_modal' ] );
        add_shortcode( 'date-filter', [ $this, 'date_filter' ] );
        add_shortcode( 'tes-pagination', [ $this, 'pagination' ] );
        add_shortcode( 'tes-verification-form', [ $this, 'verification_form' ] );
    }

    /**
     * TES Modal shortcode.
     * 
     * @return string|null
     * @since 1.0.0
     */
    public function verification_modal() : string|null {

        ob_start();
        require __DIR__ . '/includes/shortcode-verification-modal.php';
        return ob_get_clean();
    }

    /**
     * TES Verification form.
     * 
     * @return string|null
     * @since 1.0.0
     */
    public function verification_form() : string|null {

        ob_start();
        require __DIR__ . '/includes/partial-verification-form.php';
        return ob_get_clean();
    }

    /**
     * Date filter shortcode.
     * 
     * @return string|null
     * @since 1.0.0
     */
    public function date_filter() : string|null {

        ob_start();
        require __DIR__ . '/includes/shortcode-date-filter.php';
        return ob_get_clean();
    }

    /**
     * Pagination shortcode.
     * 
     * @return string|null
     * @since 1.0.0
     */
    public function pagination() : string|null {

        ob_start();
        require __DIR__ . '/includes/shortcode-pagination.php';
        return ob_get_clean();
    }
}
