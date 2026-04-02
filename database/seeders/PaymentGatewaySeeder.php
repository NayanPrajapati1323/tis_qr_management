<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use Illuminate\Database\Seeder;

class PaymentGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentGateway::truncate();
        $paymentMethods = [
            [
                'title' => 'Stripe',
                'name' => 'stripe',
                'config' => json_encode([
                    'secret_key' => 'REPLACED_STRIPE_SECRET_KEY',
                    'published_key' => 'REPLACED_STRIPE_PUBLISHABLE_KEY',
                ]),
                'mode' => 'test',
                'alias' => 'Stripe',
                'is_active' => true,
            ],
            [
                'title' => 'PayPal',
                'name' => 'paypal',
                'config' => json_encode([
                    'client_id' => 'REPLACED_PAYPAL_CLIENT_ID',
                    'client_secret' => 'REPLACED_PAYPAL_CLIENT_SECRET',
                ]),
                'mode' => 'test',
                'alias' => 'PayPal',
                'is_active' => true,
            ],
            [
                'title' => 'Razorpay',
                'name' => 'razorpay',
                'config' => json_encode([
                    'key' => 'REPLACED_RAZORPAY_KEY',
                    'secret' => 'REPLACED_RAZORPAY_SECRET',
                ]),
                'mode' => 'test',
                'alias' => 'Razorpay',
                'is_active' => true,
            ],
            [
                'title' => 'Paystack',
                'name' => 'paystack',
                'config' => json_encode([
                    'public_key' => 'REPLACED_PAYSTACK_PUBLIC_KEY',
                    'secret_key' => 'REPLACED_PAYSTACK_SECRET_KEY',
                    'machant_email' => '',
                ]),
                'mode' => 'test',
                'alias' => 'PayStack',
                'is_active' => true,
            ],
            [
                'title' => 'aamarPay',
                'name' => 'aamarpay',
                'config' => json_encode([
                    'store_id' => 'aamarpaytest',
                    'signature_key' => 'REPLACED_AAMARPAY_SIGNATURE_KEY',
                ]),
                'mode' => 'test',
                'alias' => 'AamarPay',
                'is_active' => true,
            ],
            [
                'title' => 'BKash',
                'name' => 'bKash',
                'config' => json_encode([
                    'username' => 'sandboxTokenizedUser02',
                    'password' => 'REPLACED_BKASH_PASSWORD',
                    'app_key' => 'REPLACED_BKASH_APP_KEY',
                    'app_secret_key' => 'REPLACED_BKASH_APP_SECRET_KEY',
                ]),
                'mode' => 'test',
                'alias' => 'Bkash',
                'is_active' => true,
            ],
            [
                'title' => 'PayTabs',
                'name' => 'paytabs',
                'config' => json_encode([
                    'base_url' => 'https://secure-global.paytabs.com',
                    'profile_id' => 'REPLACED_PAYTABS_PROFILE_ID',
                    'server_key' => 'REPLACED_PAYTABS_SERVER_KEY',
                    'currency' => 'USD',
                ]),
                'mode' => 'test',
                'alias' => 'PayTabs',
                'is_active' => false,
            ],
        ];

        PaymentGateway::insert($paymentMethods);
    }
}
