<?php

namespace KiaTech\PlatformFee\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;
use Psr\Log\LoggerInterface;

/**
 * Class Data
 *
 * Llatform Fee helper for configuration
 */
class Data extends AbstractHelper
{
    public const XML_PATH_ACTIVE = 'platform_fee/general/active';
    public const XML_PATH_PERCENT = 'platform_fee/general/platform_fee';
    public const XML_PATH_LABEL = 'platform_fee/general/platform_fee_label';

    /**
     * Logger instance
     *
     * @var LoggerInterface
     */
    protected LoggerInterface $logger;

    /**
     * Constructor
     *
     * @param Context         $context
     * @param LoggerInterface $logger
     */
    public function __construct(
        Context $context,
        LoggerInterface $logger
    ) {
        parent::__construct($context);
        $this->logger = $logger;
    }

    /**
     * Check module enabled
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return (bool) $this->scopeConfig->getValue(
            self::XML_PATH_ACTIVE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get platform fee
     */
    public function getPlatformFee(?int $storeId = null): float
    {
        return (float) $this->scopeConfig->getValue(
            self::XML_PATH_PERCENT,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get platform fee label
     */
    public function getPlatformFeeLabel(?int $storeId = null): string
    {
        $label = (string) $this->scopeConfig->getValue(
            self::XML_PATH_LABEL,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return $label !== '' ? $label : 'Platform Fee';
    }
}
