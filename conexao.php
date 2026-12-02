<?php

$CaminhoBanco = __DIR__ . "/banco.sqlite";
$pdo =  new PDO(dsn: 'sqlite:' . $CaminhoBanco);
echo "Conectei";


$createtableSql = '

    CREATE TABLE IF NOT EXISTS STUDENTS (
        id INTEGER PRIMARY KEY,
        name TEXT,
        birth_date TEXT
    );

    CREATE TABLE IF NOT EXISTS phones (
        id INTEGER PRIMARY KEY,
        area_code TEXT,
        number TEXT,
        student_id INTEGER,
        FOREIGN KEY(student_id) REFERENCES students (id)
    );
';

$pdo->exec($createtableSql);
