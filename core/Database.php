<?php

namespace App\Core;

use PDO;

class DB
{
  private static $pdo;

  private static function connect()
  {
    $string = DBCONN . ':host=' . DBHOST . ';port=' . DBPORT . ';dbname=' . DBNAME;
    self::$pdo = new PDO($string, DBUSER, DBPASS);
  }

  public static function query($query, $data = [])
  {
    self::connect();
    //print_r($data);
    
    $stmt = self::$pdo->prepare($query);
    $stmt->execute($data);

    self::$pdo = null;
    return $stmt;
  }
}

// $query = "SELECT * FROM EsUsers WHERE Id = :id";
// $data = ['id'=> 1];

// echo '<pre>';
// print_r(DB::query($query, $data)->fetchAll(\PDO::FETCH_ASSOC));
// echo '</pre>';
