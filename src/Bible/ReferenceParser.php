<?php
/**
 * Bounded German and English Bible references without altering source texts.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Bible;

defined( 'ABSPATH' ) || exit;

/** Resolve explicit chapter/verse ranges; ambiguous chapter-only prose is excluded. */
final class ReferenceParser {
	/**
	 * Build unambiguous aliases independent of the current interface language.
	 *
	 * @return array Normalized aliases mapped to canonical book codes.
	 */
	public static function aliases(): array {
		static $aliases;
		if ( null !== $aliases ) {
			return $aliases; }
		$groups = array(
			'GEN' => 'Genesis|Gen|1 Mose|1 Moses|1Mo',
			'EXO' => 'Exodus|Ex|Exod|2 Mose|2Mo',
			'LEV' => 'Leviticus|Lev|3 Mose|3Mo',
			'NUM' => 'Numbers|Num|4 Mose|4Mo',
			'DEU' => 'Deuteronomy|Deut|Dtn|5 Mose|5Mo',
			'JOS' => 'Joshua|Josua|Josh|Jos',
			'JDG' => 'Judges|Richter|Judg|Ri',
			'RUT' => 'Ruth|Rut',
			'1SA' => '1 Samuel|1 Sam|1Sa',
			'2SA' => '2 Samuel|2 Sam|2Sa',
			'1KI' => '1 Kings|1 Könige|1 Kön|1Kgs',
			'2KI' => '2 Kings|2 Könige|2 Kön|2Kgs',
			'1CH' => '1 Chronicles|1 Chronik|1 Chron|1Chr',
			'2CH' => '2 Chronicles|2 Chronik|2 Chron|2Chr',
			'EZR' => 'Ezra|Esra|Ezr|Esr',
			'NEH' => 'Nehemiah|Nehemia|Neh',
			'EST' => 'Esther|Ester|Est',
			'JOB' => 'Job|Hiob|Hi',
			'PSA' => 'Psalms|Psalmen|Psalm|Psa|Ps',
			'PRO' => 'Proverbs|Prov|Sprichwörter|Sprüche|Spr',
			'ECC' => 'Ecclesiastes|Eccl|Prediger|Pred|Kohelet|Koh',
			'SOL' => 'Song of Songs|Song of Solomon|Song|Hohelied|Hoheslied|Hld',
			'ISA' => 'Isaiah|Jesaja|Isa|Jes',
			'JER' => 'Jeremiah|Jeremia|Jer',
			'LAM' => 'Lamentations|Klagelieder|Lam|Klgl',
			'EZE' => 'Ezekiel|Hesekiel|Ezechiel|Ezek|Hes|Ez',
			'DAN' => 'Daniel|Dan',
			'HOS' => 'Hosea|Hos',
			'JOE' => 'Joel|Joe',
			'AMO' => 'Amos|Am',
			'OBA' => 'Obadiah|Obadja|Obad|Ob',
			'JON' => 'Jonah|Jona|Jon',
			'MIC' => 'Micah|Micha|Mic|Mi',
			'NAH' => 'Nahum|Nah',
			'HAB' => 'Habakkuk|Habakuk|Hab',
			'ZEP' => 'Zephaniah|Zefanja|Zeph|Zef',
			'HAG' => 'Haggai|Hag',
			'ZEC' => 'Zechariah|Sacharja|Zech|Sach',
			'MAL' => 'Malachi|Maleachi|Mal',
			'MAT' => 'Matthew|Matthäus|Matt|Mt',
			'MAR' => 'Mark|Markus|Mk',
			'LUK' => 'Luke|Lukas|Lk',
			'JOH' => 'John|Johannes|Joh|Jn',
			'ACT' => 'Acts|Apostelgeschichte|Apg',
			'ROM' => 'Romans|Römer|Rom|Röm',
			'1CO' => '1 Corinthians|1 Korinther|1 Cor|1 Kor|1Cor',
			'2CO' => '2 Corinthians|2 Korinther|2 Cor|2 Kor|2Cor',
			'GAL' => 'Galatians|Galater|Gal',
			'EPH' => 'Ephesians|Epheser|Eph',
			'PHI' => 'Philippians|Philipper|Phil',
			'COL' => 'Colossians|Kolosser|Col|Kol',
			'1TH' => '1 Thessalonians|1 Thessalonicher|1 Thess|1Thess',
			'2TH' => '2 Thessalonians|2 Thessalonicher|2 Thess|2Thess',
			'1TI' => '1 Timothy|1 Timotheus|1 Tim|1Tim',
			'2TI' => '2 Timothy|2 Timotheus|2 Tim|2Tim',
			'TIT' => 'Titus|Tit',
			'PHM' => 'Philemon|Phlm|Phm',
			'HEB' => 'Hebrews|Hebräer|Hebr|Heb',
			'JAM' => 'James|Jakobus|Jas|Jak',
			'1PE' => '1 Peter|1 Petrus|1 Pet|1 Petr',
			'2PE' => '2 Peter|2 Petrus|2 Pet|2 Petr',
			'1JO' => '1 John|1 Johannes|1 Joh|1 Jn',
			'2JO' => '2 John|2 Johannes|2 Joh|2 Jn',
			'3JO' => '3 John|3 Johannes|3 Joh|3 Jn',
			'JUD' => 'Jude|Judas|Jud',
			'REV' => 'Revelation|Offenbarung|Rev|Offb',
		);
		$result = array();
		foreach ( $groups as $code => $names ) {
			foreach ( explode( '|', $names . '|' . $code ) as $name ) {
				$result[ self::normalize( $name ) ] = $code;
			}
		}
		$aliases = $result;
		return $aliases;
	}

