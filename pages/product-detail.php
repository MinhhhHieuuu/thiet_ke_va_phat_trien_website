<?php
$pageTitle = 'Chi Tiết Sản Phẩm';
require_once '../includes/db.php';

// Get and validate product ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: products.php');
    exit;
}

// Fetch the product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: products.php');
    exit;
}

$pageTitle = htmlspecialchars($product['name']);
require_once '../includes/header.php';
?>

<!-- PAGE BANNER -->
<div class="page-banner">
    <h1>Chi Tiết Sản Phẩm</h1>
    <p><?php echo htmlspecialchars($product['name']); ?></p>
</div>

<section class="section">
    <div class="container">

        <!-- BREADCRUMB -->
        <div class="breadcrumb">
            <a href="../index.php">Trang Chủ</a>
            <span>›</span>
            <a href="products.php">Sản Phẩm</a>
            <span>›</span>
            <?php echo htmlspecialchars($product['name']); ?>
        </div>

        <!-- PRODUCT DETAIL CARD -->
        <div class="product-detail">

            <!-- Left: Image -->
            <div class="detail-img">
                <img src="../images/<?php echo htmlspecialchars($product['image']); ?>"
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     onerror="this.parentElement.innerHTML='📦'">
            </div>

            <!-- Right: Info -->
            <div class="detail-info">
                <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>

                <div class="price">
                    <?php echo number_format($product['price'], 0, ',', '.'); ?> ₫
                </div>

                <p class="desc"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

                <?php if ($product['stock'] > 0): ?>
                    <p class="stock">✓ Còn hàng: <?php echo $product['stock']; ?> sản phẩm</p>
                <?php else: ?>
                    <p style="color:var(--danger);font-weight:600;">✗ Hết hàng</p>
                <?php endif; ?>

                <?php if ($product['stock'] > 0): ?>
                <!-- Quantity selector -->
                <div class="detail-qty">
                    <label for="qty">Số lượng:</label>
                    <input type="number" id="qty" value="1" min="1"
                           max="<?php echo $product['stock']; ?>">
                </div>

                <!-- Add to cart button -->
                <button class="btn btn-primary"
                    onclick="handleAddToCart()"
                    style="font-size:1rem;padding:13px 32px;">
                    🛒 Thêm Vào Giỏ Hàng
                </button>
                <?php endif; ?>

                <div style="margin-top:14px;">
                    <a href="products.php" class="btn btn-outline btn-sm">← Quay Lại</a>
                </div>

                <!-- Product meta table -->
                <table style="margin-top:24px;border-collapse:collapse;width:100%;font-size:.9rem;">
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:8px 0;color:var(--text-light);width:40%;">Danh mục</td>
                        <td style="padding:8px 0;font-weight:600;"><?php echo htmlspecialchars($product['category']); ?></td>
                    </tr>
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:8px 0;color:var(--text-light);">Tồn kho</td>
                        <td style="padding:8px 0;font-weight:600;"><?php echo $product['stock']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;color:var(--text-light);">Ngày thêm</td>
                        <td style="padding:8px 0;font-weight:600;">
                            <?php echo date('d/m/Y', strtotime($product['created_at'])); ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</section>

<script>
// Read product data from PHP
var product = {
    id:    <?php echo $product['id']; ?>,
    name:  '<?php echo addslashes(htmlspecialchars($product['name'])); ?>',
    price: <?php echo $product['price']; ?>,
    image: '<?php echo addslashes(htmlspecialchars($product['image'])); ?>'
};

function handleAddToCart() {
    var qty = parseInt(document.getElementById('qty').value, 10) || 1;
    if (qty < 1) qty = 1;
    addToCart(product.id, product.name, product.price, product.image, qty);
}
</script>

<?php require_once '../includes/footer.php'; ?>
