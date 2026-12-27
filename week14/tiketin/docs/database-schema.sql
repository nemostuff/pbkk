CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(20) NOT NULL UNIQUE,
    description VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

INSERT INTO roles (role_name, description) VALUES
('admin','Super Admin'), ('organizer','Penyelenggara'), ('officer','Petugas Tiket'), ('customer','Pelanggan');

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(24),
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    auth_version INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE event_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE events (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organizer_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    event_name VARCHAR(150) NOT NULL,
    slug VARCHAR(190) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    poster VARCHAR(255),
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    venue VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    deleted_at DATETIME,
    FOREIGN KEY (organizer_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES event_categories(id),
    INDEX (status, event_date),
    CHECK (end_time > start_time)
) ENGINE=InnoDB;

CREATE TABLE ticket_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id INT UNSIGNED NOT NULL,
    ticket_name VARCHAR(100) NOT NULL,
    price DECIMAL(16,0) UNSIGNED NOT NULL,
    quota INT UNSIGNED NOT NULL,
    reserved_qty INT UNSIGNED NOT NULL DEFAULT 0,
    sold_qty INT UNSIGNED NOT NULL DEFAULT 0,
    max_per_order INT UNSIGNED NOT NULL,
    sale_start DATETIME NOT NULL,
    sale_end DATETIME NOT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    FOREIGN KEY (event_id) REFERENCES events(id),
    UNIQUE (event_id, ticket_name),
    CHECK (quota >= reserved_qty + sold_qty),
    CHECK (max_per_order > 0),
    CHECK (sale_start < sale_end)
) ENGINE=InnoDB;

CREATE TABLE bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(40) NOT NULL UNIQUE,
    user_id INT UNSIGNED NOT NULL,
    event_id INT UNSIGNED NOT NULL,
    booking_date DATETIME NOT NULL,
    subtotal DECIMAL(16,0) UNSIGNED NOT NULL,
    admin_fee DECIMAL(16,0) UNSIGNED NOT NULL,
    discount DECIMAL(16,0) UNSIGNED NOT NULL DEFAULT 0,
    total_amount DECIMAL(16,0) UNSIGNED NOT NULL,
    status ENUM('Pending','Paid','Expired','Cancelled','Refunded') NOT NULL DEFAULT 'Pending',
    expired_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (event_id) REFERENCES events(id),
    INDEX (status, expired_at)
) ENGINE=InnoDB;

CREATE TABLE booking_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    ticket_category_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(16,0) UNSIGNED NOT NULL,
    subtotal DECIMAL(16,0) UNSIGNED NOT NULL,
    attendees JSON NOT NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    FOREIGN KEY (ticket_category_id) REFERENCES ticket_categories(id),
    UNIQUE (booking_id, ticket_category_id),
    CHECK (quantity > 0)
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    payment_reference VARCHAR(64) NOT NULL UNIQUE,
    payment_method ENUM('va','qris','ewallet','transfer') NOT NULL,
    amount DECIMAL(16,0) UNSIGNED NOT NULL,
    payment_status ENUM('Pending','Paid','Failed','Expired','Refunded') NOT NULL DEFAULT 'Pending',
    paid_at DATETIME,
    created_at DATETIME NOT NULL,
    settled_booking_id INT UNSIGNED UNIQUE,
    reconciliation VARCHAR(60),
    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    FOREIGN KEY (settled_booking_id) REFERENCES bookings(id),
    CHECK (settled_booking_id IS NULL OR settled_booking_id = booking_id)
) ENGINE=InnoDB;

CREATE TABLE e_tickets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_item_id INT UNSIGNED NOT NULL,
    attendee_position INT UNSIGNED NOT NULL,
    ticket_code VARCHAR(40) NOT NULL UNIQUE,
    attendee_name VARCHAR(120) NOT NULL,
    attendee_email VARCHAR(190) NOT NULL,
    qr_token CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
    status ENUM('Valid','Used','Cancelled') NOT NULL DEFAULT 'Valid',
    issued_at DATETIME NOT NULL,
    FOREIGN KEY (booking_item_id) REFERENCES booking_items(id),
    UNIQUE (booking_item_id, attendee_position)
) ENGINE=InnoDB;

CREATE TABLE check_ins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    e_ticket_id INT UNSIGNED NOT NULL UNIQUE,
    officer_id INT UNSIGNED NOT NULL,
    checkin_time DATETIME NOT NULL,
    status ENUM('Success') NOT NULL DEFAULT 'Success',
    FOREIGN KEY (e_ticket_id) REFERENCES e_tickets(id),
    FOREIGN KEY (officer_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE payment_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    payment_id INT UNSIGNED,
    gateway_event_id VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin UNIQUE,
    payload TEXT NOT NULL,
    signature_valid BOOLEAN NOT NULL,
    outcome VARCHAR(60) NOT NULL,
    processed_at DATETIME NOT NULL,
    FOREIGN KEY (payment_id) REFERENCES payments(id)
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    activity VARCHAR(60) NOT NULL,
    description VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    created_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE event_officers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id INT UNSIGNED NOT NULL,
    officer_id INT UNSIGNED NOT NULL,
    assigned_at DATETIME NOT NULL,
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (officer_id) REFERENCES users(id),
    UNIQUE (event_id, officer_id)
) ENGINE=InnoDB;

CREATE TABLE app_settings (
    setting_key VARCHAR(60) PRIMARY KEY,
    setting_value INT UNSIGNED NOT NULL
) ENGINE=InnoDB;
