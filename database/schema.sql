-- =============================================
-- Database Schema: Website Profil SD Nusantara Cerdas
-- =============================================

CREATE DATABASE IF NOT EXISTS sd_nusantara_cerdas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sd_nusantara_cerdas;

-- -----------------------------------------
-- Tabel: roles
-- -----------------------------------------
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default roles
INSERT INTO roles (name) VALUES ('admin'), ('user');

-- -----------------------------------------
-- Tabel: users
-- -----------------------------------------
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL DEFAULT 2,
    avatar VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
);

-- Insert default admin (password: admin123)
INSERT INTO users (name, email, password, role_id) VALUES 
('Administrator', 'admin@sdnusantara.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- -----------------------------------------
-- Tabel: guru
-- -----------------------------------------
CREATE TABLE guru (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    nip VARCHAR(30) NULL,
    jabatan VARCHAR(100) NOT NULL,
    mata_pelajaran VARCHAR(100) NULL,
    foto VARCHAR(255) NULL,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data guru
INSERT INTO guru (nama, nip, jabatan, mata_pelajaran, urutan) VALUES
('Drs. Ahmad Suryadi, M.Pd.', '196805151990031005', 'Kepala Sekolah', 'Manajemen Pendidikan', 1),
('Siti Rahmawati, S.Pd.', '197203201995032001', 'Wakil Kepala Sekolah', 'Matematika', 2),
('Budi Santoso, S.Pd.', '198001152003011002', 'Guru Kelas', 'Guru Kelas 1', 3),
('Dewi Lestari, S.Pd.', '198505102008012003', 'Guru Kelas', 'Guru Kelas 2', 4),
('Agus Prabowo, S.Pd.', '199001202012011004', 'Guru Kelas', 'Guru Kelas 3', 5),
('Nur Hidayah, S.Pd.', '198708252010012005', 'Guru Kelas', 'Guru Kelas 4', 6),
('Eko Prasetyo, S.Pd.', '199205152015011006', 'Guru Kelas', 'Guru Kelas 5', 7),
('Sri Wahyuni, S.Pd.', '199108102013012007', 'Guru Kelas', 'Guru Kelas 6', 8),
('Ratna Sari, S.Pd.', '199310152016012008', 'Guru Mata Pelajaran', 'Pendidikan Agama Islam', 9),
('Joko Widodo, S.Pd.', '199405202017011009', 'Guru Mata Pelajaran', 'Pendidikan Jasmani', 10),
('Ani Susanti, S.Pd.', '199512102018012010', 'Guru Mata Pelajaran', 'Bahasa Inggris', 11),
('Bambang Irawan', '199608152019011011', 'Tata Usaha', 'Administrasi', 12);

-- -----------------------------------------
-- Tabel: berita
-- -----------------------------------------
CREATE TABLE berita (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    konten TEXT NOT NULL,
    ringkasan VARCHAR(500) NULL,
    gambar VARCHAR(255) NULL,
    author_id INT NULL,
    is_published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert sample berita
INSERT INTO berita (judul, slug, konten, ringkasan, author_id) VALUES
('Penerimaan Siswa Baru Tahun Ajaran 2026/2027', 'penerimaan-siswa-baru-2026-2027', 
 'SD Nusantara Cerdas membuka pendaftaran siswa baru untuk tahun ajaran 2026/2027. Pendaftaran dibuka mulai tanggal 1 Juni hingga 31 Juli 2026. Calon wali murid dapat mendaftar melalui website resmi sekolah atau datang langsung ke sekolah pada jam kerja.\n\nPersyaratan pendaftaran:\n1. Usia minimal 6 tahun pada 1 Juli 2026\n2. Fotokopi akta kelahiran\n3. Fotokopi Kartu Keluarga\n4. Pas foto 3x4 sebanyak 4 lembar\n5. Surat keterangan sehat dari dokter',
 'SD Nusantara Cerdas membuka pendaftaran siswa baru untuk tahun ajaran 2026/2027. Pendaftaran dibuka mulai 1 Juni - 31 Juli 2026.', 1),

('Juara 1 Olimpiade Matematika Tingkat Kabupaten', 'juara-1-olimpiade-matematika',
 'Siswa SD Nusantara Cerdas berhasil meraih Juara 1 Olimpiade Matematika tingkat Kabupaten yang diselenggarakan pada tanggal 15 Maret 2026. Prestasi membanggakan ini diraih oleh Muhammad Rizky, siswa kelas 5.\n\nDengan bimbingan dari Ibu Siti Rahmawati, S.Pd., Muhammad Rizky berhasil mengalahkan 150 peserta dari 45 sekolah dasar se-kabupaten.',
 'Siswa SD Nusantara Cerdas berhasil meraih Juara 1 Olimpiade Matematika tingkat Kabupaten.', 1),

('Peringatan Hari Pendidikan Nasional 2026', 'peringatan-hardiknas-2026',
 'SD Nusantara Cerdas mengadakan upacara peringatan Hari Pendidikan Nasional pada tanggal 2 Mei 2026. Kegiatan diawali dengan upacara bendera yang diikuti oleh seluruh siswa, guru, dan karyawan.\n\nSerangkaian lomba juga diadakan dalam rangka memperingati Hardiknas, antara lain lomba cerdas cermat, lomba menulis puisi, dan lomba menggambar.',
 'SD Nusantara Cerdas mengadakan upacara peringatan Hari Pendidikan Nasional dengan berbagai kegiatan lomba.', 1);

-- -----------------------------------------
-- Tabel: prestasi
-- -----------------------------------------
CREATE TABLE prestasi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    kategori ENUM('akademik', 'non-akademik', 'olahraga', 'seni') NOT NULL,
    tingkat ENUM('kecamatan', 'kabupaten', 'provinsi', 'nasional', 'internasional') NOT NULL,
    tanggal DATE NOT NULL,
    gambar VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample prestasi
INSERT INTO prestasi (judul, deskripsi, kategori, tingkat, tanggal) VALUES
('Juara 1 Olimpiade Matematika', 'Muhammad Rizky meraih Juara 1 Olimpiade Matematika tingkat Kabupaten, mengalahkan 150 peserta dari 45 SD.', 'akademik', 'kabupaten', '2026-03-15'),
('Juara 2 Lomba Cerdas Cermat', 'Tim Cerdas Cermat SD Nusantara Cerdas meraih Juara 2 tingkat Provinsi.', 'akademik', 'provinsi', '2026-02-20'),
('Juara 1 Lomba Pencak Silat', 'Anisa Putri meraih medali emas Pencak Silat kategori tanding kelas C tingkat Kabupaten.', 'olahraga', 'kabupaten', '2026-01-18'),
('Juara 3 Lomba Menari Tradisional', 'Tim tari SD Nusantara Cerdas meraih Juara 3 Lomba Tari Tradisional tingkat Provinsi.', 'seni', 'provinsi', '2025-11-25'),
('Juara 1 Lomba Pidato Bahasa Indonesia', 'Siti Aisyah meraih Juara 1 Lomba Pidato tingkat Kecamatan.', 'akademik', 'kecamatan', '2025-10-10'),
('Juara 2 Lomba Futsal', 'Tim Futsal SD Nusantara Cerdas meraih Juara 2 Turnamen Futsal antar SD tingkat Kabupaten.', 'olahraga', 'kabupaten', '2025-09-05');

-- -----------------------------------------
-- Tabel: pendaftaran
-- -----------------------------------------
CREATE TABLE pendaftaran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_pendaftaran VARCHAR(20) NOT NULL UNIQUE,
    nama_siswa VARCHAR(100) NOT NULL,
    tempat_lahir VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    agama VARCHAR(50) NOT NULL,
    alamat TEXT NOT NULL,
    nama_ayah VARCHAR(100) NOT NULL,
    pekerjaan_ayah VARCHAR(100) NULL,
    nama_ibu VARCHAR(100) NOT NULL,
    pekerjaan_ibu VARCHAR(100) NULL,
    no_telepon VARCHAR(20) NOT NULL,
    email VARCHAR(100) NULL,
    asal_tk VARCHAR(100) NULL,
    status ENUM('pending', 'diterima', 'ditolak') DEFAULT 'pending',
    catatan TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- -----------------------------------------
-- Tabel: kritik_saran
-- -----------------------------------------
CREATE TABLE kritik_saran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NULL,
    kategori ENUM('kritik', 'saran', 'pertanyaan') NOT NULL,
    pesan TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------
-- Tabel: settings (untuk konfigurasi website)
-- -----------------------------------------
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO settings (setting_key, setting_value) VALUES
('nama_sekolah', 'SD Nusantara Cerdas'),
('alamat', 'Jl. Pendidikan No. 123, Kec. Cerdas, Kab. Nusantara'),
('telepon', '(021) 1234567'),
('email', 'info@sdnusantara.sch.id'),
('visi', 'Menjadi sekolah dasar unggulan yang menghasilkan generasi cerdas, berkarakter, dan berdaya saing global.'),
('misi', 'Menyelenggarakan pendidikan berkualitas|Mengembangkan potensi siswa secara optimal|Membangun karakter siswa yang berakhlak mulia|Menciptakan lingkungan belajar yang kondusif dan menyenangkan|Menjalin kerjasama yang baik dengan orang tua dan masyarakat'),
('tahun_ajaran', '2026/2027'),
('pendaftaran_buka', '1'),
('sambutan_kepsek', 'Assalamualaikum Wr. Wb.\n\nSelamat datang di website resmi SD Nusantara Cerdas. Kami berkomitmen untuk memberikan pendidikan terbaik bagi putra-putri Anda. Dengan tenaga pengajar yang profesional dan fasilitas yang memadai, kami yakin dapat membentuk generasi yang cerdas, berkarakter, dan siap menghadapi tantangan masa depan.\n\nKami mengundang seluruh orang tua dan masyarakat untuk turut berpartisipasi dalam memajukan pendidikan di SD Nusantara Cerdas.\n\nWassalamualaikum Wr. Wb.');
