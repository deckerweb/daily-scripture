<?php
/**
 * One control contract for optional page builders.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Integrations;

use Deckerweb\DailyScripture\Core\Presentation;
use Deckerweb\DailyScripture\Core\Renderer;

defined( 'ABSPATH' ) || exit;

/** Keep builder settings independent from licenses, imported data and admin options. */
final class BuilderSettings {
	/**
	 * Control definitions shared by Elementor and Bricks.
	 *
	 * @return array
	 */
	public static function controls(): array {
		$inherit = array( '' => __( 'Site setting', 'daily-scripture' ) );
		$fields  = array(
			'source' => array(
				'label'   => __( 'Data source', 'daily-scripture' ),
				'options' => $inherit + array(
					'herrnhuter' => 'Die Losungen',
					'bible2'     => 'Bible 2.0',
					'aolab'      => __( 'Verse of the Day · AO Lab', 'daily-scripture' ),
					'both'       => __( 'Die Losungen + Bible 2.0', 'daily-scripture' ),
				),
				'group'   => 'source',
			),
		);
		foreach ( array(
			'herrnhuter' => __( 'Heading for Die Losungen', 'daily-scripture' ),
			'bible2'     => __( 'Heading for Bible 2.0', 'daily-scripture' ),
			'aolab'      => __( 'Heading for Verse of the Day · AO Lab', 'daily-scripture' ),
		) as $provider => $label ) {
			$fields[ 'title_' . $provider ] = array(
				'label'       => $label,
				'placeholder' => Presentation::heading( $provider ),
				'group'       => 'source',
			);
		}
		foreach ( array(
			'heading_level' => __( 'Heading level', 'daily-scripture' ),
			'layout'        => __( 'Layout', 'daily-scripture' ),
			'density'       => __( 'Spacing mode', 'daily-scripture' ),
			'theme'         => __( 'Color scheme', 'daily-scripture' ),
		) as $key => $label ) {
			$fields[ $key ] = array(
				'label'   => $label,
				'options' => $inherit + Presentation::choices()[ $key ],
				'group'   => 'display',
			);
		}
		foreach ( \Deckerweb\DailyScripture\Admin\AnnualEditionControls::choices() as $source => $choices ) {
			$fields[ 'edition_' . $source ] = array(
				'label'   => ( 'bible2' === $source ? 'Bible 2.0' : 'Die Losungen' ) . ' · ' . __( 'Annual edition', 'daily-scripture' ),
				'options' => $choices,
				'default' => '',
				'group'   => 'source',
			);
		}

		$fields['translation_aolab'] = array(
			'label'   => __( 'Daily-verse Bible edition', 'daily-scripture' ),
			'options' => \Deckerweb\DailyScripture\Bible\DailyVerse::choices(),
			'default' => '',
			'group'   => 'source',
		);
		return $fields;
	}

	/**
	 * Shared frontend output, including during builder AJAX previews.
	 *
	 * @param mixed $settings Untrusted builder settings.
	 * @return string Escaped provider output.
	 */
	public static function render( $settings ): string {
		$settings = is_array( $settings ) ? $settings : array();
		$display  = array();
		foreach ( self::controls() as $key => $definition ) {
			$value = $settings[ $key ] ?? '';
			if ( str_starts_with( $key, 'edition_' ) || 'translation_aolab' === $key ) {
				$display[ $key ] = is_string( $value ) ? $value : 'invalid';
			} elseif ( isset( $definition['options'] ) ) {
				$display[ $key ] = is_string( $value ) && isset( $definition['options'][ $value ] ) ? $value : '';
			} else {
				$display[ $key ] = Presentation::sanitize_heading( $value );
			}
		}
		// Native builder typography must also work in their live CSS engines.
		return str_replace( 'data-ds-component', 'data-ds-builder data-ds-component', ( new Renderer() )->render( $display['source'], null, $display, false ) );
	}
}
