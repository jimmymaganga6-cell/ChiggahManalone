SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS ticket_messages;
DROP TABLE IF EXISTS support_tickets;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS expenses;
DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS invoice_items;
DROP TABLE IF EXISTS invoices;
DROP TABLE IF EXISTS quotation_items;
DROP TABLE IF EXISTS quotations;
DROP TABLE IF EXISTS cctv_projects;
DROP TABLE IF EXISTS network_projects;
DROP TABLE IF EXISTS project_communications;
DROP TABLE IF EXISTS project_documents;
DROP TABLE IF EXISTS project_milestones;
DROP TABLE IF EXISTS project_tasks;
DROP TABLE IF EXISTS project_payments;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS website_requests;
DROP TABLE IF EXISTS service_requests;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS repair_status_logs;
DROP TABLE IF EXISTS repair_parts;
DROP TABLE IF EXISTS repair_payments;
DROP TABLE IF EXISTS repairs;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS purchase_items;
DROP TABLE IF EXISTS purchases;
DROP TABLE IF EXISTS suppliers;
DROP TABLE IF EXISTS inventory_transactions;
DROP TABLE IF EXISTS product_images;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS brands;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS blog_posts;
DROP TABLE IF EXISTS portfolio_items;
DROP TABLE IF EXISTS settings;

