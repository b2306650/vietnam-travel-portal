-- Bảng người dùng
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT '/assets/images/default-avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_admin BOOLEAN DEFAULT FALSE
);

-- Bảng danh mục địa điểm
CREATE TABLE IF NOT EXISTS categories (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255)
);

-- Bảng bài viết du lịch
CREATE TABLE IF NOT EXISTS posts (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    category_id INTEGER REFERENCES categories(id) ON DELETE SET NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    location VARCHAR(255),
    views INTEGER DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'pending',
    reject_reason TEXT,
    is_featured BOOLEAN DEFAULT FALSE
);

-- Bảng bình luận
CREATE TABLE IF NOT EXISTS comments (
    id SERIAL PRIMARY KEY,
    post_id INTEGER REFERENCES posts(id) ON DELETE CASCADE,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng lượt thích
CREATE TABLE IF NOT EXISTS likes (
    id SERIAL PRIMARY KEY,
    post_id INTEGER REFERENCES posts(id) ON DELETE CASCADE,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(post_id, user_id)
);

-- Bảng chia sẻ
CREATE TABLE IF NOT EXISTS shares (
    id SERIAL PRIMARY KEY,
    post_id INTEGER REFERENCES posts(id) ON DELETE CASCADE,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    platform VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng bài viết cộng đồng
CREATE TABLE IF NOT EXISTS community_posts (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng reaction cộng đồng
CREATE TABLE IF NOT EXISTS community_reactions (
    id SERIAL PRIMARY KEY,
    post_id INTEGER REFERENCES community_posts(id) ON DELETE CASCADE,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    icon_type VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(post_id, user_id)
);

-- Bảng báo cáo vi phạm
CREATE TABLE IF NOT EXISTS reports (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    post_id INTEGER REFERENCES community_posts(id) ON DELETE CASCADE,
    reason VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Thêm dữ liệu mẫu cho danh mục
INSERT INTO categories (name, slug, description, image) VALUES 
('Miền Bắc', 'mien-bac', 'Khám phá vẻ đẹp hùng vĩ của miền Bắc Việt Nam', '/assets/images/mien-bac.jpg'),
('Miền Trung', 'mien-trung', 'Trải nghiệm văn hóa và biển đẹp miền Trung', '/assets/images/mien-trung.jpg'),
('Miền Nam', 'mien-nam', 'Khám phá sông nước và ẩm thực miền Nam', '/assets/images/mien-nam.jpg'),
('Biển Đảo', 'bien-dao', 'Những bãi biển đẹp nhất Việt Nam', '/assets/images/bien-dao.jpg'),
('Di Sản', 'di-san', 'Di sản văn hóa và thiên nhiên UNESCO', '/assets/images/di-san.jpg'),
('Ẩm Thực', 'am-thuc', 'Hành trình khám phá ẩm thực Việt', '/assets/images/am-thuc.jpg')
ON CONFLICT (slug) DO NOTHING;

-- Tạo index để tối ưu tìm kiếm
CREATE INDEX IF NOT EXISTS idx_posts_title ON posts USING gin(to_tsvector('simple', title));
CREATE INDEX IF NOT EXISTS idx_posts_content ON posts USING gin(to_tsvector('simple', content));
CREATE INDEX IF NOT EXISTS idx_posts_location ON posts USING gin(to_tsvector('simple', location));
