<?php

namespace KiaTech\PlatformFee\Block\Adminhtml\Order\Create;

use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use KiaTech\PlatformFee\Helper\Data as PlatformFeeHelper;

/**
 * Class Totals
 *
 * Adds platform fee in admin create order totals
 */
class Totals extends Template
{
    /**
     * @var PlatformFeeHelper
     */
    protected $platformFeeHelper;

    /**
     * Constructor
     *
     * @param Context           $context
     * @param PlatformFeeHelper $platformFeeHelper
     * @param array             $data
     */
    public function __construct(
        Context $context,
        PlatformFeeHelper $platformFeeHelper,
        array $data = []
    ) {
        $this->platformFeeHelper = $platformFeeHelper;
        parent::__construct($context, $data);
    }

    /**
     * Add platform fee to admin create order totals
     *
     * @return $this
     */
    public function initTotals()
    {
        $parent = $this->getParentBlock();
        $quote = $parent->getQuote();

        if (!$quote) {
            return $this;
        }

        $fee = (float) $quote->getPlatformFee();

        if ($fee <= 0) {
            return $this;
        }

        $total = new DataObject(
            [
                'code'  => 'platform_fee',
                'value' => $fee,
                'label' => __($this->platformFeeHelper->getPlatformFeeLabel())
            ]
        );

        /*
         * Add before subtotal or grand total depending on layout
         */
        $parent->addTotalBefore($total, 'grand_total');

        return $this;
    }
}
