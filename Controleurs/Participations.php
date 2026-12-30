<?php

namespace Controleurs;

use Modeles\Participation\ParticipationDAO;
use Modeles\Rencontre\RencontreDAO;

class Participations
{
    public static function ajouter(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['licence']) || empty($_POST['statut']) || empty($_POST['poste'])) {
                echo 'La licence, le statut et le poste doivent être renseignés.';
                exit();
            }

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

            ParticipationDAO::insert(
                $_POST['licence'],
                $idRencontre,
                $_POST['statut'],
                $_POST['poste']
            );

            header('Location: index.php');

            exit();
        } else {
            Participations::afficherForm('ajouter.php?idRencontre=' . $_GET['idRencontre'], 'Ajouter cette participation', []);

            exit();
        }
    }

    private static function afficherForm(string $action, string $label, array $valeurs): void
    {
?>
        <form action="<?= $action ?>" method="POST">
            <div>
                <label for="licence">Licence</label>
                <input type="text" id="licence" name="licence" maxlength="7" value="<?= $valeurs['licence'] ?? '' ?>" required>
            </div>

            <fieldset>
                <legend>Statut</legend>
                <div>
                    <label for="titulaire">Titulaire</label>
                    <input type="radio" id="titulaire" name="statut" value="TITULAIRE" <?= (!isset($valeurs['statut']) || $valeurs['statut'] == 'TITULAIRE') ? 'checked' : '' ?>>
                </div>

                <div>
                    <label for="remplacant">Remplaçant</label>
                    <input type="radio" id="remplacant" name="statut" value="REMPLACANT" <?= isset($valeurs['statut']) && $valeurs['statut'] == 'REMPLACANT' ? 'checked' : '' ?>>
                </div>
            </fieldset>

            <fieldset>
                <legend>Poste</legend>
                <div>
                    <label for="passeur">Passeur</label>
                    <input type="radio" id="passeur" name="poste" value="PASSEUR" <?= (!isset($valeurs['poste']) || $valeurs['poste'] == 'PASSEUR') ? 'checked' : '' ?>>
                </div>

                <div>
                    <label for="pointu">Pointu</label>
                    <input type="radio" id="pointu" name="poste" value="POINTU" <?= isset($valeurs['poste']) && $valeurs['poste'] == 'POINTU' ? 'checked' : '' ?>>
                </div>

                <div>
                    <label for="r4">R4</label>
                    <input type="radio" id="r4" name="poste" value="R4" <?= isset($valeurs['poste']) && $valeurs['poste'] == 'R4' ? 'checked' : '' ?>>
                </div>

                <div>
                    <label for="libero">Libéro</label>
                    <input type="radio" id="libero" name="poste" value="LIBERO" <?= isset($valeurs['poste']) && $valeurs['poste'] == 'LIBERO' ? 'checked' : '' ?>>
                </div>

                <div>
                    <label for="central">Central</label>
                    <input type="radio" id="central" name="poste" value="CENTRAL" <?= isset($valeurs['poste']) && $valeurs['poste'] == 'CENTRAL' ? 'checked' : '' ?>>
                </div>

                <div>
                    <label for="polyvalent">Polyvalent</label>
                    <input type="radio" id="polyvalent" name="poste" value="POLYVALENT" <?= isset($valeurs['poste']) && $valeurs['poste'] == 'POLYVALENT' ? 'checked' : '' ?>>
                </div>
            </fieldset>

            <?php
            if (isset($valeurs['evaluation'])) {
                echo '
                <div>
                <label for="evaluation">Evaluation</label>
                <input type="number" id="evaluation" name="evaluation" value="' . $valeurs['evaluation'] ?? '' . '">
            </div>
                ';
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
