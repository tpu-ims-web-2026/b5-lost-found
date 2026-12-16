CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('member', 'admin') NOT NULL DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    type ENUM('lost', 'found') NOT NULL,
    location VARCHAR(150) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    status ENUM('open', 'returned') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT NOT NULL,
    claimer_id INT NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (claimer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Örnek Kategoriler
INSERT INTO categories (name) VALUES
('Elektronik'),
('Cüzdan ve Kartlar'),
('Kitap ve Kırtasiye'),
('Anahtar ve Aksesuar'),
('Giyim ve Çanta');

-- Örnek Kullanıcılar (Şifre hepsi için: 123456)
INSERT INTO users (name, email, password_hash, role) VALUES
('Kampüs Admin', 'admin@campus.edu.tr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Ahmet Yılmaz', 'ahmet@campus.edu.tr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Zeynep Kaya', 'zeynep@campus.edu.tr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member');

-- Örnek Kayıp / Buluntu İlanları
INSERT INTO items (user_id, category_id, title, description, type, location, status) VALUES
(2, 1, 'Siyah Kablosuz Kulaklık', 'Kütüphane 2. kat çalışma masasında şarj kutusuyla birlikte bulundu.', 'found', 'Merkez Kütüphane', 'open'),
(3, 2, 'Mavi Öğrenci Kartlığı', 'İçinde öğrenci kimlik kartı ve ulaşım kartı var. Yemekhane civarında düşürdüm.', 'lost', 'Öğrenci Yemekhanesi', 'open'),
(2, 3, 'Veri Yapıları Ders Kitabı', 'İlk sayfasında notlar yazılı spiral ciltli kitap.', 'found', 'B Blok 204 Nolu Derslik', 'open');

-- Örnek Teslim Talebi
INSERT INTO claims (item_id, claimer_id, message, status) VALUES
(1, 3, 'Kulaklığın sağ tarafında küçük bir çizik var, seri numarasını paylaşabilirim.', 'pending');