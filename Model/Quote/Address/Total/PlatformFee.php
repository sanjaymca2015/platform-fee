<?php

namespace KiaTech\PlatformFee\Model\Quote\Address\Total;

use Magento\Quote\Model\Quote;
use Magento\Quote\Api\Data\ShippingAssignmentInterface;
use Magento\Quote\Model\Quote\Address\Total;
use KiaTech\PlatformFee\Helper\Data as PlatformFeeHelper;

class PlatformFee extends \Magento\Quote\Model\Quote\Address\Total\AbstractTotal
{
    protected $platformFeeHelper;

    public function __construct(PlatformFeeHelper $platformFeeHelper)
    {
        $this->platformFeeHelper = $platformFeeHelper;
        $this->setCode('platform_fee');
    }

    public function collect(
        Quote $quote,
        ShippingAssignmentInterface $shippingAssignment,
        Total $total
    ) {
        parent::collect($quote, $shippingAssignment, $total);

        if (!count($shippingAssignment->getItems())) {
            return $this;
        }

        if (!$this->platformFeeHelper->isEnabled()) {
            $quote->setPlatformFee(0);
            $quote->setBasePlatformFee(0);

            $total->setPlatformFee(0);
            $total->setBasePlatformFee(0);
            return $this;
        }

        $platformFee = $this->platformFeeHelper->getPlatformFee();

        $total->addTotalAmount($this->getCode(), $platformFee);
        $total->addBaseTotalAmount($this->getCode(), $platformFee);

        $total->setPlatformFee($platformFee);
        $total->setBasePlatformFee($platformFee);

        $quote->setPlatformFee($platformFee);
        $quote->setBasePlatformFee($platformFee);

        return $this;
    }

    public function fetch(Quote $quote, Total $total)
    {
        if (!$this->platformFeeHelper->isEnabled()) {
            return null;
        }

        $amount = $quote->getPlatformFee();

        if (!$amount) {
            return null;
        }

        return [
            'code'  => $this->getCode(),
            'title' => __($this->platformFeeHelper->getPlatformFeeLabel()),
            'value' => $amount
        ];
    }
}
