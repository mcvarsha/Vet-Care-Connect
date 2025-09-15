-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2022 at 08:33 PM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 8.0.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_doctor`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `Type` text NOT NULL,
  `User_Booked` text NOT NULL,
  `Booked_Date` date NOT NULL,
  `Booked_Time` time(4) NOT NULL,
  `Booked_On` datetime NOT NULL,
  `id` varchar(100) NOT NULL,
  `Status` varchar(50) NOT NULL DEFAULT 'Not booked',
  `Appointment_Id` int(100) NOT NULL,
  `Prescriptions` text ,
  `DepartmentBooked` varchar(100),
  `DoctorName` varchar(100),
  `Reason` text 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`Type`, `User_Booked`, `Booked_Date`, `Booked_Time`, `Booked_On`, `id`, `Status`, `Appointment_Id`, `Prescriptions`, `DepartmentBooked`, `DoctorName`, `Reason`) VALUES
('doctor1', 'shaz.shashikumar@gmail.com', '2022-08-08', '15:41:00.0000', '2022-08-08 12:08:52', 'bhaskar@gmail.com', 'Booked', 1, 'DOLO 650mg', 'None', 'None', 'Fever'),
('clinic', 'meghna999@gmail.com', '2022-08-08', '10:34:00.0000', '2022-08-08 12:08:26', 'anupama@gmail.com', 'Booked', 2, 'Paracetamol\r\ndolocold', 'None', 'None', 'Fever'),
('clinic', 'shaz.shashikumar@gmail.com', '2022-08-10', '16:31:00.0000', '2022-08-10 13:08:47', 'ashoka@gmail.com', 'Booked', 3, 'None', 'None', 'None', 'Fever'),
('doctor1', 'shwethan18@gmail.com', '2022-08-11', '10:00:00.0000', '2022-08-10 17:08:30', 'jyothi@gmail.com', 'Not booked', 4, 'None', 'None', 'None', 'Fever'),
('doctor1', 'shaz.shashikumar@gmail.com', '2022-08-13', '10:00:00.0000', '2022-08-12 19:08:03', 'sheela@gmail.com', 'Not booked', 5, 'None', 'None', 'None', 'Fever'),
('hospitals', 'shaz.shashikumar@gmail.com', '2022-08-13', '10:00:00.0000', '2022-08-12 19:08:39', 'jss123@gmail.com', 'Booked', 6, 'None', 'Dental', 'Dr Lohith', 'Tooth Decay'),
('doctor1', 'shaz.shashikumar@gmail.com', '2022-10-10', '10:00:00.0000', '2022-08-14 20:08:22', 'sheela@gmail.com', 'Not booked', 8, 'None', '', '', 'Dry Eyes');

-- --------------------------------------------------------

--
-- Table structure for table `clinic`
--

CREATE TABLE `clinic` (
  `Clinic_Name` varchar(50) NOT NULL,
  `Clinic_Email` varchar(100) NOT NULL,
  `Clinic_id` varchar(20) NOT NULL,
  `Address` text NOT NULL,
  `Phone` bigint(20) NOT NULL,
  `Clinic_pic` text NOT NULL,
  `Services` varchar(50) NOT NULL,
  `About_Clinic` text NOT NULL,
  `DoctorName` varchar(100) NOT NULL,
  `Doctor_Specialization` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `clinic`
--

INSERT INTO `clinic` (`Clinic_Name`, `Clinic_Email`, `Clinic_id`, `Address`, `Phone`, `Clinic_pic`, `Services`, `About_Clinic`, `DoctorName`, `Doctor_Specialization`) VALUES
('Anupama health clinic', 'anupama@gmail.com', '123', 'Udayaravi Rd,E&F Block Kuvempu Nagar 1st Stage Mysore', 8214541115, 'Uploads/Clinics/anupama@gmail.com/Screenshot_20220809-195139_Google.jpg', 'Pediatrics', 'Multi speciality clinic', 'Dr.Harish Kejariwal', 'Pediatrician'),
('Apollo Clinic', 'Apollo@gmail.com', '456', '#23,Panchavathi circle,Kalidasa Rd,Vani Mohalla,Mysore', 18005007788, 'Uploads/Clinics/Apollo@gmail.com/Screenshot_20220809-195106_Google.jpg', 'Asthma\r\nDisorders\r\nArthritis', 'One of the best clinic in mysore', 'Dr.Sabah Javed', 'Piles and Treatment\r\nSkin Allergies'),
('Ashoka Clinics', 'ashoka@gmail.com', '98765', '1498/A, Sharada Vilas college Road,Near Ballal Circle.', 9606782324, 'Uploads/Clinics/ashoka@gmail.com/Screenshot_20220809-195217_Google.jpg', 'Medical and Dental\r\nSugar\r\nx-rays', 'Good clinic', 'Dr.Lavanya', 'skin care\r\n'),
('cuddeles kids clinic', 'cuddeles@gmail.com', '123456', 'Saraswathipuram Mysore', 9148880272, 'Uploads/Clinics/cuddeles@gmail.com/Screenshot_20220809-195056_Google.jpg', 'fever\r\nFlu\r\nDengue\r\nThyroid', 'We have well qualified and professional peadiatrician and neonatologist to cater all sorts of health services to newborn and children.', 'Dr.Chethan.B', 'Pediatrics\r\nNeonatology'),
('Indira clinic', 'indira235@gmail.com', '785', 'Mysore', 9147643236, 'Uploads/Clinics/indira235@gmail.com/Screenshot_20220809-195307_Google.jpg', 'Thyroid,Dengue fever treatment.', 'Indira Clinic located at Mysore is one of the comprehensive multispeciality family clinic in Mysore.Patients canconsults with expert from Indira Clinic.', 'Dr.Santhosh', 'Thyroid,Dengue fever treatment.');

-- --------------------------------------------------------

--
-- Table structure for table `doctor1`
--

CREATE TABLE `doctor1` (
  `Doctor_Name` varchar(50) NOT NULL,
  `Doctor_Email` varchar(100) NOT NULL,
  `Doctor_Phone` bigint(20) NOT NULL,
  `Doctor_address` text NOT NULL,
  `Doctor_Speciality` text NOT NULL,
  `Doctor_working_hospital` text NOT NULL,
  `Year_of_experience` varchar(50) NOT NULL,
  `Gender` varchar(50) NOT NULL,
  `Doctor_Certificate` text NOT NULL,
  `Doctor_photo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `doctor1`
