-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2026 at 08:28 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mediflow`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `type` varchar(20) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `type`, `text`, `created_at`) VALUES
(1, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-16 19:03:46'),
(2, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-16 19:19:10'),
(3, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-16 19:24:34'),
(4, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-16 19:27:41'),
(5, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-16 19:29:12'),
(6, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-17 06:51:56'),
(7, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-17 06:58:08'),
(8, 'login', '<strong>Dr. Kemi Adeyemi</strong> logged into the system', '2026-04-17 07:05:42'),
(9, 'login', '<strong>Fatima Musa</strong> logged into the system', '2026-04-17 07:06:06'),
(10, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-17 07:10:24'),
(11, 'login', '<strong>Dr. Kemi Adeyemi</strong> logged into the system', '2026-04-17 07:14:20'),
(12, 'login', '<strong>Fatima Musa</strong> logged into the system', '2026-04-17 07:14:37'),
(13, 'login', '<strong>Dr. Kemi Adeyemi</strong> logged into the system', '2026-04-17 07:15:13'),
(14, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-17 07:20:54'),
(15, 'login', '<strong>Fatima Musa</strong> logged into the system', '2026-04-17 07:31:01'),
(16, 'login', '<strong>Dr. Kemi Adeyemi</strong> logged into the system', '2026-04-17 07:31:31'),
(17, 'login', '<strong>Dr. Kemi Adeyemi</strong> logged into the system', '2026-04-17 07:41:50'),
(18, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-21 13:19:50'),
(19, 'login', '<strong>Dr. Kemi Adeyemi</strong> logged into the system', '2026-04-21 13:44:49'),
(20, 'login', '<strong>Fatima Musa</strong> logged into the system', '2026-04-21 13:45:03'),
(21, 'login', '<strong>Admin Superuser</strong> logged into the system', '2026-04-21 14:42:53');

-- --------------------------------------------------------

--
-- Table structure for table `mar_records`
--

CREATE TABLE `mar_records` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) DEFAULT NULL,
  `drug` varchar(100) DEFAULT NULL,
  `dosage` varchar(50) DEFAULT NULL,
  `time` varchar(20) DEFAULT NULL,
  `prescribed_by` varchar(100) DEFAULT NULL,
  `administered_by` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `reason` text DEFAULT NULL,
  `scheduled_for` datetime DEFAULT NULL,
  `administered_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mar_records`
--

INSERT INTO `mar_records` (`id`, `patient_name`, `drug`, `dosage`, `time`, `prescribed_by`, `administered_by`, `status`, `reason`, `scheduled_for`, `administered_at`, `created_at`) VALUES
(1, 'Adaeze Okonkwo', 'Amlodipine', '5mg', '8:00 AM', 'Dr. Kemi Adeyemi', 'Fatima Musa', 'Administered', 'Routine dose', '2026-04-21 08:00:00', '2026-04-21 13:43:14', '2026-04-21 13:43:14'),
(2, 'Babatunde Lawal', 'Amoxicillin', '500mg', '12:00 PM', 'Dr. James Wilson', '', 'Pending', 'Post-op prep', '2026-04-21 12:00:00', '2026-04-21 13:43:14', '2026-04-21 13:43:14'),
(3, 'Chidi Nwosu', 'Ceftriaxone', '1g', '6:00 PM', 'Dr. James Wilson', 'Grace Okafor', 'Administered', 'Antibiotic round', '2026-04-21 18:00:00', '2026-04-21 13:43:14', '2026-04-21 13:43:14'),
(4, 'Zainab Abubakar', 'Labetalol', '100mg', '2:00 PM', 'Dr. Lisa Cuddy', '', 'Gap', 'BP monitoring', '2026-04-21 13:43:14', '2026-04-21 13:43:14', '2026-04-21 13:43:14'),
(5, 'Olumide Johnson', 'Clopidogrel', '75mg', '10:00 AM', 'Dr. Kemi Adeyemi', 'Alice Wong', 'Administered', 'Blood thinner', '2026-04-21 10:00:00', '2026-04-21 13:43:14', '2026-04-21 13:43:14'),
(6, 'Emeka Obi', 'Cefuroxime', '750mg', '8:00 AM', 'Dr. Sarah Chen', 'Fatima Musa', 'Administered', 'Pre-op', '2026-04-21 08:00:00', '2026-04-21 13:43:14', '2026-04-21 13:43:14'),
(7, 'Fatima Sani', 'Gestiferrol', '1 tab', '10:00 PM', 'Dr. Lisa Cuddy', '', 'Scheduled', 'Vitamins', '2026-04-21 22:00:00', '2026-04-21 13:43:14', '2026-04-21 13:43:14'),
(8, 'John Smith', 'Prednisolone', '10mg', '12:00 PM', 'Dr. Michael Ade', '', 'Pending', 'Steroid round', '2026-04-21 12:00:00', '2026-04-21 13:43:14', '2026-04-21 13:43:14'),
(9, 'Aisha Bello', 'Artesunate', '60mg', '8:00 PM', 'Dr. Kemi Adeyemi', '', 'Scheduled', 'Antimalarial', '2026-04-21 20:00:00', '2026-04-21 13:43:14', '2026-04-21 13:43:14'),
(10, 'Peter Parker', 'Morphine', '5mg', '4:00 PM', 'Dr. James Wilson', '', 'Scheduled', 'Pain management', '2026-04-21 16:00:00', '2026-04-21 13:43:14', '2026-04-21 13:43:14');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `history` text DEFAULT NULL,
  `meds` text DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `times` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`times`)),
  `kin_name` varchar(100) DEFAULT NULL,
  `kin_info` varchar(100) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Admitted',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `dob`, `address`, `email`, `reason`, `history`, `meds`, `allergies`, `times`, `kin_name`, `kin_info`, `created_by`, `status`, `created_at`) VALUES
(1, 'Adaeze Okonkwo', '1985-03-12', '14 Adeola Str, Lagos', 'adaeze@email.com', 'Hypertension management', 'Diabetes Type 2, Hypertension', 'Amlodipine 5mg, Metformin 500mg', 'Penicillin, Peanuts', '[\"8:00 AM\",\"12:00 PM\",\"8:00 PM\"]', 'Emeka Okonkwo', '08012345678 · Husband', 'Dr. Kemi Adeyemi', 'Admitted', '2026-04-21 13:43:14'),
(2, 'Babatunde Lawal', '1970-07-22', '5 Marina Rd, Abuja', 'blawal@email.com', 'Post-operative care', 'Appendectomy 2023', 'Amoxicillin 500mg, Ibuprofen', 'Latex, Sulfa Drugs', '[\"8:00 AM\",\"12:00 PM\",\"4:00 PM\",\"10:00 PM\"]', 'Funke Lawal', '09087654321 · Wife', 'Dr. James Wilson', 'Critical', '2026-04-21 13:43:14'),
(3, 'Chidi Nwosu', '1978-11-05', '22 Owerri Rd, Enugu', 'cnwosu@email.com', 'Post-Op Orthopedic', 'Fractured Femur', 'Ceftriaxone 1g, Tramadol', 'None Reported', '[\"6:00 AM\",\"12:00 PM\",\"6:00 PM\",\"12:00 AM\"]', 'Ngozi Nwosu', '07099887766 · Wife', 'Dr. James Wilson', 'Stable', '2026-04-21 13:43:14'),
(4, 'Zainab Abubakar', '1992-05-14', '12 Kano Close, Kaduna', 'zainab@email.com', 'Preeclampsia Monitoring', 'Gestational Hypertension', 'Labetalol 100mg, Aspirin', 'Dairy Products', '[\"8:00 AM\",\"11:00 AM\",\"2:00 PM\",\"5:00 PM\",\"8:00 PM\",\"11:00 PM\"]', 'Musa Abubakar', '08122334455 · Husband', 'Dr. Lisa Cuddy', 'Admitted', '2026-04-21 13:43:14'),
(5, 'Olumide Johnson', '1965-09-30', '88 Lekki Phase 1, Lagos', 'ojohnson@email.com', 'Stroke Rehabilitation', 'Ischemic Stroke 2024', 'Clopidogrel 75mg, Atorvastatin', 'None Reported', '[\"9:00 AM\",\"9:00 PM\"]', 'Tunde Johnson', '09011223344 · Son', 'Dr. Kemi Adeyemi', 'Recovering', '2026-04-21 13:43:14'),
(6, 'Emeka Obi', '1983-04-18', '77 Independence Ave, Abuja', 'emeka@email.com', 'Acute Appendicitis', 'No known allergies', 'Cefuroxime 750mg', 'Morphine, Codeine', '[\"8:00 AM\",\"2:00 PM\",\"8:00 PM\"]', 'Ada Obi', '08066554433 · Wife', 'Dr. Sarah Chen', 'Admitted', '2026-04-21 13:43:14'),
(7, 'Fatima Sani', '1996-12-05', '12 Sabon Gari, Kano', 'fatima@email.com', 'Ante-natal care', 'G2P1, 32 weeks', 'Gestiferrol, Folic Acid', 'None Reported', '[\"10:00 AM\",\"10:00 PM\"]', 'Sani Danladi', '08100112233 · Husband', 'Dr. Lisa Cuddy', 'Stable', '2026-04-21 13:43:14'),
(8, 'John Smith', '1954-08-22', '45 GRA Phase 2, Port H.', 'john@email.com', 'COPD Exacerbation', 'Chronic Smoker, COPD', 'Salbutamol Inhaler, Prednisolone', 'Aspirin, Ibuprofen', '[\"6:00 AM\",\"12:00 PM\",\"6:00 PM\",\"12:00 AM\"]', 'Sarah Smith', '07055443322 · Daughter', 'Dr. Michael Ade', 'Critical', '2026-04-21 13:43:14'),
(9, 'Aisha Bello', '2002-02-14', '99 Gwarimpa, Abuja', 'aisha@email.com', 'Severe Malaria', 'None', 'Artesunate Injection', 'None Reported', '[\"8:00 AM\",\"8:00 PM\"]', 'Bello Umoru', '08033221100 · Father', 'Dr. Kemi Adeyemi', 'Admitted', '2026-04-21 13:43:14'),
(10, 'Peter Parker', '1989-06-20', '15 Queens St, Lagos', 'peter@email.com', 'Multiple Trauma', 'Road Traffic Accident', 'Morphine 5mg, Normal Saline', 'Bee Stings', '[\"4:00 AM\",\"10:00 AM\",\"4:00 PM\",\"10:00 PM\"]', 'May Parker', '09011224455 · Aunt', 'Dr. James Wilson', 'Critical', '2026-04-21 13:43:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','nurse') NOT NULL,
  `name` varchar(100) NOT NULL,
  `initials` varchar(10) DEFAULT NULL,
  `staff_id` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `specialty_dept` varchar(100) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `license_no` varchar(50) DEFAULT NULL,
  `experience` int(11) DEFAULT 0,
  `status` varchar(20) DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `name`, `initials`, `staff_id`, `email`, `phone`, `specialty_dept`, `qualification`, `license_no`, `experience`, `status`, `created_at`) VALUES
(1, 'admin@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'admin', 'Admin Superuser', 'AS', 'SA-001', 'admin@test.com', '08000000000', 'Management', 'MSc IT', '', 15, 'Active', '2026-04-21 13:43:14'),
(2, 'doc@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'doctor', 'Dr. Kemi Adeyemi', 'KA', 'DR-001', 'doc@test.com', '08077778888', 'Cardiology', 'MBBS, FWACP', 'MDCN-123456', 14, 'Active', '2026-04-21 13:43:14'),
(3, 'doctor2', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'doctor', 'Dr. James Wilson', 'JW', 'DR-002', 'wilson@hosp.com', '08055554444', 'Oncology', 'MD, PhD', 'MDCN-222333', 18, 'Active', '2026-04-21 13:43:14'),
(4, 'sarah@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'doctor', 'Dr. Sarah Chen', 'SC', 'DR-003', 'sarah@test.com', '08011223344', 'Pediatrics', 'MBBS, FRCP', 'MDCN-777888', 12, 'Active', '2026-04-21 13:43:14'),
(5, 'michael@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'doctor', 'Dr. Michael Ade', 'MA', 'DR-004', 'michael@test.com', '08099887711', 'Neurology', 'MD, FWACP', 'MDCN-999000', 10, 'Active', '2026-04-21 13:43:14'),
(6, 'nurse@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'nurse', 'Fatima Musa', 'FM', 'NS-001', 'nurse@test.com', '08011112222', 'Emergency', 'RN, BSN', '', 6, 'On Duty', '2026-04-21 13:43:14'),
(7, 'grace@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'nurse', 'Grace Okafor', 'GO', 'NS-002', 'grace@test.com', '08099887766', 'ICU', 'RN, BSN', '', 8, 'On Duty', '2026-04-21 13:43:14'),
(8, 'david@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'nurse', 'David Bello', 'DB', 'NS-003', 'david@test.com', '08055443322', 'Pediatrics', 'RN', '', 5, 'Off Duty', '2026-04-21 13:43:14'),
(9, 'amaka@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'nurse', 'Amaka Chinedu', 'AC', 'NS-004', 'amaka@test.com', '08122334499', 'Maternity', 'RN, BSN', '', 7, 'On Duty', '2026-04-21 13:43:14'),
(10, 'blessing@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'nurse', 'Blessing Udoh', 'BU', 'NS-005', 'bless@test.com', '08077665544', 'Surgery', 'RN', '', 4, 'On Duty', '2026-04-21 13:43:14'),
(11, 'funke@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'nurse', 'Funke Bakare', 'FB', 'NS-006', 'funke@test.com', '08022334455', 'Cardiology', 'RN, BSN', '', 9, 'On Duty', '2026-04-21 13:43:14'),
(12, 'chinedu@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'nurse', 'Chinedu Eze', 'CE', 'NS-007', 'chinedu@test.com', '08011998877', 'Ward', 'RN', '', 3, 'Off Duty', '2026-04-21 13:43:14'),
(13, 'maryam@test.com', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'nurse', 'Maryam Idris', 'MI', 'NS-008', 'maryam@test.com', '08033445566', 'Emergency', 'RN, BSN', '', 6, 'On Duty', '2026-04-21 13:43:14'),
(14, 'nurse2', '$2y$10$So3TPPbZM2L0U6HoQ8qsKeqVpwBNjS6hgA4w3AzRSeteU6/cfg2NG', 'nurse', 'Alice Wong', 'AW', 'NS-009', 'alice@hosp.com', '08022223333', 'A&E', 'RN, BSN', '', 4, 'Off Duty', '2026-04-21 13:43:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mar_records`
--
ALTER TABLE `mar_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `staff_id` (`staff_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `mar_records`
--
ALTER TABLE `mar_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
