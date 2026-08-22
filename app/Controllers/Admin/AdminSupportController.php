<?php
declare(strict_types=1);

class AdminSupportController
{
    public function index(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT t.*, u.name AS customer_name FROM support_tickets t LEFT JOIN users u ON u.id = t.user_id ORDER BY t.id DESC');
        View::render('admin/support', compact('rows') + ['title' => 'Support'], 'admin');
    }

    public function show(string $id): void
    {
        require_login('admin');
        $ticket = Database::fetch('SELECT t.*, u.name AS customer_name FROM support_tickets t LEFT JOIN users u ON u.id = t.user_id WHERE t.id = ?', [(int) $id]);
        if (!$ticket) {
            redirect('admin/support');
        }
        $messages = Database::fetchAll('SELECT m.*, u.name FROM ticket_messages m LEFT JOIN users u ON u.id = m.user_id WHERE ticket_id = ? ORDER BY m.id', [$ticket['id']]);
        $staff = Database::fetchAll("SELECT id, name FROM users WHERE role != 'customer'");
        View::render('admin/support-show', compact('ticket', 'messages', 'staff') + ['title' => $ticket['ticket_number']], 'admin');
    }

    public function reply(string $id): void
    {
        csrf_verify();
        require_login('admin');
        if (input('message')) {
            Database::insert('ticket_messages', [
                'ticket_id' => (int) $id, 'user_id' => Auth::id(),
                'message' => trim((string) input('message')), 'created_at' => now(),
            ]);
        }
        Database::update('support_tickets', [
            'status' => (string) input('status', 'in_progress'),
            'assigned_to' => (int) input('assigned_to') ?: null,
            'priority' => (string) input('priority', 'medium'),
            'updated_at' => now(),
        ], 'id = ?', [(int) $id]);
        flash('success', 'Ticket updated.');
        redirect('admin/support/' . $id);
    }

    public function blog(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT * FROM blog_posts ORDER BY id DESC');
        View::render('admin/blog', compact('rows') + ['title' => 'Blog'], 'admin');
    }

    public function blogSave(): void
    {
        csrf_verify();
        require_login('admin');
        $title = trim((string) input('title'));
        Database::insert('blog_posts', [
            'title' => $title, 'slug' => slug($title),
            'excerpt' => trim((string) input('excerpt')),
            'body' => trim((string) input('body')),
            'status' => 'published', 'created_at' => now(),
        ]);
        flash('success', 'Article published.');
        redirect('admin/blog');
    }

    public function portfolio(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT * FROM portfolio_items ORDER BY id DESC');
        View::render('admin/portfolio', compact('rows') + ['title' => 'Portfolio'], 'admin');
    }

    public function portfolioSave(): void
    {
        csrf_verify();
        require_login('admin');
        $title = trim((string) input('title'));
        Database::insert('portfolio_items', [
            'title' => $title, 'slug' => slug($title),
            'category' => (string) input('category'),
            'client' => (string) input('client'),
            'summary' => trim((string) input('summary')),
            'description' => trim((string) input('description')),
            'year' => (string) input('year', date('Y')),
            'created_at' => now(),
        ]);
        flash('success', 'Portfolio item added.');
        redirect('admin/portfolio');
    }
}
