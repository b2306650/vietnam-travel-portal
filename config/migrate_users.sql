-- Thêm cột warning_count và status vào bảng users nếu chưa có
ALTER TABLE users ADD COLUMN IF NOT EXISTS warning_count INTEGER DEFAULT 0;
ALTER TABLE users ADD COLUMN IF NOT EXISTS status VARCHAR(20) DEFAULT 'active';

-- Thêm cột comment_image cho comments nếu chưa có
ALTER TABLE comments ADD COLUMN IF NOT EXISTS comment_image VARCHAR(255);

-- Thêm cột community_post_id nếu chưa có
ALTER TABLE comments ADD COLUMN IF NOT EXISTS community_post_id INTEGER REFERENCES community_posts(id) ON DELETE CASCADE;
