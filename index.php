<?php
/**
 * Fatoura - Moroccan Invoicing System
 * Simple PHP invoicing for Moroccan businesses
 */

session_start();

// Database configuration
$db_file = __DIR__ . '/data/fatoura.db';

// Create data directory if not exists
if (!is_dir(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0755, true);
}

// Initialize SQLite database
try {
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            key TEXT PRIMARY KEY,
            value TEXT
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS clients (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT,
            phone TEXT,
            address TEXT,
            ice TEXT,
            rc TEXT,
            if TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS invoices (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            invoice_number TEXT UNIQUE NOT NULL,
            client_id INTEGER,
            date DATE NOT NULL,
            due_date DATE NOT NULL,
            status TEXT DEFAULT 'draft',
            notes TEXT,
            subtotal REAL DEFAULT 0,
            tva_rate REAL DEFAULT 0,
            tva_amount REAL DEFAULT 0,
            total REAL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (client_id) REFERENCES clients(id)
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS invoice_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            invoice_id INTEGER NOT NULL,
            description TEXT NOT NULL,
            quantity REAL DEFAULT 1,
            unit_price REAL DEFAULT 0,
            total REAL DEFAULT 0,
            FOREIGN KEY (invoice_id) REFERENCES invoices(id)
        )
    ");
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Helper functions
function get_setting($key, $default = '') {
    global $pdo;
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['value'] : $default;
}

function set_setting($key, $value) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)");
    $stmt->execute([$key, $value]);
}

function format_money($amount) {
    return number_format($amount, 2, '.', ' ') . ' د.إ';
}

function generate_invoice_number() {
    global $pdo;
    $year = date('Y');
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM invoices WHERE strftime('%Y', created_at) = '$year'");
    $result = $stmt->fetch();
    $count = $result['count'] + 1;
    return 'FAT-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
}

// Router
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        if ($action === 'save_client') {
            $stmt = $pdo->prepare("
                INSERT INTO clients (name, email, phone, address, ice, rc, if) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_POST['name'], $_POST['email'], $_POST['phone'],
                $_POST['address'], $_POST['ice'], $_POST['rc'], $_POST['if']
            ]);
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            exit;
        }
        
        if ($action === 'save_invoice') {
            $invoice_number = generate_invoice_number();
            $subtotal = 0;
            $items = json_decode($_POST['items'] ?? '[]', true);
            
            foreach ($items as $item) {
                $subtotal += $item['quantity'] * $item['unit_price'];
            }
            
            $tva_rate = floatval($_POST['tva_rate'] ?? 20);
            $tva_amount = $subtotal * ($tva_rate / 100);
            $total = $subtotal + $tva_amount;
            
            $stmt = $pdo->prepare("
                INSERT INTO invoices (invoice_number, client_id, date, due_date, status, notes, subtotal, tva_rate, tva_amount, total)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $invoice_number, $_POST['client_id'], $_POST['date'], $_POST['due_date'],
                $_POST['status'] ?? 'draft', $_POST['notes'], $subtotal, $tva_rate, $tva_amount, $total
            ]);
            
            $invoice_id = $pdo->lastInsertId();
            
            foreach ($items as $item) {
                $stmt = $pdo->prepare("
                    INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, total)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $invoice_id, $item['description'], $item['quantity'], $item['unit_price'], 
                    $item['quantity'] * $item['unit_price']
                ]);
            }
            
            echo json_encode(['success' => true, 'invoice_number' => $invoice_number]);
            exit;
        }
        
        if ($action === 'update_settings') {
            foreach ($_POST as $key => $value) {
                if ($key !== 'action') {
                    set_setting($key, $value);
                }
            }
            echo json_encode(['success' => true]);
            exit;
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

// Get data for views
$clients = $pdo->query("SELECT * FROM clients ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$invoice_filter = $_GET['filter'] ?? 'all';
$where = "";
if ($invoice_filter !== 'all') {
    $where = "WHERE status = '$invoice_filter'";
}

$invoices = $pdo->query("
    SELECT i.*, c.name as client_name 
    FROM invoices i 
    LEFT JOIN clients c ON i.client_id = c.id 
    $where 
    ORDER BY i.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

$stats = [
    'total_invoices' => $pdo->query("SELECT COUNT(*) FROM invoices")->fetchColumn(),
    'draft' => $pdo->query("SELECT COUNT(*) FROM invoices WHERE status = 'draft'")->fetchColumn(),
    'sent' => $pdo->query("SELECT COUNT(*) FROM invoices WHERE status = 'sent'")->fetchColumn(),
    'paid' => $pdo->query("SELECT COUNT(*) FROM invoices WHERE status = 'paid'")->fetchColumn(),
    'total_revenue' => $pdo->query("SELECT COALESCE(SUM(total), 0) FROM invoices WHERE status = 'paid'")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatoura - نظام الفوترة المغربي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #64748b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
        }
        
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
        }
        
        .sidebar-brand {
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 10px;
            transition: all 0.2s;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: bold;
        }
        
        .table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .btn-primary {
            background: var(--primary);
            border: none;
        }
        
        .status-draft { background: var(--secondary); color: white; }
        .status-sent { background: var(--info); color: white; }
        .status-paid { background: var(--success); color: white; }
        .status-overdue { background: var(--danger); color: white; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="sidebar-brand">
                    📊 Fatoura
                </div>
                <nav class="nav flex-column mt-3">
                    <a href="?page=dashboard" class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                        لوحة التحكم
                    </a>
                    <a href="?page=invoices" class="nav-link <?= $page === 'invoices' ? 'active' : '' ?>">
                        الفواتير
                    </a>
                    <a href="?page=clients" class="nav-link <?= $page === 'clients' ? 'active' : '' ?>">
                        العملاء
                    </a>
                    <a href="?page=settings" class="nav-link <?= $page === 'settings' ? 'active' : '' ?>">
                        الإعدادات
                    </a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <?php include "pages/$page.php"; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Common JavaScript functions
        function saveClient(form) {
            const formData = new FormData(form);
            formData.append('action', 'save_client');
            
            fetch('', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حفظ العميل بنجاح');
                        location.reload();
                    }
                });
            return false;
        }
        
        function saveInvoice(form) {
            const formData = new FormData(form);
            formData.append('action', 'save_invoice');
            
            fetch('', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حفظ الفاتورة: ' + data.invoice_number);
                        location.href = '?page=invoices';
                    }
                });
            return false;
        }
    </script>
</body>
</html>
