# KramKit Checkout for QuickPay

Use this optional module with KramKit Checkout 0.6.2 or a later 0.6 release and [QuickPay for Magento 2](https://packagist.org/packages/quickpay/magento2) 2.5.4 through 2.5.x. Magento creates the order first. The official gateway uses the checkout session to start its payment window and handles the payment result.

## Install with Composer

This release candidate is for staging and provider sandbox testing. From your staging Magento project root, install the exact candidate with Composer.

```sh
composer require 'kramkit/module-checkout-quickpay:0.1.0-rc.1'
```

## Store setup

1. Install `quickpay/magento2:~2.5.4`, enable `QuickPay_Gateway` and configure the merchant account in the provider module. Include the API key and private key for the store scope. Keep these values in the gateway settings.
2. Extract the adapter to `app/code/KramKit/CheckoutQuickPay`. Enable `KramKit_CheckoutQuickPay` alongside `KramKit_Checkout` and run the Magento setup and deployment steps.
3. Enable each payment method in QuickPay. Open **Sales → KramKit Checkout → Supported payment methods** for the same store view. Search for QuickPay and select only the methods supported by the merchant agreement.
4. Use the gateway test environment and verify the amount, currency, successful return, cancellation, callback and final order status for a guest and a signed-in shopper.

## Hosted options

The adapter recognizes the main QuickPay gateway and ten additional choices. Their Magento codes start with `quickpay_`.

| Payment option | Code suffix |
| --- | --- |
| QuickPay | `gateway` |
| MobilePay | `mobilepay` |
| Vipps | `vipps` |
| Klarna | `klarna` |
| PayPal | `paypal` |
| Apple Pay | `applepay` |
| Google Pay | `googlepay` |
| Swish | `swish` |
| Trustly | `trustly` |
| Anyday | `anyday` |
| ViaBill | `viabill` |

The provider and Magento determine eligibility for the device and cart. Wallets run on the hosted payment page. Test each wallet on a supported device, including domain registration where required. This module adds no express buttons, inline fields or storefront scripts. An order awaiting payment still needs confirmation from the provider.

## Third-party software

KramKit develops this extension independently. Product names identify compatible services and software. The trademarks belong to their respective owners. References to these products do not imply sponsorship or endorsement. The [MIT license](LICENSE) covers KramKit code. Each external package or service retains its own terms.
