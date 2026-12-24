<?php
declare(strict_types=1);

namespace KramKit\CheckoutQuickPay\Test\Unit;

use KramKit\CheckoutQuickPay\Model\QuickPayContinuation;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Module\Manager;
use Magento\Quote\Model\Quote;
use PHPUnit\Framework\TestCase;

class QuickPayContinuationTest extends TestCase
{
    private function provider(string $missing = '', bool $enabled = true): QuickPayContinuation
    {
        $modules = $this->createStub(Manager::class);
        $modules->method('isEnabled')->willReturn($enabled);
        $config = $this->createStub(ScopeConfigInterface::class);
        $config->method('isSetFlag')->willReturnCallback(static fn ($key, $scope, $store) =>
            $store === 4 && $scope === 'store' && str_ends_with($key, '/active'));
        $config->method('getValue')->willReturnCallback(static fn ($key, $scope, $store) =>
            $store === 4 && $scope === 'store' && $key !== "payment/quickpay_gateway/$missing" ? 'present' : '');
        return new QuickPayContinuation($config, $modules);
    }

    public function testOnlyConfiguredMethodsUseTheLocalGatewayController(): void
    {
        $gateway = $this->provider();
        $cart = $this->createStub(Quote::class);
        $cart->method('getId')->willReturn(42);
        $cart->method('getStoreId')->willReturn(4);
        $cart->method('getIsActive')->willReturn(true);
        self::assertCount(11, $gateway->labels());
        foreach (array_keys($gateway->labels()) as $code) {
            self::assertFalse($gateway->available($code, 3));
            self::assertSame(['route' => 'quickpay_gateway/payment/redirect', 'params' => []],
                $gateway->prepare($cart, $code));
        }
        self::assertFalse($gateway->available('other', 4));
    }

    public function testBothKeysAndTheGatewayAreRequired(): void
    {
        foreach (['apikey', 'private_key'] as $setting) {
            self::assertFalse($this->provider($setting)->available('quickpay_googlepay', 4));
        }
        self::assertFalse($this->provider('', false)->available('quickpay_gateway', 4));
        $this->expectException(LocalizedException::class);
        $this->provider()->prepare($this->createStub(Quote::class), 'quickpay_gateway');
    }
}
