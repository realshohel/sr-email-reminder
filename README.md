# SR Email Reminder

A professional WooCommerce payment reminder plugin for WordPress.

## Features

- Automatic payment reminder emails
- Custom reminder delay (minutes)
- Professional HTML email template
- Custom sender name
- Custom sender email
- Complete Payment button
- Responsive email design
- Admin settings page
- Lightweight and fast
- WooCommerce compatible

## Requirements

- WordPress 6.0+
- WooCommerce 8.0+
- PHP 7.4+

## Installation

1. Upload the plugin to the `/wp-content/plugins/` directory.
2. Activate the plugin.
3. Go to **WooCommerce → SR Email Reminder**.
4. Configure your settings.
5. Save changes.

## Structure 

sr-email-reminder/
│
├── .gitignore          ✅
├── README.md           ✅
├── CHANGELOG.md        ✅
├── LICENSE             ✅
├── email-template.php
├── functions.php
├── hooks.php
├── settings-page.php
└── sr-email-reminder.php


## How It Works

1. Customer places an order.
2. If payment is not completed,
3. The plugin waits for the configured delay.
4. A payment reminder email is automatically sent.
5. The customer can click the **Complete Payment** button to finish the payment.

## Changelog

### Version 1.0.0

- Initial Release
- Automatic payment reminder
- Custom email template
- Reminder delay settings
- Sender settings
- Professional email design

## Author

Shohel Rana Web

Website:
https://shohelranaweb.com

## License

MIT License
