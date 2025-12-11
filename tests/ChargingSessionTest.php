<?php

use Eosvolt\App\ChargingSessionController;
use Eosvolt\Domain\ChargingSession\ChargingSessionStatus;
use Eosvolt\Infrastructure\ChargingSessions\ChargingSessionService;
use PHPUnit\Framework\TestCase;

class ChargingSessionTest extends TestCase
{
    public static function paymentGatewayProvider(): array
    {
        return [
            [
                'chargerId' => 1,
                'amount' => 1000,
                'gateway' => 'Stripe',
            ],
            [
                'chargerId' => 2, 
                'amount' => 1000, 
                'gateway' => 'Stripe'
            ],
            [
                'chargerId' => 3, 
                'amount' => 1000, 
                'gateway' => 'Stripe'
            ],
            [
                'chargerId' => 4,
                'amount' => 2000, 
                'gateway' => '2C2P',
            ],
            [
                'chargerId' => 5, 
                'amount' => 2000, 
                'gateway' => '2C2P'
            ],
            [
                'chargerId' => 6, 
                'amount' => 2000, 
                'gateway' => '2C2P'
            ],
        ];
    }

    /**
     * @test
     * @dataProvider paymentGatewayProvider
     */
    public function shouldStartSessionForCharger(array $data): void
    {
        $controller = new ChargingSessionController(new ChargingSessionService());
        $result = $controller->startSession($data['chargerId']);

        static::assertEquals($data['chargerId'], $result['charger_id']);
        static::assertEquals(ChargingSessionStatus::CHARGING, $result['status']);
        static::assertEquals($data['gateway'], $result['gateway']);
    }

    /**
     * @test
     * @dataProvider paymentGatewayProvider
     */
    public function shouldStopSessionForCharger(array $data): void
    {
        $controller = new ChargingSessionController(new ChargingSessionService());
        $result = $controller->stopSession($data['chargerId'], $data['amount']);

        static::assertEquals($data['chargerId'], $result['charger_id']);
        static::assertEquals(ChargingSessionStatus::FINISHED, $result['status']);
        static::assertEquals($data['gateway'], $result['gateway']);
    }

    /**
     * @test
     */
    public function shouldNotBeAbleStartSessionDueToTooHighPreAuthAmount(): void
    {
        $this->expectException(\Eosvolt\Domain\ChargingSession\ChargingSessionException::class);

        $controller = new ChargingSessionController(new ChargingSessionService());
        $controller->startSession(7); // chargerID over 6 for invalid
    }

    /**
     * @test
     */
    public function shouldFailForTooHighPayment(): void
    {
        $this->expectException(\Eosvolt\Domain\ChargingSession\ChargingSessionException::class);

        $controller = new ChargingSessionController(new ChargingSessionService());
        $controller->startSession(6); // 2C2P fails if you pass amount > 2000 in setup

        $controller->stopSession(6, 3000);  // stop session fail amount is over 2000 
    }


}