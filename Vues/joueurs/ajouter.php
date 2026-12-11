<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout d'un joueur</title>
</head>
</html>
<?php
use Controleurs\Joueurs;
require_once(__DIR__ . '/../../autoloader.php');

Joueurs::ajout();

?>