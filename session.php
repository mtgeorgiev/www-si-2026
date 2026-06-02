<?php

use exceptions\MethodNotAllowedException;
use models\Session;

# use libs\User as User;
# use models\User as UserModel;

session_start();

require_once "bootstrap.php";

$response = [];

$texts = [
    'en' => [
        'invalid_credentials' => "Invalid email or password.",
        'logged_out' => "Logged out successfully."
    ],
    'bg' => [
        'invalid_credentials' => "Невалиден имейл или парола.",
        'logged_out' => "Успешно излязохте от системата."
    ],
];

$userLanguage = $_SESSION['language'] ?? 'bg';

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
        $user = $userData? \models\User::fromDbData($userData) : null;

        if (!$user || !password_verify($password, $user->getPassword())) {
            $response['success'] = false;
            $response['message'] = $texts[$userLanguage]['invalid_credentials'];
            $response['message_code'] = 'invalid_credentials';
        } else {
            $userId = $userData['id'];
            Session::storeUserInSession($userId);

            $response['success'] = true;
            $response['username'] = $user->getFullName();
        }
        break;
    case 'DELETE': // log out

        Session::closeSession();
        session_destroy();
        $response['success'] = true;
        $response['message'] = $texts[$userLanguage]['logged_out'];
        break;
    default:
        throw new MethodNotAllowedException();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
