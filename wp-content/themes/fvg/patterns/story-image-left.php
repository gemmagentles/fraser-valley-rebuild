<?php
/**
 * Title: Photo and text row
 * Slug: fvg/story-image-left
 * Categories: fvg-sections
 * Description: One row: photo on the left, eyebrow, heading and text on the right.
 * Viewport Width: 1400
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","className":"fvg-reveal","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"},"lock":{"move":true,"remove":true},"allowedBlocks":[],"metadata":{"name":"Photo and text row"}} -->
<section class="wp-block-group alignfull fvg-reveal" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns {"align":"wide","className":"fvg-story","lock":{"move":true,"remove":true},"templateLock":"all"} -->
<div class="wp-block-columns alignwide fvg-story"><!-- wp:column {"className":"fvg-story__media","verticalAlignment":"center","templateLock":"all"} -->
<div class="wp-block-column is-vertically-aligned-center fvg-story__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full"><img src="<?php echo fvg_img( 'womens-team-san-diego.webp' ); ?>" alt="The Fraser Valley Gaels women’s team celebrating a win in San Diego"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","templateLock":"all"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Fraser Valley</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">About the club</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>Both women’s and men’s teams typically train March to August. Vancouver GAA arrange a spring and a summer league, where there are multiple matches against the other Vancouver clubs. Training is typically based in Kitsilano, and matches usually in Burnaby Lakes.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
