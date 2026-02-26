<?php
declare(strict_types=1);

namespace Acme\QuickCheckout\Plugin\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessor;
use Acme\QuickCheckout\Model\CheckoutConfigProvider;

class LayoutProcessorPlugin
{
    protected CheckoutConfigProvider $configProvider;
    
    public function __construct(
        CheckoutConfigProvider $configProvider
    ) {
        $this->configProvider = $configProvider;
    }

    public function afterProcess(LayoutProcessor $subject, array $jsLayout): array
    {
        $layoutType = $this->configProvider->getLayoutType();
        
        if (isset($jsLayout['components']['checkout']['children']['steps']['children'])) {
            $steps = &$jsLayout['components']['checkout']['children']['steps']['children'];
            
            if ($this->configProvider->isGiftWrapEnabled()) {
                $this->addGiftWrapComponent($jsLayout);
            }
            if ($this->configProvider->isOrderCommentsEnabled()) {
                $this->addOrderCommentsComponent($jsLayout);
            }
            if ($this->configProvider->isNewsletterEnabled()) {
                $this->addNewsletterComponent($jsLayout);
            }
        }
        return $jsLayout;
    }

    protected function addGiftWrapComponent(array &$jsLayout): void
    {
        $jsLayout['components']['checkout']['children']['sidebar']['children']['gift-wrap'] = [
            'component' => 'Acme_QuickCheckout/js/view/sidebar/gift-wrap',
            'displayArea' => 'summary',
            'config' => ['template' => 'Acme_QuickCheckout/sidebar/gift-wrap']
        ];
    }

    protected function addOrderCommentsComponent(array &$jsLayout): void
    {
        $jsLayout['components']['checkout']['children']['steps']['children']['comments-step'] = [
            'component' => 'Acme_QuickCheckout/js/view/comments',
            'sortOrder' => 5,
            'children' => [
                'order-comments' => [
                    'component' => 'Magento_Ui/js/form/element/textarea',
                    'config' => [
                        'template' => 'ui/form/field',
                        'elementTmpl' => 'ui/form/element/textarea',
                        'label' => __('Order Comments'),
                        'placeholder' => __('Enter your comments here...')
                    ],
                    'dataScope' => 'order_comments',
                    'provider' => 'checkoutProvider',
                    'visible' => true
                ]
            ]
        ];
    }

    protected function addNewsletterComponent(array &$jsLayout): void
    {
        $jsLayout['components']['checkout']['children']['steps']['children']['newsletter-step'] = [
            'component' => 'Acme_QuickCheckout/js/view/newsletter',
            'sortOrder' => 10,
            'children' => [
                'newsletter' => [
                    'component' => 'Magento_Ui/js/form/element/checkbox',
                    'config' => [
                        'template' => 'ui/form/field',
                        'elementTmpl' => 'ui/form/element/checkbox',
                        'label' => __('Subscribe to Newsletter'),
                        'description' => __('Get the latest updates and offers')
                    ],
                    'dataScope' => 'newsletter',
                    'provider' => 'checkoutProvider',
                    'value' => '1',
                    'visible' => true
                ]
            ]
        ];
    }
}
