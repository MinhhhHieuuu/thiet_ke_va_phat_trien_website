<?php
// Xác định đường dẫn gốc tùy theo vị trí file đang chạy
$base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : './';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ProFactory' : 'ProFactory'; ?></title>

    <link rel="stylesheet" href="<?php echo $base; ?>style.css">
</head>
<body>

<header>
    <nav>
        <div class="logo"> PROFACTORY</div>
      
        <ul class="nav-links">
            <li><a href="<?php echo $base; ?>index.php">Trang chủ</a></li>
            <li><a href="<?php echo $base; ?>pages/products.php">Sản phẩm</a></li>
            <li><a href="<?php echo $base; ?>pages/services.php">Dịch vụ</a></li>
            <li><a href="<?php echo $base; ?>pages/order.php" class="btn-reg"> Đặt Hàng</a></li>
        </ul>
    </nav>
</header>
</body>
</html>