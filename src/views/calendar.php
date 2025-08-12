<!-- src/views/calendar.php -->
<?php
$currentMonth = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$monthName = date('F Y', strtotime($currentMonth));
$daysInMonth = date('t', strtotime($currentMonth));
$firstDay = date('N', strtotime($currentMonth . '-01'));
$today = date('Y-m-d');

// Get tasks for the month
$startDate = date('Y-m-01', strtotime($currentMonth));
$endDate = date('Y-m-t', strtotime($currentMonth));
$tasks = $taskModel->getAllForUser($_SESSION['user_id']); // Filtered by month in actual implementation
?>

<div class="bg-primary p-6 rounded-lg shadow-lg border border-accent">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold"><?= $monthName ?></h3>
        <div class="flex space-x-2">
            <a href="?page=dashboard&month=<?= date('Y-m', strtotime($currentMonth . ' -1 month')) ?>" class="px-3 py-1 bg-secondary rounded hover:bg-opacity-90">Previous</a>
            <a href="?page=dashboard&month=<?= date('Y-m') ?>" class="px-3 py-1 bg-accent rounded hover:bg-opacity-90">Today</a>
            <a href="?page=dashboard&month=<?= date('Y-m', strtotime($currentMonth . ' +1 month')) ?>" class="px-3 py-1 bg-secondary rounded hover:bg-opacity-90">Next</a>
        </div>
    </div>
    
    <div class="grid grid-cols-7 gap-1">
        <?php 
        $dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        foreach ($dayNames as $day): ?>
            <div class="text-center font-semibold py-2 text-textSecondary"><?= $day ?></div>
        <?php endforeach; ?>
        
        <?php 
        // Empty cells for days before the first day of month
        for ($i = 1; $i < $firstDay; $i++): ?>
            <div class="h-16 border border-opacity-10 rounded-sm"></div>
        <?php endfor; ?>
        
        <?php 
        // Days of the month
        for ($day = 1; $day <= $daysInMonth; $day++): 
            $currentDate = date('Y-m-d', strtotime($currentMonth . '-' . str_pad($day, 2, '0', STR_PAD_LEFT)));
            $hasTasks = false;
            $taskColor = '';
            
            foreach($tasks as $task) {
                if ($task['date'] == $currentDate) {
                    $hasTasks = true;
                    $taskColor = $task['category_color'];
                    break;
                }
            }
        ?>
            <div 
                class="h-16 border border-opacity-10 rounded-sm p-1 cursor-pointer calendar-day <?= $currentDate == $today ? 'bg-accent bg-opacity-20' : '' ?>" 
                data-date="<?= $currentDate ?>"
                onclick="location.href='?page=tasks&date=<?= $currentDate ?>'"
            >
                <div class="text-right text-sm <?= $currentDate == $today ? 'font-bold' : '' ?>"><?= $day ?></div>
                <?php if ($hasTasks): ?>
                    <div class="w-3 h-3 rounded-full mx-auto mt-1" style="background-color: <?= $taskColor ?>"></div>
                <?php endif; ?>
            </div>
        <?php endfor; ?>
    </div>
</div>
