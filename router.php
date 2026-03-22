<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$route =[
    "/inventory_system/" => "controllers/start.php",
    "/inventory_system/insert" => "controllers/insert.php",
    "/inventory_system/display" => "controllers/display.php",
    "/inventory_system/delete" => "controllers/delete.php",
    "/inventory_system/edit" => "controllers/edit.php",
    "/inventory_system/update" => "controllers/update.php",
    ];

if(array_key_exists($path, $route)){
    require $route[$path];
}