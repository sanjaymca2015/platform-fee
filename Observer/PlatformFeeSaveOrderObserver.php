<?php

namespace KiaTech\PlatformFee\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Model\Quote;
use Magento\Sales\Model\Order;

/**
 * Class PlatformFeeSaveOrderObserver
 *
 * Transfers platform fee from quote to order
 */
class PlatformFeeSaveOrderObserver implements ObserverInterface
{
    /**
     * @param  Observer $observer
     * @return void
     */
    public function execute(Observer $observer): void
    {
        /**
 * @var Quote $quote 
*/
        $quote = $observer->getQuote();

        /**
 * @var Order $order 
*/
        $order = $observer->getOrder();

        if (!$quote || !$order) {
            return;
        }

        $platformFee = (float) $quote->getPlatformFee();
        $basePlatformFee = (float) $quote->getBasePlatformFee();

        $order->setPlatformFee($platformFee);
        $order->setBasePlatformFee($basePlatformFee);
    }
}
