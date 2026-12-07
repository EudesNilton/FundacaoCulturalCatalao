<?php

namespace App\DAO;

use PDO;

class DAO extends PDO
{
  protected static $conexao = null;

  public function __construct()
  {
    $dsn = "pgsql:host=" . $_ENV['db']['host'] . ";dbname=" . $_ENV['db']['database'];
    
    if(self::$conexao == null) {   
      self::$conexao = new PDO(
        $dsn, 
        $_ENV['db']['user'], 
        $_ENV['db']['pass'],
        [
          PDO::ATTR_PERSISTENT => true,
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  
        ]
      );
    }

  }
}