<?php
namespace WCCC;

if (!defined('ABSPATH')) exit;

class Plugin {

    private static $instance = null;

    public static function instance() {
        if (self::$instance === null) {
            self::$instance = new self();
            self::$instance->init();
        }
        return self::$instance;
    }

    public function init() {
        $this->includes();
        $this->init_hooks();
    }

    private function includes() {
        require_once WCCC_PATH . 'includes/class-frontend.php';
        require_once WCCC_PATH . 'includes/class-admin.php';
        require_once WCCC_PATH . 'includes/class-helper.php';
    }

    private function init_hooks() {
        new Frontend();
        new Admin();
    }
}