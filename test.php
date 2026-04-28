<?php

require_once "bootstrap.php";


$connection = (new \libs\Db())->getConnection();

$insertSql = "INSERT INTO users (email, first_name, last_name) VALUES (:email, :first_name, :last_name)";
$insertStatment = $connection->prepare($insertSql);

// try {
//     $insertStatment->execute([
//         'email' => 'peteto_macka@gmail.com',
//         'first_name' => 'Петранка',
//         'last_name' => 'Шибилева',
//     ]);

    
//     $lastInsertId = $connection->lastInsertId();
//     echo "Last inserted ID: " . $lastInsertId;

// } catch (\PDOException $e) {
//     echo "Error while trying to add new user "
// }

$insertStatment->execute([
    'email' => 'peteto_macka@gmail.com',
    'first_name' => 'Петранка',
    'last_name' => 'Шибилева',
]);

$lastInsertId = $connection->lastInsertId();
echo "Last inserted ID: " . $lastInsertId;
