# Acme Quick Checkout

## Features
- ✅ 1, 2, and 3-column layout options
- ✅ Google Address Autocomplete
- ✅ Account Auto-Detection
- ✅ AJAX-based dynamic updates
- ✅ Gift Wrap option
- ✅ Order Comments
- ✅ Newsletter Subscription
- ✅ Sticky Summary
- ✅ Mobile Responsive

## Installation
```bash
composer require acme/module-base
composer require acme/module-quickcheckout
php bin/magento module:enable Acme_Base
php bin/magento module:enable Acme_QuickCheckout
php bin/magento setup:upgrade
php bin/magento cache:clean
#!/bin/bash

# Complete One Step Checkout Extension Installation Script
# Run this from your Magento root directory

echo "🚀 Creating One Step Checkout Extension..."

# Create directory structure
mkdir -p app/code/Acme/Base/etc/adminhtml
mkdir -p app/code/Acme/QuickCheckout/etc/adminhtml
mkdir -p app/code/Acme/QuickCheckout/etc/frontend
mkdir -p app/code/Acme/QuickCheckout/Block/Checkout
mkdir -p app/code/Acme/QuickCheckout/Controller/Index
mkdir -p app/code/Acme/QuickCheckout/Model/Config/Source
mkdir -p app/code/Acme/QuickCheckout/Plugin/Checkout
mkdir -p app/code/Acme/QuickCheckout/Observer
mkdir -p app/code/Acme/QuickCheckout/Helper
mkdir -p app/code/Acme/QuickCheckout/Api
mkdir -p app/code/Acme/QuickCheckout/view/frontend/layout
mkdir -p app/code/Acme/QuickCheckout/view/frontend/templates
mkdir -p app/code/Acme/QuickCheckout/view/frontend/web/css
mkdir -p app/code/Acme/QuickCheckout/view/frontend/web/js
mkdir -p app/code/Acme/QuickCheckout/view/frontend/web/template
mkdir -p app/code/Acme/QuickCheckout/i18n

echo "✅ Directory structure created"

# Create Base Module registration.php
cat > app/code/Acme/Base/registration.php << 'EOF'
<?php
declare(strict_types=1);

use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'Acme_Base',
    __DIR__
);
