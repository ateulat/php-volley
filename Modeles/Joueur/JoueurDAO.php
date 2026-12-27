<?php

namespace Modeles\Joueur;

use Modeles\Util;
use Modeles\Joueur\Joueur;
use PDO;

class JoueurDAO
{

    public static function insert(
        string $licence,
        string $nom,
        string $prenom,
        int $numeroMaillot,
        string $naissance,
        ?int $taille,
        ?int $poids,
        string $profil
    ) {
        $stmt = Util::getPdo()->prepare('CALL AJOUTER_JOUEUR(:licence, :nom, :prenom, :num,
        :naissance, :taille, :poids, :profil)');

        $stmt->bindValue(':licence', $licence);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':prenom', $prenom);
        $stmt->bindValue(':num', $numeroMaillot);
        $stmt->bindValue(':naissance', $naissance);
        $stmt->bindValue(':taille', $taille, $taille === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':poids', $poids, $poids === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':profil', $profil);

        $stmt->execute();
    }

    public static function update(
        string $licence,
        string $nom,
        string $prenom,
        int $numeroMaillot,
        string $naissance,
        ?int $taille,
        ?int $poids,
        string $profil
    ) {
        $stmt = Util::getPDO()->prepare('CALL MODIFIER_JOUEUR(:licence, :nom, :prenom, :num,
        :naissance, :taille, :poids, :profil)');

        $stmt->bindValue(':licence', $licence);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':prenom', $prenom);
        $stmt->bindValue(':num', $numeroMaillot);
        $stmt->bindValue(':naissance', $naissance);
        $stmt->bindValue(':taille', $taille, $taille === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':poids', $poids, $poids === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':profil', $profil);

        $stmt->execute();
    }

    public static function delete(string $licence)
    {
        $stmt = Util::getPDO()->prepare('CALL SUPPRIMER_JOUEUR(:licence)');

        $stmt->bindValue(':licence', $licence);

        $stmt->execute();
    }

    public static function selectAll()
    {
        $stmt = Util::getPDO()->prepare('SELECT * FROM vJoueur');

        $stmt->execute();

        $tab = [];
        while ($row = $stmt->fetch()) {
            array_push($tab, new Joueur(
                $row['licence'],
                $row['nom'],
                $row['prenom'],
                $row['numeroMaillot'],
                $row['naissance'],
                $row['taille'],
                $row['poids'],
                $row['profil']
            ));
        }

        return $tab;
    }

    public static function selectOne(string $licence)
    {
        $stmt = Util::getPDO()->prepare('SELECT * FROM vJoueur WHERE licence = :licence');

        $stmt->bindValue(':licence', $licence);

        $stmt->execute();

        $row = $stmt->fetch();

        return new Joueur(
            $row['licence'],
            $row['nom'],
            $row['prenom'],
            $row['numeroMaillot'],
            $row['naissance'],
            $row['taille'],
            $row['poids'],
            $row['profil']
        );
    }

    public static function selectMany(string $where) {}
}
