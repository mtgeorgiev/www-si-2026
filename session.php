<?php

use exceptions\MethodNotAllowedException;
use models\Session;

# use libs\User as User;
# use models\User as UserModel;

session_start();

require_once "bootstrap.php";

$response = [];

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET': // check login status

        $response['logged_in'] = Session::isLoggedIn();

        break;
    case 'POST': // log in
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // check if email and password are correct
        $connection = (new \libs\Db())->getConnection();
        $selectStatement = $connection->prepare("SELECT * FROM users WHERE email = ?");
        $selectStatement->execute([$email]);
        $userData = $selectStatement->fetch();
        $user = \models\User::fromDbData($userData);

        if (!$user || !password_verify($password, $user->getPassword())) {
            $response['success'] = false;
            $response['message'] = "Невалиден имейл или парола.";
        } else {
            $userId = $userData['id'];
            Session::storeUserInSession($userId);

            $response['success'] = true;
            $response['username'] = $user->getFullName(); // TODO: get username from database
        }
        break;
    case 'DELETE': // log out

        Session::closeSession();
        session_destroy();
        $response['success'] = true;
        
        break;
    default:
        throw new MethodNotAllowedException();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
