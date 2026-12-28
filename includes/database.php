<?php
$config = require __DIR__ . '/../config.php';

$conn = new mysqli($config['host'], $config['user'], $config['password'], $config['database']);

if ($conn->connect_error) {
    http_response_code(500);
    die("Connection failed");
}
