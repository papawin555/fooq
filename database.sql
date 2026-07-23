-- database.sql
-- สร้างฐานข้อมูลและตารางทั้งหมดสำหรับระบบ FOOQ (ลูกค้า / แม่ค้าพ่อค้า / แอดมิน)
-- วิธีใช้: เปิด phpMyAdmin (http://localhost/phpmyadmin) แล้ว Import ไฟล์นี้
-- (ถ้าเคย import เวอร์ชันเก่าไปแล้ว ให้ลบฐานข้อมูล fooq_db เดิมทิ้งก่อน แล้ว import ใหม่
--  เพื่อให้ได้ตาราง shops และคอลัมน์ role / status ที่เพิ่มเข้ามาใหม่)

CREATE DATABASE IF NOT EXISTS fooq_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE fooq_db;

-- ผู้ใช้งาน (customer = ลูกค้าทั่วไป, vendor = แม่ค้า/พ่อค้า, admin = ผู้ดูแลระบบ)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'vendor', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ร้านค้าของแม่ค้า/พ่อค้า (ต้องรอแอดมินอนุมัติก่อนจึงจะใช้งานในแอปได้)
CREATE TABLE IF NOT EXISTS shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendor_user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- หมวดหมู่สินค้า
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    icon VARCHAR(10) NOT NULL
);

-- รายการเมนู/สินค้า
-- shop_id = NULL หมายถึงเมนูกลางที่แอดมินเพิ่มเอง (ไม่ผูกกับร้านค้าไหน)
-- เมนูที่แม่ค้า/พ่อค้าเพิ่มเองจะเริ่มที่ status = 'pending' เสมอ ต้องรอแอดมินอนุมัติ
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NULL,
    category_id INT NULL,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ตะกร้าสินค้า (ผูกกับผู้ใช้แต่ละคน)
CREATE TABLE IF NOT EXISTS cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_user_item (user_id, menu_item_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

-- ข้อมูลตัวอย่าง: หมวดหมู่
INSERT INTO categories (name, icon) VALUES
('อาหาร', '🍛'),
('น้ำ', '🥤'),
('ขนม', '🍩');

-- ข้อมูลตัวอย่าง: เมนูกลาง (เพิ่มโดยแอดมิน จึงอนุมัติอัตโนมัติ ไม่ผูกกับร้านค้าไหน)
INSERT INTO menu_items (shop_id, category_id, name, price, is_featured, status) VALUES
(NULL, 1, 'ข้าวกะเพราไก่ไข่ดาว', 45, 0, 'approved'),
(NULL, 1, 'ผัดไทยกุ้งสด', 50, 0, 'approved'),
(NULL, 1, 'ข้าวมันไก่', 40, 0, 'approved'),
(NULL, 2, 'ชาไทยเย็น', 25, 0, 'approved'),
(NULL, 2, 'ป้านันท์ ซิกเนเจอร์สมูทตี้', 35, 1, 'approved'),
(NULL, 2, 'น้ำมะนาวโซดา', 20, 0, 'approved'),
(NULL, 3, 'ขนมโดนัทจิ๋ว', 20, 0, 'approved'),
(NULL, 3, 'บราวนี่ช็อกโกแลต', 30, 0, 'approved');

-- หมายเหตุ:
-- * สมัครสมาชิกลูกค้าทั่วไป -> ผ่านหน้า index.php / register.php
-- * สมัครเป็นร้านค้า (แม่ค้า/พ่อค้า) -> ผ่านหน้า register_vendor.php (ร้านจะอยู่สถานะ "รออนุมัติ")
-- * สร้างบัญชีแอดมินคนแรก -> เปิดหน้า create_admin.php ครั้งเดียว (ใช้ได้เฉพาะตอนยังไม่มีแอดมินในระบบ)
