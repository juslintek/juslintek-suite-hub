<?php
/**
 * Uninstall juslintek-suite-hub.
 *
 * Removes all plugin data: options.
 */

defined('WP_UNINSTALL_PLUGIN') || exit;
defined('ABSPATH') || exit;

global $wpdb;

// Remove plugin options (including legacy gratis_installer_* keys if present).
$juslintek_hub_like = static fn (string $prefix): string => str_replace(['!', '_', '%'], ['!!', '!_', '!%'], $prefix) . '%';
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s ESCAPE '!' OR option_name LIKE %s ESCAPE '!'",
        $juslintek_hub_like('juslintek_hub_'),
        $juslintek_hub_like('gratis_installer_')
    )
);
