<?php
namespace WCCC;

if (!defined('ABSPATH')) exit;

class Admin {

    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_meta_box']);
        add_action('save_post', [$this, 'save_fields']);
    }

    public function add_meta_box() {
        add_meta_box(
            'wccc_meta_box',
            'Conditional Content',
            [$this, 'render_meta_box'],
            'product',
            'normal',
            'default'
        );
    }

    public function render_meta_box($post) {
        $before = get_post_meta($post->ID, '_wccc_before', true);
        $after  = get_post_meta($post->ID, '_wccc_after', true);

        wp_nonce_field('wccc_save', 'wccc_nonce');

        ?>
        <p><strong>Before Purchase</strong></p>
        <textarea name="wccc_before" style="width:100%;height:100px;"><?php echo esc_textarea($before); ?></textarea>

        <p><strong>After Purchase</strong></p>
        <textarea name="wccc_after" style="width:100%;height:100px;"><?php echo esc_textarea($after); ?></textarea>
        <?php
    }

    public function save_fields($post_id) {
        if (!isset($_POST['wccc_nonce']) || !wp_verify_nonce($_POST['wccc_nonce'], 'wccc_save')) return;

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

        if (get_post_type($post_id) !== 'product') return;

        update_post_meta($post_id, '_wccc_before', wp_kses_post($_POST['wccc_before']));
        update_post_meta($post_id, '_wccc_after', wp_kses_post($_POST['wccc_after']));
    }
}