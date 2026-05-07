<?php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "profactory";

// Tắt exception tự động để bắt lỗi bằng connect_error
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    $errCode = $conn->connect_errno;
    // 2002 = MySQL chưa chạy, 1049 = database chưa tạo
    if ($errCode == 2002 || $errCode == 2003) {
        die("
        <div style='font-family:Arial;max-width:600px;margin:60px auto;padding:24px;
                    border:2px solid #dc3545;border-radius:8px;background:#fff8f8;'>
            <h2 style='color:#dc3545;'>⚠️ MySQL chưa chạy!</h2>
            <p>Hãy mở <strong>XAMPP Control Panel</strong> và bấm <strong>Start</strong> ở dòng <strong>MySQL</strong>.</p>
            <p style='margin-top:12px;color:#888;font-size:0.9rem;'>Chi tiết lỗi: " . htmlspecialchars($conn->connect_error) . "</p>
        </div>");
    } elseif ($errCode == 1049) {
        die("
        <div style='font-family:Arial;max-width:600px;margin:60px auto;padding:24px;
                    border:2px solid #ffc107;border-radius:8px;background:#fffdf0;'>
            <h2 style='color:#856404;'>⚠️ Database chưa tạo!</h2>
            <p>Hãy mở <strong>phpMyAdmin</strong> và chạy file <strong>database.sql</strong> để tạo database.</p>
            <p style='margin-top:12px;color:#888;font-size:0.9rem;'>Chi tiết lỗi: " . htmlspecialchars($conn->connect_error) . "</p>
        </div>");
    } else {
        die("
        <div style='font-family:Arial;max-width:600px;margin:60px auto;padding:24px;
                    border:2px solid #dc3545;border-radius:8px;background:#fff8f8;'>
            <h2 style='color:#dc3545;'>❌ Kết nối database thất bại</h2>
            <p>" . htmlspecialchars($conn->connect_error) . "</p>
        </div>");
    }
}

$conn->set_charset("utf8mb4");
?>
