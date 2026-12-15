-- =====================================================
-- Smart City - Complete Database (schema + admins + sample data)
-- phpMyAdmin > Import  OR  mysql -u root < smart_city.sql
-- Login:  admin@smartcity.com  /  Admin@1234
-- =====================================================
DROP DATABASE IF EXISTS smart_city;
CREATE DATABASE smart_city CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_city;

-- ---------- ADMINS (login.php / register.php needs this) ----------
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE wards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ward_number INT NOT NULL UNIQUE,
    area_name VARCHAR(100),
    population INT
) ENGINE=InnoDB;

CREATE TABLE citizens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    address VARCHAR(200),
    ward_id INT,
    FOREIGN KEY (ward_id) REFERENCES wards(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE traffic (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location VARCHAR(100),
    traffic_status VARCHAR(50),      -- Low / Medium / High / Jam
    report_date DATE
) ENGINE=InnoDB;

CREATE TABLE electricity (
    id INT AUTO_INCREMENT PRIMARY KEY,
    area_name VARCHAR(100),
    supply_status VARCHAR(50),       -- Available / Unavailable / Partial
    hours_available INT
) ENGINE=InnoDB;

CREATE TABLE water_supply (
    id INT AUTO_INCREMENT PRIMARY KEY,
    area_name VARCHAR(100),
    supply_status VARCHAR(50),       -- Available / Unavailable / Partial
    daily_supply_hours INT
) ENGINE=InnoDB;

CREATE TABLE waste_management (
    id INT AUTO_INCREMENT PRIMARY KEY,
    area_name VARCHAR(100),
    collection_status VARCHAR(50),   -- Collected / Pending / Not Collected
    collection_date DATE
) ENGINE=InnoDB;

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    citizen_id INT,
    complaint_type VARCHAR(100),
    description TEXT,
    status VARCHAR(50) DEFAULT 'Pending',   -- Pending / In Progress / Resolved
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (citizen_id) REFERENCES citizens(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    designation VARCHAR(100),
    phone VARCHAR(20)
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    citizen_id INT,
    payment_type VARCHAR(100),
    amount DECIMAL(10,2),
    payment_date DATE,
    FOREIGN KEY (citizen_id) REFERENCES citizens(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100),
    description TEXT,
    status VARCHAR(50)               -- Active / Inactive
) ENGINE=InnoDB;

-- =====================  SAMPLE DATA  =====================
INSERT INTO admins (name, email, password) VALUES
('System Admin', 'admin@smartcity.com', '$2y$10$L.4fIOypK45t1GviHWVdG.cjw9J9Uy6HoW0xUhbtDQZOUW5AZ0G2K');

INSERT INTO wards (ward_number, area_name, population) VALUES
(1, 'Dhanmondi', 52000),
(2, 'Gulshan', 61000),
(3, 'Uttara', 74000),
(4, 'Mirpur', 98000),
(5, 'Mohammadpur', 67000),
(6, 'Banani', 43000);

INSERT INTO citizens (name, email, phone, address, ward_id) VALUES
('Rahim Uddin',   'rahim@example.com',   '01711000001', 'House 12, Road 5, Dhanmondi', 1),
('Karim Hossain', 'karim@example.com',   '01711000002', 'House 8, Road 11, Gulshan',   2),
('Fatema Begum',  'fatema@example.com',  '01711000003', 'Sector 7, Uttara',            3),
('Nusrat Jahan',  'nusrat@example.com',  '01711000004', 'Block C, Mirpur 10',          4),
('Sabbir Ahmed',  'sabbir@example.com',  '01711000005', 'Road 3, Mohammadpur',         5),
('Tania Akter',   'tania@example.com',   '01711000006', 'Road 12, Banani',             6),
('Imran Khan',    'imran@example.com',   '01711000007', 'Sector 4, Uttara',            3),
('Sumaiya Islam', 'sumaiya@example.com', '01711000008', 'Block B, Mirpur 1',           4);

INSERT INTO traffic (location, traffic_status, report_date) VALUES
('Farmgate',        'Jam',    CURDATE()),
('Mohakhali',       'High',   CURDATE()),
('Banani Road 11',  'Medium', CURDATE() - INTERVAL 1 DAY),
('Uttara Sector 7', 'Low',    CURDATE() - INTERVAL 1 DAY),
('Mirpur 10',       'High',   CURDATE() - INTERVAL 2 DAY),
('Dhanmondi 27',    'Medium', CURDATE() - INTERVAL 3 DAY);

INSERT INTO electricity (area_name, supply_status, hours_available) VALUES
('Dhanmondi',   'Available',   24),
('Gulshan',     'Available',   23),
('Uttara',      'Partial',     18),
('Mirpur',      'Partial',     16),
('Mohammadpur', 'Unavailable',  0),
('Banani',      'Available',   24);

INSERT INTO water_supply (area_name, supply_status, daily_supply_hours) VALUES
('Dhanmondi',   'Available',   20),
('Gulshan',     'Available',   22),
('Uttara',      'Partial',     12),
('Mirpur',      'Partial',     10),
('Mohammadpur', 'Unavailable',  0),
('Banani',      'Available',   24);

INSERT INTO waste_management (area_name, collection_status, collection_date) VALUES
('Dhanmondi',   'Collected',     CURDATE()),
('Gulshan',     'Collected',     CURDATE()),
('Uttara',      'Pending',       CURDATE()),
('Mirpur',      'Not Collected', CURDATE() - INTERVAL 1 DAY),
('Mohammadpur', 'Pending',       CURDATE() - INTERVAL 1 DAY),
('Banani',      'Collected',     CURDATE() - INTERVAL 2 DAY);

INSERT INTO complaints (citizen_id, complaint_type, description, status) VALUES
(1, 'Road Damage',  'Big pothole near the main road.',          'Pending'),
(2, 'Water Supply', 'No water supply since yesterday.',         'In Progress'),
(3, 'Electricity',  'Frequent load shedding in the evening.',   'Pending'),
(4, 'Waste',        'Garbage not collected for 3 days.',        'Resolved'),
(5, 'Street Light', 'Street light is broken in front of house.','Pending'),
(6, 'Traffic',      'Illegal parking blocking the road.',       'Resolved'),
(7, 'Drainage',     'Drain overflow during rain.',              'In Progress');

INSERT INTO employees (name, designation, phone) VALUES
('Md. Jahangir Alam', 'City Manager',          '01811000001'),
('Shirin Akter',      'Water Engineer',        '01811000002'),
('Abdul Malek',       'Electrical Engineer',   '01811000003'),
('Rubina Yasmin',     'Waste Supervisor',      '01811000004'),
('Hasan Mahmud',      'Traffic Officer',       '01811000005'),
('Mizanur Rahman',    'Complaint Officer',     '01811000006');

INSERT INTO payments (citizen_id, payment_type, amount, payment_date) VALUES
(1, 'Holding Tax',   4500.00, CURDATE() - INTERVAL 20 DAY),
(2, 'Water Bill',     850.00, CURDATE() - INTERVAL 15 DAY),
(3, 'Electricity',   1800.00, CURDATE() - INTERVAL 12 DAY),
(4, 'Waste Fee',      300.00, CURDATE() - INTERVAL 9 DAY),
(5, 'Holding Tax',   5200.00, CURDATE() - INTERVAL 6 DAY),
(6, 'Water Bill',     920.00, CURDATE() - INTERVAL 3 DAY),
(7, 'Trade License', 3500.00, CURDATE() - INTERVAL 1 DAY),
(8, 'Electricity',   2100.00, CURDATE());

INSERT INTO services (service_name, description, status) VALUES
('Birth Certificate',  'Online birth registration and certificate.', 'Active'),
('Trade License',      'New and renewal of trade licenses.',         'Active'),
('Holding Tax',        'Pay annual holding tax online.',             'Active'),
('Water Connection',   'New water line application.',                'Active'),
('Waste Pickup',       'Daily door-to-door waste collection.',       'Active'),
('Street Light Repair','Report and repair street lights.',           'Inactive');


-- ===================== ADD-ON TABLES & TRIGGERS =====================


-- 1. Citizen Account
CREATE TABLE IF NOT EXISTS citizen_accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    citizen_id INT NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (citizen_id)
    REFERENCES citizens(id)
    ON DELETE CASCADE
);