--

INSERT INTO `doctor1` (`Doctor_Name`, `Doctor_Email`, `Doctor_Phone`, `Doctor_address`, `Doctor_Speciality`, `Doctor_working_hospital`, `Year_of_experience`, `Gender`, `Doctor_Certificate`, `Doctor_photo`) VALUES
('Dr.Bhaskar S', 'bhaskar@gmail.com', 9148415036, 'Mysore', 'Cardiology', 'Narayana Multispeciality Hospital', '4', 'Male', 'Uploads/Doctors/bhaskar@gmail.com/Screenshot (3).png', 'Uploads/Doctors/bhaskar@gmail.com/doctor-2.jpg'),
('Dr.Jyothi', 'jyothi@gmail.com', 6783491019, 'Banglore', 'skin care', 'apollo hospital Banglore', '4', 'Female', 'Uploads/Doctors/jyothi@gmail.com/Screenshot (4).png', 'Uploads/Doctors/jyothi@gmail.com/doctor-lab-1.jpg'),
('Dr.Sheela', 'sheela@gmail.com', 8147524567, 'Mysore', 'eye', 'KRS hospital', '2', 'Female', 'Uploads/Doctors/sheela@gmail.com/Screenshot (3).png', 'Uploads/Doctors/sheela@gmail.com/doctor-lab-2.jpg'),
('Dr.Yathish', 'yathish@gmail.com', 8976413098, 'Mysore', 'Osteopaths', 'Narayana Multispeciality Hospital', '3', 'Male', 'Uploads/Doctors/yathish@gmail.com/Screenshot (5).png', 'Uploads/Doctors/yathish@gmail.com/doctor-3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `Hospital_Name` varchar(100) NOT NULL,
  `Hospitals_Email` varchar(100) NOT NULL,
  `Hospital_id` varchar(20) NOT NULL,
  `Address` text NOT NULL,
  `Phone` bigint(20) NOT NULL,
  `Hospital_Pic` text NOT NULL,
  `Status` varchar(50) NOT NULL DEFAULT 'Not Activated',
  `Services` text NOT NULL,
  `About_Hospitals` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`Hospital_Name`, `Hospitals_Email`, `Hospital_id`, `Address`, `Phone`, `Hospital_Pic`, `Status`, `Services`, `About_Hospitals`) VALUES
