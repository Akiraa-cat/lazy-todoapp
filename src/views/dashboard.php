<!-- src/views/dashboard.php -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Task Summary -->
    <div class="bg-primary p-6 rounded-lg shadow-lg border border-accent lg:col-span-2">
        <h2 class="text-xl font-semibold mb-4">Your Task Summary</h2>
        <?php
        $taskStats = $userModel->getTaskStats($_SESSION['user_id']);
        $completedPercentage = $taskStats['total_tasks'] > 0 ? 
            (($taskStats['total_tasks'] - $taskStats['pending_tasks']) / $taskStats['total_tasks']) * 100 : 0;
        ?>
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-secondary p-4 rounded-lg text-center">
                <div class="text-2xl font-bold"><?= $taskStats['total_tasks'] ?></div>
                <div class="text-sm text-textSecondary">Total Tasks</div>
            </div>
            <div class="bg-highlight1 p-4 rounded-lg text-center">
                <div class="text-2xl font-bold"><?= $taskStats['pending_tasks'] ?></div>
                <div class="text-sm text-textSecondary">Pending Tasks</div>
            </div>
            <div class="bg-highlight2 p-4 rounded-lg text-center">
                <div class="text-2xl font-bold"><?= round($completedPercentage) ?>%</div>
                <div class="text-sm text-textSecondary">Completion</div>
            </div>
        </div>
        
        <div class="mb-4">
            <div class="w-full bg-secondary rounded-full h-4">
                <div class="bg-highlight2 h-4 rounded-full" style="width: <?= $completedPercentage ?>%"></div>
            </div>
        </div>
        
        <div class="flex justify-between">
            <span class="text-sm text-highlight2">Completed</span>
            <span class="text-sm text-highlight1">Pending</span>
        </div>
    </div>
    
    <!-- Quick Add Task -->
    <div class="bg-primary p-6 rounded-lg shadow-lg border border-accent">
        <h2 class="text-xl font-semibold mb-4">Quick Add</h2>
        <form action="index.php?page=tasks" method="POST">
            <input type="text" name="title" placeholder="Task title" class="w-full px-3 py-2 mb-3 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1" required>
            <input type="date" name="date" class="w-full px-3 py-2 mb-3 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1" required>
            <button type="submit" class="w-full bg-accent text-white py-2 rounded hover:bg-opacity-90 transition duration-200">
                Add Task
            </button>
        </form>
    </div>
</div>

<!-- Calendar Section -->
<div class="mt-8">
    <h2 class="text-xl font-semibold mb-4">Your Calendar</h2>
    <?php include 'calendar.php'; ?>
</div>
