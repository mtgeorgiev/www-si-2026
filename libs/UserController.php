<?php

namespace libs;

use models\Session;
use models\User;

class UserController {

    public static function getUserById(string $userId): ?User {

        $connection = (new \libs\Db())->getConnection();
        $selectStatement = $connection->prepare("SELECT * FROM users WHERE id = ?");
        $selectStatement->execute([$userId]);
        $userData = $selectStatement->fetch();

        return $userData ? User::fromDbData($userData)
                         : null;
    }


    public static function getCurrentUser(): ?User {
       
        if (!Session::isLoggedIn()) {
            return null;
        }

        return self::getUserById(Session::getCurrentUserId());
    }

    public static function getAllUsers(): array {

        if (!Session::isLoggedIn()) {
            throw new \exceptions\UnauthorizedException();
        }

        $connection = (new \libs\Db())->getConnection();
        $selectStatement = $connection->query("SELECT * FROM users");
        $usersData = $selectStatement->fetchAll();

        return array_map(function($userData) {
            return User::fromDbData($userData);
        }, $usersData);
    }

    public static function registerNewUser(string $email, string $firstName, string $lastName, string $password): bool {

        // validate input - TODO - throw exceptions if invalid

        $connection = (new \libs\Db())->getConnection();
        $insertStatement = $connection->prepare("INSERT INTO users (email, first_name, last_name, password) VALUES (?, ?, ?, ?)");

        $user = new User($email, $firstName, $lastName, $password);

        try {
            $insertStatement->execute([$user->getEmail(), $user->getFirstName(), $user->getLastName(), password_hash($user->getPassword(), PASSWORD_DEFAULT)]);
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') { // Duplicate entry
                return false;
            }
            throw $e; // rethrow other database exceptions
        }
        return true;
    }
}