<?php
/**
 * Title: Club story rows
 * Slug: fvg/stories
 * Categories: fvg-sections
 * Description: Four alternating rows of photo and text. The first lists the club’s latest wins, and the last has a button.
 * Viewport Width: 1400
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","className":"fvg-reveal","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"},"lock":{"move":true,"remove":true},"allowedBlocks":[],"metadata":{"name":"Club story rows"}} -->
<section class="wp-block-group alignfull fvg-reveal" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","className":"fvg-story fvg-story--wins","lock":{"move":true,"remove":true},"templateLock":"all"} -->
<div class="wp-block-columns alignwide fvg-story fvg-story--wins"><!-- wp:column {"verticalAlignment":"center","templateLock":"all"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Our latest wins</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"blue","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-blue-color has-text-color">Six titles in three years</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"fvg-wins","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list fvg-wins"><!-- wp:list-item {"className":"award-vancouver-championship"} -->
<li class="award-vancouver-championship"><strong>Vancouver Champions</strong> <em>4 titles</em><br>Women’s Junior 2026<br>Men’s Senior 2025<br>Men’s Intermediate and Junior 2024</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"award-canadian-championship"} -->
<li class="award-canadian-championship"><strong>Canadian Champions</strong><br>Women’s Junior 2024</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"award-west-coast-sevens"} -->
<li class="award-west-coast-sevens"><strong>West Coast Sevens Champions</strong><br>Women’s Junior 2024</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"fvg-story__media","verticalAlignment":"center","templateLock":"all"} -->
<div class="wp-block-column is-vertically-aligned-center fvg-story__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full"><img src="<?php echo fvg_img( 'team-trophies-flipped.webp' ); ?>" alt="Two Fraser Valley Gaels players holding championship trophies"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"fvg-story","lock":{"move":true,"remove":true},"templateLock":"all"} -->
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
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"fvg-story","lock":{"move":true,"remove":true},"templateLock":"all"} -->
<div class="wp-block-columns alignwide fvg-story"><!-- wp:column {"verticalAlignment":"center","templateLock":"all"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Family and community</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Football and social</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>We have players from all over the world. Our social events are second to none, and you can always rely on the team to help you out when you need. Some of our players have found a home away from home here.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"fvg-story__media","verticalAlignment":"center","templateLock":"all"} -->
<div class="wp-block-column is-vertically-aligned-center fvg-story__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full"><img src="<?php echo fvg_img( 'mens-team-huddle.webp' ); ?>" alt="The Fraser Valley Gaels men’s team in a huddle on the pitch"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"fvg-story","lock":{"move":true,"remove":true},"templateLock":"all"} -->
<div class="wp-block-columns alignwide fvg-story"><!-- wp:column {"className":"fvg-story__media","verticalAlignment":"center","templateLock":"all"} -->
<div class="wp-block-column is-vertically-aligned-center fvg-story__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full"><img src="<?php echo fvg_img( 'jerseys.webp' ); ?>" alt="Fraser Valley Gaels jerseys laid out on the grass beside a football"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","templateLock":"all"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Women’s and men’s</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Recruiting new players</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>Whether you have years of experience and want to keep developing your football skills, or no experience and just want to try something new, the Valley is the team for you. We are more than a football team, we are a community. Please reach out to us to see if we are currently accepting new members.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-buttons"><!-- wp:button {"lock":{"move":true,"remove":true}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Join the team</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
