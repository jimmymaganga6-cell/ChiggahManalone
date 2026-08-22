<?php
declare(strict_types=1);

class ShopController
{
    public function index(): void
    {
        $this->catalog(null);
    }

    public function category(string $slug): void
    {
        $this->catalog($slug);
    }

    private function catalog(?string $slug): void
    {
        $categories = Database::fetchAll('SELECT * FROM categories ORDER BY sort_order, name');
        $brands = Database::fetchAll('SELECT * FROM brands ORDER BY name');
        $where = 'p.status = ?';
        $params = ['active'];
        $category = null;
        $q = trim((string) input('q', ''));
        $brandId = (int) input('brand', 0);
        $sort = (string) input('sort', 'featured');

        if (!$slug && input('cat')) {
            $slug = (string) input('cat');
        }
        if ($slug) {
            $category = Database::fetch('SELECT * FROM categories WHERE slug = ?', [$slug]);
            if ($category) {
                $where .= ' AND p.category_id = ?';
                $params[] = $category['id'];
            }
        }
        if ($q !== '') {
            $where .= ' AND (p.name LIKE ? OR p.model LIKE ? OR p.sku LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        if ($brandId) {
            $where .= ' AND p.brand_id = ?';
            $params[] = $brandId;
        }

        $order = 'p.is_featured DESC, p.id DESC';
        if ($sort === 'price_asc') {
            $order = 'p.selling_price ASC';
        } elseif ($sort === 'price_desc') {
            $order = 'p.selling_price DESC';
        } elseif ($sort === 'name') {
            $order = 'p.name ASC';
        } elseif ($sort === 'sale') {
            $where .= ' AND p.discount > 0';
            $order = 'p.discount DESC, p.id DESC';
        } elseif ($sort === 'new') {
            $order = 'p.id DESC';
        }

        $sql = "SELECT p.*, b.name AS brand_name, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN brands b ON b.id = p.brand_id
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE $where ORDER BY $order";
        $page = paginate($sql, $params, 12);
        View::render('shop/index', [
            'title'      => $category['name'] ?? 'Shop',
            'categories' => $categories,
            'brands'     => $brands,
            'category'   => $category,
            'page'       => $page,
            'q'          => $q,
            'brandId'    => $brandId,
            'sort'       => $sort,
        ]);
    }

