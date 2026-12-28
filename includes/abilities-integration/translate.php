<?php
/**
 * Host-owned component translations, generated from deckerweb Abilities 0.3.0.
 *
 * Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later
 *
 * @package DailyScripture
 */

defined( 'ABSPATH' ) || exit;
/** Translate a fixed English component message. @param string $source Fixed English component message. @return string Host-localized message. */
return static function ( string $source ): string {
	return match ( $source ) {
		'Check previous result' => __( 'Check previous result', 'daily-scripture' ),
		'Creates a proposal only; does not apply the domain change. Give review_url to the user for personal review in their signed-in browser. Never open or submit the confirmation on their behalf. After confirmation call the matching -apply ability with proposal_id and one stable 32-character lowercase hexadecimal request_id.' => __( 'Creates a proposal only; does not apply the domain change. Give review_url to the user for personal review in their signed-in browser. Never open or submit the confirmation on their behalf. After confirmation call the matching -apply ability with proposal_id and one stable 32-character lowercase hexadecimal request_id.', 'daily-scripture' ),
		'Applies only the exact proposal previously confirmed by the user in their browser. Keep the same request_id for retries. On uncertain outcome query the matching -result ability; never create or execute a replacement change automatically.' => __( 'Applies only the exact proposal previously confirmed by the user in their browser. Keep the same request_id for retries. On uncertain outcome query the matching -result ability; never create or execute a replacement change automatically.', 'daily-scripture' ),
		'Checks a previous application attempt using its original proposal_id and request_id. Never repeats the domain change. An indeterminate outcome requires review rather than another application attempt.' => __( 'Checks a previous application attempt using its original proposal_id and request_id. Never repeats the domain change. An indeterminate outcome requires review rather than another application attempt.', 'daily-scripture' ),
		'Too many proposals. Please wait before creating another.' => __( 'Too many proposals. Please wait before creating another.', 'daily-scripture' ),
		'This operation is not permitted for the current account and website.' => __( 'This operation is not permitted for the current account and website.', 'daily-scripture' ),
		'The request contains invalid values.' => __( 'The request contains invalid values.', 'daily-scripture' ),
		'The operation could not be completed.' => __( 'The operation could not be completed.', 'daily-scripture' ),
		'The operation returned an invalid result.' => __( 'The operation returned an invalid result.', 'daily-scripture' ),
		'The proposed change could not be stored.' => __( 'The proposed change could not be stored.', 'daily-scripture' ),
		'The state changed. Create and review a new proposal.' => __( 'The state changed. Create and review a new proposal.', 'daily-scripture' ),
		'The confirmation is missing, expired or already used.' => __( 'The confirmation is missing, expired or already used.', 'daily-scripture' ),
		'The outcome is uncertain. Do not repeat the change without checking its result.' => __( 'The outcome is uncertain. Do not repeat the change without checking its result.', 'daily-scripture' ),
		'Review proposed change' => __( 'Review proposed change', 'daily-scripture' ),
		'Review the exact changes below. Confirmation permits this proposal once and does not execute it. New proposals are valid for 30 minutes from creation; confirmation does not extend this deadline.' => __( 'Review the exact changes below. Confirmation permits this proposal once and does not execute it. New proposals are valid for 30 minutes from creation; confirmation does not extend this deadline.', 'daily-scripture' ),
		'I approve exactly this proposed change.' => __( 'I approve exactly this proposed change.', 'daily-scripture' ),
		'Confirm proposal' => __( 'Confirm proposal', 'daily-scripture' ),
		'Cancel proposal' => __( 'Cancel proposal', 'daily-scripture' ),
		'The proposal is confirmed. It has not been applied.' => __( 'The proposal is confirmed. It has not been applied.', 'daily-scripture' ),
		'The proposal was cancelled. Nothing was applied.' => __( 'The proposal was cancelled. Nothing was applied.', 'daily-scripture' ),
		'Setting' => __( 'Setting', 'daily-scripture' ),
		'Before' => __( 'Before', 'daily-scripture' ),
		'After' => __( 'After', 'daily-scripture' ),
		'Effects' => __( 'Effects', 'daily-scripture' ),
		'Please note' => __( 'Please note', 'daily-scripture' ),
		'Website' => __( 'Website', 'daily-scripture' ),
		'Valid until' => __( 'Valid until', 'daily-scripture' ),
		'Apply confirmed change' => __( 'Apply confirmed change', 'daily-scripture' ),
		'Creates a fixed proposal under delegated write permission. Apply it with proposal_id and a stable request_id; no browser confirmation is required.' => __( 'Creates a fixed proposal under delegated write permission. Apply it with proposal_id and a stable request_id; no browser confirmation is required.', 'daily-scripture' ),
		'Creates a fixed preview and confirm_token. Show the exact preview and ask the user in chat. Apply only after agreement using the returned token and a stable request_id.' => __( 'Creates a fixed preview and confirm_token. Show the exact preview and ask the user in chat. Apply only after agreement using the returned token and a stable request_id.', 'daily-scripture' ),
		'Applies the fixed proposal under delegated agent permission. Preserve request_id on retries; check the result after uncertainty.' => __( 'Applies the fixed proposal under delegated agent permission. Preserve request_id on retries; check the result after uncertainty.', 'daily-scripture' ),
		'Applies a fixed proposal after delegated chat confirmation using confirm_token. Preserve request_id on retries. This is not independent proof of a human click.' => __( 'Applies a fixed proposal after delegated chat confirmation using confirm_token. Preserve request_id on retries. This is not independent proof of a human click.', 'daily-scripture' ),
		'Show the exact preview and ask the user to confirm in chat. Only after agreement call apply with proposal_id, a stable request_id and confirm_token. This is delegated agent confirmation, not independent proof of a human click.' => __( 'Show the exact preview and ask the user to confirm in chat. Only after agreement call apply with proposal_id, a stable request_id and confirm_token. This is delegated agent confirmation, not independent proof of a human click.', 'daily-scripture' ),
		'Component status' => __( 'Component status', 'daily-scripture' ),
		'Ready' => __( 'Ready', 'daily-scripture' ),
		'Unavailable' => __( 'Unavailable', 'daily-scripture' ),
		'Available' => __( 'Available', 'daily-scripture' ),
		'Component version conflict' => __( 'Component version conflict', 'daily-scripture' ),
		'Component load failed' => __( 'Component load failed', 'daily-scripture' ),
		'Component version' => __( 'Component version', 'daily-scripture' ),
		'WordPress Abilities API' => __( 'WordPress Abilities API', 'daily-scripture' ),
		'MCP Adapter version' => __( 'MCP Adapter version', 'daily-scripture' ),
		'WPVibe version' => __( 'WPVibe version', 'daily-scripture' ),
		'External connection' => __( 'External connection', 'daily-scripture' ),
		'Not verified by this report' => __( 'Not verified by this report', 'daily-scripture' ),
		'Host plugin' => __( 'Host plugin', 'daily-scripture' ),
		'No registered functions' => __( 'No registered functions', 'daily-scripture' ),
		'Local registration and account grants only. Target permissions and external connections require separate checks.' => __( 'Local registration and account grants only. Target permissions and external connections require separate checks.', 'daily-scripture' ),
		'Read' => __( 'Read', 'daily-scripture' ),
		'Preview' => __( 'Preview', 'daily-scripture' ),
		'Change proposal' => __( 'Change proposal', 'daily-scripture' ),
		'Confirm' => __( 'Confirm', 'daily-scripture' ),
		'Apply' => __( 'Apply', 'daily-scripture' ),
		'Check result' => __( 'Check result', 'daily-scripture' ),
		'Granted phases' => __( 'Granted phases', 'daily-scripture' ),
		'None' => __( 'None', 'daily-scripture' ),
		'Registered' => __( 'Registered', 'daily-scripture' ),
		'Yes' => __( 'Yes', 'daily-scripture' ),
		'No' => __( 'No', 'daily-scripture' ),
		default => $source,
	};
};
