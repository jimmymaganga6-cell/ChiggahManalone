<?php
declare(strict_types=1);

class AdminSalesController
{
    public function orders(): void
    {
        require_login('admin');
        $rows = Database::fetchAll("SELECT o.*, u.name AS customer_name FROM orders o
            LEFT JOIN customers c ON c.id = o.customer_id LEFT JOIN users u ON u.id = c.user_id ORDER BY o.id DESC");
        View::render('admin/orders', compact('rows') + ['title' => 'Orders'], 'admin');
    }

    public function orderShow(string $id): void
    {
        require_login('admin');
        $order = Database::fetch('SELECT o.*, u.name AS customer_name, u.phone, u.email FROM orders o
            LEFT JOIN customers c ON c.id = o.customer_id LEFT JOIN users u ON u.id = c.user_id WHERE o.id = ?', [(int) $id]);
        if (!$order) {
            redirect('admin/orders');
        }
        $items = Database::fetchAll('SELECT * FROM order_items WHERE order_id = ?', [$order['id']]);
        View::render('admin/order-show', compact('order', 'items') + ['title' => $order['code']], 'admin');
    }

    public function orderUpdate(string $id): void
    {
        csrf_verify();
        require_login('admin');
        Database::update('orders', [
            'status'         => (string) input('status'),
            'payment_status' => (string) input('payment_status'),
            'updated_at'     => now(),
        ], 'id = ?', [(int) $id]);
        flash('success', 'Order updated.');
        redirect('admin/orders/' . $id);
    }

    public function pos(): void
    {
        require_login('admin');
        $products = Database::fetchAll("SELECT * FROM products WHERE status = 'active' AND stock > 0 ORDER BY name");
        View::render('admin/pos', compact('products') + ['title' => 'Point of Sale'], 'admin');
    }

    public function posSale(): void
    {
        csrf_verify();
        require_login('admin');
        $ids = $_POST['product_id'] ?? [];
        $qtys = $_POST['qty'] ?? [];
        if (!$ids) {
            flash('error', 'Add at least one item.');
            redirect('admin/pos');
        }
        $subtotal = 0;
        $lines = [];
        foreach ($ids as $i => $pid) {
            $p = Database::fetch('SELECT * FROM products WHERE id = ?', [(int) $pid]);
            if (!$p) {
                continue;
            }
            $qty = max(1, (int) ($qtys[$i] ?? 1));
            $price = (float) $p['selling_price'] - (float) $p['discount'];
            $lines[] = compact('p', 'qty', 'price');
            $subtotal += $price * $qty;
        }
        $tax = round($subtotal * ((float) app_config('tax_rate', 18)) / 100, 2);
        $total = $subtotal + $tax;
        $orderId = Database::insert('orders', [
            'code'           => generate_code('ORD-', 'orders', 'code'),
            'subtotal'       => $subtotal,
            'tax'            => $tax,
            'total'          => $total,
            'status'         => 'delivered',
            'payment_status' => 'paid',
            'payment_method' => (string) input('payment_method', 'cash'),
            'notes'          => 'POS sale — ' . (string) input('customer_name'),
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
        foreach ($lines as $line) {
            Database::insert('order_items', [
                'order_id' => $orderId, 'product_id' => $line['p']['id'],
                'product_name' => $line['p']['name'], 'quantity' => $line['qty'],
                'unit_price' => $line['price'], 'total' => $line['price'] * $line['qty'],
            ]);
            Database::execute('UPDATE products SET stock = stock - ? WHERE id = ?', [$line['qty'], $line['p']['id']]);
        }
        $inv = Database::insert('invoices', [
            'code' => generate_code('CM-', 'invoices', 'code'), 'order_id' => $orderId,
            'subtotal' => $subtotal, 'tax' => $tax, 'total' => $total, 'amount_paid' => $total,
            'status' => 'paid', 'due_date' => today(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        Database::insert('payments', [
            'code' => generate_code('PAY-', 'payments', 'code'), 'invoice_id' => $inv, 'order_id' => $orderId,
            'amount' => $total, 'method' => (string) input('payment_method', 'cash'),
            'status' => 'paid', 'paid_at' => now(), 'created_at' => now(),
        ]);
        flash('success', 'Sale recorded. Invoice generated.');
        redirect('admin/invoices/' . $inv);
    }
}
