Dropzone.autoDiscover = false;

document.addEventListener('DOMContentLoaded', function() {
    // Get form elements and data
    const form = document.getElementById('chapterForm');
    const mangaId = form.dataset.mangaId;
    const chapterId = form.dataset.chapterId || null;
    
    // Initialize Dropzone
    const myDropzone = new Dropzone("#chapterImages", {
        url: `${base_url}admin/manga/${mangaId}/chapter/upload`,
        paramName: "file",
        maxFilesize: 2,
        acceptedFiles: "image/jpeg,image/png,image/webp",
        addRemoveLinks: true,
        createImageThumbnails: true,
        thumbnailWidth: 200,
        thumbnailHeight: 300,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        },
        params: {
            [csrfName]: csrfToken,
            chapter_id: chapterId
        },
        dictDefaultMessage: `
            <i class="bi bi-cloud-upload display-4"></i>
            <h5>Kéo thả ảnh vào đây hoặc click để chọn</h5>
            <p class="text-muted mb-0">Hỗ trợ: JPG, PNG, WebP. Tối đa: 2MB/ảnh</p>
        `,
        init: function() {
            // Success handler
            this.on("success", function(file, response) {
                if (response.success) {
                    file.serverPath = response.path;
                    addImagePreview(response.path, response.id);
                    updatePageNumbers();
                } else {
                    this.removeFile(file);
                    showError(response.message || 'Upload failed');
                }
            });
            
            // Error handler
            this.on("error", function(file, message) {
                this.removeFile(file);
                showError(typeof message === 'string' ? message : 'Upload failed');
            });

            // File removal handler
            this.on("removedfile", function(file) {
                if (file.serverPath) {
                    const element = document.querySelector(`[data-path="${file.serverPath}"]`);
                    if (element) {
                        element.remove();
                        updatePageNumbers();
                    }
                }
            });

            // Loading indicators
            this.on("sending", () => showLoading());
            this.on("complete", () => hideLoading());
        }
    });

    // Initialize Sortable for image reordering
    if (document.getElementById('existingImages')) {
        new Sortable(document.getElementById('existingImages'), {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function() {
                updatePageNumbers();
                updateImageOrder();
            }
        });
    }

    // Sử dụng event delegation cho delete buttons - Tránh duplicate listeners
    document.addEventListener('click', function(e) {
        const deleteButton = e.target.closest('.delete-image');
        if (deleteButton) {
            e.preventDefault();
            e.stopPropagation();
            
            const imageId = deleteButton.dataset.imageId;
            const card = document.getElementById(`image-${imageId}`);
            
            if (!confirm('Bạn có chắc chắn muốn xóa ảnh này? (Ảnh sẽ bị xóa khi bạn lưu chapter)')) {
                return;
            }

            try {
                // CHỈ ẨN ảnh, không xóa khỏi DOM
                card.style.display = 'none';
                card.classList.add('marked-for-deletion');
                
                // Cập nhật lại số trang
                updatePageNumbers();
                updateImageOrder();
                
                console.log('Image marked for deletion:', imageId);
                showUndoMessage(imageId);
                
            } catch (error) {
                console.error('Delete Error:', error);
                showError('Có lỗi xảy ra khi xóa ảnh');
            }
        }
    });

    // Form submission handler
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!validateForm()) {
            return;
        }

        try {
            showLoading();

            // Lấy CHỈ những ảnh còn hiển thị (không bị ẩn)
            const images = [];
            document.querySelectorAll('#existingImages .preview-card:not([style*="display: none"])').forEach(card => {
                const path = card.dataset.path;
                if (path) images.push(path);
            });

            // Debug log
            console.log('Submitting images:', images);

            // Xóa và tạo lại hidden inputs
            const imageInputs = document.getElementById('imageInputs');
            imageInputs.innerHTML = '';
            
            images.forEach(path => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'images[]';
                input.value = path;
                imageInputs.appendChild(input);
            });

            // Add CSRF token input if not exists
            if (!form.querySelector(`input[name="${csrfName}"]`)) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = csrfName;
                csrfInput.value = csrfToken;
                form.appendChild(csrfInput);
            }

            // Get form data
            const formData = new FormData(form);

            // Debug form data
            console.log('Form data being sent:');
            for (let [key, value] of formData.entries()) {
                console.log(key, value);
            }

            // Send form data
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (result.success) {
                // Redirect to chapters list
                window.location.href = `${base_url}admin/manga/${mangaId}/chapters`;
            } else {
                showError(result.message || 'Có lỗi xảy ra khi lưu chapter. Vui lòng thử lại.');
            }
        } catch (error) {
            console.error('Save Error:', error);
            showError('Có lỗi xảy ra khi lưu chapter. Vui lòng thử lại.');
        } finally {
            hideLoading();
        }
    });
});

