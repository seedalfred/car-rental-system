-- DriveRent Car Rental Database
-- Run: mysql -u root equipment_rental < car_rental.sql

DROP TABLE IF EXISTS rentals;
DROP TABLE IF EXISTS equipment;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(255) NOT NULL,
    serial_number VARCHAR(255) UNIQUE NOT NULL,
    `condition` ENUM('excellent', 'good', 'fair', 'poor') DEFAULT 'good',
    quantity INT DEFAULT 1,
    available_qty INT DEFAULT 1,
    daily_rate DECIMAL(10,2) DEFAULT 50.00,
    image VARCHAR(500) DEFAULT NULL,
    passengers INT DEFAULT 5,
    fuel_type VARCHAR(50) DEFAULT 'Petrol',
    transmission VARCHAR(50) DEFAULT 'Automatic',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    equipment_id INT NOT NULL,
    rent_qty INT DEFAULT 1,
    rent_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    status ENUM('active', 'returned', 'overdue') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE
);

-- =====================
-- USERS
-- =====================

-- Admin (password: admin123)
INSERT INTO users (name, email, username, password, role) VALUES
('Admin User', 'admin@driverent.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Customers (password: user123 for all)
INSERT INTO users (name, email, username, password, role) VALUES
('John Parker', 'john@example.com', 'johnparker', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('Sarah Mitchell', 'sarah@example.com', 'sarahm', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('David Chen', 'david@example.com', 'davidc', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('Emma Williams', 'emma@example.com', 'emmaw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('Michael Brown', 'michael@example.com', 'michaelb', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('Lisa Rodriguez', 'lisa@example.com', 'lisar', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- =====================
-- VEHICLES (equipment table)
-- =====================

-- Luxury Cars
INSERT INTO equipment (name, category, serial_number, `condition`, quantity, available_qty, daily_rate, image, passengers, fuel_type, transmission) VALUES
('Porsche 911 Carrera', 'Luxury', 'LUX-001-911', 'excellent', 2, 1, 200.00, 'assets/images/cars/fleets-image-1.jpg', 2, 'Petrol', 'Automatic'),
('Rolls Royce Phantom', 'Luxury', 'LUX-002-RP', 'excellent', 1, 0, 350.00, 'assets/images/cars/fleets-image-2.jpg', 5, 'Petrol', 'Automatic'),
('Mercedes S-Class', 'Luxury', 'LUX-003-SC', 'excellent', 2, 2, 380.00, 'assets/images/cars/fleets-image-4.jpg', 5, 'Diesel', 'Automatic'),
('Ferrari Daytona', 'Luxury', 'LUX-004-FD', 'excellent', 1, 1, 450.00, 'assets/images/cars/fleets-image-5.jpg', 2, 'Petrol', 'Automatic');

-- SUVs
INSERT INTO equipment (name, category, serial_number, `condition`, quantity, available_qty, daily_rate, image, passengers, fuel_type, transmission) VALUES
('BMW X6', 'SUV', 'SUV-001-X6', 'excellent', 3, 2, 180.00, 'assets/images/cars/fleets-image-3.jpg', 7, 'Diesel', 'Automatic'),
('Audi Q8', 'SUV', 'SUV-002-Q8', 'good', 2, 2, 160.00, 'assets/images/cars/fleets-image-6.jpg', 5, 'Diesel', 'Automatic'),
('Range Rover Sport', 'SUV', 'SUV-003-RR', 'excellent', 2, 1, 190.00, 'assets/images/cars/car-image-1.jpg', 7, 'Diesel', 'Automatic'),
('Toyota Land Cruiser', 'SUV', 'SUV-004-LC', 'good', 3, 3, 120.00, 'assets/images/cars/car-image-2.jpg', 7, 'Diesel', 'Automatic');

-- Sedans
INSERT INTO equipment (name, category, serial_number, `condition`, quantity, available_qty, daily_rate, image, passengers, fuel_type, transmission) VALUES
('Toyota Camry', 'Sedan', 'SED-001-CAM', 'excellent', 4, 3, 55.00, 'assets/images/cars/car-image-3.jpg', 5, 'Petrol', 'Automatic'),
('Honda Accord', 'Sedan', 'SED-002-ACC', 'good', 3, 3, 50.00, 'assets/images/cars/car-image-4.jpg', 5, 'Petrol', 'Automatic'),
('BMW 5 Series', 'Sedan', 'SED-003-B5', 'excellent', 2, 2, 120.00, 'assets/images/cars/car-image-5.jpg', 5, 'Diesel', 'Automatic'),
('Mercedes E-Class', 'Sedan', 'SED-004-EC', 'good', 2, 1, 130.00, 'assets/images/cars/car-image-6.jpg', 5, 'Diesel', 'Automatic');

-- Economy
INSERT INTO equipment (name, category, serial_number, `condition`, quantity, available_qty, daily_rate, image, passengers, fuel_type, transmission) VALUES
('Toyota Yaris', 'Economy', 'ECO-001-YAR', 'good', 5, 4, 35.00, 'assets/images/cars/car-collection-image-1-gold.png', 5, 'Petrol', 'Automatic'),
('Honda City', 'Economy', 'ECO-002-CIT', 'good', 4, 4, 38.00, 'assets/images/cars/car-collection-image-2-gold.png', 5, 'Petrol', 'Manual'),
('Hyundai Accent', 'Economy', 'ECO-003-ACC', 'fair', 3, 3, 30.00, 'assets/images/cars/car-collection-image-3-gold.png', 5, 'Petrol', 'Automatic'),
('Kia Rio', 'Economy', 'ECO-004-RIO', 'good', 4, 3, 32.00, 'assets/images/cars/car-collection-image-4-gold.png', 5, 'Petrol', 'Automatic');

-- Sports
INSERT INTO equipment (name, category, serial_number, `condition`, quantity, available_qty, daily_rate, image, passengers, fuel_type, transmission) VALUES
('Ford Mustang GT', 'Sports', 'SPT-001-MUS', 'excellent', 2, 2, 150.00, 'assets/images/cars/car-collection-image-5-gold.png', 4, 'Petrol', 'Manual'),
('Chevrolet Corvette', 'Sports', 'SPT-002-COR', 'excellent', 1, 1, 180.00, 'assets/images/cars/car-collection-image-6-gold.png', 2, 'Petrol', 'Automatic');

-- Electric
INSERT INTO equipment (name, category, serial_number, `condition`, quantity, available_qty, daily_rate, image, passengers, fuel_type, transmission) VALUES
('Tesla Model 3', 'Electric', 'ELE-001-TM3', 'excellent', 2, 2, 90.00, 'assets/images/cars/fleets-image-3.jpg', 5, 'Electric', 'Automatic'),
('Tesla Model X', 'Electric', 'ELE-002-TMX', 'good', 1, 1, 140.00, 'assets/images/cars/fleets-image-6.jpg', 7, 'Electric', 'Automatic');

-- Truck
INSERT INTO equipment (name, category, serial_number, `condition`, quantity, available_qty, daily_rate, image, passengers, fuel_type, transmission) VALUES
('Ford F-150', 'Truck', 'TRK-001-F15', 'good', 2, 2, 85.00, 'assets/images/cars/car-image-1.jpg', 5, 'Diesel', 'Automatic'),
('Toyota Hilux', 'Truck', 'TRK-002-HLX', 'good', 3, 3, 70.00, 'assets/images/cars/car-image-2.jpg', 5, 'Diesel', 'Manual');

-- Van
INSERT INTO equipment (name, category, serial_number, `condition`, quantity, available_qty, daily_rate, image, passengers, fuel_type, transmission) VALUES
('Mercedes V-Class', 'Van', 'VAN-001-MVC', 'excellent', 2, 2, 110.00, 'assets/images/cars/fleets-image-4.jpg', 8, 'Diesel', 'Automatic'),
('Toyota Hiace', 'Van', 'VAN-002-THC', 'good', 3, 2, 75.00, 'assets/images/cars/fleets-image-5.jpg', 12, 'Diesel', 'Manual');

-- =====================
-- RENTALS
-- =====================

INSERT INTO rentals (user_id, equipment_id, rent_qty, rent_date, due_date, return_date, status) VALUES
-- Active rentals
(2, 1, 1, '2026-04-10', '2026-04-17', NULL, 'active'),
(3, 6, 1, '2026-04-08', '2026-04-15', NULL, 'active'),
(4, 9, 1, '2026-04-12', '2026-04-19', NULL, 'active'),
(5, 14, 1, '2026-04-11', '2026-04-18', NULL, 'active'),
(6, 22, 1, '2026-04-09', '2026-04-16', NULL, 'active'),

-- Overdue rentals
(2, 11, 1, '2026-03-25', '2026-04-01', NULL, 'overdue'),
(4, 17, 1, '2026-03-28', '2026-04-04', NULL, 'overdue'),

-- Returned rentals
(3, 10, 1, '2026-03-15', '2026-03-22', '2026-03-22', 'returned'),
(5, 13, 1, '2026-03-10', '2026-03-17', '2026-03-16', 'returned'),
(6, 7, 1, '2026-03-20', '2026-03-27', '2026-03-27', 'returned'),
(2, 20, 1, '2026-02-28', '2026-03-07', '2026-03-06', 'returned'),
(3, 24, 1, '2026-03-01', '2026-03-08', '2026-03-08', 'returned'),
(4, 15, 1, '2026-02-20', '2026-02-27', '2026-02-27', 'returned');
