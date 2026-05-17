<?php

namespace KiaTech\PlatformFee\Model\Order\Invoice\Total;

use Magento\Sales\Model\Order\Invoice\Total\AbstractTotal;
use Magento\Sales\Model\Order\Invoice;

class PlatformFee extends AbstractTotal
{
    public function collect(Invoice $invoice)
    {
        $order = $invoice->getOrder();
        $platformFee = $order->getPlatformFee();
    
        if (!$platformFee) {
            return $this;
        }

        $invoice->setPlatformFee($platformFee);
        $invoice->setBasePlatformFee($order->getBasePlatformFee());

        // Add to grand total
        $invoice->setGrandTotal($invoice->getGrandTotal() + $platformFee);
        $invoice->setBaseGrandTotal($invoice->getBaseGrandTotal() + $order->getBasePlatformFee());

        return $this;
    }
}