    public function show(string $slug): void
    {
        $product = Database::fetch("SELECT p.*, b.name AS brand_name, c.name AS category_name, c.slug AS category_slug
            FROM products p
            LEFT JOIN brands b ON b.id = p.brand_id
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.slug = ?", [$slug]);
        if (!$product) {
            http_response_code(404);
            View::render('public/404', ['title' => 'Not found']);
            return;
        }
        $related = Database::fetchAll("SELECT p.*, b.name AS brand_name, c.name AS category_name, c.slug AS category_slug FROM products p
            LEFT JOIN brands b ON b.id = p.brand_id
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.category_id = ? AND p.id != ? AND p.status = 'active' LIMIT 4", [$product['category_id'], $product['id']]);
        View::render('shop/show', compact('product', 'related') + ['title' => $product['name']]);
    }

    public function cart(): void
    {
        View::render('shop/cart', ['title' => 'Cart', 'items' => cart(), 'total' => cart_total()]);
    }

    public function wishlist(): void
    {
        $ids = array_keys(wishlist());
        $products = [];
        if ($ids) {
            $in = implode(',', array_map('intval', $ids));
            $products = Database::fetchAll("SELECT p.*, b.name AS brand_name, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN brands b ON b.id = p.brand_id
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.id IN ($in)");
        }
        View::render('shop/wishlist', ['title' => 'Wishlist', 'products' => $products]);
    }

    public function wishlistToggle(): void
    {
        csrf_verify();
        $id = (int) input('product_id');
        if ($id < 1) {
            redirect('shop');
        }
        $_SESSION['wishlist'] = wishlist();
        if (isset($_SESSION['wishlist'][$id])) {
            unset($_SESSION['wishlist'][$id]);
        } else {
            $_SESSION['wishlist'][$id] = 1;
        }
        $back = $_SERVER['HTTP_REFERER'] ?? url('wishlist');
        header('Location: ' . $back);
        exit;
    }

    public function add(): void
    {
        csrf_verify();
        $id = (int) input('product_id');
        $qty = max(1, (int) input('qty', 1));
        $p = Database::fetch('SELECT * FROM products WHERE id = ?', [$id]);
        if (!$p) {
            flash('error', 'Product not found.');
            redirect('shop');
        }
        $price = (float) $p['selling_price'] - (float) $p['discount'];
        $_SESSION['cart'] = cart();
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                'id'    => $id,
                'name'  => $p['name'],
                'sku'   => $p['sku'],
                'price' => $price,
                'qty'   => $qty,
                'image' => $p['image'],
                'slug'  => $p['slug'],
            ];
        }
        flash('success', $p['name'] . ' added to cart.');
        $back = $_SERVER['HTTP_REFERER'] ?? url('cart');
        header('Location: ' . $back);
        exit;
    }

    public function update(): void
    {
        csrf_verify();
        $id = (int) input('product_id');
        $qty = max(0, (int) input('qty', 1));
        if ($qty === 0) {
            unset($_SESSION['cart'][$id]);
        } elseif (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }
        $wantsJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')
            || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
        if ($wantsJson) {
            json_response([
                'ok'     => true,
                'count'  => cart_count(),
                'total'  => cart_total(),
                'line'   => isset($_SESSION['cart'][$id]) ? ((float) $_SESSION['cart'][$id]['price'] * (int) $_SESSION['cart'][$id]['qty']) : 0,
                'removed'=> $qty === 0,
            ]);
        }
        redirect('cart');
    }

    public function remove(): void
    {
        csrf_verify();
        unset($_SESSION['cart'][(int) input('product_id')]);
        redirect('cart');
    }

    public function checkout(): void
    {
        if (!Auth::check()) {
            flash('error', 'Please sign in or create an account before checkout. Your order is saved to your account so you can view it under My Orders.');
            $_SESSION['_intended'] = url('checkout');
            redirect('login');
        }
        if (!cart()) {
            flash('error', 'Your cart is empty.');
            redirect('shop');
        }
        $customerId = Auth::ensureCustomer();
        $customer = $customerId ? Database::fetch('SELECT * FROM customers WHERE id = ?', [$customerId]) : null;
        View::render('shop/checkout', [
            'title'    => 'Checkout',
            'items'    => cart(),
            'total'    => cart_total(),
            'user'     => Auth::user(),
            'customer' => $customer,
        ]);
    }

    public function placeOrder(): void
    {
        csrf_verify();
        if (!Auth::check()) {
            flash('error', 'Please sign in or create an account before checkout.');
            $_SESSION['_intended'] = url('checkout');
            redirect('login');
        }
        if (!cart()) {
            redirect('shop');
        }
        $name = trim((string) input('name'));
        $phone = trim((string) input('phone'));
        $email = trim((string) input('email'));
        $address = trim((string) input('address'));
        $method = (string) input('payment_method', 'cash');

        $customerId = Auth::ensureCustomer();
        if (!$customerId) {
            flash('error', 'Your customer profile could not be created. Please try again.');
            redirect('checkout');
        }

        $subtotal = cart_total();
        $taxRate = (float) app_config('tax_rate', 18);
        $tax = round($subtotal * $taxRate / 100, 2);
        $total = $subtotal + $tax;

        $orderId = Database::insert('orders', [
            'code'             => generate_code('ORD-', 'orders', 'code'),
            'customer_id'      => $customerId,
            'user_id'          => Auth::id(),
            'subtotal'         => $subtotal,
            'tax'              => $tax,
            'total'            => $total,
            'status'           => 'pending',
            'payment_status'   => $method === 'cash' ? 'unpaid' : 'pending',
            'payment_method'   => $method,
            'shipping_address' => $address . "\n" . $name . ' ' . $phone,
            'notes'            => '',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        foreach (cart() as $item) {
            Database::insert('order_items', [
                'order_id'     => $orderId,
                'product_id'   => $item['id'],
                'product_name' => $item['name'],
                'quantity'     => $item['qty'],
                'unit_price'   => $item['price'],
                'total'        => $item['price'] * $item['qty'],
            ]);
            Database::execute('UPDATE products SET stock = stock - ? WHERE id = ?', [$item['qty'], $item['id']]);
            Database::insert('inventory_transactions', [
                'product_id' => $item['id'],
                'type'       => 'out',
                'quantity'   => $item['qty'],
                'reference'  => 'ORD',
                'note'       => 'Web order',
                'user_id'    => Auth::id(),
                'created_at' => now(),
            ]);
        }

        $invId = Database::insert('invoices', [
            'code'        => generate_code('CM-', 'invoices', 'code'),
            'customer_id' => $customerId,
            'order_id'    => $orderId,
            'subtotal'    => $subtotal,
            'tax'         => $tax,
            'total'       => $total,
            'amount_paid' => 0,
            'status'      => 'unpaid',
            'due_date'    => today(),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        foreach (cart() as $item) {
            Database::insert('invoice_items', [
                'invoice_id'  => $invId,
                'description' => $item['name'],
                'quantity'    => $item['qty'],
                'unit_price'  => $item['price'],
                'total'       => $item['price'] * $item['qty'],
            ]);
        }

        $_SESSION['cart'] = [];
        audit('order.create', 'orders', $orderId);
        $order = Database::fetch('SELECT code FROM orders WHERE id = ?', [$orderId]);
        flash('success', 'Order ' . ($order['code'] ?? '') . ' placed. Our sales team will confirm payment and delivery.');
        redirect('account/orders/' . $orderId);
    }
}
