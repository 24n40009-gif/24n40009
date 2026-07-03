CREATE DATABASE IF NOT EXISTS uaskte CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uaskte;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email_sha512 CHAR(128) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    raw_id_base64url TEXT NULL,
    public_key TEXT NULL,
    credential_alg INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS user_audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action ENUM('CREATE', 'UPDATE', 'DELETE') NOT NULL,
    changed_by INT NOT NULL,
    old_data JSON NULL,
    new_data JSON NULL,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (email_sha512, name, phone, role) VALUES
(
    '6b83b3d97465dd0f8e048a5cd3106d31fa0395422d09194ce5b3e9860960859240aee17b5cc636db3172909a3ba566fd94c3b3e67321e2ea59b6fd4b229ce549',
    'Admin UAS',
    '6282130237505',
    'admin'
);
