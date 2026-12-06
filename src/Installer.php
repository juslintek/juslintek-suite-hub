<?php declare(strict_types=1);

namespace Juslintek\SuiteHub;

defined('ABSPATH') || exit;

/**
 * Suite overview screen and one-click activation, plus WP-CLI commands.
 */
final class Installer {

    private const PLUGINS = [
        'core' => [
            'juslintek/juslintek-cache'         => 'Cache — Performance, Redis, tracing',
            'juslintek/juslintek-backup'        => 'Backup — Stream-first, scheduled',
            'juslintek/juslintek-fleet-manager' => 'Fleet Manager — Multi-site management',
            'juslintek/juslintek-seo-toolkit'   => 'SEO Toolkit — Meta tags, sitemap, schema',
            'juslintek/juslintek-security'      => 'Security — WAF, malware scan, 2FA',
        ],
        'content' => [
            'juslintek/juslintek-block-builder' => 'Block Builder — Patterns, directory, AI REST API',
            'juslintek/juslintek-forms'         => 'Forms — Conditional logic, Stripe',
            'juslintek/juslintek-media-folders' => 'Media Folders — Folders, gallery',
            'juslintek/juslintek-tables'        => 'Tables — Sortable, searchable, CSV import',
            'juslintek/juslintek-reviews'       => 'Reviews — Ratings, testimonials, schema',
        ],
        'marketing' => [
            'juslintek/juslintek-analytics'          => 'Analytics — Privacy-first',
            'juslintek/juslintek-crm'                => 'CRM — Contacts, tags, campaigns',
            'juslintek/juslintek-popups'             => 'Popups — Exit intent, scroll, timed',
            'juslintek/juslintek-social-share'       => 'Social Share — Share buttons',
            'juslintek/juslintek-smtp-mail'          => 'SMTP Mail — SMTP, logs, templates',
            'juslintek/juslintek-push-notifications' => 'Push Notifications — Web push and polling',
        ],
        'business' => [
            'juslintek/juslintek-commerce'  => 'Commerce — Products, Stripe checkout',
            'juslintek/juslintek-invoices'  => 'Invoices — PDF, multi-currency',
            'juslintek/juslintek-booking'   => 'Booking — Appointments, calendar',
            'juslintek/juslintek-affiliate' => 'Affiliate — Referrals, commissions',
        ],
        'advanced' => [
            'juslintek/juslintek-ai-assistant'    => 'AI Assistant — BYOM, content generation, Abilities',
            'juslintek/juslintek-automation'      => 'Automation — Triggers, actions, workflows',
            'juslintek/juslintek-lms'             => 'LMS — Courses, lessons, quizzes',
            'juslintek/juslintek-community'       => 'Community — Profiles, activity, messaging',
            'juslintek/juslintek-translate'       => 'Translate — Multilingual, hreflang',
            'juslintek/juslintek-access-control'  => 'Access Control — Membership, content restriction',
            'juslintek/juslintek-projects'        => 'Projects — Tasks, Kanban boards',
            'juslintek/juslintek-events'          => 'Events — Calendar, RSVP, iCal',
            'juslintek/juslintek-consent-privacy' => 'Consent & Privacy — Cookie consent, privacy tools',
            'juslintek/juslintek-cdn'             => 'CDN — Asset fingerprinting, rewriting',
            'juslintek/juslintek-devtools'        => 'DevTools — Staging, migrations',
            'juslintek/juslintek-database-tools'  => 'Database Tools — SQLite mode, scanner',
        ],
    ];

    /** Register the suite overview page under Plugins. */
    public static function addPage(): void {
        add_submenu_page(
            'plugins.php',
            __('Juslintek Suite', 'juslintek-suite-hub'),
            __('Juslintek Suite', 'juslintek-suite-hub'),
            'activate_plugins',
            'juslintek-suite-hub',
            [__CLASS__, 'renderPage']
        );
    }

    /** Resolve a plugin's main file (slug/slug.php) if it exists. */
    private static function pluginFile(string $slug): ?string {
        $candidate = $slug . '/' . $slug . '.php';
        return file_exists(WP_PLUGIN_DIR . '/' . $candidate) ? $candidate : null;
    }

    /** Activate an installed-but-inactive Juslintek plugin (nonce + cap gated). */
    public static function handle_activate(): void {
        if (! current_user_can('activate_plugins')) {
            wp_die(esc_html__('You do not have permission to do that.', 'juslintek-suite-hub'));
        }
        check_admin_referer('juslintek_hub_activate');

        // Nonce + capability verified above.
        $slug    = isset($_POST['slug']) ? sanitize_key(wp_unslash($_POST['slug'])) : '';
        $allowed = array_map('basename', array_keys(array_merge(...array_values(self::PLUGINS))));
        $file    = ($slug !== '' && in_array($slug, $allowed, true)) ? self::pluginFile($slug) : null;

        $result = '0';
        if ($file !== null) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
            $activated = activate_plugin($file);
            $result    = is_wp_error($activated) ? '0' : '1';
        }

