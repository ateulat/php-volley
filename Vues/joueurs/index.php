<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
</html>
<?php
use Controleurs\Joueurs;

Joueurs::index();
echo '<br>';
?>
    <form action="ajouter.php">
        <input type="submit" value="Ajouter un joueur">
    </form>
    
