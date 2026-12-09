[![Latest Stable Version](https://poser.pugx.org/avenyra/module-email-logger/v)](https://packagist.org/packages/avenyra/module-email-logger)
[![Total Downloads](https://poser.pugx.org/avenyra/module-email-logger/downloads)](https://packagist.org/packages/avenyra/module-email-logger)
[![License](https://poser.pugx.org/avenyra/module-email-logger/license)](https://packagist.org/packages/avenyra/module-email-logger)

# Avenyra Email Logger

A Magento 2 module that logs outgoing emails and lets you preview them directly in the Magento Admin—ideal for testing email functionality locally without configuring SMTP or `sendmail`.

## Features

- **Automatic Email Logging**: Captures all outgoing Magento emails including sender, recipients, CC/BCC, subject, status, and HTML content
- **Local Development Mode**: Optionally disable actual email sending so emails are logged and intercepted without needing SMTP or a mail server
- **Admin Email Grid**: Browse, filter, mass-delete, or clear all email logs from the Magento Admin
- **Full-Page HTML Preview**: View any logged email on a dedicated page with its rendered HTML preview, status badge, and recipient details
- **Automatic Log Cleanup**: Configurable retention period to automatically remove old email logs

## System Requirements

- **PHP**: 8.1+
- **Magento**: 2.4.5+

## Installation

### Via Composer (Recommended)

```bash
composer require avenyra/module-email-logger
php bin/magento module:enable Avenyra_EmailLogger
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy
php bin/magento cache:flush
```

## Configuration

1. Navigate to **Stores > Configuration > Avenyra > Email Logger**
2. Set **Enable Email Logger** to **Yes**
3. Set **Disable Actual Email Sending** to **Yes** if you want to intercept emails without sending them
4. Optionally configure **Log Retention (Days)**
5. Click **Save Config**

## Support

Found a bug or issue? Please <a href="https://github.com/Avenyra/magento2-EmailLogger/issues">open an issue</a> on GitHub.

## Author

**Avenyra Solutions**

## License

This module is licensed under the [MIT License](https://opensource.org/licenses/MIT).
