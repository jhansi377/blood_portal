-- ============================================================
-- FILE: seed.sql
-- PROJECT: Blood Donor & Emergency Request Portal
-- COURSE: BCSPCC403 — DBMS, BIET Davangere
-- ============================================================
-- Run AFTER schema.sql
-- NOTE: Passwords are bcrypt placeholders.
--   Real hashes must be generated via PHP: password_hash('password', PASSWORD_BCRYPT)
--   Default password for all users: "password123"
-- ============================================================

-- ============================================================
-- DML: INSERT INTO Users (3 admin, 5 donor, 2 hospital)
-- ============================================================
INSERT INTO Users (name, email, password, role) VALUES
-- Admin users (password: admin@123)
('Admin Suresh',       'admin@bloodportal.com',    '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'admin'),
('Admin Kavitha',      'kavitha.admin@bp.com',     '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'admin'),
('Admin Rajesh',       'rajesh.admin@bp.com',      '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'admin'),
-- Donor users (password: donor@123)
('Ramesh Kumar',       'ramesh@gmail.com',         '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'donor'),
('Priya Nair',         'priya@gmail.com',          '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'donor'),
('Vinod Patil',        'vinod@gmail.com',          '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'donor'),
('Sunitha Reddy',      'sunitha@gmail.com',        '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'donor'),
('Mohammed Irfan',     'irfan@gmail.com',          '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'donor'),
-- Hospital users (password: hospital@123)
('BIET Hospital Admin','biet@hospital.com',        '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'hospital'),
('KMC Hospital Admin', 'kmc@hospital.com',         '$2y$10$XWtk70gMPJ8XW7vseWWm8ua5rHRybok3UKx30vNEipXbo.AsMOI26', 'hospital');

-- ============================================================
-- DML: INSERT INTO Hospital (10 rows)
-- ============================================================
INSERT INTO Hospital (name, city, address, phone, email) VALUES
('BIET Hospital',              'Davangere',  'NH-4, Davangere - 577004',        '08192-280000', 'info@biethospital.com'),
('Chigateri District Hospital','Davangere',  'MCC Block, Davangere - 577001',   '08192-230100', 'chigateri@gov.in'),
('Kidwai Memorial Institute',  'Bangalore',  'Dr M H Marigowda Rd, Bangalore',  '080-26094000', 'kidwai@karnataka.gov.in'),
('Victoria Hospital',          'Bangalore',  'K R Market, Bangalore - 560002',  '080-26703040', 'victoria@bbmp.gov.in'),
('KMC Hospital',               'Mysore',     'Irwin Road, Mysore - 570021',     '0821-2440026', 'kmc@manipal.edu'),
('JSS Hospital',               'Mysore',     'Bannimantap, Mysore - 570015',    '0821-2548422', 'jss@jssmvp.org'),
('KIMS Hospital',              'Hubli',      'KIMS Campus, Hubli - 580022',     '0836-2202222', 'kims@hubli.in'),
('District Hospital Hubli',    'Hubli',      'Lamington Road, Hubli - 580020',  '0836-2260100', 'dh@hubli.gov.in'),
('Yenepoya Hospital',          'Mangalore',  'Deralakatte, Mangalore - 575018', '0824-2204668', 'info@yenepoya.edu.in'),
('Wenlock Hospital',           'Mangalore',  'Hospital Road, Mangalore - 575001','0824-2425793','wenlock@mangalore.gov.in');

-- ============================================================
-- DML: INSERT INTO BloodBank (10 rows)
-- ============================================================
INSERT INTO BloodBank (hospital_id, name, city, contact) VALUES
(1, 'BIET Blood Centre',           'Davangere', '08192-280011'),
(2, 'Chigateri Blood Bank',        'Davangere', '08192-230111'),
(3, 'Kidwai Blood Services',       'Bangalore', '080-26094011'),
(4, 'Victoria Blood Centre',       'Bangalore', '080-26703041'),
(5, 'KMC Blood Bank Mysore',       'Mysore',    '0821-2440027'),
(6, 'JSS Blood Bank',              'Mysore',    '0821-2548423'),
(7, 'KIMS Blood Bank',             'Hubli',     '0836-2202223'),
(8, 'District Blood Bank Hubli',   'Hubli',     '0836-2260101'),
(9, 'Yenepoya Blood Bank',         'Mangalore', '0824-2204669'),
(10,'Wenlock Blood Centre',        'Mangalore', '0824-2425794');

-- ============================================================
-- DML: INSERT INTO Donor (10 rows — all 8 blood groups covered)
-- ============================================================
INSERT INTO Donor (name, age, blood_group, city, phone, email, last_donation_date, is_available) VALUES
('Ramesh Kumar',     28, 'A+',  'Davangere', '9845001001', 'ramesh.k@gmail.com',   '2024-10-01', 1),
('Priya Nair',       25, 'A-',  'Bangalore', '9845001002', 'priya.n@gmail.com',    '2024-08-15', 1),
('Vinod Patil',      32, 'B+',  'Mysore',    '9845001003', 'vinod.p@gmail.com',    '2025-01-10', 1),
('Sunitha Reddy',    29, 'B-',  'Hubli',     '9845001004', 'sunitha.r@gmail.com',  NULL,         1),
('Mohammed Irfan',   35, 'AB+', 'Mangalore', '9845001005', 'irfan.m@gmail.com',    '2024-11-20', 1),
('Lakshmi Devi',     22, 'AB-', 'Davangere', '9845001006', 'lakshmi.d@gmail.com',  NULL,         1),
('Arjun Sharma',     31, 'O+',  'Bangalore', '9845001007', 'arjun.s@gmail.com',    '2025-02-01', 1),
('Deepa Kulkarni',   27, 'O-',  'Mysore',    '9845001008', 'deepa.k@gmail.com',    '2024-09-05', 1),
('Santosh Gowda',    40, 'A+',  'Hubli',     '9845001009', 'santosh.g@gmail.com',  '2025-01-25', 0),
('Rekha Joshi',      23, 'B+',  'Mangalore', '9845001010', 'rekha.j@gmail.com',    '2024-12-10', 1);

-- ============================================================
-- DML: INSERT INTO BloodInventory (10 rows)
-- ============================================================
INSERT INTO BloodInventory (bank_id, blood_group, units_available) VALUES
(1, 'A+',  25),
(1, 'B+',  18),
(2, 'O+',  30),
(2, 'AB+',  8),
(3, 'A-',  12),
(3, 'B-',   4),
(4, 'O-',   7),
(5, 'AB-',  3),
(6, 'A+',  20),
(7, 'O+',  15);

-- ============================================================
-- DML: INSERT INTO EmergencyRequest (10 rows)
-- ============================================================
INSERT INTO EmergencyRequest (patient_name, blood_group, units_needed, hospital_id, contact, urgency_level, status) VALUES
('Suresh Babu',      'A+',  2, 1, '9900001001', 'Critical',  'Pending'),
('Anitha Rao',       'O-',  3, 2, '9900001002', 'Urgent',    'Pending'),
('Prakash Hegde',    'B+',  1, 3, '9900001003', 'Normal',    'Fulfilled'),
('Meena Kumari',     'AB+', 2, 4, '9900001004', 'Critical',  'Pending'),
('Ravi Shankar',     'A-',  4, 5, '9900001005', 'Urgent',    'Pending'),
('Fatima Begum',     'O+',  2, 6, '9900001006', 'Normal',    'Cancelled'),
('Kiran Kumar',      'B-',  1, 7, '9900001007', 'Critical',  'Pending'),
('Usha Rani',        'AB-', 3, 8, '9900001008', 'Urgent',    'Fulfilled'),
('Nagaraj Murthy',   'O+',  2, 9, '9900001009', 'Normal',    'Pending'),
('Shobha Patil',     'A+',  1,10, '9900001010', 'Normal',    'Pending');

-- ============================================================
-- DML: INSERT INTO DonationHistory (10 rows)
-- ============================================================
INSERT INTO DonationHistory (donor_id, bank_id, donation_date, units_donated, status) VALUES
(1,  1, '2024-10-01', 1, 'Completed'),
(2,  3, '2024-08-15', 1, 'Completed'),
(3,  5, '2025-01-10', 1, 'Completed'),
(5,  9, '2024-11-20', 1, 'Completed'),
(7,  4, '2025-02-01', 1, 'Completed'),
(8,  5, '2024-09-05', 1, 'Completed'),
(9,  7, '2025-01-25', 1, 'Completed'),
(10, 9, '2024-12-10', 1, 'Completed'),
(4,  8, '2025-03-01', 1, 'Pending'),
(6,  1, '2025-03-15', 1, 'Completed');

-- ============================================================
-- DML: INSERT INTO RequestLog (auto-generated by trigger for Critical,
--      but seeding manually for demo purposes)
-- ============================================================
INSERT INTO RequestLog (request_id, log_message, logged_at) VALUES
(1, 'CRITICAL request for A+ — Patient: Suresh Babu — Units: 2',  NOW()),
(4, 'CRITICAL request for AB+ — Patient: Meena Kumari — Units: 2', NOW()),
(7, 'CRITICAL request for B- — Patient: Kiran Kumar — Units: 1',   NOW());

-- ============================================================
-- DEFAULT LOGIN CREDENTIALS (for README reference):
--   admin@bloodportal.com  / password: password123 (role: admin)
--   ramesh@gmail.com       / password: password123 (role: donor)
--   biet@hospital.com      / password: password123 (role: hospital)
-- NOTE: The bcrypt hash '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
--       is the hash of "password" (Laravel default test hash).
--       To use your own passwords, regenerate hashes using:
--       echo password_hash('yourpassword', PASSWORD_BCRYPT);
-- ============================================================
