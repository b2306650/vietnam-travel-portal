# 🌏 Vietnam Travel - Trang Web Du Lịch Việt Nam

Một trang web chia sẻ kinh nghiệm du lịch Việt Nam với cộng đồng, bao gồm bài viết, bình luận, thích, tìm kiếm và AI chatbot.

## ✨ Tính Năng Chính

### 👥 Người Dùng
- ✅ Đăng ký / Đăng nhập
- ✅ Xem hồ sơ cá nhân
- ✅ Quản lý bài viết của mình
- ✅ Avatar

### 📝 Bài Viết
- ✅ Xem danh sách bài viết (có phân trang)
- ✅ Xem chi tiết bài viết (bố cục 2 cột: hình ảnh + nội dung)
- ✅ Tạo bài viết mới
- ✅ Chỉnh sửa bài viết của riêng mình
- ✅ Xóa bài viết
- ✅ Ghim bài viết nổi bật
- ✅ Hiển thị lượt xem

### 💬 Bình Luận
- ✅ Xem bình luận của bài viết
- ✅ Thêm bình luận
- ✅ Xóa bình luận của riêng mình
- ✅ Duyệt/từ chối bình luận (admin)

### ❤️ Hệ Thống Thích
- ✅ Like/unlike bài viết
- ✅ Đếm số lượt thích
- ✅ Hiển thị trạng thái đã thích

### 🔍 Tìm Kiếm & Phân Loại
- ✅ Tìm kiếm bài viết theo từ khóa
- ✅ Phân loại bài viết theo danh mục (Miền Bắc, Miền Trung, Biển Đảo, v.v.)
- ✅ Hiển thị số bài viết trong mỗi danh mục

### 🐼 Gấu Đi Phượt - AI Chatbot
- ✅ Chatbot mascot tương tác
- ✅ Tích hợp ChatGPT API để trò chuyện tự nhiên
- ✅ Lưu lịch sử cuộc trò chuyện
- ✅ Xóa lịch sử

### 🔐 Admin Panel
- ✅ Đăng nhập admin
- ✅ Quản lý bài viết (duyệt/từ chối)
- ✅ Quản lý bình luận (duyệt/từ chối)
- ✅ Dashboard thống kê
- ✅ Tạo bài viết trực tiếp

### 📱 Khác
- ✅ Design responsive (mobile-friendly)
- ✅ Chia sẻ bài viết lên mạng xã hội
- ✅ Hiển thị danh sách bài viết nổi bật trên trang chủ
- ✅ Trang "Về Chúng Tôi"

## 🛠 Công Nghệ Sử Dụng

- **Backend**: PHP 7.4+ OOP
- **Database**: PostgreSQL
- **Frontend**: HTML5, CSS3 (Flexbox/Grid), Vanilla JavaScript
- **APIs**: OpenAI ChatGPT
- **Icons**: Font Awesome 6.0
- **Fonts**: Dancing Script, Be Vietnam Pro

## 🎨 Bảng Màu

