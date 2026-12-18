<?php
/**
 * Optional same-site, lazy passage previews and public bounded read endpoint.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Bible;

use Deckerweb\DailyScripture\Core\{Settings, ContentLanguage};
defined( 'ABSPATH' ) || exit;

/** Never downloads editions; public responses contain at most six installed verses. */
final class VersePreview {
	/** Register the explicit public read API. @return void */
	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
		add_action( 'admin_init', array( $this, 'privacy' ) );
	}

	/**
	 * Select the configured edition for the current content language.
	 *
	 * @return string Reviewed edition identifier.
	 */
	public static function edition(): string {
		return (string) Settings::get( 'preview_edition_' . ( str_starts_with( ContentLanguage::current(), 'de' ) ? 'de' : 'en' ), 'luther-1912' );
	}

	/**
	 * Add preview data only to plugin-owned reference links when enabled.
	 *
	 * @param string $reference Visible reference.
	 * @param string $edition Optional explicit local edition.
	 * @return string Escaped data attributes, or empty when disabled/unsupported.
	 */
	public static function attributes( string $reference, string $edition = '' ): string {
		if ( ! Settings::get( 'verse_preview', 0 ) ) {
			return '';
		}
		try {
			ReferenceParser::parse( $reference );
			$edition = '' !== $edition ? $edition : self::edition();
			TranslationManager::edition( $edition );
		} catch ( \RuntimeException $error ) {
			return '';
		}
		self::assets();
		return ' aria-haspopup="dialog" aria-expanded="false" data-ds-preview="1" data-ds-reference="' . esc_attr( $reference ) . '" data-ds-edition="' . esc_attr( $edition ) . '"';
	}

	/** Enqueue local preview controls only when a usable trigger is rendered. @return void */
	public static function assets(): void {
		wp_enqueue_style( 'daily-scripture-verse-preview', DAILY_SCRIPTURE_URL . 'assets/css/verse-preview.css', array(), DAILY_SCRIPTURE_VERSION );
		wp_enqueue_script( 'daily-scripture-verse-preview', DAILY_SCRIPTURE_URL . 'assets/verse-preview.js', array(), DAILY_SCRIPTURE_VERSION, true );
		wp_localize_script(
			'daily-scripture-verse-preview',
			'dailyScriptureVersePreview',
			array(
				'url'     => rest_url( 'daily-scripture/v1/preview' ),
				'loading' => __( 'Loading local Bible passage …', 'daily-scripture' ),
				'failed'  => __( 'No local preview is available. You can still open the reference link.', 'daily-scripture' ),
				'close'   => __( 'Close preview', 'daily-scripture' ),
				'open'    => __( 'Open reference website', 'daily-scripture' ),
				'more'    => __( 'Preview limited to the first six verses.', 'daily-scripture' ),
			)
		);
	}

	/** Register schema-validated GET only, without cross-site credentials. @return void */
	public function routes(): void {
		register_rest_route(
			'daily-scripture/v1',
			'/reference',
			array(
				'methods'             => \WP_REST_Server::CREATABLE,
				'permission_callback' => array( $this, 'can_edit' ),
				'callback'            => array( $this, 'resolve' ),
				'args'                => array(
					'reference' => array(
						'type'      => 'string',
						'required'  => true,
						'minLength' => 3,
						'maxLength' => 160,
					),
					'edition'   => array(
						'type'     => 'string',
						'required' => true,
						'enum'     => array_keys( ( new TranslationManager() )->bundled() ),
					),
				),
			)
		);

		register_rest_route(
			'daily-scripture/v1',
			'/preview',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'permission_callback' => array( $this, 'allowed' ),
				'callback'            => array( $this, 'passage' ),
				'args'                => array(
					'reference' => array(
						'type'      => 'string',
						'required'  => true,
						'minLength' => 3,
						'maxLength' => 160,
					),
					'edition'   => array(
						'type'     => 'string',
						'required' => true,
						'enum'     => array_keys( ( new TranslationManager() )->bundled() ),
					),
				),
			)
		);
	}

	/** Authorize editor-only reference resolution, independently of public previews. @return bool */
	public function can_edit(): bool {
		return current_user_can( 'edit_posts' ) || current_user_can( 'edit_pages' );
	}

	/**
	 * Validate quick input against the selected installed edition before applying it.
	 *
	 * @param \WP_REST_Request $request Authenticated editor request.
	 * @return \WP_REST_Response|\WP_Error Coordinates or a useful validation error.
	 */
	public function resolve( \WP_REST_Request $request ) {
		try {
			$args = ReferenceParser::parse( $request->get_param( 'reference' ) );
			( new Library() )->passage( $request->get_param( 'edition' ), $args['book'], $args['chapter'], $args['from'], $args['to'] );
			return new \WP_REST_Response( $args );
		} catch ( \RuntimeException $error ) {
			return new \WP_Error( 'daily_scripture_invalid_reference', $error->getMessage(), array( 'status' => 400 ) );
		}
	}

	/**
	 * A public read requires the website administrator's explicit feature switch.
	 *
	 * @return bool Whether local public previews are enabled.
	 */
	public function allowed(): bool {
		return (bool) Settings::get( 'verse_preview', 0 );
	}

	/**
	 * Return a bounded, edition-validated local excerpt and complete source credits.
	 *
	 * @param \WP_REST_Request $request Schema-validated request.
	 * @return \WP_REST_Response|\WP_Error Local excerpt or safe error, never a path.
	 */
	public function passage( \WP_REST_Request $request ) {
		try {
			$args     = ReferenceParser::parse( $request->get_param( 'reference' ) );
			$id       = $request->get_param( 'edition' );
			$edition  = TranslationManager::edition( $id );
			$all      = ( new Library() )->passage( $id, $args['book'], $args['chapter'], $args['from'], $args['to'] );
			$verses   = array_slice( $all, 0, 6, true );
			$last_key = (string) array_key_last( $verses );
			$last     = (int) ( str_contains( $last_key, '–' ) ? explode( '–', $last_key )[1] : $last_key );
			$response = new \WP_REST_Response(
				array(
					'reference' => TranslationManager::reference( $id, $args['book'], $args['chapter'], $args['from'], $last ),
					'edition'   => $edition['label'],
					'language'  => $edition['language'],
					'verses'    => $verses,
					'credits'   => wp_kses_post( ReadingCredits::edition_html( $id ) ),
					'truncated' => $last < $args['to'],
				)
			);
			$response->header( 'Cache-Control', 'no-store' );
			$response->header( 'X-Robots-Tag', 'noindex' );
			return $response;
		} catch ( \RuntimeException $error ) {
			return new \WP_Error( 'daily_scripture_preview_unavailable', __( 'The selected passage is unavailable in this local edition. Check the installed edition and verse numbering.', 'daily-scripture' ), array( 'status' => 404 ) );
		}
	}

	/** Add factual, localized privacy-policy guidance without inserting it into a policy. @return void */
	public function privacy(): void {
		if ( function_exists( 'wp_add_privacy_policy_content' ) ) {
			wp_add_privacy_policy_content( 'Daily Scripture', '<p>' . esc_html__( 'Daily Scripture stores Bible texts and annual reading packages locally. Ordinary verse display does not contact the text providers. When local verse previews are enabled, opening a preview requests a short excerpt from this website; normal web-server logs may record that request. Automatic reference detection is optional.', 'daily-scripture' ) . '</p><p>' . esc_html__( 'Provider connections occur when an administrator explicitly checks or downloads a package. Reference, source and license links lead to external websites only when followed. The plugin also uses the configured deckerweb update and catalog services. Review your hosting logs and enabled services when adapting this text to your privacy policy.', 'daily-scripture' ) . '</p>' );
		}
	}
}
