<?php
/**
 * Translate updater messages through the host text domain.
 *
 * @package DailyScripture
 */

defined( 'ABSPATH' ) || exit;
/**
 * Resolve an updater source string in the host textdomain.
 *
 * @param string $message English updater message.
 * @return string Translated host message, or original source text.
 */
return static function ( string $message ): string {
	// Literal calls let the host's normal translation extractor collect every source string.
	switch ( $message ) {
		case 'Private mode must be boolean.':
			return __( 'Private mode must be boolean.', 'daily-scripture' );
		case 'Invalid authentication provider.':
			return __( 'Invalid authentication provider.', 'daily-scripture' );
		case 'The plugin must be installed in a stable slug directory.':
			return __( 'The plugin must be installed in a stable slug directory.', 'daily-scripture' );
		case 'Invalid GitHub repository URL.':
			return __( 'Invalid GitHub repository URL.', 'daily-scripture' );
		case 'The private update could not be authorized. Check the repository credentials and refresh updates.':
			return __( 'The private update could not be authorized. Check the repository credentials and refresh updates.', 'daily-scripture' );
		case 'Could not create the update download file.':
			return __( 'Could not create the update download file.', 'daily-scripture' );
		case 'The private update download failed. Check credentials and try again.':
			return __( 'The private update download failed. Check credentials and try again.', 'daily-scripture' );
		case 'Could not access the update filesystem.':
			return __( 'Could not access the update filesystem.', 'daily-scripture' );
		case 'GitHub release does not contain the plugin main file.':
			return __( 'GitHub release does not contain the plugin main file.', 'daily-scripture' );
		case 'Could not prepare the GitHub release package.':
			return __( 'Could not prepare the GitHub release package.', 'daily-scripture' );
		case 'See the release on GitHub.':
			return __( 'See the release on GitHub.', 'daily-scripture' );
		case 'Git Updater is active. If a deckerweb installation or update fails, temporarily deactivate Git Updater and retry. Reactivate it afterwards if other plugins or themes need it. Only leave it disabled when those extensions have another reliable update provider.':
			return __( 'Git Updater is active. If a deckerweb installation or update fails, temporarily deactivate Git Updater and retry. Reactivate it afterwards if other plugins or themes need it. Only leave it disabled when those extensions have another reliable update provider.', 'daily-scripture' );
		case 'Manage installed plugins':
			return __( 'Manage installed plugins', 'daily-scripture' );
		case 'Dismiss this notice':
			return __( 'Dismiss this notice', 'daily-scripture' );
		case 'Permission denied.':
			return __( 'Permission denied.', 'daily-scripture' );
		case 'Public catalog callbacks require both providers and cannot be used in private mode.':
			return __( 'Public catalog callbacks require both providers and cannot be used in private mode.', 'daily-scripture' );
		case 'The approved release could not be verified.':
			return __( 'The approved release could not be verified.', 'daily-scripture' );
		case 'The approved release changed. Refresh updates first.':
			return __( 'The approved release changed. Refresh updates first.', 'daily-scripture' );
		case 'Catalog diagnostics require a public catalog provider.':
			return __( 'Catalog diagnostics require a public catalog provider.', 'daily-scripture' );
		case 'Catalog approval':
			return __( 'Catalog approval', 'daily-scripture' );
		case 'Package download':
			return __( 'Package download', 'daily-scripture' );
		case 'Checksum verification':
			return __( 'Checksum verification', 'daily-scripture' );
		case 'Archive verification':
			return __( 'Archive verification', 'daily-scripture' );
		case 'The update server could not be reached. Try again later.':
			return __( 'The update server could not be reached. Try again later.', 'daily-scripture' );
		case 'The update request timed out. Try again later.':
			return __( 'The update request timed out. Try again later.', 'daily-scripture' );
		case 'The update server address could not be resolved.':
			return __( 'The update server address could not be resolved.', 'daily-scripture' );
		case 'The secure connection to the update server failed.':
			return __( 'The secure connection to the update server failed.', 'daily-scripture' );
		case 'The update server returned an unsuccessful HTTP response.':
			return __( 'The update server returned an unsuccessful HTTP response.', 'daily-scripture' );
		case 'The update provider did not return valid update data.':
			return __( 'The update provider did not return valid update data.', 'daily-scripture' );
		case 'The package does not match the approved checksum. Installation was stopped.':
			return __( 'The package does not match the approved checksum. Installation was stopped.', 'daily-scripture' );
		case 'The archive or plugin identity could not be verified. Installation was stopped.':
			return __( 'The archive or plugin identity could not be verified. Installation was stopped.', 'daily-scripture' );
		case 'Update stopped at %1$s: %2$s':
			/* translators: 1: update stage, 2: fixed explanation. */
			return __( 'Update stopped at %1$s: %2$s', 'daily-scripture' );
		case 'HTTP status: %d.':
			/* translators: %d: HTTP error status. */
			return __( 'HTTP status: %d.', 'daily-scripture' );
		case 'Invalid private download limits.':
			return __( 'Invalid private download limits.', 'daily-scripture' );
		case 'Invalid package cleanup provider.':
			return __( 'Invalid package cleanup provider.', 'daily-scripture' );
		case 'Safe package cleanup is unavailable for this update provider.':
			return __( 'Safe package cleanup is unavailable for this update provider.', 'daily-scripture' );
		case 'The update package identity, version or requirements could not be verified.':
			return __( 'The update package identity, version or requirements could not be verified.', 'daily-scripture' );
		default:
			return $message;
	}
};
