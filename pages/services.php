<?php
$pageTitle = 'Dịch Vụ';
require_once '../includes/db.php';

// --- Xử lý form đánh giá ---
$reviewOk  = false;
$reviewErr = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $sid   = (int)($_POST['service_id']  ?? 0);
    $rname = $conn->real_escape_string(trim($_POST['reviewer_name'] ?? ''));
    $star  = (int)($_POST['rating']      ?? 0);
    $cmt   = $conn->real_escape_string(trim($_POST['comment']       ?? ''));

    if (!$rname || !$cmt || $star < 1 || $star > 5) {
        $reviewErr = 'Vui lòng điền đầy đủ: tên, số sao và nội dung đánh giá.';
    } else {
        $sql = "INSERT INTO reviews (service_id, reviewer_name, rating, comment) VALUES ($sid, '$rname', $star, '$cmt')";
        if ($conn->query($sql)) {
            $reviewOk = true;
        } else {
            $reviewErr = 'Lỗi lưu đánh giá: ' . $conn->error;
        }
    }
}

require_once '../includes/header.php';

// Lấy danh sách dịch vụ từ DB
$result = $conn->query("SELECT * FROM services ORDER BY id");
$services = [];
if ($result) {
    $services = $result->fetch_all(MYSQLI_ASSOC);
}


// Lấy tất cả review (sắp xếp mới nhất trước)
$reviews = [];
$rResult = $conn->query("SELECT r.*, s.name as service_name FROM reviews r LEFT JOIN services s ON r.service_id = s.id ORDER BY r.created_at DESC LIMIT 20");
if ($rResult) {
    $reviews = $rResult->fetch_all(MYSQLI_ASSOC);
}

$serviceIcons = ['🔧', '⚙️', '🏭', '📋', '🛠️', '🔩'];
?>

<!-- PAGE BANNER -->
<div class="page-banner">
    <h1>⚙️ Dịch Vụ Của Chúng Tôi</h1>
    <p>Giải pháp kỹ thuật và sản xuất toàn diện</p>
</div>

