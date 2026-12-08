<?php
/**
 * Title: Property details
 * Slug: seaward/property-details
 * Inserter: no
 * Description: Body of a single property: photo, price, facts, description and agent.
 *
 * The gallery, bond calculator, viewing booking and compare blocks replace or join
 * these sections in later milestones.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Key facts rows: label => bindings key.
 */
$seaward_facts = array(
	__( 'Rates and taxes', 'seaward' ) => 'rates_taxes',
	__( 'Levies', 'seaward' )          => 'levies',
	__( 'Reference', 'seaward' )       => 'reference',
);
?>
<!-- wp:image {"align":"wide","aspectRatio":"16/9","scale":"cover","className":"seaward-hero-photo","style":{"border":{"radius":"32px"}},"metadata":{"bindings":{"url":{"source":"seaward/fields","args":{"key":"photo_url"}},"alt":{"source":"seaward/fields","args":{"key":"photo_alt"}}}}} -->
<figure class="wp-block-image alignwide has-custom-border seaward-hero-photo"><img alt="" style="border-radius:32px;aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)">
	<!-- wp:column {"width":"64%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-column" style="flex-basis:64%">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small","style":{"typography":{"fontWeight":"500"}},"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"summary"}}}}} -->
			<p class="has-muted-color has-text-color has-small-font-size" style="font-weight:500"></p>
			<!-- /wp:paragraph -->

			<!-- wp:post-title {"level":1,"fontSize":"x-large"} /-->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(1.75rem, 4vw, 2.25rem)","fontWeight":"700","letterSpacing":"-0.03em"}},"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"price"}}}}} -->
			<p style="font-size:clamp(1.75rem, 4vw, 2.25rem);font-weight:700;letter-spacing:-0.03em"></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"seaward-pills","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group seaward-pills">
			<?php foreach ( array( 'beds', 'baths', 'garages', 'floor_size', 'erf_size', 'specs' ) as $seaward_key ) : ?>
			<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"<?php echo esc_attr( $seaward_key ); ?>"}}}}} -->
			<p></p>
			<!-- /wp:paragraph -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-glass","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","justifyContent":"left","contentSize":"100%"}} -->
		<div class="wp-block-group is-style-glass">
			<!-- wp:heading {"fontSize":"large"} -->
			<h2 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'About this property', 'seaward' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:post-content {"layout":{"type":"default"}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-glass","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
		<div class="wp-block-group is-style-glass">
			<!-- wp:heading {"fontSize":"large"} -->
			<h2 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Key facts', 'seaward' ); ?></h2>
			<!-- /wp:heading -->

			<?php foreach ( $seaward_facts as $seaward_label => $seaward_key ) : ?>
			<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|hair","width":"1px"}},"spacing":{"padding":{"bottom":"var:preset|spacing|30"}}},"fontSize":"small","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group has-small-font-size" style="border-bottom-color:var(--wp--preset--color--hair);border-bottom-width:1px;padding-bottom:var(--wp--preset--spacing--30)">
				<!-- wp:paragraph {"textColor":"muted"} -->
				<p class="has-muted-color has-text-color"><?php echo esc_html( $seaward_label ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"<?php echo esc_attr( $seaward_key ); ?>"}}}}} -->
				<p style="font-weight:600"></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"36%"} -->
	<div class="wp-block-column" style="flex-basis:36%">
		<!-- wp:group {"tagName":"aside","className":"is-style-glass","style":{"spacing":{"blockGap":"var:preset|spacing|30"},"position":{"type":"sticky","top":"1rem"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
		<aside class="wp-block-group is-style-glass">
			<!-- wp:paragraph {"textColor":"muted","fontSize":"x-small","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="has-muted-color has-text-color has-x-small-font-size" style="font-weight:600"><?php esc_html_e( 'Your agent', 'seaward' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"fontSize":"large","metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"agent_name"}}}}} -->
			<h2 class="wp-block-heading has-large-font-size"></h2>
			<!-- /wp:heading -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"style":{"color":{"background":"#1B7F3B"}},"metadata":{"bindings":{"url":{"source":"seaward/fields","args":{"key":"whatsapp_url"}}}}} -->
				<div class="wp-block-button"><a class="wp-block-button__link has-background wp-element-button" style="background-color:#1B7F3B">WhatsApp</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-pill","metadata":{"bindings":{"url":{"source":"seaward/fields","args":{"key":"phone_url"}}}}} -->
				<div class="wp-block-button is-style-pill"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Call', 'seaward' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</aside>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
