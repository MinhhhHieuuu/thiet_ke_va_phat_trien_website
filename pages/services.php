<?php
$pageTitle = 'Dịch Vụ';
require_once '../includes/db.php';
require_once '../includes/header.php';

// Fetch all services from database
$result   = $conn->query("SELECT * FROM services ORDER BY id");
$services = $result->fetch_all(MYSQLI_ASSOC);

$icons = ['🔧', '⚙️', '🏭', '📋', '🛠️', '📊'];
?>

<!-- PAGE BANNER -->
<div class="page-banner">
    <h1>⚙️ Dịch Vụ</h1>
    <p>Giải pháp kỹ thuật và sản xuất toàn diện</p>
</div>

<section class="section">
    <div class="container">

        <div class="breadcrumb">
            <a href="../index.php">Trang Chủ</a>
            <span>›</span> Dịch Vụ
        </div>

        <div class="section-title">
            <h2>Các Dịch Vụ Của Chúng Tôi</h2>
            <p>Chúng tôi cung cấp đa dạng dịch vụ kỹ thuật phục vụ ngành sản xuất công nghiệp</p>
        </div>

        <?php if (empty($services)): ?>
            <p class="text-center" style="color:#888;padding:40px 0;">Chưa có dịch vụ nào.</p>
        <?php else: ?>
        <div class="services-grid">
            <?php foreach ($services as $idx => $svc): ?>
            <div class="service-card">
                <div class="service-icon"><?php echo $icons[$idx % count($icons)]; ?></div>
                <div class="service-name"><?php echo htmlspecialchars($svc['name']); ?></div>
                <div class="service-desc"><?php echo nl2br(htmlspecialchars($svc['description'])); ?></div>

                <?php if ($svc['price']): ?>
                <div class="service-price">
                    💰 Từ <?php echo number_format($svc['price'], 0, ',', '.'); ?> ₫
                </div>
                <?php endif; ?>

                <a href="registration.php?service_id=<?php echo $svc['id']; ?>"
                   class="btn btn-primary">📝 Đăng Ký Dịch Vụ</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="section section-alt">
    <div class="container">
        <div class="section-title">
            <h2>Tại Sao Chọn Chúng Tôi?</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;">
            <?php
            $reasons = [
                ['🏆', 'Kinh Nghiệm 10+ Năm',      'Đội ngũ kỹ sư chuyên nghiệp với hơn 10 năm kinh nghiệm trong lĩnh vực.'],
                ['✅', 'Chứng Nhận Chất Lượng',     'Đạt tiêu chuẩn ISO 9001:2015, cam kết chất lượng trong từng sản phẩm.'],
                ['🚚', 'Giao Hàng Đúng Hẹn',        'Cam kết hoàn thành và giao hàng đúng thời hạn đã thỏa thuận.'],
                ['🛡️', 'Bảo Hành Dài Hạn',          'Bảo hành 12 tháng cho tất cả thiết bị và dịch vụ lắp đặt.'],
                ['💬', 'Hỗ Trợ 24/7',               'Đội ngũ kỹ thuật hỗ trợ khách hàng liên tục, không kể ngày nghỉ.'],
                ['💰', 'Giá Cả Cạnh Tranh',         'Cam kết cung cấp giá tốt nhất thị trường với chất lượng đảm bảo.'],
            ];
            foreach ($reasons as $r):
            ?>
            <div style="text-align:center;padding:24px;background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);">
                <div style="font-size:2.2rem;margin-bottom:12px;"><?php echo $r[0]; ?></div>
                <h4 style="color:var(--primary);margin-bottom:8px;"><?php echo $r[1]; ?></h4>
                <p style="font-size:.87rem;color:var(--text-light);"><?php echo $r[2]; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background:var(--accent);padding:44px 20px;text-align:center;">
    <div class="container">
        <h2 style="color:var(--primary);font-size:1.7rem;margin-bottom:10px;">Cần tư vấn thêm?</h2>
        <p style="color:var(--primary-dark);margin-bottom:22px;opacity:.85;">Đội ngũ chuyên gia của chúng tôi sẵn sàng hỗ trợ bạn.</p>
        <a href="registration.php" class="btn btn-secondary">📝 Đăng Ký Ngay</a>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
