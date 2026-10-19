<!--
 CSCI 6433 - Assignment 8
 Oct 24, 2026
 Mina Carbajal
-->
<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once "dbaccess.php";

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader, ['cache' => 'cache',]);

$sql = 'SELECT * FROM courseschedule';
$statement = $pdo->prepare($sql);
$statement->execute();
$data = $statement->fetchAll();

echo $twig->render('courseschedule.twig', ['courses' => $data]);
?>