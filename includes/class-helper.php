<?php
namespace WCCC;

if (!defined('ABSPATH')) exit;

class Helper {

    public static function has_user_purchased($product_id) {

        if (!is_user_logged_in()) return false;

        $user = wp_get_current_user();

        return wc_customer_bought_product(
            $user->user_email,
            $user->ID,
            $product_id
        );
    }
}