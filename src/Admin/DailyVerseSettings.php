<?php
/**
 * Website-local Bible assignments for the optional AO Lab daily verse.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Admin;

use Deckerweb\DailyScripture\Bible\{DailyVerse, TranslationManager};
defined( 'ABSPATH' ) || exit;

/** Reuses the existing authorized package dispatcher and single-use notice flow. */
final class DailyVerseSettings {
	/** Render a separate assignment form on the existing data sources screen. @return void */
	public static function fields(): void {
		$settings = DailyVerse::settings();
		echo '<section class="card"><h2>' . esc_html__( 'Verse of the Day · AO Lab', 'daily-scripture' ) . '</h2><p>' . esc_html__( 'A separate daily selection, with the unchanged text from your chosen Bible edition. The reference list is included locally; no daily provider request or annual import is needed. Losungen and Bible 2.0 remain independent.', 'daily-scripture' ) . '</p><p>' . esc_html__( 'Choose editions here, then select this source in a block, shortcode or builder. “Use page language” uses the German/English assignment; missing assignments never switch to another language.', 'daily-scripture' ) . '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="daily_scripture_packages"><input type="hidden" name="operation" value="daily_verse_settings"><input type="hidden" name="id" value="aolab">';
		wp_nonce_field( 'daily_scripture_packages_daily_verse_settings_aolab' );
		foreach ( array(
			'default' => __( 'Default edition', 'daily-scripture' ),
			'de'      => __( 'German page', 'daily-scripture' ),
			'en'      => __( 'English page', 'daily-scripture' ),
		) as $key => $label ) {
			echo '<p><label>' . esc_html( $label ) . ' <select name="daily_verse_settings[' . esc_attr( $key ) . ']"><option value="">' . esc_html__( 'Not assigned', 'daily-scripture' ) . '</option>';
			foreach ( ( new TranslationManager() )->bundled() as $id => $edition ) {
				if ( 'default' !== $key && $key !== $edition['language'] ) {
					continue;
				}
				echo '<option value="' . esc_attr( $id ) . '" ' . selected( $settings[ $key ], $id, false ) . '>' . esc_html( $edition['label'] ) . '</option>';
			}
			echo '</select></label></p>';
		}
		echo '<p>' . esc_html__( 'Install the selected Bible editions under Bible library. Choices may be prepared beforehand; missing texts show a notice. Verse numbering follows the source references; missing verses are never replaced by a different translation.', 'daily-scripture' ) . '</p>';
		submit_button( __( 'Save daily-verse assignments', 'daily-scripture' ), 'secondary', 'submit', false );
		echo '</form><p><a href="' . esc_url( admin_url( 'admin.php?page=daily-scripture-bibles' ) ) . '">' . esc_html__( 'Bible library', 'daily-scripture' ) . '</a> · <a href="https://bible.helloao.org/docs/reference/datasets/verse-of-the-day-convention.html">' . esc_html__( 'Daily selection: AO Lab', 'daily-scripture' ) . '</a></p></section>';
	}
}
