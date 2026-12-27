<?php

namespace Modeles\Joueur;

class Joueur
{
    private string $licence;
    private string $nom;
    private string $prenom;
    private int $numeroMaillot;
    private string $naissance;
    private ?int $taille;
    private ?int $poids;
    private string $profil;

    public function __construct(
        string $licence,
        string $nom,
        string $prenom,
        int $numeroMaillot,
        string $naissance,
        ?int $taille,
        ?int $poids,
        string $profil
    ) {

        $this->licence = $licence;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->numeroMaillot = $numeroMaillot;
        $this->naissance = $naissance;
        $this->taille = $taille;
        $this->poids = $poids;
        $this->profil = $profil;
    }

    public function getLicence()
    {
        return $this->licence;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function getPrenom()
    {
        return $this->prenom;
    }

    public function getNumMaillot()
    {
        return $this->numeroMaillot;
    }

    public function getNaissance()
    {
        return $this->naissance;
    }

    public function getTaille()
    {
        return $this->taille;
    }

    public function getPoids()
    {
        return $this->poids;
    }

    public function getProfil()
    {
        return $this->profil;
    }
}
