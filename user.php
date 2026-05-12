<?php

use exceptions\MethodNotAllowedException;
use \libs\UserController;

session_start();

require_once "bootstrap.php";

$response = null;

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET': // get user data
        if (isset($_GET['id'])) {
            if ($_GET['id'] == 'me') {
                $response = UserController::getCurrentUser();
            } else {
                $response = UserController::getUserById($_GET['id']);
            }
        } else {
            $response = UserController::getAllUsers();
        }

        break;
    case 'POST': // register a new user
        $success = UserController::registerNewUser($_POST['email'], $_POST['firstName'], $_POST['lastName'], $_POST['password']);
        $response = ['success' => $success];
        break;
    case 'PUT': // update user data
        break;
    case 'DELETE': // delete user account
        break;
    default:
        throw new MethodNotAllowedException();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);