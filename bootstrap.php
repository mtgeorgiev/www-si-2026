<?php

/*

// auto loader when namespaces are not used
spl_autoload_register(function ($className) {

    $fileDirs = ["libs", "models"];

    foreach ($fileDirs as $dir) {
        $filePath = $dir . DIRECTORY_SEPARATOR . $className . ".php";
        if (file_exists($filePath)) {
            require_once $filePath;
            return;
        }
    }
});

*/

// auto loader when namespaces are used
spl_autoload_register(function ($className) {

    $filePath = str_replace('\\', DIRECTORY_SEPARATOR, $className) . ".php";
    if (file_exists($filePath)) {
        require_once $filePath;
    }
});

set_exception_handler(function (Throwable $e) {

    if ($e instanceof \PDOException) {
        echo json_encode(['success' => false, 'message' => 'Database error'], JSON_UNESCAPED_UNICODE);
        return;
    }
    if ($e instanceof \exceptions\UserFriendlyException) {
        echo json_encode(['success' => false, 'message' => $e->getUserMessage()], JSON_UNESCAPED_UNICODE);
        return;
    }

    if ($e instanceof \exceptions\MethodNotAllowedException) {
        http_response_code($e->getCode());
        echo json_encode(['success' => false, 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        return;
    }

    if ($e instanceof \exceptions\UnauthorizedException) {
        http_response_code($e->getCode());
        echo json_encode(['success' => false, 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        return;
    }

    echo json_encode(['success' => false, 'message' => 'An error occurred'], JSON_UNESCAPED_UNICODE);
});
