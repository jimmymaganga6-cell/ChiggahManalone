<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$uri = current_url_path();
if ($uri === '/install.php' || $uri === '/install') {
    require __DIR__ . '/install.php';
    exit;
}

try {
    Database::boot();
} catch (Throwable $e) {
    if (!is_file(ROOT . '/storage/installed.lock')) {
        header('Location: ' . BASE_URL . '/install.php');
        exit;
    }
    http_response_code(500);
    echo 'Database connection failed. Check config/database.php';
    exit;
}

$router = new Router();

$router->get('/', 'PublicController@home');
$router->get('/about', 'PublicController@about');
$router->get('/services', 'PublicController@services');
$router->get('/services/{slug}', 'PublicController@service');
$router->get('/projects', 'PublicController@portfolio');
$router->get('/projects/{slug}', 'PublicController@portfolioShow');
$router->get('/blog', 'PublicController@blog');
$router->get('/blog/{slug}', 'PublicController@blogShow');
$router->get('/contact', 'PublicController@contact');
$router->post('/contact', 'PublicController@contactSubmit');
$router->get('/book-service', 'PublicController@book');
$router->post('/book-service', 'PublicController@bookSubmit');
$router->get('/track-repair', 'PublicController@trackRepair');
$router->post('/track-repair', 'PublicController@trackRepair');

$router->get('/quote', 'QuoteController@create');
$router->post('/quote', 'QuoteController@store');
$router->get('/website-request', 'QuoteController@website');
$router->post('/website-request', 'QuoteController@websiteStore');
$router->get('/app-request', 'QuoteController@app');
$router->post('/app-request', 'QuoteController@appStore');

$router->get('/products', 'ShopController@index');
$router->get('/products/{slug}', 'ShopController@category');
$router->get('/shop', 'ShopController@index');
$router->get('/shop/{slug}', 'ShopController@show');
$router->get('/wishlist', 'ShopController@wishlist');
$router->post('/wishlist/toggle', 'ShopController@wishlistToggle');
$router->get('/cart', 'ShopController@cart');
$router->post('/cart/add', 'ShopController@add');
$router->post('/cart/update', 'ShopController@update');
$router->post('/cart/remove', 'ShopController@remove');
$router->get('/checkout', 'ShopController@checkout');
$router->post('/checkout', 'ShopController@placeOrder');

$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@registerForm');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

$router->get('/account', 'CustomerController@dashboard');
$router->get('/account/profile', 'CustomerController@profile');
$router->post('/account/profile', 'CustomerController@profileSave');
$router->get('/account/orders', 'CustomerController@orders');
$router->get('/account/orders/{id}', 'CustomerController@orderShow');
$router->get('/account/repairs', 'CustomerController@repairs');
$router->get('/account/repairs/{id}', 'CustomerController@repairShow');
$router->get('/account/projects', 'CustomerController@projects');
$router->get('/account/projects/{id}', 'CustomerController@projectShow');
$router->get('/account/services', 'CustomerController@services');
$router->get('/account/quotations', 'CustomerController@quotations');
$router->get('/account/invoices', 'CustomerController@invoices');
$router->get('/account/invoices/{id}', 'CustomerController@invoiceShow');
$router->get('/account/payments', 'CustomerController@payments');
$router->get('/account/downloads', 'CustomerController@downloads');
$router->get('/account/support', 'CustomerController@support');
$router->post('/account/support', 'CustomerController@supportStore');
$router->get('/account/support/{id}', 'CustomerController@supportShow');
$router->post('/account/support/{id}', 'CustomerController@supportReply');
$router->get('/account/notifications', 'CustomerController@notifications');

$router->get('/admin', 'AdminDashboardController@index');
$router->get('/admin/pos', 'AdminSalesController@pos');
$router->post('/admin/pos', 'AdminSalesController@posSale');

$router->get('/admin/products', 'AdminCatalogController@products');
$router->get('/admin/products/create', 'AdminCatalogController@productForm');
$router->post('/admin/products/create', 'AdminCatalogController@productSave');
$router->get('/admin/products/{id}/edit', 'AdminCatalogController@productForm');
$router->post('/admin/products/{id}/edit', 'AdminCatalogController@productSave');
$router->post('/admin/products/{id}/delete', 'AdminCatalogController@productDelete');
$router->get('/admin/inventory', 'AdminCatalogController@inventory');
$router->post('/admin/inventory', 'AdminCatalogController@inventoryAdjust');
$router->get('/admin/suppliers', 'AdminCatalogController@suppliers');
$router->post('/admin/suppliers', 'AdminCatalogController@supplierSave');
$router->get('/admin/purchases', 'AdminCatalogController@purchases');
$router->post('/admin/purchases', 'AdminCatalogController@purchaseSave');

