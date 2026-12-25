<?php

trait UploadTrait {
    /**
     * Xử lý upload 1 ảnh duy nhất (Avatar hoặc Thumbnail bài viết)
     */
    protected function handleUpload($file, $subFolder = '') {
        // 1. Chuẩn hóa tên thư mục con (đảm bảo có dấu / ở cuối)
        $subFolder = $subFolder ? rtrim($subFolder, '/') . '/' : '';
        
        // 2. Đường dẫn vật lý để lưu file trên server
        $uploadDir = __DIR__ . '/../public/uploads/' . $subFolder;
        
        // 3. Tạo thư mục nếu chưa có
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // 4. Kiểm tra file có hợp lệ không
        if (!isset($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($extension, $allowed)) {
            return null;
        }

        // 5. Tạo tên file duy nhất để không bị trùng
        $filename = uniqid('img_', true) . '.' . $extension;
        $uploadPath = $uploadDir . $filename;
        
        // 6. Di chuyển file vào thư mục upload
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            // Trả về đường dẫn để lưu vào database (bắt đầu bằng /uploads/...)
            return '/uploads/' . $subFolder . $filename;
        }
        
        return null;
    }

    /**
     * Xử lý upload nhiều ảnh cùng lúc (Dùng cho Gallery bài viết)
     */
    protected function handleMultipleUpload($files, $subFolder = 'gallery') {
        $uploadedPaths = [];
        if (!isset($files['name']) || !is_array($files['name'])) {
            return $uploadedPaths;
        }

        foreach ($files['name'] as $key => $name) {
            $file = [
                'name'     => $files['name'][$key],
                'type'     => $files['type'][$key],
                'tmp_name' => $files['tmp_name'][$key],
                'error'    => $files['error'][$key],
                'size'     => $files['size'][$key]
            ];

            $path = $this->handleUpload($file, $subFolder);
            if ($path) {
                $uploadedPaths[] = $path;
            }
        }
        return $uploadedPaths;
    }
}