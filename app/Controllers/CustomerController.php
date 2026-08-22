<?php
declare(strict_types=1);

class CustomerController
{
    private function boot(): array
    {
        require_login();
        if (Auth::isStaff() && Auth::role() !== 'customer') {
            // staff using portal is fine, but typical customers only
        }
        $user = Auth::user();
        $customerId = Auth::customerId();
        return compact('user', 'customerId');
    }

    private function scoped(string $table, string $col, ?int $customerId): string
    {
        return $customerId ? "$col = " . (int) $customerId : '1=0';
    }

    public function dashboard(): void
    {
        $ctx = $this->boot();
        $cid = $ctx['customerId'];
        $stats = [
            'orders'   => $cid ? Database::count('orders', 'customer_id = ?', [$cid]) : 0,
            'repairs'  => $cid ? Database::count('repairs', 'customer_id = ?', [$cid]) : 0,
            'projects' => $cid ? Database::count('projects', 'client_id = ?', [$cid]) : 0,
            'invoices' => $cid ? Database::count('invoices', 'customer_id = ? AND status != ?', [$cid, 'paid']) : 0,
        ];
        $repairs = $cid ? Database::fetchAll('SELECT * FROM repairs WHERE customer_id = ? ORDER BY id DESC LIMIT 5', [$cid]) : [];
        $orders = $cid ? Database::fetchAll('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC LIMIT 5', [$cid]) : [];
        $notes = Database::fetchAll('SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 6', [Auth::id()]);
        View::render('customer/dashboard', compact('stats', 'repairs', 'orders', 'notes') + ['title' => 'My Account'], 'customer');
    }

    public function profile(): void
    {
        $ctx = $this->boot();
        $customer = $ctx['customerId'] ? Database::fetch('SELECT * FROM customers WHERE id = ?', [$ctx['customerId']]) : null;
        View::render('customer/profile', ['title' => 'Profile', 'user' => $ctx['user'], 'customer' => $customer], 'customer');
    }

    public function profileSave(): void
    {
        csrf_verify();
        $this->boot();
        Database::update('users', [
            'name'       => trim((string) input('name')),
            'phone'      => trim((string) input('phone')),
            'updated_at' => now(),
        ], 'id = ?', [Auth::id()]);
        if (Auth::customerId()) {
            Database::update('customers', [
                'company' => trim((string) input('company')),
                'address' => trim((string) input('address')),
                'city'    => trim((string) input('city')),
            ], 'id = ?', [Auth::customerId()]);
        }
        if (input('password')) {
            Database::update('users', ['password' => password_hash((string) input('password'), PASSWORD_DEFAULT)], 'id = ?', [Auth::id()]);
        }
        flash('success', 'Profile updated.');
        redirect('account/profile');
    }

    public function orders(): void
    {
        $ctx = $this->boot();
        $rows = $ctx['customerId'] ? Database::fetchAll('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC', [$ctx['customerId']]) : [];
        View::render('customer/orders', ['title' => 'My Orders', 'rows' => $rows], 'customer');
    }

    public function orderShow(string $id): void
    {
        $ctx = $this->boot();
        $order = Database::fetch('SELECT * FROM orders WHERE id = ? AND customer_id = ?', [(int) $id, $ctx['customerId']]);
        if (!$order) {
            redirect('account/orders');
        }
        $items = Database::fetchAll('SELECT * FROM order_items WHERE order_id = ?', [$order['id']]);
        View::render('customer/order-show', compact('order', 'items') + ['title' => $order['code']], 'customer');
    }

    public function repairs(): void
    {
        $ctx = $this->boot();
        $rows = $ctx['customerId'] ? Database::fetchAll('SELECT * FROM repairs WHERE customer_id = ? ORDER BY id DESC', [$ctx['customerId']]) : [];
        View::render('customer/repairs', ['title' => 'My Repairs', 'rows' => $rows], 'customer');
    }

    public function repairShow(string $id): void
    {
        $ctx = $this->boot();
        $repair = Database::fetch('SELECT * FROM repairs WHERE id = ? AND customer_id = ?', [(int) $id, $ctx['customerId']]);
        if (!$repair) {
            redirect('account/repairs');
        }
        $logs = Database::fetchAll('SELECT * FROM repair_status_logs WHERE repair_id = ? ORDER BY id', [$repair['id']]);
        View::render('customer/repair-show', compact('repair', 'logs') + ['title' => $repair['ticket_number']], 'customer');
    }

    public function projects(): void
    {
        $ctx = $this->boot();
        $rows = $ctx['customerId'] ? Database::fetchAll('SELECT * FROM projects WHERE client_id = ? ORDER BY id DESC', [$ctx['customerId']]) : [];
        View::render('customer/projects', ['title' => 'My Projects', 'rows' => $rows], 'customer');
    }

    public function projectShow(string $id): void
    {
        $ctx = $this->boot();
        $project = Database::fetch('SELECT * FROM projects WHERE id = ? AND client_id = ?', [(int) $id, $ctx['customerId']]);
        if (!$project) {
            redirect('account/projects');
        }
        $tasks = Database::fetchAll('SELECT * FROM project_tasks WHERE project_id = ?', [$project['id']]);
        $miles = Database::fetchAll('SELECT * FROM project_milestones WHERE project_id = ?', [$project['id']]);
        View::render('customer/project-show', compact('project', 'tasks', 'miles') + ['title' => $project['name']], 'customer');
    }

