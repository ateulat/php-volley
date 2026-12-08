<?php

namespace Modeles\Rencontre;

use Modeles\Rencontre\Rencontre;
use Modeles\Util;

use PDO;

class RencontreDAO
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Util::getPdo();
    }

    public function insert(string $jour, ?string $heure, string $adversaire, string $lieu): int
    {
        $stmt = $this->pdo->prepare('CALL AJOUTER_RENCONTRE(:jour, :heure, :adversaire, :lieu)');

        $stmt->bindValue(':jour', $jour);
        $stmt->bindValue(':heure', $heure, $heure === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':adversaire', $adversaire);
        $stmt->bindValue(':lieu', $lieu);

        $stmt->execute();

        $id = (int) $stmt->fetchColumn();
        $stmt->closeCursor();
        return $id;
    }

    public function update(int $idRencontre, string $jour, ?string $heure, string $adversaire, string $lieu): void
    {
        $stmt = $this->pdo->prepare('CALL MODIFIER_RENCONTRE(:idRencontre, :jour, :heure, :adversaire, :lieu)');

        $stmt->bindValue(':idRencontre', $idRencontre);
        $stmt->bindValue(':jour', $jour);
        $stmt->bindValue(':heure', $heure, $heure === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':adversaire', $adversaire);
        $stmt->bindValue(':lieu', $lieu);

        $stmt->execute();
    }

    public function delete(int $idRencontre): void
    {
        $stmt = $this->pdo->prepare('CALL SUPPRIMER_RENCONTRE(:idRencontre)');

        $stmt->bindValue(':idRencontre', $idRencontre);

        $stmt->execute();
    }

    public function selectAll(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM vRencontre');

        $stmt->execute();

        $tab = [];
        while ($row = $stmt->fetch()) {
            array_push($tab, new Rencontre($row['idRencontre'], $row['jour'], $row['heure'], $row['adversaire'], $row['lieu']));
        }

        return $tab;
    }

    public function selectOne(int $idRencontre) {}

    public function selectMany(string $where) {}
}