-- 2. Notification
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    target_role ENUM('admin','citizen','all') DEFAULT 'admin',
    citizen_id INT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2b. Login attempts (brute-force protection)
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    scope VARCHAR(20) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_scope_ip_time (scope, ip, created_at)
);

-- 3. Activity Log
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    actor_role VARCHAR(30) NOT NULL,
    actor_id INT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- New Complaint Notification
DROP TRIGGER IF EXISTS addon_complaint_after_insert;

DELIMITER $$

CREATE TRIGGER addon_complaint_after_insert
AFTER INSERT ON complaints
FOR EACH ROW
BEGIN
    INSERT INTO notifications
    (title, message, target_role, citizen_id)
    VALUES (
        'New Complaint',
        CONCAT('New Complaint ID: ', NEW.id),
        'admin',
        NEW.citizen_id
    );

    INSERT INTO activity_logs
    (actor_role, action, details)
    VALUES (
        'system',
        'Complaint Submitted',
        CONCAT('Complaint ID: ', NEW.id)
    );
END$$

-- Complaint Status Notification
DROP TRIGGER IF EXISTS addon_complaint_after_update;

CREATE TRIGGER addon_complaint_after_update
AFTER UPDATE ON complaints
FOR EACH ROW
BEGIN
    IF NOT (OLD.status <=> NEW.status) THEN

        INSERT INTO notifications
        (title, message, target_role, citizen_id)
        VALUES (
            'Complaint Status Updated',
            CONCAT('Your Complaint #', NEW.id, ' status: ', NEW.status),
            'citizen',
            NEW.citizen_id
        );

        INSERT INTO activity_logs
        (actor_role, action, details)
        VALUES (
            'system',
            'Complaint Status Changed',
            CONCAT('Complaint ID: ', NEW.id)
        );
    END IF;
END$$

DELIMITER ;