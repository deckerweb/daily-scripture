<?php
/**
 * Resolve registered source providers.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Core;

use Deckerweb\DailyScripture\Sources\SourceInterface;
use Deckerweb\DailyScripture\Sources\Herrnhuter\HerrnhuterProvider;
use Deckerweb\DailyScripture\Sources\Bible2\Bible2Provider;

defined( 'ABSPATH' ) || exit;

/** Resolve registered source providers. */
final class DataManager {
	/**
	 * Registered source providers.
	 *
	 * @var array<string,SourceInterface>
	 */
	private array $sources = array();

	/**
	 * Register the two local source adapters.
	 *
	 * @return void
	 */
	public function __construct() {
		foreach ( array( new HerrnhuterProvider(), new Bible2Provider() ) as $source ) {
			$this->sources[ $source->id() ] = $source;
		}
	}

	/**
	 * Expose registered providers for integrations.
	 *
	 * @return array
	 */
	public function sources(): array {
		return $this->sources;
	}

	/**
	 * Retrieve one or both source pairs.
	 *
	 * @param string                  $source Source key or both.
	 * @param \DateTimeInterface|null $date Requested date, defaulting to site time.
	 * @param array                   $selection Optional per-provider edition choices.
	 * @return array
	 */
	public function get( string $source, ?\DateTimeInterface $date = null, array $selection = array() ): array {
		$date = $date ?? new \DateTimeImmutable( 'now', wp_timezone() );
		$sets = array();
		foreach ( 'both' === $source ? array( 'herrnhuter', 'bible2' ) : array( $source ) as $id ) {
			if ( ! isset( $this->sources[ $id ] ) ) {
				continue;
			}
			$language = '';
			$edition  = $selection[ 'edition_' . $id ] ?? '';
			$edition  = is_string( $edition ) ? $edition : 'invalid';
			if ( 'auto' === $edition ) {
				$language = ContentLanguage::current();
				$edition  = \Deckerweb\DailyScripture\Data\AnnualEditions::mapped( $id, $language );
				if ( '' === $edition ) {
					$sets[] = array(
						'source' => $id,
						'label'  => $this->sources[ $id ]->label(),
						'date'   => $date->format( 'Y-m-d' ),
						'items'  => array(),
						'status' => 'language_missing',
					);
					continue;
				}
			}
			$set = $this->sources[ $id ]->get_for_date( $date, $edition );
			if ( '' !== $language && 'ok' === $set['status'] ) {
				$stored_language = $set['language'] ?? 'und';
				if ( 'und' !== $stored_language && 0 !== strcmp( explode( '-', $language )[0], explode( '-', $stored_language )[0] ) ) {
					$set['items']  = array();
					$set['status'] = 'language_missing';
				} elseif ( 'und' === $stored_language ) {
					$set['language'] = $language;
				}
			}
			$sets[] = $set;
		}
		return $sets;
	}
}
