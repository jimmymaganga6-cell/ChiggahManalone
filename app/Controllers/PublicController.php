<?php
declare(strict_types=1);

class PublicController
{
    public function home(): void
    {
        $services = Database::fetchAll('SELECT * FROM services ORDER BY id');
        $productSql = 'SELECT p.*, b.name AS brand_name, c.name AS category_name, c.slug AS category_slug
            FROM products p
            LEFT JOIN brands b ON b.id = p.brand_id
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.status = ?';
        $featured = Database::fetchAll($productSql . ' AND p.is_featured = 1 ORDER BY p.id DESC LIMIT 8', ['active']);
        $bestsellers = Database::fetchAll($productSql . ' ORDER BY p.stock DESC, p.id DESC LIMIT 8', ['active']);
        $newArrivals = Database::fetchAll($productSql . ' ORDER BY p.id DESC LIMIT 8', ['active']);
        $onSale = Database::fetchAll($productSql . ' AND p.discount > 0 ORDER BY p.discount DESC LIMIT 8', ['active']);
        $portfolio = Database::fetchAll('SELECT * FROM portfolio_items ORDER BY id DESC LIMIT 4');
        $posts = Database::fetchAll('SELECT * FROM blog_posts WHERE status = ? ORDER BY id DESC LIMIT 3', ['published']);
        View::render('public/home', compact('services', 'featured', 'bestsellers', 'newArrivals', 'onSale', 'portfolio', 'posts') + [
            'title' => 'Hardware & Software Solutions',
        ]);
    }

    public function about(): void
    {
        View::render('public/about', ['title' => 'About Us']);
    }

    public function services(): void
    {
        $services = Database::fetchAll('SELECT * FROM services ORDER BY id');
        View::render('public/services', compact('services') + ['title' => 'Services']);
    }

    public function service(string $slug): void
    {
        $service = Database::fetch('SELECT * FROM services WHERE slug = ?', [$slug]);
        if (!$service) {
            http_response_code(404);
            View::render('public/404', ['title' => 'Not found']);
            return;
        }
        $related = Database::fetchAll('SELECT * FROM services WHERE id != ? ORDER BY id LIMIT 4', [$service['id']]);
        View::render('public/service', compact('service', 'related') + ['title' => $service['name']]);
    }

    public function portfolio(): void
    {
        $items = Database::fetchAll('SELECT * FROM portfolio_items ORDER BY id DESC');
        View::render('public/portfolio', compact('items') + ['title' => 'Projects / Portfolio']);
    }

    public function portfolioShow(string $slug): void
    {
        $item = Database::fetch('SELECT * FROM portfolio_items WHERE slug = ?', [$slug]);
        if (!$item) {
            http_response_code(404);
            View::render('public/404', ['title' => 'Not found']);
            return;
        }
        View::render('public/portfolio-show', compact('item') + ['title' => $item['title']]);
    }

    public function blog(): void
    {
        $posts = Database::fetchAll('SELECT * FROM blog_posts WHERE status = ? ORDER BY id DESC', ['published']);
        View::render('public/blog', compact('posts') + ['title' => 'Blog / News']);
    }

    public function blogShow(string $slug): void
    {
        $post = Database::fetch('SELECT * FROM blog_posts WHERE slug = ?', [$slug]);
        if (!$post) {
            http_response_code(404);
            View::render('public/404', ['title' => 'Not found']);
            return;
        }
        View::render('public/blog-show', compact('post') + ['title' => $post['title']]);
    }

    public function contact(): void
    {
        View::render('public/contact', ['title' => 'Contact']);
    }

    public function contactSubmit(): void
    {
        csrf_verify();
        $name = trim((string) input('name'));
        $email = trim((string) input('email'));
        $message = trim((string) input('message'));
        if ($name === '' || $message === '') {
            flash('error', 'Please fill in your name and message.');
            redirect('contact');
        }
        Database::insert('support_tickets', [
            'ticket_number' => generate_code('ST-', 'support_tickets', 'ticket_number'),
            'subject'       => 'Website contact from ' . $name,
            'description'   => "Email: $email\nPhone: " . input('phone') . "\n\n" . $message,
            'priority'      => 'medium',
            'status'        => 'open',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
        flash('success', 'Message received. We will contact you shortly.');
        redirect('contact');
    }

    public function book(): void
    {
        $services = Database::fetchAll('SELECT * FROM services ORDER BY id');
        View::render('public/book', compact('services') + ['title' => 'Book a Service']);
    }

    public function bookSubmit(): void
    {
        csrf_verify();
        Database::insert('service_requests', [
            'code'           => generate_code('SRV-', 'service_requests', 'code'),
            'customer_id'    => Auth::customerId(),
            'name'           => trim((string) input('name')),
            'phone'          => trim((string) input('phone')),
            'email'          => trim((string) input('email')),
            'service_type'   => trim((string) input('service_type')),
            'preferred_date' => input('preferred_date') ?: null,
            'message'        => trim((string) input('message')),
            'status'         => 'pending',
            'created_at'     => now(),
        ]);
        flash('success', 'Service booking received. Our team will confirm by phone.');
        redirect('book-service');
    }

    public function trackRepair(): void
    {
        $ticket = null;
        $logs = [];
        $q = trim((string) input('ticket', ''));
        if ($q !== '') {
            $ticket = Database::fetch('SELECT * FROM repairs WHERE ticket_number = ?', [strtoupper($q)]);
            if ($ticket) {
                $logs = Database::fetchAll('SELECT * FROM repair_status_logs WHERE repair_id = ? ORDER BY id', [$ticket['id']]);
            } elseif (method() === 'POST') {
                flash('error', 'No repair found for that ticket number.');
            }
        }
        View::render('public/track-repair', compact('ticket', 'logs', 'q') + ['title' => 'Track a Repair']);
    }
}
