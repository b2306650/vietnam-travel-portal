-- Script để fix Foreign Key constraint của bảng reports
-- Chạy cái này trong database của bạn

-- 1. Drop ràng buộc khóa ngoại cũ
ALTER TABLE reports DROP CONSTRAINT IF EXISTS reports_post_id_fkey;

-- 2. Tạo lại ràng buộc khóa ngoại đúng (trỏ đến community_posts)
ALTER TABLE reports 
ADD CONSTRAINT reports_post_id_fkey 
FOREIGN KEY (post_id) 
REFERENCES community_posts(id) 
ON DELETE CASCADE;

-- 3. Kiểm tra constraint mới được tạo
-- SELECT constraint_name FROM information_schema.table_constraints WHERE table_name='reports';
