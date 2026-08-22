<?php
declare(strict_types=1);

class AdminOpsController
{
    public static function repairStatuses(): array
    {
        return ['received','diagnosis','quote_sent','customer_approval','waiting_for_parts','under_repair','testing','ready_for_collection','collected'];
    }

    public static function projectStatuses(): array
    {
        return ['inquiry','requirement_analysis','quotation','approved','development','testing','deployment','completed','maintenance'];
    }

    public static function networkStatuses(): array
    {
        return ['survey','quotation','approved','installation','configuration','testing','handover','maintenance'];
    }

    public static function cctvStatuses(): array
    {
        return ['site_survey','quotation','customer_approval','equipment_preparation','installation','configuration','testing','handover','maintenance'];
    }

    public function repairs(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT r.*, u.name AS tech FROM repairs r LEFT JOIN users u ON u.id = r.technician_id ORDER BY r.id DESC');
        View::render('admin/repairs', compact('rows') + ['title' => 'Repairs'], 'admin');
    }

    public function repairForm(): void
    {
        require_login('admin');
        $customers = Database::fetchAll('SELECT c.id, u.name, u.phone FROM customers c JOIN users u ON u.id = c.user_id');
        $techs = Database::fetchAll("SELECT id, name FROM users WHERE role IN ('repair_technician','admin','super_admin','manager')");
        View::render('admin/repair-form', compact('customers', 'techs') + ['title' => 'New repair ticket'], 'admin');
    }

