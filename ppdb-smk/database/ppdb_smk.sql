CREATE DATABASE IF NOT EXISTS ppdb_smk;
USE ppdb_smk;

-- Tabel users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('siswa','admin') DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel jurusan
CREATE TABLE jurusan (
    id_jurusan INT AUTO_INCREMENT PRIMARY KEY,
    nama_jurusan VARCHAR(100) NOT NULL,
    kuota INT NOT NULL DEFAULT 0
);

-- Tabel siswa
CREATE TABLE siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    nisn VARCHAR(20),
    nama_lengkap VARCHAR(100) NOT NULL,
    ttl VARCHAR(100),
    jk ENUM('L','P'),
    alamat TEXT,
    asal_sekolah VARCHAR(100),
    jurusan_id INT,
    no_hp VARCHAR(20),
    status ENUM('pending','verifikasi','diterima','ditolak') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (jurusan_id) REFERENCES jurusan(id_jurusan)
);

-- Tabel dokumen
CREATE TABLE dokumen (
    id_dokumen INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT,
    foto VARCHAR(255),
    kk VARCHAR(255),
    akta VARCHAR(255),
    raport VARCHAR(255),
    ijazah VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);

-- Tabel pengumuman
CREATE TABLE pengumuman (
    id_pengumuman INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT,
    hasil ENUM('Diterima','Cadangan','Ditolak'),
    keterangan TEXT,
    tanggal DATE,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);

-- Data awal
INSERT INTO jurusan (nama_jurusan, kuota) VALUES
('RPL', 36), ('TKJ', 36), ('Multimedia', 36);

INSERT INTO users (nama, email, password, role) VALUES
('Admin PPDB', 'admin@smk.sch.id', '$2y$10$examplehashedpassword', 'admin');