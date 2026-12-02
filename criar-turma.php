<?php

use Alura\Pdo\Domain\Model\Student;
use Alura\Pdo\Domain\Repository\PdoStudentRepository;
use Alura\Pdo\Infrastructure\Persistence\ConnectionCreator;

require_once 'vendor/autoload.php';

$connection = ConnectionCreator::createConnection();
$studentRepository = new PdoStudentRepository($connection);


//  Realizo processos de identificação da turma

// Inserir os alunos da turma
$connection->beginTransaction();
try {
    $aStudent = new Student(
        id: null,
        name: 'Nico Steppat',
        birthDate: new DateTimeImmutable(datetime: '1985-05-01')
    );


    $studentRepository->save($aStudent);

    $anotherStudent = new Student(
        id: null,
        name: 'Sergio Lopes',
        birthDate: new DateTimeImmutable(datetime: '1985-05-01')
    );

    $studentRepository->save($anotherStudent);
    $connection->commit();
} catch (\PDOException $e) {
    // echo 'Não foi possível criar a turma.' . PHP_EOL;
    echo $e->getMessage();

    $connection->rollBack();
}
