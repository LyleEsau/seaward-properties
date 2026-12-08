<?php
/**
 * Title: Meet the team
 * Slug: seaward/team
 * Categories: team
 * Description: Agent cards from the Agents post type, with WhatsApp and call buttons.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"team","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<div id="team" class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Meet the team.', 'seaward' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"muted","fontSize":"medium"} -->
		<p class="has-muted-color has-text-color has-medium-font-size"><?php esc_html_e( 'Agents who live where they sell.', 'seaward' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":30,"query":{"perPage":4,"postType":"sw_agent","order":"asc","orderBy":"menu_order","inherit":false},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"220px"}} -->
			<!-- wp:group {"className":"is-style-glass","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
			<div class="wp-block-group is-style-glass">
				<!-- wp:post-featured-image {"width":"88px","height":"88px","className":"seaward-avatar","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} /-->

				<!-- wp:post-title {"level":3,"textAlign":"center","fontSize":"medium"} /-->

				<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small","metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"areas"}}}}} -->
				<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
				<div class="wp-block-buttons">
					<!-- wp:button {"metadata":{"bindings":{"url":{"source":"seaward/fields","args":{"key":"whatsapp_url"}}}}} -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">WhatsApp</a></div>
					<!-- /wp:button -->

					<!-- wp:button {"className":"is-style-pill","metadata":{"bindings":{"url":{"source":"seaward/fields","args":{"key":"phone_url"}}}}} -->
					<div class="wp-block-button is-style-pill"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Call', 'seaward' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
