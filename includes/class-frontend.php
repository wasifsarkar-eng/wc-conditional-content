<?php
namespace WCCC;

if (!defined('ABSPATH')) exit;

class Frontend {

    public function __construct() {
        add_action('woocommerce_single_product_summary', [$this, 'render_content'], 25);
    }

    public function render_content() {
        if (!is_product()) return;

        global $product;

        $product_id = $product->get_id();

        $before = get_post_meta($product_id, '_wccc_before', true);
        $after  = get_post_meta($product_id, '_wccc_after', true);

        $has_bought = Helper::has_user_purchased($product_id);

        echo '<div class="wccc-wrapper">';

        if ($has_bought) {
            echo do_shortcode($after);
        } else {
            echo do_shortcode($before);
        }

        echo '</div>';
    }
}