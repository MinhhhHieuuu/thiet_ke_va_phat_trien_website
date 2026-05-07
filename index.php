<?php
$pageTitle = 'Trang Chủ';
require_once 'includes/db.php';

$reviewOk = false; $reviewErr = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $sid   = (int)($_POST['service_id']  ?? 0);
    $rname = $conn->real_escape_string(trim($_POST['reviewer_name'] ?? ''));
    $star  = (int)($_POST['rating']      ?? 0);
    $cmt   = $conn->real_escape_string(trim($_POST['comment']       ?? ''));
    if (!$rname || !$cmt || $star < 1 || $star > 5) {
        $reviewErr = 'Vui lòng điền đầy đủ: tên, số sao và nội dung đánh giá.';
    } else {
        $reviewOk = $conn->query("INSERT INTO reviews (service_id,reviewer_name,rating,comment) VALUES ($sid,'$rname',$star,'$cmt')");
        if (!$reviewOk) $reviewErr = 'Lỗi: ' . $conn->error;
    }
}
require_once 'includes/header.php';

$stmt = $conn->prepare("SELECT * FROM products ORDER BY id LIMIT 4"); $stmt->execute();
$featured = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt2 = $conn->prepare("SELECT * FROM services ORDER BY id LIMIT 4"); $stmt2->execute();
$services = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
$rResult = $conn->query("SELECT r.*,s.name as service_name FROM reviews r LEFT JOIN services s ON r.service_id=s.id ORDER BY r.created_at DESC LIMIT 6");
$reviews = $rResult ? $rResult->fetch_all(MYSQLI_ASSOC) : [];
$icons = ['🔧','⚙️','🏭','📋'];
?>

<div class="hero-slideshow">
<div class="hero-track" id="slidesTrack">
<?php foreach ($services as $idx => $svc): ?>
<div class="hero-slide">
    <div class="hero-tag"><?php echo $icons[$idx % 4]; ?> Dịch Vụ</div>
    <h1><?php echo htmlspecialchars($svc['name']); ?></h1>
    <p><?php echo htmlspecialchars(substr($svc['description'], 0, 160)); ?>...</p>
    <?php if ($svc['price']): ?><p class="hero-price">Từ <?php echo number_format($svc['price'],0,',','.'); ?> ₫</p><?php endif; ?>
    <div class="hero-btns">
        <button class="btn btn-primary" onclick="openOrderModal('service',<?php echo $svc['id']; ?>,'<?php echo addslashes(htmlspecialchars($svc['name'])); ?>',<?php echo $svc['price']; ?>)">Đăng Ký Ngay</button>
        <a href="pages/services.php" class="btn btn-outline-w">Xem Tất Cả →</a>
    </div>
</div>
<?php endforeach; ?>
</div>
<div class="hero-ctrl">
    <button class="hero-btn" onclick="slidePrev()">&#8249;</button>
    <?php foreach ($services as $idx => $svc): ?><span class="slide-dot<?php echo $idx===0?' active':''; ?>" onclick="slideDot(<?php echo $idx; ?>)"></span><?php endforeach; ?>
    <button class="hero-btn" onclick="slideNext()">&#8250;</button>
</div>
</div>

<div class="stats-bar"><div class="container"><div class="stats-grid">
    <div><span class="stat-num">500+</span><span class="stat-label">Khách Hàng</span></div>
    <div><span class="stat-num">10+</span><span class="stat-label">Năm Kinh Nghiệm</span></div>
    <div><span class="stat-num">1200+</span><span class="stat-label">Dự Án Hoàn Thành</span></div>
    <div><span class="stat-num">24/7</span><span class="stat-label">Hỗ Trợ Kỹ Thuật</span></div>
</div></div></div>

<section class="section">
<div class="container">
    <div class="section-title"><h2>Sản Phẩm Nổi Bật</h2><p>Thiết bị và vật liệu công nghiệp chất lượng cao</p></div>
    <?php if (empty($featured)): ?>
        <p class="text-center" style="color:#888;">Chưa có sản phẩm. Hãy thêm vào database.</p>
    <?php else: ?>
    <div class="products-grid">
        <?php foreach ($featured as $p): ?>
        <div class="product-card">
            <div class="product-info">
                <div class="product-category"><?php echo htmlspecialchars($p['category']); ?></div>
                <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
                <div class="product-price"><?php echo number_format($p['price'],0,',','.'); ?> ₫</div>
                <div class="product-actions">
                    <a href="pages/products.php" class="btn btn-secondary btn-sm">Chi Tiết</a>
                    <button class="btn btn-primary btn-sm" onclick="openOrderModal('product',<?php echo $p['id']; ?>,'<?php echo addslashes(htmlspecialchars($p['name'])); ?>',<?php echo $p['price']; ?>)">🛒 Mua</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="text-center mt-24"><a href="pages/products.php" class="btn btn-secondary">Xem Tất Cả Sản Phẩm →</a></div>
