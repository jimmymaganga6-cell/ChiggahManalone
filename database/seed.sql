INSERT INTO settings (setting_key, setting_value, updated_at) VALUES
('name', 'CHIGGAH MANALONE', NOW()),
('legal_name', 'Chiggah Manalone Technology Solutions', NOW()),
('tagline', 'Hardware & Software Solutions', NOW()),
('slogan', 'Technology Solutions That Power Your Business.', NOW()),
('phone', '+255 700 000 000', NOW()),
('email', 'info@chiggahmanalone.co.tz', NOW()),
('address', 'Dar es Salaam, Tanzania', NOW()),
('tax_rate', '18', NOW()),
('currency', 'TZS', NOW());

INSERT INTO users (name, email, phone, password, role, status, created_at, updated_at) VALUES
('System Administrator', 'admin@chiggahmanalone.co.tz', '+255 700 000 001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 'active', NOW(), NOW()),
('Amina Mwinyi', 'manager@chiggahmanalone.co.tz', '+255 700 000 002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', 'active', NOW(), NOW()),
('Joseph Cashier', 'cashier@chiggahmanalone.co.tz', '+255 700 000 003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier', 'active', NOW(), NOW()),
('Hassan Repair', 'repair@chiggahmanalone.co.tz', '+255 700 000 004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'repair_technician', 'active', NOW(), NOW()),
('Neema Developer', 'dev@chiggahmanalone.co.tz', '+255 700 000 005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'software_developer', 'active', NOW(), NOW()),
('Demo Customer', 'customer@demo.com', '+255 712 000 111', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active', NOW(), NOW());

INSERT INTO employees (user_id, employee_code, job_title, department, salary, hire_date, created_at) VALUES
(1, 'EMP-000001', 'Super Administrator', 'Management', 0, '2022-01-10', NOW()),
(2, 'EMP-000002', 'Operations Manager', 'Management', 1800000, '2023-03-01', NOW()),
(3, 'EMP-000003', 'Cashier', 'Sales', 700000, '2024-02-12', NOW()),
(4, 'EMP-000004', 'Repair Technician', 'Workshop', 900000, '2023-08-20', NOW()),
(5, 'EMP-000005', 'Software Developer', 'Development', 1500000, '2023-05-15', NOW());

INSERT INTO customers (user_id, company, address, city, created_at) VALUES
(6, 'Demo Traders Ltd', 'Kariakoo, Uhuru Street', 'Dar es Salaam', NOW());

INSERT INTO categories (name, slug, icon, description, sort_order, created_at) VALUES
('Laptops', 'laptops', '💻', 'Business and personal laptops', 1, NOW()),
('Phones', 'phones', '📱', 'Smartphones and feature phones', 2, NOW()),
('Desktop PCs', 'desktop-pcs', '🖥️', 'Ready-built and custom desktops', 3, NOW()),
('Printers', 'printers', '🖨️', 'Inkjet and laser printers', 4, NOW()),
('Accessories', 'accessories', '🎧', 'Cables, bags and extras', 5, NOW()),
('RAM', 'ram', '🧠', 'Desktop and laptop memory', 6, NOW()),
('SSD', 'ssd', '⚡', 'Solid state drives', 7, NOW()),
('HDD', 'hdd', '💾', 'Hard disk drives', 8, NOW()),
('Chargers', 'chargers', '🔌', 'Laptop and phone chargers', 9, NOW()),
('Keyboards', 'keyboards', '⌨️', 'Wired and wireless keyboards', 10, NOW()),
('Mouse', 'mouse', '🖱️', 'Office and gaming mice', 11, NOW()),
('Networking', 'networking', '🌐', 'Routers, switches and cabling', 12, NOW()),
('Routers', 'routers', '📡', 'Wireless routers', 13, NOW()),
('Switches', 'switches', '🔀', 'Network switches', 14, NOW()),
('CCTV', 'cctv', '📹', 'Cameras, DVR and NVR kits', 15, NOW()),
('Other Electronics', 'other-electronics', '⚙️', 'Other hardware and electronics', 16, NOW());

INSERT INTO brands (name, slug, created_at) VALUES
('HP', 'hp', NOW()),
('Dell', 'dell', NOW()),
('Lenovo', 'lenovo', NOW()),
('Apple', 'apple', NOW()),
('Samsung', 'samsung', NOW()),
('Tecno', 'tecno', NOW()),
('Infinix', 'infinix', NOW()),
('Canon', 'canon', NOW()),
('Epson', 'epson', NOW()),
('TP-Link', 'tp-link', NOW()),
('Hikvision', 'hikvision', NOW()),
('Dahua', 'dahua', NOW()),
('Kingston', 'kingston', NOW()),
('Western Digital', 'western-digital', NOW()),
('Logitech', 'logitech', NOW());

INSERT INTO products (name, slug, brand_id, category_id, model, sku, serial_number, buying_price, selling_price, discount, stock, low_stock, warranty, specifications, description, is_featured, status, created_at, updated_at) VALUES
('HP ProBook 450 G10', 'hp-probook-450-g10', 1, 1, '450 G10', 'LAP-HP-450', '', 1450000, 1850000, 0, 8, 3, '12 months', 'Intel Core i5-1335U | 16GB RAM | 512GB SSD | 15.6\" FHD | Windows 11 Pro', 'Reliable business laptop for offices, accounting and field work.', 1, 'active', NOW(), NOW()),
('Dell Latitude 5540', 'dell-latitude-5540', 2, 1, '5540', 'LAP-DL-5540', '', 1680000, 2150000, 50000, 5, 2, '12 months', 'Intel Core i7 | 16GB RAM | 512GB SSD | 15.6\"', 'Premium business notebook with strong build quality.', 1, 'active', NOW(), NOW()),
('Lenovo ThinkPad E14', 'lenovo-thinkpad-e14', 3, 1, 'E14 Gen 5', 'LAP-LN-E14', '', 1320000, 1690000, 0, 6, 2, '12 months', 'AMD Ryzen 5 | 16GB | 512GB SSD', 'Classic ThinkPad keyboard and durability for professionals.', 1, 'active', NOW(), NOW()),
('Samsung Galaxy A55', 'samsung-galaxy-a55', 5, 2, 'A55 5G', 'PHN-SM-A55', '', 620000, 780000, 0, 14, 4, '12 months', '8GB RAM | 128GB | 50MP | 5000mAh', 'Balanced Android phone for work and everyday use.', 1, 'active', NOW(), NOW()),
('Tecno Camon 30', 'tecno-camon-30', 6, 2, 'Camon 30', 'PHN-TC-C30', '', 310000, 395000, 15000, 20, 5, '12 months', '8GB RAM | 256GB | 50MP', 'Popular camera-focused smartphone.', 0, 'active', NOW(), NOW()),
('Custom Office Desktop i5', 'custom-office-desktop-i5', 2, 3, 'CM-DESK-i5', 'DSK-CM-I5', '', 890000, 1180000, 0, 4, 2, '12 months', 'Intel i5 | 16GB DDR4 | 512GB SSD | 24\" Monitor optional', 'Assembled in-house for shops, schools and offices.', 1, 'active', NOW(), NOW()),
('HP LaserJet Pro M404dn', 'hp-laserjet-pro-m404dn', 1, 4, 'M404dn', 'PRT-HP-M404', '', 520000, 680000, 0, 3, 2, '12 months', 'Mono laser | Duplex | Ethernet', 'Workgroup laser printer for invoices and reports.', 0, 'active', NOW(), NOW()),
('Kingston 16GB DDR4 3200', 'kingston-16gb-ddr4-3200', 13, 6, 'KVR32N22D8/16', 'RAM-KS-16', '', 52000, 78000, 0, 30, 8, 'Lifetime', 'DDR4 3200MHz 16GB', 'Desktop memory upgrade.', 0, 'active', NOW(), NOW()),
('WD Green 480GB SSD', 'wd-green-480gb-ssd', 14, 7, 'WDS480G3G0A', 'SSD-WD-480', '', 68000, 98000, 0, 18, 5, '3 years', 'SATA 2.5\" 480GB', 'Fast boot drive for laptops and PCs.', 1, 'active', NOW(), NOW()),
('WD Blue 1TB HDD', 'wd-blue-1tb-hdd', 14, 8, 'WD10EZEX', 'HDD-WD-1T', '', 72000, 105000, 0, 12, 4, '2 years', '7200RPM 1TB', 'Storage for CCTV and backups.', 0, 'active', NOW(), NOW()),
('Logitech MK270 Keyboard & Mouse', 'logitech-mk270', 15, 10, 'MK270', 'ACC-LG-MK270', '', 38000, 55000, 0, 22, 6, '12 months', 'Wireless keyboard + mouse', 'Reliable wireless combo for offices.', 0, 'active', NOW(), NOW()),
('TP-Link Archer AX23', 'tp-link-archer-ax23', 10, 13, 'AX23', 'NET-TP-AX23', '', 85000, 125000, 0, 10, 3, '24 months', 'Wi-Fi 6 Dual Band AX1800', 'Home and small office Wi-Fi 6 router.', 1, 'active', NOW(), NOW()),
('TP-Link 24-Port Gigabit Switch', 'tp-link-24-port-switch', 10, 14, 'TL-SG1024D', 'NET-TP-SG24', '', 145000, 198000, 0, 6, 2, '24 months', '24-port unmanaged gigabit', 'Core switch for office LAN.', 0, 'active', NOW(), NOW()),
('Hikvision 8CH DVR Kit 5MP', 'hikvision-8ch-dvr-kit', 11, 15, 'DS-7A08HGHI', 'CCTV-HK-8CH', '', 420000, 585000, 0, 7, 2, '12 months', '8 cameras 5MP | 1TB HDD | cables', 'Complete CCTV starter kit for shops and homes.', 1, 'active', NOW(), NOW()),
('Hikvision Dome Camera 5MP', 'hikvision-dome-5mp', 11, 15, 'DS-2CE76H0T', 'CCTV-HK-DM5', '', 48000, 72000, 0, 25, 6, '12 months', '5MP Turret | Night vision', 'Indoor/outdoor dome camera.', 0, 'active', NOW(), NOW()),
('65W USB-C Laptop Charger', '65w-usbc-laptop-charger', 1, 9, '65W-USB-C', 'CHG-65W', '', 28000, 45000, 0, 16, 5, '6 months', '65W USB-C PD', 'Universal laptop charger for USB-C notebooks.', 0, 'active', NOW(), NOW());

INSERT INTO services (name, slug, icon, short_description, description, category, created_at) VALUES
('Computer & Phone Repair', 'computer-phone-repair', '🔧', 'Diagnosis, board repair, screens, batteries and data recovery.', 'Walk-in and on-site repair for laptops, desktops and smartphones. Every job gets a ticket you can track online.', 'repair', NOW()),
('Hardware Development', 'hardware-development', '⚙️', 'Custom PCs, POS kits and hardware solutions.', 'We specify, assemble and support hardware platforms for businesses, schools and government offices.', 'hardware', NOW()),
('Software Development', 'software-development', '💻', 'Web, mobile and desktop systems.', 'From requirement analysis to deployment and maintenance — business systems built around how you actually work.', 'software', NOW()),
('Web Development', 'web-development', '🌐', 'Corporate websites, portals and e-commerce.', 'Fast, secure websites with hosting, domains and admin training included when you need them.', 'software', NOW()),
('Mobile App Development', 'mobile-app-development', '📱', 'Android, iOS and cross-platform apps.', 'Native-quality Flutter and React Native apps with backend APIs, testing and store deployment.', 'software', NOW()),
('Desktop Applications', 'desktop-applications', '🖥️', 'POS, school, pharmacy, hotel and accounting systems.', 'Desktop systems we build include school management, pharmacy, inventory, POS, hotel, hospital, accounting, government and wider business management — with training and maintenance.', 'software', NOW()),
('Networking & Internet Setup', 'networking-internet-setup', '🌐', 'LAN, Wi-Fi, routers, switches and servers.', 'Structured cabling, router/switch configuration, internet setup and ongoing network maintenance.', 'network', NOW()),
('CCTV Installation', 'cctv-installation', '📹', 'Site survey, cameras, DVR/NVR and handover.', 'Security camera projects from quotation through testing, customer handover and warranty support.', 'cctv', NOW());

INSERT INTO portfolio_items (title, slug, category, client, summary, description, year, created_at) VALUES
('Retail POS & Inventory', 'retail-pos-inventory', 'Desktop', 'Kariakoo Traders', 'Desktop POS with stock, receipts and daily sales reports.', 'A multi-till point of sale with barcode scanning, supplier purchases and TZS reporting.', '2025', NOW()),
('School Management Portal', 'school-management-portal', 'Web', 'Greenfield Secondary', 'Student records, fees and results on the web.', 'Admissions, class registers, fee invoices and parent login.', '2025', NOW()),
('Clinic LAN & CCTV', 'clinic-lan-cctv', 'Networking', 'Mwanga Health Centre', 'Structured cabling, Wi-Fi and 12-camera CCTV.', 'Site survey, quotation, installation and staff handover in two weeks.', '2024', NOW()),
('Delivery Tracking App', 'delivery-tracking-app', 'Mobile', 'Safari Dispatch', 'Android app for riders and a dispatcher dashboard.', 'Live job assignment, proof of delivery photos and daily settlement.', '2024', NOW());

INSERT INTO blog_posts (title, slug, excerpt, body, status, created_at) VALUES
('How to choose a business laptop in Tanzania', 'choose-business-laptop-tanzania', 'RAM, SSD and warranty matter more than the sticker price.', 'For office work we recommend 16GB RAM, 512GB SSD and a one-year local warranty. Chiggah Manalone stocks HP, Dell and Lenovo business lines and can image Windows 11 Pro before you leave the shop.', 'published', NOW()),
('What a proper CCTV handover includes', 'cctv-handover-checklist', 'Cameras without a trained operator are just decoration.', 'Our CCTV projects always include a site survey, quotation, cabling plan, DVR/NVR setup, remote viewing and a written warranty. You receive login details and a maintenance schedule.', 'published', NOW()),
('Why custom software beats spreadsheets', 'custom-software-vs-spreadsheets', 'Growth companies outgrow Excel — usually at the worst moment.', 'We design school, pharmacy, hotel, inventory and government systems with roles, audit logs and invoices. Start with a quote; we convert approved work into a managed software project.', 'published', NOW());

INSERT INTO suppliers (name, contact_person, phone, email, address, created_at) VALUES
('East Africa Computers Ltd', 'John Mushi', '+255 754 111 222', 'sales@eac.example', 'Mchafukoge, DSM', NOW()),
('Hikvision Partner TZ', 'Grace Kimaro', '+255 755 333 444', 'hik@example.com', 'Upanga, DSM', NOW());

INSERT INTO repairs (ticket_number, customer_id, customer_name, phone, device_type, brand, model, serial_imei, problem, accessories_received, device_condition, technician_id, estimated_cost, actual_cost, status, received_at, created_at, updated_at) VALUES
('RP-000001', 1, 'Demo Customer', '+255 712 000 111', 'laptop', 'HP', 'ProBook 450', '5CD1234567', 'No display, possible flex cable', 'Charger, bag', 'Scratches on lid', 4, 180000, 0, 'diagnosis', NOW(), NOW(), NOW()),
('RP-000002', 1, 'Demo Customer', '+255 712 000 111', 'phone', 'Samsung', 'A55', '356789101112131', 'Cracked screen', 'None', 'Screen broken, phone powers on', 4, 220000, 220000, 'ready_for_collection', NOW(), NOW(), NOW());

INSERT INTO repair_status_logs (repair_id, status, note, user_id, created_at) VALUES
(1, 'received', 'Device booked in', 4, NOW()),
(1, 'diagnosis', 'Opening for LCD inspection', 4, NOW()),
(2, 'received', 'Walk-in', 4, NOW()),
(2, 'under_repair', 'Screen replaced', 4, NOW()),
(2, 'testing', 'Touch and sensors OK', 4, NOW()),
(2, 'ready_for_collection', 'Ready', 4, NOW());

INSERT INTO projects (code, type, client_id, name, requirements, budget, start_date, deadline, developer_id, status, progress, platform, created_at, updated_at) VALUES
('PRJ-000001', 'web', 1, 'Company website rebuild', 'Public site, quote form, blog, bilingual later.', 3500000, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 45 DAY), 5, 'development', 40, 'PHP', NOW(), NOW()),
('PRJ-000002', 'desktop', 1, 'Pharmacy inventory system', 'Stock, expiry, sales and receipts.', 4800000, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 5, 'requirement_analysis', 10, 'Desktop', NOW(), NOW());

INSERT INTO project_tasks (project_id, title, status, due_date, created_at) VALUES
(1, 'Homepage and services pages', 'doing', DATE_ADD(CURDATE(), INTERVAL 7 DAY), NOW()),
(1, 'Quote and booking forms', 'todo', DATE_ADD(CURDATE(), INTERVAL 14 DAY), NOW()),
(2, 'Requirement workshop', 'todo', DATE_ADD(CURDATE(), INTERVAL 5 DAY), NOW());

INSERT INTO project_milestones (project_id, title, due_date, status, created_at) VALUES
(1, 'Design approval', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'pending', NOW()),
(1, 'Go-live', DATE_ADD(CURDATE(), INTERVAL 45 DAY), 'pending', NOW());

INSERT INTO network_projects (code, customer_id, client_name, location, service_type, network_type, number_of_devices, router, switches, access_points, cables, technician_id, installation_cost, status, created_at, updated_at) VALUES
('NET-000001', 1, 'Demo Traders Ltd', 'Kariakoo shop', 'LAN Installation', 'LAN', 18, 'Archer AX23', '24-port gigabit', '2x EAP', 'Cat6 305m', 2, 850000, 'quotation', NOW(), NOW());

INSERT INTO cctv_projects (code, customer_id, client_name, location, number_of_cameras, camera_type, dvr_nvr, storage, cabling, installation_cost, technician_id, warranty, status, created_at, updated_at) VALUES
('CCTV-000001', 1, 'Demo Traders Ltd', 'Kariakoo shop', 8, '5MP Dome', 'Hikvision 8CH DVR', '2TB', 'Cat6 + power', 1200000, 2, '12 months', 'site_survey', NOW(), NOW());

INSERT INTO quotations (code, customer_id, name, phone, email, service_type, requirements, subtotal, tax, total, status, valid_until, created_at, updated_at) VALUES
('QT-000001', 1, 'Demo Customer', '+255 712 000 111', 'customer@demo.com', 'cctv', '8 camera shop coverage including storage room.', 1200000, 216000, 1416000, 'new', DATE_ADD(CURDATE(), INTERVAL 14 DAY), NOW(), NOW());

INSERT INTO quotation_items (quotation_id, description, quantity, unit_price, total) VALUES
(1, '5MP dome camera', 8, 72000, 576000),
(1, '8CH DVR + 2TB', 1, 420000, 420000),
(1, 'Cabling, labour and configuration', 1, 204000, 204000);

INSERT INTO invoices (code, customer_id, repair_id, subtotal, tax, total, amount_paid, status, due_date, created_at, updated_at) VALUES
('CM-000001', 1, 2, 220000, 39600, 259600, 259600, 'paid', CURDATE(), NOW(), NOW());

INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, total) VALUES
(1, 'Samsung A55 screen replacement', 1, 220000, 220000);

INSERT INTO payments (code, customer_id, invoice_id, repair_id, amount, method, status, reference, paid_at, created_at) VALUES
('PAY-000001', 1, 1, 2, 259600, 'mobile_money', 'paid', 'MPESA-DEMO-001', NOW(), NOW());

INSERT INTO expenses (category, description, amount, expense_date, created_by, created_at) VALUES
('Internet', 'Office fibre monthly', 150000, CURDATE(), 1, NOW()),
('Electricity', 'Workshop power', 85000, CURDATE(), 1, NOW()),
('Transport', 'Site survey Kariakoo', 25000, CURDATE(), 1, NOW());

INSERT INTO orders (code, customer_id, user_id, subtotal, tax, total, status, payment_status, payment_method, shipping_address, created_at, updated_at) VALUES
('ORD-000001', 1, 6, 98000, 17640, 115640, 'delivered', 'paid', 'cash', 'Kariakoo, Dar es Salaam', NOW(), NOW());

INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, total) VALUES
(1, 9, 'WD Green 480GB SSD', 1, 98000, 98000);

INSERT INTO support_tickets (ticket_number, customer_id, user_id, subject, description, priority, status, created_at, updated_at) VALUES
('ST-000001', 1, 6, 'Need invoice copy for SSD', 'Please resend the receipt for order ORD-000001.', 'low', 'open', NOW(), NOW());

INSERT INTO ticket_messages (ticket_id, user_id, message, created_at) VALUES
(1, 6, 'Hello, I need a PDF of my last invoice.', NOW());

INSERT INTO notifications (user_id, title, message, link, is_read, created_at) VALUES
(6, 'Repair ready', 'Ticket RP-000002 is ready for collection.', 'account/repairs', 0, NOW()),
(1, 'New quotation', 'QT-000001 was submitted from the website.', 'admin/quotations/1', 0, NOW());
