<?php
/**
 * Website-scoped identities and explicit language assignments for annual editions.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Data;

defined( 'ABSPATH' ) || exit;

/** Preserve legacy records while keeping additional editions independent. */
final class AnnualEditions {
	/** Small website preferences only; no Bible text is stored in options. */
	public const OPTION = 'daily_scripture_annual_settings';

	/**
	 * Normalize a documented language tag without guessing a legacy text language.
	 *
	 * @param mixed $value Original language tag.
	 * @return string Valid lowercase language tag or undetermined marker.
	 */
	public static function language( $value ): string {
		$value = is_string( $value ) ? strtolower( str_replace( '_', '-', $value ) ) : '';
		return preg_match( '/^[a-z]{2,3}(?:-[a-z0-9]{2,8})*$/D', $value ) ? $value : 'und';
	}

	/**
	 * Provide a readable label without requesting a remote language directory.
	 *
	 * @param string $language Original language tag.
	 * @return string Localized known language or the original normalized tag.
	 */
	public static function language_label( string $language ): string {
		$labels = array(
			'de'  => __( 'German', 'daily-scripture' ),
			'en'  => __( 'English', 'daily-scripture' ),
			'und' => __( 'Language not specified', 'daily-scripture' ),
		);
		$tag    = self::language( $language );
		return $labels[ explode( '-', $tag )[0] ] ?? $tag;
	}

	/**
	 * Validate a file identity, resolving only an explicitly stored default.
	 *
	 * @param string $source Provider identifier.
	 * @param string $id Explicit edition ID, or empty for the existing default.
	 * @return string Whitelisted filename-safe edition ID.
	 * @throws \RuntimeException For invalid source or edition identifiers.
	 */
	public static function resolve_id( string $source, string $id = '' ): string {
		YearValidator::identity( $source, 2000 );
		if ( '' === $id ) {
			$settings = get_option( self::OPTION, array() );
			$id       = is_array( $settings ) && is_string( $settings[ $source ]['default'] ?? null ) ? $settings[ $source ]['default'] : 'legacy';
		}
		if ( ! preg_match( '/^(?:legacy|a-[a-f0-9]{20})$/D', $id ) ) {
			throw new \RuntimeException( esc_html__( 'Please choose a valid annual edition.', 'daily-scripture' ) );
		}
		return $id;
	}

	/**
	 * Validate optional identity metadata without changing the schema1 text envelope.
	 *
	 * @param array $record Parsed or stored annual envelope.
	 * @return void
	 * @throws \RuntimeException For inconsistent identity metadata.
	 */
	public static function validate_record( array $record ): void {
		if ( isset( $record['annual_id'] ) ) {
			if ( ! is_string( $record['annual_id'] ) || '' === $record['annual_id'] || ! is_string( $record['language'] ?? null ) || self::language( $record['language'] ) !== $record['language'] ) {
				throw new \RuntimeException( esc_html__( 'Invalid annual edition metadata.', 'daily-scripture' ) );
			}
			self::resolve_id( $record['source'], $record['annual_id'] );
		}
	}

	/**
	 * Attach a stable edition identity; preserve every imported verse and rights string.
	 *
	 * @param array $record Validated original import.
	 * @return array Record for its own independent annual file.
	 */
	public static function identify( array $record ): array {
		$record['language']  = 'herrnhuter' === $record['source'] ? 'de' : self::language( $record['language'] ?? '' );
		$key                 = is_string( $record['edition_key'] ?? null ) && '' !== $record['edition_key'] ? $record['edition_key'] : $record['edition'];
		$record['annual_id'] = 'a-' . substr( hash( 'sha256', $record['source'] . "\0" . $record['language'] . "\0" . $key ), 0, 20 );
		return $record;
	}

