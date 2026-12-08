<?php

namespace Modeles\Rencontre;

class Rencontre
{
    private ?int $idRencontre;
    private string $jour;
    private ?string $heure;
    private string $adversaire;
    private string $lieu;

    public function __construct(?int $idRencontre, string $jour, ?string $heure, string $adversaire, string $lieu)
    {
        $this->idRencontre = $idRencontre;
        $this->jour = $jour;
        $this->heure = $heure;
        $this->adversaire = $adversaire;
        $this->lieu = $lieu;
    }

    public function getIdRencontre(): ?int
    {
        return $this->idRencontre;
    }

    public function getJour(): string
    {
        return $this->jour;
    }

    public function getHeure(): ?string
    {
        return $this->heure;
    }

    public function getAdversaire(): string
    {
        return $this->adversaire;
    }

    public function getLieu(): string
    {
        return $this->lieu;
    }
}
