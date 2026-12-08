<?php
/**
 * Seaward theme setup.
 *
 * Day and Dusk: the site's default comes from the active style variation
 * (styles/day.json or styles/dusk.json). Visitors can switch on the front end:
 * both palettes are printed as CSS custom properties under
 * :root[data-scheme="day|dusk"], read from the same JSON files, so there is
 * one source of truth for every colour.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme supports and editor styles.
 */
function seaward_setup(): void {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
}
add_action( 'after_setup_theme', 'seaward_setup' );

/**
 * Theme blocks.
 */
function seaward_register_blocks(): void {
	register_block_type( get_theme_file_path( 'blocks/scheme-toggle' ) );
}
add_action( 'init', 'seaward_register_blocks' );

/**
 * Front-end stylesheet, plus the Day/Dusk palettes.
 */
function seaward_enqueue_assets(): void {
	// Version by file time, so browsers fetch the stylesheet again whenever it changes.
	wp_enqueue_style( 'seaward', get_theme_file_uri( 'assets/css/theme.css' ), array(), (string) filemtime( get_theme_file_path( 'assets/css/theme.css' ) ) );
	wp_add_inline_style( 'seaward', seaward_scheme_css() );
}
add_action( 'wp_enqueue_scripts', 'seaward_enqueue_assets' );

/**
 * Block style variations used by templates and patterns (CSS in assets/css/theme.css).
 */
function seaward_block_styles(): void {
	register_block_style(
		'core/group',
		array(
			'name'  => 'glass',
			'label' => __( 'Glass card', 'seaward' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'glass-pill',
			'label' => __( 'Glass pill', 'seaward' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'hero',
			'label' => __( 'Hero', 'seaward' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'feature',
			'label' => __( 'Feature panel', 'seaward' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'pill',
			'label' => __( 'Soft pill', 'seaward' ),
		)
	);
}
add_action( 'init', 'seaward_block_styles' );

/**
 * CSS custom properties for both schemes, built from the style variation files.
 */
function seaward_scheme_css(): string {
	$css = '';
	foreach ( array( 'day', 'dusk' ) as $scheme ) {
		$vars = seaward_scheme_vars( $scheme );
		if ( ! $vars ) {
			continue;
		}
		$css .= ':root[data-scheme="' . $scheme . '"]{';
		foreach ( $vars as $name => $value ) {
			$css .= $name . ':' . $value . ';';
		}
		$css .= '}';
	}
	return $css;
}

/**
 * Custom properties for one scheme. Day is theme.json merged with styles/day.json.
 *
 * @param string $scheme "day" or "dusk".
 * @return array<string, string> Property name => value.
 */
function seaward_scheme_vars( string $scheme ): array {
	$read = static function ( string $file ): array {
		$path = get_theme_file_path( $file );
		$data = is_readable( $path ) ? wp_json_file_decode( $path, array( 'associative' => true ) ) : null;
		return is_array( $data ) ? (array) ( $data['settings'] ?? array() ) : array();
	};

	$settings = array_replace_recursive( 'day' === $scheme ? $read( 'theme.json' ) : array(), $read( "styles/{$scheme}.json" ) );
	$vars     = array();

	foreach ( (array) ( $settings['color']['palette'] ?? array() ) as $color ) {
		$slug = sanitize_key( $color['slug'] ?? '' );
		if ( $slug ) {
			$vars[ "--wp--preset--color--{$slug}" ] = seaward_css_value( (string) $color['color'] );
		}
	}
	if ( isset( $settings['custom']['blobs'] ) ) {
		$vars['--wp--custom--blobs'] = seaward_css_value( (string) $settings['custom']['blobs'] );
	}
	return $vars;
}

/**
 * Keep only characters a colour or number can contain, so a JSON edit cannot break out of the style tag.
 *
 * @param string $value Raw value.
 */
function seaward_css_value( string $value ): string {
	return (string) preg_replace( '/[^#a-zA-Z0-9(),.\s%-]/', '', $value );
}

/**
 * Pick the scheme before first paint: a saved choice wins, otherwise Dusk from 18:00 to 06:00 Cape Town time.
 * Inline on purpose: an external file would flash the wrong colours.
 */
function seaward_scheme_boot_script(): void {
	$script = <<<'JS'
(function () {
	var scheme = null;
	try { scheme = localStorage.getItem('seaward-scheme'); } catch (e) {}
	if (scheme !== 'day' && scheme !== 'dusk') {
		var hour = 12;
		try {
			hour = parseInt(new Intl.DateTimeFormat('en-GB', { hour: 'numeric', hourCycle: 'h23', timeZone: 'Africa/Johannesburg' }).format(new Date()), 10);
		} catch (e) {}
		scheme = hour >= 18 || hour < 6 ? 'dusk' : 'day';
	}
	document.documentElement.setAttribute('data-scheme', scheme);
})();
JS;
	wp_print_inline_script_tag( $script, array( 'id' => 'seaward-scheme-boot' ) );
}
add_action( 'wp_head', 'seaward_scheme_boot_script', 1 );
