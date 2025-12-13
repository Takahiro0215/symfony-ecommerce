<?php

namespace App\Service;

use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class PayPalService
{
    private PayPalHttpClient $client;

    public function __construct(ParameterBagInterface $params)
    {
        $clientId = $params->get('paypal.client_id');
        $secret   = $params->get('paypal.secret');

        if (!$clientId || !$secret) {
            throw new \RuntimeException('PayPal credentials are missing');
        }

        $environment = new SandboxEnvironment($clientId, $secret);
        $this->client = new PayPalHttpClient($environment);
    }

    public function createOrder(float $total): string
    {
        $request = new OrdersCreateRequest();
        $request->prefer('return=representation');

        $request->body = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => [
                    'currency_code' => 'CAD',
                    'value' => number_format($total, 2, '.', '')
                ]
            ]],
            'application_context' => [
                'cancel_url' => 'http://127.0.0.1:8000/checkout/cancel',
                'return_url' => 'http://127.0.0.1:8000/checkout/success'
            ]
        ];

        $response = $this->client->execute($request);

        foreach ($response->result->links as $link) {
            if ($link->rel === 'approve') {
                return $link->href;
            }
        }

        throw new \RuntimeException('PayPal approval link not found');
    }
}