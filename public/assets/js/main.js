// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navMenu = document.getElementById('navMenu');
    
    if (mobileMenuBtn && navMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            const icon = mobileMenuBtn.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
    }
    
    // Mobile Dropdown Menu Toggle
    const navDropdowns = document.querySelectorAll('.nav-dropdown');
    navDropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('a');
        if (link) {
            link.addEventListener('click', function(e) {
                // Only on mobile
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        }
    });
    
    // Category Dropdown Toggle
    const dropdownBtn = document.querySelector('.category-dropdown-btn');
    const dropdownWrapper = document.querySelector('.dropdown-wrapper');
    
    if (dropdownBtn && dropdownWrapper) {
        // Check if a category is selected (not "Tất cả danh mục")
        const categoryText = dropdownBtn.querySelector('span').textContent.trim();
        if (categoryText !== 'Tất cả danh mục') {
            // Auto-open dropdown if a category is selected
            dropdownWrapper.classList.add('active');
        }
        
        // Toggle dropdown on button click
        dropdownBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownWrapper.classList.toggle('active');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!dropdownWrapper.contains(e.target)) {
                dropdownWrapper.classList.remove('active');
            }
        });
    }
    
    // Image Preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
   

// --- CUỘN XUỐNG BÌNH LUẬN ---
const scrollBtn = document.getElementById('scrollToComments');
if (scrollBtn) {
    scrollBtn.addEventListener('click', () => {
        document.getElementById('comments').scrollIntoView({ behavior: 'smooth' });
    });
}
    
    // Share Links
    document.querySelectorAll('.share-link[data-platform]').forEach(link => {
        link.addEventListener('click', async function() {
            const postId = this.dataset.postId;
            const platform = this.dataset.platform;
            const csrfToken = window.csrfToken || '';
            
            try {
                await fetch('/api/shares/track', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-Token': csrfToken
                    },
                    body: `post_id=${postId}&platform=${platform}&csrf_token=${encodeURIComponent(csrfToken)}`
                });
            } catch (error) {
                console.error('Error tracking share:', error);
            }
        });
    });
    
    // Copy Link
    const copyLinkBtn = document.querySelector('.copy-link');
    if (copyLinkBtn) {
        copyLinkBtn.addEventListener('click', function() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Đã sao chép!';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
        });
    }
});

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
// Hiệu ứng đổi màu Navbar khi cuộn chuột
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('mainNavbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Xử lý Mobile Menu (Nếu bạn muốn)
document.getElementById('mobileMenuBtn').addEventListener('click', function() {
    this.classList.toggle('active');
    document.getElementById('navMenu').classList.toggle('active');
});
