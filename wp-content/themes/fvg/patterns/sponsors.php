<?php
/**
 * Title: Our sponsors
 * Slug: fvg/sponsors
 * Categories: fvg-sections
 * Description: Sponsor logos on white tiles, plus an open spot that invites new sponsors.
 * Viewport Width: 1400
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","className":"fvg-reveal","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sand","layout":{"type":"constrained"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"],"metadata":{"name":"Our sponsors"}} -->
<section class="wp-block-group alignfull fvg-reveal has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-text-align-center">Our sponsors</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","lock":{"move":true,"remove":true}} -->
<p class="has-text-align-center">We would like to thank all our sponsors for helping us continue the great work we do in Fraser Valley.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"fvg-logos","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"},"lock":{"move":true,"remove":true},"templateLock":"all"} -->
<div class="wp-block-group alignwide fvg-logos"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"is-style-logo-tile","href":"https://constructionlaboursolutions.com/","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full is-style-logo-tile"><a href="https://constructionlaboursolutions.com/"><img src="<?php echo fvg_img( 'sponsor-cls.webp' ); ?>" alt="Construction Labour Solutions"/></a></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"is-style-logo-tile","href":"https://www.dublincalling.com/vancouver/home","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full is-style-logo-tile"><a href="https://www.dublincalling.com/vancouver/home"><img src="<?php echo fvg_img( 'sponsor-dublin-calling.webp' ); ?>" alt="Dublin Calling Vancouver"/></a></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"fvg-logo-spot","lock":{"move":true,"remove":true}} -->
<p class="fvg-logo-spot"><a href="mailto:info@fraservalleygaels.com?subject=Sponsorship">This could be <strong>you</strong> <em>Become a sponsor</em></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-buttons"><!-- wp:button {"lock":{"move":true,"remove":true}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:info@fraservalleygaels.com?subject=Sponsorship">Become a sponsor</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
