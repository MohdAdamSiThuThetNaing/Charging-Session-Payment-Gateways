<?php

namespace Eosvolt\Infrastructure\Payments;

use Eosvolt\Domain\Payments\GatewayInterface;
use Money\Money;

class TCTPGateway implements GatewayInterface
{
    public function authorize(Money $money): array
    {
        if ($money->greaterThan(Money::USD(1000)) && $money->lessThanOrEqual(Money::USD(2000))) {
            return [
                'success' => true,
                'auth_id' => '2c2p_' . uniqid(),
                'gateway' => '2C2P',
            ];
        }

        return [
            'success' => false,
            'error' => 'Amount exceeds 2C2P authorization limit 20 USD',
            'gateway' => '2C2P',
        ];
    }

    public function capture(Money $money): bool
    {
        return true;
    }
}
