<?php
// src/controllers/TaskController.php
require_once __DIR__.'/../models/Task.php';

class TaskController {
    private $pdo;
    private $taskModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->taskModel = new Task($pdo);
    }

    public function createTask($userId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $date = $_POST['date'];
            $categoryColor = $_POST['category_color'] ?? '#8B5FBF';
            
            // Handle file upload
            $imagePath = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__.'/../../public/assets/uploads/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $filename = uniqid().'_'.basename($_FILES['image']['name']);
                $targetPath = $uploadDir.$filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imagePath = 'assets/uploads/'.$filename;
                }
            }

            if ($this->taskModel->create($userId, $title, $description, $date, $categoryColor, $imagePath)) {
                $_SESSION['success'] = 'Task created successfully';
                header('Location: index.php?page=tasks');
                exit;
            } else {
                $_SESSION['error'] = 'Failed to create task';
            }
        }
    }

    public function updateTask($userId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id'])) {
            $taskId = $_POST['task_id'];
            $data = [
                'title' => trim($_POST['title']),
                'description' => trim($_POST['description']),
                'date' => $_POST['date'],
                'category_color' => $_POST['category_color'] ?? '#8B5FBF',
                'status' => isset($_POST['status']) ? 'completed' : 'pending'
            ];

            // Handle file upload for update
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__.'/../../public/assets/uploads/';
                $filename = uniqid().'_'.basename($_FILES['image']['name']);
                $targetPath = $uploadDir.$filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $data['image_path'] = 'assets/uploads/'.$filename;
                }
            }

            if ($this->taskModel->update($taskId, $userId, $data)) {
                $_SESSION['success'] = 'Task updated successfully';
            } else {
                $_SESSION['error'] = 'Failed to update task';
            }
            header('Location: index.php?page=tasks');
            exit;
        }
    }

    public function deleteTask($userId) {
        if (isset($_GET['delete'])) {
            $taskId = $_GET['delete'];
            
            if ($this->taskModel->delete($taskId, $userId)) {
                $_SESSION['success'] = 'Task deleted successfully';
            } else {
                $_SESSION['error'] = 'Failed to delete task';
            }
            header('Location: index.php?page=tasks');
            exit;
        }
    }

    public function toggleTaskStatus($userId) {
        if (isset($_GET['toggle'])) {
            $taskId = $_GET['toggle'];
            
            try {
                $stmt = $this->pdo->prepare("SELECT status FROM tasks WHERE id = ? AND user_id = ?");
                $stmt->execute([$taskId, $userId]);
                $task = $stmt->fetch();
                
                if ($task) {
                    $newStatus = $task['status'] === 'completed' ? 'pending' : 'completed';
                    $updateStmt = $this->pdo->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
                    $updateStmt->execute([$newStatus, $taskId, $userId]);
                    
                    $_SESSION['success'] = 'Task status updated';
                }
            } catch (PDOException $e) {
                $_SESSION['error'] = 'Error updating task status';
            }
            
            header('Location: index.php?page=tasks');
            exit;
        }
    }

    public function getLeaderboard() {
        return $this->taskModel->getLeaderboard();
    }
}
?>
