<?php
/**
 * Title: Neighbourhoods
 * Slug: seaward/neighbourhoods
 * Categories: query
 * Description: Neighbourhood cards with photo, drive time and a short blurb.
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
		<p class="has-muted-color has-text-color has-medium-font-size"><?php esc_html_e( 'What living there is like, from the agents who work each area.', 'seaward' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":20,"query":{"perPage":4,"postType":"sw_neighbourhood","order":"asc","orderBy":"title","inherit":false},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"220px"}} -->
			<!-- wp:group {"className":"is-style-glass","style":{"spacing":{"padding":{"top":"8px","bottom":"var:preset|spacing|30","left":"8px","right":"8px"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
			<div class="wp-block-group is-style-glass" style="padding-top:8px;padding-right:8px;padding-bottom:var(--wp--preset--spacing--30);padding-left:8px">
				<!-- wp:image {"aspectRatio":"4/3","scale":"cover","style":{"border":{"radius":"20px"}},"metadata":{"bindings":{"url":{"source":"seaward/fields","args":{"key":"photo_url"}},"alt":{"source":"seaward/fields","args":{"key":"photo_alt"}}}}} -->
				<figure class="wp-block-image has-custom-border"><img alt="" style="border-radius:20px;aspect-ratio:4/3;object-fit:cover"/></figure>
				<!-- /wp:image -->

				<!-- wp:group {"style":{"spacing":{"padding":{"left":"var:preset|spacing|20","right":"var:preset|spacing|20"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group" style="padding-right:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)">
					<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

					<!-- wp:paragraph {"textColor":"muted","fontSize":"x-small","style":{"typography":{"fontWeight":"600"}},"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"drive_time"}}}}} -->
					<p class="has-muted-color has-text-color has-x-small-font-size" style="font-weight:600"></p>
					<!-- /wp:paragraph -->

					<!-- wp:post-excerpt {"fontSize":"small","excerptLength":20} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
