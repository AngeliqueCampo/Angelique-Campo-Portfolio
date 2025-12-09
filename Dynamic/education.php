<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$isAdmin = isLoggedIn();

// fetch education data
$education_query = "SELECT * FROM education ORDER BY start_year DESC, end_year DESC, display_order ASC";
$education_result = mysqli_query($conn, $education_query);

// group education items by type
$education_items = ['education' => [], 'certification' => [], 'seminar' => []];
if ($education_result) {
    while ($item = mysqli_fetch_assoc($education_result)) {
        $education_items[$item['type']][] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Education & Certifications | Angelique Campo</title>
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

        .timeline-item {
            position: relative;
            transition: all 0.3s ease;
        }

        .timeline-item:hover .timeline-content {
            transform: translateX(10px);
            box-shadow: 0 15px 35px rgba(46, 139, 87, 0.15);
        }

        .timeline-line::before {
            content: '';
            position: absolute;
            left: 19px;
            top: 40px;
            bottom: -20px;
            width: 2px;
            background: linear-gradient(to bottom, #2e8b57, transparent);
        }

        .award-badge {
            transition: all 0.3s ease;
        }

        .award-badge:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(46, 139, 87, 0.2);
            background-color: #2e8b57;
            color: white;
        }

        .award-badge:hover h3,
        .award-badge:hover p {
            color: white;
        }

        .award-badge:hover .seminar-icon {
            color: white;
        }

        .award-badge:hover .seminar-line {
            background: linear-gradient(to right, white, transparent);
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

    <!-- container -->
    <div class="relative z-10 flex flex-col min-h-screen">
        <!-- navbar -->
        <nav class="w-full flex justify-center items-center py-6 bg-transparent backdrop-blur-sm" style="font-family: 'IBM Plex Mono', monospace;">
            <div class="flex gap-8 text-sm">
                <a href="portfolio.php" class="hover:text-[#2e8b57] transition-colors">Home</a>
                <a href="about.php" class="hover:text-[#2e8b57] transition-colors">About</a>
                <a href="skills.php" class="hover:text-[#2e8b57] transition-colors">Skills</a>
                <a href="projects.php" class="hover:text-[#2e8b57] transition-colors">Projects</a>
                <a href="education.php" class="font-semibold border-b-2 border-[#2e8b57] text-[#2e8b57] pb-1">Education</a>
            </div>
        </nav>

        <!-- content -->
        <main class="flex-grow px-8 lg:px-20 py-16">
            <!-- header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl mb-3 text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">Education & Certifications</h1>
                <p class="text-sm text-gray-700 tracking-wider" style="font-family: 'IBM Plex Mono', monospace;">Academic Journey & Achievements</p>
                <div class="mt-4 mx-auto h-0.5 w-24 bg-[#2e8b57] rounded-full"></div>
            </div>

             <!-- admin add btn -->
            <?php if ($isAdmin): ?>
            <div class="max-w-6xl mx-auto mb-8 text-center">
                <button onclick="openEducationCreateModal()" class="inline-block bg-[#2e8b57] text-white px-6 py-3 rounded-full hover:bg-[#247d4a] transition-all duration-300" style="font-family: 'IBM Plex Mono', monospace;">
                    ➕ Add New Education/Seminar Entry
                </button>
            </div>
            <?php endif; ?>

            <div class="max-w-5xl mx-auto">
                <!-- education -->
                <h2 class="text-3xl mb-10 text-gray-800 flex items-center gap-3" style="font-family: 'Instrument Serif', serif;">
                    <span class="text-4xl text-[#2e8b57]">✦</span>
                    Educational Background
                </h2>
                <div class="space-y-8 mb-20">
                    <?php if (count($education_items['education']) > 0): ?>
                        <?php foreach ($education_items['education'] as $index => $item): ?>
                            <div class="timeline-item <?php if($index < count($education_items['education']) - 1) echo 'timeline-line'; ?>">
                                <div class="flex items-start gap-6">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-[#2e8b57] flex items-center justify-center text-white font-bold z-10">
                                        <span class="text-xl">✿</span>
                                    </div>
                                    <div class="timeline-content flex-grow bg-white/70 backdrop-blur-sm p-6 rounded-3xl shadow-lg relative">
                                        <?php if ($isAdmin): ?>
                                        <div class="edit-controls">
                                            <button onclick="openEducationEditModal(<?php echo $item['id']; ?>)" class="edit-btn">✏️</button>
                                            <button onclick="deleteItem(<?php echo $item['id']; ?>, 'education')" class="delete-btn">🗑️</button>
                                        </div>
                                        <?php endif; ?>
                                        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-3 mb-3">
                                            <div>
                                                <h3 class="text-2xl font-semibold text-[#2e8b57] mb-1" style="font-family: 'Instrument Serif', serif;">
                                                    <?php echo htmlspecialchars($item['degree']); ?>
                                                </h3>
                                                <p class="text-lg text-gray-700 font-medium">
                                                    <?php echo htmlspecialchars($item['institution']); ?>
                                                </p>
                                            </div>
                                            <span class="text-sm text-gray-600 bg-[#2e8b57]/10 px-4 py-2 rounded-full whitespace-nowrap" style="font-family: 'IBM Plex Mono', monospace;">
                                                <?php echo htmlspecialchars($item['start_year']); ?> - <?php echo htmlspecialchars($item['end_year'] ?? 'Present'); ?>
                                            </span>
                                        </div>
                                        <div class="text-base text-gray-600">
                                            <?php echo $item['description']; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                         <p class="text-gray-500">No educational background added yet.</p>
                    <?php endif; ?>
                </div>

                <!-- seminars -->
                <h2 class="text-3xl mb-10 text-gray-800 flex items-center gap-3" style="font-family: 'Instrument Serif', serif;">
                    <span class="text-4xl text-[#2e8b57]">✿</span>
                    Seminars & Professional Development
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
                     <?php if (count($education_items['seminar']) > 0): ?>
                        <?php foreach ($education_items['seminar'] as $item): ?>
                             <div class="award-badge bg-white/70 backdrop-blur-sm p-6 rounded-3xl shadow-lg relative">
                                <?php if ($isAdmin): ?>
                                <div class="edit-controls">
                                    <button onclick="openEducationEditModal(<?php echo $item['id']; ?>)" class="edit-btn">✏️</button>
                                    <button onclick="deleteItem(<?php echo $item['id']; ?>, 'education')" class="delete-btn">🗑️</button>
                                </div>
                                <?php endif; ?>
                                <div class="flex items-start gap-4 mb-4">
                                    <span class="seminar-icon text-4xl text-[#2e8b57]">✦</span>
                                    <div>
                                        <h3 class="text-xl font-semibold text-[#2e8b57] mb-2" style="font-family: 'Instrument Serif', serif;">
                                            <?php echo htmlspecialchars($item['degree']); ?>
                                        </h3>
                                        <p class="text-base text-gray-700 mb-2">
                                            <?php echo htmlspecialchars($item['institution']); ?>
                                        </p>
                                        <p class="text-sm text-gray-600" style="font-family: 'IBM Plex Mono', monospace;">
                                            <?php echo htmlspecialchars($item['start_year']); ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="seminar-line h-0.5 w-full bg-gradient-to-r from-[#2e8b57] to-transparent rounded-full"></div>
                             </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 col-span-full">No seminars or certifications added yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- contact -->
            <div class="max-w-5xl mx-auto">
                <div class="text-center mt-16 bg-white/60 backdrop-blur-sm p-10 rounded-3xl shadow-lg">
                    <h3
                    class="text-2xl font-semibold text-[#2e8b57] mb-4"
                    style="font-family: 'Instrument Serif', serif;"
                    >
                    Let's Connect
                    </h3>
                    <p class="text-base text-gray-700 mb-6 max-w-2xl mx-auto">
                    Interested in collaborating or learning more about my work? 
                    Feel free to reach out through email or connect with me on GitHub.
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                    <a
                        href="mailto:maryangelique.campo.cvt@eac.edu.ph"
                        class="inline-block border-2 border-[#2e8b57] text-[#2e8b57] px-8 py-3 rounded-full hover:bg-[#2e8b57] hover:text-white transition-all duration-300"
                        style="font-family: 'IBM Plex Mono', monospace;"
                    >
                        Send Email
                    </a>
                    <a
                        href="https://github.com/AngeliqueCampo"
                        target="_blank"
                        class="inline-block bg-[#2e8b57] text-white px-8 py-3 rounded-full hover:bg-[#247d4a] transition-all duration-300"
                        style="font-family: 'IBM Plex Mono', monospace;"
                    >
                        View GitHub
                    </a>
                    </div>
                </div>
            </div>
        </main>

        <!-- footer -->
        <footer class="mt-auto text-center py-4 text-xs text-gray-600 bg-transparent backdrop-blur-sm" style="font-family: 'Instrument Sans', sans-serif;">
            © 2025 <span class="text-[#2e8b57] font-semibold">Angelique Campo</span>. All rights reserved.
        </footer>
    </div>
    
    <!-- education editor modal (for admin) -->
    <?php if ($isAdmin): ?>
    <div id="educationModalOverlay" class="modal-overlay"></div>
    <div id="educationEditorModal" class="modal-container">
        <div class="modal-header">
            <h2 id="educationModalTitle" class="modal-title">✏️ Edit Education</h2>
            <button onclick="closeEducationModal()" class="modal-close">×</button>
        </div>

        <form id="educationEditorForm" onsubmit="submitEducationForm(event)">
            <div class="modal-body">
                <input type="hidden" id="educationId" value="">
                
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select id="educationType" class="form-input">
                        <option value="education">Education</option>
                        <option value="certification">Certification</option>
                        <option value="seminar">Seminar</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Institution</label>
                    <input type="text" id="educationInstitution" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Degree/Title</label>
                    <input type="text" id="educationDegree" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Field of Study</label>
                    <input type="text" id="educationField" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Start Year</label>
                    <input type="text" id="educationStartYear" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">End Year</label>
                    <input type="text" id="educationEndYear" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <div class="editor-wrapper">
                        <div id="education-quill-editor"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Image (Optional)</label>
                    <div class="image-upload-area" onclick="document.getElementById('educationImageUpload').click()">
                        <div class="upload-icon">📸</div>
                        <p class="upload-text">Click to upload or drag and drop</p>
                    </div>
                    <input type="file" id="educationImageUpload" class="file-input" accept="image/*" onchange="handleImageUpload(this, 'educationImagePreview', 'educationPreviewImg')">
                    
                    <div id="educationImagePreview" class="image-preview" style="display: none;">
                        <img id="educationPreviewImg" class="preview-img" src="" alt="Preview">
                        <button type="button" onclick="removeImage('educationImagePreview', 'educationImageUpload')" class="remove-image">×</button>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeEducationModal()" class="btn btn-cancel">Cancel</button>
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