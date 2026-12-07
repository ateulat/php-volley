<?php

require(__DIR__ . '/../Modeles/Rencontres/RencontreDAO.php');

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
                $rencontres = new RencontreDAO()->selectAll();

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
}
?>