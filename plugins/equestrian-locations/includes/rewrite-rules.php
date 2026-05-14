<?php
defined( 'ABSPATH' ) || exit;

/**
 * Flush rewrite rules only once after plugin activation.
 * Re-run "Save Permalinks" in WP Admin if URLs return 404 after first install.
 */
register_activation_hook(
	dirname( __DIR__ ) . '/equestrian-locations.php',
	function (): void {
		el_register_post_type();
		el_register_taxonomies();
		flush_rewrite_rules();
	}
);

register_deactivation_hook(
	dirname( __DIR__ ) . '/equestrian-locations.php',
	function (): void {
		flush_rewrite_rules();
	}
);
