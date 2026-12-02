<?php

use Alura\Pdo\Infrastructure\Persistence\ConnectionCreator;

require_once 'vendor/autoload.php';


$databasePath = __DIR__ . "/banco.sqlite";
$pdo = ConnectionCreator::createConnection();


$statement = $pdo->query('select * from students;');
$studentList = $statement->fetchAll(PDO::FETCH_ASSOC);

var_dump($studentList);
