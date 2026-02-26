<?php
declare(strict_types=1);

namespace Acme\QuickCheckout\Plugin\Checkout;

use Magento\Checkout\Model\ShippingInformationManagement;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Api\CartRepositoryInterface;
use Acme\QuickCheckout\Model\CheckoutConfigProvider;
use Psr\Log\LoggerInterface;

class ShippingInformationPlugin
{
    protected CheckoutSession $checkoutSession;
    protected CartRepositoryInterface $quoteRepository;
    protected CheckoutConfigProvider $configProvider;
    protected LoggerInterface $logger;

    public function __construct(
        CheckoutSession $checkoutSession,
        CartRepositoryInterface $quoteRepository,
        CheckoutConfigProvider $configProvider,
        LoggerInterface $logger
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->quoteRepository = $quoteRepository;
        $this->configProvider = $configProvider;
        $this->logger = $logger;
    }

    public function afterSaveAddressInformation(
        ShippingInformationManagement $subject,
        $result,
        $cartId,
        $shippingInformation
    ) {
        try {
            $quote = $this->checkoutSession->getQuote();
            
            if ($this->configProvider->isGiftWrapEnabled()) {
                $quote->setData('gift_wrap_fee', $this->configProvider->getGiftWrapFee());
            }
            
            if ($this->configProvider->isNewsletterEnabled() && $quote->getCustomerEmail()) {
                $quote->setData('newsletter_subscription', true);
            }
            
            $this->quoteRepository->save($quote);
        } catch (\Exception $e) {
            $this->logger->error('Error in QuickCheckout: ' . $e->getMessage());
        }
        return $result;
    }
}
