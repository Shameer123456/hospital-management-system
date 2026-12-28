-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2025 at 10:24 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hms`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` datetime NOT NULL,
  `status` enum('Scheduled','Completed','Cancelled') DEFAULT 'Scheduled',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `doctor_id`, `appointment_date`, `status`, `notes`) VALUES
(2, 6, 2, '2025-05-07 10:10:00', 'Scheduled', NULL),
(4, 3, 2, '2025-05-07 19:25:00', 'Scheduled', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `diagnoses`
--

CREATE TABLE `diagnoses` (
  `diagnosis_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `diagnosis_description` text NOT NULL,
  `diagnosis_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `labtests`
--

CREATE TABLE `labtests` (
  `test_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `test_type` varchar(255) NOT NULL,
  `test_date` datetime NOT NULL,
  `test_results` text DEFAULT NULL,
  `initiated_by` int(11) NOT NULL,
  `completed_by` int(11) DEFAULT NULL,
  `initiated_role_id` int(11) NOT NULL,
  `completed_role_id` int(11) DEFAULT NULL,
  `status` enum('Requested','In Progress','Completed') NOT NULL DEFAULT 'Requested'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `labtests`
--

INSERT INTO `labtests` (`test_id`, `patient_id`, `test_type`, `test_date`, `test_results`, `initiated_by`, `completed_by`, `initiated_role_id`, `completed_role_id`, `status`) VALUES
(2, 2, 'X-Ray Chest', '2025-04-03 00:00:00', 'Mild infection in lungs', 5, 3, 2, 3, 'Completed'),
(3, 3, 'Urine Test', '2025-04-05 00:00:00', 'Signs of infection', 9, 6, 2, 3, 'Completed'),
(4, 4, 'ECG', '2025-04-06 00:00:00', 'Irregular heartbeat', 2, 3, 2, 3, 'Completed'),
(5, 5, 'Blood Sugar', '2025-04-08 00:00:00', 'High glucose levels', 5, 6, 2, 3, 'Completed'),
(6, 6, 'MRI Brain', '2025-04-10 00:00:00', 'Normal scan', 9, 3, 2, 3, 'Completed'),
(7, 7, 'COVID-19 PCR', '2025-04-12 00:00:00', 'Negative', 5, 6, 2, 3, 'Completed'),
(8, 8, 'Liver Function Test', '2025-04-13 00:00:00', 'Slightly elevated ALT', 2, 3, 2, 3, 'Completed'),
(10, 2, 'blood test', '2025-05-07 00:00:00', NULL, 1, NULL, 1, NULL, 'Requested'),
(11, 6, 'xray', '2025-05-07 00:00:00', NULL, 1, NULL, 1, NULL, 'Requested');

-- --------------------------------------------------------

--
-- Table structure for table `medicationlog`
--

CREATE TABLE `medicationlog` (
  `log_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `medication_id` int(11) NOT NULL,
  `prescribed_by` int(11) NOT NULL,
  `prescription_date` datetime NOT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicationlog`
--

INSERT INTO `medicationlog` (`log_id`, `patient_id`, `medication_id`, `prescribed_by`, `prescription_date`, `notes`) VALUES
(1, 1, 1, 2, '2025-04-01 00:00:00', 'For fever and headache'),
(2, 2, 4, 5, '2025-04-03 00:00:00', 'Take after meals'),
(3, 3, 6, 9, '2025-04-04 00:00:00', 'Monitor blood pressure daily'),
(4, 4, 10, 2, '2025-04-05 00:00:00', 'Complete 5-day course'),
(5, 5, 17, 5, '2025-04-06 00:00:00', 'One tablet daily for allergy'),
(6, 6, 2, 9, '2025-04-07 00:00:00', 'Take with food'),
(7, 7, 22, 5, '2025-04-08 00:00:00', 'For asthma symptoms'),
(8, 8, 8, 2, '2025-04-09 00:00:00', 'For high cholesterol control'),
(9, 9, 19, 9, '2025-04-10 00:00:00', 'To prevent clotting after surgery'),
(10, 10, 30, 2, '2025-04-11 00:00:00', 'Antibiotic for dental infection'),
(11, 3, 28, 5, '2025-04-12 00:00:00', 'For depression, once daily'),
(12, 2, 33, 9, '2025-04-13 00:00:00', 'Pain management'),
(13, 1, 35, 2, '2025-04-14 00:00:00', 'Twice daily for chest infection');

-- --------------------------------------------------------

--
-- Table structure for table `medications`
--

CREATE TABLE `medications` (
  `medication_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medications`
--

INSERT INTO `medications` (`medication_id`, `name`, `description`) VALUES
(1, 'Paracetamol', 'Pain reliever and fever reducer'),
(2, 'Ibuprofen', 'Nonsteroidal anti-inflammatory drug (NSAID)'),
(3, 'Amoxicillin', 'Antibiotic used to treat bacterial infections'),
(4, 'Metformin', 'Used to treat type 2 diabetes'),
(5, 'Amlodipine', 'Used to treat high blood pressure'),
(6, 'Lisinopril', 'ACE inhibitor for hypertension and heart failure'),
(7, 'Omeprazole', 'Proton pump inhibitor for acid reflux'),
(8, 'Atorvastatin', 'Lowers cholesterol levels'),
(9, 'Cetirizine', 'Antihistamine for allergies'),
(10, 'Azithromycin', 'Antibiotic for respiratory infections'),
(11, 'Ciprofloxacin', 'Broad-spectrum antibiotic'),
(12, 'Salbutamol', 'Bronchodilator for asthma'),
(13, 'Hydrochlorothiazide', 'Diuretic for high blood pressure'),
(14, 'Prednisolone', 'Steroid for inflammation'),
(15, 'Ranitidine', 'Used to reduce stomach acid'),
(16, 'Fluconazole', 'Antifungal medication'),
(17, 'Loratadine', 'Allergy relief medication'),
(18, 'Insulin', 'Hormone for diabetes management'),
(19, 'Clopidogrel', 'Prevents blood clots'),
(20, 'Warfarin', 'Blood thinner'),
(21, 'Doxycycline', 'Antibiotic used for various infections'),
(22, 'Montelukast', 'Used to treat allergies and asthma'),
(23, 'Naproxen', 'NSAID for pain and inflammation'),
(24, 'Losartan', 'Used to treat hypertension'),
(25, 'Esomeprazole', 'Treats GERD and stomach ulcers'),
(26, 'Furosemide', 'Diuretic for fluid retention'),
(27, 'Tamsulosin', 'Treats enlarged prostate'),
(28, 'Sertraline', 'Antidepressant (SSRI)'),
(29, 'Diazepam', 'Used for anxiety and muscle spasms'),
(30, 'Metronidazole', 'Antibiotic for anaerobic infections'),
(31, 'Glibenclamide', 'Used for type 2 diabetes'),
(32, 'Levothyroxine', 'Hormone replacement for hypothyroidism'),
(33, 'Tramadol', 'Moderate to severe pain reliever'),
(34, 'Olmesartan', 'Used for high blood pressure'),
(35, 'Erythromycin', 'Antibiotic for bacterial infections'),
(36, 'Domperidone', 'Used to relieve nausea and vomiting'),
(37, 'Clotrimazole', 'Topical antifungal treatment'),
(38, 'Carvedilol', 'Beta-blocker for heart conditions'),
(39, 'Bisoprolol', 'Treats hypertension and heart failure'),
(40, 'Pantoprazole', 'Reduces stomach acid production');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(50) NOT NULL,
  `contact_info` text NOT NULL,
  `medical_history` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `first_name`, `last_name`, `dob`, `gender`, `contact_info`, `medical_history`) VALUES
(1, 'Ayesha', 'Khan', '1995-04-12', 'Female', '03001234567', 'Asthma'),
(2, 'Ahmed', 'Raza', '1988-11-23', 'Male', '03019876543', 'Diabetes'),
(3, 'Sana', 'Malik', '2000-06-05', 'Female', '03111223344', 'Hypertension'),
(4, 'Bilal', 'Hussain', '1975-09-30', 'Male', '03212233445', 'Heart Disease'),
(5, 'Fatima', 'Shaikh', '1992-01-15', 'Female', '03334445566', 'None'),
(6, 'Zain', 'Ali', '1985-03-09', 'Male', '03456667788', 'Allergy - Penicillin'),
(7, 'Hina', 'Yousaf', '1999-07-21', 'Female', '03557778899', 'Migraines'),
(8, 'Usman', 'Iqbal', '1990-12-17', 'Male', '03668889900', 'Back Pain'),
(9, 'Nadia', 'Farooq', '2003-05-02', 'Female', '03779990011', 'Thyroid Issues'),
(10, 'Kashif', 'Mehmood', '1983-10-10', 'Male', '03881112233', 'High Cholesterol');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `permission_id` int(11) NOT NULL,
  `action_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rolepermissions`
--

CREATE TABLE `rolepermissions` (
  `role_permission_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Admin'),
(2, 'Doctor'),
(3, 'Lab Technician'),
(4, 'Patient');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `contact_info` text NOT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `first_name`, `last_name`, `role_id`, `contact_info`, `salary`, `username`, `password`) VALUES
(1, 'John', 'Doe', 1, '1234567890', '80000.00', 'johndoe', '$2y$10$mClLhXwzvz3OA9Lwl6I39eaCJ4JeGo0hbefS6dXYADTNa0yOvazu.'),
(2, 'Alice', 'Smith', 2, '0987654321', '120000.00', 'alicesmith', '$2y$10$4Y6KZcbCDNPq2ln1F0ywMutq7RZ2tawiRYlCwWZfeSFTC8CVMXuyu'),
(3, 'Bob', 'Johnson', 3, '1112223333', '60000.00', 'bobjohn', '$2y$10$vOhirGBcuruiTf5R49nPPuMv2dHv35q.WmqvWpSKYh7OYWzHCZDM.'),
(4, 'Carol', 'White', 4, '4445556666', '0.00', 'carolwhite', '$2y$10$dQz0uFiKKUfLk5Cj4Rq6o.K4h6KmICXlCT0Se3Upqtm9RuIAj/5ke'),
(5, 'David', 'Lee', 2, '7778889999', '130000.00', 'davidlee', '$2y$10$YNjm8r44oaslXtw7Swkby.FuPOBJCo7ciyHMgWAVHiFdYANnhKEW.'),
(6, 'Eva', 'Brown', 3, '0001112222', '58000.00', 'evabrown', '$2y$10$cc0/vvEBj7AIhatpi.RsY.KpRE9hEF6dCpjgoa5PGEuqYIKe4nGl2'),
(7, 'Frank', 'Black', 4, '3334445555', '0.00', 'frankblack', '$2y$10$RS4EwGiSCMDYZqx9a/gQhu6LXmFCj43bWXp3cMG8P8YlYs6YPo8uO'),
(8, 'Grace', 'Green', 1, '6667778888', '85000.00', 'gracegreen', '$2y$10$8ON/gvVyjNskgK99XfDXbeN9n79XYT6PCzqG.w.M2/l/ja9XoA1dW'),
(9, 'Hank', 'Miller', 2, '9990001111', '110000.00', 'hankmiller', '$2y$10$uIkaL8aQnnhSsUtmcoSuWOa/VxX1wfACj.BO0f0GbissL0y.fIVeW'),
(10, 'Ivy', 'Taylor', 3, '2223334444', '62000.00', 'ivytaylor', '$2y$10$c5QQrfozZ2NWS.NF4UTkN.3.Qe9K8x5hIR44ONUD0sQm2.Y2Pcz1i');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `diagnoses`
--
ALTER TABLE `diagnoses`
  ADD PRIMARY KEY (`diagnosis_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `labtests`
--
ALTER TABLE `labtests`
  ADD PRIMARY KEY (`test_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `fk_initiated_by` (`initiated_by`),
  ADD KEY `fk_completed_by` (`completed_by`),
  ADD KEY `fk_initiated_role` (`initiated_role_id`),
  ADD KEY `fk_completed_role` (`completed_role_id`);

--
-- Indexes for table `medicationlog`
--
ALTER TABLE `medicationlog`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `medication_id` (`medication_id`),
  ADD KEY `prescribed_by` (`prescribed_by`);

--
-- Indexes for table `medications`
--
ALTER TABLE `medications`
  ADD PRIMARY KEY (`medication_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`permission_id`);

--
-- Indexes for table `rolepermissions`
--
ALTER TABLE `rolepermissions`
  ADD PRIMARY KEY (`role_permission_id`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `labtests`
--
ALTER TABLE `labtests`
  MODIFY `test_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `staff` (`staff_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
