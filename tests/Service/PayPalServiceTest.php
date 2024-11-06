<?php

namespace App\Tests\Service;

use App\Service\PayPalService;
use PHPUnit\Framework\TestCase;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;

class PayPalServiceTest extends TestCase
{
    private $paypalService;
    private $client;

    protected function setUp(): void
    {
        $environment = new SandboxEnvironment('clientId', 'clientSecret');
        $this->client = new PayPalHttpClient($environment);
        $this->paypalService = new PayPalService($this->client);
    }

    public function testCreateOrder()
    {
        $order = $this->paypalService->createOrder(100.0);
        $this->assertNotNull($order);
        $this->assertEquals(100.0, $order->purchase_units[0]->amount->value);
    }

    public function testExecutePayment()
    {
        $paymentResult = $this->paypalService->executePayment('test-order-id');
        $this->assertEquals('COMPLETED', $paymentResult->status);
    }
}
