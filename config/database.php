<?php
//echo $_SERVER['SERVER_NAME'];
// database settings
if ($_SERVER['SERVER_NAME'] == 'localhost') {
  define('DBCONN', 'mysql');
  define('DBHOST', 'localhost');
  define('DBPORT', 3306);
  define('DBNAME', '1576537_mydb');
  define('DBUSER', 'root');
  define('DBPASS', '');
} else {
  define('DBCONN', 'mysql');
  define('DBHOST', 'fdb3.awardspace.net');
  define('DBPORT', 3306);
  define('DBNAME', '1576537_mydb');
  define('DBUSER', '1576537_mydb');
  define('DBPASS', 'Hilltopper#95');
}
