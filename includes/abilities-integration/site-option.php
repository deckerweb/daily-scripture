<?php
/**
 * Site-local option integration factory for explicitly selected host settings.
 *
 * Copyright 2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
defined( 'ABSPATH' ) || exit;

/**
 * Build read, pure-preview and confirmed-write definitions for one existing option.
 *
 * The host passes fixed configuration, never request-derived option names or callbacks.
 * The option must be an associative array. A reserved receipt is stored in the same
 * conditional write; host save handlers must preserve it until results are retained.
 * This factory does not support network options, external effects or WordPress hooks.
 *
 * @param array $config Fixed host configuration; see SETTINGS-ADAPTER.md.
 * @return array Three definitions to merge into the host's lazy definitions callback.
 * @throws InvalidArgumentException When fixed configuration is incomplete.
 */
return static function ( array $config ): array {
	foreach ( array( 'option', 'ability', 'contract_version', 'label', 'description' ) as $key ) {
		if ( ! is_string( $config[$key] ?? null ) || '' === $config[$key] ) {
			throw new InvalidArgumentException( 'Missing fixed option adapter configuration.' );
		}
	}
	if ( ! preg_match( '/^[a-z0-9-]+\/[a-z0-9-]+$/D', $config['ability'] ) || strlen( $config['option'] ) > 190 ) {
		throw new InvalidArgumentException( 'Invalid fixed option adapter identity.' );
	}
	foreach ( array( 'input_schema', 'output_schema' ) as $key ) {
		if ( ! is_array( $config[$key] ?? null ) || 'object' !== ( $config[$key]['type'] ?? null ) || false !== ( $config[$key]['additionalProperties'] ?? null ) ) {
			throw new InvalidArgumentException( 'An explicit object allowlist is required.' );
		}
	}
	if ( isset( $config['input_schema']['properties']['_ddwa_receipt'] ) || isset( $config['output_schema']['properties']['_ddwa_receipt'] ) ) {
		throw new InvalidArgumentException( 'Receipt metadata cannot be a public setting field.' );
	}
	foreach ( array( 'select', 'validate', 'merge', 'view', 'authorize' ) as $key ) {
		if ( ! is_callable( $config[$key] ?? null ) ) {
			throw new InvalidArgumentException( 'Missing host domain callback.' );
		}
	}
	$option = $config['option'];
	/**
	 * Validate public projections before any domain write or receipt persistence.
	 * @param mixed $value Host-selected public output.
	 * @return array Schema-valid output.
	 * @throws RuntimeException When the projection violates the public contract.
	 */
	$select = static function ( mixed $value ) use ( $config ): array {
		$data = ( $config['select'] )( $value );
		if ( ! is_array( $data ) || is_wp_error( rest_validate_value_from_schema( $data, $config['output_schema'] ) ) ) {
			throw new RuntimeException( 'Invalid public option projection.' );
		}
		return $data;
	};
	/**
	 * Load existing host state without creating or changing an option.
	 * @return array Existing revision and associative domain state.
	 * @throws RuntimeException When the fixed option is missing or malformed.
	 */
	$snapshot = static function () use ( $option ): array {
		$row = deckerweb_abilities_runtime_v1()->snapshot_option( $option );
		if ( ! $row || ! is_array( $row['value'] ) || array_is_list( $row['value'] ) ) {
			throw new RuntimeException( 'Existing associative host option required.' );
		}
		return $row;
	};
	/**
	 * Check current site binding and the host's fresh concrete authorization.
	 * @param array $context Server-built user/site/network context.
	 * @return bool Whether access to this fixed setting is allowed now.
	 */
	$allowed = static function ( array $context ) use ( $config ): bool {
		return get_current_user_id() > 0 && $context['user'] === get_current_user_id() && $context['site'] === get_current_blog_id() && true === ( $config['authorize'] )( $context );
	};
	/**
	 * Build one bounded host preview using its pure validation and projection.
	 * @param array $input Strictly schema-validated proposed values.
	 * @param array $context Server-built context.
	 * @return array Payload and human-readable before/after view.
	 */
	$plan = static function ( array $input, array $context ) use ( $snapshot, $config, $allowed, $select ): array {
		if ( ! $allowed( $context ) ) { throw new RuntimeException( 'Host access denied.' ); }
		$before = $snapshot()['value'];
		$payload = ( $config['validate'] )( $input, $before );
		if ( ! is_array( $payload ) ) { throw new RuntimeException( 'Invalid domain proposal.' ); }
		$after = ( $config['merge'] )( $before, $payload );
		if ( ! is_array( $after ) ) { throw new RuntimeException( 'Invalid domain state.' ); }
		return array( 'payload' => $payload, 'view' => ( $config['view'] )( $select( $before ), $select( $after ) ) );
	};
	$base = array(
		'label' => $config['label'], 'description' => $config['description'], 'rest' => true, 'mcp' => true,
		/**
		 * Resolve the fixed setting in the actual current site.
		 * @param array $input Validated inputs; cannot choose the option or site.
		 * @param array $context Server-built context.
		 * @return string Stable site-local target identifier.
		 */
		'resolve' => static fn( array $input, array $context ): string => 'site:' . $context['site'] . ':option:' . hash( 'sha256', $option ),
	);
	$read = $base + array(
		'mode' => 'read', 'input_schema' => array( 'type' => 'object', 'additionalProperties' => false ), 'output_schema' => $config['output_schema'],
		/**
		 * Return only the host's explicitly selected public fields.
		 * @param array $input Empty input.
		 * @param string $target Authorized fixed setting target.
		 * @param array $context Server-built context.
		 * @return array Schema-checked public values, excluding private fields/receipt.
		 */
		'execute' => static function ( array $input, string $target, array $context ) use ( $allowed, $snapshot, $select ): array {
			if ( ! $allowed( $context ) ) { throw new RuntimeException( 'Host access denied.' ); }
			return $select( $snapshot()['value'] );
		},
	);
	$preview = $base + array(
		'mode' => 'preview', 'input_schema' => $config['input_schema'], 'output_schema' => $config['output_schema'],
		/**
		 * Calculate public proposed values without storing domain/proposal state.
		 * @param array $input Strict proposed field values.
		 * @param string $target Authorized fixed target.
		 * @param array $context Server-built context.
		 * @return array Public projected values, checked by the runtime output schema.
		 */
		'execute' => static function ( array $input, string $target, array $context ) use ( $plan, $snapshot, $config, $select ): array {
			$p = $plan( $input, $context );
			return $select( ( $config['merge'] )( $snapshot()['value'], $p['payload'] ) );
		},
	);
	$write = $base + array(
		'mode' => 'write', 'confirmation' => $config['confirmation'] ?? 'browser', 'contract_version' => $config['contract_version'], 'input_schema' => $config['input_schema'],
		'payload_schema' => $config['input_schema'], 'output_schema' => $config['output_schema'],
		/**
		 * Read a fresh complete-option revision, including hidden fields and receipt.
		 * @param string $target Authorized fixed target.
		 * @param array $context Server-built context.
		 * @return string Exact stored revision.
		 */
		'revision' => static fn( string $target, array $context ): string => $snapshot()['revision'],
		/**
		 * Prepare a human-readable proposal; never apply a change.
		 * @param array $input Strict proposed fields.
		 * @param string $target Authorized fixed target.
		 * @param array $context Server-built context.
		 * @return array Validated payload and view.
		 */
		'plan' => static fn( array $input, string $target, array $context ): array => $plan( $input, $context ),
		/**
		 * Conditionally store the change and durable receipt in the same option row.
		 * @param string $id Exact proposal ID.
		 * @param array $proposal Immutable server-held proposal.
		 * @param array $context Server-built context.
		 * @return array Proven outcome, or uncertainty normalized by the runtime.
		 */
		'commit' => static function ( string $id, array $proposal, array $context ) use ( $config, $snapshot, $allowed, $option, $select ): array {
			if ( ! $allowed( $context ) ) { throw new RuntimeException( 'Host access denied.' ); }
			$before = $snapshot();
			if ( ! hash_equals( $proposal['revision'], $before['revision'] ) ) {
				return array( 'state' => 'failed', 'data' => $select( $before['value'] ) );
			}
			$payload = ( $config['validate'] )( $proposal['payload'], $before['value'] );
			if ( $payload !== $proposal['payload'] ) { throw new RuntimeException( 'Changed domain validation.' ); }
			$after = ( $config['merge'] )( $before['value'], $payload );
			$data = $select( $after );
			$after['_ddwa_receipt'] = array( 'id' => $id, 'data' => $data );
			if ( ! $allowed( $context ) ) { throw new RuntimeException( 'Host access denied.' ); }
			$ok = deckerweb_abilities_runtime_v1()->compare_option( $option, $proposal['revision'], $after );
			return array( 'state' => $ok ? 'succeeded' : 'failed', 'data' => $ok ? $data : $select( $snapshot()['value'] ) );
		},
		/**
		 * Reconcile only an exact durable receipt; never repeat the mutation.
		 * @param string $id Original proposal ID.
		 * @param array $proposal Immutable server-held proposal.
		 * @param array $context Server-built context.
		 * @return array Receipt-backed result, otherwise explicit uncertainty.
		 */
		'recover' => static function ( string $id, array $proposal, array $context ) use ( $snapshot, $allowed ): array {
			if ( ! $allowed( $context ) ) { throw new RuntimeException( 'Host access denied.' ); }
			$receipt = $snapshot()['value']['_ddwa_receipt'] ?? null;
			return is_array( $receipt ) && ( $receipt['id'] ?? null ) === $id ? array( 'state' => 'succeeded', 'data' => $receipt['data'] ) : array( 'state' => 'indeterminate', 'data' => array() );
		},
	);
	return array( $config['ability'] . '-read' => $read, $config['ability'] . '-preview' => $preview, $config['ability'] => $write );
};
