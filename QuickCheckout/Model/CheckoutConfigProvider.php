<?php
declare(strict_types=1);

namespace Acme\QuickCheckout\Model;

use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Acme\QuickCheckout\Api\CheckoutConfigInterface;

class CheckoutConfigProvider implements ConfigProviderInterface, CheckoutConfigInterface
{
    protected ScopeConfigInterface $scopeConfig;
    
    public function __construct(
        ScopeConfigInterface $scopeConfig
    ) {
        $this->scopeConfig = $scopeConfig;
    }

    public function getConfig(): array
    {
        return [
            'quickCheckout' => [
                'layout_type' => $this->getLayoutType(),
                'enable_auto_detection' => $this->isAccountAutoDetectionEnabled(),
                'enable_autocomplete' => $this->isAddressAutocompleteEnabled(),
                'google_api_key' => $this->getGoogleApiKey(),
                'enable_gift_wrap' => $this->isGiftWrapEnabled(),
                'gift_wrap_fee' => $this->getGiftWrapFee(),
                'enable_order_comments' => $this->isOrderCommentsEnabled(),
                'enable_newsletter' => $this->isNewsletterEnabled(),
                'primary_color' => $this->getPrimaryColor(),
            ]
        ];
    }

    public function getLayoutType(): string
    {
        return $this->scopeConfig->getValue(
            'acme_quickcheckout/layout/layout_type',
            ScopeInterface::SCOPE_STORE
        ) ?: '2columns';
    }

    public function isAccountAutoDetectionEnabled(): bool
    {
        return (bool)$this->scopeConfig->getValue(
            'acme_quickcheckout/account_auto_detection/enable_auto_detection',
            ScopeInterface::SCOPE_STORE
        );
    }

    public function isAddressAutocompleteEnabled(): bool
    {
        return (bool)$this->scopeConfig->getValue(
            'acme_quickcheckout/address_autocomplete/enable_autocomplete',
            ScopeInterface::SCOPE_STORE
        );
    }

    public function getGoogleApiKey(): string
    {
        return (string)$this->scopeConfig->getValue(
            'acme_quickcheckout/address_autocomplete/google_api_key',
            ScopeInterface::SCOPE_STORE
        );
    }

    public function isGiftWrapEnabled(): bool
    {
        return (bool)$this->scopeConfig->getValue(
            'acme_quickcheckout/order_extras/enable_gift_wrap',
            ScopeInterface::SCOPE_STORE
        );
    }

    public function getGiftWrapFee(): float
    {
        return (float)$this->scopeConfig->getValue(
            'acme_quickcheckout/order_extras/gift_wrap_fee',
            ScopeInterface::SCOPE_STORE
        );
    }

    public function isOrderCommentsEnabled(): bool
    {
        return (bool)$this->scopeConfig->getValue(
            'acme_quickcheckout/order_extras/enable_order_comments',
            ScopeInterface::SCOPE_STORE
        );
    }

    public function isNewsletterEnabled(): bool
    {
        return (bool)$this->scopeConfig->getValue(
            'acme_quickcheckout/order_extras/enable_newsletter',
            ScopeInterface::SCOPE_STORE
        );
    }

    public function getPrimaryColor(): string
    {
        return $this->scopeConfig->getValue(
            'acme_quickcheckout/styling/primary_color',
            ScopeInterface::SCOPE_STORE
        ) ?: '#1979c3';
    }
}
