<?php

namespace Modeles;

use PDO;

class Util
{
    private static ?PDO $pdo = null;

    private function __construct() {}

    public static function getPdo(): PDO
    {
        if (self::$pdo == null) {
            self::$pdo = new PDO('mysql:host=db.teulat.fr:3306;dbname=php', 'jo', 'QGM8uvCqo7VX6M');
        }

        return self::$pdo;
    }
}
