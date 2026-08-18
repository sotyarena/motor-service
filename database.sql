-- Database untuk Sistem Pendaftaran Service Motor
CREATE DATABASE IF NOT EXISTS motor_service_db;
USE motor_service_db;

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel password_resets
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (email) REFERENCES users(email) ON DELETE CASCADE
);

-- Tabel service_registrations
CREATE TABLE IF NOT EXISTS service_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    motor_brand VARCHAR(50) NOT NULL,
    motor_model VARCHAR(50) NOT NULL,
    motor_year YEAR,
    plate_number VARCHAR(20) NOT NULL,
    owner_name VARCHAR(100) NOT NULL,
    owner_phone VARCHAR(20) NOT NULL,
    service_type ENUM('regular', 'warranty', 'repair') NOT NULL,
    service_date DATE NOT NULL,
    service_time TIME NOT NULL,
    complaints TEXT,
    status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel messages (pesan/kritik/saran)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    category ENUM('complaint', 'suggestion', 'question', 'praise') NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    reply TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    replied_at TIMESTAMP NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel promo (info promo servis untuk ditampilkan di dashboard customer)
CREATE TABLE IF NOT EXISTS promos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(500),
    discount_percentage INT,
    valid_from DATE NOT NULL,
    valid_until DATE NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample promo
INSERT INTO promos (title, description, image_url, discount_percentage, valid_from, valid_until, is_active) VALUES
('Promo Ganti Oli Akhir Tahun', 'Diskon 30% untuk jasa ganti oli semua jenis motor. Berlaku untuk pendaftaran service bulan ini!', '', 30, '2026-08-01', '2026-08-31', 1),
('Service Berkala Murah', 'Paket service berkala mulai dari 50rb termasuk cek mesin, ganti oli, dan tune-up ringan.', '', NULL, '2026-08-01', '2026-09-30', 1);

-- Insert admin default (password: admin123321)
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin', 'admin@motorservice.com', '081234567890', '$2y$10$enUh00jr9yo0qjQlXUWRveQbgv8ecJ0lWklyzwII8bHuuBk3OBAWi', 'admin');

-- Insert user sotya (password: qwerty)
INSERT INTO users (name, email, phone, password, role) VALUES
('Sotya', 'sotya@motorservice.com', '081234567891', '$2y$10$.MaeirL77nE4cqI6MIYleO556Kwq7/Z5bqWi7kqOTGD3EVk14PVBW', 'customer');

-- Insert user aaa (password: 654321)
INSERT INTO users (name, email, phone, password, role) VALUES
('aaa', 'aaa', '081234567892', '$2y$10$s4LAN1utlbyFr1rq7bM9L.wAgegXSzfdQfKHpu62xsRE2eAp8RYUm', 'customer');

-- Insert dummy customers (password: customer123)
INSERT INTO users (name, email, phone, password, role) VALUES
('Budi Santoso', 'budi@email.com', '085678901234', '$2y$10$UNyS/bWEFBYJYGp6T1N/S.TXVE8vLdjGfFakldFnwTFKlaCncpjdC', 'customer'),
('Siti Rahayu', 'siti@email.com', '087890123456', '$2y$10$UNyS/bWEFBYJYGp6T1N/S.TXVE8vLdjGfFakldFnwTFKlaCncpjdC', 'customer'),
('Ahmad Wijaya', 'ahmad@email.com', '089012345678', '$2y$10$UNyS/bWEFBYJYGp6T1N/S.TXVE8vLdjGfFakldFnwTFKlaCncpjdC', 'customer');

