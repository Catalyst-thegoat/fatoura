<!-- Dashboard Page -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>لوحة التحكم</h2>
    <a href="?page=invoices&action=new" class="btn btn-primary">+ فاتورة جديدة</a>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">إجمالي الفواتير</div>
            <div class="stat-value"><?= $stats['total_invoices'] ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">مسودة</div>
            <div class="stat-value text-secondary"><?= $stats['draft'] ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">المرسلة</div>
            <div class="stat-value text-info"><?= $stats['sent'] ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="text-muted small">المدفوعة</div>
            <div class="stat-value text-success"><?= $stats['paid'] ?></div>
        </div>
    </div>
</div>

<!-- Revenue Card -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-muted">إجمالي الإيرادات</h5>
                <div class="stat-value text-success"><?= format_money($stats['total_revenue']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-muted">العملاء</h5>
                <div class="stat-value"><?= count($clients) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Invoices -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">أحدث الفواتير</h5>
        <a href="?page=invoices" class="btn btn-sm btn-outline-primary">عرض الكل</a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>العميل</th>
                    <th>التاريخ</th>
                    <th>المبلغ</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($invoices, 0, 5) as $inv): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($inv['invoice_number']) ?></strong></td>
                    <td><?= htmlspecialchars($inv['client_name'] ?? 'غير محدد') ?></td>
                    <td><?= htmlspecialchars($inv['date']) ?></td>
                    <td><?= format_money($inv['total']) ?></td>
                    <td>
                        <span class="badge status-<?= $inv['status'] ?>">
                            <?= 
                                $inv['status'] === 'draft' ? 'مسودة' : 
                                ($inv['status'] === 'sent' ? 'مرسلة' : 
                                ($inv['status'] === 'paid' ? 'مدفوعة' : 'متأخرة'));
                            ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($invoices)): ?>
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">لا توجد فواتير</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
