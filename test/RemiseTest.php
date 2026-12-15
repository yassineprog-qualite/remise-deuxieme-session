<?php

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Remise::class)]
class RemiseTest extends TestCase
{
    public function testLaRemiseParDefautEstDeDixPourcent(): void
    {
        $this->assertSame(0.10, (new Remise())->remise);
    }

    #[DataProvider('montants')]
    public function testCalculRenvoieDixPourcentDuMontant(float $montant, float $attendu): void
    {
        $this->assertSame($attendu, (new Remise())->calcul($montant));
    }

    public static function montants(): array
    {
        return [
            'montant entier'   => [250.0, 25.0],
            'montant a virgule' => [19.99, 2.0],
            'petit montant'    => [0.5, 0.05],
            'zero'             => [0.0, 0.0],
            'grand montant'    => [1234567.0, 123456.7],
        ];
    }

    public function testCalculRenvoieUnFloat(): void
    {
        $this->assertIsFloat((new Remise())->calcul(100));
    }

    public function testUnAutreTauxDeRemiseEstApplique(): void
    {
        $this->assertSame(20.0, (new Remise(0.20))->calcul(100));
    }

    public function testUnMontantNegatifEstRefuse(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Remise())->calcul(-5);
    }
}
