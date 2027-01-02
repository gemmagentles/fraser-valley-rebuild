<?php
/**
 * Title: History intro
 * Slug: fvg/history-intro
 * Categories: fvg-sections
 * Description: Page heading, thank-you text and a photo collage with a big word across it, for the history page.
 * Viewport Width: 1400
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","className":"fvg-history-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"sand","layout":{"type":"constrained"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"],"metadata":{"name":"History intro"}} -->
<section class="wp-block-group alignfull fvg-history-top has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":1,"textAlign":"center","lock":{"move":true,"remove":true}} -->
<h1 class="wp-block-heading has-text-align-center">The people of the Valley</h1>
<!-- /wp:heading -->

<!-- wp:separator {"className":"fvg-divider","lock":{"move":true,"remove":true}} -->
<hr class="wp-block-separator has-alpha-channel-opacity fvg-divider"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"align":"center","lock":{"move":true,"remove":true}} -->
<p class="has-text-align-center">Thank you to all the past and present members of Fraser Valley. You made this club what it is, and every year it continues to grow. As a player-run club, everyone volunteers their time to make it possible for us all to have this community. Helping promote Gaelic football around Vancouver keeps the sport alive. Look back at the progress we have made over the years below.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"History collage","blockVisibility":false},"align":"wide","className":"fvg-collage","layout":{"type":"default"},"lock":{"move":true,"remove":true},"templateLock":"all"} -->
<div class="wp-block-group alignwide fvg-collage"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"fvg-collage__art","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full fvg-collage__art"><img src="<?php echo fvg_img( 'history-collage-desktop.webp' ); ?>" alt="Black and white collage of Fraser Valley Gaels players: women’s and men’s players smiling, a team cheering, a huddle, the 2014 team, and a player with a football"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"fvg-collage__word","lock":{"move":true,"remove":true}} -->
<p class="fvg-collage__word">History</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-collage__year is-first","lock":{"move":true,"remove":true}} -->
<p class="fvg-collage__year is-first"><strong>2014</strong> Men’s team founded</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-collage__year is-second","lock":{"move":true,"remove":true}} -->
<p class="fvg-collage__year is-second"><strong>2017</strong> Women’s team founded</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
