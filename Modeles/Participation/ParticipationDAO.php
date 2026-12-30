<?php

namespace Modeles\Participation;

use Modeles\Participation\Participation;
use Modeles\Util;

class ParticipationDAO
{
    public static function insert(string $licence, int $idRencontre, string $statut, string $poste): void
    {
        $stmt = Util::getPdo()->prepare('CALL AJOUTER_PARTICIPATION(:licence, :idRencontre, :statut, :poste)');

        $stmt->bindValue(':licence', $licence);
        $stmt->bindValue(':idRencontre', $idRencontre);
        $stmt->bindValue(':statut', $statut);
        $stmt->bindValue(':poste', $poste);

        $stmt->execute();
    }

    public static function update(string $licence, int $idRencontre, string $statut, string $poste, float $evaluation): void
    {
        $stmt = Util::getPdo()->prepare('CALL MODIFIER_PARTICIPATION(:licence, :idRencontre, :statut, :poste, :evaluation)');

        $stmt->bindValue(':licence', $licence);
        $stmt->bindValue(':idRencontre', $idRencontre);
        $stmt->bindValue(':statut', $statut);
        $stmt->bindValue(':poste', $poste);
        $stmt->bindValue(':evaluation', $evaluation);

        $stmt->execute();
    }

    public static function delete(string $licence, int $idRencontre): void
    {
        $stmt = Util::getPdo()->prepare('CALL SUPPRIMER_PARTICIPATION(:licence, :idRencontre)');

        $stmt->bindValue(':licence', $licence);
        $stmt->bindValue(':idRencontre', $idRencontre);

        $stmt->execute();
    }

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
}
