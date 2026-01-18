<?php

namespace App\Helpers;

use Cryptomus\Api\Payment;
use Cryptomus\Api\RequestBuilderException;
use Illuminate\Support\Facades\Cache;

class CryptoMusHelper
{
    private Payment $payment;

    public function __construct()
    {
        $PAYMENT_KEY = config('core.cryptomus_payment_key');
        $MERCHANT_UUID = config('core.cryptomus_merchant_uuid');
        $this->payment = \Cryptomus\Api\Client::payment($PAYMENT_KEY, $MERCHANT_UUID);
    }

    public function createWallet($user_id, $currency = 'TRX', $network = 'TRON')
    {
        $env = config('app.env');
        return $this->payment->createWallet([
            'currency' => $currency,
            'network' => $network,
            'order_id' => "ADDLIKE-{$env}-{$currency}-{$network}-{$user_id}",
            'url_callback' => config('core.callback_cryptomus')
        ]);
    }

    /**
     * @throws RequestBuilderException
     */
    public function getServices()
    {
        $services = Cache::remember('cryptomus_services', 60 * 60 * 24, function () {
            return $this->payment->services();
        });
        $allowed_services = ['USDT', 'TRX', 'MATIC', 'BNB', 'USDC', 'DOGE', 'TON'];
        $not_allowed_networks = ['ETH', 'AVALANCHE'];
        $results = [];
        foreach ($services as $service) {
            if (in_array($service['currency'], $allowed_services) && $service['is_available'] && !in_array($service['network'], $not_allowed_networks)) {
                $results[$service['currency']][] = $service;
            }
        }
        return $results;
    }

    public function getService($currency, $network)
    {
        $services = $this->getServices();
        return collect($services[$currency])->firstWhere('network', $network);
    }
}
