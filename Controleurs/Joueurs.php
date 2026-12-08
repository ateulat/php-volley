<?php
require(__DIR__ . '/../Modeles/Joueurs/JoueurDAO.php');

class Joueurs
{
    public static function index()
    {
        ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Licence</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Numéro</th>
                    <th>Date de naissance</th>
                    <th>Taille</th>
                    <th>Poids</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $joueurs = new JoueurDAO()->selectAll();

                foreach ($joueurs as $index => $joueur) {
                    echo '<tr>';
                    echo '<td>' . $joueur->getLicence() . '</td>';
                    echo '<td>' . $joueur->getNom() . '</td>';
                    echo '<td>' . $joueur->getPrenom() . '</td>';
                    echo '<td>' . $joueur->getNumMaillot() . '</td>';
                    echo '<td>' . $joueur->getNaissance() . '</td>';
                    echo '<td>' . $joueur->getTaille() . '</td>';
                    echo '<td>' . $joueur->getPoids() . '</td>';
                    echo '<td>' . $joueur->getProfil() . '</td>';
                    echo '<td><a href="modifier.php?id=' . $joueur->getLicence() . '">Modifier</a></td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
        <?php
    }

    public static function ajout()
    {
        $vJoueurs = new JoueurDAO();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $licence = $_POST['licence'];
            $nom = strtoupper($_POST['nom']);
            $prenom = $_POST['prenom'];
            $numeroMaillot = $_POST['numeroMaillot'];
            $naissance = $_POST['naissance'];
            $taille = !empty($_POST['taille']) ? (int) $_POST['taille'] : null;
            $poids = !empty($_POST['poids']) ? (int) $_POST['poids'] : null;
            $profil = isset($_POST['profil']) ? strtoupper($_POST['profil']) : null;  

            if (
                empty($licence) || empty($nom) || empty($prenom) || empty($numeroMaillot) ||
                empty($naissance) || !isset($profil)
            ) {
                echo 'Veuillez remplir tous les champs nécessaires !';
                exit;
            }
                $vJoueurs->insert(
                    $licence,
                    $nom,
                    $prenom,
                    $numeroMaillot,
                    $naissance,
                    $taille,
                    $poids,
                    $profil
                );
                echo 'Ajout confirmé<br>';
                ?> <a href="index.php">Index</a> <?php
        } else {
            Joueurs::afficherForm('Ajouter le joueur');
        }
    }

    public static function afficherForm(string $objectif) { ?>
           <form action="ajouter.php" method="post">
        <div>
            <label for="licence">Numéro de licence</label>
            <input type="text" name="licence" id="licence">
        </div><br>
        <div>
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom">
        </div><br>
        <div>
            <label for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom">
        </div><br>
        <div>
            <label for="numeroMaillot">Numéro de maillot</label>
            <input type="text" name="numeroMaillot" id="numeroMaillot">
        </div><br>
        <div>
            <label for="naissance">Date de naissance</label>
            <input type="date" name="naissance" id="naissance">
        </div><br>
        <div>
            <label for="taille">Taille <i>(optionel)</i></label>
            <input type="number" name="taille" id="taille">
        </div><br>
        <div>
            <label for="poids">Poids <i>(optionel)</i></label>
            <input type="number" name="poids" id="poids">
        </div><br>
        <div>
            <label for="actif">Actif</label>
            <input type="radio" name="profil" id="actif" value="ACTIF">
            <label for="blesse">Blessé</label>
            <input type="radio" name="profil" id="blesse" value="BLESSE">
            <label for="suspendu">Suspendu</label>
            <input type="radio" name="profil" id="suspendu" value="SUSPENDU">
            <label for="absent">Absent</label>
            <input type="radio" name="profil" id="absent" value="ABSENT">
        </div><br>
        <div>
            <input type="reset" value="Réinitialiser"><br>
            <input type="submit" value="<?php echo $objectif?>">
        </div>
    </form>
    <?php

    }
}
?>