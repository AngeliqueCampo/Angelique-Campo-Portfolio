<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$isAdmin = isLoggedIn();

// fetch skills data
$skills_query = "SELECT * FROM skills ORDER BY display_order ASC, id DESC";
$skills_result = mysqli_query($conn, $skills_query);

// group skills by category
$skills_by_category = [];
if ($skills_result) {
    while ($skill = mysqli_fetch_assoc($skills_result)) {
        $skills_by_category[$skill['category']][] = $skill;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Technical Skills | Angelique Campo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=IBM+Plex+Mono&family=Instrument+Sans&display=swap" rel="stylesheet" />
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- QuillJS for modals -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    
    <!-- Admin Editor Styles -->
    <link rel="stylesheet" href="css/admin-editor.css">

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }

        .skill-card {
            transition: all 0.3s ease;
            position: relative;
        }

        .skill-card:hover {
            background-color: #2e8b57;
            color: white;
        }

        .skill-card:hover h2,
        .skill-card:hover ul li {
            color: white;
        }

        .skill-card:hover .divider {
            background-color: white;
        }

        .skill-card .icon-green {
            color: #2e8b57;
            transition: color 0.3s ease;
        }

        .skill-card:hover .icon-green {
            color: white;
        }
        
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
        
        .edit-controls {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            gap: 5px;
        }

        .skill-item-controls {
            display: none;
        }

        .skill-card.editing .skill-item-controls {
            display: inline-flex;
            gap: 5px;
        }
    </style>
</head>

<body class="relative bg-[#f5f1e8] text-gray-900 flex flex-col min-h-screen" style="background-image: url('data:image/svg+xml,%3Csvg width=\'100\' height=\'100\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23a8a394\' fill-opacity=\'0.08\'%3E%3Cpath d=\'M20 10 L30 20 L20 30 L10 20 Z M50 40 L60 50 L50 60 L40 50 Z M80 10 L90 20 L80 30 L70 20 Z\'/%3E%3C/g%3E%3C/svg%3E'); background-size: 150px 150px;">
    
    <!-- admin Controls -->
    <?php if ($isAdmin): ?>
    <div class="admin-controls">
        <span class="admin-btn">👋 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="logout.php" onclick="return confirmLogout()" class="admin-btn">🚪 Logout</a>
    </div>
    <?php endif; ?>

    <!-- overlay -->
    <div class="absolute inset-0 opacity-50 pointer-events-none" style="background-image: url('img/headerright.png'); background-repeat: no-repeat; background-size: cover; background-position: center;"></div>

    <!-- MAIN -->
    <div class="relative z-10 flex flex-col min-h-screen">
        <!-- navbar -->
        <nav class="w-full flex justify-center items-center py-6 bg-transparent backdrop-blur-sm" style="font-family: 'IBM Plex Mono', monospace;">
            <div class="flex gap-8 text-sm">
                <a href="portfolio.php" class="hover:text-[#2e8b57] transition-colors">Home</a>
                <a href="about.php" class="hover:text-[#2e8b57] transition-colors">About</a>
                <a href="skills.php" class="font-semibold border-b-2 border-[#2e8b57] text-[#2e8b57] pb-1">Skills</a>
                <a href="projects.php" class="hover:text-[#2e8b57] transition-colors">Projects</a>
                <a href="education.php" class="hover:text-[#2e8b57] transition-colors">Education</a>
            </div>
        </nav>

        <!-- content -->
        <main class="flex-grow px-8 lg:px-20 py-16">
            <!-- header -->
            <div class="text-center mb-12">
                <h1 class="text-5xl mb-3 text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">Technical Skills</h1>
                <p class="text-sm text-gray-700 tracking-wider" style="font-family: 'IBM Plex Mono', monospace;">Core Competencies</p>
                <div class="mt-4 mx-auto h-0.5 w-24 bg-[#2e8b57] rounded-full"></div>
            </div>

            <!-- admin add btn -->
            <?php if ($isAdmin): ?>
            <div class="max-w-6xl mx-auto mb-8 text-center">
                <button onclick="openSkillCreateModal()" class="inline-block bg-[#2e8b57] text-white px-6 py-3 rounded-full hover:bg-[#247d4a] transition-all duration-300" style="font-family: 'IBM Plex Mono', monospace;">
                    ➕ Add New Skill
                </button>
            </div>
            <?php endif; ?>

            <!-- skills grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 max-w-6xl mx-auto">
                <?php if (count($skills_by_category) > 0): ?>
                    <?php foreach ($skills_by_category as $category => $skills): ?>
                        <div class="skill-card bg-white/60 backdrop-blur-sm p-8 rounded-3xl shadow-lg">
                            <?php if ($isAdmin): ?>
                            <div class="edit-controls">
                                <button onclick="toggleSkillEdit(this)" class="edit-btn">✏️ Edit</button>
                            </div>
                            <?php endif; ?>
                            <div class="flex items-start gap-3 mb-4">
                                <div class="text-6xl icon-green"><?php echo htmlspecialchars($skills[0]['icon'] ?? '✦'); ?></div>
                            </div>
                            <h2 class="text-xl font-semibold mb-3 text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">
                                <?php echo htmlspecialchars($category); ?>
                            </h2>
                            <div class="divider h-0.5 w-12 bg-[#2e8b57] rounded-full mb-4"></div>
                            <ul class="space-y-2 text-base">
                                <?php foreach ($skills as $skill): ?>
                                    <li class="flex justify-between items-center">
                                        <div><?php echo $skill['skill_name']; ?></div>
                                        <?php if ($isAdmin): ?>
                                        <div class="skill-item-controls">
                                            <button onclick="openSkillEditModal(<?php echo $skill['id']; ?>)" class="edit-btn">✏️</button>
                                            <button onclick="deleteItem(<?php echo $skill['id']; ?>, 'skills')" class="delete-btn">🗑️</button>
                                        </div>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center col-span-full py-16 bg-white/60 backdrop-blur-sm rounded-3xl shadow-lg">
                        <p class="text-gray-500 text-lg mb-6">No skills have been added yet.</p>
                        <?php if ($isAdmin): ?>
                        <button onclick="openSkillCreateModal()" class="inline-block bg-[#2e8b57] text-white px-8 py-3 rounded-full hover:bg-[#247d4a]">
                            Add Your First Skill
                        </button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- button to projects -->
            <div class="mt-12 text-center">
                <a href="projects.php" class="inline-block border-2 border-[#2e8b57] text-[#2e8b57] px-8 py-3 rounded-full hover:bg-[#2e8b57] hover:text-white transition-all duration-300" style="font-family: 'IBM Plex Mono', monospace;">
                    View My Projects →
                </a>
            </div>
        </main>

        <!-- footer -->
        <footer class="mt-auto text-center py-4 text-xs text-gray-600 bg-transparent backdrop-blur-sm" style="font-family: 'Instrument Sans', sans-serif;">
            © 2025 <span class="text-[#2e8b57] font-semibold">Angelique Campo</span>. All rights reserved.
        </footer>
    </div>
    
    <!-- skill editor modal (for admin) -->
    <?php if ($isAdmin): ?>
    <div id="skillModalOverlay" class="modal-overlay"></div>
    <div id="skillEditorModal" class="modal-container">
        <div class="modal-header">
            <h2 id="skillModalTitle" class="modal-title">✏️ Edit Skill</h2>
            <button onclick="closeSkillModal()" class="modal-close">×</button>
        </div>

        <form id="skillEditorForm" onsubmit="submitSkillForm(event)">
            <div class="modal-body">
                <input type="hidden" id="skillId" value="">
                
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <input type="text" id="skillCategory" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Skill Name</label>
                    <input type="text" id="skillName" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Icon (e.g., ✦)</label>
                    <input type="text" id="skillIcon" class="form-input">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeSkillModal()" class="btn btn-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
    <script src="js/admin-editor.js"></script>
    <script>
        function toggleSkillEdit(button) {
            const card = button.closest('.skill-card');
            if (card) {
                card.classList.toggle('editing');
                if (card.classList.contains('editing')) {
                    button.innerHTML = '✔️ Done';
                } else {
                    button.innerHTML = '✏️ Edit';
                }
            }
        }
    </script>
    <?php endif; ?>
    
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
</body>
</html>