	/**
	 * Normalize punctuation in book abbreviations only.
	 *
	 * @param string $name Book alias.
	 * @return string Case-folded compact alias.
	 */
	private static function normalize( string $name ): string {
		return mb_strtolower( preg_replace( '/[\s.]+/u', '', $name ), 'UTF-8' );
	}

	/**
	 * Shared recognition pattern, longest book names first; requires a verse separator.
	 *
	 * @return string Unicode PCRE with book, chapter, from and to captures.
	 */
	public static function pattern(): string {
		static $pattern;
		if ( null === $pattern ) {
			$names = array_keys( self::aliases() );
			// Long aliases win before shorter overlapping names such as John and 1 John.
			usort( $names, /** Compare alias byte lengths. @param string $a First alias. @param string $b Second alias. @return int Sort order. */ static fn( $a, $b ) => strlen( $b ) <=> strlen( $a ) );
			$names   = array_map( /** Allow spaces and abbreviation dots without locale-dependent names. @param string $name Compact book alias. @return string Regex fragment. */ static fn( $name ) => implode( '[\s.]*', preg_split( '//u', preg_quote( $name, '~' ), -1, PREG_SPLIT_NO_EMPTY ) ), $names );
			$pattern = '~(?<![\p{L}\p{N}])(?<book>' . implode( '|', $names ) . ')\.?\s*(?<chapter>[1-9]\d{0,2})\s*[:,]\s*(?<from>[1-9]\d{0,2})(?:\s*[-–—]\s*(?<to>[1-9]\d{0,2}))?(?![\p{L}\d]|\s*[-–—,:.;]\s*\d)~iu';
		}
		return $pattern;
	}

	/**
	 * Parse one complete reference, never accepting only a misleading prefix.
	 * The local Bible reader performs edition-specific chapter/verse validation.
	 *
	 * @param string $reference German or English reference within one chapter.
	 * @return array Canonical book, chapter, from and to coordinates.
	 * @throws \RuntimeException For unsupported, ambiguous or excessive input.
	 */
	public static function parse( string $reference ): array {
		$reference = trim( $reference );
		if ( strlen( $reference ) > 160 || ! preg_match( self::pattern(), $reference, $match ) || $match[0] !== $reference ) {
			throw new \RuntimeException( esc_html__( 'Enter a reference such as Joh 3,16–18 or John 3:16–18 (one chapter).', 'daily-scripture' ) );
		}
		$result = array(
			'book'    => self::aliases()[ self::normalize( $match['book'] ) ],
			'chapter' => (int) $match['chapter'],
			'from'    => (int) $match['from'],
			'to'      => (int) ( $match['to'] ?? $match['from'] ),
		);
		if ( $result['chapter'] > 150 || $result['to'] > 176 || $result['to'] < $result['from'] || $result['to'] - $result['from'] >= 50 ) {
			throw new \RuntimeException( esc_html__( 'Please choose a valid passage of up to 50 verses within one chapter.', 'daily-scripture' ) );
		}
		return $result;
	}
}
