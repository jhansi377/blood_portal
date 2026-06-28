-- ============================================================
-- FILE: procedures.sql
-- PROJECT: Blood Donor & Emergency Request Portal
-- COURSE: BCSPCC403 — DBMS, BIET Davangere
-- ============================================================
-- Run AFTER triggers.sql
-- ============================================================

USE blood_portal_db;
SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci';
SET collation_connection = 'utf8mb4_unicode_ci';

DROP PROCEDURE IF EXISTS SearchCompatibleDonors;

DELIMITER $$
CREATE PROCEDURE SearchCompatibleDonors(
    IN p_blood_group VARCHAR(5),
    IN p_city        VARCHAR(50)
)
BEGIN
    SELECT
        donor_id,
        name,
        blood_group,
        city,
        phone,
        last_donation_date
    FROM Donor
    WHERE blood_group  = p_blood_group
      AND city         = p_city
      AND is_available = 1
      AND (
          last_donation_date IS NULL
          OR last_donation_date < DATE_SUB(NOW(), INTERVAL 90 DAY)
      )
    ORDER BY last_donation_date ASC;
END$$
DELIMITER ;

-- ============================================================
DROP PROCEDURE IF EXISTS FulfillRequest;

DELIMITER $$
CREATE PROCEDURE FulfillRequest(
    IN p_request_id INT,
    IN p_donor_id   INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SELECT 'Error: Transaction rolled back' AS result;
    END;

    START TRANSACTION;

        -- Step 1: Mark the request as Fulfilled
        UPDATE EmergencyRequest
        SET status = 'Fulfilled'
        WHERE request_id = p_request_id;

        -- Step 2: Insert donation history record
        -- Looks up the bank_id via the hospital linked to the request
        INSERT INTO DonationHistory (
            donor_id,
            bank_id,
            donation_date,
            units_donated,
            status
        )
        SELECT
            p_donor_id,
            bb.bank_id,
            CURDATE(),
            er.units_needed,
            'Completed'
        FROM EmergencyRequest er
        JOIN BloodBank bb ON bb.hospital_id = er.hospital_id
        WHERE er.request_id = p_request_id
        LIMIT 1;

    COMMIT;

    -- Return success message
    SELECT CONCAT('Request #', p_request_id, ' fulfilled successfully') AS result;
END$$
DELIMITER ;

-- ============================================================
-- SAMPLE CALL STATEMENTS (for testing in phpMyAdmin SQL tab)
-- ============================================================
-- CALL SearchCompatibleDonors('A+', 'Davangere');
-- CALL SearchCompatibleDonors('O-', 'Bangalore');
-- CALL FulfillRequest(1, 1);
-- CALL FulfillRequest(2, 3);
-- ============================================================

-- ============================================================
-- END OF procedures.sql
-- ============================================================