- **Chính**: Xanh lá (#0d9488) 🌿
- **Phụ**: Vàng cát (#f6b041) 🏖️
- **Accent**: Xanh biển (#0ea5e9) 🌊

## 📊 Dữ Liệu Mẫu

Trang web đã được tạo với dữ liệu mẫu:
- **24 người dùng** từ các tài khoản khác nhau
- **66 bài viết** về du lịch Việt Nam
- **274 bình luận** (tất cả đã duyệt)
- **608 lượt thích**
- **6 danh mục**: Miền Bắc, Miền Trung, Miền Nam, Biển Đảo, Di Sản, Ẩm Thực

## 🚀 Bắt Đầu

### Bước 1: Cài Đặt Database
Database PostgreSQL đã được khởi tạo với tất cả các bảng cần thiết:
- `users` - Người dùng
- `posts` - Bài viết
- `comments` - Bình luận
- `likes` - Lượt thích
- `categories` - Danh mục
- `shares` - Chia sẻ

### Bước 2: Cấu Hình ChatGPT (Tùy Chọn)

Để sử dụng chatbot với AI thực:

1. Lấy API Key từ: https://platform.openai.com/api-keys
2. Tạo file `.env` trong thư mục gốc:
```
OPENAI_API_KEY=your-key-here
```

Nếu không có API Key, chatbot vẫn hoạt động với các phản hồi mặc định.

### Bước 3: Sử Dụng Trang Web

#### 👤 Tài Khoản Test
```
Username: minh_travel
Password: 123456
Role: User thường
```

#### 👨‍💼 Tài Khoản Admin
```
Email: admin@example.com
Password: admin
```

#### Các Tài Khoản Khác
Bạn có thể đăng ký tài khoản mới bất cứ lúc nào tại `/register`

## 🗺️ Tuyến Đường Chính

### Trang Công Khai
- **/** - Trang chủ (hiển thị bài viết nổi bật, danh mục)
- **/posts** - Danh sách tất cả bài viết (có phân trang)
- **/post/[slug]** - Xem chi tiết bài viết
- **/category/[slug]** - Xem bài viết theo danh mục
- **/search?q=keyword** - Tìm kiếm bài viết
- **/about** - Trang giới thiệu
- **/login** - Đăng nhập
- **/register** - Đăng ký

### Trang Người Dùng (Cần đăng nhập)
- **/posts/create** - Tạo bài viết mới
- **/posts/my-posts** - Xem bài viết của mình
- **/post/[slug]/edit** - Chỉnh sửa bài viết
- **/post/[slug]/delete** - Xóa bài viết

### API Endpoints
- **POST /api/comments** - Thêm bình luận
- **POST /api/comments/delete** - Xóa bình luận
- **POST /api/likes/toggle** - Thích/bỏ thích
- **POST /api/chat-gpt** - Gửi tin nhắn cho chatbot

### Trang Admin (Cần đăng nhập admin)
- **/admin/login** - Đăng nhập admin
- **/admin/dashboard** - Dashboard
- **/admin/posts** - Quản lý bài viết
- **/admin/comments** - Quản lý bình luận

## 📁 Cấu Trúc Thư Mục

```
d:\Nienluan_CNTT\Vietnam-Travel-Web\
├── public/
│   ├── index.php              (Router chính)
│   ├── assets/
│   │   ├── css/style.css      (Stylesheet chính - 3000+ dòng)
│   │   ├── js/
│   │   │   ├── main.js        (Chức năng chính)
│   │   │   └── panda-chatbot.js (Chatbot AI)
│   │   └── images/
│   └── api/
│       └── chat-gpt.php       (ChatGPT integration)
├── config/
│   └── database.php           (Database connection)
├── controllers/
│   ├── HomeController.php
│   ├── PostController.php
│   ├── AuthController.php
│   ├── CommentController.php
│   ├── LikeController.php
│   ├── AdminController.php
│   └── ...
├── models/
│   ├── Post.php
│   ├── User.php
│   ├── Comment.php
│   ├── Like.php
│   ├── Category.php
│   └── ...
└── views/
    ├── home.php
    ├── posts/
    │   ├── index.php        (Danh sách bài viết)
    │   ├── show.php         (Chi tiết bài viết)
    │   ├── create.php       (Tạo bài mới)
    │   ├── edit.php         (Chỉnh sửa)
    │   └── ...
    ├── auth/
    │   ├── login.php
    │   └── register.php
    ├── admin/
    │   ├── dashboard.php
    │   ├── posts.php
    │   ├── comments.php
    │   └── ...
    └── layouts/
        ├── header.php
        └── footer.php
```

## 🐛 Khắc Phục Sự Cố

### Chatbot không hoạt động
- Kiểm tra file `public/api/chat-gpt.php` có tồn tại không
- Kiểm tra xem có lỗi JavaScript trong console (F12 → Console)

### Không thấy dữ liệu
- Kiểm tra truy cập `http://localhost:5000/test.php` để thấy trạng thái
- Chắc chắn database đã được khởi tạo

### Ảnh không hiển thị
- Kiểm tra URL của ảnh có đúng không
- Kiểm tra thư mục `public/uploads` có tồn tại không

### Không thể tạo bài viết
- Đảm bảo bạn đã đăng nhập
- Kiểm tra xem danh mục có tồn tại không
- Kiểm tra lỗi CSRF token

## 🔐 Bảo Mật

- ✅ Mật khẩu được hash bằng bcrypt
- ✅ Tất cả form có CSRF token
- ✅ HTML được escape để tránh XSS
- ✅ SQL được prepared statements
- ✅ Input được sanitize
- ✅ File uploads được validate

## 📈 Cải Thiện Tương Lai

Những tính năng có thể thêm:
- [ ] Thông báo hệ thống
- [ ] Theo dõi người dùng
- [ ] Rating/star bài viết
- [ ] Upload ảnh đa lần
- [ ] Tích hợp OAuth (Google, Facebook)
- [ ] Email verification
- [ ] Two-factor authentication
- [ ] Moderator panel
- [ ] Statistics dashboard
- [ ] Export bài viết (PDF/Word)

## 📞 Hỗ Trợ

Các file test có sẵn để kiểm tra chức năng:
- `/test.php` - Test toàn diện các tính năng
- `/check-db.php` - Kiểm tra database schema
- `/fix-db.php` - Sửa các vấn đề database

**NOTE**: Hãy xóa các file này trước khi deploy lên production!

## 📝 License

Dự án này được tạo cho mục đích học tập.

---

**Phiên Bản**: 1.0  
**Ngày Cập Nhật**: March 2026  
**Trạng Thái**: ✅ Đã Hoàn Thành
