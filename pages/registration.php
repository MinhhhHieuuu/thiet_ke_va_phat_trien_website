<?php
$pageTitle = 'Đăng Ký Dịch Vụ';
require_once '../includes/db.php';

// Fetch services for the dropdown
$servicesResult = $conn->query("SELECT id, name FROM services ORDER BY id");
$services = $servicesResult->fetch_all(MYSQLI_ASSOC);

// Pre-select a service if passed via GET (from services page button)
$preselected = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;

$success = false;
$errors  = [];

// ---- Handle form submission ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $name       = trim($_POST['name']       ?? '');
    $phone      = trim($_POST['phone']      ?? '');
    $email      = trim($_POST['email']      ?? '');
    $service_id = (int)($_POST['service_id'] ?? 0);
    $message    = trim($_POST['message']    ?? '');

    // Basic validation
    if ($name  === '')   $errors['name']  = 'Vui lòng nhập họ tên.';
    if ($phone === '')   $errors['phone'] = 'Vui lòng nhập số điện thoại.';
    elseif (!preg_match('/^0\d{9}$/', $phone)) $errors['phone'] = 'Số điện thoại không hợp lệ (10 số, bắt đầu bằng 0).';
    if ($email === '')   $errors['email'] = 'Vui lòng nhập email.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email không hợp lệ.';
    if ($service_id <= 0) $errors['service_id'] = 'Vui lòng chọn dịch vụ.';

    if (empty($errors)) {
        $svc_param = $service_id > 0 ? $service_id : null;
        $stmt = $conn->prepare(
            "INSERT INTO registrations (name, phone, email, service_id, message) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sssss',
            $name, $phone, $email,
            $svc_param,
            $message
        );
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
    <h1>📝 Đăng Ký Dịch Vụ</h1>
    <p>Điền thông tin để chúng tôi liên hệ và tư vấn cho bạn</p>
</div>

<section class="section">
    <div class="container">

        <div class="breadcrumb">
            <a href="../index.php">Trang Chủ</a>
            <span>›</span>
            <a href="services.php">Dịch Vụ</a>
            <span>›</span> Đăng Ký
        </div>

        <div class="form-wrap">
            <h2 style="color:var(--primary);margin-bottom:24px;">Thông Tin Đăng Ký</h2>

            <!-- Success message -->
            <?php if ($success): ?>
            <div class="alert alert-success">
                ✅ Đăng ký thành công! Chúng tôi sẽ liên hệ với bạn trong vòng 24 giờ.
            </div>
            <?php endif; ?>

            <!-- DB error -->
            <?php if (isset($errors['db'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($errors['db']); ?></div>
            <?php endif; ?>

            <?php if (!$success): ?>
            <form method="POST" data-validate>

                <!-- Name -->
                <div class="form-group <?php echo isset($errors['name']) ? 'has-error' : ''; ?>">
                    <label for="name">Họ và Tên *</label>
                    <input type="text" id="name" name="name" required
                           placeholder="Nguyễn Văn A"
                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    <span class="error"><?php echo $errors['name'] ?? ''; ?></span>
                </div>

                <!-- Phone -->
                <div class="form-group <?php echo isset($errors['phone']) ? 'has-error' : ''; ?>">
                    <label for="phone">Số Điện Thoại *</label>
                    <input type="tel" id="phone" name="phone" required
                           data-type="phone" placeholder="0912345678"
                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    <span class="error"><?php echo $errors['phone'] ?? ''; ?></span>
                </div>

                <!-- Email -->
                <div class="form-group <?php echo isset($errors['email']) ? 'has-error' : ''; ?>">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required
                           placeholder="email@example.com"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
                </div>

                <!-- Service selection -->
                <div class="form-group <?php echo isset($errors['service_id']) ? 'has-error' : ''; ?>">
                    <label for="service_id">Dịch Vụ *</label>
                    <select id="service_id" name="service_id" required>
                        <option value="">-- Chọn dịch vụ --</option>
                        <?php foreach ($services as $svc): ?>
                        <option value="<?php echo $svc['id']; ?>"
                            <?php
                            $selId = (int)($_POST['service_id'] ?? $preselected);
                            echo ($selId === (int)$svc['id']) ? 'selected' : '';
                            ?>>
                            <?php echo htmlspecialchars($svc['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error"><?php echo $errors['service_id'] ?? ''; ?></span>
                </div>

                <!-- Message (optional) -->
                <div class="form-group">
                    <label for="message">Ghi Chú (tùy chọn)</label>
                    <textarea id="message" name="message"
                              placeholder="Mô tả nhu cầu của bạn..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    📤 Gửi Đăng Ký
                </button>
            </form>
            <?php else: ?>
            <div class="text-center mt-24">
                <a href="services.php" class="btn btn-secondary">← Xem Dịch Vụ Khác</a>
                <a href="../index.php" class="btn btn-outline" style="margin-left:10px;">Trang Chủ</a>
            </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
