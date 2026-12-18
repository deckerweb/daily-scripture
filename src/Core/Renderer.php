<?php
/**
 * Identical output for shortcode, Gutenberg and dashboard.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Core;

defined( 'ABSPATH' ) || exit;

/** Renders source texts verbatim as escaped text and always as complete pairs. */
final class Renderer {
	/**
	 * Render a day's local source records.
	 *
	 * @param string                  $source Source identifier or both.
	 * @param \DateTimeInterface|null $date Date; defaults to the WordPress timezone.
	 * @param array                   $display Optional layout, density and theme overrides.
	 * @param bool|null               $admin Explicit context; Gutenberg always uses frontend presentation.
	 * @return string Escaped HTML.
	 */
	public function render( string $source = '', ?\DateTimeInterface $date = null, array $display = array(), ?bool $admin = null ): string {
		$source = '' !== $source ? $source : (string) Settings::get( 'default_source', 'herrnhuter' );
		if ( 'aolab' === $source ) {
			return ( new \Deckerweb\DailyScripture\Bible\DailyVerse() )->render( $display, $date, $admin );
		}
		if ( ! in_array( $source, array( 'herrnhuter', 'bible2', 'both' ), true ) ) {
			$source = 'herrnhuter';
		}
		return $this->render_sets( ( new DataManager() )->get( $source, $date, $display ), $display, $admin, $source );
	}

	/**
	 * Interpret a publisher's leading introduction markers without changing stored text.
	 * Only a complete leading /introduction:/ is formatted; other slashes stay literal.
	 *
	 * @param string $text Original imported verse text.
	 * @param string $source Provider identifier.
	 * @return string HTML with every text fragment escaped.
	 */
	private function verse_text( string $text, string $source ): string {
		if ( 'herrnhuter' === $source && preg_match( '~\A(\s*)/([^/\r\n]+:)/(?=\s|$)~u', $text, $match ) ) {
			return esc_html( $match[1] ) . '<em class="daily-scripture__intro">' . esc_html( $match[2] ) . '</em>' . esc_html( substr( $text, strlen( $match[0] ) ) );
		}
		return esc_html( $text );
	}

	/**
	 * Render validated provider envelopes with the same markup in previews.
	 *
	 * @param array     $sets Validated source envelopes or clearly labelled preview samples.
	 * @param array     $display Unsaved or per-instance presentation settings.
	 * @param bool|null $admin Optional explicit display context.
	 * @param string    $source Wrapper source identifier.
	 * @return string Escaped HTML.
	 */
	public function render_sets( array $sets, array $display = array(), ?bool $admin = null, string $source = 'preview' ): string {
		( new Plugin() )->styles();
		$presentation = Presentation::resolve( $display, $admin );
		ob_start();
		echo '<div class="' . esc_attr( $presentation['classes'] ) . '" style="' . esc_attr( $presentation['style'] ) . '" data-ds-component="1" data-source="' . esc_attr( $source ) . '">';
		foreach ( $sets as $set ) {
			$day = new \DateTimeImmutable( $set['date'] . ' 12:00:00', wp_timezone() );
			echo '<section class="daily-scripture__source"><header class="daily-scripture__header"><' . esc_attr( $presentation['heading_level'] ) . ' class="daily-scripture__title">' . esc_html( ! empty( $set['preview_sample'] ) ? $set['label'] : Presentation::heading( $set['source'], $display ) . ( ! empty( $set['selected_edition'] ) ? ' · ' . ( $set['edition'] ?? '' ) : '' ) ) . '</' . esc_attr( $presentation['heading_level'] ) . '>';
			echo '<time class="daily-scripture__date" datetime="' . esc_attr( $set['date'] ) . '">' . esc_html( wp_date( $presentation['format'], $day->getTimestamp(), wp_timezone() ) ) . '</time></header>';
			if ( 'ok' !== $set['status'] || 2 !== count( $set['items'] ) ) {
				echo '<p>' . esc_html( 'language_missing' === $set['status'] ? __( 'No annual edition is assigned to this page language. Configure its edition under Data sources.', 'daily-scripture' ) : __( 'No approved local data is available for this date.', 'daily-scripture' ) ) . '</p></section>';
				continue;
			}
			echo '<div class="daily-scripture__verses">';
			foreach ( $set['items'] as $item ) {
				echo '<blockquote class="daily-scripture__item"' . ( ! empty( $set['language'] ) && 'und' !== $set['language'] ? ' lang="' . esc_attr( $set['language'] ) . '"' : '' ) . '>';
				if ( ! empty( $item['intro'] ) ) {
					echo '<p class="daily-scripture__text">' . esc_html( $item['intro'] ) . '</p>';
				}
				echo '<p class="daily-scripture__text">' . $this->verse_text( $item['text'], $set['source'] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- verse_text escapes every source fragment.
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- VersePreview::attributes escapes each attribute; all other output is escaped inline.
				echo '<cite class="daily-scripture__reference"><a href="' . esc_url( ReferenceLink::url( $item['reference'], (string) ( $display['bibleserver_translation'] ?? '' ) ) ) . '"' . \Deckerweb\DailyScripture\Bible\VersePreview::attributes( $item['reference'] ) . '>' . esc_html( $item['reference'] ) . '</a></cite></blockquote>';
			}
			echo '</div><footer class="daily-scripture__meta">';
			if ( 'herrnhuter' === $set['source'] ) {
				echo '<p class="daily-scripture__copyright"><a href="https://www.herrnhuter.de/">© Evangelische Brüder-Unität – Herrnhuter Brüdergemeine</a><br><a href="https://www.losungen.de/">' . esc_html__( 'Find more information here.', 'daily-scripture' ) . '</a></p>';
			} else {
				echo '<p>' . esc_html( $set['edition'] ) . '</p>';
				// Keep all imported rights text accessible even without JavaScript.
				echo '<details class="daily-scripture__license" data-close-label="' . esc_attr__( 'Close', 'daily-scripture' ) . '"><summary>' . esc_html__( 'Copyright and license notices', 'daily-scripture' ) . '</summary>';
				echo '<p class="daily-scripture__copyright">' . esc_html( $set['copyright'] ) . '</p></details>';
				echo '<p><a href="https://bible2.net/">' . esc_html__( 'Bible references compiled by the “Bible 2.0” project', 'daily-scripture' ) . '</a> · <a href="https://bible2.net/en/copyright">' . esc_html__( 'License information', 'daily-scripture' ) . '</a></p>';
			}
			echo '</footer></section>';
		}
		echo '</div>';
		return (string) ob_get_clean();
	}
}
