<?php
/**
 * Title: Valuation call to action
 * Slug: seaward/valuation-cta
 * Categories: call-to-action
 * Description: Dark feature panel inviting owners to request a valuation.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"valuation","align":"wide","className":"is-style-feature","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"grid","minimumColumnWidth":"300px"}} -->
<div id="valuation" class="wp-block-group alignwide is-style-feature" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"style":{"color":{"text":"#F5F5F7"}}} -->
		<h2 class="wp-block-heading has-text-color" style="color:#F5F5F7"><?php esc_html_e( 'Thinking of selling?', 'seaward' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"medium"} -->
		<p class="has-medium-font-size"><?php esc_html_e( 'Get a free, no-obligation valuation from an agent who works your area. We reply within one working day.', 'seaward' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
	<div class="wp-block-group">
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"width":100} -->
			<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="mailto:valuations@seaward.test"><?php esc_html_e( 'Request my valuation', 'seaward' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		<!-- wp:paragraph {"fontSize":"x-small"} -->
		<p class="has-x-small-font-size"><?php esc_html_e( 'Or call the office on +27 21 000 0100, weekdays 08:00 to 17:00.', 'seaward' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
