SET NAMES utf8mb4;
DROP DATABASE IF EXISTS bai4_bao_hong;
CREATE DATABASE bai4_bao_hong CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bai4_bao_hong;

CREATE TABLE nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_so VARCHAR(12) NOT NULL UNIQUE,
    ho_ten VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE phong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_phong VARCHAR(10) NOT NULL UNIQUE,
    ten_phong VARCHAR(50) NOT NULL
);

CREATE TABLE thiet_bi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_thiet_bi VARCHAR(20) NOT NULL UNIQUE,
    ten_thiet_bi VARCHAR(100) NOT NULL,
    phong_id INT NOT NULL,
    FOREIGN KEY (phong_id) REFERENCES phong(id)
);

CREATE TABLE bao_hong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoi_dung_id INT NOT NULL,
    thiet_bi_id INT NOT NULL,
    muc_do ENUM('Nhẹ','Trung bình','Nghiêm trọng') NOT NULL,
    mo_ta VARCHAR(500) NOT NULL,
    trang_thai ENUM('Chờ xử lý','Đang sửa','Đã sửa') NOT NULL DEFAULT 'Chờ xử lý',
    ngay_bao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id),
    FOREIGN KEY (thiet_bi_id) REFERENCES thiet_bi(id)
);

INSERT INTO nguoi_dung (ma_so, ho_ten, email) VALUES
('SV000001', 'Chu Văn An', 'an211104@egmail.com'),
('SV000002', 'Trương Nguyên Anh', 'anh310804@gmail.com.com'),
('SV000003', 'An Hữu Trân', 'tran010904@gmail.com.com');

INSERT INTO phong (ma_phong, ten_phong) VALUES
('A101', 'Phòng máy 1'),
('A102', 'Phòng máy 2');

INSERT INTO thiet_bi (ma_thiet_bi, ten_thiet_bi, phong_id) VALUES
('TB01', 'Máy chiếu', 1),
('TB02', 'Máy tính số 1', 1),
('TB03', 'Điều hòa', 2),
('TB04', 'Bàn phím', 2);

INSERT INTO bao_hong (nguoi_dung_id, thiet_bi_id, muc_do, mo_ta, trang_thai, ngay_bao) VALUES
(1, 1, 'Nghiêm trọng', 'Máy chiếu không lên hình', 'Chờ xử lý', '2026-12-21 08:15:00'),
(2, 2, 'Trung bình', 'Máy tính khởi động rất chậm', 'Đang sửa', '2026-12-22 09:30:00'),
(3, 3, 'Nghiêm trọng', 'Điều hòa bị chảy nước', 'Chờ xử lý', '2026-12-23 14:00:00'),
(1, 4, 'Nhẹ', 'Bàn phím bị kẹt phím cách', 'Đã sửa', '2026-12-24 10:45:00');

SELECT b.id, n.ho_ten, p.ma_phong, t.ten_thiet_bi, b.muc_do, b.trang_thai, b.ngay_bao
FROM bao_hong b
JOIN nguoi_dung n ON n.id = b.nguoi_dung_id
JOIN thiet_bi t ON t.id = b.thiet_bi_id
JOIN phong p ON p.id = t.phong_id
ORDER BY b.ngay_bao DESC;

SELECT b.id, p.ma_phong, t.ten_thiet_bi, b.mo_ta
FROM bao_hong b
JOIN thiet_bi t ON t.id = b.thiet_bi_id
JOIN phong p ON p.id = t.phong_id
WHERE b.muc_do = 'Nghiêm trọng' AND b.trang_thai = 'Chờ xử lý';

SELECT t.ten_thiet_bi, b.mo_ta, b.trang_thai
FROM bao_hong b
JOIN thiet_bi t ON t.id = b.thiet_bi_id
JOIN phong p ON p.id = t.phong_id
WHERE p.ma_phong = 'A101';

SELECT n.ho_ten, t.ten_thiet_bi, b.mo_ta, b.ngay_bao
FROM bao_hong b
JOIN nguoi_dung n ON n.id = b.nguoi_dung_id
JOIN thiet_bi t ON t.id = b.thiet_bi_id
WHERE n.ma_so = 'SV000001';
