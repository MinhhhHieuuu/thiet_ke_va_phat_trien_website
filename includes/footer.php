<?php
$base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : './';
?>
<!-- ===== FOOTER ===== -->
<footer class="site-footer">
    <div class="container footer-grid">

        <!-- Column 1: Company info -->
        <div class="footer-col">
            <h3>⚙️ ProFactory</h3>
            <p>Chuyên cung cấp thiết bị công nghiệp và dịch vụ gia công chất lượng cao. Cam kết uy tín, chất lượng, đúng hẹn.</p>
            <div class="social-links">
                <a href="#">Facebook</a>
                <a href="#">Zalo</a>
                <a href="#">YouTube</a>
            </div>
        </div>

        <!-- Column 2: Quick links -->
        <div class="footer-col">
            <h3>Liên kết nhanh</h3>
            <ul>
                <li><a href="<?php echo $base; ?>index.php">Trang Chủ</a></li>
                <li><a href="<?php echo $base; ?>pages/products.php">Sản Phẩm</a></li>
                <li><a href="<?php echo $base; ?>pages/services.php">Dịch Vụ</a></li>
                <li><a href="<?php echo $base; ?>pages/registration.php">Đăng Ký Dịch Vụ</a></li>
                <li><a href="<?php echo $base; ?>pages/contact.php">Liên Hệ</a></li>
            </ul>
        </div>

        <!-- Column 3: Contact info -->
        <div class="footer-col">
            <h3>Thông Tin Liên Hệ</h3>
            <ul class="contact-info">
                <li>📍 123 Đường Công Nghiệp, KCN Bình Dương</li>
                <li>📞 0123 456 789</li>
                <li>✉️ info@profactory.vn</li>
                <li>🕐 T2 - T7: 7:00 - 17:00</li>
            </ul>
        </div>

    </div>

    <!-- Bottom bar -->
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> ProFactory. All rights reserved. | Thiết kế bởi Nhóm 2</p>
        </div>
    </div>
</footer>

<!-- Main JS (non-cart logic) -->
<script src="<?php echo $base; ?>js/main.js"></script>
</body>
</html>
