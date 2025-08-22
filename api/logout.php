<?php
// File: api/logout.php

// Bắt đầu session PHP. Điều này là cần thiết để truy cập và hủy bỏ các biến session.
session_start();

// Thiết lập header để cho phép truy cập từ mọi nguồn (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Cho phép GET, POST, OPTIONS
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Nếu có yêu cầu OPTIONS (thường là preflight request của CORS), chỉ trả về header
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Hủy bỏ tất cả các biến session
$_SESSION = array();

// Nếu muốn xóa hoàn toàn session, cũng xóa cookie session.
// Lưu ý: Việc này sẽ phá hủy session, và không chỉ dữ liệu session.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Cuối cùng, hủy bỏ session
session_destroy();

// Trả về một phản hồi JSON thông báo đăng xuất thành công
echo json_encode(['message' => 'Đăng xuất thành công'], JSON_UNESCAPED_UNICODE);
?>
