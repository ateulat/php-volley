<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

use Controleurs\Joueurs;
require_once(__DIR__ . '/../../autoloader.php');

Joueurs::index();
echo '<br>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
</html>
    <form action="ajouter.php">
        <input type="submit" value="Ajouter un joueur">
    </form>
    
