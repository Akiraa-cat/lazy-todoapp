<?php
// src/models/Task.php
class Task {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($userId, $title, $description, $date, $categoryColor, $imagePath = null) {
        $stmt = $this->pdo->prepare("
            INSERT INTO tasks 
            (user_id, title, description, date, category_color, image_path, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'pending')
        ");
        return $stmt->execute([$userId, $title, $description, $date, $categoryColor, $imagePath]);
    }

    public function update($taskId, $userId, $data) {
        $setParts = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            $setParts[] = "$key = ?";
            $params[] = $value;
        }
        
        $params[] = $taskId;
        $params[] = $userId;
        
        $stmt = $this->pdo->prepare("
            UPDATE tasks 
            SET " . implode(', ', $setParts) . " 
            WHERE id = ? AND user_id = ?
        ");
        
        return $stmt->execute($params);
    }

    public function delete($taskId, $userId) {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
        return $stmt->execute([$taskId, $userId]);
    }

    public function getAllForUser($userId, $date = null) {
        $sql = "SELECT * FROM tasks WHERE user_id = ?";
        $params = [$userId];
        
        if ($date) {
            $sql .= " AND date = ?";
            $params[] = $date;
        }
        
        $sql .= " ORDER BY date ASC, created_at DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getLeaderboard() {
        $stmt = $this->pdo->prepare("
            SELECT 
                u.id,
                u.username,
                COUNT(t.id) as total_tasks,
                SUM(CASE WHEN t.status = 'pending' THEN 1 ELSE 0 END) as pending_tasks
            FROM users u
            LEFT JOIN tasks t ON u.id = t.user_id
            WHERE t.date BETWEEN DATE_SUB(NOW(), INTERVAL 7 DAY) AND NOW()
            GROUP BY u.id
            ORDER BY pending_tasks DESC, total_tasks DESC
            LIMIT 10
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
