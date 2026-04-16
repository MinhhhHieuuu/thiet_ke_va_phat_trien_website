<?php
// Determine the base path for links (works from both root and /pages/)
$base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : './';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ProFactory' : 'ProFactory - Nhà Máy Sản Xuất'; ?></title>
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
</head>
<body>

<!-- ===== TOP BAR ===== -->
<div class="topbar">
    <div class="container">
        <span>📞 Hotline: 0123 456 789</span>
        <span>✉️ info@profactory.vn</span>
        <span>🕐 T2 - T7: 7:00 - 17:00</span>
    </div>
</div>

<!-- ===== HEADER / NAVBAR ===== -->
<header class="site-header">
    <div class="container header-inner">

        <!-- Logo -->
        <a href="<?php echo $base; ?>index.php" class="logo">
            <span class="logo-icon">⚙️</span>
            <div>
                <span class="logo-name">ProFactory</span>
                <span class="logo-sub">Nhà Máy Sản Xuất</span>
            </div>
        </a>

        <!-- Hamburger button (mobile) -->
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>

        <!-- Navigation links -->
        <nav class="main-nav" id="mainNav">
            <a href="<?php echo $base; ?>index.php">Trang Chủ</a>
            <a href="<?php echo $base; ?>pages/products.php">Sản Phẩm</a>
            <a href="<?php echo $base; ?>pages/services.php">Dịch Vụ</a>
            <a href="<?php echo $base; ?>pages/contact.php">Liên Hệ</a>
            <!-- Cart icon with item count badge -->
            <a href="<?php echo $base; ?>pages/cart.php" class="cart-link">
                🛒 Giỏ Hàng
                <span class="cart-badge" id="cartBadge">0</span>
            </a>
        </nav>

    </div>
</header>

<!-- Load cart JS on every page so badge updates -->
<script src="<?php echo $base; ?>js/cart.js"></script>
<script>
    // Update cart badge on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateCartBadge();

        // Mobile nav toggle
        document.getElementById('navToggle').addEventListener('click', function() {
            document.getElementById('mainNav').classList.toggle('open');
            this.classList.toggle('active');
        });

        // Highlight active nav link
        var links = document.querySelectorAll('.main-nav a');
        links.forEach(function(link) {
            if (link.href === window.location.href) {
                link.classList.add('active');
            }
        });
    });
</script>
