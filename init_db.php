<?php
/**
 * init_db.php
 * Database initialization script for Mediflow.
 */

$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS mediflow");
    $pdo->exec("USE mediflow");

    // Create users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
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
    )");

    // Create patients table
    $pdo->exec("CREATE TABLE IF NOT EXISTS patients (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        dob DATE,
        address TEXT,
        email VARCHAR(100),
        reason VARCHAR(255),
        history TEXT,
        allergies TEXT,
        meds TEXT,
        times JSON,
        kin_name VARCHAR(100),
        kin_info VARCHAR(100),
        created_by VARCHAR(100),
        status VARCHAR(20) DEFAULT 'Admitted',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Create mar_records table
    $pdo->exec("CREATE TABLE IF NOT EXISTS mar_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        patient_name VARCHAR(100),
        drug VARCHAR(100),
        dosage VARCHAR(50),
        time VARCHAR(20),
        prescribed_by VARCHAR(100),
        administered_by VARCHAR(100),
        status VARCHAR(20) DEFAULT 'Pending',
        reason TEXT,
        scheduled_for DATETIME,
        administered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Create audit_logs table
    $pdo->exec("CREATE TABLE IF NOT EXISTS audit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type VARCHAR(20),
        text TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Clear existing users to apply new credentials
    $pdo->exec("TRUNCATE TABLE users");

    // Insert demo users
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password, role, name, initials, staff_id, email, phone, specialty_dept, qualification, license_no, experience, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $pw = password_hash('123456', PASSWORD_BCRYPT);
    $demoUsers = [
        ['admin@test.com',  $pw, 'admin',  'Admin Superuser',  'AS', 'SA-001', 'admin@test.com', '08000000000', 'Management', 'MSc IT', '', 15, 'Active'],
        ['doc@test.com',    $pw, 'doctor', 'Dr. Kemi Adeyemi', 'KA', 'DR-001', 'doc@test.com',   '08077778888', 'Cardiology', 'MBBS, FWACP', 'MDCN-123456', 14, 'Active'],
        ['doctor2',         $pw, 'doctor', 'Dr. James Wilson', 'JW', 'DR-002', 'wilson@hosp.com','08055554444', 'Oncology',   'MD, PhD', 'MDCN-222333', 18, 'Active'],
        ['sarah@test.com',  $pw, 'doctor', 'Dr. Sarah Chen',   'SC', 'DR-003', 'sarah@test.com',  '08011223344', 'Pediatrics', 'MBBS, FRCP', 'MDCN-777888', 12, 'Active'],
        ['michael@test.com',$pw, 'doctor', 'Dr. Michael Ade',  'MA', 'DR-004', 'michael@test.com','08099887711', 'Neurology',  'MD, FWACP', 'MDCN-999000', 10, 'Active'],
        
        ['nurse@test.com',  $pw, 'nurse',  'Fatima Musa',      'FM', 'NS-001', 'nurse@test.com', '08011112222', 'Emergency',  'RN, BSN', '', 6, 'On Duty'],
        ['grace@test.com',  $pw, 'nurse',  'Grace Okafor',     'GO', 'NS-002', 'grace@test.com', '08099887766', 'ICU',        'RN, BSN', '', 8, 'On Duty'],
        ['david@test.com',  $pw, 'nurse',  'David Bello',      'DB', 'NS-003', 'david@test.com', '08055443322', 'Pediatrics', 'RN',      '', 5, 'Off Duty'],
        ['amaka@test.com',  $pw, 'nurse',  'Amaka Chinedu',    'AC', 'NS-004', 'amaka@test.com', '08122334499', 'Maternity',  'RN, BSN', '', 7, 'On Duty'],
        ['blessing@test.com',$pw,'nurse',  'Blessing Udoh',    'BU', 'NS-005', 'bless@test.com', '08077665544', 'Surgery',   'RN',      '', 4, 'On Duty'],
        ['funke@test.com',  $pw, 'nurse',  'Funke Bakare',     'FB', 'NS-006', 'funke@test.com', '08022334455', 'Cardiology', 'RN, BSN', '', 9, 'On Duty'],
        ['chinedu@test.com',$pw, 'nurse',  'Chinedu Eze',      'CE', 'NS-007', 'chinedu@test.com','08011998877', 'Ward',      'RN',      '', 3, 'Off Duty'],
        ['maryam@test.com', $pw, 'nurse',  'Maryam Idris',     'MI', 'NS-008', 'maryam@test.com', '08033445566', 'Emergency', 'RN, BSN', '', 6, 'On Duty'],
        ['nurse2',          $pw, 'nurse',  'Alice Wong',       'AW', 'NS-009', 'alice@hosp.com',  '08022223333', 'A&E',       'RN, BSN', '', 4, 'Off Duty'],
    ];

    foreach ($demoUsers as $u) {
        $stmt->execute($u);
    }

    // Insert demo patients
    $pdo->exec("TRUNCATE TABLE patients");
    $stmt = $pdo->prepare("INSERT INTO patients (id, name, dob, address, email, reason, history, allergies, meds, times, kin_name, kin_info, created_by, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $demoPatients = [
        [1, 'Adaeze Okonkwo',  '1985-03-12', '14 Adeola Str, Lagos',    'adaeze@email.com', 'Hypertension management', 'Diabetes Type 2, Hypertension', 'Penicillin, Peanuts', 'Amlodipine 5mg, Metformin 500mg', json_encode(['8:00 AM', '12:00 PM', '8:00 PM']), 'Emeka Okonkwo', '08012345678 · Husband', 'Dr. Kemi Adeyemi', 'Admitted'],
        [2, 'Babatunde Lawal', '1970-07-22', '5 Marina Rd, Abuja',       'blawal@email.com', 'Post-operative care',      'Appendectomy 2023',           'Latex, Sulfa Drugs',    'Amoxicillin 500mg, Ibuprofen',  json_encode(['8:00 AM', '12:00 PM', '4:00 PM', '10:00 PM']), 'Funke Lawal', '09087654321 · Wife', 'Dr. James Wilson', 'Critical'],
        [3, 'Chidi Nwosu',     '1978-11-05', '22 Owerri Rd, Enugu',      'cnwosu@email.com', 'Post-Op Orthopedic',        'Fractured Femur',             'None Reported',         'Ceftriaxone 1g, Tramadol',      json_encode(['6:00 AM', '12:00 PM', '6:00 PM', '12:00 AM']), 'Ngozi Nwosu', '07099887766 · Wife', 'Dr. James Wilson', 'Stable'],
        [4, 'Zainab Abubakar', '1992-05-14', '12 Kano Close, Kaduna',    'zainab@email.com', 'Preeclampsia Monitoring',  'Gestational Hypertension',    'Dairy Products',        'Labetalol 100mg, Aspirin',      json_encode(['8:00 AM', '11:00 AM', '2:00 PM', '5:00 PM', '8:00 PM', '11:00 PM']), 'Musa Abubakar', '08122334455 · Husband', 'Dr. Lisa Cuddy', 'Admitted'],
        [5, 'Olumide Johnson', '1965-09-30', '88 Lekki Phase 1, Lagos',  'ojohnson@email.com','Stroke Rehabilitation',    'Ischemic Stroke 2024',        'None Reported',         'Clopidogrel 75mg, Atorvastatin',json_encode(['9:00 AM', '9:00 PM']), 'Tunde Johnson', '09011223344 · Son', 'Dr. Kemi Adeyemi', 'Recovering'],
        [6, 'Emeka Obi',       '1983-04-18', '77 Independence Ave, Abuja','emeka@email.com',  'Acute Appendicitis',       'No known allergies',           'Morphine, Codeine',    'Cefuroxime 750mg',             json_encode(['8:00 AM', '2:00 PM', '8:00 PM']), 'Ada Obi', '08066554433 · Wife', 'Dr. Sarah Chen', 'Admitted'],
        [7, 'Fatima Sani',     '1996-12-05', '12 Sabon Gari, Kano',      'fatima@email.com', 'Ante-natal care',          'G2P1, 32 weeks',               'None Reported',         'Gestiferrol, Folic Acid',      json_encode(['10:00 AM', '10:00 PM']), 'Sani Danladi', '08100112233 · Husband', 'Dr. Lisa Cuddy', 'Stable'],
        [8, 'John Smith',      '1954-08-22', '45 GRA Phase 2, Port H.',  'john@email.com',   'COPD Exacerbation',        'Chronic Smoker, COPD',         'Aspirin, Ibuprofen',   'Salbutamol Inhaler, Prednisolone',json_encode(['6:00 AM', '12:00 PM', '6:00 PM', '12:00 AM']), 'Sarah Smith', '07055443322 · Daughter', 'Dr. Michael Ade', 'Critical'],
        [9, 'Aisha Bello',     '2002-02-14', '99 Gwarimpa, Abuja',       'aisha@email.com',  'Severe Malaria',           'None',                         'None Reported',         'Artesunate Injection',         json_encode(['8:00 AM', '8:00 PM']), 'Bello Umoru', '08033221100 · Father', 'Dr. Kemi Adeyemi', 'Admitted'],
        [10, 'Peter Parker',   '1989-06-20', '15 Queens St, Lagos',      'peter@email.com',  'Multiple Trauma',          'Road Traffic Accident',        'Bee Stings',           'Morphine 5mg, Normal Saline',  json_encode(['4:00 AM', '10:00 AM', '4:00 PM', '10:00 PM']), 'May Parker', '09011224455 · Aunt', 'Dr. James Wilson', 'Critical'],
    ];
    foreach ($demoPatients as $p) {
        $stmt->execute($p);
    }

    // Insert demo MAR records
    $pdo->exec("TRUNCATE TABLE mar_records");
    $stmt = $pdo->prepare("INSERT INTO mar_records (patient_name, drug, dosage, time, prescribed_by, administered_by, status, scheduled_for, reason) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $today = date('Y-m-d');
    $demoMAR = [
        ['Adaeze Okonkwo',  'Amlodipine',  '5mg',     '8:00 AM',  'Dr. Kemi Adeyemi', 'Fatima Musa', 'Administered', "$today 08:00:00", 'Routine dose'],
        ['Babatunde Lawal', 'Amoxicillin', '500mg',   '12:00 PM', 'Dr. James Wilson', '',            'Pending',      "$today 12:00:00", 'Post-op prep'],
        ['Chidi Nwosu',     'Ceftriaxone', '1g',      '6:00 PM',  'Dr. James Wilson', 'Grace Okafor','Administered', "$today 18:00:00", 'Antibiotic round'],
        ['Zainab Abubakar', 'Labetalol',   '100mg',   '2:00 PM',  'Dr. Lisa Cuddy',   '',            'Gap',          date('Y-m-d H:i:s', strtotime('-2 hours')), 'BP monitoring'],
        ['Olumide Johnson', 'Clopidogrel', '75mg',    '10:00 AM', 'Dr. Kemi Adeyemi', 'Alice Wong',  'Administered', "$today 10:00:00", 'Blood thinner'],
        ['Emeka Obi',       'Cefuroxime',  '750mg',   '8:00 AM',  'Dr. Sarah Chen',   'Fatima Musa', 'Administered', "$today 08:00:00", 'Pre-op'],
        ['Fatima Sani',     'Gestiferrol', '1 tab',   '10:00 PM', 'Dr. Lisa Cuddy',   '',            'Scheduled',    "$today 22:00:00", 'Vitamins'],
        ['John Smith',      'Prednisolone','10mg',    '12:00 PM', 'Dr. Michael Ade',  '',            'Pending',      "$today 12:00:00", 'Steroid round'],
        ['Aisha Bello',     'Artesunate',  '60mg',    '8:00 PM',  'Dr. Kemi Adeyemi', '',            'Scheduled',    "$today 20:00:00", 'Antimalarial'],
        ['Peter Parker',    'Morphine',    '5mg',     '4:00 PM',  'Dr. James Wilson', '',            'Scheduled',    "$today 16:00:00", 'Pain management'],
    ];
    foreach ($demoMAR as $m) {
        $stmt->execute($m);
    }

    echo "Mediflow database and demo data initialized successfully!\n";

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
