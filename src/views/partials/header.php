<!-- src/views/partials/header.php -->
<header class="bg-primary border-b border-accent sticky top-0 z-10">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <div class="flex items-center">
            <h1 class="text-2xl font-bold logo">Lazy To-Do 🦥</h1>
            <nav class="ml-8 hidden md:block">
                <ul class="flex space-x-6">
                    <li><a href="?page=dashboard" class="hover:text-highlight1 transition duration-200">Dashboard</a></li>
                    <li><a href="?page=tasks" class="hover:text-highlight1 transition duration-200">Tasks</a></li>
                    <li><a href="?page=calendar" class="hover:text-highlight1 transition duration-200">Calendar</a></li>
                </ul>
            </nav>
        </div>
        <div class="flex items-center space-x-4">
            <button id="toggle-leaderboard" class="bg-secondary px-3 py-1 rounded hover:bg-opacity-90 hidden md:block">
                Leaderboard
            </button>
            <div class="relative">
                <div class="w-8 h-8 rounded-full bg-highlight1 flex items-center justify-center cursor-pointer">
                    <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                </div>
                <div class="absolute right-0 mt-2 w-48 bg-primary rounded-md shadow-lg py-1 z-20 hidden" id="user-menu">
                    <a href="?page=profile" class="block px-4 py-2 hover:bg-accent hover:bg-opacity-20">Profile</a>
                    <a href="?action=logout" class="block px-4 py-2 hover:bg-danger hover:bg-opacity-20">Logout</a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    // Toggle user menu
    document.querySelector('.relative').addEventListener('click', function() {
        document.getElementById('user-menu').classList.toggle('hidden');
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.relative')) {
            document.getElementById('user-menu').classList.add('hidden');
        }
    });
</script>
