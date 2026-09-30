<!--
 CSCI 6433 - Assignment 6
 Oct 6, 2026
 Mina Carbajal
-->
<?php
$host = 'localhost';
$db   = 'registration';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // how PDO reports database errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, //database rows are formatted when returned to your code
    PDO::ATTR_EMULATE_PREPARES   => false, //Enables or disables native driver emulation for prepared statements
];
try {
     $pdo = new PDO($dsn, $user, $pass, $options);
	 //print ("connected!<br>");
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
