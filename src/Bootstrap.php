<?php
/**
 * Theme bootstrap.
 *
 * @package ForWP\Theme
 */

namespace ForWP\Theme;

use ForWP\Theme\Setup\ThemeSetup;

/**
 * Loads theme modules.
 */
final class Bootstrap {

	/**
	 * Register hooks once.
	 */
	public static function init(): void {
		ThemeSetup::register();
	}
}
