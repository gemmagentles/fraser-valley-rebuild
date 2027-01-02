<?php
/**
 * Mission, Vision and Values cards: whatever icon is uploaded, it shows at a matching size.
 *
 * Each picture is measured once. Empty space around the drawing is hidden, then the drawing is sized by its area, so a
 * wide icon and a square one look equally big. Every icon sits in the same 80 x 60 space, so the cards always line up.
 * The uploaded file itself is never changed.
 *
 * @package fvg
 */

defined( 'ABSPATH' ) || exit;

// The space every icon sits in, in pixels. A square icon fills its height. Keep in step with .fvg-pillars in theme.css.
const FVG_ICON_MAX_WIDTH  = 80;
const FVG_ICON_MAX_HEIGHT = 60;

/**
 * The file on this site behind an image address. Only pictures in the uploads or theme folder count.
 *
 * @param string $url Image address.
 * @return string Path, or an empty string.
 */
function fvg_icon_path( $url ) {
	$url     = set_url_scheme( strtok( $url, '?#' ), 'http' );
	$uploads = wp_get_upload_dir();
	$folders = array(
		$uploads['baseurl']        => $uploads['basedir'],
		get_theme_file_uri( '/' )  => get_theme_file_path( '/' ),
	);
	foreach ( $folders as $base => $dir ) {
		$base = trailingslashit( set_url_scheme( $base, 'http' ) );
		if ( ! str_starts_with( $url, $base ) ) {
			continue;
		}
		$root = realpath( $dir );
		$path = realpath( trailingslashit( $dir ) . rawurldecode( substr( $url, strlen( $base ) ) ) );
		if ( $root && $path && is_file( $path ) && str_starts_with( $path, $root . DIRECTORY_SEPARATOR ) ) {
			return $path;
		}
	}
	return '';
}

/**
 * Find the drawing inside a picture.
 *
 * @param string $path Image file.
 * @return array Picture width and height, then the drawing's left, top, width and height, then whether it has a plain
 *               light background. Empty if the picture can't be read.
 */
function fvg_icon_measure( $path ) {
	$size = wp_getimagesize( $path );
	// Skip anything too big to open safely. WordPress already shrinks uploads to 2560px.
	if ( ! $size || ! $size[0] || ! $size[1] || $size[0] * $size[1] > 8000000 || ! function_exists( 'imagecreatefromstring' ) ) {
		return array();
	}
	$picture = @imagecreatefromstring( (string) file_get_contents( $path ) ); // phpcs:ignore
	if ( ! $picture ) {
		return array();
	}

	// A small copy is quick to check and accurate enough at this size.
	$scale = min( 1, 300 / max( $size[0], $size[1] ) );
	$w     = max( 1, (int) round( $size[0] * $scale ) );
	$h     = max( 1, (int) round( $size[1] * $scale ) );
	$copy  = imagecreatetruecolor( $w, $h );
	imagealphablending( $copy, false );
	imagefill( $copy, 0, 0, imagecolorallocatealpha( $copy, 0, 0, 0, 127 ) );
	imagecopyresampled( $copy, $picture, 0, 0, 0, 0, $w, $h, $size[0], $size[1] );

	// The four corners show what kind of background it has: see-through, plain and light, or something else.
	$clear = 0;
	$light = 0;
	foreach ( array( array( 0, 0 ), array( $w - 1, 0 ), array( 0, $h - 1 ), array( $w - 1, $h - 1 ) ) as $xy ) {
		$c = imagecolorsforindex( $copy, imagecolorat( $copy, $xy[0], $xy[1] ) );
		if ( $c['alpha'] > 114 ) {
			++$clear;
		} elseif ( $c['alpha'] < 13 && min( $c['red'], $c['green'], $c['blue'] ) > 235 ) {
			++$light;
		}
	}
	$on_light = 4 === $light;
	$whole    = array( $size[0], $size[1], 0, 0, $size[0], $size[1], $on_light );
	if ( ! $on_light && ! $clear ) {
		return $whole;
	}

	$left   = $w;
	$top    = $h;
	$right  = -1;
	$bottom = -1;
	for ( $y = 0; $y < $h; $y++ ) {
		for ( $x = 0; $x < $w; $x++ ) {
			$rgba = imagecolorat( $copy, $x, $y );
			$ink  = $on_light
				? min( ( $rgba >> 16 ) & 255, ( $rgba >> 8 ) & 255, $rgba & 255 ) < 215
				: ( ( $rgba >> 24 ) & 127 ) < 114;
			if ( $ink ) {
				$left   = min( $left, $x );
				$right  = max( $right, $x );
				$top    = min( $top, $y );
				$bottom = max( $bottom, $y );
			}
		}
	}
	if ( $right < 0 ) {
		return $whole;
	}
	$across = $size[0] / $w;
	$down   = $size[1] / $h;
	return array( $size[0], $size[1], $left * $across, $top * $down, ( $right - $left + 1 ) * $across, ( $bottom - $top + 1 ) * $down, $on_light );
}

