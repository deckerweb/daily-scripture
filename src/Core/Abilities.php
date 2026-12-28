<?php
/**
 * Explicit, account-bound assistant access to site-local Daily Scripture settings.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Core;

use Deckerweb\DailyScripture\Admin\Admin;

defined( 'ABSPATH' ) || exit;

/** Keep domain permissions and field allowlists in the host, never in the transport. */
final class Abilities {
	/** Separate access policy; deliberately excluded from settings transfers. */
	public const OPTION = 'daily_scripture_assistance';

	/**
	 * Register the unchanged optional runtime before plugins_loaded.
	 *
	 * @return void No storage, connections, accounts or plugin installation.
	 */
	public static function bootstrap(): void {
		if ( version_compare( PHP_VERSION, '8.2', '<' ) || version_compare( $GLOBALS['wp_version'], '6.9', '<' ) ) {
			return;
		}
		require_once DAILY_SCRIPTURE_DIR . 'includes/deckerweb-abilities/bootstrap.php';
		$translate = require DAILY_SCRIPTURE_DIR . 'includes/abilities-integration/translate.php';
		deckerweb_abilities_register_v1(
			DAILY_SCRIPTURE_FILE,
			array(
				'id'               => 'daily-scripture',
				'contract'         => 1,
				'requires'         => array( 'read', 'preview', 'confirmed-apply', 'agent-writes', 'chat-confirmation' ),
				'definitions'      => array( self::class, 'definitions' ),
				'enabled'          => array( self::class, 'enabled' ),
				'authorize'        => array( self::class, 'authorize' ),
				'authorize_target' => array( self::class, 'authorize_target' ),
				'authorize_agent'  => array( self::class, 'authorize_agent' ),
				'diagnostics'      => array( self::class, 'context_allowed' ),
				'maintenance'      => array( self::class, 'context_allowed' ),
				'translate'        => $translate,
			),
			DAILY_SCRIPTURE_DIR . 'includes/deckerweb-abilities'
		);
		$health = require DAILY_SCRIPTURE_DIR . 'includes/abilities-integration/site-health.php';
		$health( 'daily-scripture', $translate );
	}

	/** Register policy saving and explicit bounded maintenance. @return void */
	public function register(): void {
		add_action( 'admin_init', array( $this, 'settings' ) );
		add_action( 'admin_post_daily_scripture_abilities_maintain', array( $this, 'maintain' ) );
	}

	/** List separate phase grants, initially denied. @return array Grant defaults. */
	public static function grants(): array {
		return array(
			'read'    => 0,
			'preview' => 0,
			'write'   => 0,
			'confirm' => 0,
			'apply'   => 0,
			'recover' => 0,
			'agent'   => 0,
		);
	}

	/**
	 * Read only this account's grants on the current site.
	 *
	 * @return array Fixed grant keys, no inherited network or other-account access.
	 */
	public static function current_grants(): array {
		$runtime = function_exists( 'deckerweb_abilities_runtime_v1' ) ? deckerweb_abilities_runtime_v1() : null;
		$policy  = $runtime ? ( $runtime->snapshot_option( self::OPTION )['value'] ?? array() ) : get_option( self::OPTION, array() );
		$own     = is_array( $policy ) ? ( $policy[ get_current_user_id() ] ?? array() ) : array();
		return array_intersect_key( array_merge( self::grants(), is_array( $own ) ? $own : array() ), self::grants() );
	}

