<?php
/**
 * Optional AO Lab daily reference with independent local Bible-text selection.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Bible;

use Deckerweb\DailyScripture\Core\{ContentLanguage, Presentation};
defined( 'ABSPATH' ) || exit;

/** Never replaces official daily pairs, downloads texts or guesses missing languages. */
final class DailyVerse {
	/** Website-scoped, non-autoloaded edition preferences only. */
	public const OPTION = 'daily_scripture_daily_verse';

	/**
	 * Read only known edition preferences; no defaults silently enable this source.
	 *
	 * @return array Default, German and English edition identifiers.
	 */
	public static function settings(): array {
		$saved    = get_option( self::OPTION, array() );
		$settings = array();
		$editions = ( new TranslationManager() )->bundled();
		foreach ( array( 'default', 'de', 'en' ) as $key ) {
			$id               = is_array( $saved ) ? ( $saved[ $key ] ?? '' ) : '';
			$settings[ $key ] = is_string( $id ) && isset( $editions[ $id ] ) && ( 'default' === $key || $key === $editions[ $id ]['language'] ) ? $id : '';
		}
		return $settings;
	}

	/**
	 * Validate a complete assignment form after the caller's permission/nonce gate.
	 *
	 * @param mixed $input Default and DE/EN selections.
	 * @return void
	 * @throws \RuntimeException For unknown editions or mismatched language selections.
	 */
	public static function save( $input ): void {
		if ( ! is_array( $input ) || array_diff( array( 'default', 'de', 'en' ), array_keys( $input ) ) ) {
			throw new \RuntimeException( esc_html__( 'Please choose a valid Bible edition for each daily-verse setting.', 'daily-scripture' ) );
		}
		$editions = ( new TranslationManager() )->bundled();
		$clean    = array();
		foreach ( array( 'default', 'de', 'en' ) as $key ) {
			$id = $input[ $key ] ?? '';
			if ( ! is_string( $id ) || ( '' !== $id && ( ! isset( $editions[ $id ] ) || ( 'default' !== $key && $key !== $editions[ $id ]['language'] ) ) ) ) {
				throw new \RuntimeException( esc_html__( 'Please choose a valid Bible edition for each daily-verse setting.', 'daily-scripture' ) );
			}
			$clean[ $key ] = $id;
		}
		update_option( self::OPTION, $clean, false );
	}

	/**
	 * List reviewed editions for fixed selections, retaining explicit unavailable values.
	 *
	 * @param bool $automatic Include the optional page-language selection.
	 * @return array Localized choices; Bible texts must be installed separately.
	 */
	public static function choices( bool $automatic = true ): array {
		$choices = array( '' => __( 'Configured default edition', 'daily-scripture' ) );
		if ( $automatic ) {
			$choices['auto'] = __( 'Use page language', 'daily-scripture' );
		}
		foreach ( ( new TranslationManager() )->bundled() as $id => $edition ) {
			$choices[ $id ] = $edition['label'];
		}
		return $choices;
	}

	/**
	 * Map original AO Lab USFM identifiers to this plugin's existing text identifiers.
	 *
	 * @param string $book Original USFM book identifier.
	 * @return string Local canonical book identifier.
	 */
	public static function book( string $book ): string {
		return array(
			'SNG' => 'SOL',
			'MRK' => 'MAR',
			'JHN' => 'JOH',
			'PHP' => 'PHI',
			'JAS' => 'JAM',
			'1JN' => '1JO',
			'2JN' => '2JO',
			'3JN' => '3JO',
			'NAM' => 'NAH',
			'EZK' => 'EZE',
			'JOL' => 'JOE',
		)[ $book ] ?? $book;
	}

	/**
	 * Resolve a candidate in the numbering of the selected local edition.
	 *
	 * @param string $edition Reviewed edition identifier.
	 * @param array  $verse Original AO Lab reference, without text.
	 * @return array Local book, chapter, first verse and last verse.
	 * @throws \RuntimeException For an unavailable edition-specific mapping.
	 */
	public static function coordinates( string $edition, array $verse ): array {
		$book = $verse['book'];
		$last = $verse['endVerse'] ?? $verse['verse'];
		if ( 'menge-1939' !== $edition ) {
			return array( self::book( $book ), $verse['chapter'], $verse['verse'], $last );
		}
		// The reviewed Menge XML uses Original/BHS OT numbering; VPL editions use English numbering.
		static $mapping = null;
		if ( null === $mapping ) {
			$mapping = wp_json_file_decode( DAILY_SCRIPTURE_DIR . 'resources/aolab/menge-1939.json', array( 'associative' => true ) );
		}
		$key    = $book . ' ' . $verse['chapter'] . ':' . $verse['verse'] . '-' . $last;
		$target = is_array( $mapping ) ? ( $mapping['references'][ $key ] ?? null ) : null;
		if ( ! is_array( $target ) || 4 !== count( $target ) || ! is_string( $target[0] ) || ! isset( TranslationManager::books()[ self::book( $target[0] ) ] ) || ! is_int( $target[1] ) || ! is_int( $target[2] ) || ! is_int( $target[3] ) || $target[1] < 1 || $target[2] < 1 || $target[3] < $target[2] ) {
			throw new \RuntimeException( esc_html__( 'The daily reference cannot be matched to this Bible edition.', 'daily-scripture' ) );
		}
		return array( self::book( $target[0] ), $target[1], $target[2], $target[3] );
	}

