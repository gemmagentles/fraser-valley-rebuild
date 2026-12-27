<?php
/**
 * Title: Share a memory
 * Slug: fvg/history-share
 * Categories: fvg-sections
 * Description: The end of the timeline: the crest, and a button to send the club old photos and stories.
 * Viewport Width: 1400
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","className":"fvg-share","style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sand","layout":{"type":"constrained"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"],"metadata":{"name":"Share a memory"}} -->
<section class="wp-block-group alignfull fvg-share has-sand-background-color has-background" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"fvg-share__crest","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full fvg-share__crest"><img src="<?php echo fvg_img( 'crest.webp' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-text-align-center">Were you part of it?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","lock":{"move":true,"remove":true}} -->
<p class="has-text-align-center">If you have a photo or a story from your time with the Valley, we would love to see it.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-buttons"><!-- wp:button {"lock":{"move":true,"remove":true}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:info@fraservalleygaels.com?subject=A%20memory%20for%20the%20history%20page">Share a memory</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
