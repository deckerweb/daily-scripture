<?php
/**
 * Read optional multilingual APIs without switching global language or changing queries.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Core;

use Deckerweb\DailyScripture\Data\AnnualEditions;

defined( 'ABSPATH' ) || exit;

/** Resolve content language separately from an administrator's interface language. */
final class ContentLanguage {
	/**
	 * Resolve the current post first, including native server-side block previews.
	 *
	 * @return string Normalized content language or undetermined marker.
	 */
	public static function current(): string {
		$post_id = get_the_ID();
		if ( function_exists( 'pll_current_language' ) ) {
			$value = $post_id && function_exists( 'pll_get_post_language' ) ? pll_get_post_language( $post_id, 'locale' ) : false;
			return AnnualEditions::language( $value ? $value : pll_current_language( 'locale' ) );
		}
		if ( has_filter( 'wpml_current_language' ) ) {
			$details = $post_id ? apply_filters( 'wpml_post_language_details', null, $post_id ) : null;
			$value   = is_array( $details ) ? ( $details['locale'] ?? $details['language_code'] ?? '' ) : apply_filters( 'wpml_current_language', null );
			return AnnualEditions::language( $value );
		}
		if ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
			return 'und';
		}
		// The raw site option avoids an administrator's personal locale in previews.
		$locale = get_option( 'WPLANG', '' );
		return AnnualEditions::language( $locale ? $locale : 'en_US' );
	}
}