	/** Register the policy with the protected settings form. @return void */
	public function settings(): void {
		register_setting(
			'daily_scripture',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'save_grants' ),
			)
		);
	}

	/**
	 * Accept a deliberate settings-page save for this account, never a JSON import.
	 *
	 * @param mixed $input Submitted phase values, not a user-selected account ID.
	 * @return array Existing other accounts plus this account's exact opt-ins.
	 */
	public function save_grants( $input ): array {
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- options.php checks the settings group nonce before sanitizers.
		$own_save = isset( $_POST['ds_settings_section'] ) && 'settings' === $_POST['ds_settings_section'] && empty( $_POST['ds_import_all'] );
		// phpcs:enable WordPress.Security.NonceVerification.Missing
		if ( ! $own_save || ! current_user_can( 'manage_options' ) || ! get_current_user_id() ) {
			return $saved;
		}
		// WordPress sanitizes again when creating a new option. Reuse the same
		// nonce-checked flat submission, never interpret a previous sanitized map as input.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Protected by options.php before this callback.
		if ( isset( $_POST[ self::OPTION ] ) && is_array( $_POST[ self::OPTION ] ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Values are strictly allowlisted below.
			$input = array_map( 'sanitize_text_field', wp_unslash( $_POST[ self::OPTION ] ) );
		}

		$grants = self::grants();
		foreach ( $grants as $phase => $unused ) {
			$grants[ $phase ] = is_array( $input ) && isset( $input[ $phase ] ) && in_array( $input[ $phase ], array( 1, '1' ), true ) ? 1 : 0;
		}
		// The fixed option adapter needs an existing option; explicit saving may create it.
		add_option( 'daily_scripture_settings', Settings::defaults() );
		$saved[ get_current_user_id() ] = $grants;
		return $saved;
	}

	/**
	 * Check current site/account authority without deriving scope from input.
	 *
	 * @param array $context Component-built current principal and installation scope.
	 * @return bool Exact site configuration authority, never network authority.
	 */
	public static function context_allowed( array $context ): bool {
		return get_current_user_id() > 0 && ( $context['user'] ?? 0 ) === get_current_user_id()
			&& ( $context['site'] ?? 0 ) === get_current_blog_id()
			&& ( $context['network'] ?? 0 ) === ( is_multisite() ? (int) get_site( get_current_blog_id() )->network_id : 0 )
			&& current_user_can( 'manage_options' );
	}

	/**
	 * Apply coarse host authority for every operation and phase.
	 *
	 * @param string $name Exact component operation name.
	 * @param string $phase Read, preview, write, confirm, apply or recover.
	 * @param array  $context Server-built scope.
	 * @return bool No general WordPress or foreign-plugin access.
	 */
	public static function authorize( string $name, string $phase, array $context ): bool {
		return in_array( $name, self::names(), true ) && isset( self::grants()[ $phase ] ) && self::context_allowed( $context );
	}

	/**
	 * Enforce explicit separate phase grants, including revocation on every call.
	 *
	 * @param string $name Exact operation.
	 * @param string $phase Requested lifecycle phase.
	 * @param array  $context Server-built scope.
	 * @return bool Whether the current account opted into this phase on this site.
	 */
	public static function enabled( string $name, string $phase, array $context ): bool {
		return self::authorize( $name, $phase, $context ) && 1 === self::current_grants()[ $phase ];
	}

	/**
	 * Check the fixed site setting target again at the concrete-object boundary.
	 *
	 * @param string $name Exact operation.
	 * @param string $phase Requested phase.
	 * @param string $target Stable target supplied by the registered host definition.
	 * @param array  $context Server-built scope.
	 * @return bool Foreign sites/options and network options are not valid targets.
	 */
	public static function authorize_target( string $name, string $phase, string $target, array $context ): bool {
		$expected = 'daily-scripture/status' === $name ? 'site:' . get_current_blog_id() . ':daily-scripture-status' : 'site:' . get_current_blog_id() . ':option:' . hash( 'sha256', 'daily_scripture_settings' );
		return hash_equals( $expected, $target ) && self::authorize( $name, $phase, $context );
	}

	/**
	 * Require the extra delegated-agent opt-in independently of phase grants.
	 *
	 * @param string $name Fixed operation.
	 * @param array  $context Server-built scope.
	 * @return bool An application password alone never grants assistant writes.
	 */
	public static function authorize_agent( string $name, array $context ): bool {
		return in_array( $name, self::names(), true ) && self::context_allowed( $context ) && 1 === self::current_grants()['agent'];
	}

	/** List exact base names; apply/result use their base gate. @return array Names. */
	private static function names(): array {
		return array( 'daily-scripture/status', 'daily-scripture/change-settings-read', 'daily-scripture/change-settings-preview', 'daily-scripture/change-settings', 'daily-scripture/change-cleanup-read', 'daily-scripture/change-cleanup-preview', 'daily-scripture/change-cleanup' );
	}

	/** List ordinary-setting labels without automatically exposing future fields. @return array Labels. */
	public static function labels(): array {
		return array(
			'default_source'          => __( 'Default source', 'daily-scripture' ),
			'title_herrnhuter'        => __( 'Heading for Die Losungen', 'daily-scripture' ),
			'title_bible2'            => __( 'Heading for Bible 2.0', 'daily-scripture' ),
			'title_aolab'             => __( 'Heading for Verse of the Day · AO Lab', 'daily-scripture' ),
			'bibleserver_translation' => __( 'Translation when opening a Bibleserver link', 'daily-scripture' ),
			'dashboard_widget'        => __( 'Dashboard readings', 'daily-scripture' ),
			'verse_preview'           => __( 'Local verse previews', 'daily-scripture' ),
			'auto_references'         => __( 'Automatic Bible reference links', 'daily-scripture' ),
			'preview_edition_de'      => __( 'German preview edition', 'daily-scripture' ),
			'preview_edition_en'      => __( 'English preview edition', 'daily-scripture' ),
			'layout'                  => __( 'Layout', 'daily-scripture' ),
			'density'                 => __( 'Density', 'daily-scripture' ),
			'theme'                   => __( 'Color scheme', 'daily-scripture' ),
			'heading_level'           => __( 'Heading level', 'daily-scripture' ),
			'heading_size'            => __( 'Heading size', 'daily-scripture' ),
			'date_format'             => __( 'Date format', 'daily-scripture' ),
			'type_scale'              => __( 'Text scale', 'daily-scripture' ),
			'expert_mode'             => __( 'Expert mode', 'daily-scripture' ),
			'font_heading'            => __( 'Heading font size', 'daily-scripture' ),
			'font_verse'              => __( 'Verse font size', 'daily-scripture' ),
			'font_reference'          => __( 'Reference font size', 'daily-scripture' ),
			'font_meta'               => __( 'Credits font size', 'daily-scripture' ),
			'font_date'               => __( 'Date font size', 'daily-scripture' ),
			'size_heading'            => __( 'Legacy heading size', 'daily-scripture' ),
			'size_verse'              => __( 'Legacy verse size', 'daily-scripture' ),
			'size_reference'          => __( 'Legacy reference size', 'daily-scripture' ),
			'size_meta'               => __( 'Legacy credits size', 'daily-scripture' ),
			'size_date'               => __( 'Legacy date size', 'daily-scripture' ),
			'color_heading'           => __( 'Heading color', 'daily-scripture' ),
			'color_verse'             => __( 'Verse color', 'daily-scripture' ),
			'color_reference'         => __( 'Reference color', 'daily-scripture' ),
			'color_meta'              => __( 'Credits color', 'daily-scripture' ),
			'color_date'              => __( 'Date color', 'daily-scripture' ),
			'color_background'        => __( 'Background color', 'daily-scripture' ),
			'color_text'              => __( 'Text color', 'daily-scripture' ),
			'color_accent'            => __( 'Accent color', 'daily-scripture' ),
		);
	}

	/**
	 * Format a proposal value without changing the domain representation.
	 *
	 * @param string $key Fixed setting key.
	 * @param mixed  $value Validated scalar value.
	 * @return string Plain, localized before/after text.
	 */
	private static function display_value( string $key, $value ): string {
		if ( in_array( $key, array( 'expert_mode', 'dashboard_widget', 'verse_preview', 'auto_references', 'remove_data_on_uninstall' ), true ) ) {
			return $value ? __( 'Yes', 'daily-scripture' ) : __( 'No', 'daily-scripture' );
		}
		return Presentation::choices()[ $key ][ $value ] ?? ( '' === $value ? __( 'Default', 'daily-scripture' ) : (string) $value );
	}

	/**
	 * Build strict schemas and the official conditional option adapter lazily.
	 *
	 * @return array Host definitions; no reads initialize domain state.
	 */
	public static function definitions(): array {
		$factory     = require DAILY_SCRIPTURE_DIR . 'includes/abilities-integration/site-option.php';
		$definitions = array();
		foreach ( array( false, true ) as $risk ) {
			$labels     = $risk ? array( 'remove_data_on_uninstall' => __( 'Delete plugin data when uninstalling', 'daily-scripture' ) ) : self::labels();
			$properties = array();
			foreach ( $labels as $key => $unused ) {
				$properties[ $key ] = is_int( Settings::defaults()[ $key ] ) ? array(
					'type'    => 'integer',
					'minimum' => 0,
					'maximum' => 300,
				) : array(
					'type'      => 'string',
					'maxLength' => 160,
				);
			}
			foreach ( Presentation::choices() as $key => $choices ) {
				if ( isset( $properties[ $key ] ) ) {
					$properties[ $key ]['enum'] = array_keys( $choices ); }
			}
			foreach ( array( 'expert_mode', 'dashboard_widget', 'verse_preview', 'auto_references', 'remove_data_on_uninstall' ) as $key ) {
				if ( isset( $properties[ $key ] ) ) {
					$properties[ $key ]['enum'] = array( 0, 1 ); }
			}
			$schema = array(
				'type'                 => 'object',
				'additionalProperties' => false,
				'required'             => array_keys( $properties ),
				'properties'           => $properties,
			);
			$input  = $schema;
			unset( $input['required'] );
			$input['minProperties'] = 1;
			$definitions           += $factory(
				array(
					'option'           => 'daily_scripture_settings',
					'ability'          => $risk ? 'daily-scripture/change-cleanup' : 'daily-scripture/change-settings',
					'contract_version' => 'daily-scripture-settings-1',
					'confirmation'     => $risk ? 'chat' : 'agent',
					'label'            => $risk ? __( 'Uninstall data policy', 'daily-scripture' ) : __( 'Daily Scripture settings', 'daily-scripture' ),
					'description'      => $risk ? __( 'Change only the future uninstall data policy after showing the exact effects and obtaining confirmation in chat. This does not uninstall or delete anything now.', 'daily-scripture' ) : __( 'Read, preview or change source, design and dashboard visibility settings on this website. Texts, files, personal dashboard choices and access grants are excluded.', 'daily-scripture' ),
					'input_schema'     => $input,
					'output_schema'    => $schema,
					/** Resolve the fixed host callback contract. @param array $state Complete stored option. @return array Only allowlisted public fields. */
					'select'           => static fn( $state ): array => array_intersect_key( array_merge( Settings::defaults(), $state ), $labels ),
					/** Resolve the fixed host callback contract. @param array $input Strict patch. @param array $before Stored state. @return array Unchanged validated patch. @throws \RuntimeException For invalid fields or values. */
					'validate'         => static function ( array $input, array $before ) use ( $labels ): array {
						if ( ! $input || array_diff_key( $input, $labels ) ) {
							throw new \RuntimeException( 'Unsupported setting.' );
						}
						$clean = ( new Admin() )->sanitize( array_merge( Settings::defaults(), $before, $input ) );
						foreach ( $input as $key => $value ) {
							if ( $clean[ $key ] !== $value ) {
								throw new \RuntimeException( 'Invalid setting value.' );
							}
						}
						return $input;
					},
					/** Resolve the fixed host callback contract. @param array $before Complete state. @param array $payload Validated patch. @return array Complete state preserving unrelated keys. */
					'merge'            => static fn( array $before, array $payload ): array => array_merge( $before, $payload ),
					/** Resolve the fixed host callback contract. @param array $before Public baseline. @param array $after Public result. @return array Exact localized change view. @throws \RuntimeException When no setting changes. */
					'view'             => static function ( array $before, array $after ) use ( $labels, $risk ): array {
						$changes = array();
						foreach ( $labels as $key => $label ) {
							if ( $before[ $key ] !== $after[ $key ] ) {
								$changes[] = array(
									'label'  => $label,
									'before' => self::display_value( $key, $before[ $key ] ),
									'after'  => (string) $after[ $key ],
								);
							}
						}
						if ( ! $changes ) {
							throw new \RuntimeException( 'No changes.' );
						}
						return array(
							'title'    => __( 'Change Daily Scripture settings', 'daily-scripture' ),
							'changes'  => $changes,
							'effects'  => array( __( 'Only the listed settings on this website change. Existing text files are preserved.', 'daily-scripture' ) ),
							'warnings' => $risk ? array( __( 'Enabling this option deletes this website’s plugin settings, annual packages, Bible editions and dashboard preferences when the plugin is later uninstalled. Deactivation preserves them.', 'daily-scripture' ) ) : array(),
						);
					},
					'authorize'        => array( self::class, 'context_allowed' ),
				)
			);
		}
		$definitions['daily-scripture/status'] = array(
			'mode'          => 'read',
			'label'         => __( 'Daily Scripture status', 'daily-scripture' ),
			'description'   => __( 'Read the plugin version and current website identity without downloading or changing texts.', 'daily-scripture' ),
			'rest'          => true,
			'mcp'           => true,
			'input_schema'  => array(
				'type'                 => 'object',
				'additionalProperties' => false,
			),
			'output_schema' => array(
				'type'                 => 'object',
				'additionalProperties' => false,
				'required'             => array( 'version', 'site_id', 'multisite' ),
				'properties'           => array(
					'version'   => array( 'type' => 'string' ),
					'site_id'   => array( 'type' => 'integer' ),
					'multisite' => array( 'type' => 'boolean' ),
				),
			),
			/** Resolve the fixed host callback contract. @param array $input Empty input. @param array $context Server scope. @return string Fixed site target. */
			'resolve'       => static fn( array $input, array $context ): string => 'site:' . $context['site'] . ':daily-scripture-status',
			/** Resolve the fixed host callback contract. @param array $input Empty input. @param string $target Authorized target. @param array $context Server scope. @return array Bounded non-secret plugin facts. */
			'execute'       => static function ( array $input, string $target, array $context ): array {
				if ( $input || ! self::authorize_target( 'daily-scripture/status', 'read', $target, $context ) ) {
					throw new \RuntimeException( 'Invalid status target.' );
				}
				return array(
					'version'   => DAILY_SCRIPTURE_VERSION,
					'site_id'   => $context['site'],
					'multisite' => is_multisite(),
				);
			},
		);
		return $definitions;
	}

	/** Render the opt-in card within the existing settings form. @return void */
	public static function fields(): void {
		$grants  = self::current_grants();
		$runtime = function_exists( 'deckerweb_abilities_runtime_v1' ) ? deckerweb_abilities_runtime_v1() : null;
		echo '<section class="ds-panel" id="ds-assistance"><h2>' . esc_html__( 'AI and assistant access', 'daily-scripture' ) . '</h2><p>' . esc_html__( 'These permissions apply only to your current WordPress account on this website. All permissions start disabled. An authenticated connection does not grant access by itself.', 'daily-scripture' ) . '</p>';
		if ( ! $runtime ) {
			echo '<p class="ds-help">' . esc_html__( 'Assistant access requires WordPress 6.9, PHP 8.2 and a compatible deckerweb Abilities runtime. Daily Scripture’s other features remain available.', 'daily-scripture' ) . '</p>';
		}
		$labels = array(
			'read'    => __( 'Read status and settings', 'daily-scripture' ),
			'preview' => __( 'Preview setting changes without saving', 'daily-scripture' ),
			'write'   => __( 'Create exact change proposals', 'daily-scripture' ),
			'confirm' => __( 'Confirm risky proposals after agreement in chat', 'daily-scripture' ),
			'apply'   => __( 'Apply prepared changes', 'daily-scripture' ),
			'recover' => __( 'Check the outcome of previous changes', 'daily-scripture' ),
			'agent'   => __( 'Authorize assistant writes for this account', 'daily-scripture' ),
		);
		foreach ( $labels as $phase => $label ) {
			echo '<label class="ds-check"><input type="checkbox" name="' . esc_attr( self::OPTION . '[' . $phase . ']' ) . '" value="1" ' . checked( $grants[ $phase ], 1, false ) . '> ' . esc_html( $label ) . '</label>';
		}
		echo '<p class="ds-help">' . esc_html__( 'Ordinary settings use delegated assistant approval. The uninstall deletion policy additionally requires an exact preview and agreement in chat. This trusts the authorized assistant; it is not independent proof of a human click. Access permissions, text imports/deletion and network settings cannot be changed through these abilities.', 'daily-scripture' ) . '</p><p class="ds-help">' . esc_html__( 'Connect through a compatible authenticated WordPress Abilities client, MCP Adapter or WPVibe. No connector, account or external connection is installed automatically; local availability does not verify a cloud connection.', 'daily-scripture' ) . '</p></section>';
	}

	/** Render an explicit proposal-maintenance action outside other forms. @return void */
	public static function maintenance_form(): void {
		if ( ! function_exists( 'deckerweb_abilities_runtime_v1' ) || ! deckerweb_abilities_runtime_v1() ) {
			return;
		}

		echo '<section class="ds-panel" id="ds-assistance-maintenance"><h2>' . esc_html__( 'Expired assistant proposals', 'daily-scripture' ) . '</h2><p>' . esc_html__( 'Prepared changes expire 30 minutes after creation; completed records become eligible for cleanup after one day. Cleanup only removes expired Daily Scripture records and preserves uncertain outcomes and other plugins’ records.', 'daily-scripture' ) . '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="daily_scripture_abilities_maintain">';
		wp_nonce_field( 'daily_scripture_abilities_maintain' );
		echo '<button class="button">' . esc_html__( 'Clean up expired proposals (one batch)', 'daily-scripture' ) . '</button></form></section>';
	}

	/** Validate admin intent and process at most 25 component records. @return void */
	public function maintain(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'daily-scripture' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'daily_scripture_abilities_maintain' );
		$runtime = function_exists( 'deckerweb_abilities_runtime_v1' ) ? deckerweb_abilities_runtime_v1() : null;
		if ( ! $runtime ) {
			wp_die( esc_html__( 'Assistant access is unavailable.', 'daily-scripture' ), '', array( 'response' => 503 ) );
		}
		if ( $runtime ) {
			$cursor = (int) get_option( 'daily_scripture_assistance_cursor', 0 );
			$result = $runtime->maintain( 'daily-scripture', 25, $cursor );
			if ( is_wp_error( $result ) ) {
				wp_die( esc_html__( 'Assistant cleanup could not be completed.', 'daily-scripture' ), '', array( 'response' => 503 ) );
			}
			if ( ! is_wp_error( $result ) ) {
				update_option( 'daily_scripture_assistance_cursor', (int) ( $result['cursor'] ?? 0 ), false );
			}
		}
		wp_safe_redirect( admin_url( 'admin.php?page=daily-scripture-settings' ) );
		exit;
	}
}
