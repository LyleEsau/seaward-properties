<?php
/**
 * Title: Neighbourhoods
 * Slug: seaward/neighbourhoods
 * Categories: query
 * Description: Neighbourhood map with a detail panel and "A day in…" cards.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"areas","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<div id="areas" class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Explore by neighbourhood.', 'seaward' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"muted","fontSize":"medium"} -->
		<p class="has-muted-color has-text-color has-medium-font-size"><?php esc_html_e( 'Tap a pin to see what living there is like.', 'seaward' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:seaward/neighbourhood-map {"align":"wide"} /-->
</div>
<!-- /wp:group -->
