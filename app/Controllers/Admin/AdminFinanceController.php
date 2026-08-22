<?php
declare(strict_types=1);

class AdminFinanceController
{
    public function quotations(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT * FROM quotations ORDER BY id DESC');
        View::render('admin/quotations', compact('rows') + ['title' => 'Quotations'], 'admin');
    }

    public function quotationShow(string $id): void
    {
        require_login('admin');
        $quote = Database::fetch('SELECT * FROM quotations WHERE id = ?', [(int) $id]);
        if (!$quote) {
            redirect('admin/quotations');
        }
        $items = Database::fetchAll('SELECT * FROM quotation_items WHERE quotation_id = ?', [$quote['id']]);
        View::render('admin/quotation-show', compact('quote', 'items') + ['title' => $quote['code']], 'admin');
    }

    public function quotationUpdate(string $id): void
    {
        csrf_verify();
        require_login('admin');
        $desc = $_POST['item_desc'] ?? [];
        $qty = $_POST['item_qty'] ?? [];
        $price = $_POST['item_price'] ?? [];
        Database::delete('quotation_items', 'quotation_id = ?', [(int) $id]);
        $subtotal = 0;
        foreach ($desc as $i => $d) {
            if (trim((string) $d) === '') {
                continue;
            }
            $q = max(1, (int) ($qty[$i] ?? 1));
            $p = (float) ($price[$i] ?? 0);
            $t = $q * $p;
            $subtotal += $t;
            Database::insert('quotation_items', [
                'quotation_id' => (int) $id, 'description' => $d, 'quantity' => $q, 'unit_price' => $p, 'total' => $t,
            ]);
        }
        $tax = round($subtotal * ((float) app_config('tax_rate', 18)) / 100, 2);
        Database::update('quotations', [
            'subtotal' => $subtotal, 'tax' => $tax, 'total' => $subtotal + $tax,
            'status' => (string) input('status', 'quoted'), 'updated_at' => now(),
        ], 'id = ?', [(int) $id]);
        flash('success', 'Quotation saved.');
        redirect('admin/quotations/' . $id);
    }

