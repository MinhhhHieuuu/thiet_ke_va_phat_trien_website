<?php
$pageTitle = 'Đặt Hàng';
require_once '../includes/db.php';
require_once '../includes/header.php';

$pResult = $conn->query("SELECT id,name,price,stock FROM products ORDER BY name");
$products = $pResult ? $pResult->fetch_all(MYSQLI_ASSOC) : [];
$sResult = $conn->query("SELECT id,name,price FROM services ORDER BY name");
$services = $sResult ? $sResult->fetch_all(MYSQLI_ASSOC) : [];

$orderDone = false; $orderErr = ''; $newOrderId = 0; $payment = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $type    = $conn->real_escape_string($_POST['order_type']      ?? '');
    $iid     = (int)($_POST['item_id']                             ?? 0);
    $iname   = $conn->real_escape_string(trim($_POST['item_name']  ?? ''));
    $iprice  = (float)($_POST['item_price']                        ?? 0);
    $qty     = max(1, (int)($_POST['quantity']                     ?? 1));
    $payment = $conn->real_escape_string($_POST['payment_method']  ?? '');
    $cname   = $conn->real_escape_string(trim($_POST['customer_name']    ?? ''));
    $cphone  = $conn->real_escape_string(trim($_POST['customer_phone']   ?? ''));
    $cemail  = $conn->real_escape_string(trim($_POST['customer_email']   ?? ''));
    $address = $conn->real_escape_string(trim($_POST['delivery_address'] ?? ''));
    $note    = $conn->real_escape_string(trim($_POST['note']             ?? ''));

    if (!$type || !$iid || !$cname || !$cphone || !$address || !$payment) {
        $orderErr = 'Vui lòng điền đầy đủ tất cả thông tin bắt buộc (*)';
    } else {
        $sql = "INSERT INTO orders (order_type,item_id,item_name,quantity,price,payment_method,customer_name,customer_phone,customer_email,delivery_address,note)
                VALUES ('$type',$iid,'$iname',$qty,".($iprice*$qty).",'$payment','$cname','$cphone','$cemail','$address','$note')";
        if ($conn->query($sql)) {
            $newOrderId = $conn->insert_id;
            if (!empty($_POST['redirect_back'])) {
                $back = $_SERVER['HTTP_REFERER'] ?? '../index.php';
                $sep  = strpos($back,'?') !== false ? '&' : '?';
                header("Location: {$back}{$sep}order_ok=1&oid={$newOrderId}&pay={$payment}"); exit;
            }
            $orderDone = true;
        } else { $orderErr = 'Lỗi DB: ' . $conn->error; }
    }
}
?>

<div class="page-banner"><h1> Đặt Hàng / Đăng Ký Dịch Vụ</h1><p>Chọn sản phẩm hoặc dịch vụ, điền thông tin — chúng tôi xử lý ngay</p></div>

<section class="section"><div class="container">
<div class="breadcrumb"><a href="../index.php">Trang Chủ</a><span>›</span> Đặt Hàng</div>

<?php if ($orderDone): ?>
<div class="success-box">
  
    <h1 style="color:var(--success);">Đặt hàng thành công!</h1>
    <p>Mã đơn hàng của bạn: <strong style="font-size:1.2rem;">#<?php echo $newOrderId; ?></strong></p>
    <p style="color:#666;margin-top:8px;">Chúng tôi sẽ liên hệ xác nhận trong vòng <strong>2 tiếng</strong>.</p>
    <?php if ($payment === 'bank'): ?>
    <div class="bank-info show" style="max-width:380px;margin:20px auto;text-align:left;">
        <p style="font-weight:bold;"> Thông tin chuyển khoản:</p>
        <p>Ngân hàng: <strong>Vietcombank</strong> | Số TK: <strong>1234 5678 90</strong></p>
        <p>Tên TK: <strong>CONG TY PROFACTORY</strong> | Nội dung: <strong>DH<?php echo $newOrderId; ?></strong></p>
    </div>
    <?php endif; ?>
    <div style="margin-top:24px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="../index.php" class="btn btn-primary"> Về Trang Chủ</a>
        <a href="products.php" class="btn btn-secondary"> Xem Sản Phẩm</a>
    </div>
</div>

