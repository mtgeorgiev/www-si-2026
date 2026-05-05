<?php

use exceptions\MethodNotAllowedException;

# use libs\User as User;
# use models\User as UserModel;

session_start();

require_once "bootstrap.php";

$response = [];

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET': // check login status

        if (isset($_SESSION['user_id'])) {
            $response['logged_in'] = true;
        } else {
            $response['logged_in'] = false;
        }

        break;
    case 'POST': // log in
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // check if email and password are correct
        $userId = 1;
        $_SESSION['user_id'] = $userId;

        $response['success'] = true;
        $response['username'] = "Тодор"; // TODO: get username from database

        break;
    case 'DELETE': // log out

        session_destroy();
        $response['success'] = true;
        
        break;
    default:
        throw new MethodNotAllowedException();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
