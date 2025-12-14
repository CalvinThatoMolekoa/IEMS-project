<?php
function getPDO(){
    $dsn = 'mysql:host=localhost;dbname=iems;charset=utf8mb4';
    $user = 'root';
    $pass = 'Savagersa@26';
    $opts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    return new PDO($dsn, $user, $pass, $opts);
}
