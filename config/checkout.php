<?php

use Nezasa\Checkout\Insurances\Providers\Ergo\ErgoInsurance;
use Nezasa\Checkout\Insurances\Providers\HanseMerkur\HanseMerkurInsurance;
use Nezasa\Checkout\Payments\Gateways\Adyen\AdyenWidgetGateway;
use Nezasa\Checkout\Payments\Gateways\Computop\ComputopGateway;
use Nezasa\Checkout\Payments\Gateways\Computop\ComputopTokenGateway;
use Nezasa\Checkout\Payments\Gateways\Credit2000\Credit2000Gateway;
use Nezasa\Checkout\Payments\Gateways\Invoice\InvoiceGateway;
use Nezasa\Checkout\Payments\Gateways\Oppwa\OppwaWidgetGateway;
use Nezasa\Checkout\Payments\Gateways\Stripe\StripeGateway;

return [

    'distribution' => [
        'max_child_age' => env('MAC_CHILD_CHECKOUT_AGE', 17),
    ],

    /**
     * All the configuration options for the Nezasa API is defined here.
     */
    'nezasa' => [
        'ibe_base_url' => trim(env('CHECKOUT_NEZASA_IBE_BASE_URL', 'https://milzercheckout-ibe.stg.tripbuilder.app/test/cms/milzercheckout')),
        'base_url' => trim(env('CHECKOUT_NEZASA_BASE_URL', 'https://api.tripbuilder.app')),
        'username' => env('CHECKOUT_NEZASA_USERNAME', 'must_be_set_in_env'),
        'password' => env('CHECKOUT_NEZASA_PASSWORD', 'must_be_set_in_env'),

        /**
         * Show the checkout in the brand colour of the client's TripBuilder, which is "theme.colors.primary"
         * of the IBE's theme settings. The IBE is the base URL with "-ibe" added to its subdomain, so for
         * https://gowayb2c.tripbuilder.app the colour is read from
         * https://gowayb2c-ibe.tripbuilder.app/theming-service/v1/theme-settings and cached for an hour.
         * When it is disabled, or the colour cannot be read, the checkout shows its default blue.
         */
        'theme' => [
            'enabled' => (bool) env('CHECKOUT_NEZASA_THEME_ENABLED', false),
        ],
    ],

    /**
     * Contact support mailto target. Set CHECKOUT_CONTACT_SUPPORT_EMAIL (e.g. support@example.com).
     * Used wherever "Contact support" appears in checkout views.
     */
    'contact_support' => [
        'email' => env('CHECKOUT_CONTACT_SUPPORT_EMAIL', 'contact@nezasa.com'),
    ],

    /**
     * A checkout is bound to the browser that uses it. The browser holds a key in a cookie, and its
     * hash is stored in the checkout data. While the key is valid, every other browser is kept out.
     * The key expires after "ttl" minutes without any activity and is extended by every activity,
     * after which the next browser may start the checkout over with empty customer data.
     *
     * Enable "restore_always" to show the data to everyone who opens the checkout link,
     * which is only safe once checkout users are authenticated.
     */
    'customer_data' => [
        'restore_always' => (bool) env('CHECKOUT_RESTORE_CUSTOMER_DATA', false),
        'ttl' => (int) env('CHECKOUT_CUSTOMER_DATA_TTL', 120),
    ],

    /**
     * The minutes a payment may take, used for the payment page link, the Stripe Checkout Session
     * (Stripe accepts 30 to 1440), how long the rest payment result is shown, and how long other
     * browsers are kept out of a checkout after a payment started.
     * Keep it shorter than "customer_data.ttl", so the owner is never kept out of its own payment.
     */
    'payment_ttl' => (int) env('CHECKOUT_PAYMENT_TTL', 60),

    'countries' => [
        'prioritized_iso_codes' => explode(',', env('CHECKOUT_PRIORITIZED_COUNTRY_CODES', '')),
        'prioritized_fields' => explode(',', env('CHECKOUT_PRIORITIZED_COUNTRY_FIELDS', '')),
    ],

    'integrations' => [
        'oppwa' => [
            'active' => (bool) env('CHECKOUT_WIDGET_OPPWA_ACTIVE', false),
            'name' => env('CHECKOUT_WIDGET_OPPWA_NAME', 'oppwa'),
            'base_url' => env('CHECKOUT_WIDGET_OPPWA_BASE_URL', 'https://eu-test.oppwa.com'),
            'entity_id' => env('CHECKOUT_WIDGET_OPPWA_ENTITY_ID', 'must_be_set_in_env'),
            'token' => env('CHECKOUT_WIDGET_OPPWA_TOKEN', 'must_be_set_in_env'),
            'successful_result_code' => env('CHECKOUT_WIDGET_OPPWA_SUCCESSFUL_RESULT_CODE', '000.000.000'),
        ],
        'invoice' => [
            'active' => (bool) env('CHECKOUT_WIDGET_INVOICE_ACTIVE', false),
            'name' => env('CHECKOUT_WIDGET_INVOICE_NAME', 'Invoice'),
        ],
        'stripe' => [
            'active' => (bool) env('CHECKOUT_STRIPE_ACTIVE', false),
            'name' => env('CHECKOUT_STRIPE_NAME', 'Stripe'),
            'secret_key' => env('CHECKOUT_STRIPE_SECRET_KEY', 'test'),
        ],
        'computop' => [
            'active' => (bool) env('CHECKOUT_COMPUTOP_ACTIVE', false),
            'test_mode' => (bool) env('CHECKOUT_COMPUTOP_TEST_MODE', false),
            'name' => env('CHECKOUT_COMPUTOP_NAME', 'Computop'),
            'base_url' => env('CHECKOUT_COMPUTOP_BASE_URL', 'https://www.computop-paygate.com/api/v1'),
            'username' => env('CHECKOUT_COMPUTOP_USERNAME', 'must_be_set_in_env'),
            'password' => env('CHECKOUT_COMPUTOP_PASSWORD', 'must_be_set_in_env'),
        ],
        'computop_token' => [
            'active' => (bool) env('CHECKOUT_COMPUTOP_TOKEN_ACTIVE', false),
            'name' => env('CHECKOUT_COMPUTOP_TOKEN_NAME', 'Computop - Token'),
        ],
        /**
         * Credit2000 hosted payment page (SOAP ASMX).
         *
         * Keep CHECKOUT_CREDIT2000_ACTIVE=false until vendor/company keys are configured
         * and an end-to-end booking has been verified on staging.
         *
         * prepare_action_type:
         * - "5" = approval only (required: authorize → book → CreditXML capture)
         * - any other value (including "4" page charge and "2" test) is rejected
         */
        'credit2000' => [
            'active' => (bool) env('CHECKOUT_CREDIT2000_ACTIVE', false),
            'name' => env('CHECKOUT_CREDIT2000_NAME', 'Credit2000'),
            'base_url' => env('CHECKOUT_CREDIT2000_BASE_URL', 'https://www.credit2000.co.il/pci_emv_ver4/wcf/wscredit2000.asmx'),
            'vendor_name' => env('CHECKOUT_CREDIT2000_VENDOR_NAME', 'must_be_set_in_env'),
            'company_key' => env('CHECKOUT_CREDIT2000_COMPANY_KEY', 'must_be_set_in_env'),
            'lang' => env('CHECKOUT_CREDIT2000_LANG', 'he'),
            'prepare_action_type' => env('CHECKOUT_CREDIT2000_PREPARE_ACTION_TYPE', '5'),
            'purchase_type' => env('CHECKOUT_CREDIT2000_PURCHASE_TYPE', '1'),
        ],
        /**
         * Adyen Drop-in (sessions flow). The payment is only authorized in the Drop-in, and it is
         * captured after the booking succeeded or reversed when the booking failed.
         *
         * Every currency is paid with its own credentials, set in the environment variables
         * CHECKOUT_ADYEN_{CURRENCY}_MERCHANT_ACCOUNT, CHECKOUT_ADYEN_{CURRENCY}_API_KEY and
         * CHECKOUT_ADYEN_{CURRENCY}_CLIENT_KEY, e.g. CHECKOUT_ADYEN_EUR_API_KEY. Another currency only
         * needs its variables. A payment in a currency without credentials throws an exception, unless
         * "use_default_credentials" is enabled, which pays it with the "default" credentials instead.
         */
        'adyen' => [
            'active' => (bool) env('CHECKOUT_ADYEN_ACTIVE', false),
            'name' => env('CHECKOUT_ADYEN_NAME', 'Adyen'),
            // "test", or the region of the live account: "live", "live-us", "live-au", "live-nea" or "live-in".
            // A currency may set its own in CHECKOUT_ADYEN_{CURRENCY}_ENVIRONMENT.
            'environment' => env('CHECKOUT_ADYEN_ENVIRONMENT', 'test'),
            // Only for live: the prefix in the Customer Area under Developers > API URLs.
            // A currency may set its own in CHECKOUT_ADYEN_{CURRENCY}_LIVE_URL_PREFIX.
            'live_url_prefix' => env('CHECKOUT_ADYEN_LIVE_URL_PREFIX'),
            // Comma-separated payment method types, e.g. "scheme,applepay,googlepay". Empty offers all enabled in Adyen.
            'allowed_payment_methods' => array_values(array_filter(array_map(trim(...), explode(',', (string) env('CHECKOUT_ADYEN_ALLOWED_PAYMENT_METHODS', ''))))),
            // The two-letter country code for shoppers whose contact has no country, e.g. "DE", as Apple Pay needs one.
            'country_code' => env('CHECKOUT_ADYEN_COUNTRY_CODE'),
            // The credentials of every currency that has a CHECKOUT_ADYEN_{CURRENCY}_MERCHANT_ACCOUNT variable.
            'merchant_accounts' => (static function (): array {
                $accounts = [];

                foreach (array_keys([...getenv(), ...$_ENV, ...$_SERVER]) as $name) {
                    if (is_string($name) && preg_match('/^CHECKOUT_ADYEN_([A-Z]{3})_MERCHANT_ACCOUNT$/', $name, $matches) === 1) {
                        $prefix = "CHECKOUT_ADYEN_{$matches[1]}_";

                        $accounts[$matches[1]] = [
                            'merchant_account' => env($prefix.'MERCHANT_ACCOUNT'),
                            'api_key' => env($prefix.'API_KEY'),
                            'client_key' => env($prefix.'CLIENT_KEY'),
                            'environment' => env($prefix.'ENVIRONMENT'),
                            'live_url_prefix' => env($prefix.'LIVE_URL_PREFIX'),
                        ];
                    }
                }

                ksort($accounts);

                return $accounts;
            })(),
            // For a currency without credentials: false throws an exception, true uses the default credentials.
            'use_default_credentials' => (bool) env('CHECKOUT_ADYEN_USE_DEFAULT_CREDENTIALS', false),
            'default' => [
                'merchant_account' => env('CHECKOUT_ADYEN_MERCHANT_ACCOUNT'),
                'api_key' => env('CHECKOUT_ADYEN_API_KEY'),
                'client_key' => env('CHECKOUT_ADYEN_CLIENT_KEY'),
            ],
            // Adyen Web is loaded from Adyen's CDN, so update the integrity hashes together with the version.
            'web' => [
                'version' => '6.46.0',
                'script_integrity' => 'sha384-BWFAwV8ndpuOuMAiAu2fKA0Vj2lSBNRCVBKIV2K7G6hRT7+0CaXiFYZxkDgfwY7r',
                'style_integrity' => 'sha384-iqhFsakyeWB88YbaGEhZMvY6gJnakKalS52WEM1jya1sN8udUMNyKpfouOSmYVy/',
            ],
        ],
        'passolution' => [
            'active' => (bool) env('CHECKOUT_PASSOLUTION_ACTIVE', false),
            'base_url' => env('CHECKOUT_PASSOLUTION_BASE_URL', 'https://api.passolution.eu/api/v2'),
            'token' => env('CHECKOUT_PASSOLUTION_TOKEN', ''),
        ],
    ],

    'insurance' => [
        'vertical' => [
            'active' => (bool) env('CHECKOUT_VERTICAL_INSURACNE_ACTIVE', false),
            'name' => env('CHECKOUT_VERTICAL_INSURACNE_NAME', 'Vertical Insurance'),
            'connected_account_id' => env('CHECKOUT_VERTICAL_INSURANCE_CONNECTED_ACCOUNT_ID', 'must_be_set_in_env'),
            'username' => env('CHECKOUT_VERTICAL_INSURANCE_USERNAME', 'must_be_set_in_env'),
            'password' => env('CHECKOUT_VERTICAL_INSURANCE_PASSWORD', 'must_be_set_in_env'),
        ],

        'hanse_merkur' => [
            'active' => (bool) env('CHECKOUT_HANSE_MERKUR_INSURANCE_ACTIVE', false),
            'name' => env('CHECKOUT_HANSE_MERKUR_INSURANCE_NAME', 'Hanse Merkur'),
            'logo' => env('CHECKOUT_HANSE_MERKUR_INSURANCE_LOGO'),
            'offers_base_url' => env('CHECKOUT_HANSE_MERKUR_INSURANCE_OFFERS_BASE_URL', 'https://api-fbt.hmrv.de/rest'),
            'payment_base_url' => env('CHECKOUT_HANSE_MERKUR_INSURANCE_PAYMENT_BASE_URL', 'https://payment-test.hmrv.de/rest'),
            'username' => env('CHECKOUT_HANSE_MERKUR_INSURANCE_USERNAME', 'must_be_set_in_env'),
            'password' => env('CHECKOUT_HANSE_MERKUR_INSURANCE_PASSWORD', 'must_be_set_in_env'),
            'api_key' => env('CHECKOUT_HANSE_MERKUR_INSURANCE_API_KEY', 'must_be_set_in_env'),
            'requester_id' => env('CHECKOUT_HANSE_MERKUR_INSURANCE_REQUESTER_ID', 'must_be_set_in_env'),
            'partner_id' => env('CHECKOUT_HANSE_MERKUR_INSURANCE_PARTNER_ID', 'must_be_set_in_env'),
        ],

        /**
         * ERGO / ERV eSoap (SOAP 1.1). WSDL ships with the package next to ErgoConnector.
         *
         * Defaults target the public ERV test gateway; override via env in production.
         */
        'ergo' => [
            'active' => (bool) env('CHECKOUT_ERGO_INSURANCE_ACTIVE', false),
            'name' => env('CHECKOUT_ERGO_INSURANCE_NAME', 'Ergo'),
            'logo' => env('CHECKOUT_ERGO_INSURANCE_LOGO'),
            'base_url' => env('CHECKOUT_ERGO_INSURANCE_BASE_URL', 'https://egate2.erv.de/esc201909/ESCConnector'),
            'crs' => env('CHECKOUT_ERGO_INSURANCE_CRS', 'must_be_set_in_env'),
            'crs_agency' => env('CHECKOUT_ERGO_INSURANCE_CRS_AGENCY', 'must_be_set_in_env'),
            'initiator' => env('CHECKOUT_ERGO_INSURANCE_INITIATOR', 'customer'),
            'agent' => env('CHECKOUT_ERGO_INSURANCE_AGENT', 'customer'),
            'locale_country' => env('CHECKOUT_ERGO_INSURANCE_LOCALE_COUNTRY', 'DE'),
            'locale_language' => env('CHECKOUT_ERGO_INSURANCE_LOCALE_LANGUAGE', 'de'),
            'locale_currency' => env('CHECKOUT_ERGO_INSURANCE_LOCALE_CURRENCY', 'EUR'),
            'list_type' => env('CHECKOUT_ERGO_INSURANCE_LIST_TYPE', 'DE_STANDARD'),
            'auto_quote' => (bool) env('CHECKOUT_ERGO_INSURANCE_AUTO_QUOTE', true),
            'echo_token' => env('CHECKOUT_ERGO_INSURANCE_ECHO_TOKEN'),
            'transaction_context' => env('CHECKOUT_ERGO_INSURANCE_TRANSACTION_CONTEXT'),
        ],
    ],

    'payment' => [
        OppwaWidgetGateway::class,
        InvoiceGateway::class,
        StripeGateway::class,
        ComputopGateway::class,
        ComputopTokenGateway::class,
        Credit2000Gateway::class,
        AdyenWidgetGateway::class,
    ],

    'insurance_provider' => [
        HanseMerkurInsurance::class,
        ErgoInsurance::class,
    ],

    'term_limit' => (int) env('CHECKOUT_TERM_LIMIT', 600),

    'fake_calls' => env('CHECKOUT_FAKE_NEZASA_CALLS', false),
];
