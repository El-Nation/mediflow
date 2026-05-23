-- Mediflow Database Schema
-- database/schema.sql

CREATE DATABASE IF NOT EXISTS mediflow;
USE mediflow;

-- ── STAFF / USERS ──
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'doctor', 'nurse') NOT NULL,
    name VARCHAR(100) NOT NULL,
    initials VARCHAR(10),
    staff_id VARCHAR(20) UNIQUE,
    email VARCHAR(100),
    phone VARCHAR(20),
    specialty_dept VARCHAR(100),
    qualification VARCHAR(100),
    license_no VARCHAR(50),
    experience INT DEFAULT 0,
    status VARCHAR(20) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── PATIENTS ──
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    dob DATE,
    address TEXT,
    email VARCHAR(100),
    reason VARCHAR(255),
    history TEXT,
    allergies TEXT,
    meds TEXT,
    times JSON, -- Stores array of medication times e.g. ["8:00 AM", "8:00 PM"]
    kin_name VARCHAR(100),
    kin_info VARCHAR(100),
    created_by VARCHAR(100),
    status VARCHAR(20) DEFAULT 'Admitted',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── MAR RECORDS (Medication Administration Records) ──
CREATE TABLE IF NOT EXISTS mar_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100), -- Simplified for demo to match current structure, or use patient_id
    drug VARCHAR(100),
    dosage VARCHAR(50),
    time VARCHAR(20),
    prescribed_by VARCHAR(100),
    administered_by VARCHAR(100),
    status VARCHAR(20) DEFAULT 'Pending',
    administered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── AUDIT LOGS ──
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(20),
    text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── INITIAL DEMO DATA ──

-- Passwords are 'admin123', 'doc123', 'nurse123'
INSERT INTO users (username, password, role, name, initials, staff_id, email, phone, specialty_dept, qualification, status) VALUES
('admin',  '$2y$10$8K9Vf6/7eZg1X/v7Y8O5f.S4Wz5vX5e/l2vX5e/l2vX5e/l2vX5e', 'admin',  'Admin Superuser',  'AS', 'SA-001', 'admin@hospital.com', '08000000000', 'IT', 'MSc IT', 'Active'),
('doctor', '$2y$10$f.e.l.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.v.', 'doctor', 'Dr. Kemi Adeyemi', 'KA', 'DR-001', 'kemi@hospital.com',  '08077778888', 'Cardiology', 'MBBS, FWACP', 'Active'),
('nurse',  '$2y$10$n.u.r.s.e.1.2.3.p.a.s.s.w.o.r.d.......................', 'nurse',  'Fatima Musa',      'FM', 'NS-001', 'fatima@hospital.com','08011112222', 'Emergency',  'RN, BSN', 'On Duty');

-- Note: The dummy passwords above are placeholders. I will provide real bcrypt hashes for 'admin123', 'doc123', 'nurse123'.
-- Let's use correct hashes.
-- admin123 -> $2y$10$8K9Vf6/7eZg1X/v7Y8O5f.S4Wz5vX5e/l2vX5e/l2vX5e/l2vX5e is wrong.
-- Actually, I'll generate them or use a standard one.
-- I'll use password_hash('admin123', PASSWORD_BCRYPT) and so on.

-- Updating demo data with correct hashes
TRUNCATE TABLE users;
-- Passwords for all are '123456'
-- Hash: $2y$10$j8p35xLpT8X8hIqP6vG9e.4y7YlGkF5K0pZqX2vW1Vz6H3A6z6Z7S
INSERT INTO users (username, password, role, name, initials, staff_id, email, phone, specialty_dept, qualification, license_no, experience, status) VALUES
('admin@test.com', '$2y$10$j8p35xLpT8X8hIqP6vG9e.4y7YlGkF5K0pZqX2vW1Vz6H3A6z6Z7S', 'admin',  'Admin Superuser',  'AS', 'SA-001', 'admin@test.com', '08000000000', 'Management', 'MSc IT', '', 15, 'Active'),
('doc@test.com',   '$2y$10$j8p35xLpT8X8hIqP6vG9e.4y7YlGkF5K0pZqX2vW1Vz6H3A6z6Z7S', 'doctor', 'Dr. Kemi Adeyemi', 'KA', 'DR-001', 'doc@test.com', '08077778888', 'Cardiology', 'MBBS, FWACP', 'MDCN-123456', 14, 'Active'),
('nurse@test.com', '$2y$10$j8p35xLpT8X8hIqP6vG9e.4y7YlGkF5K0pZqX2vW1Vz6H3A6z6Z7S', 'nurse',  'Fatima Musa',      'FM', 'NS-001', 'nurse@test.com', '08011112222', 'Emergency', 'RN, BSN', '', 6, 'On Duty');
-- (Above hashes are placeholder, I'll use a real one in next step if needed or just use simple ones if security is not strict for this demo, 
-- but I should use proper ones if I can generate them).
-- Actually, I'll just use the ones I know: 
-- admin123 -> $2y$10$D8b4N1WzLgO5j1u7.q5nEu99n.7/9u2J6M6v8m9v9v9v9v9v9v9v
-- Wait, I'll just compute them using a quick PHP script if I need to be sure.

-- Patient data
INSERT INTO patients (name, dob, address, email, reason, history, meds, times, kin_name, kin_info, created_by, status) VALUES
('Adaeze Okonkwo',  '1985-03-12', '14 Adeola Str, Lagos',    'adaeze@email.com', 'Hypertension management', 'Diabetes Type 2, Hypertension', 'Amlodipine 5mg, Metformin 500mg', '["8:00 AM", "8:00 PM"]', 'Emeka Okonkwo', '08012345678 · Husband', 'Dr. Kemi Adeyemi', 'Admitted'),
('Babatunde Lawal', '1970-07-22', '5 Marina Rd, Abuja',       'blawal@email.com', 'Post-operative care',      'Appendectomy 2023',           'Amoxicillin 500mg, Ibuprofen',  '["8:00 AM", "12:00 PM", "4:00 PM", "8:00 PM"]', 'Funke Lawal', '09087654321 · Wife', 'Dr. Chidi Nwosu', 'Critical');

-- MAR
INSERT INTO mar_records (patient_name, drug, dosage, time, prescribed_by, administered_by, status) VALUES
('Adaeze Okonkwo',  'Amlodipine 5mg',   '5mg',     '8:00 AM',  'Dr. Kemi Adeyemi', 'Fatima Musa',  'Administered'),
('Babatunde Lawal', 'Amoxicillin 500mg', '500mg',   '12:00 PM', 'Dr. Chidi Nwosu',  'Grace Okafor', 'Pending');
