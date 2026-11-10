<?php
/**
 * Guarded local files for downloads and optional Bible editions.
 *
 * @package DailyScripture
 */

namespace Deckerweb\DailyScripture\Data;

defined( 'ABSPATH' ) || exit;
// Atomic local commits and locks require native streams.
// phpcs:disable WordPress.WP.AlternativeFunctions

/** Never resolves storage outside the plugin's fixed uploads subtree. */
final class LocalFiles {
	/** PHP protection prefix; these files are read as data, never included. */
	public const GUARD = "<?php exit; ?>\n";
	/**
	 * Resolve a safe directory; prepare it only for write operations.
	 *
	 * @param string $area Internal area.
	 * @param bool   $prepare Create directories/protection files only when true.
	 * @return string Empty when absent in read-only mode.
	 * @throws \RuntimeException For unsafe paths.
	 */
	public static function directory( string $area, bool $prepare = true ): string {
		if ( ! in_array( $area, array( 'downloads', 'bibles' ), true ) ) {
			throw new \RuntimeException( esc_html__( 'Invalid storage area.', 'daily-scripture' ) );
		}
		$path = realpath( WP_CONTENT_DIR );
		if ( false === $path ) {
			throw new \RuntimeException( esc_html__( 'Data storage is unavailable.', 'daily-scripture' ) );
		}
		$parts = array( 'uploads', 'daily-scripture' );
		if ( is_multisite() ) {
			$parts = array_merge( $parts, array( 'sites', (string) get_current_blog_id() ) );
		}
		$parts[] = $area;
		foreach ( $parts as $part ) {
			$path .= '/' . $part;
			if ( ! $prepare && ! file_exists( $path ) && ! is_link( $path ) ) {
				return '';
			}
			if ( is_link( $path ) || ( ! is_dir( $path ) && ( ! $prepare || ! wp_mkdir_p( $path ) ) ) || realpath( $path ) !== $path ) {
				throw new \RuntimeException( esc_html__( 'Data storage is unsafe or not writable.', 'daily-scripture' ) );
			}
			if ( $prepare && 'uploads' !== $part ) {
				self::protect( $path );
			}
		}

		return $path;
	}
	/**
	 * Protect only canonical directories within the fixed DS subtree.
	 * Existing host files are preserved, including custom deny rules.
	 *
	 * @param string $path Existing validated DS directory.
	 * @return void
	 * @throws \RuntimeException For unsafe paths, links or incomplete writes.
	 */
	public static function protect( string $path ): void {
		$content = realpath( WP_CONTENT_DIR );
		$root    = $content . '/uploads/daily-scripture';
		if ( false === $content || ( $path !== $root && ! str_starts_with( $path, $root . '/' ) ) || is_link( $path ) || realpath( $path ) !== $path ) {
			throw new \RuntimeException( esc_html__( 'Data storage is unsafe or not writable.', 'daily-scripture' ) );
		}
		$files = array(
			'index.php'  => '<?php exit;',
			'index.html' => '',
			'.htaccess'  => "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n",
			'web.config' => '<?xml version="1.0"?><configuration><system.webServer><security><authorization><remove users="*" roles="" verbs=""/><add accessType="Deny" users="*"/></authorization></security></system.webServer></configuration>',
		);
		foreach ( $files as $name => $text ) {
			$file = $path . '/' . $name;
			clearstatcache( true, $file );
			if ( is_link( $file ) || ( file_exists( $file ) && ! is_file( $file ) ) ) {
				throw new \RuntimeException( esc_html__( 'Unsafe protection file.', 'daily-scripture' ) );
			}
			if ( is_file( $file ) ) {
				continue;
			}
			$handle = fopen( $file, 'x' );
			if ( false === $handle ) {
				// A parallel first import may have exclusively created this file.
				clearstatcache( true, $file );
				if ( is_file( $file ) && ! is_link( $file ) ) {
					continue;
				}
				throw new \RuntimeException( esc_html__( 'Data storage could not be protected.', 'daily-scripture' ) );
			}
			try {
				$written = fwrite( $handle, $text );
				$flushed = fflush( $handle );
			} finally {
				fclose( $handle );
			}
			if ( strlen( $text ) !== $written || ! $flushed ) {
				wp_delete_file( $file );
				throw new \RuntimeException( esc_html__( 'Data storage could not be protected.', 'daily-scripture' ) );
			}
		}
	}

