CREATE DATABASE IF NOT EXISTS clothing_store
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE clothing_store;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    address VARCHAR(255) DEFAULT NULL,
    age TINYINT UNSIGNED DEFAULT NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS is_admin TINYINT(1) NOT NULL DEFAULT 0;

CREATE TABLE IF NOT EXISTS customers (
    customer_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    date_added TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    added_by INT UNSIGNED DEFAULT NULL,
    last_updated_by INT UNSIGNED DEFAULT NULL,
    last_updated TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME DEFAULT NULL,
    deleted_by INT UNSIGNED DEFAULT NULL,
    CONSTRAINT fk_customers_added_by FOREIGN KEY (added_by)
        REFERENCES users(user_id) ON DELETE SET NULL,
    CONSTRAINT fk_customers_last_updated_by FOREIGN KEY (last_updated_by)
        REFERENCES users(user_id) ON DELETE SET NULL,
    CONSTRAINT fk_customers_deleted_by FOREIGN KEY (deleted_by)
        REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_customers_deleted (deleted_at)
) ENGINE=InnoDB;

ALTER TABLE customers
    ADD COLUMN IF NOT EXISTS deleted_at DATETIME DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS deleted_by INT UNSIGNED DEFAULT NULL;

SET @customer_deleted_index_exists = (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'customers'
      AND INDEX_NAME = 'idx_customers_deleted'
);
SET @customer_deleted_index_sql = IF(
    @customer_deleted_index_exists = 0,
    'ALTER TABLE customers ADD INDEX idx_customers_deleted (deleted_at)',
    'SELECT 1'
);
PREPARE customer_deleted_index_stmt FROM @customer_deleted_index_sql;
EXECUTE customer_deleted_index_stmt;
DEALLOCATE PREPARE customer_deleted_index_stmt;

SET @customer_deleted_fk_exists = (
    SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'customers'
      AND CONSTRAINT_NAME = 'fk_customers_deleted_by'
);
SET @customer_deleted_by_type = (
    SELECT COLUMN_TYPE
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'user_id'
);
SET @customer_deleted_by_sql = IF(
    @customer_deleted_fk_exists = 0,
    CONCAT(
        'ALTER TABLE customers MODIFY COLUMN deleted_by ',
        @customer_deleted_by_type,
        ' DEFAULT NULL'
    ),
    'SELECT 1'
);
PREPARE customer_deleted_by_stmt FROM @customer_deleted_by_sql;
EXECUTE customer_deleted_by_stmt;
DEALLOCATE PREPARE customer_deleted_by_stmt;

SET @customer_deleted_fk_sql = IF(
    @customer_deleted_fk_exists = 0,
    'ALTER TABLE customers ADD CONSTRAINT fk_customers_deleted_by FOREIGN KEY (deleted_by) REFERENCES users(user_id) ON DELETE SET NULL',
    'SELECT 1'
);
PREPARE customer_deleted_fk_stmt FROM @customer_deleted_fk_sql;
EXECUTE customer_deleted_fk_stmt;
DEALLOCATE PREPARE customer_deleted_fk_stmt;

CREATE TABLE IF NOT EXISTS orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    clothing_item VARCHAR(100) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    date_added TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    added_by INT UNSIGNED DEFAULT NULL,
    last_updated_by INT UNSIGNED DEFAULT NULL,
    last_updated TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME DEFAULT NULL,
    deleted_by INT UNSIGNED DEFAULT NULL,
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id) ON DELETE CASCADE,
    CONSTRAINT fk_orders_added_by FOREIGN KEY (added_by)
        REFERENCES users(user_id) ON DELETE SET NULL,
    CONSTRAINT fk_orders_last_updated_by FOREIGN KEY (last_updated_by)
        REFERENCES users(user_id) ON DELETE SET NULL,
    CONSTRAINT fk_orders_deleted_by FOREIGN KEY (deleted_by)
        REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_orders_deleted (deleted_at)
) ENGINE=InnoDB;

ALTER TABLE customers
    ADD COLUMN IF NOT EXISTS date_added TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE orders
    ADD COLUMN IF NOT EXISTS date_added TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE orders
    ADD COLUMN IF NOT EXISTS image_path VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS deleted_at DATETIME DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS deleted_by INT UNSIGNED DEFAULT NULL;

CREATE TABLE IF NOT EXISTS audit_logs (
    log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL,
    action VARCHAR(20) NOT NULL,
    entity VARCHAR(30) NOT NULL,
    record_id INT NOT NULL,
    details VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

SET @audit_user_fk_name = (
    SELECT CONSTRAINT_NAME
    FROM information_schema.KEY_COLUMN_USAGE
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'audit_logs'
      AND COLUMN_NAME = 'user_id'
      AND REFERENCED_TABLE_NAME = 'users'
    LIMIT 1
);
SET @audit_user_fk_sql = IF(
    @audit_user_fk_name IS NULL,
    'SELECT 1',
    CONCAT('ALTER TABLE audit_logs DROP FOREIGN KEY `', @audit_user_fk_name, '`')
);
PREPARE audit_user_fk_stmt FROM @audit_user_fk_sql;
EXECUTE audit_user_fk_stmt;
DEALLOCATE PREPARE audit_user_fk_stmt;

SET @audit_user_column_type = (
    SELECT COLUMN_TYPE
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'user_id'
);
SET @audit_user_column_sql = CONCAT(
    'ALTER TABLE audit_logs MODIFY COLUMN user_id ',
    @audit_user_column_type,
    ' NULL'
);
PREPARE audit_user_column_stmt FROM @audit_user_column_sql;
EXECUTE audit_user_column_stmt;
DEALLOCATE PREPARE audit_user_column_stmt;

ALTER TABLE audit_logs
    ADD CONSTRAINT fk_audit_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE SET NULL;