    public function repairSave(): void
    {
        csrf_verify();
        require_login('admin');
        $ticket = generate_code('RP-', 'repairs', 'ticket_number');
        $id = Database::insert('repairs', [
            'ticket_number'        => $ticket,
            'customer_id'          => (int) input('customer_id') ?: null,
            'customer_name'        => trim((string) input('customer_name')),
            'phone'                => trim((string) input('phone')),
            'device_type'          => (string) input('device_type'),
            'brand'                => trim((string) input('brand')),
            'model'                => trim((string) input('model')),
            'serial_imei'          => trim((string) input('serial_imei')),
            'problem'              => trim((string) input('problem')),
            'accessories_received' => trim((string) input('accessories_received')),
            'device_condition'     => trim((string) input('device_condition')),
            'technician_id'        => (int) input('technician_id') ?: null,
            'estimated_cost'       => (float) input('estimated_cost'),
            'status'               => 'received',
            'received_at'          => now(),
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);
        Database::insert('repair_status_logs', [
            'repair_id' => $id, 'status' => 'received', 'note' => 'Ticket opened', 'user_id' => Auth::id(), 'created_at' => now(),
        ]);
        flash('success', "Ticket $ticket created.");
        redirect('admin/repairs/' . $id);
    }

    public function repairShow(string $id): void
    {
        require_login('admin');
        $repair = Database::fetch('SELECT r.*, u.name AS tech FROM repairs r LEFT JOIN users u ON u.id = r.technician_id WHERE r.id = ?', [(int) $id]);
        if (!$repair) {
            redirect('admin/repairs');
        }
        $logs = Database::fetchAll('SELECT l.*, u.name FROM repair_status_logs l LEFT JOIN users u ON u.id = l.user_id WHERE repair_id = ? ORDER BY l.id', [$repair['id']]);
        $parts = Database::fetchAll('SELECT * FROM repair_parts WHERE repair_id = ?', [$repair['id']]);
        $techs = Database::fetchAll("SELECT id, name FROM users WHERE role IN ('repair_technician','admin','super_admin','manager')");
        View::render('admin/repair-show', compact('repair', 'logs', 'parts', 'techs') + ['title' => $repair['ticket_number'], 'statuses' => self::repairStatuses()], 'admin');
    }

    public function repairUpdate(string $id): void
    {
        csrf_verify();
        require_login('admin');
        $status = (string) input('status');
        Database::update('repairs', [
            'status'         => $status,
            'technician_id'  => (int) input('technician_id') ?: null,
            'estimated_cost' => (float) input('estimated_cost'),
            'actual_cost'    => (float) input('actual_cost'),
            'notes'          => trim((string) input('notes')),
            'updated_at'     => now(),
            'completed_at'   => in_array($status, ['ready_for_collection','collected'], true) ? now() : null,
        ], 'id = ?', [(int) $id]);
        Database::insert('repair_status_logs', [
            'repair_id' => (int) $id, 'status' => $status, 'note' => trim((string) input('log_note')), 'user_id' => Auth::id(), 'created_at' => now(),
        ]);
        if (input('part_name')) {
            Database::insert('repair_parts', [
                'repair_id' => (int) $id,
                'part_name' => trim((string) input('part_name')),
                'quantity'  => (int) input('part_qty', 1),
                'cost'      => (float) input('part_cost'),
            ]);
        }
        flash('success', 'Repair updated.');
        redirect('admin/repairs/' . $id);
    }

    public function projects(): void
    {
        require_login('admin');
        $type = input('type');
        $sql = "SELECT p.*, u.name AS client_name, d.name AS developer FROM projects p
                LEFT JOIN customers c ON c.id = p.client_id LEFT JOIN users u ON u.id = c.user_id
                LEFT JOIN users d ON d.id = p.developer_id";
        $params = [];
        if ($type) {
            $sql .= ' WHERE p.type = ?';
            $params[] = $type;
        }
        $sql .= ' ORDER BY p.id DESC';
        $rows = Database::fetchAll($sql, $params);
        View::render('admin/projects', compact('rows', 'type') + ['title' => 'Software Projects'], 'admin');
    }

    public function projectForm(): void
    {
        require_login('admin');
        $customers = Database::fetchAll('SELECT c.id, u.name FROM customers c JOIN users u ON u.id = c.user_id');
        $devs = Database::fetchAll("SELECT id, name, role FROM users WHERE role IN ('software_developer','web_developer','mobile_developer','admin','super_admin')");
        View::render('admin/project-form', compact('customers', 'devs') + ['title' => 'New project'], 'admin');
    }

    public function projectSave(): void
    {
        csrf_verify();
        require_login('admin');
        $id = Database::insert('projects', [
            'code'         => generate_code('PRJ-', 'projects', 'code'),
            'type'         => (string) input('type', 'software'),
            'client_id'    => (int) input('client_id') ?: null,
            'name'         => trim((string) input('name')),
            'requirements' => trim((string) input('requirements')),
            'budget'       => (float) input('budget'),
            'start_date'   => input('start_date') ?: null,
            'deadline'     => input('deadline') ?: null,
            'developer_id' => (int) input('developer_id') ?: null,
            'status'       => 'inquiry',
            'progress'     => 0,
            'platform'     => trim((string) input('platform')),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
        flash('success', 'Project created.');
        redirect('admin/projects/' . $id);
    }

    public function projectShow(string $id): void
    {
        require_login('admin');
        $project = Database::fetch("SELECT p.*, u.name AS client_name, d.name AS developer FROM projects p
            LEFT JOIN customers c ON c.id = p.client_id LEFT JOIN users u ON u.id = c.user_id
            LEFT JOIN users d ON d.id = p.developer_id WHERE p.id = ?", [(int) $id]);
        if (!$project) {
            redirect('admin/projects');
        }
        $tasks = Database::fetchAll('SELECT * FROM project_tasks WHERE project_id = ?', [$project['id']]);
        $miles = Database::fetchAll('SELECT * FROM project_milestones WHERE project_id = ?', [$project['id']]);
        $docs = Database::fetchAll('SELECT * FROM project_documents WHERE project_id = ?', [$project['id']]);
        $comms = Database::fetchAll('SELECT m.*, u.name FROM project_communications m LEFT JOIN users u ON u.id = m.user_id WHERE project_id = ? ORDER BY m.id DESC', [$project['id']]);
        $devs = Database::fetchAll("SELECT id, name FROM users WHERE role IN ('software_developer','web_developer','mobile_developer','admin','super_admin')");
        View::render('admin/project-show', compact('project', 'tasks', 'miles', 'docs', 'comms', 'devs') + [
            'title' => $project['code'], 'statuses' => self::projectStatuses(),
        ], 'admin');
    }

    public function projectUpdate(string $id): void
    {
        csrf_verify();
        require_login('admin');
        Database::update('projects', [
            'status'       => (string) input('status'),
            'progress'     => min(100, max(0, (int) input('progress'))),
            'developer_id' => (int) input('developer_id') ?: null,
            'budget'       => (float) input('budget'),
            'updated_at'   => now(),
        ], 'id = ?', [(int) $id]);
        if (input('message')) {
            Database::insert('project_communications', [
                'project_id' => (int) $id, 'user_id' => Auth::id(), 'message' => trim((string) input('message')), 'created_at' => now(),
            ]);
        }
        if (input('milestone_title')) {
            Database::insert('project_milestones', [
                'project_id' => (int) $id, 'title' => trim((string) input('milestone_title')),
                'due_date' => input('milestone_due') ?: null, 'status' => 'pending', 'created_at' => now(),
            ]);
        }
        flash('success', 'Project updated.');
        redirect('admin/projects/' . $id);
    }

    public function taskAdd(string $id): void
    {
        csrf_verify();
        require_login('admin');
        Database::insert('project_tasks', [
            'project_id' => (int) $id,
            'title'      => trim((string) input('title')),
            'status'     => 'todo',
            'due_date'   => input('due_date') ?: null,
            'created_at' => now(),
        ]);
        redirect('admin/projects/' . $id);
    }

    public function websiteRequests(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT * FROM website_requests ORDER BY id DESC');
        View::render('admin/website-requests', compact('rows') + ['title' => 'Website Requests'], 'admin');
    }

    public function convertWebsite(string $id): void
    {
        csrf_verify();
        require_login('admin');
        $r = Database::fetch('SELECT * FROM website_requests WHERE id = ?', [(int) $id]);
        if (!$r) {
            redirect('admin/website-requests');
        }
        $pid = Database::insert('projects', [
            'code' => generate_code('PRJ-', 'projects', 'code'), 'type' => 'web',
            'client_id' => $r['customer_id'], 'name' => ($r['company'] ?: $r['client_name']) . ' website',
            'requirements' => $r['features'] . "\nType: {$r['website_type']}\nDomain: " . ($r['domain_required'] ? 'yes' : 'no') . "\nHosting: " . ($r['hosting_required'] ? 'yes' : 'no'),
            'budget' => $r['budget'], 'deadline' => $r['deadline'], 'status' => 'requirement_analysis',
            'progress' => 5, 'platform' => 'Web', 'created_at' => now(), 'updated_at' => now(),
        ]);
        Database::update('website_requests', ['status' => 'converted', 'project_id' => $pid], 'id = ?', [(int) $id]);
        flash('success', 'Converted to software project.');
        redirect('admin/projects/' . $pid);
    }

    public function networks(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT n.*, u.name AS tech FROM network_projects n LEFT JOIN users u ON u.id = n.technician_id ORDER BY n.id DESC');
        View::render('admin/networks', compact('rows') + ['title' => 'Networking'], 'admin');
    }

    public function networkForm(): void
    {
        require_login('admin');
        $customers = Database::fetchAll('SELECT c.id, u.name FROM customers c JOIN users u ON u.id = c.user_id');
        $techs = Database::fetchAll("SELECT id, name FROM users WHERE role IN ('network_technician','admin','manager','super_admin')");
        View::render('admin/network-form', compact('customers', 'techs') + ['title' => 'New network job'], 'admin');
    }

    public function networkSave(): void
    {
        csrf_verify();
        require_login('admin');
        $id = Database::insert('network_projects', [
            'code' => generate_code('NET-', 'network_projects', 'code'),
            'customer_id' => (int) input('customer_id') ?: null,
            'client_name' => trim((string) input('client_name')),
            'location' => trim((string) input('location')),
            'service_type' => (string) input('service_type'),
            'network_type' => trim((string) input('network_type')),
            'number_of_devices' => (int) input('number_of_devices'),
            'router' => trim((string) input('router')),
            'switches' => trim((string) input('switches')),
            'access_points' => trim((string) input('access_points')),
            'cables' => trim((string) input('cables')),
            'technician_id' => (int) input('technician_id') ?: null,
            'installation_cost' => (float) input('installation_cost'),
            'status' => 'survey',
            'notes' => trim((string) input('notes')),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        redirect('admin/networking/' . $id);
    }

    public function networkShow(string $id): void
    {
        require_login('admin');
        $job = Database::fetch('SELECT n.*, u.name AS tech FROM network_projects n LEFT JOIN users u ON u.id = n.technician_id WHERE n.id = ?', [(int) $id]);
        if (!$job) {
            redirect('admin/networking');
        }
        View::render('admin/network-show', compact('job') + ['title' => $job['code'], 'statuses' => self::networkStatuses()], 'admin');
    }

    public function networkUpdate(string $id): void
    {
        csrf_verify();
        require_login('admin');
        Database::update('network_projects', [
            'status' => (string) input('status'),
            'installation_cost' => (float) input('installation_cost'),
            'maintenance' => trim((string) input('maintenance')),
            'notes' => trim((string) input('notes')),
            'updated_at' => now(),
        ], 'id = ?', [(int) $id]);
        flash('success', 'Network job updated.');
        redirect('admin/networking/' . $id);
    }

    public function cctv(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT c.*, u.name AS tech FROM cctv_projects c LEFT JOIN users u ON u.id = c.technician_id ORDER BY c.id DESC');
        View::render('admin/cctv', compact('rows') + ['title' => 'CCTV'], 'admin');
    }

    public function cctvForm(): void
    {
        require_login('admin');
        $customers = Database::fetchAll('SELECT c.id, u.name FROM customers c JOIN users u ON u.id = c.user_id');
        $techs = Database::fetchAll("SELECT id, name FROM users WHERE role IN ('cctv_technician','admin','manager','super_admin')");
        View::render('admin/cctv-form', compact('customers', 'techs') + ['title' => 'New CCTV project'], 'admin');
    }

    public function cctvSave(): void
    {
        csrf_verify();
        require_login('admin');
        $id = Database::insert('cctv_projects', [
            'code' => generate_code('CCTV-', 'cctv_projects', 'code'),
            'customer_id' => (int) input('customer_id') ?: null,
            'client_name' => trim((string) input('client_name')),
            'location' => trim((string) input('location')),
            'number_of_cameras' => (int) input('number_of_cameras'),
            'camera_type' => trim((string) input('camera_type')),
            'dvr_nvr' => trim((string) input('dvr_nvr')),
            'storage' => trim((string) input('storage')),
            'cabling' => trim((string) input('cabling')),
            'installation_cost' => (float) input('installation_cost'),
            'technician_id' => (int) input('technician_id') ?: null,
            'installation_date' => input('installation_date') ?: null,
            'warranty' => trim((string) input('warranty')),
            'status' => 'site_survey',
            'notes' => trim((string) input('notes')),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        redirect('admin/cctv/' . $id);
    }

    public function cctvShow(string $id): void
    {
        require_login('admin');
        $job = Database::fetch('SELECT c.*, u.name AS tech FROM cctv_projects c LEFT JOIN users u ON u.id = c.technician_id WHERE c.id = ?', [(int) $id]);
        if (!$job) {
            redirect('admin/cctv');
        }
        View::render('admin/cctv-show', compact('job') + ['title' => $job['code'], 'statuses' => self::cctvStatuses()], 'admin');
    }

    public function cctvUpdate(string $id): void
    {
        csrf_verify();
        require_login('admin');
        Database::update('cctv_projects', [
            'status' => (string) input('status'),
            'installation_cost' => (float) input('installation_cost'),
            'maintenance' => trim((string) input('maintenance')),
            'notes' => trim((string) input('notes')),
            'updated_at' => now(),
        ], 'id = ?', [(int) $id]);
        flash('success', 'CCTV project updated.');
        redirect('admin/cctv/' . $id);
    }

    public function serviceRequests(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT * FROM service_requests ORDER BY id DESC');
        View::render('admin/service-requests', compact('rows') + ['title' => 'Service Requests'], 'admin');
    }

    public function serviceUpdate(string $id): void
    {
        csrf_verify();
        require_login('admin');
        Database::update('service_requests', ['status' => (string) input('status')], 'id = ?', [(int) $id]);
        flash('success', 'Request updated.');
        redirect('admin/service-requests');
    }
}
