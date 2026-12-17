<?php
/**
 * Plugin Name: WC Conditional Product Content
 * Description: Show different content before and after WooCommerce purchase.
 * Version: 1.0
 */

if (!defined('ABSPATH')) exit;

define('WCCC_PATH', plugin_dir_path(__FILE__));
define('WCCC_URL', plugin_dir_url(__FILE__));

require_once WCCC_PATH . 'includes/class-plugin.php';

function wccc_init() {
    return \WCCC\Plugin::instance();
}

wccc_init();