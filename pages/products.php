<?php
$pageTitle = 'Sản Phẩm';
require_once '../includes/db.php';
require_once '../includes/header.php';

// --- Handle category filter (safe: whitelist from DB) ---
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$search   = isset($_GET['search'])   ? trim($_GET['search'])   : '';

// Fetch all distinct categories for the filter dropdown
$catResult = $conn->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL ORDER BY category");
$categories = [];
while ($row = $catResult->fetch_row()) { $categories[] = $row[0]; }

// Build query with optional filters
$sql  = "SELECT * FROM products WHERE 1=1";
$params = [];
$types  = '';

if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types   .= 's';
}
if ($search !== '') {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types   .= 'ss';
}
$sql .= " ORDER BY id";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!-- PAGE BANNER -->
<div class="page-banner">
    <h1>🛒 Sản Phẩm</h1>
    <p>Thiết bị và vật liệu công nghiệp chất lượng cao</p>
</div>

<section class="section">
    <div class="container">

        <!-- BREADCRUMB -->
        <div class="breadcrumb">
            <a href="../index.php">Trang Chủ</a>
            <span>›</span> Sản Phẩm
        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar">
            <label>Lọc theo:</label>

            <!-- Category dropdown -->
            <select id="categoryFilter" onchange="filterProducts()">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>"
                    <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat); ?>
                </option>
                <?php endforeach; ?>
            </select>

            <!-- Search box -->
            <input type="text" id="searchInput" placeholder="Tìm sản phẩm..."
                   value="<?php echo htmlspecialchars($search); ?>"
                   oninput="filterProducts()">

            <!-- Reset button -->
            <a href="products.php" class="btn btn-outline btn-sm">Xóa Lọc</a>
        </div>

        <!-- PRODUCT GRID -->
        <?php if (empty($products)): ?>
            <div class="text-center" style="padding:60px 0;color:#888;">
                <div style="font-size:3rem;margin-bottom:12px;">🔍</div>
                <h3>Không tìm thấy sản phẩm nào.</h3>
                <a href="products.php" class="btn btn-secondary mt-16">Xem Tất Cả</a>
            </div>
        <?php else: ?>
        <div class="products-grid" id="productGrid">
            <?php foreach ($products as $p): ?>
            <div class="product-card"
                 data-name="<?php echo htmlspecialchars(strtolower($p['name'])); ?>"
                 data-category="<?php echo htmlspecialchars(strtolower($p['category'])); ?>">

                <div class="product-img">
                    <img src="../images/<?php echo htmlspecialchars($p['image']); ?>"
                         alt="<?php echo htmlspecialchars($p['name']); ?>"
                         onerror="this.parentElement.innerHTML='📦'">
                </div>

                <div class="product-info">
                    <div class="product-category"><?php echo htmlspecialchars($p['category']); ?></div>
                    <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
                    <div class="product-desc">
                        <?php echo htmlspecialchars(substr($p['description'], 0, 90)) . '...'; ?>
                    </div>
                    <div class="product-price">
                        <?php echo number_format($p['price'], 0, ',', '.'); ?> ₫
                    </div>
                    <!-- Stock indicator -->
                    <?php if ($p['stock'] > 0): ?>
                        <small style="color:var(--success);">✓ Còn <?php echo $p['stock']; ?> sản phẩm</small>
                    <?php else: ?>
                        <small style="color:var(--danger);">✗ Hết hàng</small>
                    <?php endif; ?>

                    <div class="product-actions" style="margin-top:12px;">
                        <a href="product-detail.php?id=<?php echo $p['id']; ?>"
                           class="btn btn-secondary btn-sm">Chi Tiết</a>
                        <?php if ($p['stock'] > 0): ?>
                        <button class="btn btn-primary btn-sm"
                            onclick="addToCart(
                                <?php echo $p['id']; ?>,
                                '<?php echo addslashes(htmlspecialchars($p['name'])); ?>',
                                <?php echo $p['price']; ?>,
                                '<?php echo addslashes(htmlspecialchars($p['image'])); ?>',
                                1
                            )">🛒 Mua</button>
                        <?php else: ?>
                        <button class="btn btn-sm" disabled style="background:#ccc;cursor:not-allowed;">Hết hàng</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <p style="color:#888;font-size:.88rem;margin-top:16px;">
            Tìm thấy <strong><?php echo count($products); ?></strong> sản phẩm.
        </p>
        <?php endif; ?>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
