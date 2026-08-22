<?php
declare(strict_types=1);

class AdminPeopleController
{
    public function customers(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT c.*, u.name, u.email, u.phone, u.status FROM customers c LEFT JOIN users u ON u.id = c.user_id ORDER BY c.id DESC');
        View::render('admin/customers', compact('rows') + ['title' => 'Customers'], 'admin');
    }

    public function customerShow(string $id): void
    {
        require_login('admin');
        $customer = Database::fetch('SELECT c.*, u.name, u.email, u.phone FROM customers c LEFT JOIN users u ON u.id = c.user_id WHERE c.id = ?', [(int) $id]);
        if (!$customer) {
            redirect('admin/customers');
        }
        $orders = Database::fetchAll('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC', [$customer['id']]);
        $repairs = Database::fetchAll('SELECT * FROM repairs WHERE customer_id = ? ORDER BY id DESC', [$customer['id']]);
        $projects = Database::fetchAll('SELECT * FROM projects WHERE client_id = ? ORDER BY id DESC', [$customer['id']]);
        View::render('admin/customer-show', compact('customer', 'orders', 'repairs', 'projects') + ['title' => $customer['name'] ?? 'Customer'], 'admin');
    }

    public function employees(): void
    {
        require_role(['super_admin', 'admin', 'manager']);
        $rows = Database::fetchAll('SELECT e.*, u.name, u.email, u.phone, u.role, u.status FROM employees e LEFT JOIN users u ON u.id = e.user_id ORDER BY e.id');
        View::render('admin/employees', compact('rows') + ['title' => 'Employees'], 'admin');
    }

    public function employeeSave(): void
    {
        csrf_verify();
        require_role(['super_admin', 'admin']);
        $uid = Auth::register([
            'name'     => trim((string) input('name')),
            'email'    => trim((string) input('email')),
            'phone'    => trim((string) input('phone')),
            'password' => (string) input('password') ?: 'ChangeMe123',
            'role'     => (string) input('role'),
        ]);
        Database::insert('employees', [
            'user_id'       => $uid,
            'employee_code' => generate_code('EMP-', 'employees', 'employee_code'),
            'job_title'     => trim((string) input('job_title')),
            'department'    => trim((string) input('department')),
            'salary'        => (float) input('salary'),
            'hire_date'     => input('hire_date') ?: today(),
            'created_at'    => now(),
        ]);
        flash('success', 'Employee created.');
        redirect('admin/employees');
    }
}
