<?php
/**
 * Plugin Name: Breakdance Icon Fix — External Anti-Tamper Watchdog (MU-Plugin)
 * Description: Place in wp-content/mu-plugins/bd-icon-fix-watchdog.php (chmod 444). Verifies SHA-256 integrity of breakdance-icon-fix/plugin.php & macros BEFORE WordPress loads regular plugins!
 * Version: 1.2.3
 */

if (!defined('ABSPATH')) {
    http_response_code(403);
    exit;
}

add_action('muplugins_loaded', function () {
    $slug       = 'breakdance-icon-fix';
    $pluginRel  = $slug . '/plugin.php';
    $pluginDir  = WP_PLUGIN_DIR . DIRECTORY_SEPARATOR . $slug;
    $pluginFile = $pluginDir . DIRECTORY_SEPARATOR . 'plugin.php';
    $twigFile   = $pluginDir . DIRECTORY_SEPARATOR . 'macros' . DIRECTORY_SEPARATOR . 'atom-v1-icon-css.twig';

    if (!is_dir($pluginDir)) return;

    $tampered = false;
    $allowedRoot = ['.htaccess', '.DS_Store', 'index.php', 'plugin.php', 'readme.md', 'macros'];
    $entries = @scandir($pluginDir);
    if (!is_array($entries)) {
        $tampered = true;
    } else {
        foreach ($entries as $entry) {
            if ($entry !== '.' && $entry !== '..' && !in_array($entry, $allowedRoot, true)) {
                $tampered = true;
                break;
            }
        }
    }

    $verifyHash = static function (string $path, string $expectedExact, string $expectedLf): bool {
        if (!is_file($path) || is_link($path) || !is_readable($path)) return false;
        $raw = @file_get_contents($path);
        if (!is_string($raw)) return false;
        return hash_equals($expectedExact, hash('sha256', $raw))
            || hash_equals($expectedLf, hash('sha256', str_replace("\r\n", "\n", $raw)));
    };

    if (!$tampered && !$verifyHash($pluginFile, 'd1dd86a48408dc50cdb6c3efe18d91a7280531fbfcb7f65ebdfa661fc6862c33', 'd1dd86a48408dc50cdb6c3efe18d91a7280531fbfcb7f65ebdfa661fc6862c33')) $tampered = true;
    if (!$tampered && !$verifyHash($twigFile, 'bea2fd7db53a55391acec86ec0ec30e896041fd90e17707f9c56bd02b53c4235', 'bea2fd7db53a55391acec86ec0ec30e896041fd90e17707f9c56bd02b53c4235')) $tampered = true;

    if ($tampered) {
        add_filter('option_active_plugins', function ($plugins) use ($pluginRel) {
            if (!is_array($plugins)) return $plugins;
            return array_values(array_diff($plugins, [$pluginRel]));
        }, 1);

        add_action('admin_notices', function () use ($slug) {
            if (current_user_can('activate_plugins')) {
                echo '<div class="notice notice-error"><p><strong>MU-Watchdog Security Lockdown:</strong> File modification or unauthorized file detected in <code>wp-content/plugins/' . esc_html($slug) . '/</code>. The plugin was blocked before execution.</p></div>';
            }
        });
    }
}, 1);
