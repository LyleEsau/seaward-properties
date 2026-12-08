<?php
/**
 * Title: All listings
 * Slug: seaward/listings-all
 * Inserter: no
 * Description: Heading and the full filterable listings, for the properties archive.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:heading {"level":1,"fontSize":"x-large"} -->
	<h1 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Property for sale and to let.', 'seaward' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted","fontSize":"medium"} -->
	<p class="has-muted-color has-text-color has-medium-font-size"><?php esc_html_e( 'Pick a type, one or more areas, and the essentials you can’t live without.', 'seaward' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:seaward/listings {"perPage":24,"titleLevel":2,"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} /-->