</div>
</section>

<section class="section section-alt">
<div class="container">
    <div class="section-title"><h2>Dịch Vụ Của Chúng Tôi</h2><p>Giải pháp toàn diện cho nhà máy và xưởng sản xuất</p></div>
    <?php if (empty($services)): ?>
        <p class="text-center" style="color:#888;">Chưa có dịch vụ.</p>
    <?php else: ?>
    <div class="services-grid">
        <?php foreach ($services as $idx => $svc): ?>
        <div class="service-card">
            <div class="service-icon"><?php echo $icons[$idx % 4]; ?></div>
            <div class="service-name"><?php echo htmlspecialchars($svc['name']); ?></div>
            <div class="service-desc"><?php echo htmlspecialchars(substr($svc['description'],0,100)).'...'; ?></div>
            <?php if ($svc['price']): ?><div class="service-price">Từ <?php echo number_format($svc['price'],0,',','.'); ?> ₫</div><?php endif; ?>
            <button class="btn btn-outline" onclick="openOrderModal('service',<?php echo $svc['id']; ?>,'<?php echo addslashes(htmlspecialchars($svc['name'])); ?>',<?php echo $svc['price']; ?>)">Đăng Ký Ngay</button>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="text-center mt-24"><a href="pages/services.php" class="btn btn-secondary">Xem Tất Cả Dịch Vụ →</a></div>
</div>
</section>

<section class="section">
<div class="container">
    <div class="section-title"><h2>⭐ Khách Hàng Nói Gì</h2><p>Đánh giá thực từ khách hàng đã sử dụng dịch vụ</p></div>

    <?php if (!empty($reviews)): ?>
    <div class="review-list" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;margin-bottom:36px;">
        <?php foreach ($reviews as $rv): ?>
        <div class="review-item">
            <div class="review-header">
                <span class="review-author">👤 <?php echo htmlspecialchars($rv['reviewer_name']); ?></span>
                <span class="review-date"><?php echo date('d/m/Y',strtotime($rv['created_at'])); ?></span>
            </div>
            <?php if (!empty($rv['service_name'])): ?><div class="review-service-name"><?php echo htmlspecialchars($rv['service_name']); ?></div><?php endif; ?>
            <div class="review-stars"><?php for($i=1;$i<=5;$i++) echo $i<=$rv['rating']?'★':'☆'; ?></div>
            <div class="review-comment"><?php echo nl2br(htmlspecialchars($rv['comment'])); ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div style="max-width:560px;margin:0 auto;">
        <div class="review-form-box">
            <h3>✍️ Gửi Đánh Giá Của Bạn</h3>
            <?php if ($reviewOk): ?><div class="alert alert-success">✅ Cảm ơn! Đánh giá của bạn đã được gửi.</div><?php endif; ?>
            <?php if ($reviewErr): ?><div class="alert alert-danger">❌ <?php echo htmlspecialchars($reviewErr); ?></div><?php endif; ?>
            <form method="POST" action="index.php">
                <div class="form-group">
                    <label>Dịch vụ đã sử dụng</label>
                    <select name="service_id" class="form-control" required>
                        <option value="">-- Chọn dịch vụ --</option>
                        <?php foreach ($services as $svc): ?><option value="<?php echo $svc['id']; ?>"><?php echo htmlspecialchars($svc['name']); ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Họ tên</label>
                    <input type="text" name="reviewer_name" class="form-control" placeholder="Nguyễn Văn A" required>
                </div>
                <div class="form-group">
                    <label>Đánh giá (chọn sao)</label>
                    <div class="star-rating">
                        <input type="radio" id="s5" name="rating" value="5" required><label for="s5">★</label>
                        <input type="radio" id="s4" name="rating" value="4"><label for="s4">★</label>
                        <input type="radio" id="s3" name="rating" value="3"><label for="s3">★</label>
                        <input type="radio" id="s2" name="rating" value="2"><label for="s2">★</label>
                        <input type="radio" id="s1" name="rating" value="1"><label for="s1">★</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nội dung đánh giá</label>
                    <textarea name="comment" class="form-control" rows="3" placeholder="Chia sẻ trải nghiệm..." required></textarea>
                </div>
                <button type="submit" name="submit_review" class="btn btn-primary" style="width:100%;padding:11px;">📤 Gửi Đánh Giá</button>
            </form>
        </div>
    </div>
</div>
</section>

<section style="background:var(--primary-color);padding:52px 20px;text-align:center;">
    <div class="container">
        <h2 style="color:#fff;font-size:1.8rem;margin-bottom:12px;">Sẵn sàng hợp tác?</h2>
        <p style="color:#b0c8df;margin-bottom:28px;">Liên hệ ngay để được tư vấn miễn phí và nhận báo giá tốt nhất.</p>
        <a href="pages/order.php" class="btn btn-primary" style="font-size:1rem;">📞 Đặt Hàng Ngay</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
