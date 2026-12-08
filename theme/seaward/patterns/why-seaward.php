<?php
/**
 * Title: Why Seaward
 * Slug: seaward/why-seaward
 * Categories: text
 * Description: Three reasons to list with Seaward, as glass cards.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

$seaward_reasons = array(
	array(
		'title' => __( 'Priced right', 'seaward' ),
		'text'  => __( 'Valuations backed by recent sales on your street.', 'seaward' ),
		'icon'  => 'M4 19V9M10 19V5M16 19v-7M22 19H2',
	),
	array(
		'title' => __( 'One agent, start to finish', 'seaward' ),
		'text'  => __( 'The person you meet is the person who sells your home.', 'seaward' ),
		'icon'  => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c1.5-4 4.5-6 8-6s6.5 2 8 6',
	),
	array(
		'title' => __( 'Weekly updates', 'seaward' ),
		'text'  => __( 'Viewings, feedback and offers, every Friday.', 'seaward' ),
		'icon'  => 'M4 5h16v11H8l-4 4z',
	),
);
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"textAlign":"center"} -->
		<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Why Seaward.', 'seaward' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"medium"} -->
		<p class="has-text-align-center has-muted-color has-text-color has-medium-font-size"><?php esc_html_e( 'A small local team. Clear advice from first viewing to transfer.', 'seaward' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"seaward-cards","layout":{"type":"grid","minimumColumnWidth":"260px"}} -->
	<div class="wp-block-group alignwide seaward-cards">
		<?php foreach ( $seaward_reasons as $seaward_reason ) : ?>
		<!-- wp:group {"className":"is-style-glass","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group is-style-glass">
			<!-- wp:html -->
			<span class="seaward-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo esc_attr( $seaward_reason['icon'] ); ?>"/></svg></span>
			<!-- /wp:html -->

			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $seaward_reason['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html( $seaward_reason['text'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
