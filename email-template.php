<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generate Email Template
 */
function srem_get_email_template($order)
{
    /*
    |--------------------------------------------------------------------------
    | Order Information
    |--------------------------------------------------------------------------
    */

    $customer_name  = $order->get_billing_first_name();
    $order_number   = $order->get_order_number();
    $order_total    = wp_strip_all_tags($order->get_formatted_order_total());
    $payment_method = $order->get_payment_method_title();
    $payment_url    = $order->get_checkout_payment_url();

    ob_start();
    ?>

    <!-- ==========================================================
         Email Container
    =========================================================== -->

    <div style="
        max-width:650px;
        margin:40px auto;
        background:#ffffff;
        border:1px solid #e8e8e8;
        border-radius:14px;
        overflow:hidden;
        font-family:Arial, Helvetica, sans-serif;
    ">

        <!-- ==========================================================
             Header
        =========================================================== -->

        <div style="
            background:#673DE6;
            padding:20px 30px;
            text-align:center;
        ">

            <h1 style="
                margin:0;
                color:#ffffff;
                font-size:28px;
                font-weight:bold;
            ">
                Payment Pending
            </h1>

            <p style="
                margin:8px 0 0;
                color:#f2f2f2;
                font-size:16px;
                line-height:1.6;
            ">
                Complete your payment to confirm your order.
            </p>

        </div>

        <!-- ==========================================================
             Email Body
        =========================================================== -->

        <div style="padding:35px;">

            <!-- Greeting -->

            <p style="
                font-size:16px;
                color:#333333;
                margin-top:0;
            ">
                Assalamu Alaikum
                <strong><?php echo esc_html($customer_name); ?></strong>,
            </p>

            <!-- Message -->

            <p style="
                font-size:16px;
                line-height:1.5;
                color:#555555;
            ">
                Thank you for your order.

                <br><br>

                We noticed that your payment has not been completed yet.

                <br><br>

                Your order is still waiting for payment.

                Please complete your payment by clicking the button below.
            </p>

            <!-- ======================================================
                 Order Summary
            ======================================================= -->

            <h2 style="
                margin-top:35px;
                margin-bottom:15px;
                color:#673DE6;
                font-size:22px;
            ">
                Order Summary
            </h2>

            <table style="
                width:100%;
                border-collapse:collapse;
                border:1px solid #eeeeee;
            ">

                <tr>
                    <td style="
                        padding:14px;
                        font-weight:bold;
                        background:#fafafa;
                    ">
                        Order ID
                    </td>

                    <td style="
                        padding:14px;
                        text-align:right;
                    ">
                        #<?php echo esc_html($order_number); ?>
                    </td>
                </tr>

                <tr>
                    <td style="
                        padding:14px;
                        font-weight:bold;
                        background:#fafafa;
                    ">
                        Total
                    </td>

                    <td style="
                        padding:14px;
                        text-align:right;
                    ">
                        <?php echo esc_html($order_total); ?>
                    </td>
                </tr>

                <tr>
                    <td style="
                        padding:14px;
                        font-weight:bold;
                        background:#fafafa;
                    ">
                        Payment Method
                    </td>

                    <td style="
                        padding:14px;
                        text-align:right;
                    ">
                        <?php echo esc_html($payment_method); ?>
                    </td>
                </tr>

            </table>

            <!-- ======================================================
                 Payment Button
            ======================================================= -->

            <div style="
                text-align:center;
                margin:45px 0;
            ">

                <a
                    href="<?php echo esc_url($payment_url); ?>"
                    style="
                        background:#673DE6;
                        color:#ffffff;
                        text-decoration:none;
                        padding:16px 40px;
                        border-radius:8px;
                        display:inline-block;
                        font-size:18px;
                        font-weight:bold;
                    ">

                    Complete Payment

                </a>

            </div>

            <!-- Payment Link -->

            <p style="
                color:#777777;
                font-size:14px;
            ">
                If the button does not work, use the link below.
            </p>

            <p style="
                word-break:break-all;
                font-size:14px;
            ">
                <a href="<?php echo esc_url($payment_url); ?>">
                    <?php echo esc_html($payment_url); ?>
                </a>
            </p>

        </div>

        <!-- ==========================================================
             Footer
        =========================================================== -->

        <div style="
            background:#f7f7f7;
            border-top:1px solid #eeeeee;
            padding:15px 20px;
            text-align:center;
        ">

            <strong style="
                font-size:16px;
                color:#333333;
            ">
                Shohel Rana Web
            </strong>

            <br>

            <a
                href="https://shohelranaweb.com"
                style="
                    color:#673DE6;
                    text-decoration:none;
                    font-size:14px;
                ">
                https://shohelranaweb.com
            </a>

            <p style="
                margin-top:10px;
                color:#888888;
                font-size:13px;
            ">
                Thank you for shopping with us.
            </p>

        </div>

    </div>

    <?php

    return ob_get_clean();
}