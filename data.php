<?php

require_once "bootstrap.php";

$firstName = 'Тодор';

$lastName = 'Иванов';

$user = new \models\User($firstName, $lastName);

// echo \libs\User::getFullUsername($user);

echo json_encode($user, JSON_UNESCAPED_UNICODE);
