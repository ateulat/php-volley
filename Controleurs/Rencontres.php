<?php

namespace Controleurs;

use Modeles\Rencontre\RencontreDAO;
use Modeles\Participation\ParticipationDAO;

use DateTime;

class Rencontres
{
    public static function index(): void
    {
?>
        <table border="1">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Adversaire</th>
                    <th>Adresse</th>
                    <th>Lieu</th>
                    <th>Résultat</th>
                    <th>Options</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rencontres = RencontreDAO::selectAll();

                foreach ($rencontres as $rencontre) {
                    echo '<tr>';
                    echo '<td>' . $rencontre->getDateRencontre() . '</td>';
                    echo '<td>' . $rencontre->getAdversaire() . '</td>';
                    echo '<td>' . $rencontre->getAdresse() . '</td>';
                    echo '<td>' . $rencontre->getLieu() . '</td>';
                    echo '<td>' . $rencontre->getResultat() . '</td>';
                    echo '<td><a href="voir.php?idRencontre=' . $rencontre->getIdRencontre() . '">Voir</a> | <a href="modifier.php?idRencontre=' . $rencontre->getIdRencontre() . '">Modifier</a> | <a href="supprimer.php?idRencontre=' . $rencontre->getIdRencontre() . '">Supprimer</a></td>';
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
            if (empty($_POST['date']) || empty($_POST['adversaire']) || empty($_POST['adresse']) || empty($_POST['lieu'])) {
                echo 'La date de la rencontre, le nom de l\'adversaire, l\'adresse de la rencontre et le lieu doivent être renseignés.';
                exit();
            }

            $date = new DateTime($_POST['date']);
            $now = new DateTime();

            if ($date < $now) {
                echo "Vous ne pouvez pas ajouter une rencontre passée.";
                exit();
            }

            RencontreDAO::insert(
                $_POST['date'],
                $_POST['adversaire'],
                $_POST['adresse'],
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
            echo 'Rencontre introuvable.';
            exit();
        }

        $idRencontre = (int) $_GET['idRencontre'];

        $rencontre = RencontreDAO::selectOne($idRencontre);

        if (is_null($rencontre)) {
            // Pareil ici
            echo 'Rencontre introuvable.';
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['date']) || empty($_POST['adversaire']) || empty($_POST['adresse']) || empty($_POST['lieu'])) {
                echo 'La date de la rencontre, le nom de l\'adversaire, l\'adresse de la rencontre et le lieu doivent être renseignés.';
                exit();
            }

            $date = new DateTime($_POST['date']);
            $now = new DateTime();

            if ($date < $now) {
                echo 'La nouvelle date ne peut pas être antérieur à l\'ancienne.';
                exit();
            }

            RencontreDAO::update(
                $idRencontre,
                $_POST['date'],
                $_POST['adversaire'],
                $_POST['adresse'],
                $_POST['lieu'],
                $_POST['resultat']
            );

            header('Location: index.php');

            exit();
        } else {
            Rencontres::afficherForm('modifier.php?idRencontre=' . $idRencontre, 'Modifier la rencontre', [
                'date' => $rencontre->getDateRencontre(),
                'adversaire' => $rencontre->getAdversaire(),
                'adresse' => $rencontre->getAdresse(),
                'lieu' => $rencontre->getLieu(),
                'resultat' => $rencontre->getResultat()
            ]);

            exit();
        }
    }

    public static function supprimer(): void
    {
        if (!isset($_GET['idRencontre'])) {
            // Afficher une page d'erreur ou redirection ? -> Demander à Jo
            echo 'Rencontre introuvable.';
            exit();
        }

        $idRencontre = (int) $_GET['idRencontre'];

        $rencontre = RencontreDAO::selectOne($idRencontre);

        if (is_null($rencontre)) {
            // Pareil ici
            echo 'Rencontre introuvable.';
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RencontreDAO::delete($idRencontre);

            header('Location: index.php');

            exit();
        } else {
        ?>
            <p>Etes-vous sûr de vouloir supprimer la rencontre du <?= $rencontre->getDateRencontre() ?>, contre <?= $rencontre->getAdversaire() ?> ?</p>
            <form action="supprimer.php?idRencontre=<?= $idRencontre ?>" method="POST">
                <input type="submit" value="Confirmer">
            </form>
            <a href="index.php">Annuler et revenir à l'index</a>
        <?php
            exit();
        }
    }

    public static function voir(): void
    {
        if (!isset($_GET['idRencontre'])) {
            // Afficher une page d'erreur ou redirection ? -> Demander à Jo
            echo 'Rencontre introuvable.';
            exit();
        }

        $idRencontre = (int) $_GET['idRencontre'];

        $rencontre = RencontreDAO::selectOne($idRencontre);

        if (is_null($rencontre)) {
            // Pareil ici
            echo 'Rencontre introuvable.';
            exit();
        }

        $participations = ParticipationDAO::selectAll();

        ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Adversaire</th>
                    <th>Adresse</th>
                    <th>Lieu</th>
                    <th>Résultat</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= $rencontre->getDateRencontre() ?></td>
                    <td><?= $rencontre->getAdversaire() ?></td>
                    <td><?= $rencontre->getAdresse() ?></td>
                    <td><?= $rencontre->getLieu() ?></td>
                    <td><?= $rencontre->getResultat() ?></td>
                </tr>
            </tbody>
        </table>

        <h2>Feuille de match</h2>

        <h3>Titulaires</h3>
        <table border="1">
            <thead>
                <tr>
                    <th>Joueur (Licence)</th>
                    <th>Poste</th>
                    <th>Evaluation</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($participations as $participation) {
                    if ($participation->getStatut() != 'TITULAIRE') {
                        continue;
                    }

                    echo '<tr>';
                    echo '<td>' . $participation->getLicence() . '</td>';
                    echo '<td>' . $participation->getPoste() . '</td>';
                    echo '<td>' . $participation->getEvaluation() . '</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>

        <h3>Remplaçants</h3>
        <table border="1">
            <thead>
                <tr>
                    <th>Joueur (Licence)</th>
                    <th>Poste</th>
                    <th>Evaluation</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($participations as $participation) {
                    if ($participation->getStatut() != 'REMPLACANT') {
                        continue;
                    }

                    echo '<tr>';
                    echo '<td>' . $participation->getLicence() . '</td>';
                    echo '<td>' . $participation->getPoste() . '</td>';
                    echo '<td>' . $participation->getEvaluation() . '</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>

        <a href="../participations/ajouter.php?idRencontre=<?= $rencontre->getIdRencontre() ?>">Ajouter un joueur à la feuille</a>
    <?php
        exit();
    }

    private static function afficherForm(string $action, string $label, array $valeurs): void
    {
    ?>
        <form action="<?= $action ?>" method="POST">
            <div>
                <label for="date">Date du match</label>
                <input type="datetime-local" id="date" name="date" value="<?= $valeurs['date'] ?? '' ?>" required>
            </div>

            <div>
                <label for="adversaire">Adversaire</label>
                <input type="text" id="adversaire" name="adversaire" maxlength="255" value="<?= $valeurs['adversaire'] ?? '' ?>" required>
            </div>

            <div>
                <label for="adresse">Adresse</label>
                <input type="text" id="adresse" name="adresse" maxlength="255" value="<?= $valeurs['adresse'] ?? '' ?>" required>
            </div>

            <fieldset>
                <legend>Lieu de la rencontre</legend>
                <div>
                    <label for="domicile">À domicile</label>
                    <input type="radio" id="domicile" name="lieu" value="DOMICILE" <?= (!isset($valeurs['lieu']) || $valeurs['lieu'] == 'DOMICILE') ? 'checked' : '' ?>>
                </div>

                <div>
                    <label for="exterieur">À l'extérieur</label>
                    <input type="radio" id="exterieur" name="lieu" value="EXTERIEUR" <?= isset($valeurs['lieu']) && $valeurs['lieu'] == 'EXTERIEUR' ? 'checked' : '' ?>>
                </div>
            </fieldset>

            <?php
            if (isset($valeurs['date'])) {
                echo '<fieldset>
    <legend>Résultat</legend>
    <div>
        <label for="gagne">Gagné</label>
        <input type="radio" id="gagne" name="resultat" value="GAGNE" ' . ($valeurs['resultat'] == 'GAGNE' ? 'checked' : '') . '>
    </div>

    <div>
        <label for="perdu">Perdu</label>
        <input type="radio" id="perdu" name="resultat" value="PERDU" ' . ($valeurs['resultat'] == 'PERDU' ? 'checked' : '') . '>
    </div>
</fieldset>';
            }
            ?>

            <div>
                <input type="reset" value="Réinitialiser">
                <input type="submit" value="<?= $label ?>">
            </div>
        </form>
<?php
    }
}
?>