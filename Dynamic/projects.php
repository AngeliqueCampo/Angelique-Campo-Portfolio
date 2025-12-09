<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$isAdmin = isLoggedIn();

// fetch projects data
$projects_query = "SELECT * FROM projects ORDER BY display_order ASC, id DESC";
$projects_result = mysqli_query($conn, $projects_query);

// separate projects by type
$professional_projects = [];
$academic_projects = [];
if ($projects_result) {
    while ($project = mysqli_fetch_assoc($projects_result)) {
        if ($project['type'] === 'professional') {
            $professional_projects[] = $project;
        } else {
            $academic_projects[] = $project;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Projects & Experience | Angelique Campo</title>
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

        .experience-card {
            transition: all 0.3s ease;
            position: relative;
        }

        .experience-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(46, 139, 87, 0.2);
        }

        .project-tag {
            transition: all 0.2s ease;
        }

        .project-tag:hover {
            background-color: #2e8b57;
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
    </style>
</head>

<body class="relative bg-[#f5f1e8] text-gray-900 flex flex-col min-h-screen" style="background-image: url('data:image/svg+xml,%3Csvg width='100' height='100' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23a8a394' fill-opacity='0.08'%3E%3Cpath d='M20 10 L30 20 L20 30 L10 20 Z M50 40 L60 50 L50 60 L40 50 Z M80 10 L90 20 L80 30 L70 20 Z'/%3E%3C/g%3E%3C/svg%3E'); background-size: 150px 150px;">
    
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
                <a href="about.php" class="hover:text-[#2e8b57] transition-colors">About</a>
                <a href="skills.php" class="hover:text-[#2e8b57] transition-colors">Skills</a>
                <a href="projects.php" class="font-semibold border-b-2 border-[#2e8b57] text-[#2e8b57] pb-1">Projects</a>
                <a href="education.php" class="hover:text-[#2e8b57] transition-colors">Education</a>
            </div>
        </nav>

        <!-- content -->
        <main class="flex-grow px-8 lg:px-20 py-16">
            <!-- header -->
            <div class="max-w-6xl mx-auto mb-16">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6">
                    <div>
                        <h1 class="text-5xl mb-3 text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">Projects & Experience</h1>
                        <p class="text-sm text-gray-700 tracking-wider" style="font-family: 'IBM Plex Mono', monospace;">Building meaningful digital solutions</p>
                    </div>
                    <a href="https://github.com/AngeliqueCampo" target="_blank" class="flex items-center gap-2 border-2 border-[#2e8b57] text-[#2e8b57] px-6 py-2 rounded-full hover:bg-[#2e8b57] hover:text-white transition-all duration-300" style="font-family: 'IBM Plex Mono', monospace;">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"></path></svg>
                        View GitHub
                    </a>
                </div>
                <div class="mt-4 h-0.5 w-24 bg-[#2e8b57] rounded-full"></div>
            </div>

            <!-- admin add btn -->
            <?php if ($isAdmin): ?>
            <div class="max-w-6xl mx-auto mb-8 text-center">
                <button onclick="openProjectCreateModal()" class="inline-block bg-[#2e8b57] text-white px-6 py-3 rounded-full hover:bg-[#247d4a] transition-all duration-300" style="font-family: 'IBM Plex Mono', monospace;">
                    ➕ Add New Project
                </button>
            </div>
            <?php endif; ?>

            <!-- projects grid -->
            <div class="max-w-6xl mx-auto">
                <!-- professional experience -->
                <div class="mb-16">
                    <div class="grid grid-cols-1 gap-8">
                        <?php if (count($professional_projects) > 0): ?>
                            <?php foreach ($professional_projects as $project): ?>
                                <div class="experience-card bg-white/70 backdrop-blur-sm p-8 rounded-3xl shadow-lg">
                                    <?php if ($isAdmin): ?>
                                    <div class="edit-controls">
                                        <button onclick="openProjectEditModal(<?php echo $project['id']; ?>)" class="edit-btn">✏️</button>
                                        <button onclick="deleteItem(<?php echo $project['id']; ?>, 'projects')" class="delete-btn">🗑️</button>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($project['image']): ?>
                                    <a href="<?php echo htmlspecialchars($project['project_url'] ?: '#'); ?>" target="_blank">
                                        <img src="uploads/projects/<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="w-full h-64 object-cover rounded-2xl mb-6 shadow-lg">
                                    </a>
                                    <?php endif; ?>

                                    <h3 class="text-xl font-semibold text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">
                                        <?php echo htmlspecialchars($project['title']); ?>
                                    </h3>
                                    <p class="text-sm text-gray-600 mb-4"><?php echo htmlspecialchars($project['company']); ?></p>
                                    <div class="text-base leading-relaxed my-4">
                                        <?php echo $project['description']; ?>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <?php 
                                        $techs = explode(',', $project['technologies']);
                                        foreach ($techs as $tech):
                                        ?>
                                            <span class="project-tag text-xs px-3 py-1 bg-[#2e8b57]/10 text-[#2e8b57] rounded-full border border-[#2e8b57]/20">
                                                <?php echo htmlspecialchars(trim($tech)); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="flex gap-4 mt-6">
                                        <?php if ($project['project_url']): ?>
                                        <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" class="inline-block bg-[#2e8b57] text-white px-6 py-2 rounded-full hover:bg-[#247d4a] transition-all duration-300 text-sm">
                                            Live Demo
                                        </a>
                                        <?php endif; ?>
                                         <?php if ($project['github_url']): ?>
                                        <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank" class="inline-block border-2 border-[#2e8b57] text-[#2e8b57] px-6 py-2 rounded-full hover:bg-[#2e8b57] hover:text-white transition-all duration-300 text-sm">
                                            Source Code
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center col-span-full py-16 bg-white/60 backdrop-blur-sm rounded-3xl shadow-lg">
                                <p class="text-gray-500 text-lg">No professional experience has been added yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- academic & personal projects -->
                <div>
                    <h2 class="text-3xl text-center mb-2 text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">Academic & Personal Projects</h2>
                    <div class="h-0.5 w-20 bg-[#2e8b57] rounded-full mx-auto mb-10"></div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php if (count($academic_projects) > 0): ?>
                            <?php foreach ($academic_projects as $project): ?>
                                <div class="experience-card bg-white/70 backdrop-blur-sm p-8 rounded-3xl shadow-lg">
                                    <?php if ($isAdmin): ?>
                                    <div class="edit-controls">
                                        <button onclick="openProjectEditModal(<?php echo $project['id']; ?>)" class="edit-btn">✏️</button>
                                        <button onclick="deleteItem(<?php echo $project['id']; ?>, 'projects')" class="delete-btn">🗑️</button>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($project['image']): ?>
                                    <a href="<?php echo htmlspecialchars($project['project_url'] ?: '#'); ?>" target="_blank">
                                        <img src="uploads/projects/<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="w-full h-64 object-cover rounded-2xl mb-6 shadow-lg">
                                    </a>
                                    <?php endif; ?>

                                    <h3 class="text-xl font-semibold text-[#2e8b57]" style="font-family: 'Instrument Serif', serif;">
                                        <?php echo htmlspecialchars($project['title']); ?>
                                    </h3>
                                     <p class="text-sm text-gray-600 mb-4"><?php echo htmlspecialchars($project['company']); ?></p>
                                    <div class="text-base leading-relaxed my-4">
                                        <?php echo $project['description']; ?>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <?php 
                                        $techs = explode(',', $project['technologies']);
                                        foreach ($techs as $tech):
                                        ?>
                                            <span class="project-tag text-xs px-3 py-1 bg-[#2e8b57]/10 text-[#2e8b57] rounded-full border border-[#2e8b57]/20">
                                                <?php echo htmlspecialchars(trim($tech)); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="flex gap-4 mt-6">
                                        <?php if ($project['project_url']): ?>
                                        <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" class="inline-block bg-[#2e8b57] text-white px-6 py-2 rounded-full hover:bg-[#247d4a] transition-all duration-300 text-sm">
                                            Live Demo
                                        </a>
                                        <?php endif; ?>
                                         <?php if ($project['github_url']): ?>
                                        <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank" class="inline-block border-2 border-[#2e8b57] text-[#2e8b57] px-6 py-2 rounded-full hover:bg-[#2e8b57] hover:text-white transition-all duration-300 text-sm">
                                            Source Code
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                             <div class="text-center col-span-full py-16 bg-white/60 backdrop-blur-sm rounded-3xl shadow-lg">
                                <p class="text-gray-500 text-lg">No academic or personal projects have been added yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                 <?php if (count($professional_projects) === 0 && count($academic_projects) === 0): ?>
                    <div class="text-center col-span-full py-16 bg-white/60 backdrop-blur-sm rounded-3xl shadow-lg">
                        <p class="text-gray-500 text-lg mb-6">No projects have been added yet.</p>
                        <?php if ($isAdmin): ?>
                        <button onclick="openProjectCreateModal()" class="inline-block bg-[#2e8b57] text-white px-8 py-3 rounded-full hover:bg-[#247d4a]">
                            Add Your First Project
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

    <!-- editor modal (for projects) -->
    <?php if ($isAdmin): ?>
    <div id="projectModalOverlay" class="modal-overlay"></div>
    <div id="projectEditorModal" class="modal-container">
        <div class="modal-header">
            <h2 id="projectModalTitle" class="modal-title">✏️ Edit Project</h2>
            <button onclick="closeProjectModal()" class="modal-close">×</button>
        </div>

        <form id="projectEditorForm" onsubmit="submitProjectForm(event)">
            <div class="modal-body">
                <input type="hidden" id="projectId" value="">
                
                <div class="form-group">
                    <label class="form-label">Project Type</label>
                    <select id="projectType" class="form-input">
                        <option value="professional">Professional Experience</option>
                        <option value="academic">Academic/Personal Project</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Title</label>
                    <input type="text" id="projectTitle" class="form-input">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Company / Affiliation</label>
                    <input type="text" id="projectCompany" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <div class="editor-wrapper">
                        <div id="project-quill-editor"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Technologies (comma-separated)</label>
                    <input type="text" id="projectTechnologies" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Project URL</label>
                    <input type="url" id="projectUrl" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">GitHub URL</label>
                    <input type="url" id="projectGithubUrl" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Image (Optional)</label>
                    <div class="image-upload-area" onclick="document.getElementById('projectImageUpload').click()">
                        <div class="upload-icon">📸</div>
                        <p class="upload-text">Click to upload or drag and drop</p>
                    </div>
                    <input type="file" id="projectImageUpload" class="file-input" accept="image/*" onchange="handleImageUpload(this, 'projectImagePreview', 'projectPreviewImg')">
                    
                    <div id="projectImagePreview" class="image-preview" style="display: none;">
                        <img id="projectPreviewImg" class="preview-img" src="" alt="Preview">
                        <button type="button" onclick="removeImage('projectImagePreview', 'projectImageUpload')" class="remove-image">×</button>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeProjectModal()" class="btn btn-cancel">Cancel</button>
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