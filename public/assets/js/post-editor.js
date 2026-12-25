// ===== AI Title Generator =====
async function generateAITitle() {
    const content = document.getElementById('content')?.value || '';
    const location = document.getElementById('location')?.value || '';
    
    if (!content && !location) {
        alert('Vui lòng nhập nội dung hoặc địa điểm');
        return;
    }

    const button = event.target;
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang tạo...';

    try {
        const response = await fetch('/api/generate-title', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                content: content.substring(0, 500),
                location: location
            })
        });

        const data = await response.json();
        if (data.success) {
            document.getElementById('title').value = data.title;
            showNotification('✨ Tiêu đề được tạo bằng AI!', 'success');
        } else {
            showNotification(data.message || 'Không thể tạo tiêu đề', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Lỗi kết nối API', 'error');
    } finally {
        button.disabled = false;
        button.innerHTML = '<i class="fas fa-sparkles"></i> AI Title';
    }
}

// ===== Image Preview =====
document.getElementById('image')?.addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.alt = 'Preview';
            img.style.maxWidth = '200px';
            img.style.marginTop = '10px';
            img.style.borderRadius = '8px';
            preview.appendChild(img);
        }
        reader.readAsDataURL(this.files[0]);
    }
});

// ===== Gallery Preview =====
document.getElementById('gallery')?.addEventListener('change', function(e) {
    const preview = document.getElementById('galleryPreview');
    preview.innerHTML = '';
    
    const files = Array.from(this.files);
    if (files.length > 10) {
        alert('Tối đa 10 ảnh!');
        this.value = '';
        return;
    }

    files.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const galleryItem = document.createElement('div');
            galleryItem.className = 'gallery-item';
            galleryItem.innerHTML = `
                <img src="${e.target.result}" alt="Gallery ${index + 1}">
                <span class="gallery-number">${index + 1}</span>
                <button type="button" class="remove-image" onclick="removeGalleryImage(this)">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            preview.appendChild(galleryItem);
        }
        reader.readAsDataURL(file);
    });
});

// ===== Remove Gallery Image =====
function removeGalleryImage(button) {
    button.parentElement.remove();
}

// ===== Title Formatter =====
document.getElementById('title')?.addEventListener('change', function() {
    // Capitalize mỗi từ
    this.value = this.value
        .split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
        .join(' ');
});

// ===== Format Text Content =====
function formatText(command, arg = null) {
    document.execCommand(command, false, arg);
}

// ===== Show Notification =====
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            ${message}
        </div>
    `;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.classList.add('show');
    }, 10);

    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ===== Drag & Drop =====
const fileUploadElements = document.querySelectorAll('.file-upload');

fileUploadElements.forEach(element => {
    element.addEventListener('dragover', (e) => {
        e.preventDefault();
        element.classList.add('drag-over');
    });

    element.addEventListener('dragleave', () => {
        element.classList.remove('drag-over');
    });

    element.addEventListener('drop', (e) => {
        e.preventDefault();
        element.classList.remove('drag-over');
        
        const input = element.querySelector('input[type="file"]');
        input.files = e.dataTransfer.files;
        
        // Trigger change event
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });
});

// ===== Gallery Lightbox =====
document.addEventListener('DOMContentLoaded', function() {
    const galleryItems = document.querySelectorAll('.post-gallery .gallery-item');
    
    galleryItems.forEach((item, index) => {
        item.addEventListener('click', function() {
            openLightbox(index, galleryItems);
        });
    });
});

function openLightbox(currentIndex, items) {
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';
    lightbox.innerHTML = `
        <div class="lightbox-content">
            <button class="lightbox-close" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
            <button class="lightbox-prev" onclick="navigateLightbox(-1, this)">
                <i class="fas fa-chevron-left"></i>
            </button>
            <img class="lightbox-image" src="${items[currentIndex].querySelector('img').src}" alt="">
            <button class="lightbox-next" onclick="navigateLightbox(1, this)">
                <i class="fas fa-chevron-right"></i>
            </button>
            <div class="lightbox-counter">
                <span class="current">${currentIndex + 1}</span> / <span class="total">${items.length}</span>
            </div>
        </div>
    `;
    document.body.appendChild(lightbox);
    
    lightbox.onclick = function(e) {
        if (e.target === lightbox) {
            lightbox.remove();
        }
    };
    
    // Store items for navigation
    lightbox.galleryItems = items;
    lightbox.currentIndex = currentIndex;
}

function navigateLightbox(direction, button) {
    const lightbox = button.closest('.lightbox');
    const items = lightbox.galleryItems;
    let newIndex = lightbox.currentIndex + direction;
    
    if (newIndex < 0) newIndex = items.length - 1;
    if (newIndex >= items.length) newIndex = 0;
    
    const img = lightbox.querySelector('.lightbox-image');
    img.src = items[newIndex].querySelector('img').src;
    
    const current = lightbox.querySelector('.current');
    current.textContent = newIndex + 1;
    
    lightbox.currentIndex = newIndex;
}

