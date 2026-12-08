<?php
/**
 * Title: Page not found
 * Slug: seaward/not-found
 * Inserter: no
 * Description: Message and links for the 404 template.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-glass","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-glass">
	<!-- wp:heading {"level":1,"fontSize":"x-large"} -->
	<h1 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'This page has moved on.', 'seaward' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted","fontSize":"medium"} -->
	<p class="has-muted-color has-text-color has-medium-font-size"><?php esc_html_e( 'Like a good listing, it may already be sold. Try the latest properties instead.', 'seaward' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/properties/"><?php esc_html_e( 'See all listings', 'seaward' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-pill"} -->
		<div class="wp-block-button is-style-pill"><a class="wp-block-button__link wp-element-button" href="/"><?php esc_html_e( 'Back to home', 'seaward' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
