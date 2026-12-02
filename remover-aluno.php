<?php

use Alura\Pdo\Infrastructure\Persistence\ConnectionCreator;

require_once 'vendor/autoload.php';


$databasePath = __DIR__ . "/banco.sqlite";
$pdo = ConnectionCreator::createConnection();


$preparedStatement = $pdo->prepare('DELETE FROM students WHERE id=?;');
$preparedStatement->bindValue(param: 1, value: 2, type: PDO::PARAM_INT);
var_dump($preparedStatement->execute());
