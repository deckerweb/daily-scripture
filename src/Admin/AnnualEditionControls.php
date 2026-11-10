<?php
/**
 * Small shared annual-edition controls for the data screen and editor integrations.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Admin;

use Deckerweb\DailyScripture\Data\AnnualEditions;

defined( 'ABSPATH' ) || exit;

/** Expose existing local editions without making provider requests. */
final class AnnualEditionControls {
	/**
	 * Build per-provider selection lists for blocks and optional builders.
	 *
	 * @return array Default, page-language and explicit installed choices.
	 */
	public static function choices(): array {
		$all = array();
		foreach ( array( 'herrnhuter', 'bible2' ) as $source ) {
			$all[ $source ] = array(
				''     => __( 'Existing default edition', 'daily-scripture' ),
				'auto' => __( 'Use page language', 'daily-scripture' ),
			);
			try {
				foreach ( AnnualEditions::installed( $source ) as $id => $edition ) {
					$all[ $source ][ $id ] = $edition['label'];
				}
			} catch ( \RuntimeException $error ) {
				// Unavailable storage must not prevent editing existing content.
				continue;
			}
		}
		return $all;
	}

	/**
	 * Render explicit website defaults and German/English assignments.
	 *
	 * @return void
	 */
	public static function settings(): void {
		echo '<h2>' . esc_html__( 'Annual editions and page languages', 'daily-scripture' ) . '</h2><p>' . esc_html__( 'Keep several editions of the same year. Existing blocks keep the default edition; choose “Use page language” in a block to use the German or English assignment below. Missing assignments never fall back to a different language.', 'daily-scripture' ) . '</p>';
		foreach ( array(
			'herrnhuter' => 'Die Losungen',
			'bible2'     => 'Bible 2.0',
		) as $source => $label ) {
			try {
				$editions = AnnualEditions::installed( $source );
			} catch ( \RuntimeException $error ) {
				echo '<p>' . esc_html( $error->getMessage() ) . '</p>';
				continue;
			}
			if ( ! $editions ) {
				continue;
			}
			echo '<section class="card"><h3>' . esc_html( $label ) . '</h3><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="daily_scripture_packages"><input type="hidden" name="operation" value="annual_settings"><input type="hidden" name="id" value="' . esc_attr( $source ) . '">';
			wp_nonce_field( 'daily_scripture_packages_annual_settings_' . $source );
			foreach ( array(
				'default' => __( 'Default edition', 'daily-scripture' ),
				'de'      => __( 'German page', 'daily-scripture' ),
				'en'      => __( 'English page', 'daily-scripture' ),
			) as $key => $title ) {
				$selected = 'default' === $key ? AnnualEditions::resolve_id( $source ) : AnnualEditions::mapped( $source, $key );
				echo '<p><label>' . esc_html( $title ) . ' <select name="annual_settings[' . esc_attr( $key ) . ']">';
				if ( 'default' !== $key ) {
					echo '<option value="">' . esc_html__( 'Not assigned', 'daily-scripture' ) . '</option>';
				}
				if ( '' !== $selected && ! isset( $editions[ $selected ] ) ) {
					echo '<option value="' . esc_attr( $selected ) . '" selected>' . esc_html__( 'Previously selected edition is unavailable', 'daily-scripture' ) . '</option>';
				}
				foreach ( $editions as $id => $edition ) {
					$lang = explode( '-', $edition['language'] )[0];
					if ( 'default' !== $key && 'und' !== $lang && $key !== $lang ) {
						continue;
					}
					echo '<option value="' . esc_attr( $id ) . '" ' . selected( $selected, $id, false ) . '>' . esc_html( $edition['label'] ) . '</option>';
				}
				echo '</select></label></p>';
			}
			echo '<p>' . esc_html__( 'For an older edition without language metadata, assign its language explicitly. Stored original files are not rewritten.', 'daily-scripture' ) . '</p>';
			submit_button( __( 'Save annual edition assignments', 'daily-scripture' ), 'secondary', 'submit', false );
			echo '</form></section>';
		}
		echo '<p>' . esc_html__( 'Only German official Losungen packages are currently offered. No English Losungen download or automatic translation is provided.', 'daily-scripture' ) . '</p>';
	}
}
