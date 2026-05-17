<?php
/**
 * Platform Fee Order Totals Block
 *
 * @category KiaTech
 * @package  KiaTech_PlatformFee
 * @author   KiaTech Development Team <sanjaycat2009@gmail.com>
 */

namespace KiaTech\PlatformFee\Block\Order;

use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use KiaTech\PlatformFee\Helper\Data as PlatformFeeHelper;

/**
 * Block class for displaying platform fee in order totals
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
     * Initialize totals
     *
     * @return $this
     */
    public function initTotals()
    {
        $parent = $this->getParentBlock();
        $order = $parent->getOrder();
        $fee = (float)$order->getPlatformFee();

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
         * Add before grand total
         */
        $parent->addTotalBefore($total, 'grand_total');

        return $this;
    }
}
