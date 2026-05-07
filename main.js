
var currentPrice = 0;

function openOrderModal(type, id, name, price) {
    currentPrice = price;

    document.getElementById('modalType').value      = type;
    document.getElementById('modalItemId').value    = id;
    document.getElementById('modalItemNameH').value = name;
    document.getElementById('modalItemPrice').value = price;

  
    document.getElementById('modalDisplayType').textContent =
        type === 'product' ? ' Sản phẩm' : ' Dịch vụ';
    document.getElementById('modalDisplayName').textContent = name;


    document.getElementById('qtyInput').value = 1;
    document.getElementById('modalQtyH').value = 1;
    document.getElementById('qtyRow').style.display = (type === 'product') ? 'flex' : 'none';


    updateModalTotal();


    document.getElementById('addressLabel').innerHTML =
        (type === 'product' ? ' Địa chỉ giao hàng' : ' Địa chỉ thực hiện dịch vụ') +
        ' <span style="color:red">*</span>';

    // Reset payment selection
    document.getElementById('optCod').classList.remove('selected');
    document.getElementById('optBank').classList.remove('selected');
    document.getElementById('modalBankInfo').classList.remove('show');

    // Reset form fields
    document.getElementById('orderForm').reset();
    // Re-set hidden fields after reset
    document.getElementById('modalType').value      = type;
    document.getElementById('modalItemId').value    = id;
    document.getElementById('modalItemNameH').value = name;
    document.getElementById('modalItemPrice').value = price;
    document.getElementById('modalQtyH').value      = 1;

    // Mở modal
    document.getElementById('orderModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.remove('open');
    document.body.style.overflow = '';
}

function selectModalPayment(method) {
    document.getElementById('optCod').classList.remove('selected');
    document.getElementById('optBank').classList.remove('selected');
    document.getElementById('optCod').querySelector('input').checked  = (method === 'cod');
    document.getElementById('optBank').querySelector('input').checked = (method === 'bank');
    document.getElementById('opt' + method.charAt(0).toUpperCase() + method.slice(1)).classList.add('selected');

    var bankInfo = document.getElementById('modalBankInfo');
    if (method === 'bank') {
        bankInfo.classList.add('show');
    } else {
        bankInfo.classList.remove('show');
    }
}

function updateModalTotal() {
    var qty = parseInt(document.getElementById('qtyInput').value) || 1;
    document.getElementById('modalQtyH').value = qty;
    if (currentPrice > 0) {
        document.getElementById('modalDisplayTotal').textContent =
            (currentPrice * qty).toLocaleString('vi-VN') + ' ₫';
    } else {
        document.getElementById('modalDisplayTotal').textContent = 'Liên hệ báo giá';
    }
}

// Đóng modal khi bấm ra ngoài
document.addEventListener('DOMContentLoaded', function() {
    var overlay = document.getElementById('orderModal');
    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) closeOrderModal();
        });
    }

    // ===== TOAST THÔNG BÁO =====
    var params = new URLSearchParams(window.location.search);

    if (params.get('order_ok')) {
        var oid = params.get('oid') || '';
        var pay = params.get('pay') || '';
        var payText = pay === 'bank' ? ' — Vui lòng chuyển khoản để xác nhận.' : '';
        showToast('🎉 Đặt hàng thành công! Mã đơn: #' + oid + payText, 'success', 6000);
        // Xóa params khỏi URL
        history.replaceState({}, '', window.location.pathname);
    }

    if (params.get('review_ok')) {
        showToast(' Cảm ơn bạn đã gửi đánh giá!', 'success', 4000);
        history.replaceState({}, '', window.location.pathname);
    }

    if (params.get('order_err')) {
        showToast(' Có lỗi khi đặt hàng. Vui lòng thử lại.', 'error', 4000);
        history.replaceState({}, '', window.location.pathname);
    }

    if (params.get('review_err')) {
        showToast(' Gửi đánh giá thất bại. Vui lòng thử lại.', 'error', 4000);
        history.replaceState({}, '', window.location.pathname);
    }
});

function showToast(msg, type, duration) {
    var t = document.getElementById('toast');
    if (!t) return;
    t.textContent = msg;
    t.className   = 'toast' + (type === 'error' ? ' error' : '');
    setTimeout(function() { t.classList.add('show'); }, 50);
    setTimeout(function() {
        t.classList.remove('show');
    }, duration || 4000);
}

// ===== SLIDESHOW DỊCH VỤ =====
(function() {
    var track = document.getElementById('slidesTrack');
    if (!track) return;
    var total = track.children.length;
    var cur = 0;
    var dots = document.querySelectorAll('.slide-dot');
    var timer;
    function goTo(n) {
        cur = (n + total) % total;
        track.style.transform = 'translateX(-' + cur * 100 + '%)';
        dots.forEach(function(d, i) { d.classList.toggle('active', i === cur); });
    }
    function reset() { clearInterval(timer); timer = setInterval(function() { goTo(cur + 1); }, 4500); }
    window.slideNext = function() { goTo(cur + 1); reset(); };
    window.slidePrev = function() { goTo(cur - 1); reset(); };
    window.slideDot  = function(n) { goTo(n); reset(); };
    goTo(0); reset();
})();

// ===== LỌC SẢN PHẨM CLIENT-SIDE =====
function filterProducts() {
    var cat    = (document.getElementById('categoryFilter')  || {}).value || '';
    var search = ((document.getElementById('searchInput')    || {}).value || '').toLowerCase();
    var cards  = document.querySelectorAll('#productGrid .product-card');
    cards.forEach(function(card) {
        var matchCat    = !cat    || card.dataset.category === cat.toLowerCase();
        var matchSearch = !search || card.dataset.name.includes(search);
        card.style.display = (matchCat && matchSearch) ? '' : 'none';
    });
}
