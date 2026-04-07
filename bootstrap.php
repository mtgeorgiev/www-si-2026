<?php

/*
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

spl_autoload_register(function ($className) {

    $filePath = str_replace('\\', DIRECTORY_SEPARATOR, $className) . ".php";
    if (file_exists($filePath)) {
        require_once $filePath;
    }
});