    public function invoices(): void
    {
        require_login('admin');
        $rows = Database::fetchAll("SELECT i.*, u.name AS customer_name FROM invoices i
            LEFT JOIN customers c ON c.id = i.customer_id LEFT JOIN users u ON u.id = c.user_id ORDER BY i.id DESC");
        View::render('admin/invoices', compact('rows') + ['title' => 'Invoices'], 'admin');
    }

    public function invoiceForm(): void
    {
        require_login('admin');
        $customers = Database::fetchAll('SELECT c.id, u.name FROM customers c JOIN users u ON u.id = c.user_id');
        View::render('admin/invoice-form', compact('customers') + ['title' => 'New invoice'], 'admin');
    }

    public function invoiceSave(): void
    {
        csrf_verify();
        require_login('admin');
        $desc = $_POST['item_desc'] ?? [];
        $qty = $_POST['item_qty'] ?? [];
        $price = $_POST['item_price'] ?? [];
        $subtotal = 0;
        $lines = [];
        foreach ($desc as $i => $d) {
            if (trim((string) $d) === '') {
                continue;
            }
            $q = max(1, (int) ($qty[$i] ?? 1));
            $p = (float) ($price[$i] ?? 0);
            $t = $q * $p;
            $subtotal += $t;
            $lines[] = ['description' => $d, 'quantity' => $q, 'unit_price' => $p, 'total' => $t];
        }
        $discount = (float) input('discount');
        $tax = round(max(0, $subtotal - $discount) * ((float) app_config('tax_rate', 18)) / 100, 2);
        $total = $subtotal - $discount + $tax;
        $id = Database::insert('invoices', [
            'code' => generate_code('CM-', 'invoices', 'code'),
            'customer_id' => (int) input('customer_id') ?: null,
            'subtotal' => $subtotal, 'discount' => $discount, 'tax' => $tax, 'total' => $total,
            'amount_paid' => 0, 'status' => 'unpaid', 'due_date' => input('due_date') ?: today(),
            'notes' => trim((string) input('notes')), 'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach ($lines as $line) {
            $line['invoice_id'] = $id;
            Database::insert('invoice_items', $line);
        }
        redirect('admin/invoices/' . $id);
    }

    public function invoiceShow(string $id): void
    {
        require_login('admin');
        $invoice = Database::fetch('SELECT * FROM invoices WHERE id = ?', [(int) $id]);
        if (!$invoice) {
            redirect('admin/invoices');
        }
        $items = Database::fetchAll('SELECT * FROM invoice_items WHERE invoice_id = ?', [$invoice['id']]);
        $customer = $invoice['customer_id'] ? Database::fetch('SELECT c.*, u.name, u.email, u.phone FROM customers c LEFT JOIN users u ON u.id = c.user_id WHERE c.id = ?', [$invoice['customer_id']]) : null;
        $payments = Database::fetchAll('SELECT * FROM payments WHERE invoice_id = ? ORDER BY id DESC', [$invoice['id']]);
        View::render('admin/invoice-show', compact('invoice', 'items', 'customer', 'payments') + ['title' => $invoice['code']], 'print');
    }

    public function invoicePay(string $id): void
    {
        csrf_verify();
        require_login('admin');
        $inv = Database::fetch('SELECT * FROM invoices WHERE id = ?', [(int) $id]);
        $amount = (float) input('amount');
        Database::insert('payments', [
            'code' => generate_code('PAY-', 'payments', 'code'),
            'customer_id' => $inv['customer_id'], 'invoice_id' => $inv['id'],
            'amount' => $amount, 'method' => (string) input('method', 'cash'),
            'status' => 'paid', 'reference' => (string) input('reference'),
            'paid_at' => now(), 'created_at' => now(),
        ]);
        $paid = (float) $inv['amount_paid'] + $amount;
        $status = $paid >= (float) $inv['total'] - 0.01 ? 'paid' : 'partial';
        Database::update('invoices', ['amount_paid' => $paid, 'status' => $status, 'updated_at' => now()], 'id = ?', [$inv['id']]);
        flash('success', 'Payment recorded.');
        redirect('admin/invoices/' . $id);
    }

    public function payments(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT p.*, u.name AS customer_name FROM payments p LEFT JOIN customers c ON c.id = p.customer_id LEFT JOIN users u ON u.id = c.user_id ORDER BY p.id DESC');
        View::render('admin/payments', compact('rows') + ['title' => 'Payments'], 'admin');
    }

    public function paymentSave(): void
    {
        csrf_verify();
        require_login('admin');
        Database::insert('payments', [
            'code' => generate_code('PAY-', 'payments', 'code'),
            'amount' => (float) input('amount'),
            'method' => (string) input('method'),
            'status' => 'paid',
            'reference' => (string) input('reference'),
            'notes' => (string) input('notes'),
            'paid_at' => now(),
            'created_at' => now(),
        ]);
        flash('success', 'Payment logged.');
        redirect('admin/payments');
    }

    public function expenses(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT * FROM expenses ORDER BY id DESC');
        $total = Database::sum('expenses', 'amount');
        View::render('admin/expenses', compact('rows', 'total') + ['title' => 'Expenses'], 'admin');
    }

    public function expenseSave(): void
    {
        csrf_verify();
        require_login('admin');
        Database::insert('expenses', [
            'category' => (string) input('category'),
            'description' => trim((string) input('description')),
            'amount' => (float) input('amount'),
            'expense_date' => input('expense_date') ?: today(),
            'created_by' => Auth::id(),
            'created_at' => now(),
        ]);
        flash('success', 'Expense recorded.');
        redirect('admin/expenses');
    }

    public function reports(): void
    {
        require_login('admin');
        $from = input('from') ?: date('Y-m-01');
        $to = input('to') ?: today();
        $sales = Database::sum('orders', 'total', 'DATE(created_at) BETWEEN ? AND ? AND status != ?', [$from, $to, 'cancelled']);
        $repairRev = Database::sum('repairs', 'actual_cost', 'DATE(created_at) BETWEEN ? AND ?', [$from, $to]);
        $projectRev = Database::sum('projects', 'budget', "status IN ('approved','development','testing','deployment','completed','maintenance') AND DATE(created_at) BETWEEN ? AND ?", [$from, $to]);
        $netRev = Database::sum('network_projects', 'installation_cost', 'DATE(created_at) BETWEEN ? AND ?', [$from, $to]);
        $cctvRev = Database::sum('cctv_projects', 'installation_cost', 'DATE(created_at) BETWEEN ? AND ?', [$from, $to]);
        $expenses = Database::sum('expenses', 'amount', 'expense_date BETWEEN ? AND ?', [$from, $to]);
        $revenue = $sales + $repairRev + $projectRev + $netRev + $cctvRev;
        $profit = $revenue - $expenses;
        $repairsReceived = Database::count('repairs', 'DATE(created_at) BETWEEN ? AND ?', [$from, $to]);
        $repairsDone = Database::count('repairs', "status IN ('collected','ready_for_collection') AND DATE(created_at) BETWEEN ? AND ?", [$from, $to]);
        $pendingRepairs = Database::count('repairs', "status NOT IN ('collected','cancelled')");
        $activeProj = Database::count('projects', "status NOT IN ('completed','cancelled')");
        $doneProj = Database::count('projects', "status = 'completed'");
        $delayed = Database::count('projects', "deadline < CURDATE() AND status NOT IN ('completed','cancelled','maintenance')");
        $low = Database::fetchAll('SELECT * FROM products WHERE stock <= low_stock ORDER BY stock');
        $out = Database::fetchAll("SELECT * FROM products WHERE stock <= 0");
        View::render('admin/reports', compact(
            'from', 'to', 'sales', 'repairRev', 'projectRev', 'netRev', 'cctvRev',
            'expenses', 'revenue', 'profit', 'repairsReceived', 'repairsDone', 'pendingRepairs',
            'activeProj', 'doneProj', 'delayed', 'low', 'out'
        ) + ['title' => 'Reports'], 'admin');
    }
}
