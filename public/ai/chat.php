<?php
// 1. Tắt hiển thị lỗi văn bản để không làm hỏng chuỗi JSON gửi về
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');

// 2. Nhận dữ liệu từ JavaScript
$input = json_decode(file_get_contents('php://input'), true);
$q = mb_strtolower($input['question'] ?? '', 'UTF-8'); 

// 3. Nếu không có câu hỏi thì dừng luôn
if (empty($q)) {
    echo json_encode(['reply' => 'Anh/chị ơi, em chưa nghe rõ ạ! 🐼']);
    exit;
}

$reply = "";

// 4. BỘ LỌC IF...ELSE (Dùng strpos để an toàn cho mọi bản PHP)
if (strpos($q, 'chào') !== false || strpos($q, 'hi') !== false || strpos($q, 'hello') !== false) {
    $reply = "Chào anh/chị ạ! Em là Gấu Phượt Thủ 🐼. Anh/chị muốn Gấu tư vấn đi đâu chơi nè?";
} 
else if (strpos($q, 'biển') !== false || strpos($q, 'phú quốc') !== false || strpos($q, 'nha trang') !== false) {
    $reply = "🏝️ Nhắc đến biển là Gấu nghĩ ngay đến Phú Quốc hoặc Nha Trang nè. Nước xanh ngắt luôn, đi lặn ngắm cá là hết sảy! 🌊";
} 
else if (strpos($q, 'núi') !== false || strpos($q, 'sapa') !== false || strpos($q, 'hà giang') !== false) {
    $reply = "🏔️ Thích chinh phục độ cao thì Sapa hoặc Hà Giang là số 1 nha. Anh/chị nhớ mang theo máy ảnh xịn để săn mây nhé! ☁️";
} 
else if (strpos($q, 'ăn') !== false || strpos($q, 'ngon') !== false || strpos($q, 'đặc sản') !== false) {
    $reply = "😋 Gấu rành ăn uống lắm! Miền Bắc có Phở, miền Trung có Bún bò, miền Nam có Hủ tiếu. Anh/chị đang thèm món gì em chỉ quán cho?";
} 
else if (strpos($q, 'tiền') !== false || strpos($q, 'chi phí') !== false || strpos($q, 'giá') !== false) {
    $reply = "💰 Chi phí thì tùy vào túi tiền nè. Đi phượt kiểu bụi thì 1-2 triệu, còn ở resort sang chảnh thì 5-10 triệu ạ. Anh/chị định chi bao nhiêu? 🐼";
} 
else {
    $reply = "Huhu, Gấu chưa hiểu ý anh/chị lắm 🐼. Anh/chị thử hỏi về: đi biển, Sapa, món ngon hoặc chi phí du lịch xem, Gấu rành mấy cái đó lắm! 😊";
}

// 5. XUẤT KẾT QUẢ (Xóa mọi khoảng trắng trước đó nếu có)
ob_clean(); 
echo json_encode(['reply' => $reply]);
exit;