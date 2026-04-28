<?php

require_once "bootstrap.php";

$userId = $_GET['id'];

$connection = (new \libs\Db())->getConnection();
$selectStatement = $connection->prepare("SELECT * FROM users WHERE id = ?");
$selectStatement->execute([$userId]);
$userData = $selectStatement->fetch();


$user = $userData ? \models\User::fromDbData($userData)
                  : null;

// echo \libs\User::getFullUsername($user);

echo json_encode($user, JSON_UNESCAPED_UNICODE);
