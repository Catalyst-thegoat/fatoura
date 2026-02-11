<!-- Clients Page -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>العملاء</h2>
    <button class="btn btn-primary" onclick="showAddClientModal()">+ عميل جديد</button>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الهاتف</th>
                    <th>ICE</th>
                    <th>RC</th>
                    <th>IF</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($client['name']) ?></strong></td>
                    <td><?= htmlspecialchars($client['email'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($client['phone'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($client['ice'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($client['rc'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($client['if'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($clients)): ?>
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">لا يوجد عملاء</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Client Modal -->
<div class="modal fade" id="addClientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">عميل جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form onsubmit="return saveClient(this)">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الهاتف</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">العنوان</label>
                        <input type="text" name="address" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">ICE</label>
                            <input type="text" name="ice" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">RC</label>
                            <input type="text" name="rc" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">IF</label>
                            <input type="text" name="if" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showAddClientModal() {
    new bootstrap.Modal(document.getElementById('addClientModal')).show();
}

function saveClient(form) {
    const formData = new FormData(form);
    formData.append('action', 'save_client');
    
    fetch('', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('addClientModal')).hide();
                location.reload();
            }
        });
    return false;
}
</script>
