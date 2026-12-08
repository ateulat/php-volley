<?php

namespace Modeles;

use PDO;

class Util
{
    public static function getPdo(): PDO
    {
        return new PDO('mysql:host=db.teulat.fr:3306;dbname=php', 'jo', 'QGM8uvCqo7VX6M');
    }
}
