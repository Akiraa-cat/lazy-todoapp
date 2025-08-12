<!-- src/views/partials/leaderboard.php -->
<div id="leaderboard" class="fixed top-4 right-4 bg-primary rounded-lg shadow-xl border border-accent p-4 w-64 z-50 hidden">
    <div class="flex justify-between items-center mb-2">
        <h3 class="text-lg font-semibold">Leaderboard</h3>
        <button id="close-leaderboard" class="text-textSecondary hover:text-highlight1">&times;</button>
    </div>
    
    <?php 
    $leaderboard = $taskController->getLeaderboard();
    if (!empty($leaderboard)): ?>
        <div class="space-y-3">
            <?php foreach ($leaderboard as $index => $user): 
                $medals = ['🥇', '🥈', '🥉'];
                $emoji = $index < 3 ? $medals[$index] : '🦥';
            ?>
                <div class="flex items-center justify-between p-2 <?= $user['username'] == $_SESSION['username'] ? 'bg-accent bg-opacity-20 rounded' : '' ?>">
                    <div class="flex items-center">
                        <span class="mr-2"><?= $emoji ?></span>
                        <span><?= $user['username'] ?></span>
                    </div>
                    <span class="text-danger font-semibold"><?= $user['pending_tasks'] ?></span>
                </div>
                <?php if ($index === 0): ?>
                    <div class="text-center text-xs text-textSecondary">
                        Top Lazy Player: <?= $user['username'] ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-4 text-textSecondary">
            No data yet
        </div>
    <?php endif; ?>
</div>

<script>
    // Toggle leaderboard
    document.getElementById('toggle-leaderboard').addEventListener('click', function() {
        const leaderboard = document.getElementById('leaderboard');
        leaderboard.classList.toggle('hidden');
    });

    document.getElementById('close-leaderboard').addEventListener('click', function() {
        document.getElementById('leaderboard').classList.add('hidden');
    });

    <?php if (!empty($leaderboard) && $leaderboard[0]['username'] == $_SESSION['username']): ?>
        // Show Belphegor popup for top lazy player
        setTimeout(() => {
            alert('Congratulations! You are the Lazy King this week!\n\nBelphegor, Demon of Sloth, approves your laziness. 🦥');
        }, 1000);
    <?php endif; ?>
</script>
