<?php
// mongo_connect.php - MongoDB connection helper
require_once __DIR__ . '/vendor/autoload.php';

$mongo_manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");
$mongo_namespace = "tickets.entries"; // database.collection
?>
