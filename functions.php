<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Schedule Reminder Email
 */
function srem_schedule_email($order_id)
{
    // Plugin Disabled
    if (!get_option('srem_enable')) {
        return;
    }

    // Delay Minutes
    $delay = (int) get_option('srem_delay');

    if ($delay <= 0) {
        return;
    }

    // Event Time
    $schedule_time = time() + ($delay * MINUTE_IN_SECONDS);

    // Prevent Duplicate Event
    if (!wp_next_scheduled('srem_send_reminder_email', array($order_id))) {

        wp_schedule_single_event(
            $schedule_time,
            'srem_send_reminder_email',
            array($order_id)
        );

    }
}






/**
 * Send Reminder Email
 */
add_action('srem_send_reminder_email', 'srem_send_reminder_email_callback');

function srem_send_reminder_email_callback($order_id)
{
    $order = wc_get_order($order_id);

    if (!$order) {
        return;
    }

    // Only Pending Orders
    if ($order->get_status() !== 'pending') {
        return;
    }

    
    // Customer Email
    $to = $order->get_billing_email();
   // $to = 'shohelranaweb0@gmail.com';

    if (empty($to)) {
     return;
   }
    
    
    

    // Sender Settings
    $sender_name  = get_option('srem_sender_name', get_bloginfo('name'));
    $sender_email = get_option('srem_sender_email', get_option('admin_email'));

    // Email Headers
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $sender_name . ' <' . $sender_email . '>',
    );

    // Email Subject
    $subject = sprintf(
        'Complete Your Payment – Order #%s',
        $order->get_order_number()
    );

    // Email Body
    $message = srem_get_email_template($order);

    // Send Email
    wp_mail($to, $subject, $message, $headers);
}






