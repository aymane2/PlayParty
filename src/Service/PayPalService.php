<?php

namespace App\Service;

use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;

class PayPalService
{
    private PayPalHttpClient $client;

    public function __construct()
    {
        $clientId = 'AaAEuNV0BU_VOXgYncUgQAcpnadu6mimQSyE69rEtSj-4MFL-nxz6NbWoMuDkjuRmSFhp6fm1XPUKH4S';
        $clientSecret = 'EM__IHRiS2CEKeKerrragKUXNPdQYwqV7yUBqX207np-Xdt-En3Ycx5OQ-n191Hs2zQonypmMvnmAuvp';
        $environment = new SandboxEnvironment($clientId, $clientSecret);
        $this->client = new PayPalHttpClient($environment);
    }

    public function createOrder($amount): object
    {
        $request = new OrdersCreateRequest();
        $request->prefer('return=representation');
        $request->body = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => [
                    'currency_code' => 'EUR',
                    'value' => $amount
                ]
            ]],
            'application_context' => [
                'cancel_url' => 'http://127.0.0.1:8000/payment/cancel',
                'return_url' => 'http://127.0.0.1:8000/payment/success'
            ]
        ];

        $response = $this->client->execute($request);
        return $response->result;
    }

    public function executePayment($orderId): object
    {
        $request = new OrdersCaptureRequest($orderId);
        $response = $this->client->execute($request);
        return $response->result;
    }
}
