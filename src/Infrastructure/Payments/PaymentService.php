<?php

namespace Eosvolt\Infrastructure\Payments;

use Money\Money;

class PaymentService
{
    public function __construct(private StripeGateway $gateway, private TCTPGateway $tctp)
    {
        
    }

    /**
     * @param int $chargerId
     */
    public function authorizeForCharger(int $chargerId): array  // change bool to array return
    {
        //return $this->gateway->authorize(self::chargerPrices($chargerId));

        $amount = self::chargerPrices($chargerId);

        $result = $this->stripe->authorize("charger_$chargerId", $amount->getAmount() / 100);

        if (!$result['success'] && str_contains($result['error'] ?? '', 'exceeds Stripe')) {
            $result = $this->$tctp->authorize("charger_$chargerId", $amount->getAmount() / 100);
        }

        if ($result['success']) {
            $this->sessionGatewayMap[$chargerId] = [
                'gateway' => $result['gateway'],
                'auth_id' => $result['auth_id'],
            ];
        }

        return $result;
    }

    /**
     * @param int $chargerId
     * @param Money $amount
     */
    public function captureForCharger(int $chargerId, Money $amount): array  // change bool to array return
    {
        if (!isset($this->sessionGatewayMap[$chargerId])) {
            return ['success' => false, 'error' => 'No authorized session found'];
        }

        $gateway = $this->sessionGatewayMap[$chargerId]['gateway'];
        $authId = $this->sessionGatewayMap[$chargerId]['auth_id'];

        return match ($gateway) {
            'Stripe' => $this->stripe->capture($authId, $amount->getAmount() / 100),
            '2C2P' => $this->$tctp->capture($authId, $amount->getAmount() / 100),
            default => ['success' => false, 'error' => 'Unknown gateway']
        };
    }

    /**
     * @param int $chargerId
     * @return Money
     */
    private static function chargerPrices(int $chargerId): Money
    {
        return match($chargerId) {
            1, 2, 3 => Money::USD(1000),
            4, 5, 6 => Money::USD(2000),

        };
    }
}


