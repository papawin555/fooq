-- database.sql
-- สร้างฐานข้อมูลและตารางทั้งหมดสำหรับระบบ FOOQ
-- วิธีใช้: เปิด phpMyAdmin (http://localhost/phpmyadmin) แล้ว Import ไฟล์นี้
-- (ถ้าเคย import เวอร์ชันเก่าไปแล้ว ให้ลบฐานข้อมูล fooq_db เดิมทิ้งก่อน แล้ว import ใหม่
--  เพื่อให้ได้ตาราง categories / menu_items / cart_items ที่เพิ่มเข้ามาใหม่)

CREATE DATABASE IF NOT EXISTS fooq_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE fooq_db;

-- ผู้ใช้งาน
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- หมวดหมู่สินค้า
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    icon VARCHAR(10) NOT NULL
);

-- รายการเมนู/สินค้า
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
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

-- ข้อมูลตัวอย่าง: เมนู (ตัวที่ is_featured = 1 คือรายการที่ใช้ในแบนเนอร์โปรโมชันหน้าแรก)
INSERT INTO menu_items (category_id, name, price, is_featured) VALUES
(1, 'ข้าวกะเพราไก่ไข่ดาว', 45, 0),
(1, 'ผัดไทยกุ้งสด', 50, 0),
(1, 'ข้าวมันไก่', 40, 0),
(2, 'ชาไทยเย็น', 25, 0),
(2, 'ป้านันท์ ซิกเนเจอร์สมูทตี้', 35, 1),
(2, 'น้ำมะนาวโซดา', 20, 0),
(3, 'ขนมโดนัทจิ๋ว', 20, 0),
(3, 'บราวนี่ช็อกโกแลต', 30, 0);

-- หมายเหตุ: สมัครสมาชิกผ่านหน้าเว็บเพื่อสร้างผู้ใช้ทดสอบ (รหัสผ่านจะถูก hash ให้อัตโนมัติ)