        wp_safe_redirect(add_query_arg(
            ['page' => 'juslintek-suite-hub', 'juslintek_hub_activated' => $result],
            admin_url('plugins.php')
        ));
        exit;
    }

    /** Render the suite overview table. */
    public static function renderPage(): void {
        if (! current_user_can('activate_plugins')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'juslintek-suite-hub'));
        }
        require_once ABSPATH . 'wp-admin/includes/plugin.php';

        echo '<div class="wrap"><h1>' . esc_html__('Juslintek Suite Hub', 'juslintek-suite-hub') . '</h1>';
        echo '<p>' . esc_html__('Overview and one-click activation for installed Juslintek suite plugins.', 'juslintek-suite-hub') . '</p>';

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only display flag.
        if (isset($_GET['juslintek_hub_activated'])) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only display flag.
            $ok    = '1' === sanitize_key(wp_unslash($_GET['juslintek_hub_activated']));
            $class = $ok ? 'notice-success' : 'notice-error';
            $text  = $ok
                ? __('Plugin activated.', 'juslintek-suite-hub')
                : __('Could not activate the plugin.', 'juslintek-suite-hub');
            echo '<div class="notice ' . esc_attr($class) . ' is-dismissible"><p>' . esc_html($text) . '</p></div>';
        }

        foreach (self::PLUGINS as $category => $plugins) {
            echo '<h2 style="margin-top:24px;text-transform:capitalize">' . esc_html($category) . '</h2>';
            echo '<table class="wp-list-table widefat fixed striped"><tbody>';
            foreach ($plugins as $repo => $desc) {
                self::renderRow(basename($repo), (string) $desc);
            }
            echo '</tbody></table>';
        }

        echo '<p style="margin-top:24px"><strong>' . esc_html__('Manage via WP-CLI:', 'juslintek-suite-hub') . '</strong></p>';
        echo '<pre style="background:#1e293b;color:#e2e8f0;padding:16px;border-radius:8px">wp juslintek-hub status</pre>';
        echo '</div>';
    }

    /** Render a single plugin row with its status + activate control. */
    private static function renderRow(string $slug, string $desc): void {
        $file      = self::pluginFile($slug);
        $installed = $file !== null;
        $active    = $installed && is_plugin_active($file);

        if ($active) {
            $status = '<span style="color:#22c55e">' . esc_html__('Active', 'juslintek-suite-hub') . '</span>';
        } elseif ($installed) {
            $status = '<span style="color:#d97706">' . esc_html__('Installed (inactive)', 'juslintek-suite-hub') . '</span>';
        } else {
            $status = '<span style="color:#94a3b8">' . esc_html__('Not installed', 'juslintek-suite-hub') . '</span>';
        }

        echo '<tr><td><strong>' . esc_html($slug) . '</strong><br><small>' . esc_html($desc) . '</small></td>';
        echo '<td>' . wp_kses_post($status) . '</td><td>';

        if ($installed && ! $active) {
            echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
            wp_nonce_field('juslintek_hub_activate');
            echo '<input type="hidden" name="action" value="juslintek_hub_activate">';
            echo '<input type="hidden" name="slug" value="' . esc_attr($slug) . '">';
            submit_button(__('Activate', 'juslintek-suite-hub'), 'small', 'submit', false);
            echo '</form>';
        } else {
            echo '&mdash;';
        }

        echo '</td></tr>';
    }

    /**
     * Report the install/activation status of the suite.
     *
     * @when after_wp_load
     */
    public function status($args, $assoc_args): void {
        unset($args, $assoc_args);
        require_once ABSPATH . 'wp-admin/includes/plugin.php';

        $all       = array_merge(...array_values(self::PLUGINS));
        $installed = 0;
        $active    = 0;
        foreach ($all as $repo => $desc) {
            $slug = basename($repo);
            $file = self::pluginFile($slug);
            if ($file !== null) {
                ++$installed;
                if (is_plugin_active($file)) {
                    ++$active;
                }
            }
        }

        \WP_CLI::log('Juslintek Suite: ' . $installed . '/' . count($all) . ' installed, ' . $active . ' active');
        \WP_CLI::log('Categories: ' . implode(', ', array_keys(self::PLUGINS)));
    }

    /**
     * Activate all installed Juslintek plugins.
     *
     * [--category=<cat>]
     * : Limit to a category (core, content, marketing, business, advanced).
     *
     * @when after_wp_load
     */
    public function activate($args, $assoc_args): void {
        unset($args);
        require_once ABSPATH . 'wp-admin/includes/plugin.php';

        $category = isset($assoc_args['category']) ? sanitize_key((string) $assoc_args['category']) : '';
        $plugins  = ($category !== '' && isset(self::PLUGINS[$category]))
            ? self::PLUGINS[$category]
            : array_merge(...array_values(self::PLUGINS));

        $activated = 0;
        foreach ($plugins as $repo => $desc) {
            $slug = basename($repo);
            $file = self::pluginFile($slug);
            if ($file === null) {
                \WP_CLI::log("  - {$slug} (not installed)");
                continue;
            }
            if (is_plugin_active($file)) {
                \WP_CLI::log("  [active] {$slug}");
                ++$activated;
                continue;
            }
            $result = activate_plugin($file);
            if (is_wp_error($result)) {
                \WP_CLI::warning("  ! {$slug}: " . $result->get_error_message());
            } else {
                \WP_CLI::log("  -> activated {$slug}");
                ++$activated;
            }
        }
        \WP_CLI::success("{$activated}/" . count($plugins) . ' plugins active.');
    }
}
