CREATE DATABASE IF NOT EXISTS jogjarescue CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jogjarescue;
CREATE TABLE IF NOT EXISTS fasilitas (
 id INT AUTO_INCREMENT PRIMARY KEY,
 osm_id VARCHAR(40) NOT NULL UNIQUE,
 nama VARCHAR(255) NOT NULL,
 kategori ENUM('Rumah Sakit','Pemadam Kebakaran','SAR','BPBD') NOT NULL,
 alamat TEXT, telepon VARCHAR(100),
 latitude DOUBLE NOT NULL, longitude DOUBLE NOT NULL,
 sumber VARCHAR(255) NOT NULL, tanggal_data DATE NOT NULL
);
