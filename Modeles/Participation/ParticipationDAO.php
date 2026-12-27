<?php

namespace Modeles\Participation;

use Modeles\Participation\Participation;
use Modeles\Util;

class ParticipationDAO
{
    public static function insert() {}

    public static function update() {}

    public static function delete() {}

    public static function selectAll(): array
    {
        $stmt = Util::getPdo()->prepare('SELECT * FROM vParticipation');

        $stmt->execute();

        $tab = [];
        while ($row = $stmt->fetch()) {
            array_push($tab, new Participation($row['licence'], $row['idRencontre'], $row['statut'], $row['poste'], $row['evaluation']));
        }

        return $tab;
    }

    public static function selectOne(string $licence, int $idRencontre): ?Participation
    {
        $stmt = Util::getPdo()->prepare('SELECT * FROM vParticipation WHERE licence = :licence AND idRencontre = :idRencontre');

        $stmt->bindValue(':licence', $licence);
        $stmt->bindValue(':idRencontre', $idRencontre);

        $stmt->execute();

        if ($stmt->rowCount() == 0) {
            return null;
        }

        $row = $stmt->fetch();

        return new Participation($row['licence'], $row['idRencontre'], $row['statut'], $row['poste'], $row['evaluation']);
    }

    public static function selectMany(array $filtres): array
    {
        /* Cette ligne transforme $filtres
        (qui ressemble à : ['idRencontre' => 1, 'lieu' => 'DOMICILE'] par exemple)
        en la string : "idRencontre = 1 AND lieu = 'DOMICILE'" 
        pour pouvoir utiliser une map comme clause WHERE */
        $where = implode(' AND ', array_map(fn($clé, $valeur) => $clé . ' = ' . (is_numeric($valeur) ? $valeur : "'$valeur'"), array_keys($filtres), $filtres));

        $stmt = Util::getPdo()->prepare('SELECT * FROM vParticipation WHERE :clause');

        $stmt->bindValue(':clause', $where);

        $stmt->execute();

        $tab = [];
        while ($row = $stmt->fetch()) {
            array_push($tab, new Participation($row['licence'], $row['idRencontre'], $row['statut'], $row['poste'], $row['evaluation']));
        }

        return $tab;
    }
}
