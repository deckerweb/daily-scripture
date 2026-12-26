<?php
/**
 * One shared, permission-aware Site Health report using host-owned translation.
 * Copyright 2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
defined( 'ABSPATH' ) || exit;

/**
 * Opt one host into the shared report; install the filter only once across copies.
 *
 * Call alongside host registration, using the same translator. Host-specific facts
 * require the runtime's explicit diagnostics callback. No abilities are executed.
 *
 * @param string $host Fixed registered host ID.
 * @param callable $translate Host-domain translator, evaluated in the current locale.
 * @return bool Whether a new host was collected; duplicate IDs cannot override it.
 */
return static function ( string $host, callable $translate ): bool {
	if ( ! preg_match( '/^[a-z0-9-]{1,80}$/D', $host ) || isset( $GLOBALS['ddwa_site_health_v1']['hosts'][$host] ) ) { return false; }
	$GLOBALS['ddwa_site_health_v1']['hosts'][$host] = $translate;
	if ( isset( $GLOBALS['ddwa_site_health_v1']['filter'] ) ) { return true; }
	/**
	 * Build safe current-request support facts, with per-host authorization.
	 * @param array $info Existing core/plugin information sections.
	 * @return array Information with at most one deckerweb Abilities section.
	 */
	$filter = static function ( array $info ): array {
		if ( ! current_user_can( 'view_site_health_checks' ) || isset( $info['deckerweb-abilities'] ) ) { return $info; }
		$runtime = function_exists( 'deckerweb_abilities_runtime_v1' ) ? deckerweb_abilities_runtime_v1() : null;
		$statuses = array(); $translator = null;
		$hosts = $GLOBALS['ddwa_site_health_v1']['hosts']; ksort( $hosts );
		foreach ( $hosts as $id => $callback ) {
			try {
				$status = $runtime && method_exists( $runtime, 'integration_status' ) ? $runtime->integration_status( $id ) : null;
				if ( is_array( $status ) && isset( $status['functions'] ) ) { $statuses[$id] = $status; $translator ??= $callback; }
			} catch ( Throwable $error ) { /* Omit inaccessible host details and raw errors. */ }
		}
		// Never call a hidden host translator; generic unavailable facts use English.
		$translator ??= static fn( string $source ): string => $source;
		/**
		 * Translate only fixed source labels; invalid callbacks fall back to English.
		 * @param string $source Fixed English source.
		 * @return string Plain-text current-locale label.
		 */
		$text = static function ( string $source ) use ( $translator ): string {
			try { $value = $translator( $source ); } catch ( Throwable $error ) { return $source; }
			return is_string( $value ) && '' !== $value && strlen( $value ) <= 2000 ? wp_strip_all_tags( $value ) : $source;
		};
		/**
		 * Keep version constants bounded and free of paths or arbitrary values.
		 * @param mixed $value A local version constant.
		 * @return string Safe version or a fixed absence marker.
		 */
		$version = static fn( mixed $value ): string => is_string( $value ) && preg_match( '/^[a-zA-Z0-9.+_-]{1,40}$/D', $value ) ? $value : $text( 'Unavailable' );
		$state = $GLOBALS['ddwa_status_v1'] ?? 'unavailable';
		$states = array( 'ready' => 'Ready', 'unavailable' => 'Unavailable', 'version_conflict' => 'Component version conflict', 'load_failed' => 'Component load failed' );
		$fields = array(
			'status' => array( 'label' => $text( 'Component status' ), 'value' => $text( $states[$state] ?? 'Unavailable' ), 'debug' => isset( $states[$state] ) ? $state : 'unavailable' ),
			'component-version' => array( 'label' => $text( 'Component version' ), 'value' => $version( $runtime && defined( get_class( $runtime ) . '::VERSION' ) ? constant( get_class( $runtime ) . '::VERSION' ) : null ) ),
			'abilities-api' => array( 'label' => $text( 'WordPress Abilities API' ), 'value' => $text( function_exists( 'wp_register_ability' ) ? 'Available' : 'Unavailable' ), 'debug' => function_exists( 'wp_register_ability' ) ? 'available' : 'unavailable' ),
			'mcp-adapter' => array( 'label' => $text( 'MCP Adapter version' ), 'value' => $version( defined( 'WP_MCP_VERSION' ) ? WP_MCP_VERSION : null ) ),
			'wpvibe' => array( 'label' => $text( 'WPVibe version' ), 'value' => $version( defined( 'WPVIBE_VERSION' ) ? WPVIBE_VERSION : null ) ),
			'cloud' => array( 'label' => $text( 'External connection' ), 'value' => $text( 'Not verified by this report' ), 'debug' => 'not_verified' ),
		);
		foreach ( $statuses as $id => $status ) {
			$values = array(); $debug = array();
			foreach ( $status['functions'] as $function ) {
				$phases = array_keys( array_filter( $function['grants'], static fn( $allowed ): bool => true === $allowed ) );
				foreach ( $function['effective_exposure'] as $name => $exposure ) {
					$debug[$name] = $function['mode'] . '; grants=' . ( $phases ? implode( ',', $phases ) : 'none' ) . '; registered=' . (int) $exposure['registered'] . '; rest=' . (int) $exposure['rest'] . '; mcp=' . (int) $exposure['mcp'];
					$labels = array( 'read' => 'Read', 'preview' => 'Preview', 'write' => 'Change proposal', 'confirm' => 'Confirm', 'apply' => 'Apply', 'recover' => 'Check result' );
					$phase_labels = array_map( static fn( string $phase ): string => $text( $labels[$phase] ), $phases );
					$values[$name] = $text( $labels[$function['mode']] ) . '; ' . $text( 'Granted phases' ) . ': ' . ( $phase_labels ? implode( ', ', $phase_labels ) : $text( 'None' ) ) . '; ' . $text( 'Registered' ) . ': ' . $text( $exposure['registered'] ? 'Yes' : 'No' ) . '; REST: ' . $text( $exposure['rest'] ? 'Yes' : 'No' ) . '; MCP: ' . $text( $exposure['mcp'] ? 'Yes' : 'No' );
				}
			}
			$fields['host-' . $id] = array( 'label' => $text( 'Host plugin' ) . ': ' . $id, 'value' => $values ?: $text( 'No registered functions' ), 'debug' => $debug ? implode( "\n", array_map( static fn( string $name, string $value ): string => $name . ': ' . $value, array_keys( $debug ), array_values( $debug ) ) ) : 'none' );
		}
		$info['deckerweb-abilities'] = array( 'label' => 'deckerweb Abilities', 'description' => $text( 'Local registration and account grants only. Target permissions and external connections require separate checks.' ), 'fields' => $fields );
		return $info;
	};
	$GLOBALS['ddwa_site_health_v1']['filter'] = $filter;
	add_filter( 'debug_information', $filter );
	return true;
};
