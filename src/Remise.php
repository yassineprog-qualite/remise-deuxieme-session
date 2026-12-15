<?php

/**
 * Calcule le montant d'une remise (taux par défaut : 10 %).
 */
class Remise
{
    public float $remise;

    public function __construct(float $remise = 0.10)
    {
        $this->remise = $remise;
    }

    /**
     * Renvoie le montant de la remise appliquée à $montant.
     *
     * @throws InvalidArgumentException si le montant est négatif.
     */
    public function calcul(float $montant): float
    {
        if ($montant < 0) {
            throw new InvalidArgumentException('Le montant doit être positif.');
        }

        return round($montant * $this->remise, 2);
    }
}
