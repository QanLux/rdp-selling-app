
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    banned TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- RDP list table
CREATE TABLE rdp_list (
    id INT AUTO_INCREMENT PRIMARY KEY,
    host VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    os VARCHAR(100) NOT NULL,
    ram VARCHAR(50) NOT NULL,
    cpu VARCHAR(50) NOT NULL,
    expiration_date DATETIME NULL,
    status ENUM('available', 'assigned', 'expired') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    rdp_id INT NULL,
    order_status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    duration VARCHAR(10) NOT NULL,
    expiration_time DATETIME NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (rdp_id) REFERENCES rdp_list(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Admin logs table
CREATE TABLE admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_rdp_list_status ON rdp_list(status);
CREATE INDEX idx_orders_user_id ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(order_status);
CREATE INDEX idx_admin_logs_admin_id ON admin_logs(admin_id);

-- Insert default admin user
-- Password: admin123 (hashed)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@rdpapp.com', '$2y$10$Xk28ygRupX5Z4j87jfYSQu1NrlAEuugL59CoPNJ2OodkHGyKFaKvm', 'admin');

-- Insert sample RDP packages
INSERT INTO rdp_list (host, username, password, os, ram, cpu, status) VALUES
('rdp1.example.com', 'user1', 'pass1', 'Windows Server 2019', '8GB', '4 cores', 'available'),
('rdp2.example.com', 'user2', 'pass2', 'Windows Server 2022', '16GB', '8 cores', 'available'),
('rdp3.example.com', 'user3', 'pass3', 'Ubuntu 20.04', '4GB', '2 cores', 'available');
