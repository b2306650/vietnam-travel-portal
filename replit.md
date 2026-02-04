# Vietnam Travel Website

## Overview
Website quảng bá du lịch Việt Nam với pure PHP 8.2, MVC pattern, PostgreSQL database. Cho phép người dùng chia sẻ bài viết du lịch, bình luận, thích và tìm kiếm điểm đến.

## Tech Stack
- **Backend**: Pure PHP 8.2 (no frameworks)
- **Database**: PostgreSQL (Neon-backed via Replit)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Pattern**: MVC Architecture

## Project Structure
```
/config          - Database configuration
/controllers     - MVC Controllers (Auth, Post, Comment, Like, Share)
/models          - MVC Models (User, Post, Category, Comment, Like, Share)
/views           - PHP templates with layouts
  /layouts       - Header, footer templates
  /auth          - Login, register forms
  /posts         - Post listing, detail, create, edit views
/public          - Document root
  /assets/css    - Stylesheets
  /assets/js     - JavaScript files
  /assets/images - Static images
  /uploads       - User uploaded images
```

## Database Tables
- users (authentication)
- categories (6 pre-loaded: Miền Bắc, Miền Trung, Miền Nam, Biển Đảo, Di Sản, Ẩm Thực)
- posts (travel articles)
- comments
- likes
- shares

## Security
- CSRF protection on all forms and API endpoints
- Password hashing with bcrypt
- Prepared statements for SQL queries
- Session-based authentication

## Design
- Teal theme (#0d9488)
- Be Vietnam Pro font
- Responsive CSS Grid/Flexbox
- Mobile-first approach

## Running
PHP built-in server on port 5000:
```bash
php -S 0.0.0.0:5000 -t public
```

## Recent Changes (Feb 2026)
- Added CSRF token protection to all forms and AJAX requests
- Fixed SQL injection vulnerabilities with prepared statements
- Resolved undefined variable warnings
