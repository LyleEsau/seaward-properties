<?php
/**
 * Title: Latest listings
 * Slug: seaward/listings-latest
 * Categories: query
 * Description: Newest six properties as glass cards.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"listings","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<div id="listings" class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'New on the market.', 'seaward' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"medium"} -->
			<p class="has-muted-color has-text-color has-medium-font-size"><?php esc_html_e( 'Homes and commercial property our agents have viewed this week.', 'seaward' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph -->
		<p><a href="/properties/"><?php esc_html_e( 'See all listings ›', 'seaward' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":10,"query":{"perPage":6,"postType":"sw_property","order":"desc","orderBy":"date","inherit":false},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"layout":{"type":"grid","minimumColumnWidth":"300px"}} -->
			<!-- wp:group {"className":"is-style-glass","style":{"spacing":{"padding":{"top":"10px","bottom":"var:preset|spacing|40","left":"10px","right":"10px"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
			<div class="wp-block-group is-style-glass" style="padding-top:10px;padding-right:10px;padding-bottom:var(--wp--preset--spacing--40);padding-left:10px">
				<!-- wp:image {"aspectRatio":"3/2","scale":"cover","className":"seaward-card-photo","style":{"border":{"radius":"22px"}},"metadata":{"bindings":{"url":{"source":"seaward/fields","args":{"key":"photo_url"}},"alt":{"source":"seaward/fields","args":{"key":"photo_alt"}}}}} -->
				<figure class="wp-block-image has-custom-border seaward-card-photo"><img alt="" style="border-radius:22px;aspect-ratio:3/2;object-fit:cover"/></figure>
				<!-- /wp:image -->

				<!-- wp:group {"style":{"spacing":{"padding":{"left":"var:preset|spacing|30","right":"var:preset|spacing|30","top":"var:preset|spacing|20"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
				<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
					<div class="wp-block-group">
						<!-- wp:paragraph {"fontSize":"large","style":{"typography":{"fontWeight":"600","letterSpacing":"-0.02em"}},"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"price"}}}}} -->
						<p class="has-large-font-size" style="font-weight:600;letter-spacing:-0.02em"></p>
						<!-- /wp:paragraph -->

						<!-- wp:paragraph {"textColor":"muted","fontSize":"small","metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"area"}}}}} -->
						<p class="has-muted-color has-text-color has-small-font-size"></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontSize":"1rem","fontWeight":"500","letterSpacing":"-0.01em","lineHeight":"1.35"}}} /-->

					<!-- wp:group {"className":"seaward-pills","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
					<div class="wp-block-group seaward-pills" style="margin-top:var(--wp--preset--spacing--20)">
						<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"beds"}}}}} -->
						<p></p>
						<!-- /wp:paragraph -->

						<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"baths"}}}}} -->
						<p></p>
						<!-- /wp:paragraph -->

						<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"floor_size"}}}}} -->
						<p></p>
						<!-- /wp:paragraph -->

						<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"specs"}}}}} -->
						<p></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
