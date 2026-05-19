<?php

require_once ROOT . '/config/env.php';
function Db() {
    $connect = null;
    try {

        $connect = new PDO(
            'mysql:host='. DBHOST_NAME .';dbname=' . DB_NAME,
         DBUSER_NAME,
         DBUSER_PASSWORD
        );

    }catch(Exception $e) {
        echo $e->getMessage();
    }

    return $connect;
}