	/**
	 * Initialize a new import without replacing an existing legacy default or language map.
	 *
	 * @param array $record Successfully committed independent annual record.
	 * @return void
	 */
	public static function registered( array $record ): void {
		$source   = $record['source'];
		$id       = $record['annual_id'];
		$settings = get_option( self::OPTION, array() );
		$settings = is_array( $settings ) ? $settings : array();
		if ( ! isset( $settings[ $source ]['default'] ) ) {
			$legacy                         = ( new YearStore() )->existing_years( $source, 'legacy' );
			$settings[ $source ]['default'] = $legacy ? 'legacy' : $id;
		}
		$lang = explode( '-', $record['language'] )[0];
		if ( in_array( $lang, array( 'de', 'en' ), true ) && empty( $settings[ $source ][ $lang ] ) ) {
			$settings[ $source ][ $lang ] = $id;
		}
		update_option( self::OPTION, $settings, false );
	}

	/**
	 * Read the explicitly assigned annual edition for one content language.
	 *
	 * @param string $source Provider identifier.
	 * @param string $language Current content language tag.
	 * @return string Empty when no appropriate assignment exists.
	 */
	public static function mapped( string $source, string $language ): string {
		$settings = get_option( self::OPTION, array() );
		$lang     = explode( '-', self::language( $language ) )[0];
		$id       = is_array( $settings ) ? ( $settings[ $source ][ $lang ] ?? '' ) : '';
		return is_string( $id ) && preg_match( '/^(?:legacy|a-[a-f0-9]{20})$/D', $id ) ? $id : '';
	}

	/**
	 * Enumerate installed edition labels for administrator controls only.
	 *
	 * @param string $source Provider identifier.
	 * @return array Safe edition IDs with labels and known original language tags.
	 */
	public static function installed( string $source ): array {
		$editions = array();
		foreach ( ( new YearStore() )->all_inventory( $source ) as $row ) {
			$id     = $row['annual_id'];
			$record = $row['record'];
			if ( ! $record ) {
				continue;
			}
			$lang            = self::language( $record['language'] ?? ( 'herrnhuter' === $source ? 'de' : '' ) );
			$editions[ $id ] = array(
				'label'    => $record['edition'] . ' · ' . self::language_label( $lang ) . ( 'legacy' === $id ? ' · ' . __( 'Existing edition', 'daily-scripture' ) : '' ),
				'language' => $lang,
			);
		}
		return $editions;
	}

	/**
	 * Save explicit website assignments after the caller checked capability and nonce.
	 *
	 * @param string $source Provider identifier.
	 * @param mixed  $input Default, German and English assignment selections.
	 * @return void
	 * @throws \RuntimeException For absent editions or conflicting known languages.
	 */
	public static function save( string $source, $input ): void {
		YearValidator::identity( $source, 2000 );
		if ( ! is_array( $input ) ) {
			throw new \RuntimeException( esc_html__( 'Please choose a valid annual edition.', 'daily-scripture' ) );
		}
		$installed = self::installed( $source );
		$clean     = array();
		foreach ( array( 'default', 'de', 'en' ) as $key ) {
			$id = $input[ $key ] ?? '';
			if ( ! is_string( $id ) || ( '' !== $id && ! isset( $installed[ $id ] ) ) || ( 'default' === $key && '' === $id ) ) {
				throw new \RuntimeException( esc_html__( 'Please choose an installed annual edition.', 'daily-scripture' ) );
			}
			if ( '' !== $id && 'default' !== $key ) {
				$lang = explode( '-', $installed[ $id ]['language'] )[0];
				if ( 'und' !== $lang && $lang !== $key ) {
					throw new \RuntimeException( esc_html__( 'The selected edition does not match the assigned language.', 'daily-scripture' ) );
				}
			}
			$clean[ $key ] = $id;
		}
		if ( '' !== $clean['de'] && $clean['de'] === $clean['en'] ) {
			throw new \RuntimeException( esc_html__( 'Choose different editions for German and English.', 'daily-scripture' ) );
		}
		$settings            = get_option( self::OPTION, array() );
		$settings            = is_array( $settings ) ? $settings : array();
		$settings[ $source ] = $clean;
		update_option( self::OPTION, $settings, false );
	}
}
