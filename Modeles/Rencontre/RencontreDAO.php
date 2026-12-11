<?php

namespace Modeles\Rencontre;

use Modeles\Rencontre\Rencontre;
use Modeles\Util;

class RencontreDAO
{
    public static function insert(string $dateRencontre, string $adversaire, string $adresse, string $lieu): int
    {
        $stmt = Util::getPdo()->prepare('CALL AJOUTER_RENCONTRE(:dateRencontre, :adversaire, :adresse, :lieu)');

        $stmt->bindValue(':dateRencontre', $dateRencontre);
        $stmt->bindValue(':adversaire', $adversaire);
        $stmt->bindValue(':adresse', $adresse);
        $stmt->bindValue(':lieu', $lieu);

        $stmt->execute();

        $id = (int) $stmt->fetchColumn();
        $stmt->closeCursor();
        return $id;
    }

    public static function update(int $idRencontre, string $dateRencontre, string $adversaire, string $adresse, string $lieu, ?string $resultat): void
    {
        $stmt = Util::getPdo()->prepare('CALL MODIFIER_RENCONTRE(:idRencontre, :dateRencontre, :adversaire, :adresse, :lieu, :resultat)');

        $stmt->bindValue(':idRencontre', $idRencontre);
        $stmt->bindValue(':dateRencontre', $dateRencontre);
        $stmt->bindValue(':adversaire', $adversaire);
        $stmt->bindValue(':adresse', $adresse);
        $stmt->bindValue(':lieu', $lieu);
        $stmt->bindValue(':resultat', $resultat);

        $stmt->execute();
    }

    public static function delete(int $idRencontre): void
    {
        $stmt = Util::getPdo()->prepare('CALL SUPPRIMER_RENCONTRE(:idRencontre)');

        $stmt->bindValue(':idRencontre', $idRencontre);

        $stmt->execute();
    }

    public static function selectAll(): array
    {
        $stmt = Util::getPdo()->prepare('SELECT * FROM vRencontre');

        $stmt->execute();

        $tab = [];
        while ($row = $stmt->fetch()) {
            array_push($tab, new Rencontre($row['idRencontre'], $row['dateRencontre'], $row['adversaire'], $row['adresse'], $row['lieu'], $row['resultat']));
        }

        return $tab;
    }

    public static function selectOne(int $idRencontre): ?Rencontre
    {
        $stmt = Util::getPdo()->prepare('SELECT * FROM vRencontre WHERE idRencontre = :idRencontre');

        $stmt->bindValue(':idRencontre', $idRencontre);

        $stmt->execute();

        if ($stmt->rowCount() == 0) {
            return null;
        }

        $row = $stmt->fetch();

        return new Rencontre($row['idRencontre'], $row['dateRencontre'], $row['adversaire'], $row['adresse'], $row['lieu'], $row['resultat']);
    }

    public static function selectMany(array $filtres): array
    {
        /* Cette ligne transforme $filtres
        (qui ressemble à : ['idRencontre' => 1, 'lieu' => 'DOMICILE'] par exemple)
        en la string : "idRencontre = 1 AND lieu = 'DOMICILE'" 
        pour pouvoir utiliser une map comme clause WHERE */
        $where = implode(' AND ', array_map(fn($clé, $valeur) => $clé . ' = ' . (is_numeric($valeur) ? $valeur : "'$valeur'"), array_keys($filtres), $filtres));

        $stmt = Util::getPdo()->prepare('SELECT * FROM vRencontre WHERE :clause');

        $stmt->bindValue(':clause', $where);

        $stmt->execute();

        $tab = [];
        while ($row = $stmt->fetch()) {
            array_push($tab, new Rencontre($row['idRencontre'], $row['dateRencontre'], $row['adversaire'], $row['adresse'], $row['lieu'], $row['resultat']));
        }

        return $tab;
    }
}
