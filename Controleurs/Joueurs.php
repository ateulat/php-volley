<?php
namespace Controleurs;

use Modeles\Joueurs\JoueurDAO;

class Joueurs
{
    public static function toUpper($string)
    {
        return mb_convert_case(trim($string), MB_CASE_UPPER, 'UTF-8');
    }

    public static function toTitle($string)
    {
        return mb_convert_case(trim($string), MB_CASE_TITLE, 'UTF-8');
    }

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
                    <th>Options</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $joueurs = JoueurDAO::selectAll();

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
                    echo '<td><a href="modifier.php?id=' . $joueur->getLicence() . '">Modifier</a> | 
                    <a href="supprimer.php?id=' . $joueur->getLicence() . '">Supprimer</a></td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table><br>

        <form action="ajouter.php">
            <input type="submit" value="Ajouter un joueur">
        </form>
        <p><a href="../accueil.html">Retour à l'accueil</a></p>
        <?php

    }

    public static function ajout()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $licence = $_POST['licence'];
            $nom = Joueurs::toUpper($_POST['nom']);
            $prenom = Joueurs::toUpper($_POST['prenom']);
            $numeroMaillot = $_POST['numeroMaillot'];
            $naissance = $_POST['naissance'];
            $taille = !empty($_POST['taille']) ? (int) $_POST['taille'] : null;
            $poids = !empty($_POST['poids']) ? (int) $_POST['poids'] : null;
            $profil = isset($_POST['profil']) ? Joueurs::toUpper($_POST['profil']) : null;

            JoueurDAO::insert(
                $licence,
                $nom,
                $prenom,
                $numeroMaillot,
                $naissance,
                $taille,
                $poids,
                $profil
            );
            header('Location: index.php');
        } else {
            Joueurs::afficherForm('ajouter.php', 'Ajouter le joueur');
        }
    }

    public static function suppression()
    {
        $licence = (string) $_GET['id'];
        $joueur = JoueurDAO::selectOne($licence);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['confirmer'])) {

                JoueurDAO::delete($licence);
                header('Location: index.php');
            }

            if (isset($_POST['annuler'])) {
                header('Location: index.php');
            }
        } else {

            echo 'Voulez-vous vraiment supprimer le joueur ' . $joueur->getPrenom() . ' ' .
                $joueur->getNom() . ' (' . $licence . ') ?';
            ?>
            <form action="supprimer.php?id=<?php echo $licence ?>" method="post">
                <input type="submit" name="confirmer" value="Oui, confirmer la suppression">
                <input type="submit" name="annuler" value="Non, revenir à l'index">
            </form>
            <?php
        }
    }

    public static function modification()
    {
        $licence = $_GET['id'];
        $ancienNom = JoueurDAO::selectOne($licence);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nom = Joueurs::toUpper($_POST['nom']);
            $prenom = Joueurs::toTitle($_POST['prenom']);
            $numeroMaillot = (int) $_POST['numeroMaillot'];
            $naissance = $_POST['naissance'];
            $taille = !empty($_POST['taille']) ? (int) $_POST['taille'] : null;
            $poids = !empty($_POST['poids']) ? (int) $_POST['poids'] : null;
            $profil = isset($_POST['profil']) ? Joueurs::toUpper($_POST['profil']) : null;

            JoueurDAO::update(
                $licence,
                $nom,
                $prenom,
                $numeroMaillot,
                $naissance,
                $taille,
                $poids,
                $profil
            );
            header('Location: index.php');
        } else {
            Joueurs::afficherForm(
                'modifier.php?id=' . $licence,
                'Modifier',
                $ancienNom->getLicence(),
                $ancienNom->getNom(),
                $ancienNom->getPrenom(),
                $ancienNom->getNumMaillot(),
                $ancienNom->getNaissance(),
                $ancienNom->getTaille(),
                $ancienNom->getPoids(),
                $ancienNom->getProfil()
            );
        }

    }

    public static function afficherForm(
        string $redirection,
        string $objectif,
        ?string $licence = null,
        ?string $nom = null,
        ?string $prenom = null,
        ?int $numeroMaillot = null,
        ?string $naissance = null,
        ?int $taille = null,
        ?int $poids = null,
        ?string $profil = 'ACTIF',
    ) { ?>
        <form action="<?php echo $redirection ?>" method="post">
            <div>
                <label for="licence">Numéro de licence</label>
                <input type="text" name="licence" id="licence" value="<?php echo $licence ?>" <?php echo isset($licence) ? 'disabled' : '' ?> required="true">
            </div><br>
            <div>
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="<?php echo $nom ?>" required="true">
            </div><br>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" value="<?php echo $prenom ?>" required="true">
            </div><br>
            <div>
                <label for="numeroMaillot">Numéro de maillot</label>
                <input type="text" name="numeroMaillot" id="numeroMaillot" value="<?php echo $numeroMaillot ?>" required="true">
            </div><br>
            <div>
                <label for="naissance">Date de naissance</label>
                <input type="date" name="naissance" id="naissance" value="<?php echo $naissance ?>" required="true">
            </div><br>
            <div>
                <label for="taille">Taille <i>(optionel)</i></label>
                <input type="number" name="taille" id="taille" value="<?php echo $taille ?>">
            </div><br>
            <div>
                <label for="poids">Poids <i>(optionel)</i></label>
                <input type="number" name="poids" id="poids" value="<?php echo $poids ?>">
            </div><br>
            <div>
                <label for="actif">Actif</label>
                <input type="radio" name="profil" id="actif" value="ACTIF" <?php echo $profil === 'ACTIF' ? 'checked' : '' ?>>

                <label for="blesse">Blessé</label>
                <input type="radio" name="profil" id="blesse" value="BLESSE" <?php echo $profil === 'BLESSE' ? 'checked' : '' ?>>

                <label for="suspendu">Suspendu</label>
                <input type="radio" name="profil" id="suspendu" value="SUSPENDU" <?php echo $profil === 'SUSPENDU' ? 'checked' : '' ?>>

                <label for="absent">Absent</label>
                <input type="radio" name="profil" id="absent" value="ABSENT" <?php echo $profil === 'ABSENT' ? 'checked' : '' ?>>
            </div><br>
            <div>
                <input type="reset" value="Réinitialiser"><br>
                <input type="submit" value="<?php echo $objectif ?>">
            </div>
        </form>
        <?php

    }
}
?>