<?php
/**
 * Core theme supports and editor integration.
 *
 * @package ForWP\Theme
 */

namespace ForWP\Theme\Setup;

/**
 * Registers theme supports, pattern category, and editor policies.
 */
final class ThemeSetup {

	/**
	 * Hook theme setup.
	 */
	public static function register(): void {
		add_action( 'after_setup_theme', array( self::class, 'setup' ) );
		add_action( 'after_setup_theme', array( self::class, 'disable_core_block_patterns' ), 100 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_frontend_assets' ), 11 );
		add_filter( 'should_load_remote_block_patterns', '__return_false' );
	}

	/**
	 * Theme supports and text domain.
	 */
	public static function setup(): void {
		load_theme_textdomain( '4wp-theme', get_template_directory() . '/languages' );

		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/theme.css' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );

		register_block_pattern_category(
			'4wp-theme',
			array(
				'label' => __( '4WP Theme', '4wp-theme' ),
			)
		);
	}

	/**
	 * Use file-based 4WP patterns only (no bundled core patterns).
	 */
	public static function disable_core_block_patterns(): void {
		remove_theme_support( 'core-block-patterns' );
	}

	/**
	 * Ensure block library + theme layer load on the front (patterns use presets).
	 */
	public static function enqueue_frontend_assets(): void {
		$deps = array( 'wp-block-library' );
		if ( wp_style_is( 'global-styles', 'registered' ) ) {
			$deps[] = 'global-styles';
		}

		wp_enqueue_style(
			'4wp-theme-frontend',
			get_template_directory_uri() . '/assets/css/theme.css',
			$deps,
			wp_get_theme()->get( 'Version' )
		);
	}
}