    public function services(): void
    {
        $ctx = $this->boot();
        $rows = $ctx['customerId'] ? Database::fetchAll('SELECT * FROM service_requests WHERE customer_id = ? ORDER BY id DESC', [$ctx['customerId']]) : [];
        View::render('customer/services', ['title' => 'My Service Requests', 'rows' => $rows], 'customer');
    }

    public function quotations(): void
    {
        $ctx = $this->boot();
        $rows = $ctx['customerId'] ? Database::fetchAll('SELECT * FROM quotations WHERE customer_id = ? ORDER BY id DESC', [$ctx['customerId']]) : [];
        View::render('customer/quotations', ['title' => 'My Quotations', 'rows' => $rows], 'customer');
    }

    public function invoices(): void
    {
        $ctx = $this->boot();
        $rows = $ctx['customerId'] ? Database::fetchAll('SELECT * FROM invoices WHERE customer_id = ? ORDER BY id DESC', [$ctx['customerId']]) : [];
        View::render('customer/invoices', ['title' => 'My Invoices', 'rows' => $rows], 'customer');
    }

    public function invoiceShow(string $id): void
    {
        $ctx = $this->boot();
        $invoice = Database::fetch('SELECT * FROM invoices WHERE id = ? AND customer_id = ?', [(int) $id, $ctx['customerId']]);
        if (!$invoice) {
            redirect('account/invoices');
        }
        $items = Database::fetchAll('SELECT * FROM invoice_items WHERE invoice_id = ?', [$invoice['id']]);
        $customer = Database::fetch('SELECT c.*, u.name, u.email, u.phone FROM customers c LEFT JOIN users u ON u.id = c.user_id WHERE c.id = ?', [$invoice['customer_id']]);
        View::render('customer/invoice-show', compact('invoice', 'items', 'customer') + ['title' => $invoice['code']], 'print');
    }

    public function payments(): void
    {
        $ctx = $this->boot();
        $rows = $ctx['customerId'] ? Database::fetchAll('SELECT * FROM payments WHERE customer_id = ? ORDER BY id DESC', [$ctx['customerId']]) : [];
        View::render('customer/payments', ['title' => 'Payments', 'rows' => $rows], 'customer');
    }

    public function downloads(): void
    {
        $this->boot();
        $docs = [];
        $cid = Auth::customerId();
        if ($cid) {
            $projects = Database::fetchAll('SELECT id FROM projects WHERE client_id = ?', [$cid]);
            foreach ($projects as $p) {
                $docs = array_merge($docs, Database::fetchAll('SELECT d.*, pr.name AS project_name FROM project_documents d JOIN projects pr ON pr.id = d.project_id WHERE d.project_id = ?', [$p['id']]));
            }
        }
        View::render('customer/downloads', ['title' => 'Downloads', 'docs' => $docs], 'customer');
    }

    public function support(): void
    {
        $this->boot();
        $rows = Database::fetchAll('SELECT * FROM support_tickets WHERE user_id = ? ORDER BY id DESC', [Auth::id()]);
        View::render('customer/support', ['title' => 'Support Tickets', 'rows' => $rows], 'customer');
    }

    public function supportStore(): void
    {
        csrf_verify();
        $this->boot();
        Database::insert('support_tickets', [
            'ticket_number' => generate_code('ST-', 'support_tickets', 'ticket_number'),
            'customer_id'   => Auth::customerId(),
            'user_id'       => Auth::id(),
            'subject'       => trim((string) input('subject')),
            'description'   => trim((string) input('description')),
            'priority'      => (string) input('priority', 'medium'),
            'status'        => 'open',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
        flash('success', 'Support ticket opened.');
        redirect('account/support');
    }

    public function supportShow(string $id): void
    {
        $this->boot();
        $ticket = Database::fetch('SELECT * FROM support_tickets WHERE id = ? AND user_id = ?', [(int) $id, Auth::id()]);
        if (!$ticket) {
            redirect('account/support');
        }
        $messages = Database::fetchAll('SELECT m.*, u.name FROM ticket_messages m LEFT JOIN users u ON u.id = m.user_id WHERE ticket_id = ? ORDER BY m.id', [$ticket['id']]);
        View::render('customer/support-show', compact('ticket', 'messages') + ['title' => $ticket['ticket_number']], 'customer');
    }

    public function supportReply(string $id): void
    {
        csrf_verify();
        $this->boot();
        $ticket = Database::fetch('SELECT * FROM support_tickets WHERE id = ? AND user_id = ?', [(int) $id, Auth::id()]);
        if ($ticket) {
            Database::insert('ticket_messages', [
                'ticket_id'  => $ticket['id'],
                'user_id'    => Auth::id(),
                'message'    => trim((string) input('message')),
                'created_at' => now(),
            ]);
            Database::update('support_tickets', ['status' => 'open', 'updated_at' => now()], 'id = ?', [$ticket['id']]);
        }
        redirect('account/support/' . $id);
    }

    public function notifications(): void
    {
        $this->boot();
        Database::execute('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [Auth::id()]);
        $rows = Database::fetchAll('SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC', [Auth::id()]);
        View::render('customer/notifications', ['title' => 'Notifications', 'rows' => $rows], 'customer');
    }
}
