# Vietnam Travel - Website Du Lịch Việt Nam

## Tổng Quan

Website quảng bá du lịch Việt Nam được xây dựng theo mô hình MVC sử dụng PHP thuần túy, không sử dụng framework. Website cho phép người dùng chia sẻ bài viết về du lịch, tương tác qua bình luận và lượt thích.

## Công Nghệ Sử Dụng

- **Backend**: PHP 8.2 thuần (MVC pattern)
- **Frontend**: HTML5, CSS3, JavaScript (vanilla)
- **Database**: PostgreSQL
- **Font**: Be Vietnam Pro (Google Fonts)
- **Icons**: Font Awesome 6

## Cấu Trúc Thư Mục

```
├── config/
│   ├── database.php     # Kết nối database
│   └── init.sql         # SQL khởi tạo
├── controllers/
│   ├── Controller.php   # Base controller
│   ├── HomeController.php
│   ├── AuthController.php
│   ├── PostController.php
│   ├── CommentController.php
│   ├── LikeController.php
│   └── ShareController.php
├── models/
│   ├── Model.php        # Base model
│   ├── User.php
│   ├── Post.php
│   ├── Category.php
│   ├── Comment.php
│   ├── Like.php
│   └── Share.php
├── views/
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── posts/
│   │   ├── index.php
│   │   ├── show.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   ├── category.php
│   │   ├── search.php
│   │   └── my-posts.php
│   ├── home.php
│   └── about.php
├── public/
│   ├── index.php        # Entry point + Router
│   ├── assets/
│   │   ├── css/style.css
│   │   └── js/main.js
│   └── uploads/         # User uploads
```

## Tính Năng

### Người Dùng
- Đăng ký tài khoản
- Đăng nhập/Đăng xuất
- Quản lý bài viết cá nhân

### Bài Viết
- Tạo bài viết với tiêu đề, nội dung, hình ảnh, địa điểm
- Phân loại theo danh mục (Miền Bắc, Miền Trung, Miền Nam, Biển Đảo, Di Sản, Ẩm Thực)
- Chỉnh sửa và xóa bài viết của mình
- Tìm kiếm bài viết

### Tương Tác
- Like/Unlike bài viết
- Bình luận
- Chia sẻ lên mạng xã hội (Facebook, Twitter)
- Đếm lượt xem

## API Endpoints

### Web Routes
- `GET /` - Trang chủ
- `GET /about` - Giới thiệu
- `GET /login` - Form đăng nhập
- `POST /login` - Xử lý đăng nhập
- `GET /register` - Form đăng ký
- `POST /register` - Xử lý đăng ký
- `GET /logout` - Đăng xuất
- `GET /posts` - Danh sách bài viết
- `GET /posts/create` - Form tạo bài viết
- `POST /posts/store` - Lưu bài viết mới
- `GET /post/{slug}` - Chi tiết bài viết
- `GET /post/{slug}/edit` - Form chỉnh sửa
- `POST /post/{slug}/update` - Cập nhật bài viết
- `POST /post/{slug}/delete` - Xóa bài viết
- `GET /category/{slug}` - Bài viết theo danh mục
- `GET /search?q=keyword` - Tìm kiếm
- `GET /posts/my-posts` - Bài viết của tôi

### API Routes (JSON)
- `POST /api/likes/toggle` - Toggle like
- `POST /api/comments` - Thêm bình luận
- `POST /api/comments/delete` - Xóa bình luận
- `POST /api/shares/track` - Ghi nhận chia sẻ

## Database Schema

### users
- id, username, email, password, avatar, created_at

### categories
- id, name, slug, description, image

### posts
- id, user_id, category_id, title, slug, content, image, location, views, created_at, updated_at

### comments
- id, post_id, user_id, content, created_at

### likes
- id, post_id, user_id, created_at

### shares
- id, post_id, user_id, platform, created_at

## Chạy Dự Án

```bash
php -S 0.0.0.0:5000 -t public
```

## Giao Diện

- Responsive design cho mọi thiết bị
- Màu chủ đạo: Teal (#0d9488)
- Font chữ: Be Vietnam Pro
- Dark footer, light content
