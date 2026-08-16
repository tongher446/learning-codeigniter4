use lcov2;
drop table if exists customers;

CREATE TABLE customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    appointment_date DATE not null COMMENT 'ນັດເບິ່ງຊັບ',
    contact_status VARCHAR(100) NULL COMMENT 'ພົວພັນເບິ່ງຊັບ' DEFAULT 'doing',
    view_date DATETIME DEFAULT NULL COMMENT 'ວັນທີເບິ່ງຊັບ',
    sale_status VARCHAR(100) DEFAULT NULL COMMENT 'ປິດການຂາຍ' default 'doing',
    land_deed_running_status VARCHAR(100) DEFAULT NULL COMMENT 'ແລ່ນໃບຕາດິນ' default 'doing',
    finish_date DATETIME DEFAULT NULL COMMENT 'ວັນທີຂາຍສຳເລັດ',
    note TEXT DEFAULT NULL COMMENT 'ໝາຍເຫດ',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);