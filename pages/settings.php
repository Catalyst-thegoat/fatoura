<!-- Settings Page -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>الإعدادات</h2>
</div>

<form id="settingsForm" onsubmit="return saveSettings(this)">
    <!-- Company Info -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">معلومات الشركة</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">اسم الشركة</label>
                    <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars(get_setting('company_name', '')) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="company_email" class="form-control" value="<?= htmlspecialchars(get_setting('company_email', '')) ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">الهاتف</label>
                    <input type="text" name="company_phone" class="form-control" value="<?= htmlspecialchars(get_setting('company_phone', '')) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">العنوان</label>
                    <input type="text" name="company_address" class="form-control" value="<?= htmlspecialchars(get_setting('company_address', '')) ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">ICE</label>
                    <input type="text" name="company_ice" class="form-control" value="<?= htmlspecialchars(get_setting('company_ice', '')) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">RC</label>
                    <input type="text" name="company_rc" class="form-control" value="<?= htmlspecialchars(get_setting('company_rc', '')) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">IF</label>
                    <input type="text" name="company_if" class="form-control" value="<?= htmlspecialchars(get_setting('company_if', '')) ?>">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Invoice Settings -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">إعدادات الفاتورة</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">العملة الافتراضية</label>
                    <select name="currency" class="form-select">
                        <option value="MAD" <?= get_setting('currency', 'MAD') === 'MAD' ? 'selected' : '' ?>>درهم مغربي (MAD)</option>
                        <option value="EUR" <?= get_setting('currency') === 'EUR' ? 'selected' : '' ?>>يورو (EUR)</option>
                        <option value="USD" <?= get_setting('currency') === 'USD' ? 'selected' : '' ?>>دولار (USD)</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">نسبة TVA الافتراضية (%)</label>
                    <input type="number" name="default_tva" class="form-control" value="<?= htmlspecialchars(get_setting('default_tva', '20')) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">ملاحظات الفاتورة الافتراضية</label>
                <textarea name="invoice_notes" class="form-control" rows="3"><?= htmlspecialchars(get_setting('invoice_notes', '')) ?></textarea>
            </div>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary btn-lg">💾 حفظ الإعدادات</button>
</form>

<script>
function saveSettings(form) {
    const formData = new FormData(form);
    formData.append('action', 'update_settings');
    
    fetch('', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                alert('تم حفظ الإعدادات بنجاح');
            }
        });
    return false;
}
</script>
