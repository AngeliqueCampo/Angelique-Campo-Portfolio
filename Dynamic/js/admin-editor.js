// admin editor - inline editing system
class AdminEditor {
  constructor() {
    this.aboutQuillEditor = null;
    this.projectQuillEditor = null;
    this.educationQuillEditor = null;
    this.skillQuillEditor = null;
    this.currentEditId = null;
    this.imageFile = null;
    this.existingImage = null;

    this.init();
  }

  init() {
    this.initializeEventListeners();
  }

  initializeEventListeners() {
    document.addEventListener('click', (e) => {
      if (e.target.classList.contains('modal-overlay')) {
        this.closeAllModals();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        this.closeAllModals();
      }
    });
  }

  closeAllModals() {
    this.closeAboutModal();
    this.closeProjectModal();
    this.closeEducationModal();
    this.closeSkillModal();
  }

  // initialize QuillJS editor
  initQuill(selector, instanceVar) {
    if (this[instanceVar]) {
      return;
    }
    const editorElement = document.getElementById(selector);
    if (!editorElement) return;

    this[instanceVar] = new Quill(`#${selector}`, {
      theme: 'snow',
      modules: {
        toolbar: [
          [{ header: [1, 2, 3, false] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          ['link'],
          ['clean'],
        ],
      },
      placeholder: 'Write your content here...',
    });
  }
  
  // --- ABOUT MODAL FUNC ---

  openAboutCreateModal() {
    this.currentEditId = null;
    this.imageFile = null;
    this.existingImage = null;
    
    const modal = document.getElementById('aboutEditorModal');
    const overlay = document.getElementById('aboutModalOverlay');
    const title = document.getElementById('aboutModalTitle');
    const form = document.getElementById('aboutEditorForm');

    title.innerHTML = `➕ Add New About Entry`;
    form.reset();

    this.initQuill('about-quill-editor', 'aboutQuillEditor');
    if (this.aboutQuillEditor) {
      this.aboutQuillEditor.setText('');
    }

    document.getElementById('aboutImagePreview').style.display = 'none';
    
    modal.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  async openAboutEditModal(id) {
    this.currentEditId = id;
    this.imageFile = null;

    const modal = document.getElementById('aboutEditorModal');
    const overlay = document.getElementById('aboutModalOverlay');
    const title = document.getElementById('aboutModalTitle');
    
    title.innerHTML = `✏️ Edit About Entry`;
    
    modal.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';

    try {
      const response = await fetch(`api/about/get.php?id=${id}`);
      const data = await response.json();
      if (data.success) {
        this.populateAboutForm(data.item);
      } else {
        this.showError('Failed to load about data');
        this.closeAboutModal();
      }
    } catch (error) {
      console.error('Error:', error);
      this.showError('Failed to load about data');
      this.closeAboutModal();
    }
  }

  populateAboutForm(item) {
    document.getElementById('aboutId').value = item.id;
    document.getElementById('aboutTitle').value = item.title || '';

    this.initQuill('about-quill-editor', 'aboutQuillEditor');
    if (this.aboutQuillEditor && item.content) {
      this.aboutQuillEditor.root.innerHTML = item.content;
    }

    if (item.image) {
      this.existingImage = item.image;
      const preview = document.getElementById('aboutImagePreview');
      const img = document.getElementById('aboutPreviewImg');
      img.src = item.image;
      preview.style.display = 'block';
    } else {
      this.existingImage = null;
      document.getElementById('aboutImagePreview').style.display = 'none';
    }
  }
  
  closeAboutModal() {
    const modal = document.getElementById('aboutEditorModal');
    const overlay = document.getElementById('aboutModalOverlay');
    if(modal) modal.classList.remove('active');
    if(overlay) overlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  async submitAboutForm(e) {
    e.preventDefault();

    const id = document.getElementById('aboutId').value;
    const title = document.getElementById('aboutTitle').value.trim();
    const content = this.aboutQuillEditor ? this.aboutQuillEditor.root.innerHTML.trim() : '';

    const formData = new FormData();
    formData.append('title', title);
    formData.append('content', content);

    if (this.imageFile) {
      formData.append('image', this.imageFile);
    } else if (this.existingImage) {
      formData.append('existing_image', this.existingImage);
    }

    if (id) {
      formData.append('id', id);
    }

    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';
    
    try {
      const endpoint = id ? `api/about/update.php` : `api/about/create.php`;
      const response = await fetch(endpoint, {
        method: 'POST',
        body: formData,
      });
      const data = await response.json();
      if (data.success) {
        await Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: data.message || 'Changes saved successfully',
          confirmButtonColor: '#2e8b57',
        });
        window.location.reload();
      } else {
        this.showError(data.message || 'Failed to save changes');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Save Changes';
      }
    } catch (error) {
      console.error('Error:', error);
      this.showError('An error occurred while saving');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Save Changes';
    }
  }

  // --- PROJECT MODAL FUNC ---

  openProjectCreateModal() {
    this.currentEditId = null;
    this.imageFile = null;
    this.existingImage = null;
    
    const modal = document.getElementById('projectEditorModal');
    const overlay = document.getElementById('projectModalOverlay');
    const title = document.getElementById('projectModalTitle');
    const form = document.getElementById('projectEditorForm');

    title.innerHTML = `➕ Add New Project`;
    form.reset();
    
    document.getElementById('projectType').value = 'professional';
    document.getElementById('projectCompany').value = '';

    this.initQuill('project-quill-editor', 'projectQuillEditor');
    if (this.projectQuillEditor) {
      this.projectQuillEditor.setText('');
    }

    document.getElementById('projectImagePreview').style.display = 'none';
    
    modal.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  async openProjectEditModal(id) {
    this.currentEditId = id;
    this.imageFile = null;

    const modal = document.getElementById('projectEditorModal');
    const overlay = document.getElementById('projectModalOverlay');
    const title = document.getElementById('projectModalTitle');
    
    title.innerHTML = `✏️ Edit Project`;
    
    modal.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';

    try {
      const response = await fetch(`api/projects/get.php?id=${id}`);
      const data = await response.json();
      if (data.success) {
        this.populateProjectForm(data.item);
      } else {
        this.showError('Failed to load project data');
        this.closeProjectModal();
      }
    } catch (error) {
      console.error('Error:', error);
      this.showError('Failed to load project data');
      this.closeProjectModal();
    }
  }

  populateProjectForm(item) {
    document.getElementById('projectId').value = item.id;
    document.getElementById('projectType').value = item.type || 'academic';
    document.getElementById('projectTitle').value = item.title || '';
    document.getElementById('projectCompany').value = item.company || '';
    document.getElementById('projectTechnologies').value = item.technologies || '';
    document.getElementById('projectUrl').value = item.project_url || '';
    document.getElementById('projectGithubUrl').value = item.github_url || '';

    this.initQuill('project-quill-editor', 'projectQuillEditor');
    if (this.projectQuillEditor && item.description) {
      this.projectQuillEditor.root.innerHTML = item.description;
    }

    if (item.image) {
      this.existingImage = item.image;
      const preview = document.getElementById('projectImagePreview');
      const img = document.getElementById('projectPreviewImg');
      img.src = "uploads/projects/" + item.image;
      preview.style.display = 'block';
    } else {
      this.existingImage = null;
      document.getElementById('projectImagePreview').style.display = 'none';
    }
  }
  
  closeProjectModal() {
    const modal = document.getElementById('projectEditorModal');
    const overlay = document.getElementById('projectModalOverlay');
    if(modal) modal.classList.remove('active');
    if(overlay) overlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  async submitProjectForm(e) {
    e.preventDefault();

    const id = document.getElementById('projectId').value;
    const type = document.getElementById('projectType').value;
    const title = document.getElementById('projectTitle').value.trim();
    const company = document.getElementById('projectCompany').value.trim();
    const technologies = document.getElementById('projectTechnologies').value.trim();
    const projectUrl = document.getElementById('projectUrl').value.trim();
    const githubUrl = document.getElementById('projectGithubUrl').value.trim();
    const description = this.projectQuillEditor ? this.projectQuillEditor.root.innerHTML.trim() : '';

    const formData = new FormData();
    formData.append('type', type);
    formData.append('title', title);
    formData.append('company', company);
    formData.append('description', description);
    formData.append('technologies', technologies);
    formData.append('project_url', projectUrl);
    formData.append('github_url', githubUrl);

    if (this.imageFile) {
      formData.append('image', this.imageFile);
    } else if (this.existingImage) {
      formData.append('existing_image', this.existingImage);
    }

    if (id) {
      formData.append('id', id);
    }

    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';
    
    try {
      const endpoint = id ? `api/projects/update.php` : `api/projects/create.php`;
      const response = await fetch(endpoint, {
        method: 'POST',
        body: formData,
      });
      const data = await response.json();
      if (data.success) {
        await Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: data.message || 'Changes saved successfully',
          confirmButtonColor: '#2e8b57',
        });
        window.location.reload();
      } else {
        this.showError(data.message || 'Failed to save changes');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Save Changes';
      }
    } catch (error) {
      console.error('Error:', error);
      this.showError('An error occurred while saving');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Save Changes';
    }
  }


  // --- EDUCATION MODAL FUNC ---

  openEducationCreateModal() {
    this.currentEditId = null;
    this.imageFile = null;
    this.existingImage = null;
    
    const modal = document.getElementById('educationEditorModal');
    const overlay = document.getElementById('educationModalOverlay');
    const title = document.getElementById('educationModalTitle');
    const form = document.getElementById('educationEditorForm');

    title.innerHTML = `➕ Add New Education Entry`;
    form.reset();

    this.initQuill('education-quill-editor', 'educationQuillEditor');
    if (this.educationQuillEditor) {
      this.educationQuillEditor.setText('');
    }

    document.getElementById('educationImagePreview').style.display = 'none';
    
    modal.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  async openEducationEditModal(id) {
    this.currentEditId = id;
    this.imageFile = null;

    const modal = document.getElementById('educationEditorModal');
    const overlay = document.getElementById('educationModalOverlay');
    const title = document.getElementById('educationModalTitle');
    
    title.innerHTML = `✏️ Edit Education Entry`;
    
    modal.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';

    try {
      const response = await fetch(`api/education/get.php?id=${id}`);
      const data = await response.json();
      if (data.success) {
        this.populateEducationForm(data.item);
      } else {
        this.showError('Failed to load education data');
        this.closeEducationModal();
      }
    } catch (error) {
      console.error('Error:', error);
      this.showError('Failed to load education data');
      this.closeEducationModal();
    }
  }

  populateEducationForm(item) {
    document.getElementById('educationId').value = item.id;
    document.getElementById('educationType').value = item.type || 'education';
    document.getElementById('educationInstitution').value = item.institution || '';
    document.getElementById('educationDegree').value = item.degree || '';
    document.getElementById('educationField').value = item.field || '';
    document.getElementById('educationStartYear').value = item.start_year || '';
    document.getElementById('educationEndYear').value = item.end_year || '';
    
    this.initQuill('education-quill-editor', 'educationQuillEditor');
    if (this.educationQuillEditor && item.description) {
      this.educationQuillEditor.root.innerHTML = item.description;
    }

    if (item.image) {
      this.existingImage = item.image;
      const preview = document.getElementById('educationImagePreview');
      const img = document.getElementById('educationPreviewImg');
      img.src = item.image;
      preview.style.display = 'block';
    } else {
      this.existingImage = null;
      document.getElementById('educationImagePreview').style.display = 'none';
    }
  }
  
  closeEducationModal() {
    const modal = document.getElementById('educationEditorModal');
    const overlay = document.getElementById('educationModalOverlay');
    if(modal) modal.classList.remove('active');
    if(overlay) overlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  async submitEducationForm(e) {
    e.preventDefault();

    const id = document.getElementById('educationId').value;
    const type = document.getElementById('educationType').value;
    const institution = document.getElementById('educationInstitution').value.trim();
    const degree = document.getElementById('educationDegree').value.trim();
    const field = document.getElementById('educationField').value.trim();
    const startYear = document.getElementById('educationStartYear').value.trim();
    const endYear = document.getElementById('educationEndYear').value.trim();
    const description = this.educationQuillEditor ? this.educationQuillEditor.root.innerHTML.trim() : '';

    const formData = new FormData();
    formData.append('type', type);
    formData.append('institution', institution);
    formData.append('degree', degree);
    formData.append('field', field);
    formData.append('start_year', startYear);
    formData.append('end_year', endYear);
    formData.append('description', description);

    if (this.imageFile) {
      formData.append('image', this.imageFile);
    } else if (this.existingImage) {
      formData.append('existing_image', this.existingImage);
    }

    if (id) {
      formData.append('id', id);
    }

    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';
    
    try {
      const endpoint = id ? `api/education/update.php` : `api/education/create.php`;
      const response = await fetch(endpoint, {
        method: 'POST',
        body: formData,
      });
      const data = await response.json();
      if (data.success) {
        await Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: data.message || 'Changes saved successfully',
          confirmButtonColor: '#2e8b57',
        });
        window.location.reload();
      } else {
        this.showError(data.message || 'Failed to save changes');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Save Changes';
      }
    } catch (error) {
      console.error('Error:', error);
      this.showError('An error occurred while saving');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Save Changes';
    }
  }
  
  // --- SKILL MODAL FUNC ---

  openSkillCreateModal() {
    this.currentEditId = null;
    this.imageFile = null;
    this.existingImage = null;
    
    const modal = document.getElementById('skillEditorModal');
    const overlay = document.getElementById('skillModalOverlay');
    const title = document.getElementById('skillModalTitle');
    const form = document.getElementById('skillEditorForm');

    title.innerHTML = `➕ Add New Skill`;
    form.reset();

    this.initQuill('skill-quill-editor', 'skillQuillEditor');
    if (this.skillQuillEditor) {
      this.skillQuillEditor.setText('');
    }
    
    modal.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  async openSkillEditModal(id) {
    this.currentEditId = id;
    this.imageFile = null;

    const modal = document.getElementById('skillEditorModal');
    const overlay = document.getElementById('skillModalOverlay');
    const title = document.getElementById('skillModalTitle');
    
    title.innerHTML = `✏️ Edit Skill`;
    
    modal.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';

    try {
      const response = await fetch(`api/skills/get.php?id=${id}`);
      const data = await response.json();
      if (data.success) {
        this.populateSkillForm(data.item);
      } else {
        this.showError('Failed to load skill data');
        this.closeSkillModal();
      }
    } catch (error) {
      console.error('Error:', error);
      this.showError('Failed to load skill data');
      this.closeSkillModal();
    }
  }

  populateSkillForm(item) {
    document.getElementById('skillId').value = item.id;
    document.getElementById('skillCategory').value = item.category || '';
    document.getElementById('skillIcon').value = item.icon || '';
    
    document.getElementById('skillName').value = item.skill_name || '';
  }
  
  closeSkillModal() {
    const modal = document.getElementById('skillEditorModal');
    const overlay = document.getElementById('skillModalOverlay');
    if(modal) modal.classList.remove('active');
    if(overlay) overlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  async submitSkillForm(e) {
    e.preventDefault();

    const id = document.getElementById('skillId').value;
    const category = document.getElementById('skillCategory').value.trim();
    const skillName = document.getElementById('skillName').value.trim();
    const icon = document.getElementById('skillIcon').value.trim();

    const formData = new FormData();
    formData.append('category', category);
    formData.append('skill_name', skillName);
    formData.append('icon', icon);

    if (id) {
      formData.append('id', id);
    }

    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';
    
    try {
      const endpoint = id ? `api/skills/update.php` : `api/skills/create.php`;
      const response = await fetch(endpoint, {
        method: 'POST',
        body: formData,
      });
      const data = await response.json();
      if (data.success) {
        await Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: data.message || 'Changes saved successfully',
          confirmButtonColor: '#2e8b57',
        });
        window.location.reload();
      } else {
        this.showError(data.message || 'Failed to save changes');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Save Changes';
      }
    } catch (error) {
      console.error('Error:', error);
      this.showError('An error occurred while saving');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Save Changes';
    }
  }


  // --- END SKILL MODAL FUNC ---

  handleImageUpload(input, previewId, imgId) {
    const file = input.files[0];
    if (!file) return;

    if (!file.type.startsWith('image/')) {
      this.showError('Please select a valid image file');
      return;
    }

    if (file.size > 5 * 1024 * 1024) {
      this.showError('Image size must be less than 5MB');
      return;
    }

    this.imageFile = file;

    const reader = new FileReader();
    reader.onload = (e) => {
      const preview = document.getElementById(previewId);
      const img = document.getElementById(imgId);
      img.src = e.target.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
  }

  removeImage(previewId, inputId) {
    this.imageFile = null;
    this.existingImage = null;
    document.getElementById(previewId).style.display = 'none';
    document.getElementById(inputId).value = '';
  }

  // delete Item
  async deleteItem(id, section) {
    const result = await Swal.fire({
      title: 'Delete this entry?',
      text: 'This action cannot be undone!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#6b7280',
      confirmButtonText: 'Yes, delete it',
      cancelButtonText: 'Cancel',
    });

    if (!result.isConfirmed) return;

    try {
      const response = await fetch(`api/${section}/delete.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}`,
      });
      const data = await response.json();
      if (data.success) {
        await Swal.fire({
          icon: 'success',
          title: 'Deleted!',
          text: 'Entry has been deleted',
          confirmButtonColor: '#2e8b57',
        });
        window.location.reload();
      } else {
        this.showError(data.message || 'Failed to delete entry');
      }
    } catch (error) {
      console.error('Error:', error);
      this.showError('An error occurred while deleting');
    }
  }

  capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
  }

  showError(message) {
    Swal.fire({
      icon: 'error',
      title: 'Oops...',
      text: message,
      confirmButtonColor: '#2e8b57',
    });
  }
}

// initialize when DOM is ready
let editor;
document.addEventListener('DOMContentLoaded', () => {
  editor = new AdminEditor();
});

// global functions for inline use
function deleteItem(id, section) { editor.deleteItem(id, section); }
function handleImageUpload(input, previewId, imgId) { editor.handleImageUpload(input, previewId, imgId); }
function removeImage(previewId, inputId) { editor.removeImage(previewId, inputId); }

// about specific modals
function openAboutCreateModal() { editor.openAboutCreateModal(); }
function openAboutEditModal(id) { editor.openAboutEditModal(id); }
function closeAboutModal() { editor.closeAboutModal(); }
function submitAboutForm(e) { editor.submitAboutForm(e); }

// project specific modals
function openProjectCreateModal() { editor.openProjectCreateModal(); }
function openProjectEditModal(id) { editor.openProjectEditModal(id); }
function closeProjectModal() { editor.closeProjectModal(); }
function submitProjectForm(e) { editor.submitProjectForm(e); }

// education specific modals
function openEducationCreateModal() { editor.openEducationCreateModal(); }
function openEducationEditModal(id) { editor.openEducationEditModal(id); }
function closeEducationModal() { editor.closeEducationModal(); }
function submitEducationForm(e) { editor.submitEducationForm(e); }

// skill specific modals
function openSkillCreateModal() { editor.openSkillCreateModal(); }
function openSkillEditModal(id) { editor.openSkillEditModal(id); }
function closeSkillModal() { editor.closeSkillModal(); }
function submitSkillForm(e) { editor.submitSkillForm(e); }
