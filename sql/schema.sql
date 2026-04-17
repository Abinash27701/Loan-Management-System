-- Loan Management System schema
CREATE DATABASE IF NOT EXISTS `lms_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `lms_db`;

DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS repayments;
DROP TABLE IF EXISTS loan_applications;
DROP TABLE IF EXISTS loan_types;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(32) NOT NULL UNIQUE,
    description VARCHAR(128) NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(128) NOT NULL UNIQUE,
    phone VARCHAR(32) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT UNSIGNED NOT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_role_id (role_id),
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE password_resets (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    token VARCHAR(128) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_user_id (user_id),
    KEY idx_expires_at (expires_at),
    CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE loan_types (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    interest_rate DECIMAL(5,2) NOT NULL,
    term_months SMALLINT UNSIGNED NOT NULL,
    penalty_rate DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    status TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE loan_applications (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    loan_type_id INT UNSIGNED NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    term_months SMALLINT UNSIGNED NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    document_path VARCHAR(255) NULL,
    applied_at DATETIME NOT NULL,
    reviewed_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_user_id (user_id),
    KEY idx_loan_type_id (loan_type_id),
    CONSTRAINT fk_applications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_applications_loantype FOREIGN KEY (loan_type_id) REFERENCES loan_types(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE repayments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    loan_application_id INT UNSIGNED NOT NULL,
    installment_number SMALLINT UNSIGNED NOT NULL,
    amount_due DECIMAL(12,2) NOT NULL,
    amount_paid DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    penalty_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    due_date DATE NOT NULL,
    paid_at DATETIME NULL,
    status ENUM('pending','paid','overdue') NOT NULL DEFAULT 'pending',
    PRIMARY KEY (id),
    KEY idx_loan_application_id (loan_application_id),
    KEY idx_status (status),
    CONSTRAINT fk_repayments_application FOREIGN KEY (loan_application_id) REFERENCES loan_applications(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE transactions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    loan_application_id INT UNSIGNED NOT NULL,
    type ENUM('payment','fee','adjustment') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    transaction_date DATETIME NOT NULL,
    remarks VARCHAR(255) NULL,
    PRIMARY KEY (id),
    KEY idx_user_id (user_id),
    KEY idx_loan_application_id (loan_application_id),
    CONSTRAINT fk_transactions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_transactions_application FOREIGN KEY (loan_application_id) REFERENCES loan_applications(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE audit_logs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    action VARCHAR(128) NOT NULL,
    details TEXT NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_user_id (user_id),
    CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO roles (name, description) VALUES
('admin', 'Administrator with full access'),
('borrower', 'Borrower with loan application access');

INSERT INTO users (first_name, last_name, email, phone, password, role_id, status, created_at)
VALUES ('Admin', 'User', 'admin@example.com', '+10000000000', '$2y$10$8gDuE6cargE1rowhif9D..MbrH53.BxkYxsgTAOEQYqrIKzbwj/mu', 1, 'active', NOW());

INSERT INTO loan_types (name, interest_rate, term_months, penalty_rate, status, created_at) VALUES
('Personal Loan', 14.50, 24, 2.00, 1, NOW()),
('Business Loan', 12.00, 36, 2.50, 1, NOW()),
('Emergency Loan', 18.00, 12, 3.00, 1, NOW());

CREATE INDEX idx_transactions_user_date ON transactions(user_id, transaction_date);
CREATE INDEX idx_repayments_due ON repayments(due_date);
CREATE INDEX idx_applications_status ON loan_applications(status);
