<?php
$pageTitle = 'Giỏ Hàng';
require_once '../includes/header.php';
?>

<!-- PAGE BANNER -->
<div class="page-banner">
    <h1>🛒 Giỏ Hàng</h1>
    <p>Kiểm tra và xác nhận đơn hàng của bạn</p>
</div>

<section class="section">
    <div class="container">

        <div class="breadcrumb">
            <a href="../index.php">Trang Chủ</a>
            <span>›</span> Giỏ Hàng
        </div>

        <!-- Cart items are rendered by JS into this div -->
        <div id="cartContainer">
            <!-- Rendered by renderCart() in cart.js -->
        </div>

        <!-- Summary + checkout button (hidden when cart empty) -->
        <div class="cart-summary" id="cartSummary" style="display:none;">
            <div class="flex-between">
                <div>
                    <p style="color:var(--text-light);margin-bottom:6px;">Tổng thanh toán:</p>
                    <div class="cart-total" id="cartTotal">0 ₫</div>
                    <p style="font-size:.82rem;color:var(--text-light);margin-top:4px;">
                        (Chưa bao gồm phí vận chuyển)
                    </p>
                </div>
                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    <button class="btn btn-danger btn-sm" onclick="confirmClearCart()">
                        🗑️ Xóa Tất Cả
                    </button>
                    <a href="checkout.php" class="btn btn-primary">
                        Thanh Toán →
                    </a>
                </div>
            </div>
        </div>

        <!-- Continue shopping -->
        <div class="text-center mt-16">
            <a href="products.php" class="btn btn-outline btn-sm">← Tiếp Tục Mua Sắm</a>
        </div>

    </div>
</section>

<script>
// Render cart table on page load
document.addEventListener('DOMContentLoaded', function() {
    renderCart();
});

function confirmClearCart() {
    if (confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')) {
        clearCart();
        renderCart();
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
