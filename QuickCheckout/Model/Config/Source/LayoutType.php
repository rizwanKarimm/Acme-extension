<?php
declare(strict_types=1);

namespace Acme\QuickCheckout\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class LayoutType implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => '1column', 'label' => __('1 Column (Mobile Optimized)')],
            ['value' => '2columns', 'label' => __('2 Columns (Shipping Left, Payment Right)')],
            ['value' => '3columns', 'label' => __('3 Columns (Shipping, Payment, Summary)')],
        ];
    }
}
