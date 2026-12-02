<?php

use Alura\Pdo\Domain\Model\Student;
use Alura\Pdo\Infrastructure\Persistence\ConnectionCreator;

require_once 'vendor/autoload.php';

$pdo = ConnectionCreator::createConnection();
$student = new Student(
    id: null,
    name: 'Karen Andrade',
    birthDate: new DateTimeImmutable(datetime: '1998-09-07')
);


$sqlInsert = "insert into students (name, birth_date) values(:name, :birth_date);";
$statement = $pdo->prepare($sqlInsert);
$statement->bindValue(':name', $student->name());
$statement->bindValue(':birth_date', $student->birthDate()->format(format: 'Y-m-d'));

if ($statement->execute()) {
    echo "Aluno incluido";
}
