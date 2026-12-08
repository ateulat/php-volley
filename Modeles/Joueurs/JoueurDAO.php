<?php
require (__DIR__ . '/../Util.php');
require (__DIR__ . '../Joueur.php');

class JoueurDAO {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Util::getPdo();
    }

    public function insert(int $licence, string $nom, string $prenom, int $numeroMaillot, 
    string $naissance, ?int $taille, ?int $poids, string $profil) {
        $stmt = $this->pdo->prepare('CALL AJOUTER_JOUEUR(:licence, :nom, :prenom, :num,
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

    public function update(int $licence, string $nom, string $prenom, int $numeroMaillot, 
    string $naissance, ?int $taille, ?int $poids, string $profil) {
        $stmt = $this->pdo->prepare('CALL MODIFIER_JOUEUR(:licence, :nom, :prenom, :num,
        :naissance, :taille, :poids, :profil');

        $stmt->bindValue(':licence', $licence);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':prenom', $prenom);
        $stmt->bindValue(':num', $numeroMaillot);
        $stmt->bindValue(':naissance', $naissance);
        $stmt->bindValue(':taille', $taille === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':poids', $poids === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':profil', $profil);

        $stmt->execute();
    }

    public function delete(int $licence) {
        $stmt = $this->pdo->prepare('CALL SUPPRIMER_JOUEUR(:licence)');

        $stmt->bindValue(':licence', $licence);

        $stmt->execute();
    }

    public function selectAll() {
        $stmt = $this->pdo->prepare('SELECT * FROM vJoueur');

        $stmt->execute();

        $tab = [];
        while ($row = $stmt->fetch()) {
            array_push($tab, new Joueur($row['licence'], $row['nom'], $row['prenom'], $row['numeroMaillot'],
            $row['naissance'], $row['taille'], $row['poids'], $row['profil']));
        }

        return $tab;
    }

    public function selectOne(int $licence) {
        $stmt = $this->pdo->prepare('SELECT * FROM vJoueur WHERE licence = :licence');

        $stmt->bindValue(':licence', $licence);

        $stmt->execute();

        return $stmt->fetch();
    }

    public function selectMany(string $where) {}
}
?>