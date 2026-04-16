<?php
$pageTitle = 'Thanh Toán';
require_once '../includes/db.php';

$success  = false;
$orderId  = null;
$errors   = [];

// ---- Handle form submission ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $address = trim($_POST['address'] ?? '');
    $total   = (float)($_POST['total'] ?? 0);
    $cartJson= $_POST['cart_json'] ?? '[]';

    // Basic validation
    if ($name    === '')  $errors['name']    = 'Vui lòng nhập họ tên.';
    if ($email   === '')  $errors['email']   = 'Vui lòng nhập email.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
                          $errors['email']   = 'Email không hợp lệ.';
    if ($phone   === '')  $errors['phone']   = 'Vui lòng nhập số điện thoại.';
    elseif (!preg_match('/^0\d{9}$/', $phone))
                          $errors['phone']   = 'Số điện thoại không hợp lệ.';
    if ($address === '')  $errors['address'] = 'Vui lòng nhập địa chỉ giao hàng.';

    // Parse and validate cart JSON (comes from localStorage via hidden input)
    $cartItems = json_decode($cartJson, true);
    if (!is_array($cartItems) || empty($cartItems)) {
        $errors['cart'] = 'Giỏ hàng trống hoặc dữ liệu không hợp lệ.';
    }

    if (empty($errors)) {
        // Insert order into database
        $stmt = $conn->prepare(
            "INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('ssssd', $name, $email, $phone, $address, $total);
        $stmt->execute();
        $orderId = $conn->insert_id;

        // Insert each order item
        $stmtItem = $conn->prepare(
            "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)"
        );
        foreach ($cartItems as $item) {
            $pid = (int)$item['id'];
            $qty = (int)$item['qty'];
            $prc = (float)$item['price'];
            $stmtItem->bind_param('iiid', $orderId, $pid, $qty, $prc);
            $stmtItem->execute();
        }

        $success = true;
    }
}

require_once '../includes/header.php';
?>

<!-- PAGE BANNER -->
<div class="page-banner">
    <h1>💳 Thanh Toán</h1>
    <p>Điền thông tin giao hàng để hoàn tất đơn hàng</p>
</div>