	/**
	 * Stage a bounded archive or XML payload using an exclusively created data file.
	 *
	 * @param string $kind Internal annual/bible staging identity.
	 * @param string $body Validated-size download bytes; never included or executed.
	 * @return string Temporary .bin path; caller removes it in finally.
	 * @throws \RuntimeException On unsafe identity or incomplete writes.
	 */
	public static function temporary( string $kind, string $body ): string {
		if ( ! in_array( $kind, array( 'annual', 'bible' ), true ) || strlen( $body ) > 16000000 ) {
			throw new \RuntimeException( esc_html__( 'Invalid storage area.', 'daily-scripture' ) );
		}
		$file   = self::directory( 'downloads' ) . '/.' . $kind . '-' . wp_generate_uuid4() . '.bin';
		$handle = fopen( $file, 'x' );
		if ( false === $handle ) {
			throw new \RuntimeException( esc_html__( 'Temporary storage failed.', 'daily-scripture' ) );
		}
		$complete = false;
		try {
			chmod( $file, 0600 );
			$complete = strlen( $body ) === fwrite( $handle, $body ) && fflush( $handle );
			if ( ! $complete ) {
				throw new \RuntimeException( esc_html__( 'Temporary storage failed.', 'daily-scripture' ) );
			}
			return $file;
		} finally {
			fclose( $handle );
			if ( ! $complete ) {
				wp_delete_file( $file );
			}
		}
	}

	/**
	 * Hold a local lock and reject symlink targets.
	 *
	 * @param string   $id Whitelisted edition ID.
	 * @param callable $operation Operation receiving target filename.
	 * @return mixed
	 * @throws \RuntimeException On unsafe or busy storage.
	 */
	public static function locked( string $id, callable $operation ) {
		if ( ! preg_match( '/^[a-z]+-\d{4}$/D', $id ) ) {
			throw new \RuntimeException( esc_html__( 'Invalid Bible edition.', 'daily-scripture' ) );
		}
		$base = self::directory( 'bibles' ) . '/' . $id;
		foreach ( array( $base . '.lock', $base . '.json.php' ) as $file ) {
			if ( is_link( $file ) || ( file_exists( $file ) && ! is_file( $file ) ) ) {
				throw new \RuntimeException( esc_html__( 'Unsafe data file.', 'daily-scripture' ) );
			}
		}
		$lock = fopen( $base . '.lock', 'c' );
		if ( false === $lock ) {
			throw new \RuntimeException( esc_html__( 'Data storage could not be locked.', 'daily-scripture' ) );
		}
		try {
			if ( ! flock( $lock, LOCK_EX | LOCK_NB ) ) {
				throw new \RuntimeException( esc_html__( 'Another operation is running. Please try again.', 'daily-scripture' ) );
			}
			return $operation( $base . '.json.php' );
		} finally {
			flock( $lock, LOCK_UN );
			fclose( $lock );
		}
	}
	/**
	 * Atomically write guarded JSON without damaging an existing installation.
	 *
	 * @param string $target Checked target path under lock.
	 * @param array  $record Data.
	 * @return void
	 * @throws \RuntimeException On write failure.
	 */
	public static function commit( string $target, array $record ): void {
		if ( dirname( $target ) !== self::directory( 'bibles' ) || ! preg_match( '/^[a-z]+-\\d{4}\\.json\\.php$/D', basename( $target ) ) || is_link( $target ) || ( file_exists( $target ) && ! is_file( $target ) ) ) {
			throw new \RuntimeException( esc_html__( 'Unsafe data file.', 'daily-scripture' ) );
		}
		$json = wp_json_encode( $record, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG );
		if ( false === $json || strlen( $json ) > 16000000 ) {
			throw new \RuntimeException( esc_html__( 'Bible data could not be encoded.', 'daily-scripture' ) );
		}
		$temp   = dirname( $target ) . '/.import-' . wp_generate_uuid4() . '.php';
		$handle = fopen( $temp, 'x' );
		if ( false === $handle ) {
			throw new \RuntimeException( esc_html__( 'Saving failed. Existing data has been preserved.', 'daily-scripture' ) );
		}
		try {
			$data    = self::GUARD . $json;
			$written = fwrite( $handle, $data );
			$flushed = fflush( $handle );
			fclose( $handle );
			$handle = null;
			if ( strlen( $data ) !== $written || ! $flushed || ! rename( $temp, $target ) ) {
				throw new \RuntimeException( esc_html__( 'Saving failed. Existing data has been preserved.', 'daily-scripture' ) );
			}
		} finally {
			if ( is_resource( $handle ) ) {
				fclose( $handle );
			}
			if ( is_file( $temp ) ) {
				wp_delete_file( $temp );
			}
		}
	}
}
