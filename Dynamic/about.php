<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$isAdmin = isLoggedIn();

// fetch about data
$about_query = "SELECT * FROM about ORDER BY display_order ASC, id DESC";
$about_result = mysqli_query($conn, $about_query);
$about_entries = [];
if ($about_result) {
    while ($row = mysqli_fetch_assoc($about_result)) {
        $about_entries[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About Me | Angelique Campo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=IBM+Plex+Mono&family=Instrument+Sans&display=swap" rel="stylesheet" />

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- QuillJS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

    <!-- Admin Editor -->
    <link rel="stylesheet" href="css/admin-editor.css">

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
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
    </style>
</head>

<body class="relative bg-[#f5f1e8] text-gray-900 flex flex-col min-h-screen" style="background-image: url('data:image/svg+xml,%3Csvg width=\'100\' height=\'100\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23a8a394\' fill-opacity=\'0.08\'%3E%3Cpath d=\'M20 10 L30 20 L20 30 L10 20 Z M50 40 L60 50 L50 60 L40 50 Z M80 10 L90 20 L80 30 L70 20 Z\'/%3E%3C/g%3E%3C/svg%3E'); background-size: 150px 150px;">
    
    <!-- admin controls -->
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
                <a href="about.php" class="font-semibold border-b-2 border-[#2e8b57] text-[#2e8b57] pb-1">About</a>
                <a href="skills.php" class="hover:text-[#2e8b57] transition-colors">Skills</a>
                <a href="projects.php" class="hover:text-[#2e8b57] transition-colors">Projects</a>
                <a href="education.php" class="hover:text-[#2e8b57] transition-colors">Education</a>
            </div>
        </nav>

        <!-- page Content -->
        <main class="flex-grow px-8 lg:px-20 py-16">
            <!-- header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl mb-3 text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">About Me</h1>
                <p class="text-sm text-gray-700 tracking-wider" style="font-family: 'IBM Plex Mono', monospace;">Career Overview</p>
                <div class="mt-4 mx-auto h-0.5 w-24 bg-[#2e8b57] rounded-full"></div>
            </div>

                        <!-- admin add btn -->
                        <?php if ($isAdmin): ?>
                        <div class="max-w-6xl mx-auto mb-8 text-center">
                            <button onclick="openAboutCreateModal()" class="inline-block bg-[#2e8b57] text-white px-6 py-3 rounded-full hover:bg-[#247d4a] transition-all duration-300" style="font-family: 'IBM Plex Mono', monospace;">
                                ➕ Add New About Entry
                            </button>
                        </div>

                        <?php endif; ?>
                        <!-- grid -->
                        <div class="max-w-6xl mx-auto">
                            <?php if (!empty($about_entries)): 
                                $first_entry = array_shift($about_entries); 
                            ?>

                                <!-- image intro -->
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
                                    <div class="flex justify-center lg:justify-end">
                                        <img src="<?php echo htmlspecialchars($first_entry['image'] ?: 'img/about.jpg'); ?>" alt="<?php echo htmlspecialchars($first_entry['title']); ?>" class="w-[300px] h-[380px] object-cover rounded-3xl shadow-xl shadow-[#2e8b5755]" />
                                    </div>
            
                                    <!-- text for intro -->
                                    <div class="bg-white/60 backdrop-blur-sm p-8 rounded-3xl shadow-lg relative">
                                         <?php if ($isAdmin): ?>
                                        <div class="edit-controls">
                                            <button onclick="openAboutEditModal(<?php echo $first_entry['id']; ?>)" class="edit-btn">✏️</button>
                                            <button onclick="deleteItem(<?php echo $first_entry['id']; ?>, 'about')" class="delete-btn">🗑️</button>
                                        </div>
                                        <?php endif; ?>

                                        <h2 class="text-2xl font-semibold mb-4 text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">
                                            <?php echo htmlspecialchars($first_entry['title']); ?>
                                        </h2>

                                        <div class="h-0.5 w-16 bg-[#2e8b57] rounded-full mb-6"></div>
                                        <div class="text-base leading-relaxed">
                                            <?php echo $first_entry['content']; ?>
                                        </div>
                                    </div>
                                </div>
            
                                <!-- bottom -->
                                <?php if(!empty($about_entries)): ?>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                    <?php foreach ($about_entries as $entry): ?>
                                        <div class="bg-white/60 backdrop-blur-sm p-8 rounded-3xl shadow-lg relative">
                                            <?php if ($isAdmin): ?>
                                            <div class="edit-controls">
                                                <button onclick="openAboutEditModal(<?php echo $entry['id']; ?>)" class="edit-btn">✏️</button>
                                                <button onclick="deleteItem(<?php echo $entry['id']; ?>, 'about')" class="delete-btn">🗑️</button>
                                            </div>
                                            <?php endif; ?>
                                            <h3 class="text-xl font-semibold mb-4 text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">
                                                <?php echo htmlspecialchars($entry['title']); ?>
                                            </h3>

                                            <div class="h-0.5 w-12 bg-[#2e8b57] rounded-full mb-6"></div>
                                            <div class="text-base leading-relaxed">
                                                <?php echo $entry['content']; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            <?php else: ?>

                                <div class="text-center col-span-full py-16 bg-white/60 backdrop-blur-sm rounded-3xl shadow-lg">
                                    <p class="text-gray-500 text-lg mb-6">No about entries have been added yet.</p>
                                    <?php if ($isAdmin): ?>
                                    <button onclick="openAboutCreateModal()" class="inline-block bg-[#2e8b57] text-white px-8 py-3 rounded-full hover:bg-[#247d4a]">
                                        Add Your First Entry
                                    </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </main>
          
                    <!-- footer -->
                    <footer class="mt-auto text-center py-4 text-xs text-gray-600 bg-transparent backdrop-blur-sm" style="font-family: 'Instrument Sans', sans-serif;">
                        © 2025 <span class="text-[#2e8b57] font-semibold">Angelique Campo</span>. All rights reserved.
                    </footer>
                </div>
          
                <!-- about editor modal (for admin) -->
                <?php if ($isAdmin): ?>
                <div id="aboutModalOverlay" class="modal-overlay"></div>
                <div id="aboutEditorModal" class="modal-container">
                    <div class="modal-header">
                        <h2 id="aboutModalTitle" class="modal-title">✏️ Edit About Entry</h2>
                        <button onclick="closeAboutModal()" class="modal-close">×</button>
                    </div>
           
                    <form id="aboutEditorForm" onsubmit="submitAboutForm(event)">
                        <div class="modal-body">
                            <input type="hidden" id="aboutId" value="">
                            <div class="form-group">
                                <label class="form-label">Title</label>
                                <input type="text" id="aboutTitle" class="form-input">
                            </div>
            
                            <div class="form-group">
                                <label class="form-label">Content</label>
                                <div class="editor-wrapper">
                                    <div id="about-quill-editor"></div>
                                </div>
                            </div>
            
                            <div class="form-group">
                                <label class="form-label">Image (Optional)</label>
                                <div class="image-upload-area" onclick="document.getElementById('aboutImageUpload').click()">
                                    <div class="upload-icon">📸</div>
                                    <p class="upload-text">Click to upload or drag and drop</p>
                                </div>

                                <input type="file" id="aboutImageUpload" class="file-input" accept="image/*" onchange="handleImageUpload(this, 'aboutImagePreview', 'aboutPreviewImg')">
                             
                                <div id="aboutImagePreview" class="image-preview" style="display: none;">
                                    <img id="aboutPreviewImg" class="preview-img" src="" alt="Preview">
                                    <button type="button" onclick="removeImage('aboutImagePreview', 'aboutImageUpload')" class="remove-image">×</button>
                                </div>
                            </div>
                        </div>
           
                        <div class="modal-footer">
                            <button type="button" onclick="closeAboutModal()" class="btn btn-cancel">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
                <script src="js/admin-editor.js"></script>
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