function addImagePreview(imagePath, imageId) {
    const container = document.getElementById('existingImages');
    const currentCount = container.children.length;
    
    const template = `
        <div class="col-md-3 col-sm-6 preview-card" 
             id="image-${imageId}" 
             data-path="${imagePath}"
             data-order="${currentCount}">
            <div class="card">
                <div class="position-relative">
                    <img src="${base_url}${imagePath}" 
                         class="card-img-top" 
                         alt="Page ${currentCount + 1}"
                         loading="lazy">
                    <div class="page-number">Trang ${currentCount + 1}</div>
                    <div class="preview-actions">
                        <span class="drag-handle" title="Kéo để sắp xếp">
                            <i class="bi bi-grip-vertical"></i>
                        </span>
                        <button type="button" 
                                class="btn btn-sm btn-danger delete-image" 
                                data-image-id="${imageId}"
                                title="Xóa ảnh">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', template);
    updatePageNumbers();
}

function updatePageNumbers() {
    // CHỈ đếm những ảnh KHÔNG bị ẩn
    const visibleCards = document.querySelectorAll('#existingImages .preview-card:not([style*="display: none"])');
    visibleCards.forEach((card, index) => {
        const pageNumber = card.querySelector('.page-number');
        if (pageNumber) {
            pageNumber.textContent = `Trang ${index + 1}`;
        }
        card.dataset.order = index;
    });
}

function updateImageOrder() {
    // CHỈ lấy những ảnh KHÔNG bị ẩn (không bị đánh dấu xóa)
    const visibleCards = Array.from(document.querySelectorAll('#existingImages .preview-card:not([style*="display: none"])'));
    const imageInputs = document.getElementById('imageInputs');
    
    // Xóa tất cả input ẩn cũ
    const oldInputs = document.querySelectorAll('.existing-image-input, .new-image-input');
    oldInputs.forEach(input => input.remove());
    
    // Thêm input mới CHỈ cho những ảnh còn hiển thị
    visibleCards.forEach((card, index) => {
        card.setAttribute('data-order', index);
        const pageNumber = card.querySelector('.page-number');
        if (pageNumber) {
            pageNumber.textContent = `Trang ${index + 1}`;
        }
        
        // Lấy đường dẫn ảnh từ data-path
        const imagePath = card.getAttribute('data-path');
        if (imagePath) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'images[]';
            input.value = imagePath;
            input.className = card.id.includes('temp_') ? 'new-image-input' : 'existing-image-input';
            input.setAttribute('data-id', card.id.replace('image-', ''));
            imageInputs.appendChild(input);
        }
    });
    
    console.log('Updated image order (visible only):', visibleCards.map(card => card.getAttribute('data-path')));
}

function validateForm() {
    // CHỈ đếm những ảnh còn hiển thị
    const visibleImages = document.querySelectorAll('#existingImages .preview-card:not([style*="display: none"])');
    if (!visibleImages.length) {
        showError('Vui lòng tải lên ít nhất một ảnh');
        return false;
    }
    return true;
}

function showUndoMessage(imageId) {
    const alertContainer = document.querySelector('.alert-container');
    if (!alertContainer) return;

    const alert = `
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Ảnh đã được đánh dấu xóa. 
            <button type="button" class="btn btn-sm btn-outline-primary ms-2" onclick="undoDelete('${imageId}')">
                Hoàn tác
            </button>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    alertContainer.innerHTML = alert;
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        const currentAlert = alertContainer.querySelector('.alert-warning');
        if (currentAlert) {
            currentAlert.remove();
        }
    }, 100000);
}

function undoDelete(imageId) {
    const card = document.getElementById(`image-${imageId}`);
    if (card) {
        card.style.display = '';
        card.classList.remove('marked-for-deletion');
        updatePageNumbers();
        updateImageOrder();
        
        // Ẩn thông báo
        const alert = document.querySelector('.alert-warning');
        if (alert) alert.remove();
        
        console.log('Undone deletion for image:', imageId);
    }
}

function showError(message) {
    const alertContainer = document.querySelector('.alert-container');
    if (!alertContainer) return;

    const alert = `
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    alertContainer.innerHTML = alert;
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        const currentAlert = alertContainer.querySelector('.alert-danger');
        if (currentAlert) {
            currentAlert.remove();
        }
    }, 5000);
}

function showSuccess(message) {
    const alertContainer = document.querySelector('.alert-container');
    if (!alertContainer) return;

    const alert = `
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    alertContainer.innerHTML = alert;
    
    // Auto dismiss after 3 seconds
    setTimeout(() => {
        const currentAlert = alertContainer.querySelector('.alert-success');
        if (currentAlert) {
            currentAlert.remove();
        }
    }, 3000);
}

function showLoading() {
    const overlay = document.querySelector('.loading-overlay');
    if (overlay) {
        overlay.classList.remove('d-none');
    }
}

function hideLoading() {
    const overlay = document.querySelector('.loading-overlay');
    if (overlay) {
        overlay.classList.add('d-none');
    }
}