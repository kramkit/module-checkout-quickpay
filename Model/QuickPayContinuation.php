<?php
declare(strict_types=1);

namespace KramKit\CheckoutQuickPay\Model;

use KramKit\Checkout\Api\PaymentContinuationInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Module\Manager;
use Magento\Quote\Model\Quote;
use Magento\Store\Model\ScopeInterface;

class QuickPayContinuation implements PaymentContinuationInterface
{
    private const METHODS = [
        'quickpay_gateway' => 'QuickPay',
        'quickpay_mobilepay' => 'QuickPay MobilePay',
        'quickpay_vipps' => 'QuickPay Vipps',
        'quickpay_klarna' => 'QuickPay Klarna',
        'quickpay_paypal' => 'QuickPay PayPal',
        'quickpay_applepay' => 'QuickPay Apple Pay',
        'quickpay_googlepay' => 'QuickPay Google Pay',
        'quickpay_swish' => 'QuickPay Swish',
        'quickpay_trustly' => 'QuickPay Trustly',
        'quickpay_anyday' => 'QuickPay Anyday',
        'quickpay_viabill' => 'QuickPay ViaBill',
    ];

    public function __construct(
        private readonly ScopeConfigInterface $config,
        private readonly Manager $modules
    ) {
    }

    public function labels(): array
    {
        return array_map(static fn (string $label): string => (string)__($label), self::METHODS);
    }

    public function available(string $code, int $storeId): bool
    {
        $scope = ScopeInterface::SCOPE_STORE;
        if (!isset(self::METHODS[$code]) || $storeId <= 0 || !$this->modules->isEnabled('QuickPay_Gateway')
            || !$this->config->isSetFlag("payment/$code/active", $scope, $storeId)) {
            return false;
        }
        foreach (['apikey', 'private_key'] as $setting) {
            if (trim((string)$this->config->getValue("payment/quickpay_gateway/$setting", $scope, $storeId)) === '') {
                return false;
            }
        }
        return true;
    }

    public function prepare(Quote $quote, string $code): array
    {
        if (!$quote->getId() || !$quote->getIsActive() || !$this->available($code, (int)$quote->getStoreId())) {
            throw new LocalizedException(__('Choose an available QuickPay payment method.'));
        }
        // The gateway reads the last order from Magento's checkout session and builds the hosted link.
        return ['route' => 'quickpay_gateway/payment/redirect', 'params' => []];
    }
}
