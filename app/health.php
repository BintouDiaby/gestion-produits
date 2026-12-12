<?php
$host = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'gestion_produits';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: 'root';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->query('SELECT 1');
    http_response_code(200);
    echo 'ok';
} catch (PDOException $e) {
    http_response_code(503);
    echo 'db unavailable';
}
