<?php
// app/config/config.php

// -------------------------------------------------------------------------
// CẤU HÌNH DOCKER
// Lưu ý: Các thông số này phải khớp với file docker-compose.yml
// -------------------------------------------------------------------------

// Host là tên service database trong docker-compose, không phải localhost
define('DB_HOST', 'db'); 

// Tên DB (Phải khớp với MYSQL_DATABASE trong docker-compose.yml)
define('DB_NAME', 'acen_database'); 

// User (Phải khớp với MYSQL_USER hoặc dùng root)
define('DB_USER', 'root'); 

// Password (Phải khớp với MYSQL_ROOT_PASSWORD hoặc MYSQL_PASSWORD)
define('DB_PASS', 'root_password'); 

// -------------------------------------------------------------------------
// BASE URL
// Docker đang map port 8000 và Nginx đã trỏ root vào thư mục /public
// -------------------------------------------------------------------------
define('BASE_URL', 'http://localhost:8000');


// Hàm trả về đối tượng PDO dùng chung
function getPDO()
{
    static $pdo = null;

    if ($pdo === null) {
        // Thêm port=3306 (mặc định) để rõ ràng, dù không bắt buộc
        $dsn = 'mysql:host=' . DB_HOST . ';port=3306;dbname=' . DB_NAME . ';charset=utf8mb4';

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Thêm option này để khi fetch dữ liệu không bị lỗi font tiếng Việt lần nữa
            $pdo->exec("set names utf8mb4");
        } catch (PDOException $e) {
            // Hiển thị lỗi rõ ràng hơn để dễ debug
            die('Lỗi kết nối Database (' . DB_HOST . '): ' . $e->getMessage());
        }
    }

    return $pdo;
}
