CREATE DATABASE IF NOT EXISTS `db_manajemen_siswa` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `db_manajemen_siswa`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L','P'),
  `nip` VARCHAR(30) UNIQUE,
  `tempat_lahir` VARCHAR(50),
  `tanggal_lahir` DATE,
  `alamat` TEXT,
  `no_telepon` VARCHAR(15),
  `email` VARCHAR(100) UNIQUE,
  `role` ENUM('admin','guru'),
  `jabatan` VARCHAR(100),
  `bidang_studi` VARCHAR(100),
  `foto` VARCHAR(255),
  `status` ENUM('aktif','nonaktif','pensiun','pindah'),
  `last_login` TIMESTAMP NULL,
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kelas` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `kode_kelas` VARCHAR(10) NOT NULL UNIQUE,
  `nama_kelas` VARCHAR(50) NOT NULL,
  `tingkat` ENUM('X','XI','XII') NOT NULL,
  `jurusan` VARCHAR(50),
  `wali_kelas_id` INT NULL,
  `kapasitas` INT,
  `ruangan` VARCHAR(20),
  `tahun_ajaran` VARCHAR(9),
  `semester` ENUM('ganjil','genap'),
  `status` ENUM('aktif','nonaktif'),
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP,
  CONSTRAINT `fk_kelas_wali_kelas_id` FOREIGN KEY (`wali_kelas_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `siswa` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `nis` VARCHAR(20) NOT NULL UNIQUE,
  `nisn` VARCHAR(20) NOT NULL UNIQUE,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L','P') NOT NULL,
  `tempat_lahir` VARCHAR(50),
  `tanggal_lahir` DATE,
  `agama` VARCHAR(20),
  `alamat` TEXT,
  `rt_rw` VARCHAR(10),
  `kelurahan` VARCHAR(50),
  `kecamatan` VARCHAR(50),
  `kota` VARCHAR(50),
  `provinsi` VARCHAR(50),
  `kode_pos` VARCHAR(10),
  `no_telepon` VARCHAR(15),
  `email` VARCHAR(100),
  `nama_ayah` VARCHAR(100),
  `nama_ibu` VARCHAR(100),
  `pekerjaan_ayah` VARCHAR(100),
  `pekerjaan_ibu` VARCHAR(100),
  `no_telepon_ortu` VARCHAR(15),
  `kelas_id` INT,
  `foto` VARCHAR(255),
  `status` ENUM('aktif','alumni','pindah','keluar','dropout'),
  `tahun_masuk` YEAR,
  `tahun_keluar` YEAR,
  `total_poin_prestasi` INT,
  `total_poin_pelanggaran` INT,
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP,
  CONSTRAINT `fk_siswa_kelas_id` FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mata_pelajaran` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `kode_mapel` VARCHAR(10) NOT NULL UNIQUE,
  `nama_mapel` VARCHAR(100) NOT NULL,
  `kategori` ENUM('umum','jurusan','peminatan','ekstrakurikuler'),
  `tingkat` ENUM('X','XI','XII','semua'),
  `jurusan` VARCHAR(50),
  `guru_id` INT NULL,
  `kelas_id` INT NULL,
  `semester` ENUM('ganjil','genap','tahunan'),
  `tahun_ajaran` VARCHAR(9),
  `jam_per_minggu` INT,
  `deskripsi` TEXT,
  `status` ENUM('aktif','nonaktif'),
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP,
  CONSTRAINT `fk_mata_pelajaran_guru_id` FOREIGN KEY (`guru_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_mata_pelajaran_kelas_id` FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `jam_pelajaran` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `sesi` INT NOT NULL,
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NOT NULL,
  `keterangan` VARCHAR(50),
  `jenis` ENUM('normal','istirahat','upacara','khusus'),
  `hari` ENUM('senin'-'minggu','semua'),
  `status` ENUM('aktif','nonaktif'),
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `semester` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `tahun_ajaran` VARCHAR(9) NOT NULL,
  `semester` ENUM('ganjil','genap') NOT NULL,
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_selesai` DATE NOT NULL,
  `status` ENUM('aktif','selesai','akan_datang'),
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP,
  `unique_semester` COMPOSITE UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tahun_ajaran` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `tahun_ajaran` VARCHAR(9) NOT NULL UNIQUE,
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_selesai` DATE NOT NULL,
  `status` ENUM('aktif','selesai','akan_datang'),
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `jadwal_kelas` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `hari` ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `sesi` INT NOT NULL,
  `mapel_id` INT,
  `kelas_id` INT,
  `guru_id` INT,
  `ruangan` VARCHAR(20),
  `tahun_ajaran` VARCHAR(9),
  `semester` ENUM('ganjil','genap'),
  `status` ENUM('aktif','nonaktif'),
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP,
  `unique_jadwal` COMPOSITE UNIQUE,
  CONSTRAINT `fk_jadwal_kelas_mapel_id` FOREIGN KEY (`mapel_id`) REFERENCES `mata_pelajaran`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_jadwal_kelas_kelas_id` FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_jadwal_kelas_guru_id` FOREIGN KEY (`guru_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `absensi` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `siswa_id` INT NOT NULL,
  `mapel_id` INT NOT NULL,
  `tanggal` DATE NOT NULL,
  `sesi` INT NOT NULL,
  `status` ENUM('hadir','sakit','izin','alfa','terlambat','dinas','cuti'),
  `keterangan` TEXT,
  `waktu_absen` TIMESTAMP,
  `guru_id` INT NULL,
  `metode_absen` ENUM('manual','qr_code','fingerprint','face_recognition'),
  `latitude` DECIMAL(-10.8),
  `longitude` DECIMAL(-11.8),
  `bukti_izin` VARCHAR(255),
  `verified_by` INT NULL,
  `verified_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP,
  `unique_absensi` COMPOSITE UNIQUE,
  CONSTRAINT `fk_absensi_siswa_id` FOREIGN KEY (`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_absensi_mapel_id` FOREIGN KEY (`mapel_id`) REFERENCES `mata_pelajaran`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_absensi_guru_id` FOREIGN KEY (`guru_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_absensi_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `poin_kategori` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `jenis` ENUM('prestasi','pelanggaran') NOT NULL,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT,
  `poin_min` INT,
  `poin_max` INT,
  `sanksi` TEXT,
  `penghargaan` TEXT,
  `status` ENUM('aktif','nonaktif'),
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `poin_prestasi` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `siswa_id` INT NOT NULL,
  `jenis_prestasi` ENUM('akademik','non-akademik','sosial','olahraga','seni','lainnya'),
  `kategori` ENUM('prestasi','penghargaan','lomba','kejuaraan'),
  `nama_prestasi` VARCHAR(200) NOT NULL,
  `deskripsi` TEXT,
  `tingkat` ENUM('sekolah','kecamatan','kabupaten','provinsi','nasional','internasional') NOT NULL,
  `peringkat` ENUM('juara_1','juara_2','juara_3','harapan','partisipasi'),
  `poin` INT NOT NULL,
  `tanggal` DATE NOT NULL,
  `penyelenggara` VARCHAR(100),
  `lokasi` VARCHAR(100),
  `keterangan` TEXT,
  `dokumen` VARCHAR(255),
  `foto` VARCHAR(255),
  `created_by` INT NULL,
  `status` ENUM('pending','approved','rejected'),
  `approved_by` INT NULL,
  `approved_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP,
  CONSTRAINT `fk_poin_prestasi_siswa_id` FOREIGN KEY (`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_poin_prestasi_created_by` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_poin_prestasi_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `poin_pelanggaran` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `siswa_id` INT NOT NULL,
  `jenis_pelanggaran` ENUM('ringan','sedang','berat') NOT NULL,
  `kategori_pelanggaran` VARCHAR(100),
  `deskripsi` TEXT NOT NULL,
  `poin` INT NOT NULL,
  `tanggal` DATE NOT NULL,
  `sanksi` TEXT,
  `lokasi` VARCHAR(100),
  `saksi` VARCHAR(100),
  `ditindak_oleh` INT NULL,
  `status` ENUM('pending','ditindak','selesai'),
  `tindak_lanjut` TEXT,
  `follow_up_by` INT NULL,
  `follow_up_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP,
  CONSTRAINT `fk_poin_pelanggaran_siswa_id` FOREIGN KEY (`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_poin_pelanggaran_ditindak_oleh` FOREIGN KEY (`ditindak_oleh`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_poin_pelanggaran_follow_up_by` FOREIGN KEY (`follow_up_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `aktivitas_siswa` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `siswa_id` INT NOT NULL,
  `jenis_aktivitas` ENUM('absensi','prestasi','pelanggaran','perubahan_data','lainnya') NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `tanggal` DATE NOT NULL,
  `waktu` TIME NOT NULL,
  `created_by` INT NULL,
  `referensi_id` INT,
  `referensi_tabel` VARCHAR(50),
  `created_at` TIMESTAMP,
  CONSTRAINT `fk_aktivitas_siswa_siswa_id` FOREIGN KEY (`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_aktivitas_siswa_created_by` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT,
  `setting_group` VARCHAR(50),
  `setting_type` ENUM('text','number','boolean','json','date','time'),
  `label` VARCHAR(100),
  `description` TEXT,
  `options` TEXT,
  `is_public` BOOLEAN,
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `activity` VARCHAR(255) NOT NULL,
  `module` VARCHAR(50),
  `action` VARCHAR(50),
  `details` TEXT,
  `ip_address` VARCHAR(45),
  `user_agent` TEXT,
  `referrer` VARCHAR(255),
  `created_at` TIMESTAMP,
  CONSTRAINT `fk_activity_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `type` ENUM('info','warning','success','danger'),
  `is_read` BOOLEAN,
  `link` VARCHAR(255),
  `data` JSON,
  `created_at` TIMESTAMP,
  `read_at` TIMESTAMP NULL,
  CONSTRAINT `fk_notifications_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed admin (password: admin123)
INSERT INTO `users` (`username`,`password`,`nama_lengkap`,`jenis_kelamin`,`role`) VALUES ('admin','$2y$10$6d.IUaf2w5a4/.1EX51Zduiq4bpVWRjXGGk.l1zYqGBdAju02XiO6','Administrator','L','admin');
