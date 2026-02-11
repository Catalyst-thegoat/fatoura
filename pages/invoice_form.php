<!-- Invoice Form Page -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>فاتورة جديدة</h2>
    <a href="?page=invoices" class="btn btn-secondary">رجوع</a>
</div>

<form id="invoiceForm" onsubmit="return saveInvoice(this)">
    <div class="row">
        <!-- Client Info -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">معلومات العميل</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">العميل</label>
                        <select name="client_id" class="form-select" required>
                            <option value="">اختر العميل...</option>
                            <?php foreach ($clients as $client): ?>
                            <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['name']) ?></option>
                            <?php endforeach; ?>
                            <option value="new">+ عميل جديد</option>
                        </select>
                    </div>
                    
                    <div id="newClientFields" style="display:none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الاسم</label>
                                <input type="text" name="client_name" class="form-control" placeholder="اسم العميل">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">البريد الإلكتروني</label>
                                <input type="email" name="client_email" class="form-control" placeholder="email@example.com">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الهاتف</label>
                                <input type="text" name="client_phone" class="form-control" placeholder="+212 6XX XXX XXX">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">العنوان</label>
                                <input type="text" name="client_address" class="form-control" placeholder="العنوان">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">ICE</label>
                                <input type="text" name="client_ice" class="form-control" placeholder="ICE">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">RC</label>
                                <input type="text" name="client_rc" class="form-control" placeholder="RC">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">IF</label>
                                <input type="text" name="client_if" class="form-control" placeholder="IF">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Invoice Details -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">تفاصيل الفاتورة</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تاريخ الاستحقاق</label>
                        <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select">
                            <option value="draft">مسودة</option>
                            <option value="sent">مرسلة</option>
                            <option value="paid">مدفوعة</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Items -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">المنتجات / الخدمات</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addItem()">+ إضافة منتج</button>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0" id="itemsTable">
                <thead>
                    <tr>
                        <th style="width: 50%">الوصف</th>
                        <th style="width: 15%">الكمية</th>
                        <th style="width: 20%">سعر الوحدة</th>
                        <th style="width: 15%">المجموع</th>
                        <th style="width: 50px"></th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    <tr class="item-row">
                        <td>
                            <input type="text" name="item_desc[]" class="form-control" placeholder="وصف المنتج أو الخدمة" required>
                        </td>
                        <td>
                            <input type="number" name="item_qty[]" class="form-control text-center" value="1" min="0" step="0.01" onchange="calcRow(this)">
                        </td>
                        <td>
                            <input type="number" name="item_price[]" class="form-control text-center" value="0" min="0" step="0.01" onchange="calcRow(this)">
                        </td>
                        <td class="text-center">
                            <span class="item-total">0.00</span> د.إ
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(this)">✕</button>
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>المجموع الفرعي</strong></td>
                        <td class="text-center"><strong id="subtotal">0.00</strong> د.إ</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end">
                            <div class="d-flex justify-content-end align-items-center gap-2">
                                <span>TVA %</span>
                                <input type="number" name="tva_rate" id="tvaRate" class="form-control text-center" style="width: 80px" value="20" min="0" max="100" onchange="calcTotals()">
                            </div>
                        </td>
                        <td class="text-center" id="tvaAmount">0.00 د.إ</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end"><strong>المجموع الكلي</strong></td>
                        <td class="text-center"><strong id="total">0.00</strong> د.إ</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    
    <!-- Notes -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">ملاحظات</h5>
        </div>
        <div class="card-body">
            <textarea name="notes" class="form-control" rows="3" placeholder="ملاحظات إضافية..."></textarea>
        </div>
    </div>
    
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-lg">💾 حفظ الفاتورة</button>
        <a href="?page=invoices" class="btn btn-secondary btn-lg">إلغاء</a>
    </div>
    
    <input type="hidden" name="items" id="itemsJson">
</form>

<script>
document.querySelector('select[name="client_id"]').addEventListener('change', function() {
    document.getElementById('newClientFields').style.display = this.value === 'new' ? 'block' : 'none';
});

function addItem() {
    const tbody = document.getElementById('itemsBody');
    const row = document.createElement('tr');
    row.className = 'item-row';
    row.innerHTML = `
        <td><input type="text" name="item_desc[]" class="form-control" placeholder="وصف المنتج أو الخدمة" required></td>
        <td><input type="number" name="item_qty[]" class="form-control text-center" value="1" min="0" step="0.01" onchange="calcRow(this)"></td>
        <td><input type="number" name="item_price[]" class="form-control text-center" value="0" min="0" step="0.01" onchange="calcRow(this)"></td>
        <td class="text-center"><span class="item-total">0.00</span> د.إ</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(this)">✕</button></td>
    `;
    tbody.appendChild(row);
}

function removeRow(btn) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) {
        btn.closest('tr').remove();
        calcTotals();
    }
}

function calcRow(input) {
    const row = input.closest('tr');
    const qty = parseFloat(row.querySelector('[name="item_qty[]"]').value) || 0;
    const price = parseFloat(row.querySelector('[name="item_price[]"]').value) || 0;
    const total = qty * price;
    row.querySelector('.item-total').textContent = total.toFixed(2);
    calcTotals();
}

function calcTotals() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty = parseFloat(row.querySelector('[name="item_qty[]"]').value) || 0;
        const price = parseFloat(row.querySelector('[name="item_price[]"]').value) || 0;
        subtotal += qty * price;
    });
    
    const tvaRate = parseFloat(document.getElementById('tvaRate').value) || 0;
    const tvaAmount = subtotal * (tvaRate / 100);
    const total = subtotal + tvaAmount;
    
    document.getElementById('subtotal').textContent = subtotal.toFixed(2);
    document.getElementById('tvaAmount').textContent = tvaAmount.toFixed(2) + ' د.إ';
    document.getElementById('total').textContent = total.toFixed(2);
}

function saveInvoice(form) {
    // Collect items
    const items = [];
    document.querySelectorAll('.item-row').forEach(row => {
        items.push({
            description: row.querySelector('[name="item_desc[]"]').value,
            quantity: parseFloat(row.querySelector('[name="item_qty[]"]').value) || 0,
            unit_price: parseFloat(row.querySelector('[name="item_price[]"]').value) || 0
        });
    });
    
    document.getElementById('itemsJson').value = JSON.stringify(items);
    
    // Handle new client
    const clientSelect = form.querySelector('select[name="client_id"]');
    if (clientSelect.value === 'new') {
        const clientData = new FormData();
        clientData.append('action', 'save_client');
        clientData.append('name', form.querySelector('[name="client_name"]').value);
        clientData.append('email', form.querySelector('[name="client_email"]').value);
        clientData.append('phone', form.querySelector('[name="client_phone"]').value);
        clientData.append('address', form.querySelector('[name="client_address"]').value);
        clientData.append('ice', form.querySelector('[name="client_ice"]').value);
        clientData.append('rc', form.querySelector('[name="client_rc"]').value);
        clientData.append('if', form.querySelector('[name="client_if"]').value);
        
        fetch('', { method: 'POST', body: clientData })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const invoiceData = new FormData(form);
                    invoiceData.set('client_id', data.id);
                    invoiceData.append('action', 'save_invoice');
                    
                    fetch('', { method: 'POST', body: invoiceData })
                        .then(r => r.json())
                        .then(invData => {
                            if (invData.success) {
                                alert('تم حفظ الفاتورة: ' + invData.invoice_number);
                                location.href = '?page=invoices';
                            }
                        });
                }
            });
        return false;
    }
    
    form.submit();
    return false;
}

// Initialize
calcTotals();
</script>
