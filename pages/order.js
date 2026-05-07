function selectType(type) {
    document.getElementById('typeBtnProduct').classList.toggle('selected', type === 'product');
    document.getElementById('typeBtnService').classList.toggle('selected', type === 'service');
    document.getElementById('orderTypeInput').value = type;
    document.getElementById('itemSection').style.display = 'block';
    document.getElementById('productSection').style.display = type === 'product' ? 'block' : 'none';
    document.getElementById('serviceSection').style.display = type === 'service' ? 'block' : 'none';
    document.getElementById('productDropdown').value = '';
    document.getElementById('serviceDropdown').value = '';
    document.getElementById('priceBox').style.display = 'none';
    document.getElementById('checkoutSection').style.display = 'none';
    document.getElementById('qtyGroup').style.display = 'none';
    document.getElementById('addrLabel').innerHTML =
        (type === 'product' ? '🏠 Địa chỉ giao hàng' : '📍 Địa chỉ thực hiện dịch vụ') + ' <span style="color:red">*</span>';
}

function onItemChange(type) {
    var sel = document.getElementById(type === 'product' ? 'productDropdown' : 'serviceDropdown');
    if (!sel.value) {
        document.getElementById('priceBox').style.display = 'none';
        document.getElementById('checkoutSection').style.display = 'none';
        return;
    }
    var opt = sel.options[sel.selectedIndex];
    document.getElementById('itemIdInput').value    = sel.value;
    document.getElementById('itemNameInput').value  = opt.dataset.name || opt.text;
    document.getElementById('itemPriceInput').value = parseFloat(opt.dataset.price) || 0;
    document.getElementById('qtyGroup').style.display = type === 'product' ? 'block' : 'none';
    if (type === 'product') document.getElementById('qtyField').value = 1;
    updateTotal();
    document.getElementById('checkoutSection').style.display = 'block';
    document.getElementById('checkoutSection').scrollIntoView({ behavior:'smooth', block:'start' });
}

function updateTotal() {
    var price = parseFloat(document.getElementById('itemPriceInput').value) || 0;
    var qty   = parseInt((document.getElementById('qtyField') || {value:'1'}).value) || 1;
    document.getElementById('priceBox').style.display = 'block';
    document.getElementById('totalDisplay').textContent =
        price > 0 ? (price * qty).toLocaleString('vi-VN') + ' ₫' : 'Liên hệ báo giá';
}

function selectPayment(method) {
    document.getElementById('payCod').classList.toggle('selected',  method === 'cod');
    document.getElementById('payBank').classList.toggle('selected', method === 'bank');
    document.getElementById('payCod').querySelector('input').checked  = method === 'cod';
    document.getElementById('payBank').querySelector('input').checked = method === 'bank';
    document.getElementById('bankInfoBox').classList.toggle('show', method === 'bank');
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('mainOrderForm').addEventListener('submit', function(e) {
        var type = document.getElementById('orderTypeInput').value;
        if (!type) { e.preventDefault(); alert('Vui lòng chọn loại đơn hàng.'); return; }
        if (!document.getElementById('itemIdInput').value) {
            e.preventDefault();
            alert('Vui lòng chọn ' + (type === 'product' ? 'sản phẩm' : 'dịch vụ') + '.');
            return;
        }
        if (type === 'service') {
            var qf = document.getElementById('qtyField');
            if (!qf) {
                var inp = document.createElement('input');
                inp.type = 'hidden'; inp.name = 'quantity'; inp.value = '1';
                this.appendChild(inp);
            }
        }
    });
});
