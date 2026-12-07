<?php
require (__DIR__ . '/../Modeles/Joueurs/JoueurDAO.php');

class Joueurs {
    public static function index() {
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
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
        <?php
    }
}
?>