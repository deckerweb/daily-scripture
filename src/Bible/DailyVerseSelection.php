<?php
/**
 * Local date-based selection from the pinned, MIT-licensed AO Lab references.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Bible;

defined( 'ABSPATH' ) || exit;

/** Implements AO Lab's default convention without requests or persistent caches. */
final class DailyVerseSelection {
	/**
	 * Immutable request-local data, without website preferences or Bible text.
	 *
	 * @var array|null
	 */
	private static ?array $data = null;

	/**
	 * Read the bundled original reference snapshot only when this source is used.
	 *
	 * @return array Original reference and holiday arrays.
	 * @throws \RuntimeException For an incomplete packaged resource.
	 */
	public static function data(): array {
		if ( null === self::$data ) {
			$data = wp_json_file_decode( DAILY_SCRIPTURE_DIR . 'resources/aolab/verse-of-the-day.json', array( 'associative' => true ) );
			if ( ! is_array( $data ) || ! is_array( $data['verses'] ?? null ) || 750 !== count( $data['verses'] ) || ! is_array( $data['holidays'] ?? null ) ) {
				throw new \RuntimeException( esc_html__( 'The local daily-verse selection is unavailable.', 'daily-scripture' ) );
			}
			self::$data = $data;
		}
		return self::$data;
	}

	/**
	 * Multiply unsigned 32-bit values exactly using 16-bit limbs, also on 32-bit PHP.
	 *
	 * @param float $left Unsigned input.
	 * @param float $right Unsigned multiplier.
	 * @return float Exact unsigned 32-bit product, representable in an IEEE double.
	 */
	private static function multiply( float $left, float $right ): float {
		$low  = fmod( $left, 65536.0 ) * fmod( $right, 65536.0 );
		$high = fmod( floor( $left / 65536.0 ) * fmod( $right, 65536.0 ) + fmod( $left, 65536.0 ) * floor( $right / 65536.0 ), 65536.0 );
		return fmod( $low + $high * 65536.0, 4294967296.0 );
	}

	/**
	 * XOR an unsigned value with its logical right shift using bounded integer limbs.
	 *
	 * @param float $value Exact unsigned 32-bit value.
	 * @param int   $bits Logical shift length.
	 * @return float Exact XOR result.
	 */
	private static function xor_shift( float $value, int $bits ): float {
		$shift = floor( $value / ( 2 ** $bits ) );
		$low   = (int) fmod( $value, 65536.0 ) ^ (int) fmod( $shift, 65536.0 );
		$high  = (int) floor( $value / 65536.0 ) ^ (int) floor( $shift / 65536.0 );
		return $high * 65536.0 + $low;
	}

	/**
	 * Match AO Lab FNV-1a UTF-8 hashing and MurmurHash3 finalization.
	 *
	 * @param string $key Original USFM reference sort key.
	 * @return float Unsigned 32-bit sort value.
	 */
	public static function sort_key( string $key ): float {
		$value = (float) hexdec( hash( 'fnv1a32', $key ) );
		$value = self::multiply( self::xor_shift( $value, 16 ), 2246822507.0 );
		$value = self::multiply( self::xor_shift( $value, 13 ), 3266489909.0 );
		return self::xor_shift( $value, 16 );
	}

	/**
	 * Select the official default reference for one website-local calendar day.
	 *
	 * @param \DateTimeInterface $date Calendar day, without UTC conversion.
	 * @return array Original reference including optional endVerse and categories.
	 * @throws \RuntimeException If the snapshot has no candidate for this date.
	 */
	public static function for_date( \DateTimeInterface $date ): array {
		$data       = self::data();
		$year       = (int) $date->format( 'Y' );
		$position   = (int) $date->format( 'z' );
		$prefix     = '|' . $year;
		$holiday    = null;
		$categories = array_column( $data['holidays'], 'id' );
		foreach ( $data['holidays'] as $candidate ) {
			if ( isset( $candidate['month'], $candidate['day'] ) ? ( (int) $date->format( 'n' ) === $candidate['month'] && (int) $date->format( 'j' ) === $candidate['day'] ) : in_array( $date->format( 'Y-m-d' ), $candidate['dates'] ?? array(), true ) ) {
				$holiday = $candidate;
				break;
			}
		}
		$ordinary = array();
		$special  = array();
		foreach ( $data['verses'] as $verse ) {
			if ( ( isset( $verse['addedIn'] ) && $verse['addedIn'] > $year ) || ( isset( $verse['removedIn'] ) && $verse['removedIn'] <= $year ) ) {
				continue;
			}
			if ( ! array_intersect( $verse['categories'], $categories ) ) {
				$ordinary[] = $verse;
			}
			if ( $holiday && in_array( $holiday['id'], $verse['categories'], true ) ) {
				$special[] = $verse;
			}
		}
		$pool = $ordinary;
		if ( $special ) {
			$pool     = $special;
			$prefix   = '|' . $holiday['id'];
			$position = $year;
			if ( isset( $holiday['dates'] ) ) {
				$dates = array();
				foreach ( $holiday['dates'] as $value ) {
					if ( str_starts_with( $value, $year . '-' ) ) {
						$dates[] = $value;
					}
				}
				$position = $year * count( $dates ) + (int) array_search( $date->format( 'Y-m-d' ), $dates, true );
			}
		}
		if ( ! $pool ) {
			throw new \RuntimeException( esc_html__( 'The local daily-verse selection is unavailable.', 'daily-scripture' ) );
		}
		$ranked = array();
		foreach ( $pool as $verse ) {
			$key      = $prefix . '|' . $verse['book'] . ' ' . $verse['chapter'] . ':' . $verse['verse'];
			$ranked[] = array(
				'hash'  => self::sort_key( $key ),
				'key'   => $key,
				'verse' => $verse,
			);
		}
		usort(
			$ranked,
			/**
			 * Order unsigned hashes, breaking ties by the original ASCII reference.
			 *
			 * @param array $left Candidate with its precomputed key.
			 * @param array $right Other candidate.
			 * @return int Comparison result.
			 */
			static function ( array $left, array $right ): int {
				$comparison = $left['hash'] <=> $right['hash'];
				return 0 !== $comparison ? $comparison : strcmp( $left['key'], $right['key'] );
			}
		);
		return $ranked[ $position % count( $ranked ) ]['verse'];
	}
}
