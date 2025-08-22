<?php
// File: api/check_session.php

// Bắt đầu session PHP. Điều này là cần thiết để truy cập vào các biến session.
session_start();

// Thiết lập header để cho phép truy cập từ mọi nguồn (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS"); // Chỉ cho phép GET và OPTIONS
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Nếu có yêu cầu OPTIONS (thường là preflight request của CORS), chỉ trả về header
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Khởi tạo một mảng để lưu trữ kết quả
$response = ['isLoggedIn' => false, 'username' => '', 'userId' => null]; // Thêm 'userId'

// Kiểm tra xem có session 'user_id' và 'username' không
// Giả định rằng bạn lưu ID người dùng và tên người dùng vào session sau khi đăng nhập thành công.
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    $response['isLoggedIn'] = true;
    $response['username'] = $_SESSION['username']; // Lấy tên người dùng từ session
    $response['userId'] = $_SESSION['user_id'];   // Lấy ID người dùng từ session
}

// Trả về kết quả dưới dạng JSON
echo json_encode($response, JSON_UNESCAPED_UNICODE);

// Quan trọng: Không đóng kết nối DB ở đây vì file này chỉ kiểm tra session, không tương tác trực tiếp với DB.
?>
