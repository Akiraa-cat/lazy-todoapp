<?php
// public/register.php
require_once __DIR__.'/../src/config/database.php';
require_once __DIR__.'/../src/controllers/AuthController.php';

session_start();

$pdo = require __DIR__.'/../src/config/database.php';
$authController = new AuthController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->register();
}

// Include the register view
include __DIR__.'/../src/views/register.php';
