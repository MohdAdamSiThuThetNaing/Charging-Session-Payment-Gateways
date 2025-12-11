<?php

namespace Eosvolt\Infrastructure\Payments;

use Eosvolt\Domain\Payments\GatewayInterface;
use Money\Money;

class StripeGateway implements GatewayInterface
{
    public function authorize(Money $money): array
    {
        if($money->lessThanOrEqual(Money::USD(1000))){

            return [
                'success' => true,
                'auth_id' => 'stripe_' . uniqid(),
                'gateway' => 'Stripe',
            ];
        }
        
        return [
            'success' => false,
            'error' => 'Amount exceeds Stripe authorization limit 10 USD',
            'gateway' => 'Stripe',
        ];
    }

    public function capture(Money $money): bool
    {
        return true;
    }
}