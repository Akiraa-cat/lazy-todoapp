<?php
// public/logout.php
require_once __DIR__.'/../src/controllers/AuthController.php';

session_start();

$pdo = require __DIR__.'/../src/config/database.php';
$authController = new AuthController($pdo);

$authController->logout();
