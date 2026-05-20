<?php
/**
 * Title: Hero — constrained
 * Slug: 4wp-theme/hero-constrained
 * Categories: 4wp-theme
 * Description: Reference hero pattern using theme.json presets. Copy to ClientTheme child for client-specific variants.
 * Keywords: 4wp-theme, hero, intro
 *
 * @package ForWP\Theme
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-base-background-color has-contrast-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);gap:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"x-large"} -->
	<h1 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'Build with blocks', '4wp-theme' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","fontSize":"medium","textColor":"muted"} -->
	<p class="has-text-align-center has-medium-font-size has-muted-color has-text-color"><?php esc_html_e( '4WP Theme parent framework — customize in your ClientTheme child.', '4wp-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"accent","textColor":"base"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-base-color has-accent-background-color has-text-color has-background wp-element-button"><?php esc_html_e( 'Get started', '4wp-theme' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
