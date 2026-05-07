<?php
$base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : './';
?>
<!-- ===== FOOTER ===== -->
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <h3>⚙️ ProFactory</h3>
            <p>Chuyên cung cấp thiết bị công nghiệp và dịch vụ gia công chất lượng cao. Cam kết uy tín, chất lượng, đúng hẹn.</p>
            <div class="social-links">
                <a href="#">Facebook</a>
                <a href="#">Zalo</a>
                <a href="#">YouTube</a>
            </div>
        </div>
        <div class="footer-col">
            <h3>Liên kết </h3>
            <ul>
                <li><a href="<?php echo $base; ?>index.php">Trang Chủ</a></li>
                <li><a href="<?php echo $base; ?>pages/products.php">Sản Phẩm</a></li>
                <li><a href="<?php echo $base; ?>pages/services.php">Dịch Vụ</a></li>
                <li><a href="<?php echo $base; ?>pages/order.php">Đặt Hàng</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Thông Tin Liên Hệ</h3>
            <ul class="contact-info">
                <li>Hà Nội Việt Nam</li>
                <li>0329876126</li>
                <li>csgopr0106@gmail.com</li>
                <li> T2 - T7: 7:00 - 17:00</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> ProFactory | Thiết kế bởi Nhóm 2</p>
        </div>
    </div>
</footer>

<!-- ===== MODAL ĐẶT HÀNG (dùng cho mọi trang) ===== -->
<div class="modal-overlay" id="orderModal">
    <div class="modal-box">
        <div class="modal-header">
            <h2> Đặt Hàng / Đăng Ký Dịch Vụ</h2>
            <button class="modal-close" onclick="closeOrderModal()">✕</button>
        </div>

        <div class="order-summary">
            <div id="modalDisplayType"></div>
            <div id="modalDisplayName" style="font-weight:bold;font-size:1.05rem;margin:4px 0;"></div>
            <div class="order-summary-item" id="qtyRow">
                <span>Số lượng</span>
                <input type="number" id="qtyInput" value="1" min="1" max="999"
                       style="width:70px;padding:4px 8px;border:1px solid #ccc;border-radius:4px;text-align:center;"
                       oninput="updateModalTotal()">
            </div>
            <div class="order-summary-total">
                <span>Tổng cộng</span>
                <span id="modalDisplayTotal">Liên hệ báo giá</span>
            </div>
        </div>

        <?php
        // Tính đường dẫn đến order.php từ trang hiện tại
        $orderPagePath = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? 'order.php' : 'pages/order.php';
        ?>
        <form method="POST" action="<?php echo $orderPagePath; ?>" id="orderForm">
            <input type="hidden" name="redirect_back" value="1">
            <input type="hidden" name="order_type"  id="modalType"      value="product">
            <input type="hidden" name="item_id"     id="modalItemId"    value="0">
            <input type="hidden" name="item_name"   id="modalItemNameH" value="">
            <input type="hidden" name="item_price"  id="modalItemPrice" value="0">
            <input type="hidden" name="quantity"    id="modalQtyH"      value="1">

            <!-- CHỌN THANH TOÁN -->
            <div class="form-group">
                <label style="font-weight:bold;margin-bottom:8px;display:block;">💳 Hình Thức Thanh Toán <span style="color:red">*</span></label>
                <div class="payment-options">
                    <label class="payment-option" id="optCod" onclick="selectModalPayment('cod')">
                        <input type="radio" name="payment_method" value="cod" required>
                        <div class="pay-label">COD</div>
                        <div class="pay-desc">Thanh toán khi nhận</div>
                    </label>
                    <label class="payment-option" id="optBank" onclick="selectModalPayment('bank')">
                        <input type="radio" name="payment_method" value="bank">
                        <div class="pay-label">Chuyển Khoản</div>
                        <div class="pay-desc">Chuyển khoản ngân hàng</div>
                    </label>
                </div>
                <!-- Hiện khi chọn chuyển khoản -->
                <div class="bank-info" id="modalBankInfo">
                    <p>Ngân hàng: <strong>Vietinbank</strong></p>
                    <p>Số TK: <strong>1234 5678 90</strong></p>
                    <p>Tên TK: <strong>CONG TY PROFACTORY</strong></p>
                    <p>Nội dung CK: <strong>Tên + SĐT của bạn</strong></p>
                </div>
            </div>

            <!-- THÔNG TIN GIAO HÀNG -->
            <div class="form-group">
                <label>Họ và tên <span style="color:red">*</span></label>
                <input type="text" name="customer_name" class="form-control" placeholder="Nguyễn Văn A" required>
            </div>
            <div class="form-group">
                <label>Số điện thoại <span style="color:red">*</span></label>
                <input type="tel" name="customer_phone" class="form-control" placeholder="0912 345 678" required>
            </div>
            <div class="form-group">
                <label id="addressLabel"> Địa chỉ giao hàng <span style="color:red">*</span></label>
                <textarea name="delivery_address" class="form-control" rows="2"
                    placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố" required></textarea>
            </div>
            <div class="form-group">
                <label>Ghi chú (tuỳ chọn)</label>
                <input type="text" name="note" class="form-control" placeholder="Yêu cầu thêm nếu có...">
            </div>

            <button type="submit" name="place_order" class="btn btn-primary" style="width:100%;padding:13px;font-size:1rem;">
                 Xác Nhận Đặt Hàng
            </button>
        </form>
    </div>
</div>

<!-- Toast thông báo -->
<div class="toast" id="toast"></div>

<script src="<?php echo $base; ?>main.js"></script>
</body>
</html>
