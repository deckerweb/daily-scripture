<?php
/** Fixed message keys. Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later */
namespace Deckerweb\Abilities\V0_3_0;
defined( 'ABSPATH' ) || exit;
/** English fallback catalog; hosts translate through their existing textdomain. */
final class Messages {
	/** @return array<string,string> Fixed English source messages, without contextual values. */
	public static function english(): array { return array(
		'agent_proposal_description' => 'Creates a fixed proposal under delegated write permission. Apply it with proposal_id and a stable request_id; no browser confirmation is required.',
		'chat_proposal_description' => 'Creates a fixed preview and confirm_token. Show the exact preview and ask the user in chat. Apply only after agreement using the returned token and a stable request_id.',
		'agent_apply_description' => 'Applies the fixed proposal under delegated agent permission. Preserve request_id on retries; check the result after uncertainty.',
		'chat_apply_description' => 'Applies a fixed proposal after delegated chat confirmation using confirm_token. Preserve request_id on retries. This is not independent proof of a human click.',
		'chat_next_step' => 'Show the exact preview and ask the user to confirm in chat. Only after agreement call apply with proposal_id, a stable request_id and confirm_token. This is delegated agent confirmation, not independent proof of a human click.',
		'result_label' => 'Check previous result',
		'proposal_description' => 'Creates a proposal only; does not apply the domain change. Give review_url to the user for personal review in their signed-in browser. Never open or submit the confirmation on their behalf. After confirmation call the matching -apply ability with proposal_id and one stable 32-character lowercase hexadecimal request_id.',
		'apply_description' => 'Applies only the exact proposal previously confirmed by the user in their browser. Keep the same request_id for retries. On uncertain outcome query the matching -result ability; never create or execute a replacement change automatically.',
		'result_description' => 'Checks a previous application attempt using its original proposal_id and request_id. Never repeats the domain change. An indeterminate outcome requires review rather than another application attempt.',
		'ddwa_rate_limited' => 'Too many proposals. Please wait before creating another.',
		'rest_forbidden' => 'This operation is not permitted for the current account and website.',
		'rest_invalid_param' => 'The request contains invalid values.',
		'ddwa_operation_failed' => 'The operation could not be completed.',
		'ddwa_invalid_output' => 'The operation returned an invalid result.',
		'ddwa_storage_failed' => 'The proposed change could not be stored.',
		'ddwa_conflict' => 'The state changed. Create and review a new proposal.',
		'ddwa_confirmation_invalid' => 'The confirmation is missing, expired or already used.',
		'ddwa_indeterminate' => 'The outcome is uncertain. Do not repeat the change without checking its result.',
		'review' => 'Review proposed change',
		'review_help' => 'Review the exact changes below. Confirmation permits this proposal once and does not execute it. New proposals are valid for 30 minutes from creation; confirmation does not extend this deadline.',
		'approve' => 'I approve exactly this proposed change.',
		'confirm' => 'Confirm proposal',
		'cancel' => 'Cancel proposal',
		'confirmed' => 'The proposal is confirmed. It has not been applied.',
		'cancelled' => 'The proposal was cancelled. Nothing was applied.',
		'setting' => 'Setting',
		'before' => 'Before',
		'after' => 'After',
		'effects' => 'Effects',
		'warnings' => 'Please note',
		'website' => 'Website',
		'expires' => 'Valid until',
		'apply' => 'Apply confirmed change',
	); }
}