CREATE TABLE settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(120) UNIQUE NOT NULL,
  setting_value TEXT,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) UNIQUE NOT NULL,
  phone VARCHAR(40) DEFAULT '',
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL DEFAULT 'customer',
  avatar VARCHAR(255) DEFAULT '',
  status ENUM('active','inactive','suspended') DEFAULT 'active',
  last_login DATETIME NULL,
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  company VARCHAR(180) DEFAULT '',
  address VARCHAR(255) DEFAULT '',
  city VARCHAR(100) DEFAULT '',
  notes TEXT,
  created_at DATETIME,
  CONSTRAINT fk_cust_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  employee_code VARCHAR(30) UNIQUE,
  job_title VARCHAR(120) DEFAULT '',
  department VARCHAR(80) DEFAULT '',
  salary DECIMAL(14,2) DEFAULT 0,
  hire_date DATE NULL,
  created_at DATETIME,
  CONSTRAINT fk_emp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) UNIQUE NOT NULL,
  parent_id INT NULL,
  icon VARCHAR(20) DEFAULT '',
  description TEXT,
  sort_order INT DEFAULT 0,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE brands (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) UNIQUE NOT NULL,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  slug VARCHAR(220) UNIQUE NOT NULL,
  brand_id INT NULL,
  category_id INT NULL,
  model VARCHAR(120) DEFAULT '',
  sku VARCHAR(80) UNIQUE,
  serial_number VARCHAR(120) DEFAULT '',
  buying_price DECIMAL(14,2) DEFAULT 0,
  selling_price DECIMAL(14,2) DEFAULT 0,
  discount DECIMAL(8,2) DEFAULT 0,
  stock INT DEFAULT 0,
  low_stock INT DEFAULT 5,
  warranty VARCHAR(80) DEFAULT '',
  specifications TEXT,
  description TEXT,
  image VARCHAR(255) DEFAULT '',
  is_featured TINYINT(1) DEFAULT 0,
  status ENUM('active','inactive','out_of_stock') DEFAULT 'active',
  created_at DATETIME,
  updated_at DATETIME,
  CONSTRAINT fk_prod_brand FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL,
  CONSTRAINT fk_prod_cat FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE product_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  path VARCHAR(255) NOT NULL,
  created_at DATETIME,
  CONSTRAINT fk_pimg FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE inventory_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  type ENUM('in','out','adjust') NOT NULL,
  quantity INT NOT NULL,
  reference VARCHAR(80) DEFAULT '',
  note VARCHAR(255) DEFAULT '',
  user_id INT NULL,
  created_at DATETIME,
  CONSTRAINT fk_inv_prod FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE suppliers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL,
  contact_person VARCHAR(120) DEFAULT '',
  phone VARCHAR(40) DEFAULT '',
  email VARCHAR(160) DEFAULT '',
  address VARCHAR(255) DEFAULT '',
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE purchases (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  supplier_id INT NULL,
  total DECIMAL(14,2) DEFAULT 0,
  status ENUM('pending','received','cancelled') DEFAULT 'pending',
  purchased_at DATE,
  notes TEXT,
  created_at DATETIME,
  CONSTRAINT fk_pur_sup FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE purchase_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  purchase_id INT NOT NULL,
  product_id INT NULL,
  quantity INT NOT NULL,
  unit_cost DECIMAL(14,2) DEFAULT 0,
  CONSTRAINT fk_puri_pur FOREIGN KEY (purchase_id) REFERENCES purchases(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  customer_id INT NULL,
  user_id INT NULL,
  subtotal DECIMAL(14,2) DEFAULT 0,
  discount DECIMAL(14,2) DEFAULT 0,
  tax DECIMAL(14,2) DEFAULT 0,
  shipping DECIMAL(14,2) DEFAULT 0,
  total DECIMAL(14,2) DEFAULT 0,
  status ENUM('pending','confirmed','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  payment_status ENUM('unpaid','partial','paid','refunded') DEFAULT 'unpaid',
  payment_method VARCHAR(40) DEFAULT '',
  shipping_address TEXT,
  notes TEXT,
  created_at DATETIME,
  updated_at DATETIME,
  CONSTRAINT fk_ord_cust FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(200),
  quantity INT NOT NULL,
  unit_price DECIMAL(14,2) DEFAULT 0,
  total DECIMAL(14,2) DEFAULT 0,
  CONSTRAINT fk_oi_ord FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  customer_id INT NULL,
  order_id INT NULL,
  invoice_id INT NULL,
  repair_id INT NULL,
  project_id INT NULL,
  amount DECIMAL(14,2) NOT NULL,
  method ENUM('cash','mobile_money','bank','card','online') DEFAULT 'cash',
  status ENUM('pending','paid','partial','failed','refunded') DEFAULT 'paid',
  reference VARCHAR(120) DEFAULT '',
  notes VARCHAR(255) DEFAULT '',
  paid_at DATETIME,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE repairs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_number VARCHAR(30) UNIQUE NOT NULL,
  customer_id INT NULL,
  customer_name VARCHAR(150),
  phone VARCHAR(40),
  device_type ENUM('computer','phone','laptop','printer','other') DEFAULT 'computer',
  brand VARCHAR(80) DEFAULT '',
  model VARCHAR(120) DEFAULT '',
  serial_imei VARCHAR(120) DEFAULT '',
  problem TEXT,
  accessories_received VARCHAR(255) DEFAULT '',
  device_condition VARCHAR(255) DEFAULT '',
  technician_id INT NULL,
  estimated_cost DECIMAL(14,2) DEFAULT 0,
  actual_cost DECIMAL(14,2) DEFAULT 0,
  status VARCHAR(40) DEFAULT 'received',
  notes TEXT,
  received_at DATETIME,
  completed_at DATETIME NULL,
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE repair_parts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  repair_id INT NOT NULL,
  product_id INT NULL,
  part_name VARCHAR(160),
  quantity INT DEFAULT 1,
  cost DECIMAL(14,2) DEFAULT 0,
  CONSTRAINT fk_rp_rep FOREIGN KEY (repair_id) REFERENCES repairs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE repair_status_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  repair_id INT NOT NULL,
  status VARCHAR(40) NOT NULL,
  note VARCHAR(255) DEFAULT '',
  user_id INT NULL,
  created_at DATETIME,
  CONSTRAINT fk_rsl FOREIGN KEY (repair_id) REFERENCES repairs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  slug VARCHAR(180) UNIQUE,
  icon VARCHAR(10) DEFAULT '',
  short_description VARCHAR(255),
  description TEXT,
  category VARCHAR(40) DEFAULT 'general',
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE service_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  customer_id INT NULL,
  name VARCHAR(150),
  phone VARCHAR(40),
  email VARCHAR(160),
  service_type VARCHAR(80),
  preferred_date DATE NULL,
  message TEXT,
  status VARCHAR(40) DEFAULT 'pending',
  assigned_to INT NULL,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE website_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  customer_id INT NULL,
  client_name VARCHAR(150),
  company VARCHAR(160) DEFAULT '',
  phone VARCHAR(40),
  email VARCHAR(160),
  website_type VARCHAR(80),
  features TEXT,
  domain_required TINYINT(1) DEFAULT 0,
  hosting_required TINYINT(1) DEFAULT 0,
  budget DECIMAL(14,2) DEFAULT 0,
  deadline DATE NULL,
  status VARCHAR(40) DEFAULT 'new',
  project_id INT NULL,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  type ENUM('software','web','mobile','desktop') DEFAULT 'software',
  client_id INT NULL,
  name VARCHAR(200) NOT NULL,
  requirements TEXT,
  budget DECIMAL(14,2) DEFAULT 0,
  start_date DATE NULL,
  deadline DATE NULL,
  developer_id INT NULL,
  status VARCHAR(40) DEFAULT 'inquiry',
  progress INT DEFAULT 0,
  platform VARCHAR(80) DEFAULT '',
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE project_tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  assigned_to INT NULL,
  status VARCHAR(40) DEFAULT 'todo',
  due_date DATE NULL,
  created_at DATETIME,
  CONSTRAINT fk_pt_proj FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE project_milestones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  due_date DATE NULL,
  status VARCHAR(40) DEFAULT 'pending',
  created_at DATETIME,
  CONSTRAINT fk_pm_proj FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE project_documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  title VARCHAR(200),
  file_path VARCHAR(255),
  created_at DATETIME,
  CONSTRAINT fk_pd_proj FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE project_communications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  user_id INT NULL,
  message TEXT,
  created_at DATETIME,
  CONSTRAINT fk_pc_proj FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE project_payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  amount DECIMAL(14,2) DEFAULT 0,
  note VARCHAR(255) DEFAULT '',
  paid_at DATETIME,
  created_at DATETIME,
  CONSTRAINT fk_pp_proj FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE network_projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  customer_id INT NULL,
  client_name VARCHAR(150),
  location VARCHAR(200),
  service_type VARCHAR(80),
  network_type VARCHAR(80) DEFAULT '',
  number_of_devices INT DEFAULT 0,
  router VARCHAR(120) DEFAULT '',
  switches VARCHAR(120) DEFAULT '',
  access_points VARCHAR(120) DEFAULT '',
  cables VARCHAR(120) DEFAULT '',
  technician_id INT NULL,
  installation_cost DECIMAL(14,2) DEFAULT 0,
  maintenance TEXT,
  status VARCHAR(40) DEFAULT 'survey',
  notes TEXT,
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE cctv_projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  customer_id INT NULL,
  client_name VARCHAR(150),
  location VARCHAR(200),
  number_of_cameras INT DEFAULT 0,
  camera_type VARCHAR(80) DEFAULT '',
  dvr_nvr VARCHAR(80) DEFAULT '',
  storage VARCHAR(80) DEFAULT '',
  cabling VARCHAR(80) DEFAULT '',
  installation_cost DECIMAL(14,2) DEFAULT 0,
  technician_id INT NULL,
  installation_date DATE NULL,
  warranty VARCHAR(80) DEFAULT '',
  maintenance TEXT,
  status VARCHAR(40) DEFAULT 'site_survey',
  notes TEXT,
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE quotations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  customer_id INT NULL,
  name VARCHAR(150),
  phone VARCHAR(40),
  email VARCHAR(160),
  service_type VARCHAR(80),
  requirements TEXT,
  subtotal DECIMAL(14,2) DEFAULT 0,
  discount DECIMAL(14,2) DEFAULT 0,
  tax DECIMAL(14,2) DEFAULT 0,
  total DECIMAL(14,2) DEFAULT 0,
  status VARCHAR(40) DEFAULT 'new',
  valid_until DATE NULL,
  converted_type VARCHAR(40) DEFAULT '',
  converted_id INT NULL,
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE quotation_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  quotation_id INT NOT NULL,
  description VARCHAR(255),
  quantity INT DEFAULT 1,
  unit_price DECIMAL(14,2) DEFAULT 0,
  total DECIMAL(14,2) DEFAULT 0,
  CONSTRAINT fk_qi FOREIGN KEY (quotation_id) REFERENCES quotations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE invoices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) UNIQUE,
  customer_id INT NULL,
  order_id INT NULL,
  repair_id INT NULL,
  project_id INT NULL,
  subtotal DECIMAL(14,2) DEFAULT 0,
  discount DECIMAL(14,2) DEFAULT 0,
  tax DECIMAL(14,2) DEFAULT 0,
  total DECIMAL(14,2) DEFAULT 0,
  amount_paid DECIMAL(14,2) DEFAULT 0,
  status ENUM('unpaid','partial','paid','cancelled') DEFAULT 'unpaid',
  due_date DATE NULL,
  notes TEXT,
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE invoice_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT NOT NULL,
  description VARCHAR(255),
  quantity INT DEFAULT 1,
  unit_price DECIMAL(14,2) DEFAULT 0,
  total DECIMAL(14,2) DEFAULT 0,
  CONSTRAINT fk_ii FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE support_tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_number VARCHAR(30) UNIQUE,
  customer_id INT NULL,
  user_id INT NULL,
  subject VARCHAR(200) NOT NULL,
  description TEXT,
  priority ENUM('low','medium','high','urgent') DEFAULT 'medium',
  assigned_to INT NULL,
  status VARCHAR(40) DEFAULT 'open',
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ticket_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  user_id INT NULL,
  message TEXT,
  attachment VARCHAR(255) DEFAULT '',
  created_at DATETIME,
  CONSTRAINT fk_tm FOREIGN KEY (ticket_id) REFERENCES support_tickets(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(180),
  message TEXT,
  link VARCHAR(255) DEFAULT '',
  is_read TINYINT(1) DEFAULT 0,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NULL,
  customer_id INT NULL,
  name VARCHAR(120),
  rating INT DEFAULT 5,
  comment TEXT,
  status ENUM('pending','published') DEFAULT 'published',
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(80),
  description VARCHAR(255),
  amount DECIMAL(14,2) NOT NULL,
  expense_date DATE,
  created_by INT NULL,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(80),
  entity VARCHAR(80),
  entity_id INT NULL,
  ip_address VARCHAR(60),
  user_agent VARCHAR(255),
  meta TEXT,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE blog_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) UNIQUE,
  excerpt TEXT,
  body TEXT,
  image VARCHAR(255) DEFAULT '',
  status ENUM('draft','published') DEFAULT 'published',
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE portfolio_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(220) UNIQUE,
  category VARCHAR(80),
  client VARCHAR(120) DEFAULT '',
  summary TEXT,
  description TEXT,
  image VARCHAR(255) DEFAULT '',
  year VARCHAR(10) DEFAULT '',
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
