<!-- src/views/edit.php -->
<?php
if (!isset($_GET['id'])) {
    header('Location: index.php?page=tasks');
    exit;
}

$taskId = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$taskId, $_SESSION['user_id']]);
$task = $stmt->fetch();

if (!$task) {
    header('Location: index.php?page=tasks');
    exit;
}
?>

<div class="max-w-3xl mx-auto bg-primary rounded-lg shadow-lg border border-accent p-8">
    <h2 class="text-2xl font-bold mb-6">Edit Task</h2>
    
    <form action="index.php?page=tasks" method="POST">
        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
        
        <div class="mb-4">
            <label class="block text-textSecondary mb-2">Title</label>
            <input type="text" name="title" value="<?= $task['title'] ?>" class="w-full px-3 py-2 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1" required>
        </div>
        
        <div class="mb-4">
            <label class="block text-textSecondary mb-2">Description</label>
            <textarea name="description" class="w-full px-3 py-2 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1"><?= $task['description'] ?></textarea>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-textSecondary mb-2">Due Date</label>
                <input type="date" name="date" value="<?= $task['date'] ?>" class="w-full px-3 py-2 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1" required>
            </div>
            
            <div>
                <label class="block text-textSecondary mb-2">Category Color</label>
                <input type="color" name="category_color" value="<?= $task['category_color'] ?>" class="w-full h-10">
            </div>
        </div>
        
        <div class="mb-4">
            <?php if ($task['image_path']): ?>
                <div class="mb-2">
                    <img src="assets/uploads/<?= basename($task['image_path']) ?>" alt="Task image" class="max-w-xs rounded">
                </div>
            <?php endif; ?>
            <label class="block text-textSecondary mb-2">Change Image (optional)</label>
            <input type="file" name="image" class="w-full">
        </div>
        
        <div class="mb-6 flex items-center">
            <input type="checkbox" name="status" id="status" <?= $task['status'] === 'completed' ? 'checked' : '' ?> class="mr-2">
            <label for="status" class="text-textSecondary">Completed</label>
        </div>
        
        <div class="flex justify-between">
            <button type="submit" class="bg-accent text-white px-4 py-2 rounded hover:bg-opacity-90 transition duration-200">
                Update Task
            </button>
            <a href="?page=tasks" class="bg-secondary text-white px-4 py-2 rounded hover:bg-opacity-90 transition duration-200">
                Cancel
            </a>
        </div>
    </form>
</div>
