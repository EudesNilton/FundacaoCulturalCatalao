<?php

namespace App\DAO;

use PDO;

class DAO extends PDO
{
  protected static $conexao = null;

  public function __construct()
  {
    $dsn = "pgsql:host=" . $_ENV['db']['host']
      . ";port=" . $_ENV['db']['port']
      . ";dbname=" . $_ENV['db']['database'];
    
    if(self::$conexao == null) {   
      self::$conexao = new PDO(
        $dsn, 
        $_ENV['db']['user'], 
        $_ENV['db']['pass'],
        [
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  
          PDO::ATTR_EMULATE_PREPARES => false,
        ]
      );
    }

  }
}