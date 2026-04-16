<?php
$pageTitle = 'Liên Hệ';
require_once '../includes/db.php';

$success = false;
$errors  = [];

// ---- Handle form submission ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
    if ($name    === '') $errors['name']    = 'Vui lòng nhập họ tên.';
    if ($email   === '') $errors['email']   = 'Vui lòng nhập email.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
                         $errors['email']   = 'Email không hợp lệ.';
    if ($message === '') $errors['message'] = 'Vui lòng nhập nội dung tin nhắn.';
    elseif (mb_strlen($message) < 10)
                         $errors['message'] = 'Tin nhắn quá ngắn (tối thiểu 10 ký tự).';

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)"
        );
        $stmt->bind_param('sss', $name, $email, $message);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors['db'] = 'Có lỗi xảy ra, vui lòng thử lại.';
        }
    }
}

require_once '../includes/header.php';
?>

<!-- PAGE BANNER -->
<div class="page-banner">
    <h1>📞 Liên Hệ</h1>
    <p>Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn</p>
</div>

<section class="section">
    <div class="container">

        <div class="breadcrumb">
            <a href="../index.php">Trang Chủ</a>
            <span>›</span> Liên Hệ
        </div>

        <div class="contact-grid">

            <!-- Left: Contact information -->
            <div class="contact-info-card">
                <h3>📍 Thông Tin Liên Hệ</h3>
                <ul>
                    <li>
                        📍 <strong>Địa chỉ:</strong><br>
                        123 Đường Công Nghiệp, KCN Bình Dương,<br>
                        Tỉnh Bình Dương, Việt Nam
                    </li>
                    <li>
                        📞 <strong>Điện thoại:</strong><br>
                        0123 456 789
                    </li>
                    <li>
                        ✉️ <strong>Email:</strong><br>
                        info@profactory.vn
                    </li>
                    <li>
                        🕐 <strong>Giờ làm việc:</strong><br>
                        Thứ 2 – Thứ 7: 7:00 – 17:00<br>
                        Chủ nhật: Nghỉ
                    </li>
                </ul>

                <div style="margin-top:28px;">
                    <h4 style="color:var(--accent);margin-bottom:12px;">Theo Dõi Chúng Tôi</h4>
                    <div class="social-links">
                        <a href="#">Facebook</a>
                        <a href="#">Zalo</a>
                        <a href="#">YouTube</a>
                    </div>
                </div>
            </div>

            <!-- Right: Contact form -->
            <div class="form-wrap" style="max-width:none;">
                <h3 style="color:var(--primary);margin-bottom:20px;">✉️ Gửi Tin Nhắn</h3>

                <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ Tin nhắn đã được gửi thành công! Chúng tôi sẽ phản hồi sớm nhất có thể.
                </div>
                <?php endif; ?>

                <?php if (isset($errors['db'])): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($errors['db']); ?></div>
                <?php endif; ?>

                <?php if (!$success): ?>
                <form method="POST" data-validate>

                    <!-- Name -->
                    <div class="form-group <?php echo isset($errors['name']) ? 'has-error' : ''; ?>">
                        <label>Họ và Tên *</label>
                        <input type="text" name="name" required
                               placeholder="Nguyễn Văn A"
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        <span class="error"><?php echo $errors['name'] ?? ''; ?></span>
                    </div>

                    <!-- Email -->
                    <div class="form-group <?php echo isset($errors['email']) ? 'has-error' : ''; ?>">
                        <label>Email *</label>
                        <input type="email" name="email" required
                               placeholder="email@example.com"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
                    </div>

                    <!-- Message -->
                    <div class="form-group <?php echo isset($errors['message']) ? 'has-error' : ''; ?>">
                        <label>Nội Dung *</label>
                        <textarea name="message" required
                                  placeholder="Nhập câu hỏi hoặc yêu cầu của bạn..."
                                  style="min-height:140px;"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        <span class="error"><?php echo $errors['message'] ?? ''; ?></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        📤 Gửi Tin Nhắn
                    </button>
                </form>
                <?php else: ?>
                <div class="text-center mt-24">
                    <button class="btn btn-outline" onclick="location.reload()">Gửi Tin Nhắn Khác</button>
                    <a href="../index.php" class="btn btn-secondary" style="margin-left:10px;">Trang Chủ</a>
                </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- Google Maps placeholder -->
        <div style="margin-top:40px;background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;">
            <div style="background:linear-gradient(135deg,var(--primary),#2a5f9f);height:240px;display:flex;align-items:center;justify-content:center;flex-direction:column;color:#fff;">
                <div style="font-size:3rem;margin-bottom:12px;">📍</div>
                <p style="font-size:1.1rem;font-weight:600;">ProFactory</p>
                <p style="opacity:.8;font-size:.9rem;">123 Đường Công Nghiệp, KCN Bình Dương</p>
                <p style="opacity:.6;font-size:.8rem;margin-top:6px;">
                    (Nhúng Google Maps vào đây bằng thẻ &lt;iframe&gt;)
                </p>
            </div>
        </div>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
