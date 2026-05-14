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

declare( strict_types = 1 );

if ( ! function_exists( 'env' ) ) {

	/**
	 * Wrap up env function.
	 *
	 * @param string $key Environment variable key.
	 * @param mixed  $default Default return value.
	 * @return mixed
	 * @since 1.0.0
	 */
	function env( string $key, mixed $default = null ): mixed {
		$value = $_ENV[ $key ] ?? false;

		if ( false === $value ) {
			return $default;
		}

		switch ( strtolower( $value ) ) {
			case 'true':
			case '(true)':
				return true;
			case 'false':
			case '(false)':
				return false;
			case 'empty':
			case '(empty)':
				return '';
			case 'null':
			case '(null)':
				return null;
		}

		if ( preg_match( '/\A([\'"])(.*)\1\z/', $value, $matches ) ) {
			return $matches[2];
		}

		return $value;
	}
}
