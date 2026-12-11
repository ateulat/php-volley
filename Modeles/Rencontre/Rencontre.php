<?php

namespace Modeles\Rencontre;

class Rencontre
{
    private ?int $idRencontre;
    private string $dateRencontre;
    private string $adversaire;
    private string $adresse;
    private string $lieu;
    private ?string $resultat;

    public function __construct(?int $idRencontre, string $dateRencontre, string $adversaire, string $adresse, string $lieu, ?string $resultat)
    {
        $this->idRencontre = $idRencontre;
        $this->dateRencontre = $dateRencontre;
        $this->adversaire = $adversaire;
        $this->adresse = $adresse;
        $this->lieu = $lieu;
        $this->resultat = $resultat;
    }

    public function getIdRencontre(): ?int
    {
        return $this->idRencontre;
    }

    public function getDateRencontre(): string
    {
        return $this->dateRencontre;
    }

    public function getAdversaire(): string
    {
        return $this->adversaire;
    }

    public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function getLieu(): string
    {
        return $this->lieu;
    }

    public function getResultat(): ?string
    {
        return $this->resultat;
    }
}