	/**
	 * Render a daily verse with the unchanged local passage and edition notices.
	 *
	 * @param array                   $display Presentation overrides and translation_aolab selection.
	 * @param \DateTimeInterface|null $date Website-local date, today by default.
	 * @param bool|null               $admin Explicit dashboard presentation context.
	 * @param ReadingCredits|null     $credits Optional widget-local attribution collection.
	 * @return string Escaped component or a quiet missing-edition notice.
	 * @throws \RuntimeException Caught and shown as a safe local-data notice.
	 */
	public function render( array $display = array(), ?\DateTimeInterface $date = null, ?bool $admin = null, ?ReadingCredits $credits = null ): string {
		$date = $date ?? new \DateTimeImmutable( 'now', wp_timezone() );
		try {
			$selection = $display['translation_aolab'] ?? '';
			if ( ! is_string( $selection ) ) {
				throw new \RuntimeException( esc_html__( 'Please choose a valid Bible edition for each daily-verse setting.', 'daily-scripture' ) );
			}
			$settings = self::settings();
			$id       = '' === $selection ? $settings['default'] : $selection;
			if ( 'auto' === $selection ) {
				$lang = explode( '-', ContentLanguage::current() )[0];
				$id   = in_array( $lang, array( 'de', 'en' ), true ) ? $settings[ $lang ] : '';
			}
			if ( '' === $id ) {
				throw new \RuntimeException( esc_html__( 'No Bible edition is assigned to this daily verse. Configure its default or page language under Data sources.', 'daily-scripture' ) );
			}
			$edition = TranslationManager::edition( $id );
			// Read-only existence check: an unavailable edition must not create storage.
			$root = WP_CONTENT_DIR . '/uploads/daily-scripture/' . ( is_multisite() ? 'sites/' . get_current_blog_id() . '/' : '' );
			if ( ! is_file( $root . 'bibles/' . $id . '.json.php' ) ) {
				throw new \RuntimeException( esc_html__( 'The selected daily-verse Bible edition is not installed. Install it under Bible library.', 'daily-scripture' ) );
			}
			$verse       = DailyVerseSelection::for_date( $date );
			$coordinates = self::coordinates( $id, $verse );
			$args        = array_merge(
				$display,
				array(
					'translation' => $id,
					'book'        => $coordinates[0],
					'chapter'     => $coordinates[1],
					'from'        => $coordinates[2],
					'to'          => $coordinates[3],
					'title'       => Presentation::heading( 'aolab', $display ) . ' · ' . $edition['label'],
				)
			);
			$html        = ( new Passage() )->render( $args, $admin, $credits );
			if ( ! str_contains( $html, 'data-source="passage"' ) ) {
				return $html;
			}
			if ( null !== $credits ) {
				$credits->selection();
			}
			$style  = Presentation::resolve( $display, $admin ?? false );
			$day    = new \DateTimeImmutable( $date->format( 'Y-m-d' ) . ' 12:00:00', wp_timezone() );
			$time   = '<time class="daily-scripture__date" datetime="' . esc_attr( $date->format( 'Y-m-d' ) ) . '">' . esc_html( wp_date( $style['format'], $day->getTimestamp(), wp_timezone() ) ) . '</time>';
			$html   = str_replace( 'data-source="passage"', 'data-source="aolab"', $html );
			$html   = str_replace( '</h3></header>', '</h3>' . $time . '</header>', $html );
			$credit = null === $credits ? ReadingCredits::selection_html() : '';
			return str_replace( '</footer>', $credit . '</footer>', $html );
		} catch ( \RuntimeException $error ) {
			return '<div class="daily-scripture-passage-notice" role="status"><p>' . esc_html( $error->getMessage() ) . '</p></div>';
		}
	}
}
