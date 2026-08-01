<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Settings Menu
 */
add_action('admin_menu', 'srem_add_settings_page');

function srem_add_settings_page()
{
    add_submenu_page(
        'woocommerce',
        'SR Email Reminder',
        'SR Email Reminder',
        'manage_woocommerce',
        'sr-email-reminder',
        'srem_settings_page'
    );
}

/**
 * Register Settings
 */
add_action('admin_init', 'srem_register_settings');

function srem_register_settings()
{
    register_setting('srem_settings_group', 'srem_enable');
    register_setting('srem_settings_group', 'srem_delay');
    register_setting('srem_settings_group', 'srem_sender_name');
    register_setting('srem_settings_group', 'srem_sender_email');
}

/**
 * Settings Page
 */
function srem_settings_page()
{
?>

<div class="wrap">

    <h1>SR Email Reminder</h1>

    <form method="post" action="options.php">

        <?php
        settings_fields('srem_settings_group');
        do_settings_sections('srem_settings_group');
        ?>

        <table class="form-table">

            <tr>
                <th>Enable Reminder</th>
                <td>
                    <input type="checkbox"
                        name="srem_enable"
                        value="1"
                        <?php checked(get_option('srem_enable'), 1); ?>>
                </td>
            </tr>

            <tr>
                <th>Reminder Delay (Minutes)</th>
                <td>
                    <input
                        type="number"
                        name="srem_delay"
                        value="<?php echo esc_attr(get_option('srem_delay', 30)); ?>"
                        min="1">
                </td>
            </tr>

            <tr>
                <th>Sender Name</th>
                <td>
                    <input
                        type="text"
                        class="regular-text"
                        name="srem_sender_name"
                        value="<?php echo esc_attr(get_option('srem_sender_name', get_bloginfo('name'))); ?>">
                </td>
            </tr>

            <tr>
                <th>Sender Email</th>
                <td>
                    <input
                        type="email"
                        class="regular-text"
                        name="srem_sender_email"
                        value="<?php echo esc_attr(get_option('srem_sender_email', get_option('admin_email'))); ?>">
                </td>
            </tr>

        </table>

        <?php submit_button('Save Settings'); ?>

    </form>

</div>

<?php
}




