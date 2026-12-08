<?php
/**
 * Plugin Name: Seaward local mail (Mailpit)
 * Description: Local development only. Routes wp_mail() to the Mailpit container.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

if ( 'local' !== wp_get_environment_type() ) {
	return;
}

add_action(
	'phpmailer_init',
	static function ( $phpmailer ) {
		// PHPMailer property names are not snake_case; that is upstream, not ours.
		// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
		$phpmailer->isSMTP();
		$phpmailer->Host     = 'mailpit';
		$phpmailer->Port     = 1025;
		$phpmailer->SMTPAuth = false;
		// phpcs:enable
	}
);

// Core sends from wordpress@{host}; "localhost" has no dot, so PHPMailer
// rejects it. Use a fictional address instead (local only).
add_filter( 'wp_mail_from', static fn(): string => 'noreply@seaward.test' );
