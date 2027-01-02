<?php
/**
 * Fraser Valley Gaels block theme.
 *
 * Keeps the front end lean: one small stylesheet, no jQuery, no slider
 * libraries, no external fonts. The small scripts for the questions, the
 * competition titles and the 50/50 photos only load on pages that use them. Everything else lives in theme.json, templates and patterns.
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
		foreach ( array( 'faqs', 'titles', 'stories', 'menu', 'header' ) as $script ) {
			wp_register_script(
				"fvg-$script",
				get_theme_file_uri( "assets/js/$script.js" ),
				array(),
				FVG_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
		wp_enqueue_script( 'fvg-menu' ); // The phone menu and the header are on every page.
		wp_enqueue_script( 'fvg-header' );
		// In the head and not deferred, so words don't flash up before they arrive.
		wp_enqueue_script( 'fvg-arrive', get_theme_file_uri( 'assets/js/arrive.js' ), array(), FVG_VERSION, false );
		// In the head and not deferred, so the collage starts spread out from the first frame. history-collage.php loads it where the collage is.
		wp_register_script( 'fvg-history-collage', get_theme_file_uri( 'assets/js/history-collage.js' ), array(), FVG_VERSION, false );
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
 * Social, menu and button links set to open in a new tab say so to screen readers.
 */
function fvg_new_tab_note( $html ) {
	return str_contains( $html, 'target="_blank"' )
		? str_replace( '</a>', '<span class="screen-reader-text"> (opens in a new tab)</span></a>', $html )
		: $html;
}
add_filter( 'render_block_core/social-link', 'fvg_new_tab_note' );
add_filter( 'render_block_core/navigation-link', 'fvg_new_tab_note' );
add_filter( 'render_block_core/button', 'fvg_new_tab_note' );

/**
 * Mark the page you're on in the menus, for the line under its name and for screen readers.
 * WordPress only does this for links picked from its page list, and the menus use typed addresses.
 */
add_filter(
	'render_block_core/navigation-link',
	function ( $html, $block ) {
		global $wp;
		$url = $block['attrs']['url'] ?? '';
		if ( ! str_starts_with( $url, '/' ) || is_404() || trim( $url, '/' ) !== trim( $wp->request ?? '', '/' ) || is_search() ) {
			return $html;
		}
		$tag = new WP_HTML_Tag_Processor( $html );
		if ( $tag->next_tag( 'a' ) ) {
			$tag->set_attribute( 'aria-current', 'page' );
		}
		return $tag->get_updated_html();
	},
	10,
	2
);

/**
 * Load the questions and competition titles scripts only on pages that use them.
 */
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		if ( isset( $block['attrs']['className'] ) && str_contains( $block['attrs']['className'], 'fvg-faqs' ) ) {
			wp_enqueue_script( 'fvg-faqs' );
		}
		if ( isset( $block['attrs']['className'] ) && str_contains( $block['attrs']['className'], 'fvg-honours__strip' ) ) {
			wp_enqueue_script( 'fvg-titles' );
		}
		return $html;
	},
	10,
	2
);

/**
 * Load the photo slide-in script only on pages with 50/50 rows.
 */
add_filter(
	'render_block_core/columns',
	function ( $html, $block ) {
		if ( isset( $block['attrs']['className'] ) && str_contains( $block['attrs']['className'], 'fvg-story' ) ) {
			wp_enqueue_script( 'fvg-stories' );
		}
		return $html;
	},
	10,
	2
);

/**
 * Give the theme's history photos their real width and height. The browser then saves the
 * right space before each one loads, so the timeline doesn't jump, and WordPress can load
 * the photos further down only when they're needed.
 */
add_filter(
	'render_block_core/image',
	function ( $html ) {
		if ( ! preg_match( '~<img\b[^>]*\bsrc="[^"]*/assets/images/(history-[a-z0-9-]+\.webp)"~', $html, $m ) ) {
			return $html;
		}
		$size = wp_getimagesize( get_theme_file_path( 'assets/images/' . $m[1] ) );
		$tag  = new WP_HTML_Tag_Processor( $html );
		if ( $size && $tag->next_tag( 'img' ) && null === $tag->get_attribute( 'width' ) ) {
			$tag->set_attribute( 'width', (string) $size[0] );
			$tag->set_attribute( 'height', (string) $size[1] );
		}
		return $tag->get_updated_html();
	}
);

/**
 * Phones get their own, taller version of the history page's collage.
 * If someone swaps the collage for another picture, that picture shows everywhere.
 */
add_filter(
	'render_block_core/image',
	function ( $html ) {
		if ( ! str_contains( $html, 'history-collage-desktop.webp' ) ) {
			return $html;
		}
		$source = sprintf( '<source media="(max-width: 699px)" srcset="%s" width="1180" height="1200">', fvg_img( 'history-collage-phone.webp' ) );
		return preg_replace( '~<img\b[^>]*>~', '<picture>' . $source . '$0</picture>', $html, 1 ) ?? $html;
	}
);

require get_theme_file_path( 'inc/history-collage.php' );
require get_theme_file_path( 'inc/card-icons.php' );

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
 * Switch on the soft fade between pages; theme.css says how it looks. It's written into the
 * page itself because browsers skip the fade if they have to wait for a stylesheet to ask for it.
 */
add_action(
	'wp_head',
	function () {
		echo "<style>@media screen and (prefers-reduced-motion: no-preference) { @view-transition { navigation: auto; } }</style>\n";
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
