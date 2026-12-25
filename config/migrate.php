<?php
/**
 * Database Migration Runner
 * Chạy tất cả migration files để setup database
 */

try {
    // Kết nối database
    require_once __DIR__ . '/database.php';
    
    echo "🔄 Bắt đầu chạy migrations...\n\n";
    
    $migrations = [
        'migrate_comments_status.sql' => 'Thêm cột status vào comments',
        'migrate_post_images.sql' => 'Tạo bảng post_images'
    ];
    
    foreach ($migrations as $file => $description) {
        $filePath = __DIR__ . '/' . $file;
        
        if (!file_exists($filePath)) {
            echo "⚠️  File không tìm thấy: $file\n";
            continue;
        }
        
        $sql = file_get_contents($filePath);
        
        // Xử lý multiple SQL statements
        $statements = array_filter(array_map('trim', explode(';', $sql)), function($s) {
            return !empty($s) && strpos($s, '--') !== 0;
        });
        
        foreach ($statements as $statement) {
            try {
                $db->exec($statement . ';');
                echo "✅ $description - OK\n";
            } catch (PDOException $e) {
                echo "⚠️  $description - {$e->getMessage()}\n";
            }
        }
    }
    
    echo "\n✨ Migrations hoàn tất!\n";
    echo "📝 Bạn có thể xóa file này sau khi chạy.\n";
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage();
}
?>
