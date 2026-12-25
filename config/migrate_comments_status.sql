-- Thêm cột status vào bảng comments nếu chưa có
ALTER TABLE comments
ADD COLUMN IF NOT EXISTS status VARCHAR(20) DEFAULT 'pending';

-- Tạo index để tối ưu truy vấn
CREATE INDEX IF NOT EXISTS idx_comments_status ON comments(status);
