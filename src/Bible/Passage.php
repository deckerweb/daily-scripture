<?php
/**
 * Independent local Bible passages with shared presentation and editor previews.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Bible;

use Deckerweb\DailyScripture\Core\{Presentation, ReferenceLink};
defined( 'ABSPATH' ) || exit;

/** A separate block/shortcode; never a replacement provider for official daily texts. */
final class Passage {
	/** Register frontend shortcode and dynamic Gutenberg block. @return void */
	public function register(): void {
		add_shortcode( 'daily_scripture_passage', array( $this, 'shortcode' ) );
		add_action( 'init', array( $this, 'block' ) );
	}
	/** Register the editor-only script and REST-validated block attributes. @return void */
	public function block(): void {
		wp_register_script( 'daily-scripture-passage', DAILY_SCRIPTURE_URL . 'assets/passage-block.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render', 'wp-api-fetch' ), DAILY_SCRIPTURE_VERSION, true );
		wp_set_script_translations( 'daily-scripture-passage', 'daily-scripture', dirname( DAILY_SCRIPTURE_FILE ) . '/languages' );
		/**
		* Expose the reviewed edition label to passage editor controls.
		*
		* @param array $edition Reviewed edition metadata.
		* @return string
		*/
		$edition_label = static fn( $edition ) => $edition['label'];
		wp_localize_script(
			'daily-scripture-passage',
			'dailyScripturePassage',
			array(
				'books'    => TranslationManager::books(),
				'editions' => array_map( $edition_label, ( new TranslationManager() )->bundled() ),
				'layouts'  => Presentation::choices()['layout'],
			)
		);
		$attributes    = array();
		foreach ( array(
			'reference'     => '',
			'heading_level' => '',
			'translation'   => 'luther-1912',
			'book'          => 'JOH',
			'title'         => '',
			'layout'        => '',
			'theme'         => '',
			'density'       => '',
		) as $key => $default ) {
			$attributes[ $key ] = array(
				'type'    => 'string',
				'default' => $default,
			); }
		foreach ( array(
			'chapter' => 3,
			'from'    => 16,
			'to'      => 16,
		) as $key => $default ) {
			$attributes[ $key ] = array(
				'type'    => 'integer',
				'default' => $default,
				'minimum' => 1,
				'maximum' => 176,
			); }
		register_block_type(
			'daily-scripture/passage',
			array(
				'api_version'     => 3,
				'editor_script'   => 'daily-scripture-passage',
				'attributes'      => $attributes,
				'render_callback' => array( $this, 'render_block' ),
				'supports'        => array( 'html' => false ),
			)
		);
	}
	/**
	 * Adapt WordPress shortcode arguments without forwarding content or tag as context.
	 *
	 * @param array|string $attributes Parsed shortcode attributes.
	 * @param string|null  $content Enclosed content, intentionally unused.
	 * @param string       $tag Shortcode tag, intentionally unused.
	 * @return string
	 */
	public function shortcode( $attributes = array(), $content = null, $tag = '' ): string {
		unset( $content, $tag );
		return $this->render( $attributes );
	}

	/**
	 * Adapt the dynamic block callback; inner content and WP_Block are not credits.
	 *
	 * @param array          $attributes Validated block attributes.
	 * @param string         $content Inner markup, intentionally unused.
	 * @param \WP_Block|null $block WordPress block context, intentionally unused.
	 * @return string
	 */
	public function render_block( $attributes = array(), $content = '', $block = null ): string {
		unset( $content, $block );
		return $this->render( $attributes );
	}

	/**
	 * Render one local range using the established semantic component markup.
	 *
	 * @param mixed               $attributes Shortcode or block attributes.
	 * @param bool|null           $admin Explicit dashboard presentation context.
	 * @param ReadingCredits|null $credits Optional widget-local collection; null retains independent notices.
	 * @return string Escaped component output.
	 * @throws \RuntimeException Caught locally and converted to a display notice.
	 */
	public function render( $attributes = array(), ?bool $admin = null, ?ReadingCredits $credits = null ): string {
		( new \Deckerweb\DailyScripture\Core\Plugin() )->styles();
		$attributes = is_array( $attributes ) ? $attributes : array();
		$defaults   = array(
			'reference'     => '',
			'heading_level' => '',
			'translation'   => 'luther-1912',
			'book'          => 'JOH',
			'chapter'       => 3,
			'from'          => 16,
			'to'            => 16,
			'title'         => '',
			'layout'        => '',
			'theme'         => '',
			'density'       => '',
		);
		$args       = array_intersect_key( array_merge( $defaults, $attributes ), $defaults );
		if ( ! array_key_exists( 'to', $attributes ) ) {
			$args['to'] = $args['from']; }
		try {
			foreach ( $args as $value ) {
				if ( ! is_scalar( $value ) ) {
					throw new \RuntimeException( esc_html__( 'Invalid passage setting.', 'daily-scripture' ) ); }
			}
			foreach ( array( 'chapter', 'from', 'to' ) as $key ) {
				if ( ! preg_match( '/^[1-9]\d{0,2}$/D', (string) $args[ $key ] ) ) {
					throw new \RuntimeException( esc_html__( 'Chapter and verse numbers must be positive integers.', 'daily-scripture' ) ); }
			}
			if ( '' !== trim( (string) $args['reference'] ) ) {
				$args = array_merge( $args, ReferenceParser::parse( (string) $args['reference'] ) ); }
			$edition   = TranslationManager::edition( (string) $args['translation'] );
			$book      = strtoupper( (string) $args['book'] );
			$verses    = ( new Library() )->passage( (string) $args['translation'], $book, (int) $args['chapter'], (int) $args['from'], (int) $args['to'] );
			$reference = TranslationManager::reference( (string) $args['translation'], $book, (int) $args['chapter'], (int) $args['from'], (int) $args['to'] );
			$title     = Presentation::sanitize_heading( (string) $args['title'] );
			$title     = '' === $title ? $reference : $title;
			$style     = Presentation::resolve( array_merge( $args, array_intersect_key( $attributes, Presentation::defaults() ) ), $admin ?? false );
			$html      = '<div class="' . esc_attr( $style['classes'] ) . '" style="' . esc_attr( $style['style'] ) . '" data-ds-component="1" data-source="passage"><section class="daily-scripture__source"><header class="daily-scripture__header"><' . esc_attr( $style['heading_level'] ) . ' class="daily-scripture__title">' . esc_html( $title ) . '</' . esc_attr( $style['heading_level'] ) . '></header><div class="daily-scripture__verses"><blockquote class="daily-scripture__item" lang="' . esc_attr( $edition['language'] ?? 'de' ) . '">';
			foreach ( $verses as $number => $text ) {
				$html .= '<p class="daily-scripture__text"><sup>' . esc_html( (string) $number ) . '</sup> ' . esc_html( $text ) . '</p>'; }
			$html .= '<cite class="daily-scripture__reference"><a href="' . esc_url( ReferenceLink::url( $reference ) ) . '"' . VersePreview::attributes( $reference, (string) $args['translation'] ) . '>' . esc_html( $reference ) . '</a></cite></blockquote></div>';
			if ( null === $credits ) {
				$html .= '<footer class="daily-scripture__meta">' . ReadingCredits::edition_html( (string) $args['translation'] ) . '</footer>';
			} else {
				$credits->edition( (string) $args['translation'] );
			}
			$html .= '</section></div>';
			return $html;
		} catch ( \RuntimeException $error ) {
			return '<div class="daily-scripture-passage-notice" role="status"><p>' . esc_html( $error->getMessage() ) . '</p></div>';
		}
	}
}
