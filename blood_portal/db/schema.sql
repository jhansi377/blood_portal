-- ============================================================
-- FILE: schema.sql
-- PROJECT: Blood Donor & Emergency Request Portal
-- COURSE: BCSPCC403 — DBMS, BIET Davangere
-- ============================================================
-- Run Order: schema.sql → seed.sql → triggers.sql → procedures.sql
-- ============================================================

-- ============================================================
-- DDL SECTION: DROP ALL TABLES (if they exist)
-- ============================================================
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS RequestLog;
DROP TABLE IF EXISTS DonationHistory;
DROP TABLE IF EXISTS EmergencyRequest;
DROP TABLE IF EXISTS BloodInventory;
DROP TABLE IF EXISTS BloodBank;
DROP TABLE IF EXISTS Hospital;
DROP TABLE IF EXISTS Donor;
DROP TABLE IF EXISTS Users;
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- NORMALIZATION NOTES (as required)
-- ============================================================
-- 1NF: Each table has atomic values, primary key, no repeating groups.
-- 2NF: All non-key attributes fully depend on the primary key.
--      (Donor table: blood_group, city etc. depend only on donor_id)
-- 3NF: No transitive dependencies.
--      (Hospital info separated from BloodBank to remove transitive deps)
-- ============================================================

-- ============================================================
-- DDL: CREATE TABLE Users
-- ============================================================
-- Stores login credentials for all system users (admin/donor/hospital)
-- Normalization: user role kept here to avoid join overhead on auth
CREATE TABLE Users (
    user_id    INT AUTO_INCREMENT PRIMARY KEY,                  -- surrogate PK
    name       VARCHAR(100) NOT NULL,                           -- full name
    email      VARCHAR(100) UNIQUE NOT NULL,                    -- login identifier, unique constraint
    password   VARCHAR(255) NOT NULL,                           -- bcrypt hash via password_hash()
    role       ENUM('donor','hospital','admin') DEFAULT 'donor',-- role-based access control
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP             -- audit trail
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index for fast login queries
CREATE INDEX idx_users_email ON Users(email);
CREATE INDEX idx_users_role  ON Users(role);

-- ============================================================
-- DDL: CREATE TABLE Donor
-- ============================================================
-- Stores donor profile data. Separate from Users for clean separation
-- of concerns: Users = auth, Donor = medical/contact info.
CREATE TABLE Donor (
    donor_id           INT AUTO_INCREMENT PRIMARY KEY,
    name               VARCHAR(100) NOT NULL,
    age                INT NOT NULL CHECK (age >= 18),           -- enforced by trigger too
    blood_group        ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
    city               VARCHAR(50),
    phone              VARCHAR(15) UNIQUE,                       -- unique to prevent duplicates
    email              VARCHAR(100) UNIQUE,
    last_donation_date DATE,                                     -- used to enforce 90-day gap
    is_available       TINYINT(1) DEFAULT 1,                    -- 1=available, 0=not available
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Indexes for frequent search parameters
CREATE INDEX idx_donor_blood_group ON Donor(blood_group);
CREATE INDEX idx_donor_city        ON Donor(city);
CREATE INDEX idx_donor_available   ON Donor(is_available);

-- ============================================================
-- DDL: CREATE TABLE Hospital
-- ============================================================
CREATE TABLE Hospital (
    hospital_id INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    city        VARCHAR(50),
    address     TEXT,
    phone       VARCHAR(15),
    email       VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_hospital_city ON Hospital(city);

-- ============================================================
-- DDL: CREATE TABLE BloodBank
-- ============================================================
-- A hospital can have one or more blood banks (1:N relationship)
CREATE TABLE BloodBank (
    bank_id     INT AUTO_INCREMENT PRIMARY KEY,
    hospital_id INT NOT NULL,                                    -- FK to Hospital
    name        VARCHAR(100),
    city        VARCHAR(50),
    contact     VARCHAR(15),
    CONSTRAINT fk_bloodbank_hospital FOREIGN KEY (hospital_id)
        REFERENCES Hospital(hospital_id)
        ON DELETE CASCADE                                        -- cascade delete blood banks if hospital removed
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_bloodbank_hospital ON BloodBank(hospital_id);
CREATE INDEX idx_bloodbank_city     ON BloodBank(city);

-- ============================================================
-- DDL: CREATE TABLE BloodInventory
-- ============================================================
-- Tracks units of each blood group at each blood bank
-- last_updated auto-refreshes on any UPDATE (stock changes)
CREATE TABLE BloodInventory (
    inventory_id    INT AUTO_INCREMENT PRIMARY KEY,
    bank_id         INT NOT NULL,                                -- FK to BloodBank
    blood_group     ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
    units_available INT DEFAULT 0 CHECK (units_available >= 0), -- cannot go negative
    last_updated    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ON UPDATE CURRENT_TIMESTAMP,                 -- auto-update timestamp
    CONSTRAINT fk_inventory_bank FOREIGN KEY (bank_id)
        REFERENCES BloodBank(bank_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    UNIQUE KEY uq_bank_bloodgroup (bank_id, blood_group)        -- one row per blood group per bank
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_inventory_bloodgroup ON BloodInventory(blood_group);
CREATE INDEX idx_inventory_bank       ON BloodInventory(bank_id);

-- ============================================================
-- DDL: CREATE TABLE EmergencyRequest
-- ============================================================
CREATE TABLE EmergencyRequest (
    request_id    INT AUTO_INCREMENT PRIMARY KEY,
    patient_name  VARCHAR(100) NOT NULL,
    blood_group   ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
    units_needed  INT NOT NULL CHECK (units_needed > 0),
    hospital_id   INT,                                           -- FK to Hospital
    contact       VARCHAR(15),
    urgency_level ENUM('Critical','Urgent','Normal') DEFAULT 'Normal',
    status        ENUM('Pending','Fulfilled','Cancelled') DEFAULT 'Pending',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_request_hospital FOREIGN KEY (hospital_id)
        REFERENCES Hospital(hospital_id)
        ON DELETE SET NULL                                       -- keep request if hospital removed
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_request_status       ON EmergencyRequest(status);
CREATE INDEX idx_request_blood_group  ON EmergencyRequest(blood_group);
CREATE INDEX idx_request_urgency      ON EmergencyRequest(urgency_level);

-- ============================================================
-- DDL: CREATE TABLE DonationHistory
-- ============================================================
CREATE TABLE DonationHistory (
    donation_id   INT AUTO_INCREMENT PRIMARY KEY,
    donor_id      INT,                                           -- FK to Donor
    bank_id       INT,                                          -- FK to BloodBank
    donation_date DATE NOT NULL,
    units_donated INT DEFAULT 1 CHECK (units_donated > 0),
    status        ENUM('Completed','Pending') DEFAULT 'Completed',
    CONSTRAINT fk_donation_donor FOREIGN KEY (donor_id)
        REFERENCES Donor(donor_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    CONSTRAINT fk_donation_bank FOREIGN KEY (bank_id)
        REFERENCES BloodBank(bank_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_donation_donor ON DonationHistory(donor_id);
CREATE INDEX idx_donation_bank  ON DonationHistory(bank_id);

-- ============================================================
-- DDL: CREATE TABLE RequestLog
-- ============================================================
-- Audit log, auto-populated by triggers for Critical requests
CREATE TABLE RequestLog (
    log_id      INT AUTO_INCREMENT PRIMARY KEY,
    request_id  INT,                                             -- FK to EmergencyRequest
    log_message TEXT,
    logged_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_log_request FOREIGN KEY (request_id)
        REFERENCES EmergencyRequest(request_id)
        ON DELETE CASCADE                                        -- logs removed with request
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_log_request ON RequestLog(request_id);

-- ============================================================
-- ALTER TABLE EXAMPLES (as required by spec)
-- ============================================================
-- DML: Add a column example
ALTER TABLE Donor ADD COLUMN notes TEXT NULL AFTER is_available;
-- DML: Modify a column example
ALTER TABLE Donor MODIFY COLUMN notes VARCHAR(500) NULL;
-- DML: Drop the added column (clean up for production)
ALTER TABLE Donor DROP COLUMN notes;

-- ============================================================
-- END OF schema.sql
-- ============================================================
