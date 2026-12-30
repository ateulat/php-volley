<?php

namespace Modeles\Participation;

class Participation
{
    private string $licence;
    private int $idRencontre;
    private string $statut;
    private string $poste;
    private ?float $evaluation;

    public function __construct(string $licence, int $idRencontre, string $statut, string $poste, ?float $evaluation)
    {
        $this->licence = $licence;
        $this->idRencontre = $idRencontre;
        $this->statut = $statut;
        $this->poste = $poste;
        $this->evaluation = $evaluation;
    }

    public function getLicence(): string
    {
        return $this->licence;
    }

    public function getIdRencontre(): int
    {
        return $this->idRencontre;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function getPoste(): string
    {
        return $this->poste;
    }

    public function getEvaluation(): ?float
    {
        return $this->evaluation;
    }
}
