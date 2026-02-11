<!-- Invoices Page -->
<?php
$action = $_GET['action'] ?? 'list';
?>

<?php if ($action === 'new'): ?>
<?php include 'invoice_form.php'; ?>

<?php elseif ($action === 'view'): ?>
<?php
$invoice_id = $_GET['id'] ?? 0;
$invoice = $pdo->prepare("SELECT * FROM invoices WHERE id = ?");
$invoice->execute([$invoice_id]);
$invoice = $invoice->fetch(PDO::FETCH_ASSOC);

$client = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$client->execute([$invoice['client_id'] ?? 0]);
$client = $client->fetch(PDO::FETCH_ASSOC);

$items = $pdo->prepare("SELECT * FROM invoice_items WHERE invoice_id = ?");
$items->execute([$invoice_id]);
$items = $items->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>الفاتورة: <?= htmlspecialchars($invoice['invoice_number']) ?></h2>
    <div>
        <button class="btn btn-primary" onclick="window.print()">🖨️ طباعة</button>
        <a href="?page=invoices" class="btn btn-secondary">رجوع</a>
    </div>
</div>

<div class="card">
    <div class="card-body" id="printable">
        <!-- Invoice Header -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h4 class="text-primary">فاتورة / Invoice</h4>
            </div>
            <div class="col-md-6 text-end">
                <h5><?= htmlspecialchars(get_setting('company_name', 'اسم الشركة')) ?></h5>
                <p class="text-muted mb-1"><?= htmlspecialchars(get_setting('company_address', '')) ?></p>
                <p class="text-muted mb-1"><?= htmlspecialchars(get_setting('company_phone', '')) ?></p>
                <?php if ($ice = get_setting('company_ice')): ?>
                <p class="text-muted mb-0">ICE: <?= htmlspecialchars($ice) ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Client Info -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h6>العميل / Client:</h6>
                <p class="mb-1"><strong><?= htmlspecialchars($client['name'] ?? 'غير محدد') ?></strong></p>
                <?php if ($client): ?>
                <?php if ($client['address']): ?><p class="mb-0"><?= htmlspecialchars($client['address']) ?></p><?php endif; ?>
                <?php if ($client['ice']): ?><p class="mb-0">ICE: <?= htmlspecialchars($client['ice']) ?></p><?php endif; ?>
                <?php if ($client['rc']): ?><p class="mb-0">RC: <?= htmlspecialchars($client['rc']) ?></p><?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="col-md-6 text-end">
                <p class="mb-1">التاريخ: <strong><?= htmlspecialchars($invoice['date']) ?></strong></p>
                <p class="mb-1">تاريخ الاستحقاق: <strong><?= htmlspecialchars($invoice['due_date']) ?></strong></p>
                <p>الحالة: <span class="badge status-<?= $invoice['status'] ?>"><?= $invoice['status'] ?></span></p>
            </div>
        </div>
        
        <!-- Items Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>الوصف / Description</th>
                    <th class="text-center">الكمية</th>
                    <th class="text-center">سعر الوحدة</th>
                    <th class="text-center">المجموع</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['description']) ?></td>
                    <td class="text-center"><?= $item['quantity'] ?></td>
                    <td class="text-center"><?= format_money($item['unit_price']) ?></td>
                    <td class="text-center"><?= format_money($item['total']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>المجموع الفرعي / Subtotal</strong></td>
                    <td class="text-center"><?= format_money($invoice['subtotal']) ?></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">TVA <?= $invoice['tva_rate'] ?>%</td>
                    <td class="text-center"><?= format_money($invoice['tva_amount']) ?></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end"><strong>المجموع الكلي / Total</strong></td>
                    <td class="text-center"><strong><?= format_money($invoice['total']) ?></strong></td>
                </tr>
            </tfoot>
        </table>
        
        <?php if ($invoice['notes']): ?>
        <div class="mt-4">
            <h6>ملاحظات:</h6>
            <p><?= htmlspecialchars($invoice['notes']) ?></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php else: ?>
<!-- Invoices List -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>الفواتير</h2>
    <a href="?page=invoices&action=new" class="btn btn-primary">+ فاتورة جديدة</a>
</div>

<!-- Filter -->
<div class="mb-4">
    <a href="?page=invoices" class="btn <?= ($_GET['filter'] ?? 'all') === 'all' ? 'btn-primary' : 'btn-outline-primary' ?>">الكل</a>
    <a href="?page=invoices&filter=draft" class="btn <?= ($_GET['filter'] ?? '') === 'draft' ? 'btn-primary' : 'btn-outline-primary' ?>">مسودة</a>
    <a href="?page=invoices&filter=sent" class="btn <?= ($_GET['filter'] ?? '') === 'sent' ? 'btn-primary' : 'btn-outline-primary' ?>">مرسلة</a>
    <a href="?page=invoices&filter=paid" class="btn <?= ($_GET['filter'] ?? '') === 'paid' ? 'btn-primary' : 'btn-outline-primary' ?>">مدفوعة</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>العميل</th>
                    <th>التاريخ</th>
                    <th>تاريخ الاستحقاق</th>
                    <th>المبلغ</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoices as $inv): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($inv['invoice_number']) ?></strong></td>
                    <td><?= htmlspecialchars($inv['client_name'] ?? 'غير محدد') ?></td>
                    <td><?= htmlspecialchars($inv['date']) ?></td>
                    <td><?= htmlspecialchars($inv['due_date']) ?></td>
                    <td><strong><?= format_money($inv['total']) ?></strong></td>
                    <td>
                        <span class="badge status-<?= $inv['status'] ?>">
                            <?= 
                                $inv['status'] === 'draft' ? 'مسودة' : 
                                ($inv['status'] === 'sent' ? 'مرسلة' : 
                                ($inv['status'] === 'paid' ? 'مدفوعة' : 'متأخرة'));
                            ?>
                        </span>
                    </td>
                    <td>
                        <a href="?page=invoices&action=view&id=<?= $inv['id'] ?>" class="btn btn-sm btn-outline-primary">عرض</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($invoices)): ?>
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">لا توجد فواتير</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
