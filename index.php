<?php
$pageTitle = 'Trang Chủ';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch 4 featured products for the homepage
$stmt = $conn->prepare("SELECT * FROM products ORDER BY id LIMIT 4");
$stmt->execute();
$featured = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Fetch all services (usually only 4 anyway)
$stmt2 = $conn->prepare("SELECT * FROM services ORDER BY id LIMIT 4");
$stmt2->execute();
$services = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

// Icons for services (matched by position)
$serviceIcons = ['🔧', '⚙️', '🏭', '📋'];
?>

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <div class="hero-content">
        <h1>Chào mừng đến với <span>ProFactory</span></h1>
        <p>Chuyên cung cấp thiết bị công nghiệp, dịch vụ gia công kim loại và giải pháp sản xuất toàn diện. Chất lượng hàng đầu — Giá cả cạnh tranh — Giao hàng đúng hẹn.</p>
        <div class="hero-btns">
            <a href="pages/products.php" class="btn btn-primary">🛒 Xem Sản Phẩm</a>
            <a href="pages/registration.php" class="btn btn-outline">📝 Đăng Ký Dịch Vụ</a>
        </div>
    </div>
</section>

<!-- ===== STATS BAR ===== -->
<div class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-num">500+</span>
                <span class="stat-label">Khách Hàng</span>
            </div>
            <div class="stat-item">
                <span class="stat-num">10+</span>
                <span class="stat-label">Năm Kinh Nghiệm</span>
            </div>
            <div class="stat-item">
                <span class="stat-num">1200+</span>
                <span class="stat-label">Dự Án Hoàn Thành</span>
            </div>
            <div class="stat-item">
                <span class="stat-num">24/7</span>
                <span class="stat-label">Hỗ Trợ Kỹ Thuật</span>
            </div>
        </div>
    </div>
</div>

<!-- ===== ABOUT SECTION ===== -->
<section class="section section-alt" id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-img">🏭</div>
            <div class="about-text">
                <h2>Về Chúng Tôi</h2>
                <p>ProFactory là nhà máy sản xuất và cung cấp thiết bị công nghiệp hàng đầu tại Việt Nam. Với hơn 10 năm kinh nghiệm trong lĩnh vực gia công kim loại và cung cấp giải pháp sản xuất, chúng tôi tự hào là đối tác tin cậy của hàng trăm doanh nghiệp.</p>
                <p>Đội ngũ kỹ sư giàu kinh nghiệm và hệ thống máy móc hiện đại giúp chúng tôi đáp ứng mọi yêu cầu từ đơn giản đến phức tạp nhất.</p>
                <ul class="about-list">
                    <li>Thiết bị nhập khẩu chính hãng</li>
                    <li>Đội ngũ kỹ thuật 50+ người</li>
                    <li>Chứng chỉ ISO 9001:2015</li>
                    <li>Bảo hành 12 tháng</li>
                    <li>Hỗ trợ lắp đặt tận nơi</li>
                </ul>
                <a href="pages/contact.php" class="btn btn-secondary mt-16">Liên Hệ Ngay</a>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURED PRODUCTS ===== -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Sản Phẩm Nổi Bật</h2>
            <p>Thiết bị và vật liệu công nghiệp chất lượng cao</p>
        </div>

        <?php if (empty($featured)): ?>
            <p class="text-center" style="color:#888;">Chưa có sản phẩm. Hãy thêm dữ liệu vào database.</p>
        <?php else: ?>
        <div class="products-grid">
            <?php foreach ($featured as $p): ?>
            <div class="product-card">
                <!-- Product image or emoji placeholder -->
                <div class="product-img">
                    <img src="images/<?php echo htmlspecialchars($p['image']); ?>"
                         alt="<?php echo htmlspecialchars($p['name']); ?>"
                         onerror="this.parentElement.innerHTML='📦'">
                </div>
                <div class="product-info">
                    <div class="product-category"><?php echo htmlspecialchars($p['category']); ?></div>
                    <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
                    <div class="product-desc">
                        <?php echo htmlspecialchars(substr($p['description'], 0, 90)) . '...'; ?>
                    </div>
                    <div class="product-price">
                        <?php echo number_format($p['price'], 0, ',', '.'); ?> ₫
                    </div>
                    <div class="product-actions">
                        <a href="pages/product-detail.php?id=<?php echo $p['id']; ?>"
                           class="btn btn-secondary btn-sm">Chi Tiết</a>
                        <button class="btn btn-primary btn-sm"
                            onclick="addToCart(
                                <?php echo $p['id']; ?>,
                                '<?php echo addslashes(htmlspecialchars($p['name'])); ?>',
                                <?php echo $p['price']; ?>,
                                '<?php echo addslashes(htmlspecialchars($p['image'])); ?>',
                                1
                            )">🛒 Mua</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="text-center mt-24">
            <a href="pages/products.php" class="btn btn-secondary">Xem Tất Cả Sản Phẩm →</a>
        </div>
    </div>
</section>

<!-- ===== SERVICES SECTION ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-title">
            <h2>Dịch Vụ Của Chúng Tôi</h2>
            <p>Giải pháp toàn diện cho nhà máy và xưởng sản xuất</p>
        </div>

        <?php if (empty($services)): ?>
            <p class="text-center" style="color:#888;">Chưa có dịch vụ.</p>
        <?php else: ?>
        <div class="services-grid">
            <?php foreach ($services as $idx => $svc): ?>
            <div class="service-card">
                <div class="service-icon"><?php echo $serviceIcons[$idx % count($serviceIcons)]; ?></div>
                <div class="service-name"><?php echo htmlspecialchars($svc['name']); ?></div>
                <div class="service-desc">
                    <?php echo htmlspecialchars(substr($svc['description'], 0, 120)) . '...'; ?>
                </div>
                <?php if ($svc['price']): ?>
                <div class="service-price">
                    Từ <?php echo number_format($svc['price'], 0, ',', '.'); ?> ₫
                </div>
                <?php endif; ?>
                <a href="pages/registration.php?service_id=<?php echo $svc['id']; ?>"
                   class="btn btn-outline">Đăng Ký Ngay</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="text-center mt-24">
            <a href="pages/services.php" class="btn btn-secondary">Xem Tất Cả Dịch Vụ →</a>
        </div>
    </div>
</section>

<!-- ===== CTA BANNER ===== -->
<section style="background:var(--primary);padding:52px 20px;text-align:center;">
    <div class="container">
        <h2 style="color:#fff;font-size:1.8rem;margin-bottom:12px;">Sẵn sàng hợp tác?</h2>
        <p style="color:#b0c8df;margin-bottom:28px;">Liên hệ ngay hôm nay để được tư vấn miễn phí và nhận báo giá tốt nhất.</p>
        <a href="pages/contact.php" class="btn btn-primary" style="font-size:1rem;">📞 Liên Hệ Ngay</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
