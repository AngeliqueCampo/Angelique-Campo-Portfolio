<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// redirect if already logged in
if (isLoggedIn()) {
    header('Location: portfolio.php'); 
    exit();
}

$error = '';

// handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (login($username, $password)) {
        header('Location: portfolio.php'); 
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Portfolio CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=IBM+Plex+Mono&family=Instrument+Sans&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-[#f5f1e8] min-h-screen flex items-center justify-center" 
      style="background-image: url('img/headerright.png'); background-size: cover; background-position: center;">
    
    <div class="w-full max-w-md">
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-2xl p-8">
            <!-- header -->
            <div class="text-center mb-8">
                <div class="text-6xl mb-4 text-[#2e8b57]">✺</div>
                <h1 class="text-4xl mb-2 text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">
                    Portfolio Resume
                </h1>
                <p class="text-sm text-gray-600" style="font-family: 'IBM Plex Mono', monospace;">
                    Admin Login
                </p>
                <div class="mt-3 mx-auto h-0.5 w-16 bg-[#2e8b57] rounded-full"></div>
            </div>

            <!-- error Message -->
            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                ❌ <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <!-- login Form -->
            <form method="POST" action="" class="space-y-6">
                <!-- username -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2" style="font-family: 'IBM Plex Mono', monospace;">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#2e8b57] focus:outline-none transition-colors"
                        placeholder="Enter username"
                    >
                </div>

                <!-- password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2" style="font-family: 'IBM Plex Mono', monospace;">
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#2e8b57] focus:outline-none transition-colors"
                        placeholder="Enter password"
                    >
                </div>

                <!-- submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-[#2e8b57] text-white py-3 rounded-xl hover:bg-[#247d4a] transition-all duration-300 font-medium shadow-lg hover:shadow-xl"
                    style="font-family: 'IBM Plex Mono', monospace;"
                >
                    Login
                </button>
            </form>

            <!-- view as guest -->
            <div class="mt-6 text-center">
                <a href="portfolio.php" class="text-sm text-[#2e8b57] hover:underline transition-colors" style="font-family: 'IBM Plex Mono', monospace;">
                    View Portfolio (Guest Mode)
                </a>
            </div>

        </div>
    </div>
</body>
</html>