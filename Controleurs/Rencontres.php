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
                </tr>
            </thead>
            <tbody>
                <?php
                $rencontres = RencontreDAO::selectAll();

                foreach ($rencontres as $index => $rencontre) {
                    echo '<tr>';
                    echo '<td>' . $rencontre->getJour() . '</td>';
                    echo '<td>' . $rencontre->getHeure() . '</td>';
                    echo '<td>' . $rencontre->getAdversaire() . '</td>';
                    echo '<td>' . $rencontre->getLieu() . '</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
    <?php
    }

    public static function ajouter(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RencontreDAO::insert($_POST['jour'], isset($_POST['heure']) ? $_POST['heure'] : null, $_POST['adversaire'], $_POST['lieu']);
            echo 'Rencontre ajoutée';
        } else {
            Rencontres::afficherForm('Ajouter cette rencontre');
        }
    }

    private static function afficherForm(string $texteBoutton): void
    {
    ?>
        <form action="" method="post">
            <div>
                <label for="jour">Date du match <span class="obligatoire">*</span></label>
                <input type="date" id="jour" name="jour" required>
            </div>

            <div>
                <label for="heure">Heure du coup d'envoi</label>
                <input type="time" id="heure" name="heure">
            </div>

            <div>
                <label for="adversaire">Équipe adverse <span class="obligatoire">*</span></label>
                <input type="text" id="adversaire" name="adversaire" maxlength="255" required>
            </div>

            <fieldset>
                <legend>Lieu de la rencontre <span class="obligatoire">*</span></legend>
                <label>
                    <input type="radio" name="lieu" value="DOMICILE" required>
                    À domicile
                </label>
                <label>
                    <input type="radio" name="lieu" value="EXTERIEUR">
                    À l'extérieur
                </label>
            </fieldset>

            <div>
                <input type="submit"><?= $texteBoutton ?></input>
            </div>
        </form>
<?php
    }
}
?>