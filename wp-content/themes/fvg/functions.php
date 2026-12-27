<?php
/**
 * Fraser Valley Gaels block theme.
 *
 * Keeps the front end lean: one small stylesheet, no jQuery, no slider
 * libraries, no external fonts. The small scripts for the history slider and
 * the questions only load on pages that use them. Everything else lives in theme.json, templates and patterns.
 *
 * @package fvg
 */

defined( 'ABSPATH' ) || exit;

define( 'FVG_VERSION', '0.1.0' );

/**
 * Theme supports.
 */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/theme.css' );
		add_theme_support( 'responsive-embeds' );
		// Block themes already get title-tag, html5 and automatic feed links.
		remove_theme_support( 'core-block-patterns' );
	}
);

/**
 * Front-end styles: one file, loaded after global styles.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'fvg-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), FVG_VERSION );
		wp_register_script(
			'fvg-slider',
			get_theme_file_uri( 'assets/js/slider.js' ),
			array(),
			FVG_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_register_script(
			'fvg-faqs',
			get_theme_file_uri( 'assets/js/faqs.js' ),
			array(),
			FVG_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

/**
 * Rule: no orphan words. The last two words of every heading, paragraph and list item
 * stay together, so a line never ends with one word on its own, at any screen size.
 * Very long pairs are left alone, so they can still wrap on small phones.
 */
function fvg_no_orphans( $html ) {
	return preg_replace_callback(
		'~(?<=[\s>])([^\s<>]+)\s+([^\s<>]+)(?=(?:\s*</[a-z0-9]+>)+\s*$)~iu',
		function ( $m ) {
			$pair = html_entity_decode( $m[1] . ' ' . $m[2], ENT_QUOTES, 'UTF-8' );
			return mb_strlen( $pair ) > 24 ? $m[0] : $m[1] . '&nbsp;' . $m[2];
		},
		$html
	) ?? $html;
}
foreach ( array( 'heading', 'paragraph', 'list-item', 'post-title' ) as $fvg_block ) {
	add_filter( "render_block_core/$fvg_block", 'fvg_no_orphans', 20 );
}
unset( $fvg_block );

/**
 * Social links set to open in a new tab say so to screen readers.
 */
add_filter(
	'render_block_core/social-link',
	function ( $html ) {
		return str_contains( $html, 'target="_blank"' )
			? str_replace( '</a>', '<span class="screen-reader-text"> (opens in a new tab)</span></a>', $html )
			: $html;
	}
);

/**
 * Load the slider and questions scripts only on pages that use them.
 */
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		if ( isset( $block['attrs']['className'] ) && str_contains( $block['attrs']['className'], 'fvg-slider' ) ) {
			wp_enqueue_script( 'fvg-slider' );
		}
		if ( isset( $block['attrs']['className'] ) && str_contains( $block['attrs']['className'], 'fvg-faqs' ) ) {
			wp_enqueue_script( 'fvg-faqs' );
		}
		return $html;
	},
	10,
	2
);

/**
 * Preload the heading font so the first screen doesn't reflow.
 */
add_action(
	'wp_head',
	function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/roboto-condensed-bold.woff' ) )
		);
	},
	1
);

/**
 * Favicon and app icon when the site has no Site Icon set.
 */
add_action(
	'wp_head',
	function () {
		if ( has_site_icon() ) {
			return;
		}
		printf( '<link rel="icon" href="%s" type="image/png">' . "\n", esc_url( get_theme_file_uri( 'assets/images/crest.png' ) ) );
	}
);

/**
 * Pattern categories so volunteers find club sections first.
 */
add_action(
	'init',
	function () {
		register_block_pattern_category( 'fvg-sections', array( 'label' => __( 'Fraser Valley sections', 'fvg' ) ) );
		register_block_pattern_category( 'fvg-pages', array( 'label' => __( 'Fraser Valley pages', 'fvg' ) ) );

		register_block_style(
			'core/group',
			array(
				'name'  => 'reveal',
				'label' => __( 'Fade in on scroll', 'fvg' ),
			)
		);
		register_block_style(
			'core/image',
			array(
				'name'  => 'logo-tile',
				'label' => __( 'Sponsor logo tile', 'fvg' ),
			)
		);
	}
);

/**
 * Theme image URL helper for patterns.
 *
 * @param string $file File name in assets/images.
 * @return string
 */
function fvg_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Show the club crest when no Site Logo has been chosen yet.
 */
add_filter(
	'render_block_core/site-logo',
	function ( $html, $block ) {
		if ( '' !== trim( $html ) ) {
			return $html;
		}
		$width = isset( $block['attrs']['width'] ) ? (int) $block['attrs']['width'] : 150;
		return sprintf(
			'<div class="wp-block-site-logo"><a href="%1$s" class="custom-logo-link" rel="home"><img src="%2$s" width="%3$d" height="%4$d" alt="%5$s" class="custom-logo" decoding="async"></a></div>',
			esc_url( home_url( '/' ) ),
			fvg_img( 'crest.webp' ),
			$width,
			(int) round( $width * 468 / 440 ),
			esc_attr__( 'Fraser Valley Gaels home', 'fvg' )
		);
	},
	10,
	2
);

/**
 * Keep the copyright year current without anyone editing the footer.
 */
add_filter(
	'render_block_core/paragraph',
	function ( $html ) {
		return str_contains( $html, '{year}' ) ? str_replace( '{year}', esc_html( wp_date( 'Y' ) ), $html ) : $html;
	}
);
