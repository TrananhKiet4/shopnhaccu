<?php
// config.php - Cấu hình chung cho toàn bộ website (CSDL, Email, Session)

// ===================================
// 1. Cấu hình kết nối Cơ sở dữ liệu (MySQL PDO)
// ===================================

if (!function_exists('connectDatabase')) {
    function connectDatabase()
    {
        $host = 'localhost';
        $dbname = 'bannhaccu';
        $username = 'root';
        $password = '';

        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("
                <div style='border: 3px solid red; padding: 20px; margin: 20px; background-color: #fdd; color: #333;'>
                    <h2>🚨 LỖI KẾT NỐI CSDL 🚨</h2>
                    <p>Vui lòng kiểm tra lại: Tên CSDL ($dbname), Username ($username) và Mật khẩu.</p>
                    <p>Chi tiết lỗi: <strong>" . $e->getMessage() . "</strong></p>
                </div>
            ");
        }
    }
}


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
