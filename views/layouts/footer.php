    </main>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3><i class="fas fa-mountain-sun"></i> Vietnam Travel</h3>
                    <p>Khám phá vẻ đẹp tuyệt vời của Việt Nam qua những bài viết và chia sẻ từ cộng đồng du lịch.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Khám Phá</h4>
                    <ul>
                        <li><a href="/category/mien-bac">Miền Bắc</a></li>
                        <li><a href="/category/mien-trung">Miền Trung</a></li>
                        <li><a href="/category/mien-nam">Miền Nam</a></li>
                        <li><a href="/category/bien-dao">Biển Đảo</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Liên Kết</h4>
                    <ul>
                        <li><a href="/about">Về Chúng Tôi</a></li>
                        <li><a href="/posts">Tất Cả Bài Viết</a></li>
                        <li><a href="/register">Đăng Ký</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Liên Hệ</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> contact@vietnamtravel.vn</li>
                        <li><i class="fas fa-phone"></i> +84 123 456 789</li>
                        <li><i class="fas fa-map-marker-alt"></i> Hà Nội, Việt Nam</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Vietnam Travel. Tất cả quyền được bảo lưu.</p>
            </div>
        </div>
    </footer>
    
    <script>
        window.csrfToken = '<?= htmlspecialchars($csrf_token ?? '') ?>';
    </script>
    <script src="/assets/js/main.js"></script>
</body>
</html>