('Jaydev hospital', 'jaydev@gmail.com', '1234', 'Mysore', 884567907, 'Uploads/Hospitals/jaydev@gmail.com/Screenshot_20220809-232633_Google.jpg', 'Not Activated', 'Heart problems', 'One of the best hospital'),
('JSS Hospital', 'jss123@gmail.com', 'meow', 'Mysore', 9876543210, 'Uploads/Hospitals/jss123@gmail.com/Screenshot_20220809-225942_Google.jpg', 'Not Activated', 'Radiology\r\nBlood service', 'It is a multi speciality hospital'),
('Manipal Hospital', 'manipal@gmail.com', '9592', 'No.85/86 Mysore Ring Road,Siddique Nagar,Mysore.', 7947351234, 'Uploads/Hospitals/manipal@gmail.com/Screenshot_20220809-232621_Google.jpg', 'Not Activated', 'Heart Conditions,Chest pain Treatment,,Eye Surgery.', 'Eshtablished in the year 2010,Manipal Hospital in Siddique Nagar,Mysore is a top player in the category hospital in the Mysore.'),
('Vikram hospital', 'vikram@gmail.com', '6287', 'Banglore', 800456781, 'Uploads/Hospitals/vikram@gmail.com/Screenshot_20220809-230143_Google.jpg', 'Not Activated', 'Thyroid\r\nLab tests', 'Always seek the advice of your physician or other qualified health care.');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `Name` varchar(50) DEFAULT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` bigint(20) DEFAULT NULL,
  `Password` varchar(10) DEFAULT NULL,
  `Address` text DEFAULT NULL,
  `Age` int(50) NOT NULL,
  `Gender` varchar(50) NOT NULL,
  `Pic` text NOT NULL,
  `Status` varchar(50) NOT NULL DEFAULT 'Not Activated'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`Name`, `Email`, `Phone`, `Password`, `Address`, `Age`, `Gender`, `Pic`, `Status`) VALUES
('meghana', 'meghna999@gmail.com', 9148880272, 'meghana', 'mandya', 20, 'Female', 'Uploads/Register/meghna999@gmail.com/20200810_200805.jpg', 'Activated'),
('Priya', 'priya123@gmail.com', 9156148953, 'priya', 'Gundlupete', 21, 'Female', 'Uploads/Register/priya123@gmail.com/20200808_155840.jpg', 'Not Activated'),
('shashi', 'shaz.shashikumar@gmail.com', 9875643219, 'shashi', 'Mysore', 25, 'Male', 'Uploads/Register/shaz.shashilkumar@gmail.com/20200423_145028.jpg', 'Activated'),
('shwetha', 'shwethan18@gmail.com', 9148415036, 'shwetha', 'mysore', 20, 'Female', 'Uploads/Register/shwethan18@gmail.com/20200808_155840.jpg', 'Activated');

-- --------------------------------------------------------

--
-- Table structure for table `testreport`
--

CREATE TABLE `testreport` (
  `ID` int(100) NOT NULL,
  `User_ID` varchar(100) NOT NULL,
  `TestReportName` varchar(100) NOT NULL,
  `Report_File` text NOT NULL,
  `Dr_Name` varchar(100) NOT NULL,
  `Type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `testreport`
--

INSERT INTO `testreport` (`ID`, `User_ID`, `TestReportName`, `Report_File`, `Dr_Name`, `Type`) VALUES
(3, 'shaz.shashikumar@gmail.com', 'Blood Report', 'Uploads/UserUploadTestReport/shaz.shashikumar@gmail.com/Biotech.pdf', 'Dr.Bhaskar S', 'Doctors'),
(4, 'shaz.shashikumar@gmail.com', 'Blood Report', 'Uploads/UserUploadTestReport/shaz.shashikumar@gmail.com/dc record.pdf', 'Dr.Harish Kejariwal', 'Clinic Doctors');

-- --------------------------------------------------------

--
-- Table structure for table `user_upload_test_report`
--

CREATE TABLE `user_upload_test_report` (
  `Consult_Doctor` text NOT NULL,
  `Test_Name` varchar(50) NOT NULL,
  `Reports` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`Appointment_Id`);

--
-- Indexes for table `clinic`
--
ALTER TABLE `clinic`
  ADD PRIMARY KEY (`Clinic_Email`);

--
-- Indexes for table `doctor1`
--
ALTER TABLE `doctor1`
  ADD PRIMARY KEY (`Doctor_Email`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`Hospitals_Email`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`Email`);

--
-- Indexes for table `testreport`
--
ALTER TABLE `testreport`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `Appointment_Id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `testreport`
--
ALTER TABLE `testreport`
  MODIFY `ID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
