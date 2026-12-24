CREATE DATABASE IF NOT EXISTS campus_lost_and_found
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE campus_lost_and_found;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS notification_reads;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS audit_snapshots;
DROP TABLE IF EXISTS system_audit_logs;
DROP TABLE IF EXISTS faculty_activity_logs;
DROP TABLE IF EXISTS dispatch_slips;
DROP TABLE IF EXISTS custody_logs;
DROP TABLE IF EXISTS claims;
DROP TABLE IF EXISTS saved_searches;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS locations;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. USERS
CREATE TABLE users (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    campus_id        VARCHAR(30) NULL UNIQUE,
    username         VARCHAR(50) NULL UNIQUE,
    full_name        VARCHAR(120) NOT NULL,
    email            VARCHAR(150) NOT NULL UNIQUE,
    password_hash    VARCHAR(255) NOT NULL,
    role             ENUM('student', 'staff', 'security', 'admin') NOT NULL DEFAULT 'student',
    department       VARCHAR(100) NULL,
    phone            VARCHAR(25) NULL,
    profile_photo    VARCHAR(255) NULL,
    notify_reports   TINYINT(1) NOT NULL DEFAULT 1,
    notify_claims    TINYINT(1) NOT NULL DEFAULT 1,
    notify_retention TINYINT(1) NOT NULL DEFAULT 1,
    status           ENUM('Active', 'Deactivated') NOT NULL DEFAULT 'Active',
    created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. PASSWORD_RESETS
CREATE TABLE password_resets (
    reset_id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id             INT NOT NULL,
    security_token_hash VARCHAR(255) NOT NULL,
    expires_at          TIMESTAMP NOT NULL,
    is_used             TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_pr_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. CATEGORIES
CREATE TABLE categories (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    status        ENUM('Active', 'Disabled') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB;

-- 4. LOCATIONS
CREATE TABLE locations (
    location_id   INT AUTO_INCREMENT PRIMARY KEY,
    location_name VARCHAR(120) NOT NULL UNIQUE,
    status        ENUM('Active', 'Decommissioned') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB;

-- 5. ITEMS
CREATE TABLE items (
    item_id               INT AUTO_INCREMENT PRIMARY KEY,
    item_code             VARCHAR(30) NOT NULL UNIQUE,
    reporter_id           INT NULL,
    category_id           INT NULL,
    location_id           INT NULL,
    matched_item_id       INT NULL,
    report_type           ENUM('lost', 'found') NOT NULL,
    title                 VARCHAR(150) NOT NULL,
    description           TEXT NULL,
    photo_url             VARCHAR(255) NULL,
    department_code       VARCHAR(30) NULL,
    priority_level        ENUM('Normal', 'Low', 'Medium', 'High') NOT NULL DEFAULT 'Normal',
    is_flagged            TINYINT(1) NOT NULL DEFAULT 0,
    is_moderation_flagged TINYINT(1) NOT NULL DEFAULT 0,
    initial_custody       ENUM('Security Desk', 'Department Office', 'With Finder') NULL,
    event_date            DATE NULL,
    event_time            TIME NULL,
    security_review_note  TEXT NULL,
    moderation_note       TEXT NULL,
    status                ENUM('Active', 'In Custody', 'Pending Verification', 'Approved', 'Rejected', 'Resolved', 'Disposed') NOT NULL DEFAULT 'Active',
    visibility_status     ENUM('Published', 'Hidden') NOT NULL DEFAULT 'Published',
    recovered_at          TIMESTAMP NULL DEFAULT NULL,
    created_at            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_items_reporter
        FOREIGN KEY (reporter_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_items_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_items_location
        FOREIGN KEY (location_id) REFERENCES locations(location_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_items_match
        FOREIGN KEY (matched_item_id) REFERENCES items(item_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. SAVED_SEARCHES
CREATE TABLE saved_searches (
    search_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    keyword     VARCHAR(100) NULL,
    category_id INT NULL,
    location_id INT NULL,
    report_type ENUM('lost', 'found', 'all') NOT NULL DEFAULT 'all',
    is_active   TINYINT(1) NOT NULL DEFAULT 1,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_saved_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_saved_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_saved_location
        FOREIGN KEY (location_id) REFERENCES locations(location_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. CLAIMS
CREATE TABLE claims (
    claim_id             INT AUTO_INCREMENT PRIMARY KEY,
    claim_code           VARCHAR(30) NOT NULL UNIQUE,
    item_id              INT NULL,
    claimant_id          INT NULL,
    verified_by          INT NULL,
    claim_type           ENUM('standard', 'fast_track') NOT NULL DEFAULT 'standard',
    claimed_asset_label  VARCHAR(150) NULL,
    contact_phone        VARCHAR(25) NULL,
    ownership_proof_desc TEXT NULL,
    proof_file_url       VARCHAR(255) NULL,
    collection_time      ENUM('morning', 'afternoon', 'evening') NULL,
    declaration_agreed   TINYINT(1) NOT NULL DEFAULT 0,
    claim_status         ENUM('Pending', 'Approved', 'Rejected', 'Need Proof') NOT NULL DEFAULT 'Pending',
    officer_note         TEXT NULL,
    submitted_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    resolved_at          TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT fk_claims_item
        FOREIGN KEY (item_id) REFERENCES items(item_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_claims_claimant
        FOREIGN KEY (claimant_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_claims_verifier
        FOREIGN KEY (verified_by) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 8. CUSTODY_LOGS (1:0..1 with ITEMS via UNIQUE item_id)
CREATE TABLE custody_logs (
    custody_id              INT AUTO_INCREMENT PRIMARY KEY,
    item_id                 INT NOT NULL UNIQUE,
    officer_id              INT NULL,
    locker_id               VARCHAR(50) NULL,
    storage_note            TEXT NULL,
    recipient_name          VARCHAR(120) NULL,
    recipient_campus_id     VARCHAR(30) NULL,
    recipient_phone         VARCHAR(25) NULL,
    handover_date           DATE NULL,
    recipient_signature_url VARCHAR(255) NULL,
    verification_reference  VARCHAR(100) NULL,
    handover_note           TEXT NULL,
    disposal_reason         VARCHAR(150) NULL,
    disposal_details        TEXT NULL,
    storage_status          ENUM('Stored', 'Handed Over', 'Disposed') NOT NULL DEFAULT 'Stored',
    updated_at              TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_custody_item
        FOREIGN KEY (item_id) REFERENCES items(item_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_custody_officer
        FOREIGN KEY (officer_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. DISPATCH_SLIPS
CREATE TABLE dispatch_slips (
    slip_id            INT AUTO_INCREMENT PRIMARY KEY,
    dispatch_slip_code VARCHAR(30) NOT NULL UNIQUE,
    custody_id         INT NOT NULL,
    voided_by          INT NULL,
    slip_status        ENUM('Valid', 'Voided') NOT NULL DEFAULT 'Valid',
    void_reason        TEXT NULL,
    created_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_slip_custody
        FOREIGN KEY (custody_id) REFERENCES custody_logs(custody_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_slip_voided_by
        FOREIGN KEY (voided_by) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 10. FACULTY_ACTIVITY_LOGS
CREATE TABLE faculty_activity_logs (
    log_id          INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id      INT NULL,
    item_id         INT NULL,
    item_label      VARCHAR(150) NOT NULL,
    department_code VARCHAR(30) NOT NULL,
    log_date        DATE NOT NULL,
    resolution_type ENUM('Returned to owner', 'Transferred to security', 'Claim rejected', 'Unclaimed - held') NOT NULL,
    admin_remark    TEXT NULL,
    note_status     ENUM('Draft', 'Final', 'Archived') NOT NULL DEFAULT 'Draft',
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_fal_faculty
        FOREIGN KEY (faculty_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_fal_item
        FOREIGN KEY (item_id) REFERENCES items(item_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 11. SYSTEM_AUDIT_LOGS
CREATE TABLE system_audit_logs (
    log_id          INT AUTO_INCREMENT PRIMARY KEY,
    actor_user_id   INT NULL,
    target_item_id  INT NULL,
    action_category VARCHAR(100) NOT NULL,
    details         TEXT NOT NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sal_actor
        FOREIGN KEY (actor_user_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_sal_item
        FOREIGN KEY (target_item_id) REFERENCES items(item_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 12. AUDIT_SNAPSHOTS
CREATE TABLE audit_snapshots (
    snapshot_id       INT AUTO_INCREMENT PRIMARY KEY,
    generated_by      INT NULL,
    audit_month       VARCHAR(30) NOT NULL,
    date_from         DATE NULL,
    date_to           DATE NULL,
    total_users       INT NOT NULL DEFAULT 0,
    open_lost_reports INT NOT NULL DEFAULT 0,
    items_in_custody  INT NOT NULL DEFAULT 0,
    resolution_rate   DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    admin_note        TEXT NULL,
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_snap_user
        FOREIGN KEY (generated_by) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 13. NOTIFICATIONS
CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id       INT NULL,
    user_id         INT NULL,
    related_item_id INT NULL,
    department_code VARCHAR(30) NULL,
    title           VARCHAR(150) NOT NULL,
    message         TEXT NOT NULL,
    type            ENUM('match_alert', 'claim_update', 'departmental_notice', 'system_announcement') NOT NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notif_sender
        FOREIGN KEY (sender_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_notif_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_notif_item
        FOREIGN KEY (related_item_id) REFERENCES items(item_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 14. NOTIFICATION_READS
CREATE TABLE notification_reads (
    notification_id INT NOT NULL,
    user_id         INT NOT NULL,
    read_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (notification_id, user_id),
    CONSTRAINT fk_nr_notif
        FOREIGN KEY (notification_id) REFERENCES notifications(notification_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_nr_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- SAMPLE SEED DATA (Test password for all 4 accounts: password)
-- ============================================================

INSERT INTO users (campus_id, username, full_name, email, password_hash, role, department, phone) VALUES
('24-57838-2', 'tonmoy',   'Tonmoy Chakrabarty Joy', '24-57838-2@student.aiub.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student',  'CSE',      '+880 1712345678'),
('FAC-1001',   'faculty1', 'Dr. Aria Hossain',       'aria@aiub.edu',               '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff',    'CS',       '+880 1711111111'),
('SEC-2001',   'security1','Alam Al Shafi',          'security@aiub.edu',           '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'security', 'Security', '+880 1722222222'),
('ADM-3001',   'admin1',   'Sabrina Islam Shorna',   'admin@aiub.edu',              '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',    'Admin',    '+880 1733333333');

INSERT INTO categories (category_name) VALUES
('Electronics'),
('Bags & Wallets'),
('Documents & Student IDs'),
('Books & Stationery'),
('Keys & Small Items');

INSERT INTO locations (location_name) VALUES
('Building D'),
('Central Library'),
('Main Cafeteria'),
('Annex 1 - 3'),
('Basement Parking Area');

INSERT INTO items (item_code, reporter_id, category_id, location_id, report_type, title, description, initial_custody, event_date, event_time, status) VALUES
('#ITM-2026-101', 3, 1, 1, 'found', 'Casio FX-991EX ClassWiz', 'Black scientific calculator with solar panel and silver buttons. Left on study bench in Room 204.', 'Security Desk', '2026-10-27', '11:30:00', 'In Custody'),
('#ITM-2026-102', 1, 2, 3, 'lost',  'Navy Blue Backpack',      'Contains midterm lecture notes, water bottle, and student notebooks.', NULL, '2026-10-26', '14:15:00', 'Active'),
('#ITM-2026-103', 2, 3, 2, 'found', 'AIUB Student ID Card',    'Deposited at the central reception desk. Verified student photo on badge.', 'Security Desk', '2026-10-28', '09:45:00', 'In Custody');

INSERT INTO custody_logs (item_id, officer_id, locker_id, storage_note, storage_status) VALUES
(1, 3, 'LCK-D-04', 'Stored in dry electronics bin at Ground Floor Security Desk.', 'Stored'),
(3, 3, 'LCK-ID-02', 'ID card sleeve verified and logged.', 'Stored');

INSERT INTO notifications (sender_id, user_id, related_item_id, title, message, type) VALUES
(3, NULL, NULL, 'Security Office Central Locker Handover Routine', 'All items recovered from Building D and the University Cafeteria will be archived at the Central Security Vault by 5:00 PM every Thursday.', 'system_announcement'),
(3, 1, 1, 'System Match Alert: Scientific Calculator (Casio fx-991EX)', 'A found item reported in Building D matches your lost listing criteria.', 'match_alert');