<?php
require_once __DIR__ . '/utilities/EnvironmentUtil.php';

function getMariaDBConnection() {
    $serverName = EnvironmentUtil::get('DB.HOST');
    $userName = EnvironmentUtil::get('DB.USERNAME');
    $passWord = EnvironmentUtil::get('DB.PASSWORD');
    $dbName = EnvironmentUtil::get('DB.NAME');
    $port = EnvironmentUtil::get('DB.PORT');

    // Create connection
    $connect = new mysqli($serverName, $userName, $passWord, $dbName, $port);

    // Check connection
    if ($connect->connect_error) {
        die("Connection failed: " . $connect->connect_error);
    }

    return $connect;
}


?>
