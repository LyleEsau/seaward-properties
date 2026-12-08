<?php
/**
 * Title: Hero
 * Slug: seaward/hero
 * Categories: banner
 * Description: Front-page hero: the header pill, then the type switcher with its animated models.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"wide","className":"is-style-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group alignwide is-style-hero" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

	<!-- wp:seaward/type-switcher -->
	<!-- wp:paragraph {"className":"seaward-tag","fontSize":"x-small","style":{"typography":{"fontWeight":"500"}}} -->
	<p class="seaward-tag has-x-small-font-size" style="font-weight:500"><?php esc_html_e( 'Homes and commercial property across Cape Town', 'seaward' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading"><?php esc_html_e( 'Find a home you’ll love coming back to.', 'seaward' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"seaward-hero__lede","fontSize":"medium"} -->
	<p class="seaward-hero__lede has-medium-font-size"><?php esc_html_e( 'What are you looking for?', 'seaward' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- /wp:seaward/type-switcher -->
</div>
<!-- /wp:group -->
