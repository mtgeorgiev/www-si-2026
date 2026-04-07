<?php

require_once "bootstrap.php";

$testArray = [1, 2, "три", 4, 5];

// var_dump($testArray, $firstName, $lastName);

$user = new User($firstName, $lastName);
echo $user->getFullName();


$zero = 0;
try {
    echo 4 / $zero;
} catch (DivisionByZeroError $e) {
    echo "Cannot divide by zero!";
}