-- ===== DATA DUMMY SERVICE REGISTRATIONS =====
-- Service untuk user Sotya (id=3)
INSERT INTO service_registrations (user_id, motor_brand, motor_model, motor_year, plate_number, owner_name, owner_phone, service_type, service_date, service_time, complaints, status, notes) VALUES
(3, 'Honda', 'Vario 150', 2023, 'B 1234 ABC', 'Sotya', '081234567891', 'regular', '2026-08-12', '09:00:00', 'Ganti oli dan cek rem', 'completed', 'Service selesai, oli sudah diganti'),
(3, 'Honda', 'Vario 150', 2023, 'B 1234 ABC', 'Sotya', '081234567891', 'repair', '2026-08-15', '10:00:00', 'Mesin berisik saat idle', 'in_progress', 'Sedang pengecekan bagian mesin'),
(3, 'Yamaha', 'NMAX 155', 2024, 'B 5678 DEF', 'Sotya', '081234567891', 'warranty', '2026-08-20', '13:00:00', 'Garansi servis 5000 km', 'pending', NULL);

-- Service untuk user Budi (id=4)
INSERT INTO service_registrations (user_id, motor_brand, motor_model, motor_year, plate_number, owner_name, owner_phone, service_type, service_date, service_time, complaints, status, notes) VALUES
(4, 'Yamaha', 'Mio GT', 2022, 'D 9012 GHI', 'Budi Santoso', '085678901234', 'regular', '2026-08-10', '08:00:00', 'Service berkala 3 bulanan', 'completed', ' Tune-up dan ganti filter udara'),
(4, 'Suzuki', 'Satria F150', 2021, 'D 3456 JKL', 'Budi Santoso', '085678901234', 'repair', '2026-08-18', '14:00:00', 'Karburator bermasalah, mesin susah hidup', 'pending', NULL);

-- Service untuk user Siti (id=5)
INSERT INTO service_registrations (user_id, motor_brand, motor_model, motor_year, plate_number, owner_name, owner_phone, service_type, service_date, service_time, complaints, status, notes) VALUES
(5, 'Honda', 'Beat Street', 2023, 'AB 7890 MNO', 'Siti Rahayu', '087890123456', 'regular', '2026-08-11', '11:00:00', 'Ganti ban belakang', 'completed', 'Ban sudah diganti baru'),
(5, 'Kawasaki', 'Ninja ZX25R', 2024, 'AB 1122 PQR', 'Siti Rahayu', '087890123456', 'repair', '2026-08-19', '15:00:00', 'Rantai sering lepas', 'cancelled', 'Customer batal service');

-- Service untuk user Ahmad (id=6)
INSERT INTO service_registrations (user_id, motor_brand, motor_model, motor_year, plate_number, owner_name, owner_phone, service_type, service_date, service_time, complaints, status, notes) VALUES
(6, 'TVS', 'Apache RTR 200', 2022, 'L 3344 STU', 'Ahmad Wijaya', '089012345678', 'regular', '2026-08-13', '09:30:00', 'Service rutin + ganti oli', 'completed', 'Oli Shell Advance diganti'),
(6, 'BMW', 'G310GS', 2023, 'L 5566 VWX', 'Ahmad Wijaya', '089012345678', 'warranty', '2026-08-22', '10:00:00', 'Garansi ganti spare part', 'pending', NULL);

-- ===== DATA DUMMY MESSAGES =====
INSERT INTO messages (user_id, subject, message, category, status, reply, replied_at) VALUES
(3, 'Pertanyaan Jadwal Service', 'Apakah service bisa dilakukan di hari Sabtu?', 'question', 'replied', 'Untuk sementara service hanya Senin-Jumat. Weekend sedang dalam rencana.', '2026-08-12 16:00:00'),
(3, 'Saran Aplikasi Mobile', 'Alangkah baiknya jika ada aplikasi mobile untuk booking service online.', 'suggestion', 'read', NULL, NULL),
(4, 'Keluhan Waktu Tunggu', 'Waktu tunggu service terlalu lama, hampir 3 jam untuk service regular.', 'complaint', 'replied', 'Terima kasih atas masukannya. Kami akan meningkatkan efisiensi layanan.', '2026-08-11 10:00:00'),
(5, 'Pujian Pelayanan', 'Pelayanan sangat memuaskan, mekanik ramah dan profesional!', 'praise', 'read', NULL, NULL),
(6, 'Pertanyaan Garansi', 'Apakah servis di bengkel resmi mempengaruhi garansi pabrik?', 'question', 'unread', NULL, NULL);
