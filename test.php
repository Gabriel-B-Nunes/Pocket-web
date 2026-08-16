<?php

require_once $_SERVER["DOCUMENT_ROOT"] . '/autoload.php';

$method = $_SERVER["REQUEST_METHOD"];
$uri = $_SERVER["REQUEST_URI"];
print_r($method);
print_r($uri);