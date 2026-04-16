/**
 * cart.js — Shopping cart logic using localStorage
 * This file is loaded on every page (via header.php)
 */

// ---- Helpers ----

/** Get the full cart array from localStorage */
function getCart() {
    var raw = localStorage.getItem('pf_cart');
    return raw ? JSON.parse(raw) : [];
}

/** Save the cart array back to localStorage */
function saveCart(cart) {
    localStorage.setItem('pf_cart', JSON.stringify(cart));
}

/** Count total items (sum of quantities) */
function cartCount() {
    return getCart().reduce(function(sum, item) { return sum + item.qty; }, 0);
}

/** Update the badge number shown in the nav */
function updateCartBadge() {
    var badge = document.getElementById('cartBadge');
    if (!badge) return;
    var count = cartCount();
    badge.textContent = count;
    badge.classList.toggle('hidden', count === 0);
}

// ---- Cart Operations ----

/**
 * Add a product to cart (or increase qty if already there)
 * @param {number} id       - product id
 * @param {string} name     - product name
 * @param {number} price    - unit price (number)
 * @param {string} image    - image filename
 * @param {number} qty      - quantity to add (default 1)
 */
function addToCart(id, name, price, image, qty) {
    qty = qty || 1;
    var cart = getCart();
    var existing = cart.find(function(i) { return i.id == id; });

    if (existing) {
        existing.qty += qty;
    } else {
        cart.push({ id: id, name: name, price: price, image: image, qty: qty });
    }

    saveCart(cart);
    updateCartBadge();

    // Show a small toast notification
    showToast(name + ' đã thêm vào giỏ hàng!');
}

/**
 * Remove an item completely from cart
 * @param {number} id
 */
function removeFromCart(id) {
    var cart = getCart().filter(function(i) { return i.id != id; });
    saveCart(cart);
    updateCartBadge();
    renderCart();  // re-render if we are on cart page
}

/**
 * Update qty of a specific item
 * @param {number} id
 * @param {number} newQty
 */
function updateQty(id, newQty) {
    newQty = parseInt(newQty, 10);
    if (isNaN(newQty) || newQty < 1) { newQty = 1; }

    var cart = getCart();
    var item = cart.find(function(i) { return i.id == id; });
    if (item) item.qty = newQty;
    saveCart(cart);
    updateCartBadge();
    renderCart();
}

/** Clear the entire cart */
function clearCart() {
    localStorage.removeItem('pf_cart');
    updateCartBadge();
}

// ---- Cart Page Renderer ----

/** Format number as Vietnamese currency */
function formatVND(amount) {
    return new Intl.NumberFormat('vi-VN').format(amount) + ' ₫';
}

/** Render the cart table on the cart.php page */
function renderCart() {
    var container = document.getElementById('cartContainer');
    if (!container) return;   // not on cart page

    var cart = getCart();

    if (cart.length === 0) {
        container.innerHTML = '<div class="cart-empty">' +
            '<div class="icon">🛒</div>' +
            '<h3>Giỏ hàng trống</h3>' +
            '<p>Hãy thêm sản phẩm vào giỏ hàng của bạn.</p>' +
            '<a href="../pages/products.php" class="btn btn-primary mt-16">Xem Sản Phẩm</a>' +
            '</div>';
        document.getElementById('cartSummary').style.display = 'none';
        return;
    }

    document.getElementById('cartSummary').style.display = '';

    var total = 0;
    var rows = cart.map(function(item) {
        var subtotal = item.price * item.qty;
        total += subtotal;
        return '<tr>' +
            '<td><img src="../images/' + escapeHtml(item.image) + '" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:4px;" onerror="this.style.display=\'none\'">' +
            ' <strong>' + escapeHtml(item.name) + '</strong></td>' +
            '<td>' + formatVND(item.price) + '</td>' +
            '<td><input class="qty-input" type="number" value="' + item.qty + '" min="1" onchange="updateQty(' + item.id + ', this.value)"></td>' +
            '<td>' + formatVND(subtotal) + '</td>' +
            '<td><button class="btn btn-danger btn-sm" onclick="removeFromCart(' + item.id + ')">Xóa</button></td>' +
            '</tr>';
    });

    container.innerHTML = '<table class="cart-table">' +
        '<thead><tr>' +
        '<th>Sản Phẩm</th><th>Đơn Giá</th><th>Số Lượng</th><th>Thành Tiền</th><th></th>' +
        '</tr></thead>' +
        '<tbody>' + rows.join('') + '</tbody>' +
        '</table>';

    // Update totals
    document.getElementById('cartTotal').textContent = formatVND(total);
    document.getElementById('cartTotalHidden').value = total;
}

// ---- Toast Notification ----
function showToast(msg) {
    // Remove existing toast
    var old = document.getElementById('pf-toast');
    if (old) old.remove();

    var toast = document.createElement('div');
    toast.id = 'pf-toast';
    toast.textContent = msg;
    toast.style.cssText = 'position:fixed;bottom:24px;right:24px;background:#1a3a5c;color:#fff;' +
        'padding:12px 22px;border-radius:8px;z-index:9999;font-size:.9rem;' +
        'box-shadow:0 4px 14px rgba(0,0,0,.25);opacity:0;transition:opacity .3s;';
    document.body.appendChild(toast);

    setTimeout(function() { toast.style.opacity = '1'; }, 10);
    setTimeout(function() { toast.style.opacity = '0'; }, 2500);
    setTimeout(function() { toast.remove(); }, 2900);
}

// XSS-safe HTML escaping
function escapeHtml(str) {
    return String(str)
        .replace(/&/g,  '&amp;')
        .replace(/</g,  '&lt;')
        .replace(/>/g,  '&gt;')
        .replace(/"/g,  '&quot;');
}
