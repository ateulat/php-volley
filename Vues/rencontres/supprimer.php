<?php
require_once('../../autoloader.php');

use Controleurs\Rencontres;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppression d'une rencontre</title>
</head>

<body>
    <?php Rencontres::supprimer(); ?>
</body>

</html>