<!-- src/views/login.php -->
<div class="max-w-md mx-auto bg-primary rounded-lg shadow-lg overflow-hidden p-8 mt-10">
    <h2 class="text-2xl font-bold text-center mb-6">Lazy Login 🦥</h2>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-danger text-white p-3 mb-4 rounded">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-highlight2 text-white p-3 mb-4 rounded">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="mb-4">
            <label class="block text-textSecondary mb-2">Username</label>
            <input type="text" name="username" class="w-full px-3 py-2 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1" required>
        </div>
        <div class="mb-6">
            <label class="block text-textSecondary mb-2">Password</label>
            <input type="password" name="password" class="w-full px-3 py-2 bg-primary border border-accent rounded focus:outline-none focus:border-highlight1" required>
        </div>
        <button type="submit" class="w-full bg-accent text-white py-2 rounded hover:bg-opacity-90 transition duration-200">
            Login
        </button>
        <div class="text-center mt-4 text-textSecondary">
            Don't have an account? <a href="register.php" class="text-highlight1 hover:underline">Register here</a>
        </div>
    </form>
</div>
