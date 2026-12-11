<?php

namespace Controleurs;

use Modeles\Rencontre\RencontreDAO;

class Rencontres
{
    public static function index(): void
    {
?>
        <table border="1">
            <thead>
                <tr>
                    <th>Jour</th>
                    <th>Heure</th>
                    <th>Adversaire</th>
                    <th>Lieu</th>
                    <th>Options</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rencontres = RencontreDAO::selectAll();

                foreach ($rencontres as $rencontre) {
                    echo '<tr>';
                    echo '<td>' . $rencontre->getJour() . '</td>';
                    echo '<td>' . $rencontre->getHeure() . '</td>';
                    echo '<td>' . $rencontre->getAdversaire() . '</td>';
                    echo '<td>' . $rencontre->getLieu() . '</td>';
                    echo '<td><a href="modifier.php?idRencontre=' . $rencontre->getIdRencontre() . '">Modifier</a> | <a href="supprimer.php?idRencontre=' . $rencontre->getIdRencontre() . '">Supprimer</a></td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>

        <p><a href="ajouter.php">Ajouter une rencontre</a></p>
        <p><a href="../accueil.html">Retour à l'accueil</a></p>
        <?php
    }

    public static function ajouter(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['jour']) || empty($_POST['adversaire']) || empty($_POST['lieu'])) {
                // Afficher une page d'erreur ou redirection ? -> Demander à Jo
                exit();
            }

            RencontreDAO::insert(
                $_POST['jour'],
                !empty($_POST['heure']) ? $_POST['heure'] : null,
                $_POST['adversaire'],
                $_POST['lieu']
            );

            header('Location: index.php');

            exit();
        } else {
            Rencontres::afficherForm('ajouter.php', 'Ajouter cette rencontre', []);

            exit();
        }
    }

    public static function modifier(): void
    {
        if (!isset($_GET['idRencontre'])) {
            // Afficher une page d'erreur ou redirection ? -> Demander à Jo
            exit();
        }

        $idRencontre = (int) $_GET['idRencontre'];

        $rencontre = RencontreDAO::selectOne($idRencontre);

        if (is_null($rencontre)) {
            // Pareil ici
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['jour']) || empty($_POST['adversaire']) || empty($_POST['lieu'])) {
                // Pareil ici
                exit();
            }

            RencontreDAO::update(
                $idRencontre,
                $_POST['jour'],
                !empty($_POST['heure']) ? $_POST['heure'] : null,
                $_POST['adversaire'],
                $_POST['lieu']
            );

            header('Location: index.php');

            exit();
        } else {
            Rencontres::afficherForm('modifier.php?idRencontre=' . $idRencontre, 'Modifier la rencontre', [
                'jour' => $rencontre->getJour(),
                'heure' => $rencontre->getHeure(),
                'adversaire' => $rencontre->getAdversaire(),
                'lieu' => $rencontre->getLieu()
            ]);

            exit();
        }
    }

    public static function supprimer(): void
    {
        if (!isset($_GET['idRencontre'])) {
            // Afficher une page d'erreur ou redirection ? -> Demander à Jo
            exit();
        }

        $idRencontre = (int) $_GET['idRencontre'];

        $rencontre = RencontreDAO::selectOne($idRencontre);

        if (is_null($rencontre)) {
            // Pareil ici
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RencontreDAO::delete(
                $idRencontre
            );

            header('Location: index.php');

            exit();
        } else {
        ?>
            <p>Etes-vous sûr de vouloir supprimer la rencontre du <?= $rencontre->getJour() ?> à <?= $rencontre->getHeure() ?>, contre <?= $rencontre->getAdversaire() ?> ?</p>
            <form action="supprimer.php?idRencontre=<?= $idRencontre ?>" method="POST">
                <input type="submit" value="Confirmer">
            </form>
            <a href="index.php">Annuler et revenir à l'index</a>
        <?php
            exit();
        }
    }

    private static function afficherForm(string $action, string $label, array $valeurs): void
    {
        ?>
        <form action="<?= $action ?>" method="POST">
            <div>
                <label for="jour">Date du match</label>
                <input type="date" id="jour" name="jour" value="<?= $valeurs['jour'] ?>" required>
            </div>

            <div>
                <label for="heure">Heure du match</label>
                <input type="time" id="heure" name="heure" value="<?= $valeurs['heure'] ?>">
            </div>

            <div>
                <label for="adversaire">Adversaire</label>
                <input type="text" id="adversaire" name="adversaire" maxlength="255" value="<?= $valeurs['adversaire'] ?>" required>
            </div>

            <fieldset>
                <legend>Lieu de la rencontre</legend>
                <div>
                    <label for="domicile">À domicile</label>
                    <input type="radio" id="domicile" name="lieu" value="DOMICILE" <?php echo (!isset($valeurs['lieu']) || $valeurs['lieu'] == 'DOMICILE') ? 'checked' : '' ?>>
                </div>

                <div>
                    <label for="exterieur">À l'extérieur</label>
                    <input type="radio" id="exterieur" name="lieu" value="EXTERIEUR" <?php echo $valeurs['lieu'] == 'EXTERIEUR' ? 'checked' : '' ?>>
                </div>
            </fieldset>

            <div>
                <input type="reset" value="Réinitialiser">
                <input type="submit" value="<?= $label ?>">
            </div>
        </form>
<?php
    }
}
?>