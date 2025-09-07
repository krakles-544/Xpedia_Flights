<?php
require_once(__DIR__ . "/models/db.php");

$db = new db();
$conn = $db->connect();

if ($conn) {
    echo "✅ Connected successfully to MySQL!";
}
?>
