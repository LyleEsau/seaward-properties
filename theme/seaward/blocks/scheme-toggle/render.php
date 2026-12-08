<?php
/**
 * Day/Dusk switch. view.js keeps the label and aria-pressed in step with the scheme.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<button
	type="button"
	<?php echo get_block_wrapper_attributes( array( 'class' => 'seaward-scheme-toggle' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
	aria-pressed="false"
	aria-label="<?php esc_attr_e( 'Dusk theme', 'seaward' ); ?>"
>
	<svg class="seaward-scheme-toggle__moon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/></svg>
	<svg class="seaward-scheme-toggle__sun" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
</button>
