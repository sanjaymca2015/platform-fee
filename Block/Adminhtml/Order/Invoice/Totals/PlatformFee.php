<?php

namespace KiaTech\PlatformFee\Block\Adminhtml\Order\Invoice\Totals;

use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Template\Context;
use Magento\Framework\Registry;
use Magento\Sales\Helper\Admin;
use KiaTech\PlatformFee\Helper\Data as PlatformFeeHelper;

/**
 * Class PlatformFee
 *
 * Adds platform fee to invoice totals in admin
 */
class PlatformFee extends \Magento\Sales\Block\Adminhtml\Order\Invoice\Totals
{
    /**
     * @var PlatformFeeHelper
     */
    protected $platformFeeHelper;

    /**
     * Constructor
     *
     * @param Context           $context
     * @param Registry          $registry
     * @param Admin             $adminHelper
     * @param PlatformFeeHelper $platformFeeHelper
     * @param array             $data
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
     * Initialize handling fee total
     *
     * @return $this
     */
    public function initTotals()
    {
        $invoice = $this->getInvoice();

        if (!$invoice || !$invoice->getOrder()) {
            return $this;
        }

        $amount = (float) $invoice->getOrder()->getPlatformFee();

        if ($amount <= 0) {
            return $this;
        }

        $total = new DataObject(
            [
                'code'  => 'platform_fee',
                'value' => $amount,
                'label' => __($this->platformFeeHelper->getPlatformFeeLabel())
            ]
        );

        $this->getParentBlock()->addTotalBefore($total, 'grand_total');

        return $this;
    }
}
