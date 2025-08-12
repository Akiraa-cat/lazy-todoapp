<!-- src/views/profile.php -->
<?php
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM settings WHERE user_id = ?");
$stmt->execute([$userId]);
$settings = $stmt->fetch() ?: ['always_pop' => 0];
?>

<div class="max-w-md mx-auto bg-primary rounded-lg shadow-lg p-8 mt-10">
    <h2 class="text-2xl font-bold mb-6">Profile Settings</h2>
    
    <div class="mb-6">
        <div class="flex items-center mb-4">
            <div class="w-16 h-16 rounded-full bg-accent flex items-center justify-center text-2xl font-bold">
                <?= strtoupper(substr($user['username'], 0, 1)) ?>
            </div>
            <div class="ml-4">
                <h3 class="text-xl"><?= $user['username'] ?></h3>
                <p class="text-textSecondary">Member since <?= date('M Y', strtotime($user['created_at'])) ?></p>
            </div>
        </div>
    </div>
    
    <form action="index.php?page=profile" method="POST">
        <div class="mb-4">
            <label class="flex items-center cursor-pointer">
                <div class="relative">
                    <input type="checkbox" name="always_pop" class="sr-only" <?= $settings['always_pop'] ? 'checked' : '' ?>>
                    <div class="block bg-secondary w-14 h-8 rounded-full"></div>
                    <div class="dot absolute left-1 top-1 bg-white w-6 h-6 rounded-full transition"></div>
                </div>
                <div class="ml-3 text-textSecondary">
                    Always show leaderboard
                </div>
            </label>
        </div>
        
        <div class="mt-6">
            <button type="submit" class="bg-accent text-white px-4 py-2 rounded hover:bg-opacity-90 transition duration-200">
                Save Settings
            </button>
        </div>
    </form>
    
    <div class="mt-8 pt-4 border-t border-accent">
        <h4 class="text-textSecondary mb-2">Account Actions</h4>
        <a href="?action=logout" class="text-danger hover:underline">Logout</a>
    </div>
</div>

<script>
    // Toggle switch styling
    const checkbox = document.querySelector('input[name="always_pop"]');
    checkbox.addEventListener('change', function() {
        const dot = document.querySelector('.dot');
        const block = document.querySelector('.relative .block');
        
        if (this.checked) {
            dot.classList.add('translate-x-6');
            dot.classList.remove('bg-white');
            dot.classList.add('bg-highlight1');
            block.classList.remove('bg-secondary');
            block.classList.add('bg-highlight1');
            block.classList.add('bg-opacity-20');
        } else {
            dot.classList.remove('translate-x-6');
            dot.classList.add('bg-white');
            dot.classList.remove('bg-highlight1');
            block.classList.add('bg-secondary');
            block.classList.remove('bg-highlight1');
            block.classList.remove('bg-opacity-20');
        }
    });
</script>
