<?php
// public/index.php
require_once __DIR__.'/../src/config/database.php';
require_once __DIR__.'/../src/controllers/AuthController.php';
require_once __DIR__.'/../src/controllers/TaskController.php';
require_once __DIR__.'/../src/models/User.php';
require_once __DIR__.'/../src/models/Task.php';

session_start();

// Initialize database connection
$pdo = require __DIR__.'/../src/config/database.php';

// Initialize controllers and models
$authController = new AuthController($pdo);
$taskController = new TaskController($pdo);
$taskModel = new Task($pdo);  // Create Task model instance directly
$userModel = new User($pdo);

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $authController->logout();
}

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php' && basename($_SERVER['PHP_SELF']) !== 'register.php') {
        header('Location: login.php');
        exit;
    }
}

// Handle tasks for logged-in users
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['task_id'])) {
            $taskController->updateTask($userId);
        } else {
            $taskController->createTask($userId);
        }
    }
    
    if (isset($_GET['delete'])) {
        $taskController->deleteTask($userId);
    }
    
    if (isset($_GET['toggle'])) {
        $taskController->toggleTaskStatus($userId);
    }
}

// Determine current page
$currentPage = 'dashboard';
if (isset($_GET['page'])) {
    $allowedPages = ['dashboard', 'tasks', 'calendar', 'profile', 'edit'];
    $currentPage = in_array($_GET['page'], $allowedPages) ? $_GET['page'] : 'dashboard';
}

// Get tasks for the current view
$userTasks = [];
$leaderboard = [];
if (isset($_SESSION['user_id'])) {
    if (in_array($currentPage, ['tasks', 'dashboard', 'calendar'])) {
        $dateFilter = isset($_GET['date']) ? $_GET['date'] : null;
        $userTasks = $taskModel->getAllForUser($_SESSION['user_id'], $dateFilter); // Use $taskModel directly
    }
    $leaderboard = $taskController->getLeaderboard();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lazy To-Do</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Rest of your head content -->
</head>
<body>
    <?php include __DIR__.'/../src/views/partials/header.php'; ?>
    
    <main class="container mx-auto px-4 py-8">
        <?php
        // Show messages
        if (isset($_SESSION['success'])): ?>
            <div class="bg-green-500 text-white p-3 mb-4 rounded">
                <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; 
        
        if (isset($_SESSION['error'])): ?>
            <div class="bg-red-500 text-white p-3 mb-4 rounded">
                <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif;

        // Include the current page
        $viewPath = __DIR__.'/../src/views/'.$currentPage.'.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            include __DIR__.'/../src/views/dashboard.php';
        }
        ?>
    </main>

    <?php include __DIR__.'/../src/views/partials/footer.php'; ?>
    <?php include __DIR__.'/../src/views/partials/leaderboard.php'; ?>

    <script>
        // JavaScript remains the same
    </script>
</body>
</html>