<section class="section">
    <div class="container">

        <div class="breadcrumb">
            <a href="../index.php">Trang Chủ</a>
            <span>›</span>
            <a href="cart.php">Giỏ Hàng</a>
            <span>›</span> Thanh Toán
        </div>

        <?php if ($success): ?>
        <!-- ---- SUCCESS STATE ---- -->
        <div style="text-align:center;padding:60px 20px;">
            <div style="font-size:4rem;margin-bottom:16px;">✅</div>
            <h2 style="color:var(--success);margin-bottom:12px;">Đặt Hàng Thành Công!</h2>
            <p style="color:var(--text-light);margin-bottom:8px;">
                Mã đơn hàng của bạn: <strong>#<?php echo $orderId; ?></strong>
            </p>
            <p style="color:var(--text-light);margin-bottom:28px;">
                Chúng tôi sẽ liên hệ xác nhận đơn hàng trong vòng 2 giờ làm việc.
            </p>
            <a href="../index.php" class="btn btn-primary">Về Trang Chủ</a>
        </div>
        <!-- Clear cart on success -->
        <script>clearCart();</script>

        <?php else: ?>
        <!-- ---- FORM STATE ---- -->

        <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:32px;align-items:start;">

            <!-- Left: Customer info form -->
            <div class="form-wrap" style="max-width:none;">
                <h3 style="color:var(--primary);margin-bottom:20px;">Thông Tin Giao Hàng</h3>

                <?php if (isset($errors['cart'])): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($errors['cart']); ?></div>
                <?php endif; ?>

                <form method="POST" id="checkoutForm" data-validate>

                    <!-- Hidden: cart data from localStorage -->
                    <input type="hidden" name="cart_json" id="cartJsonInput">
                    <input type="hidden" name="total"     id="cartTotalHidden" value="0">

                    <!-- Name -->
                    <div class="form-group <?php echo isset($errors['name']) ? 'has-error' : ''; ?>">
                        <label>Họ và Tên *</label>
                        <input type="text" name="name" required placeholder="Nguyễn Văn A"
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        <span class="error"><?php echo $errors['name'] ?? ''; ?></span>
                    </div>

                    <!-- Email -->
                    <div class="form-group <?php echo isset($errors['email']) ? 'has-error' : ''; ?>">
                        <label>Email *</label>
                        <input type="email" name="email" required placeholder="email@example.com"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
                    </div>

                    <!-- Phone -->
                    <div class="form-group <?php echo isset($errors['phone']) ? 'has-error' : ''; ?>">
                        <label>Số Điện Thoại *</label>
                        <input type="tel" name="phone" required data-type="phone"
                               placeholder="0912345678"
                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                        <span class="error"><?php echo $errors['phone'] ?? ''; ?></span>
                    </div>

                    <!-- Address -->
                    <div class="form-group <?php echo isset($errors['address']) ? 'has-error' : ''; ?>">
                        <label>Địa Chỉ Giao Hàng *</label>
                        <textarea name="address" required
                                  placeholder="Số nhà, đường, phường, quận, thành phố"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                        <span class="error"><?php echo $errors['address'] ?? ''; ?></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full"
                            onclick="prepareSubmit()">
                        ✅ Xác Nhận Đặt Hàng
                    </button>
                </form>
            </div>

            <!-- Right: Order summary -->
            <div>
                <div style="background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:24px;">
                    <h3 style="color:var(--primary);margin-bottom:16px;">Đơn Hàng Của Bạn</h3>
                    <div id="orderSummary" style="font-size:.9rem;">
                        <!-- Rendered by JS -->
                    </div>
                    <div style="border-top:2px solid var(--border);margin-top:16px;padding-top:16px;">
                        <div class="flex-between">
                            <strong>Tổng cộng:</strong>
                            <strong style="font-size:1.2rem;color:var(--danger);" id="summaryTotal">0 ₫</strong>
                        </div>
                        <p style="font-size:.8rem;color:var(--text-light);margin-top:4px;">
                            Thanh toán khi nhận hàng (COD)
                        </p>
                    </div>
                </div>
                <div style="margin-top:12px;">
                    <a href="cart.php" class="btn btn-outline btn-sm">← Chỉnh Sửa Giỏ</a>
                </div>
            </div>

        </div>
        <?php endif; ?>

    </div>
</section>

<script>
// Render order summary from localStorage cart
document.addEventListener('DOMContentLoaded', function() {
    var cart  = getCart();
    var total = 0;
    var html  = '';

    if (cart.length === 0) {
        html = '<p style="color:#888;">Giỏ hàng trống. <a href="products.php">Thêm sản phẩm</a></p>';
    } else {
        html = '<table style="width:100%;border-collapse:collapse;">';
        cart.forEach(function(item) {
            var sub = item.price * item.qty;
            total  += sub;
            html   += '<tr style="border-bottom:1px solid #eee;">' +
                '<td style="padding:8px 0;">' + escapeHtml(item.name) + ' × ' + item.qty + '</td>' +
                '<td style="padding:8px 0;text-align:right;">' + formatVND(sub) + '</td>' +
                '</tr>';
        });
        html += '</table>';
    }

    var summaryEl = document.getElementById('orderSummary');
    if (summaryEl) summaryEl.innerHTML = html;

    var totalEl = document.getElementById('summaryTotal');
    if (totalEl) totalEl.textContent = formatVND(total);

    var hiddenTotal = document.getElementById('cartTotalHidden');
    if (hiddenTotal) hiddenTotal.value = total;
});

// Before submitting, inject cart JSON into hidden input
function prepareSubmit() {
    var cart = getCart();
    var cartInput = document.getElementById('cartJsonInput');
    if (cartInput) cartInput.value = JSON.stringify(cart);
}
</script>

<style>
@media (max-width: 700px) {
    .section .container > div[style*="grid"] {
        display: block !important;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
