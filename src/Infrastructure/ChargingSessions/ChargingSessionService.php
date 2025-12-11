<?php

namespace Eosvolt\Infrastructure\ChargingSessions;

use Eosvolt\Domain\ChargingSession\ChargingSession;
use Eosvolt\Domain\ChargingSession\ChargingSessionException;
use Eosvolt\Domain\ChargingSession\ChargingSessionStatus;
use Eosvolt\Infrastructure\Payments\PaymentService;
use Eosvolt\Infrastructure\Payments\StripeGateway;
use Eosvolt\Infrastructure\Payments\TCTPGateway;
use Money\Money;

class ChargingSessionService
{
    private PaymentService $paymentService;

    public function __construct()
    {
        $this->paymentService = new PaymentService(new StripeGateway(), new TCTPGateway());
    }

    /**
     * @param int $chargerId
     * @return ChargingSession
     * @throws ChargingSessionException
     */
    public function start(int $chargerId): ChargingSession
    {
        $paymentResult = $this->paymentService->authorizeForCharger($chargerId);

            if ($paymentResult['success']) {
                return new ChargingSession(
                    $chargerId,
                    ChargingSessionStatus::CHARGING,
                    $paymentResult['gateway']  // dynamically for both stripe and 2c2p
                );
            }

        throw new ChargingSessionException('Cannot start session!');
    }

    /**
     * @param int $chargerId
     * @param int $finalCost
     * @return ChargingSession
     * @throws ChargingSessionException
     */
    public function stop(int $chargerId, int $finalCost): ChargingSession
    {
        $paymentResult = $this->paymentService->captureForCharger($chargerId, Money::USD($finalCost));

            if ($paymentResult['success']) {
                return new ChargingSession(
                    $chargerId,
                    ChargingSessionStatus::FINISHED,
                    $paymentResult['gateway']  // dynamically for both stripe and 2c2p
                );
            }

        throw new ChargingSessionException('Cannot stop session!');
    }
}