# 🩸 BloodConnect — Blood Donor & Emergency Request Portal

> **Course:** BCSPCC403 — Database Management Systems (DBMS)
> **Institution:** BIET Davangere (Bapuji Institute of Engineering & Technology)

A full-stack web portal for connecting blood donors with patients in emergency need. Built with PHP, MySQL, HTML/CSS, and vanilla JavaScript — no frameworks required.

---

## 👥 Team Members

| # | Name | USN |
|---|------|-----|
| 1 | [Member 1 Name] | [USN] |
| 2 | [Member 2 Name] | [USN] |
| 3 | [Member 3 Name] | [USN] |
| 4 | [Member 4 Name] | [USN] |

---

## 🛠 Tech Stack

| Layer      | Technology                  |
|------------|------------------------------|
| Frontend   | HTML5, CSS3, Vanilla JS      |
| Backend    | Core PHP (no frameworks)     |
| Database   | MySQL via phpMyAdmin         |
| Server     | Apache via XAMPP             |

---

## ⚙️ Setup Instructions

### Step 1: Install XAMPP
- Download XAMPP from https://www.apachefriends.org/
- Install and start **Apache** and **MySQL** from the XAMPP Control Panel

### Step 2: Create the Database
- Open your browser and go to: `http://localhost/phpmyadmin`
- Click **"New"** in the left sidebar
- Create a database named exactly: `blood_portal_db`

### Step 3: Import SQL Files (in order)
1. Select the `blood_portal_db` database
2. Click the **Import** tab
3. Import files in this exact order:
   ```
   db/schema.sql      ← Creates all 8 tables with indexes
   db/seed.sql        ← Inserts sample data (10 rows per table)
   db/triggers.sql    ← Creates 3 triggers
   db/procedures.sql  ← Creates 2 stored procedures
   ```

### Step 4: Copy Project Files
- Copy the entire `/blood_portal/` folder to:
  ```
  C:\xampp\htdocs\blood_portal\
  ```

### Step 5: Open the Portal
- Visit: `http://localhost/blood_portal/`

---

## 🔐 Default Login Credentials

> **Note:** All passwords in `seed.sql` are bcrypt placeholders for `"password123"`.
> The hash used is Laravel's default test hash for demonstration.
> For production, regenerate hashes using PHP's `password_hash()`.

| Role     | Email                        | Password    |
|----------|------------------------------|-------------|
| Admin    | admin@bloodportal.com        | password123 |
| Admin    | kavitha.admin@bp.com         | password123 |
| Donor    | ramesh@gmail.com             | password123 |
| Donor    | priya@gmail.com              | password123 |
| Hospital | biet@hospital.com            | password123 |

---

## 📁 Folder Structure

```
blood_portal/
│
├── index.php                  ← Landing page
│
├── config/
│   └── db.php                 ← MySQL connection
│
├── includes/
│   ├── header.php             ← Sticky navbar + session
│   ├── footer.php             ← Footer + team credits
│   └── auth_check.php         ← Session guard
│
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── donor/
│   ├── register.php           ← Register donor profile
│   ├── search.php             ← Search donors by blood group + city
│   └── profile.php            ← View donation history
│
├── emergency/
│   ├── request.php            ← Submit emergency request
│   ├── list.php               ← View all requests (with filter)
│   └── fulfill.php            ← Admin: fulfill a request
│
├── hospital/
│   ├── manage.php             ← Add/view hospitals
│   └── inventory.php          ← Color-coded blood inventory
│
├── blood/
│   ├── availability.php       ← Public availability grid
│   └── update.php             ← Update stock units
│
├── admin/
│   ├── dashboard.php          ← Stats + request management
│   └── reports.php            ← Analytics and logs
│
├── assets/
│   ├── style.css              ← Full CSS with variables
│   └── script.js              ← Validation, filters, UX
│
└── db/
    ├── schema.sql             ← DDL: CREATE TABLE + indexes
    ├── seed.sql               ← DML: INSERT sample data
    ├── triggers.sql           ← 3 triggers (donation, critical, age)
    └── procedures.sql         ← 2 stored procedures
```

---

## 🗄 Database Schema Overview

| Table             | Purpose                                 |
|-------------------|-----------------------------------------|
| Users             | Auth credentials + role (admin/donor/hospital) |
| Donor             | Donor profiles and availability         |
| Hospital          | Registered hospitals                    |
| BloodBank         | Blood banks linked to hospitals         |
| BloodInventory    | Stock per blood group per bank          |
| EmergencyRequest  | Patient blood requests with urgency     |
| DonationHistory   | Record of each donation made            |
| RequestLog        | Auto-log for Critical requests (trigger)|

### Triggers
1. `after_donation_insert` — Deducts inventory on new donation
2. `after_emergency_critical` — Logs Critical requests automatically
3. `before_donor_age_check` — Rejects donors under 18 at DB level

### Stored Procedures
1. `SearchCompatibleDonors(blood_group, city)` — Finds eligible donors
2. `FulfillRequest(request_id, donor_id)` — Transactional request fulfillment

---

## 🔑 Key Features

- 🩸 **Donor Registration** with age & phone validation (PHP + DB trigger)
- 🔍 **Smart Donor Search** using stored procedure with 90-day gap filter
- 🚨 **Emergency Requests** with Critical/Urgent/Normal urgency levels
- 🏥 **Hospital Inventory** with color-coded stock levels (green/amber/red)
- 📊 **Admin Dashboard** with live stats and one-click fulfillment
- 🔐 **Role-based Access** (admin / donor / hospital)
- 📋 **Audit Logs** auto-populated by database triggers
- 📱 **Fully Responsive** mobile-first design

---

## 📝 Notes for Evaluator

- SQL files include normalization comments (1NF → 2NF → 3NF) as required
- All PHP forms use `mysqli_prepare()` / `bind_param()` (no SQL injection)
- All user output is escaped with `htmlspecialchars()`
- Passwords stored as bcrypt hashes via `password_hash()`
- `DELIMITER $$` syntax used correctly in triggers and procedures
- `DROP TABLE IF EXISTS` / `DROP TRIGGER IF EXISTS` / `DROP PROCEDURE IF EXISTS` included
- `ALTER TABLE` examples included in `schema.sql`
- Indexes on `blood_group`, `city`, `status` columns as specified