<?php else: ?>
<div style="max-width:620px;margin:0 auto;">
    <?php if ($orderErr): ?><div class="alert alert-danger"> <?php echo htmlspecialchars($orderErr); ?></div><?php endif; ?>
    <form method="POST" action="order.php" id="mainOrderForm">

        <div class="form-wrap mb-24">
            <h3 style="color:var(--primary-color);margin-bottom:16px;">① Bạn muốn gì?</h3>
            <input type="hidden" name="order_type" id="orderTypeInput" value="">
            <div class="payment-options">
                <label class="payment-option" id="typeBtnProduct" onclick="selectType('product')">
                   <div class="pay-label">Mua Sản Phẩm</div><div class="pay-desc">Thiết bị, vật liệu công nghiệp</div>
                </label>
                <label class="payment-option" id="typeBtnService" onclick="selectType('service')">
                    <div class="pay-label">Đặt Dịch Vụ</div><div class="pay-desc">Bảo trì, gia công, lắp đặt</div>
                </label>
            </div>
        </div>

        <div class="form-wrap mb-24" id="itemSection" style="display:none;">
            <h3 style="color:var(--primary-color);margin-bottom:16px;">② Chọn sản phẩm / dịch vụ</h3>
            <div id="productSection" style="display:none;">
                <div class="form-group">
                    <label>Tên sản phẩm <span style="color:red">*</span></label>
                    <select id="productDropdown" class="form-control" onchange="onItemChange('product')">
                        <option value="">-- Chọn sản phẩm --</option>
                        <?php foreach ($products as $p): ?>
                        <option value="<?php echo $p['id']; ?>" data-price="<?php echo $p['price']; ?>" data-name="<?php echo htmlspecialchars($p['name']); ?>">
                            <?php echo htmlspecialchars($p['name']); ?> <?php echo $p['stock']>0?'(Còn '.$p['stock'].')':'(Hết hàng)'; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" id="qtyGroup" style="display:none;">
                    <label>Số lượng</label>
                    <input type="number" name="quantity" id="qtyField" value="1" min="1" class="form-control" style="max-width:120px;" oninput="updateTotal()">
                </div>
            </div>
            <div id="serviceSection" style="display:none;">
                <div class="form-group">
                    <label>Tên dịch vụ <span style="color:red">*</span></label>
                    <select id="serviceDropdown" class="form-control" onchange="onItemChange('service')">
                        <option value="">-- Chọn dịch vụ --</option>
                        <?php foreach ($services as $s): ?>
                        <option value="<?php echo $s['id']; ?>" data-price="<?php echo $s['price']; ?>" data-name="<?php echo htmlspecialchars($s['name']); ?>">
                            <?php echo htmlspecialchars($s['name']); ?><?php echo $s['price']>0?' — Từ '.number_format($s['price'],0,',','.').' ₫':''; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div id="priceBox" style="display:none;background:#f0f6ff;border-radius:8px;padding:12px 16px;margin-top:8px;">
                <div style="display:flex;justify-content:space-between;font-weight:bold;color:var(--primary-color);">
                    <span>Tổng cộng:</span><span id="totalDisplay"></span>
                </div>
            </div>
            <input type="hidden" name="item_id"    id="itemIdInput">
            <input type="hidden" name="item_name"  id="itemNameInput">
            <input type="hidden" name="item_price" id="itemPriceInput" value="0">
        </div>

        <div class="form-wrap" id="checkoutSection" style="display:none;">
            <h3 style="color:var(--primary-color);margin-bottom:16px;">③ Thanh toán & Giao hàng</h3>
            <div class="form-group">
                <label style="font-weight:bold;">💳 Hình thức thanh toán <span style="color:red">*</span></label>
                <div class="payment-options" style="margin-top:8px;">
                    <label class="payment-option" id="payCod"  onclick="selectPayment('cod')">
                        <input type="radio" name="payment_method" value="cod" required>
                        <div class="pay-label">COD</div><div class="pay-desc">Trả khi nhận hàng</div>
                    </label>
                    <label class="payment-option" id="payBank" onclick="selectPayment('bank')">
                        <input type="radio" name="payment_method" value="bank">
                       <div class="pay-label">Chuyển Khoản</div><div class="pay-desc">Chuyển khoản ngân hàng</div>
                    </label>
                </div>
                <div class="bank-info" id="bankInfoBox">
                    <p>Ngân hàng: <strong>Vietcombank</strong> | Số TK: <strong>1234 5678 90</strong></p>
                    <p>Tên TK: <strong>CONG TY PROFACTORY</strong> | Nội dung: <strong>Tên + SĐT</strong></p>
                </div>
            </div>
            <div class="form-group"><label>Họ và tên <span style="color:red">*</span></label><input type="text" name="customer_name" class="form-control" placeholder="Nguyễn Văn A" required></div>
            <div class="form-group"><label>Số điện thoại <span style="color:red">*</span></label><input type="tel" name="customer_phone" class="form-control" placeholder="0912 345 678" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="customer_email" class="form-control" placeholder="email@example.com"></div>
            <div class="form-group">
                <label id="addrLabel">Địa chỉ giao hàng <span style="color:red">*</span></label>
                <textarea name="delivery_address" class="form-control" rows="2" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố" required></textarea>
            </div>
            <div class="form-group"><label>Ghi chú thêm</label><input type="text" name="note" class="form-control" placeholder="Yêu cầu đặc biệt (nếu có)"></div>
            <button type="submit" name="place_order" class="btn btn-primary" style="width:100%;padding:14px;font-size:1.05rem;"> Xác Nhận Đặt Hàng</button>
        </div>
    </form>
</div>
<?php endif; ?>

</div></section>
<script src="order.js"></script>
<?php require_once '../includes/footer.php'; ?>
