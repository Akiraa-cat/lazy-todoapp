<!-- src/views/tasks.php -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <h2 class="text-2xl font-bold mb-6">Your Tasks</h2>
        
        <?php if (isset($_GET['date'])): ?>
            <div class="mb-4">
                <span class="text-textSecondary">Showing tasks for:</span>
                <span class="font-semibold"><?= date('F j, Y', strtotime($_GET['date'])) ?></span>
                <a href="?page=tasks" class="text-highlight1 ml-4 hover:underline">Show all</a>
            </div>
        <?php endif; ?>
        
        <div class="space-y-4">
            <?php 
            $dateFilter = isset($_GET['date']) ? $_GET['date'] : null;
            $userTasks = $taskModel->getAllForUser($_SESSION['user_id'], $dateFilter);
            
            if (empty($userTasks)): ?>
                <div class="bg-primary p-8 rounded-lg border border-accent text-center">
                    <p class="text-xl">No tasks yet 🦥</p>
                    <p class="text-textSecondary mt-2">Take your time... or add a new task</p>
                </div>
            <?php else: 
                foreach ($userTasks as $task): ?>
                    <div class="task-card bg-primary rounded-lg shadow-lg border-l-4 p-4" style="border-color: <?= $task['category_color'] ?>">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold mb-1 flex items-center">
                                    <?php if ($task['status'] === 'completed'): ?>
                                        <span class="line-through text-textSecondary mr-2"><?= $task['title'] ?></span>
                                    <?php else: ?>
                                        <?= $task['title'] ?>
                                    <?php endif; ?>
                                </h3>
                                <p class="text-textSecondary mb-2"><?= $task['description'] ?></p>
                                <div class="flex items-center text-sm">
                                    <span class="inline-block w-3 h-3 rounded-full mr-2" style="background-color: <?= $task['category_color'] ?>"></span>
                                    <span><?= date('M j, Y', strtotime($task['date'])) ?></span>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="?page=tasks&toggle=<?= $task['id'] ?>" class="p-2 rounded-full hover:bg-accent hover:bg-opacity-20">
                                    <?php if ($task['status'] === 'completed'): ?>
                                        ✅
                                    <?php else: ?>
                                        ⏳
                                    <?php endif; ?>
                                </a>
                                <a href="?page=edit&id=<?= $task['id'] ?>" class="p-2 rounded-full hover:bg-accent hover:bg-opacity-20">✏️</a>
                                <a href="?page=tasks&delete=<?= $task['id'] ?>" class="p-2 rounded-full hover:bg-danger hover:bg-opacity-20" onclick="return confirm('Are you sure?')">❌</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            endif; ?>
        </div>
    </div>
    
    <!-- Add Task Form -->
    <div class="bg-primary p-6 rounded-lg shadow-lg border border-accent">
        <h2 class="text-xl font-semibold mb-4">Add New Task</h2>
        <form action="?page=tasks" method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block text-textSecondary mb-2">Title</label>
                <input type="text" name="title" class="w-full px-3 py-2 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1" required>
            </div>
            <div class="mb-4">
                <label class="block text-textSecondary mb-2">Description</label>
                <textarea name="description" class="w-full px-3 py-2 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-textSecondary mb-2">Due Date</label>
                <input type="date" name="date" class="w-full px-3 py-2 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1" required>
            </div>
            <div class="mb-4">
                <label class="block text-textSecondary mb-2">Category Color</label>
                <input type="color" name="category_color" value="#8B5FBF" class="w-full h-10">
            </div>
            <div class="mb-4">
                <label class="block text-textSecondary mb-2">Image (optional)</label>
                <input type="file" name="image" class="w-full">
            </div>
            <button type="submit" class="w-full bg-accent text-white py-2 rounded hover:bg-opacity-90 transition duration-200">
                Add Task
            </button>
        </form>
    </div>
</div>
