<?php
/**
 * History page: the pieces of the collage, so they can move on their own as you scroll.
 *
 * The collage in the page is still one picture. It shows by itself to anyone who prefers less motion, and wherever scripts don't run.
 * Everyone else gets these pieces, laid out to match that picture exactly, and history-collage.js slides them into place.
 *
 * @package fvg
 */

defined( 'ABSPATH' ) || exit;

/**
 * Every piece, back to front. Positions are in the collage's own units: 1320 wide on desktop, 390 on phones.
 *
 * Each row is: picture (or a plain colour), left, top, width, height, then how far away it starts (across, down),
 * then when it moves (from, to), where 0 is the top of the page and 1 is the collage in the middle of the screen.
 * An extra "is-pop" makes a person rise up from behind the bottom edge of their piece, and "is-roll" and "is-grow" are for the ball and the crest.
 *
 * @return array
 */
function fvg_collage_pieces() {
	return array(
		'desktop' => array(
			array( 'dark', -168, 312, 1300, 264, 0, 0, 0.45, 0.7, 'is-fade' ),
			array( 'huddle', -168, 262, 414, 200, -520, 0, 0, 0.7 ),
			array( 'jerseys', -168, 470, 414, 214, -340, 60, 0.05, 0.8 ),
			array( 'lake', -468, 176, 292, 226, -760, 0, 0, 0.8 ),
			array( 'park', -468, 410, 292, 274, -560, 90, 0.05, 0.85 ),
			array( 'crowd', -700, 262, 224, 238, -900, 0, 0, 0.85 ),
			array( 'blue', -700, 508, 224, 176, -700, 120, 0.05, 0.9 ),
			array( 'blue', 254, 200, 226, 376, 0, 0, 0, 1 ),
			array( 'player-15', 214, 60, 300, 343, 0, 200, 0, 0.6, 'is-pop' ),
			array( 'goal-left', 254, 403, 226, 173, 0, 0, 0, 1 ),
			array( 'blue', 560, 92, 230, 230, 0, 200, 0.05, 0.75, 'is-round' ),
			array( 'goal-middle', 488, 262, 352, 314, 0, 160, 0, 0.6 ),
			array( 'team-cheering', 488, 176, 352, 400, 0, 260, 0, 0.65, 'is-pop' ),
			array( 'flags', 848, 176, 176, 142, 0, 240, 0.05, 0.7 ),
			array( 'huddle-blue', 848, 326, 176, 250, 0, 330, 0.1, 0.75 ),
			array( 'team-2014', 254, 584, 150, 100, -200, 240, 0.2, 0.85 ),
			array( 'player-3', 412, 514, 428, 226, 0, 260, 0.15, 0.8 ),
			array( 'blue', 848, 584, 176, 100, 160, 260, 0.2, 0.85 ),
			array( 'pitch', 1032, 262, 448, 314, 520, 0, 0, 0.55 ),
			array( 'dark', 1032, 330, 100, 246, 0, 0, 0.45, 0.7, 'is-fade' ),
			array( 'champions', 1488, 176, 292, 226, 760, 0, 0, 0.8 ),
			array( 'team-blue', 1488, 410, 292, 274, 560, 90, 0.05, 0.85 ),
			array( 'blue', 1788, 262, 240, 140, 900, 0, 0, 0.85 ),
			array( 'men-2019', 1788, 410, 240, 274, 700, 120, 0.05, 0.9 ),
			array( 'ball', 979.94, 59.94, 96.12, 96.12, 900, 60, 0.1, 0.9, 'is-roll' ),
			array( 'player-2', 1032, 122, 303, 454, 0, 454, 0.2, 0.8, 'is-pop' ),
			array( 'crest', 1040, 584, 140, 140, 0, 0, 0.6, 0.95, 'is-grow' ),
		),
		'phone'   => array(
			array( 'dark', -100, 184, 590, 132, 0, 0, 0.45, 0.7, 'is-fade' ),
			array( 'dark', -100, 322, 590, 140, 0, 0, 0.45, 0.7, 'is-fade' ),
			array( 'blue', -100, 112, 290, 204, -200, 0, 0, 0.55 ),
			array( 'player-15', -46, 4, 240, 312, 0, 170, 0, 0.6, 'is-pop' ),
			array( 'blue', 222, 40, 136, 136, 0, 140, 0.1, 0.75, 'is-round' ),
			array( 'goal', 196, 180, 294, 136, 240, 0, 0, 0.55 ),
			array( 'team-cheering', 196, 86, 294, 230, 0, 200, 0.05, 0.65, 'is-pop' ),
			array( 'huddle-blue', -100, 322, 226, 140, -240, 0, 0.1, 0.75 ),
			array( 'huddle', 132, 322, 150, 140, 0, 160, 0.1, 0.75 ),
			array( 'pitch', 288, 322, 202, 140, 220, 0, 0.1, 0.75 ),
			array( 'blue', 380, 468, 110, 132, 160, 0, 0.2, 0.85 ),
			array( 'player-3', -100, 468, 348, 132, -300, 0, 0.2, 0.85 ),
			array( 'player-2', 226, 318, 174, 240, 0, 250, 0.2, 0.85, 'is-pop' ),
			array( 'crest', 264, 494, 104, 104, 0, 0, 0.6, 0.95, 'is-grow' ),
		),
	);
}

add_filter(
	'render_block_core/image',
	function ( $html ) {
		if ( ! str_contains( $html, 'history-collage-desktop.webp' ) ) {
			return $html;
		}
		// The one picture isn't downloaded when the pieces are going to show. The empty image keeps its description for screen readers.
		$html = str_replace( '<picture>', '<picture><source media="(prefers-reduced-motion: no-preference) and (scripting: enabled)" srcset="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==">', $html );

		$out = '';
		foreach ( fvg_collage_pieces() as $screen => $pieces ) {
			$out .= '<div class="fvg-collage__pieces is-' . $screen . '" aria-hidden="true">';
			foreach ( $pieces as $p ) {
				$plain = in_array( $p[0], array( 'blue', 'dark' ), true );
				$out  .= sprintf(
					'<div class="fvg-piece%1$s%2$s" style="--x:%3$s;--y:%4$s;--w:%5$s;--h:%6$s;--dx:%7$s;--dy:%8$s;--from:%9$s;--to:%10$s">%11$s</div>',
					$plain ? ' is-' . $p[0] : '',
					isset( $p[9] ) ? ' ' . $p[9] : '',
					$p[1],
					$p[2],
					$p[3],
					$p[4],
					$p[5],
					$p[6],
					$p[7],
					$p[8],
					$plain ? '' : '<img src="' . fvg_img( "collage/$screen-{$p[0]}.webp" ) . '" alt="" loading="lazy" decoding="async">'
				);
			}
			$out .= '</div>';
		}
		return str_replace( '</figure>', $out . '</figure>', $html );
	},
	20
);

// Load the scroll script only when the collage is really on the page. A hidden collage comes out empty here.
add_filter(
	'render_block_core/group',
	function ( $html ) {
		if ( str_contains( $html, 'fvg-collage__pieces' ) ) {
			wp_enqueue_script( 'fvg-history-collage' );
		}
		return $html;
	},
	20
);
