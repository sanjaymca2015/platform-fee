<?php

namespace KiaTech\PlatformFee\Block\Adminhtml\Order;

use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Template\Context;
use Magento\Framework\Registry;
use Magento\Sales\Helper\Admin;
use KiaTech\PlatformFee\Helper\Data as PlatformFeeHelper;

class Totals extends \Magento\Sales\Block\Adminhtml\Order\Totals
{
   
    protected $platformFeeHelper;

    /**
     * Constructor
     *
     * @param Context  $context 
     * @param Registry $registry
     * @param Admin    $adminHelper
     * @param array    $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        Admin $adminHelper,
        PlatformFeeHelper $platformFeeHelper,
        array $data = []
    ) {
        $this->platformFeeHelper = $platformFeeHelper;
        parent::__construct($context, $registry, $adminHelper, $data);
    }

    /**
     * Initialize platform fee totals
     *
     * @return $this
     */
    public function initTotals()
    {
        $parent = $this->getParentBlock();
        $order = $parent->getOrder();
        $platformFee = (float)$order->getPlatformFee();

        if ($platformFee <= 0) {
            return $this;
        }

        $fee = new DataObject(
            [
            'code'       => 'platform_fee',
            'strong'     => false,
            'value'      => $platformFee,
            'base_value' => $platformFee,
            'label'      => __($this->platformFeeHelper->getPlatformFeeLabel()),
            ]
        );

        /*
         * Add before grand total
         */
        $parent->addTotal($fee, 'grand_total');

        return $this;
    }
}
