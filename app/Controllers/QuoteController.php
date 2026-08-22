<?php
declare(strict_types=1);

class QuoteController
{
    public static function types(): array
    {
        return [
            'website'        => 'Website',
            'mobile_app'     => 'Mobile App',
            'desktop_system' => 'Desktop System',
            'computer_repair'=> 'Computer Repair',
            'phone_repair'   => 'Phone Repair',
            'networking'     => 'Networking',
            'cctv'           => 'CCTV',
            'hardware'       => 'Hardware',
            'software'       => 'Software',
            'other'          => 'Other',
        ];
    }

    public function create(): void
    {
        View::render('public/quote', [
            'title' => 'Request a Quote',
            'types' => self::types(),
        ]);
    }

    public function store(): void
    {
        csrf_verify();
        $code = generate_code('QT-', 'quotations', 'code');
        $id = Database::insert('quotations', [
            'code'         => $code,
            'customer_id'  => Auth::customerId(),
            'name'         => trim((string) input('name')),
            'phone'        => trim((string) input('phone')),
            'email'        => trim((string) input('email')),
            'service_type' => (string) input('service_type'),
            'requirements' => trim((string) input('requirements')),
            'status'       => 'new',
            'valid_until'  => date('Y-m-d', strtotime('+14 days')),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
        $admin = Database::fetch('SELECT id FROM users WHERE role = ? LIMIT 1', ['super_admin']);
        if ($admin) {
            notify((int) $admin['id'], 'New quotation', 'Quote ' . $code . ' submitted.', 'admin/quotations/' . $id);
        }
        flash('success', 'Quote request received. We will send a formal quotation shortly.');
        redirect('quote');
    }

    public function website(): void
    {
        View::render('public/website-request', ['title' => 'Website Development Request']);
    }

    public function websiteStore(): void
    {
        csrf_verify();
        Database::insert('website_requests', [
            'code'              => generate_code('WEB-', 'website_requests', 'code'),
            'customer_id'       => Auth::customerId(),
            'client_name'       => trim((string) input('client_name')),
            'company'           => trim((string) input('company')),
            'phone'             => trim((string) input('phone')),
            'email'             => trim((string) input('email')),
            'website_type'      => (string) input('website_type'),
            'features'          => trim((string) input('features')),
            'domain_required'   => input('domain_required') ? 1 : 0,
            'hosting_required'  => input('hosting_required') ? 1 : 0,
            'budget'            => (float) input('budget', 0),
            'deadline'          => input('deadline') ?: null,
            'status'            => 'new',
            'created_at'        => now(),
        ]);
        flash('success', 'Website request submitted. An engineer will review your requirements.');
        redirect('website-request');
    }

    public function app(): void
    {
        View::render('public/app-request', ['title' => 'Mobile App Development']);
    }

    public function appStore(): void
    {
        csrf_verify();
        Database::insert('projects', [
            'code'         => generate_code('PRJ-', 'projects', 'code'),
            'type'         => 'mobile',
            'client_id'    => Auth::customerId(),
            'name'         => trim((string) input('name')) ?: 'Mobile app inquiry',
            'requirements' => json_encode([
                'platforms' => (array) ($_POST['platforms'] ?? []),
                'stack'     => input('stack'),
                'modules'   => (array) ($_POST['modules'] ?? []),
                'notes'     => input('notes'),
            ]),
            'budget'     => (float) input('budget', 0),
            'deadline'   => input('deadline') ?: null,
            'status'     => 'inquiry',
            'progress'   => 0,
            'platform'   => implode(', ', (array) ($_POST['platforms'] ?? [])),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        flash('success', 'Mobile app inquiry received and logged as a software project.');
        redirect('app-request');
    }
}
