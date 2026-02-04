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
    
    // Like Button
    const likeBtn = document.querySelector('.like-btn');
    if (likeBtn) {
        likeBtn.addEventListener('click', async function() {
            const postId = this.dataset.postId;
            const csrfToken = window.csrfToken || '';
            
            try {
                const response = await fetch('/api/likes/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-Token': csrfToken
                    },
                    body: `post_id=${postId}&csrf_token=${encodeURIComponent(csrfToken)}`
                });
                
                const data = await response.json();
                
                if (data.error) {
                    if (response.status === 401) {
                        window.location.href = '/login';
                    } else {
                        alert(data.error);
                    }
                    return;
                }
                
                if (data.success) {
                    const icon = this.querySelector('i');
                    const countSpan = this.querySelector('.like-count');
                    
                    if (data.action === 'liked') {
                        this.classList.add('liked');
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    } else {
                        this.classList.remove('liked');
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                    }
                    
                    countSpan.textContent = data.likeCount;
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });
    }
    
    // Comment Form
    const commentForm = document.getElementById('commentForm');
    if (commentForm) {
        commentForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const postId = this.dataset.postId;
            const csrfToken = this.dataset.csrfToken || window.csrfToken || '';
            const content = this.querySelector('textarea[name="content"]').value;
            
            if (!content.trim()) return;
            
            try {
                const response = await fetch('/api/comments', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-Token': csrfToken
                    },
                    body: `post_id=${postId}&content=${encodeURIComponent(content)}&csrf_token=${encodeURIComponent(csrfToken)}`
                });
                
                const data = await response.json();
                
                if (data.error) {
                    alert(data.error);
                    return;
                }
                
                if (data.success) {
                    const commentsList = document.getElementById('commentsList');
                    const noComments = commentsList.querySelector('.no-comments');
                    if (noComments) noComments.remove();
                    
                    const commentHtml = `
                        <div class="comment-item" data-comment-id="${data.comment.id}">
                            <img src="${data.comment.avatar}" alt="" class="avatar-small">
                            <div class="comment-body">
                                <div class="comment-header">
                                    <strong>${escapeHtml(data.comment.username)}</strong>
                                    <span class="comment-time">Vừa xong</span>
                                </div>
                                <p>${escapeHtml(data.comment.content).replace(/\n/g, '<br>')}</p>
                                <button class="delete-comment-btn" data-comment-id="${data.comment.id}">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </div>
                        </div>
                    `;
                    
                    commentsList.insertAdjacentHTML('afterbegin', commentHtml);
                    this.querySelector('textarea[name="content"]').value = '';
                    
                    // Update comment count
                    const countElements = document.querySelectorAll('.comment-count, #scrollToComments span');
                    countElements.forEach(el => {
                        el.textContent = parseInt(el.textContent) + 1;
                    });
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });
    }
    
    // Delete Comment
    document.addEventListener('click', async function(e) {
        if (e.target.closest('.delete-comment-btn')) {
            const btn = e.target.closest('.delete-comment-btn');
            const commentId = btn.dataset.commentId;
            const csrfToken = window.csrfToken || '';
            
            if (!confirm('Bạn có chắc muốn xóa bình luận này?')) return;
            
            try {
                const response = await fetch('/api/comments/delete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-Token': csrfToken
                    },
                    body: `comment_id=${commentId}&csrf_token=${encodeURIComponent(csrfToken)}`
                });
                
                const data = await response.json();
                
                if (data.success) {
                    const commentItem = document.querySelector(`.comment-item[data-comment-id="${commentId}"]`);
                    if (commentItem) {
                        commentItem.remove();
                    }
                } else {
                    alert(data.error || 'Không thể xóa bình luận');
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
    });
    
    // Scroll to Comments
    const scrollBtn = document.getElementById('scrollToComments');
    if (scrollBtn) {
        scrollBtn.addEventListener('click', function() {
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
