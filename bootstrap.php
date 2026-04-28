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
        echo "Database error";
        return;
    }
    if ($e instanceof \libs\UserFriendlyException) {
        echo $e->getUserMessage();
        return;
    }

    echo "An error occurred";
});
