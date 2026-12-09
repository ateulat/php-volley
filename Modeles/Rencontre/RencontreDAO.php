<?php

namespace Modeles\Rencontre;

use Modeles\Rencontre\Rencontre;
use Modeles\Util;

use PDO;

class RencontreDAO
{
    public static function insert(string $jour, ?string $heure, string $adversaire, string $lieu): int
    {
        $stmt = Util::getPdo()->prepare('CALL AJOUTER_RENCONTRE(:jour, :heure, :adversaire, :lieu)');

        $stmt->bindValue(':jour', $jour);
        $stmt->bindValue(':heure', $heure, $heure === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':adversaire', $adversaire);
        $stmt->bindValue(':lieu', $lieu);

        $stmt->execute();

        $id = (int) $stmt->fetchColumn();
        $stmt->closeCursor();
        return $id;
    }

    public static function update(int $idRencontre, string $jour, ?string $heure, string $adversaire, string $lieu): void
    {
        $stmt = Util::getPdo()->prepare('CALL MODIFIER_RENCONTRE(:idRencontre, :jour, :heure, :adversaire, :lieu)');

        $stmt->bindValue(':idRencontre', $idRencontre);
        $stmt->bindValue(':jour', $jour);
        $stmt->bindValue(':heure', $heure, $heure === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':adversaire', $adversaire);
        $stmt->bindValue(':lieu', $lieu);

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
            array_push($tab, new Rencontre($row['idRencontre'], $row['jour'], $row['heure'], $row['adversaire'], $row['lieu']));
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

        return new Rencontre($row['idRencontre'], $row['jour'], $row['heure'], $row['adversaire'], $row['lieu']);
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
            array_push($tab, new Rencontre($row['idRencontre'], $row['jour'], $row['heure'], $row['adversaire'], $row['lieu']));
        }

        return $tab;
    }
}
