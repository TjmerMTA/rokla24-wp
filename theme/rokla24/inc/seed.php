<?php
/**
 * First run: site name once (the demo content itself — inc/catalog-seed.php, inc/category-seed.php, inc/seed-0812.php).
 * Runs only while the option "rk_seeded" is absent; deleting the content later does not bring it back.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	if ( get_option( 'rk_seeded' ) ) {
		return;
	}
	update_option( 'rk_seeded', RK_VER, false );
	rk_seed();
}, 20 );

/** Copy a theme picture into the Media Library, return attachment id. */
function rk_seed_image( $file, $title ) {
	static $cache = array();
	if ( isset( $cache[ $file ] ) ) {
		return $cache[ $file ];
	}
	$path = RK_DIR . '/assets/img/' . $file;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$up = wp_upload_bits( $file, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $up['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$up['file']
	);
	if ( $id && ! is_wp_error( $id ) ) {
		$size = @getimagesize( $up['file'] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		wp_update_attachment_metadata(
			$id,
			array(
				'width'  => $size ? $size[0] : 0,
				'height' => $size ? $size[1] : 0,
				'file'   => _wp_relative_upload_path( $up['file'] ),
				'sizes'  => array(),
			)
		);
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
	}
	$cache[ $file ] = (int) $id;
	return $cache[ $file ];
}

function rk_seed() {
	// «Новинки» (catalog products) and the reviews are seeded by inc/seed-0812.php.
	if ( in_array( get_option( 'blogname' ), array( 'My WordPress Website', 'WordPress', '' ), true ) ) {
		update_option( 'blogname', 'ROKLA24' );
		update_option( 'blogdescription', 'Складська техніка та рішення для складу' );
	}
}