$router->get('/admin/orders', 'AdminSalesController@orders');
$router->get('/admin/orders/{id}', 'AdminSalesController@orderShow');
$router->post('/admin/orders/{id}', 'AdminSalesController@orderUpdate');
$router->get('/admin/customers', 'AdminPeopleController@customers');
$router->get('/admin/customers/{id}', 'AdminPeopleController@customerShow');
$router->get('/admin/employees', 'AdminPeopleController@employees');
$router->post('/admin/employees', 'AdminPeopleController@employeeSave');

$router->get('/admin/repairs', 'AdminOpsController@repairs');
$router->get('/admin/repairs/create', 'AdminOpsController@repairForm');
$router->post('/admin/repairs/create', 'AdminOpsController@repairSave');
$router->get('/admin/repairs/{id}', 'AdminOpsController@repairShow');
$router->post('/admin/repairs/{id}', 'AdminOpsController@repairUpdate');

$router->get('/admin/projects', 'AdminOpsController@projects');
$router->get('/admin/projects/create', 'AdminOpsController@projectForm');
$router->post('/admin/projects/create', 'AdminOpsController@projectSave');
$router->get('/admin/projects/{id}', 'AdminOpsController@projectShow');
$router->post('/admin/projects/{id}', 'AdminOpsController@projectUpdate');
$router->post('/admin/projects/{id}/task', 'AdminOpsController@taskAdd');

$router->get('/admin/website-requests', 'AdminOpsController@websiteRequests');
$router->post('/admin/website-requests/{id}/convert', 'AdminOpsController@convertWebsite');

$router->get('/admin/networking', 'AdminOpsController@networks');
$router->get('/admin/networking/create', 'AdminOpsController@networkForm');
$router->post('/admin/networking/create', 'AdminOpsController@networkSave');
$router->get('/admin/networking/{id}', 'AdminOpsController@networkShow');
$router->post('/admin/networking/{id}', 'AdminOpsController@networkUpdate');

$router->get('/admin/cctv', 'AdminOpsController@cctv');
$router->get('/admin/cctv/create', 'AdminOpsController@cctvForm');
$router->post('/admin/cctv/create', 'AdminOpsController@cctvSave');
$router->get('/admin/cctv/{id}', 'AdminOpsController@cctvShow');
$router->post('/admin/cctv/{id}', 'AdminOpsController@cctvUpdate');

$router->get('/admin/service-requests', 'AdminOpsController@serviceRequests');
$router->post('/admin/service-requests/{id}', 'AdminOpsController@serviceUpdate');

$router->get('/admin/quotations', 'AdminFinanceController@quotations');
$router->get('/admin/quotations/{id}', 'AdminFinanceController@quotationShow');
$router->post('/admin/quotations/{id}', 'AdminFinanceController@quotationUpdate');

$router->get('/admin/invoices', 'AdminFinanceController@invoices');
$router->get('/admin/invoices/create', 'AdminFinanceController@invoiceForm');
$router->post('/admin/invoices/create', 'AdminFinanceController@invoiceSave');
$router->get('/admin/invoices/{id}', 'AdminFinanceController@invoiceShow');
$router->post('/admin/invoices/{id}/pay', 'AdminFinanceController@invoicePay');

$router->get('/admin/payments', 'AdminFinanceController@payments');
$router->post('/admin/payments', 'AdminFinanceController@paymentSave');
$router->get('/admin/expenses', 'AdminFinanceController@expenses');
$router->post('/admin/expenses', 'AdminFinanceController@expenseSave');
$router->get('/admin/reports', 'AdminFinanceController@reports');

$router->get('/admin/support', 'AdminSupportController@index');
$router->get('/admin/support/{id}', 'AdminSupportController@show');
$router->post('/admin/support/{id}', 'AdminSupportController@reply');

$router->get('/admin/blog', 'AdminSupportController@blog');
$router->post('/admin/blog', 'AdminSupportController@blogSave');
$router->get('/admin/portfolio', 'AdminSupportController@portfolio');
$router->post('/admin/portfolio', 'AdminSupportController@portfolioSave');
$router->get('/admin/settings', 'AdminDashboardController@settings');
$router->post('/admin/settings', 'AdminDashboardController@settingsSave');
$router->get('/admin/notifications', 'AdminDashboardController@notifications');

$router->dispatch();
