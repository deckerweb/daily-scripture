<?php
/**
 * Opt-in reference recognition in published post and page prose.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Bible;

use Deckerweb\DailyScripture\Core\{Settings, ReferenceLink};
defined( 'ABSPATH' ) || exit;

/** Preserve markup and protected regions byte for byte; never scan attributes. */
final class ReferenceLinks {
	/** Register narrowly scoped content processing and editorial exclusion. @return void */
	public function register(): void {
		add_filter( 'the_content', array( $this, 'content' ), 20 );
		add_action( 'add_meta_boxes', array( $this, 'boxes' ) );
		add_action( 'save_post', array( $this, 'save' ) );
	}

	/**
	 * Process the main public post/page only, with an explicit website opt-in.
	 *
	 * @param string $html Rendered post content.
	 * @return string Original markup with eligible references linked.
	 */
	public function content( string $html ): string {
		if ( ! Settings::get( 'auto_references', 0 ) || is_admin() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! in_the_loop() || ! is_main_query() || ! in_array( get_post_type(), array( 'post', 'page' ), true ) || get_post_meta( get_the_ID(), '_daily_scripture_no_references', true ) || post_password_required() ) {
			return $html;
		}
		return $this->link( $html );
	}

	/**
	 * Link at most 60 explicit references; excluded/malformed nesting fails closed.
	 *
	 * @param string $html Already rendered HTML, up to 256 KiB.
	 * @return string HTML with unchanged source wording and no nested links.
	 */
	public function link( string $html ): string {
		if ( strlen( $html ) > 262144 ) {
			return $html;
		}
		$stack     = array();
		$result    = '';
		$count     = 0;
		$protected = array( 'a', 'code', 'pre', 'script', 'style', 'textarea', 'select', 'option', 'button', 'form', 'svg', 'math', 'iframe', 'object', 'template', 'noscript', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' );
		foreach ( wp_html_split( $html ) as $token ) {
			if ( str_starts_with( $token, '<' ) ) {
				$result .= $token;
				if ( preg_match( '~^<(/?)([a-z][a-z0-9:-]*)\b~i', $token, $tag ) ) {
					$name = strtolower( $tag[2] );
					if ( '/' === $tag[1] ) {
						if ( $stack && end( $stack )['tag'] === $name ) {
							array_pop( $stack );
						}
					} elseif ( ! preg_match( '~/\s*>$~', $token ) && ! in_array( $name, array( 'br', 'img', 'hr', 'input', 'meta', 'link', 'wbr', 'source', 'embed', 'area', 'base', 'col', 'param', 'track' ), true ) ) {
						$processor = new \WP_HTML_Tag_Processor( $token );
						$processor->next_tag();
						$classes = (string) $processor->get_attribute( 'class' );
						$blocked = in_array( $name, $protected, true ) || $processor->get_attribute( 'data-ds-component' ) !== null || $processor->get_attribute( 'data-ds-no-references' ) !== null || preg_match( '/(?:^|\s)(?:ds-no-references|daily-scripture|no-verse-link)(?:\s|$)/', $classes );
						$stack[] = array(
							'tag'     => $name,
							'blocked' => $blocked || ( $stack && end( $stack )['blocked'] ),
						);
					}
				}
				continue;
			}
			if ( ( $stack && end( $stack )['blocked'] ) || $count >= 60 ) {
				$result .= $token;
				continue;
			}
			$linked = preg_replace_callback(
				ReferenceParser::pattern(),
				/**
				 * Keep recognized words intact; unsupported ranges remain plain text.
				 *
				 * @param array $found Recognized reference and captures.
				 * @return string Safe link or original words.
				 */
				static function ( array $found ) use ( &$count ): string {
					if ( ++$count > 60 ) {
						return $found[0];
					}
					try {
						ReferenceParser::parse( $found[0] );
					} catch ( \RuntimeException $error ) {
						return $found[0];
					}
					return '<a class="ds-reference-link" href="' . esc_url( ReferenceLink::url( $found[0] ) ) . '"' . VersePreview::attributes( $found[0] ) . '>' . esc_html( $found[0] ) . '</a>';
				},
				$token
			);
			$result .= is_string( $linked ) ? $linked : $token;
		}
		return $result;
	}

	/** Add one optional editorial checkbox for posts and pages. @return void */
	public function boxes(): void {
		add_meta_box( 'daily-scripture-references', __( 'Daily Scripture references', 'daily-scripture' ), array( $this, 'box' ), array( 'post', 'page' ), 'side' );
	}

	/**
	 * Render the per-post opt-out, also usable in the block editor's meta-box area.
	 *
	 * @param \WP_Post $post Edited post.
	 * @return void
	 */
	public function box( \WP_Post $post ): void {
		wp_nonce_field( 'daily_scripture_references', 'daily_scripture_references_nonce' );
		echo '<label><input type="checkbox" name="daily_scripture_no_references" value="1" ' . checked( (bool) get_post_meta( $post->ID, '_daily_scripture_no_references', true ), true, false ) . '> ' . esc_html__( 'Do not automatically link Bible references in this content', 'daily-scripture' ) . '</label>';
	}

	/**
	 * Store only an authorized, explicitly submitted exclusion; autosaves preserve it.
	 *
	 * @param int $post_id Edited post ID.
	 * @return void
	 */
	public function save( int $post_id ): void {
		if ( ! isset( $_POST['daily_scripture_references_nonce'] ) || ! is_string( $_POST['daily_scripture_references_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['daily_scripture_references_nonce'] ) ), 'daily_scripture_references' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! in_array( get_post_type( $post_id ), array( 'post', 'page' ), true ) ) {
			return;
		}
		if ( isset( $_POST['daily_scripture_no_references'] ) && '1' === $_POST['daily_scripture_no_references'] ) {
			update_post_meta( $post_id, '_daily_scripture_no_references', 1 );
		} else {
			delete_post_meta( $post_id, '_daily_scripture_no_references' );
		}
	}
}