<section class="section">
    <div class="container">

        <!-- BREADCRUMB -->
        <div class="breadcrumb">
            <a href="../index.php">Trang Chủ</a>
            <span>›</span> Dịch Vụ
        </div>

        <!-- DANH SÁCH DỊCH VỤ -->
        <?php if (empty($services)): ?>
            <!-- Nếu chưa có DB, hiển thị dịch vụ mẫu -->
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">⚙️</div>
                    <div class="service-name">Bảo trì thiết bị</div>
                    <div class="service-desc">Dịch vụ bảo trì chuyên nghiệp cho thiết bị công nghiệp, định kỳ hoặc khẩn cấp.</div>
                    <div class="service-price">Từ 500.000 ₫</div>
                    <button class="btn btn-outline" onclick="openOrderModal('service',1,'Bảo trì thiết bị',500000)">Đăng Ký Ngay</button>
                </div>
                <div class="service-card">
                    <div class="service-icon">🛠️</div>
                    <div class="service-name">Gia công kim loại</div>
                    <div class="service-desc">Gia công các bộ phận và kết cấu kim loại theo yêu cầu, độ chính xác cao.</div>
                    <div class="service-price">Từ 2.000.000 ₫</div>
                    <button class="btn btn-outline" onclick="openOrderModal('service',2,'Gia công kim loại',2000000)">Đăng Ký Ngay</button>
                </div>
                <div class="service-card">
                    <div class="service-icon">🔧</div>
                    <div class="service-name">Lắp đặt máy móc</div>
                    <div class="service-desc">Tư vấn và lắp đặt máy móc công nghiệp tại xưởng, bảo hành 12 tháng.</div>
                    <div class="service-price">Từ 5.000.000 ₫</div>
                    <button class="btn btn-outline" onclick="openOrderModal('service',3,'Lắp đặt máy móc',5000000)">Đăng Ký Ngay</button>
                </div>
            </div>
        <?php else: ?>
            <div class="services-grid">
                <?php foreach ($services as $idx => $svc): ?>
                <div class="service-card">
                    <div class="service-icon"><?php echo $serviceIcons[$idx % count($serviceIcons)]; ?></div>
                    <div class="service-name"><?php echo htmlspecialchars($svc['name']); ?></div>
                    <div class="service-desc"><?php echo htmlspecialchars(substr($svc['description'], 0, 120)) . '...'; ?></div>
                    <?php if (!empty($svc['price'])): ?>
                    <div class="service-price">Từ <?php echo number_format($svc['price'], 0, ',', '.'); ?> ₫</div>
                    <?php endif; ?>
                    <button class="btn btn-outline"
                        onclick="openOrderModal('service', <?php echo $svc['id']; ?>, '<?php echo addslashes(htmlspecialchars($svc['name'])); ?>', <?php echo $svc['price']; ?>)">
                        Đăng Ký Ngay
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- ===== KHU VỰC REVIEW ===== -->
        <div class="reviews-section">
            <h2>⭐ Đánh Giá Từ Khách Hàng</h2>

            <?php if ($reviewOk): ?>
                <div class="alert alert-success">✅ Cảm ơn! Đánh giá của bạn đã được ghi lại.</div>
            <?php endif; ?>
            <?php if ($reviewErr): ?>
                <div class="alert alert-danger">❌ <?php echo htmlspecialchars($reviewErr); ?></div>
            <?php endif; ?>

            <!-- Danh sách review -->
            <?php if (empty($reviews)): ?>
                <p style="color:#888;margin-bottom:24px;">Chưa có đánh giá nào. Hãy là người đầu tiên!</p>
            <?php else: ?>
            <div class="review-list">
                <?php foreach ($reviews as $rv): ?>
                <div class="review-item">
                    <div class="review-header">
                        <span class="review-author">👤 <?php echo htmlspecialchars($rv['reviewer_name']); ?></span>
                        <span class="review-date"><?php echo date('d/m/Y', strtotime($rv['created_at'])); ?></span>
                    </div>
                    <?php if (!empty($rv['service_name'])): ?>
                        <div class="review-service-name">Dịch vụ: <?php echo htmlspecialchars($rv['service_name']); ?></div>
                    <?php endif; ?>
                    <div class="review-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php echo $i <= $rv['rating'] ? '★' : '☆'; ?>
                        <?php endfor; ?>
                    </div>
                    <div class="review-comment"><?php echo nl2br(htmlspecialchars($rv['comment'])); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Form viết review -->
            <div class="review-form-box">
                <h3>✍️ Viết Đánh Giá Của Bạn</h3>
                <form method="POST" action="services.php">
                    <div class="form-group">
                        <label>Dịch vụ đã sử dụng</label>
                        <select name="service_id" class="form-control" required>
                            <option value="">-- Chọn dịch vụ --</option>
                            <?php if (!empty($services)): ?>
                                <?php foreach ($services as $svc): ?>
                                <option value="<?php echo $svc['id']; ?>"><?php echo htmlspecialchars($svc['name']); ?></option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="1">Bảo trì thiết bị</option>
                                <option value="2">Gia công kim loại</option>
                                <option value="3">Lắp đặt máy móc</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Họ tên của bạn</label>
                        <input type="text" name="reviewer_name" class="form-control" placeholder="Nguyễn Văn A" required>
                    </div>
                    <div class="form-group">
                        <label>Đánh giá (số sao)</label>
                        <div class="star-rating">
                            <input type="radio" id="s5" name="rating" value="5" required>
                            <label for="s5" title="5 sao">★</label>
                            <input type="radio" id="s4" name="rating" value="4">
                            <label for="s4" title="4 sao">★</label>
                            <input type="radio" id="s3" name="rating" value="3">
                            <label for="s3" title="3 sao">★</label>
                            <input type="radio" id="s2" name="rating" value="2">
                            <label for="s2" title="2 sao">★</label>
                            <input type="radio" id="s1" name="rating" value="1">
                            <label for="s1" title="1 sao">★</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nội dung đánh giá</label>
                        <textarea name="comment" class="form-control" rows="4"
                            placeholder="Chia sẻ trải nghiệm của bạn về dịch vụ..." required></textarea>
                    </div>
                    <button type="submit" name="submit_review" class="btn btn-primary">📤 Gửi Đánh Giá</button>
                </form>
            </div>
        </div>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
