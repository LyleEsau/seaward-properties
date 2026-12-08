<?php
/**
 * Title: Hero
 * Slug: seaward/hero
 * Categories: banner
 * Description: Front-page hero with the header pill inside it.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"wide","className":"is-style-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group alignwide is-style-hero" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

	<!-- wp:group {"style":{"spacing":{"padding":{"left":"clamp(0px, 3vw, 28px)","right":"clamp(0px, 3vw, 28px)"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"600px","justifyContent":"left"}} -->
	<div class="wp-block-group" style="padding-right:clamp(0px, 3vw, 28px);padding-left:clamp(0px, 3vw, 28px)">
		<!-- wp:paragraph {"className":"seaward-tag","fontSize":"x-small","style":{"typography":{"fontWeight":"500"}}} -->
		<p class="seaward-tag has-x-small-font-size" style="font-weight:500"><?php esc_html_e( 'Homes and commercial property across Cape Town', 'seaward' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading"><?php esc_html_e( 'Find a home you’ll love coming back to.', 'seaward' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"seaward-hero__lede","fontSize":"medium"} -->
		<p class="seaward-hero__lede has-medium-font-size"><?php esc_html_e( 'Houses, apartments and commercial space from the Atlantic Seaboard to the Southern Suburbs, with agents who live where they sell.', 'seaward' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"backgroundColor":"field","textColor":"contrast"} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-field-background-color has-text-color has-background wp-element-button" href="/properties/"><?php esc_html_e( 'Browse listings', 'seaward' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#valuation"><?php esc_html_e( 'Get a free valuation', 'seaward' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
