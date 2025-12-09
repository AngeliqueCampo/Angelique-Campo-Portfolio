<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$isAdmin = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Angelique Campo | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=IBM+Plex+Mono&family=Instrument+Sans&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }

        .nav-button {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nav-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: #2e8b57;
            transition: width 0.4s ease, height 0.4s ease, top 0.4s ease, left 0.4s ease;
            transform: translate(-50%, -50%);
            z-index: -1;
        }

        .nav-button:hover::before {
            width: 120%;
            height: 300%;
        }

        .nav-button:hover {
            color: white;
            border-color: #2e8b57;
        }

        .hero-image {
            transition: transform 0.5s ease;
        }

        .hero-image:hover {
            transform: scale(1.02);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        /* admin controls */
        .admin-controls {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            gap: 10px;
        }

        .admin-btn {
            background: white;
            border: 2px solid #2e8b57;
            color: #2e8b57;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'IBM Plex Mono', monospace;
        }

        .admin-btn:hover {
            background: #2e8b57;
            color: white;
        }
    </style>
</head>

<body>
    <!-- admin controls -->
    <?php if ($isAdmin): ?>
    <div class="admin-controls">
        <span class="admin-btn">👋 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="logout.php" onclick="return confirmLogout()" class="admin-btn">🚪 Logout</a>
    </div>
    <?php else: ?>
    <div class="admin-controls">
        <a href="index.php" class="admin-btn">🔑 Admin Login</a>
    </div>
    <?php endif; ?>

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- LEFT -->
        <div class="lg:w-1/2 bg-[#f5f1e8] flex items-center justify-center p-8 lg:p-12 relative overflow-hidden">
            <div class="absolute top-10 left-10 text-6xl text-[#2e8b57]/20 float-animation">✦</div>
            <div class="absolute bottom-20 right-10 text-5xl text-[#2e8b57]/20 float-animation" style="animation-delay: 1s;">✿</div>
            
            <div class="w-full max-w-lg relative z-10">
                <img
                    src="img/headerleft.png"
                    alt="Angelique Campo"
                    class="hero-image w-full h-[520px] object-cover object-[center_5%] rounded-3xl shadow-2xl shadow-[#2e8b57]/20"
                />
                
                <div class="absolute -bottom-4 -right-4 bg-white/90 backdrop-blur-sm px-6 py-3 rounded-2xl shadow-xl border-2 border-[#2e8b57]/20">
                    <p class="text-sm text-gray-600" style="font-family: 'IBM Plex Mono', monospace;">
                        📍 Dasmariñas, Cavite, PH
                    </p>
                </div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="lg:w-1/2 bg-[#d4cdc1] flex items-center justify-center p-8 lg:p-16 relative"
            style="background-image: url('data:image/svg+xml,%3Csvg width=\'100\' height=\'100\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23a8a394\' fill-opacity=\'0.1\'%3E%3Cpath d=\'M20 10 L30 20 L20 30 L10 20 Z M50 40 L60 50 L50 60 L40 50 Z M80 10 L90 20 L80 30 L70 20 Z\'/%3E%3C/g%3E%3C/svg%3E'); background-size: 150px 150px;">
            
            <div class="absolute inset-0 opacity-60 pointer-events-none"
                style="background-image: url('img/headerright.png'); background-repeat: no-repeat; background-size: cover; background-position: center;">
            </div>

            <div class="w-full max-w-lg relative z-10">
                <div class="inline-block bg-white/80 backdrop-blur-sm px-4 py-2 rounded-full mb-4 shadow-md">
                    <p class="text-sm text-[#2e8b57] font-semibold" style="font-family: 'IBM Plex Mono', monospace;">
                        👋 Welcome to my portfolio
                    </p>
                </div>

                <h1 class="text-5xl lg:text-6xl mb-4 leading-tight" style="font-family: 'Instrument Serif', serif;">
                    Hi, I'm Angelique.
                </h1>

                <p class="text-sm mb-3 text-gray-700" style="font-family: 'IBM Plex Mono', monospace;">
                    22F. Filipino. Programmer.
                </p>

                <div class="h-0.5 w-20 bg-[#2e8b57] rounded-full mb-8"></div>

                <p class="text-base text-gray-700 mb-8 leading-relaxed">
                    Computer Science student passionate about creating meaningful web experiences. 
                    Currently exploring the intersection of design and development.
                </p>

                <div class="space-y-4">
                    <a href="about.php" class="nav-button block w-full text-center py-4 px-6 bg-white border-2 border-black rounded-full transition-all duration-300 relative z-0" style="font-family: 'IBM Plex Mono', monospace;">
                        ABOUT ME
                    </a>

                    <a href="skills.php" class="nav-button block w-full text-center py-4 px-6 bg-white border-2 border-black rounded-full transition-all duration-300 relative z-0" style="font-family: 'IBM Plex Mono', monospace;">
                        TECHNICAL SKILLS
                    </a>

                    <a href="projects.php" class="nav-button block w-full text-center py-4 px-6 bg-white border-2 border-black rounded-full transition-all duration-300 relative z-0" style="font-family: 'IBM Plex Mono', monospace;">
                        PROJECTS
                    </a>

                    <a href="education.php" class="nav-button block w-full text-center py-4 px-6 bg-white border-2 border-black rounded-full transition-all duration-300 relative z-0" style="font-family: 'IBM Plex Mono', monospace;">
                        EDUCATION & CERTIFICATIONS
                    </a>
                </div>

                <div class="mt-8 flex gap-4 justify-center lg:justify-start">
                    <a href="https://github.com/AngeliqueCampo" target="_blank" class="w-10 h-10 rounded-full bg-white/80 backdrop-blur-sm flex items-center justify-center hover:bg-[#2e8b57] hover:text-white transition-all duration-300 shadow-md" title="GitHub">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </a>

                    <a href="mailto:maryangelique.campo.cvt@eac.edu.ph" class="w-10 h-10 rounded-full bg-white/80 backdrop-blur-sm flex items-center justify-center hover:bg-[#2e8b57] hover:text-white transition-all duration-300 shadow-md" title="Email">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <p class="absolute bottom-4 left-1/2 -translate-x-1/2 text-xs text-gray-600 text-center" style="font-family: 'Instrument Sans', sans-serif;">
                © 2025 Angelique Campo. All rights reserved.
            </p>
        </div>
    </div>

    <?php if ($isAdmin): ?>
    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Logout?',
                text: 'Are you sure you want to logout?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2e8b57',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, logout',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'logout.php';
                }
            });
            return false;
        }
    </script>
    <?php endif; ?>
</body>
</html>