<?php
/**
 * Complete Bible and selection notices scoped to one rendered dashboard widget.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Bible;

use Deckerweb\DailyScripture\Core\Presentation;
defined( 'ABSPATH' ) || exit;

/** Collect each edition once without affecting independent blocks or other widgets. */
final class ReadingCredits {
	/**
	 * Ordered, validated edition identifiers for this widget only.
	 *
	 * @var array
	 */
	private array $editions = array();

	/**
	 * Whether an actually rendered daily verse uses the AO Lab selection.
	 *
	 * @var bool
	 */
	private bool $aolab = false;

	/**
	 * Register an edition after a passage was successfully loaded.
	 *
	 * @param string $id Reviewed Bible edition identifier.
	 * @return void
	 */
	public function edition( string $id ): void {
		TranslationManager::edition( $id );
		$this->editions[ $id ] = true;
	}

	/** Register the AO Lab credit for a successfully rendered daily verse. @return void */
	public function selection(): void {
		$this->aolab = true;
	}

	/**
	 * Render the unchanged complete notices for one reviewed edition.
	 *
	 * @param string $id Reviewed Bible edition identifier.
	 * @return string Escaped edition, source, attribution and license HTML.
	 */
	public static function edition_html( string $id ): string {
		$edition = TranslationManager::edition( $id );
		return '<p>' . esc_html( $edition['label'] . ' · ' . TranslationManager::license_label( $edition ) ) . '</p><p><a href="' . esc_url( $edition['source'] ) . '">' . esc_html__( 'Text source & edition', 'daily-scripture' ) . '</a></p>' . TranslationManager::attribution_html( $edition );
	}

	/** Return the complete, escaped AO Lab selection and MIT links. @return string */
	public static function selection_html(): string {
		return '<p><a href="https://bible.helloao.org/docs/reference/datasets/verse-of-the-day-convention.html">' . esc_html__( 'Daily selection: AO Lab', 'daily-scripture' ) . '</a> · <a href="' . esc_url( DAILY_SCRIPTURE_URL . 'resources/licenses/AO-Lab-MIT.txt' ) . '">' . esc_html__( 'Selection license: MIT', 'daily-scripture' ) . '</a></p>';
	}

	/**
	 * Render this widget's shared notices in its existing presentation context.
	 *
	 * @param array $display Validated dashboard presentation overrides.
	 * @return string Escaped notices, or empty if no local passage was rendered.
	 */
	public function render( array $display ): string {
		if ( ! $this->editions ) {
			return '';
		}
		$html = '';
		foreach ( array_keys( $this->editions ) as $id ) {
			$html .= '<div class="ds-reading-credit">' . self::edition_html( $id ) . '</div>';
		}
		if ( $this->aolab ) {
			$html .= self::selection_html();
		}
		$style = Presentation::resolve( $display, true );
		return '<div class="' . esc_attr( $style['classes'] ) . ' ds-dashboard-credits" style="' . esc_attr( $style['style'] ) . '" data-ds-component="1"><footer class="daily-scripture__meta" aria-label="' . esc_attr__( 'Sources and licenses', 'daily-scripture' ) . '">' . $html . '</footer></div>';
	}
}
