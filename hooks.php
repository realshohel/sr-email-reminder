<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Schedule Reminder After New Order
 */
add_action('woocommerce_checkout_order_processed', 'srem_new_order_created', 10, 1);

function srem_new_order_created($order_id)
{
    $order = wc_get_order($order_id);

    if (!$order) {
        return;
    }

    // Only Pending Payment Orders
    if ($order->get_status() !== 'pending') {
        return;
    }

    // Schedule Reminder
    srem_schedule_email($order_id);
}