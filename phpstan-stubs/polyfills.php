<?php
/**
 * WordPress PHP 7.4 polyfills for PHPStan.
 *
 * @package Auto_Floating_TOC
 */

/**
 * @param string $haystack Haystack.
 * @param string $needle   Needle.
 * @return bool
 */
function str_contains( $haystack, $needle ) {
	return true;
}

/**
 * @param string $haystack Haystack.
 * @param string $needle   Needle.
 * @return bool
 */
function str_starts_with( $haystack, $needle ) {
	return true;
}
