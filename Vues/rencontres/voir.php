<?php
require_once('../../autoloader.php');

use Controleurs\Rencontres;

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A MODIFIER</title>
</head>

<body>
    <?php Rencontres::voir(); ?>
</body>

</html>