/**
 * Measure a picture, or reuse the last measurement while the file is unchanged.
 *
 * @param string $path Image file.
 * @return array See fvg_icon_measure().
 */
function fvg_icon_drawing( $path ) {
	$key   = 'fvg_icon_' . md5( $path . '|' . filemtime( $path ) . '|' . filesize( $path ) );
	$found = get_transient( $key );
	if ( ! is_array( $found ) ) {
		$found = fvg_icon_measure( $path );
		set_transient( $key, $found, MONTH_IN_SECONDS );
	}
	return $found;
}

/**
 * Put one icon in a frame the size of its drawing.
 *
 * @param string $img The <img> tag.
 * @return string
 */
function fvg_icon_fit( $img ) {
	$tag = new WP_HTML_Tag_Processor( $img );
	if ( ! $tag->next_tag( 'img' ) ) {
		return $img;
	}
	$path = fvg_icon_path( (string) $tag->get_attribute( 'src' ) );
	$m    = $path ? fvg_icon_drawing( $path ) : array();
	if ( ! $m ) {
		return $img; // The stylesheet still keeps it inside the same space.
	}
	list( $full_w, $full_h, $x, $y, $w, $h, $on_light ) = $m;

	// Same area as a square that fills the height, unless that makes it too wide or too tall.
	$scale = min( FVG_ICON_MAX_HEIGHT / sqrt( $w * $h ), FVG_ICON_MAX_WIDTH / $w, FVG_ICON_MAX_HEIGHT / $h );
	$px    = fn( $n ) => round( $n * $scale, 2 ) . 'px';

	if ( null === $tag->get_attribute( 'width' ) || null === $tag->get_attribute( 'height' ) ) {
		$tag->set_attribute( 'width', (string) $full_w );
		$tag->set_attribute( 'height', (string) $full_h );
	}
	$tag->set_attribute( 'loading', 'lazy' ); // Without this, WordPress can take a big upload for the page's main picture and load it first.
	$tag->set_attribute( 'sizes', ceil( $full_w * $scale ) . 'px' );
	$tag->set_attribute( 'style', sprintf( 'left:%s;top:%s;width:%s;height:%s', $px( -$x ), $px( -$y ), $px( $full_w ), $px( $full_h ) ) );

	return sprintf(
		'<span class="fvg-icon%s" style="width:%s;height:%s">%s</span>',
		$on_light ? ' is-on-light' : '',
		$px( $w ),
		$px( $h ),
		$tag->get_updated_html()
	);
}

add_filter(
	'render_block_core/columns',
	function ( $html, $block ) {
		if ( ! str_contains( $block['attrs']['className'] ?? '', 'fvg-pillars' ) ) {
			return $html;
		}
		return preg_replace_callback( '~<img\b[^>]*>~i', fn( $m ) => fvg_icon_fit( $m[0] ), $html ) ?? $html;
	},
	10,
	2
);

/**
 * In the editor, a short tip shows under a card's icon while it's selected.
 */
add_action(
	'enqueue_block_editor_assets',
	function () {
		wp_enqueue_script(
			'fvg-card-icons-editor',
			get_theme_file_uri( 'assets/js/card-icons-editor.js' ),
			array( 'wp-block-editor', 'wp-compose', 'wp-data', 'wp-element', 'wp-hooks', 'wp-i18n' ),
			FVG_VERSION,
			true
		);
	}
);
