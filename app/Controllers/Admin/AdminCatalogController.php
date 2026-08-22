<?php
declare(strict_types=1);

class AdminCatalogController
{
    public function products(): void
    {
        require_login('admin');
        $q = trim((string) input('q', ''));
        $sql = "SELECT p.*, b.name AS brand_name, c.name AS category_name FROM products p
                LEFT JOIN brands b ON b.id = p.brand_id LEFT JOIN categories c ON c.id = p.category_id";
        $params = [];
        if ($q !== '') {
            $sql .= ' WHERE p.name LIKE ? OR p.sku LIKE ?';
            $params = ["%$q%", "%$q%"];
        }
        $sql .= ' ORDER BY p.id DESC';
        $page = paginate($sql, $params, 20);
        View::render('admin/products', compact('page', 'q') + ['title' => 'Products'], 'admin');
    }

    public function productForm(?string $id = null): void
    {
        require_login('admin');
        $product = $id ? Database::fetch('SELECT * FROM products WHERE id = ?', [(int) $id]) : null;
        $categories = Database::fetchAll('SELECT * FROM categories ORDER BY name');
        $brands = Database::fetchAll('SELECT * FROM brands ORDER BY name');
        View::render('admin/product-form', compact('product', 'categories', 'brands') + [
            'title' => $product ? 'Edit product' : 'New product',
        ], 'admin');
    }

    public function productSave(?string $id = null): void
    {
        csrf_verify();
        require_login('admin');
        $data = [
            'name'          => trim((string) input('name')),
            'slug'          => slug((string) input('name')),
            'brand_id'      => (int) input('brand_id') ?: null,
            'category_id'   => (int) input('category_id') ?: null,
            'model'         => trim((string) input('model')),
            'sku'           => trim((string) input('sku')),
            'serial_number' => trim((string) input('serial_number')),
            'buying_price'  => (float) input('buying_price'),
            'selling_price' => (float) input('selling_price'),
            'discount'      => (float) input('discount'),
            'stock'         => (int) input('stock'),
            'low_stock'     => (int) input('low_stock', 5),
            'warranty'      => trim((string) input('warranty')),
            'specifications'=> trim((string) input('specifications')),
            'description'   => trim((string) input('description')),
            'is_featured'   => input('is_featured') ? 1 : 0,
            'status'        => (string) input('status', 'active'),
            'updated_at'    => now(),
        ];
        if (!empty($_FILES['image']['name'])) {
            $path = upload_file($_FILES['image'], 'products');
            if ($path) {
                $data['image'] = $path;
            }
        }
        if ($id) {
            Database::update('products', $data, 'id = ?', [(int) $id]);
            flash('success', 'Product updated.');
        } else {
            $data['created_at'] = now();
            if ($data['sku'] === '') {
                $data['sku'] = generate_code('SKU-', 'products', 'sku');
            }
            Database::insert('products', $data);
            flash('success', 'Product created.');
        }
        redirect('admin/products');
    }

    public function productDelete(string $id): void
    {
        csrf_verify();
        require_role(['super_admin', 'admin']);
        Database::delete('products', 'id = ?', [(int) $id]);
        flash('success', 'Product deleted.');
        redirect('admin/products');
    }

    public function inventory(): void
    {
        require_login('admin');
        $products = Database::fetchAll('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.stock ASC');
        $tx = Database::fetchAll('SELECT t.*, p.name FROM inventory_transactions t JOIN products p ON p.id = t.product_id ORDER BY t.id DESC LIMIT 30');
        View::render('admin/inventory', compact('products', 'tx') + ['title' => 'Inventory'], 'admin');
    }

    public function inventoryAdjust(): void
    {
        csrf_verify();
        require_login('admin');
        $pid = (int) input('product_id');
        $qty = (int) input('quantity');
        $type = (string) input('type', 'adjust');
        if ($type === 'in') {
            Database::execute('UPDATE products SET stock = stock + ? WHERE id = ?', [$qty, $pid]);
        } elseif ($type === 'out') {
            Database::execute('UPDATE products SET stock = stock - ? WHERE id = ?', [$qty, $pid]);
        } else {
            Database::execute('UPDATE products SET stock = ? WHERE id = ?', [$qty, $pid]);
        }
        Database::insert('inventory_transactions', [
            'product_id' => $pid,
            'type'       => $type,
            'quantity'   => $qty,
            'reference'  => (string) input('reference'),
            'note'       => (string) input('note'),
            'user_id'    => Auth::id(),
            'created_at' => now(),
        ]);
        flash('success', 'Stock updated.');
        redirect('admin/inventory');
    }

    public function suppliers(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT * FROM suppliers ORDER BY name');
        View::render('admin/suppliers', compact('rows') + ['title' => 'Suppliers'], 'admin');
    }

    public function supplierSave(): void
    {
        csrf_verify();
        require_login('admin');
        Database::insert('suppliers', [
            'name'           => trim((string) input('name')),
            'contact_person' => trim((string) input('contact_person')),
            'phone'          => trim((string) input('phone')),
            'email'          => trim((string) input('email')),
            'address'        => trim((string) input('address')),
            'created_at'     => now(),
        ]);
        flash('success', 'Supplier added.');
        redirect('admin/suppliers');
    }

    public function purchases(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT p.*, s.name AS supplier_name FROM purchases p LEFT JOIN suppliers s ON s.id = p.supplier_id ORDER BY p.id DESC');
        $suppliers = Database::fetchAll('SELECT * FROM suppliers ORDER BY name');
        $products = Database::fetchAll('SELECT id, name, buying_price FROM products ORDER BY name');
        View::render('admin/purchases', compact('rows', 'suppliers', 'products') + ['title' => 'Purchases'], 'admin');
    }

    public function purchaseSave(): void
    {
        csrf_verify();
        require_login('admin');
        $pid = (int) input('product_id');
        $qty = (int) input('quantity');
        $cost = (float) input('unit_cost');
        $id = Database::insert('purchases', [
            'code'         => generate_code('PO-', 'purchases', 'code'),
            'supplier_id'  => (int) input('supplier_id') ?: null,
            'total'        => $qty * $cost,
            'status'       => 'received',
            'purchased_at' => input('purchased_at') ?: today(),
            'notes'        => (string) input('notes'),
            'created_at'   => now(),
        ]);
        Database::insert('purchase_items', [
            'purchase_id' => $id,
            'product_id'  => $pid,
            'quantity'    => $qty,
            'unit_cost'   => $cost,
        ]);
        Database::execute('UPDATE products SET stock = stock + ?, buying_price = ? WHERE id = ?', [$qty, $cost, $pid]);
        Database::insert('inventory_transactions', [
            'product_id' => $pid, 'type' => 'in', 'quantity' => $qty,
            'reference' => 'PO', 'note' => 'Purchase', 'user_id' => Auth::id(), 'created_at' => now(),
        ]);
        flash('success', 'Purchase recorded and stock increased.');
        redirect('admin/purchases');
    }
}
