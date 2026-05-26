<?php
/**
 * Build a plugin zip from composer.extra.plugin-release.files.
 *
 * @package Mwf_Blocks
 * @author  Mid-West Family Madison <digital@midwestfamilymadison.com>
 * @license GPL-2.0-or-later https://www.gnu.org/licenses/gpl-2.0.html
 * @link    https://www.midwestfamilymadison.com
 */

$root_dir      = dirname( __DIR__ );
$composer_file = $root_dir . '/composer.json';
$composer_json = json_decode( file_get_contents( $composer_file ), true );

if ( ! is_array( $composer_json ) ) {
	fwrite( STDERR, "Unable to read composer.json.\n" );
	exit( 1 );
}

$files = $composer_json['extra']['plugin-release']['files'] ?? [];

if ( ! is_array( $files ) || [] === $files ) {
	fwrite( STDERR, "No files configured in composer.extra.plugin-release.files.\n" );
	exit( 1 );
}

$package_name  = $composer_json['name'] ?? basename( $root_dir );
$package_parts = explode( '/', $package_name );
$plugin_slug   = preg_replace( '/[^a-z0-9._-]/i', '-', end( $package_parts ) ?: $package_name );
$zip_path      = $root_dir . '/' . $plugin_slug . '.zip';
$staging_root  = sys_get_temp_dir() . '/' . $plugin_slug . '-zip';
$staging_dir   = $staging_root . '/' . $plugin_slug;

if ( file_exists( $staging_root ) ) {
	remove_path( $staging_root );
}

mkdir( $staging_dir, 0777, true );

foreach ( $files as $relative_path ) {
	if ( ! is_string( $relative_path ) || '' === trim( $relative_path ) ) {
		continue;
	}

	$source = $root_dir . '/' . $relative_path;

	if ( ! file_exists( $source ) ) {
		continue;
	}

	$destination = $staging_dir . '/' . $relative_path;

	if ( is_dir( $source ) ) {
		copy_directory( $source, $destination );
		continue;
	}

	mkdir( dirname( $destination ), 0777, true );
	copy( $source, $destination );
}

if ( file_exists( $zip_path ) ) {
	unlink( $zip_path );
}

$zip = new ZipArchive();

if ( true !== $zip->open( $zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
	fwrite( STDERR, "Unable to create {$zip_path}.\n" );
	exit( 1 );
}

add_directory_to_zip( $zip, $staging_dir, $plugin_slug );
$zip->close();
remove_path( $staging_root );

echo "Created {$plugin_slug}.zip\n";

/**
 * Copy a directory recursively.
 *
 * @param string $source      Source directory.
 * @param string $destination Destination directory.
 *
 * @return void
 */
function copy_directory( string $source, string $destination ): void {
	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $source, FilesystemIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::SELF_FIRST
	);

	mkdir( $destination, 0777, true );

	foreach ( $iterator as $item ) {
		$target = $destination . '/' . $iterator->getSubPathName();

		if ( $item->isDir() ) {
			mkdir( $target, 0777, true );
			continue;
		}

		copy( $item->getPathname(), $target );
	}
}

/**
 * Add a directory recursively to a zip archive.
 *
 * @param ZipArchive $zip       Zip archive.
 * @param string     $directory Directory to add.
 * @param string     $base_name Base directory name inside the zip.
 *
 * @return void
 */
function add_directory_to_zip( ZipArchive $zip, string $directory, string $base_name ): void {
	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $directory, FilesystemIterator::SKIP_DOTS )
	);

	foreach ( $iterator as $file ) {
		$local_name = $base_name . '/' . $iterator->getSubPathName();
		$zip->addFile( $file->getPathname(), $local_name );
	}
}

/**
 * Remove a file or directory recursively.
 *
 * @param string $path Path to remove.
 *
 * @return void
 */
function remove_path( string $path ): void {
	if ( is_file( $path ) || is_link( $path ) ) {
		unlink( $path );
		return;
	}

	if ( ! is_dir( $path ) ) {
		return;
	}

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $path, FilesystemIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::CHILD_FIRST
	);

	foreach ( $iterator as $item ) {
		$item->isDir() ? rmdir( $item->getPathname() ) : unlink( $item->getPathname() );
	}

	rmdir( $path );
}
