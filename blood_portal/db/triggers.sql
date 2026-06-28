-- ============================================================
-- FILE: triggers.sql
-- PROJECT: Blood Donor & Emergency Request Portal
-- COURSE: BCSPCC403 — DBMS, BIET Davangere
-- ============================================================
-- Run AFTER seed.sql
-- ============================================================

-- ============================================================
-- TRIGGER 1: after_donation_insert
-- Purpose: When a donation is recorded, automatically deduct
--          units from BloodInventory for the matching blood group
--          at the same blood bank.
-- ============================================================
USE blood_portal_db;
SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci';
SET collation_connection = 'utf8mb4_unicode_ci';

DROP TRIGGER IF EXISTS after_donation_insert;

DELIMITER $$
CREATE TRIGGER after_donation_insert
AFTER INSERT ON DonationHistory
FOR EACH ROW
BEGIN
    UPDATE BloodInventory
    SET units_available = units_available - NEW.units_donated
    WHERE bank_id    = NEW.bank_id
      AND blood_group = (
          SELECT blood_group
          FROM Donor
          WHERE donor_id = NEW.donor_id
          LIMIT 1
      );
END$$
DELIMITER ;

-- ============================================================
-- TRIGGER 2: after_emergency_critical
-- Purpose: Automatically log a message to RequestLog whenever
--          a Critical emergency request is submitted.
-- ============================================================
DROP TRIGGER IF EXISTS after_emergency_critical;

DELIMITER $$
CREATE TRIGGER after_emergency_critical
AFTER INSERT ON EmergencyRequest
FOR EACH ROW
BEGIN
    IF NEW.urgency_level = 'Critical' THEN
        INSERT INTO RequestLog (request_id, log_message, logged_at)
        VALUES (
            NEW.request_id,
            CONCAT(
                'CRITICAL request for ', NEW.blood_group,
                ' — Patient: ', NEW.patient_name,
                ' — Units: ', NEW.units_needed
            ),
            NOW()
        );
    END IF;
END$$
DELIMITER ;

-- ============================================================
-- TRIGGER 3: before_donor_age_check
-- Purpose: Enforce minimum donor age of 18 years at DB level.
--          Even if PHP validation is bypassed, the DB rejects.
-- ============================================================
DROP TRIGGER IF EXISTS before_donor_age_check;

DELIMITER $$
CREATE TRIGGER before_donor_age_check
BEFORE INSERT ON Donor
FOR EACH ROW
BEGIN
    IF NEW.age < 18 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Donor must be at least 18 years old';
    END IF;
END$$
DELIMITER ;

-- ============================================================
-- END OF triggers.sql
-- ============================================================
