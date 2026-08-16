use lcov2;
set names utf8mb4;
create table if not exists employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    position VARCHAR(100) NOT NULL,
    hire_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO employees (name, phone, position, hire_date) VALUES
('ສົມຊາຍ ພົມມະຈັນ', '02055112233', 'ຜູ້ຈັດການທົ່ວໄປ', '2023-01-15'),
('ຄຳພູນ ວົງໄຊ', '02055223344', 'ນັກບັນຊີ', '2023-03-01'),
('ຈັນທະສອນ ສາຍະສິດ', '02055334455', 'ວິສະວະກອນຊອບແວ', '2023-05-10'),
('ສຸກດາວັນ ອິນທະວົງ', '02055445566', 'ພະນັກງານຂາຍ', '2023-06-20'),
('ແສງຈັນ ເກດທະວົງ', '02055556677', 'ພະນັກງານ HR', '2023-08-12'),
('ບຸນມີ ສຸກຂະວົງ', '02055667788', 'ພະນັກງານ IT Support', '2023-09-01'),
('ວິໄລພອນ ໄຊຍະວົງ', '02055778899', 'ນັກການຕະຫຼາດ', '2024-01-10'),
('ພອນສະຫວັນ ແກ້ວມະນີ', '02055889900', 'ພະນັກງານການເງິນ', '2024-02-15'),
('ອານຸສອນ ສີສະຫວັດ', '02055990011', 'ຜູ້ຊ່ວຍຜູ້ຈັດການ', '2024-04-01'),
('ມະລີວັນ ສຸນດາລາ', '02055001122', 'ພະນັກງານຕ້ອນຮັບ', '2024-05-20');