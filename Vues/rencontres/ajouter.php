<?php
require_once('../../autoloader.php');

use Controleurs\Rencontres;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout d'une rencontre</title>
</head>

<body>
    <?php Rencontres::ajouter(); ?>
</body>

</html>