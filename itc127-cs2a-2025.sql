-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2025 at 12:58 PM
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
-- Database: `itc127-cs2a-2025`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblaccounts`
--

CREATE TABLE `tblaccounts` (
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `usertype` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `createdby` varchar(50) NOT NULL,
  `datecreated` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblaccounts`
--

INSERT INTO `tblaccounts` (`username`, `password`, `usertype`, `status`, `createdby`, `datecreated`) VALUES
('admin', '123456', 'ADMINISTRATOR', 'ACTIVE', 'admin', '2/10/2025'),
('admin2', '123456', 'ADMINISTRATOR', 'ACTIVE', 'admin', '04/19/2025'),
('Jerdan', '123456', 'ADMINISTRATOR', 'INACTIVE', 'admin', '04/19/2025'),
('technical', '123456', 'TECHNICAL', 'ACTIVE', 'admin', '2/10/2025'),
('technical2', '123456', 'TECHNICAL', 'ACTIVE', 'admin', '04/19/2025'),
('user', '123456', 'STAFF', 'ACTIVE', 'admin', '3/10/2025'),
('user2', '123456', 'STAFF', 'ACTIVE', 'admin', '04/19/2025');

-- --------------------------------------------------------

--
-- Table structure for table `tblequipment`
--

CREATE TABLE `tblequipment` (
  `id` int(11) NOT NULL,
  `asset_number` varchar(50) NOT NULL,
  `serial_number` varchar(50) NOT NULL,
  `equipment_type` varchar(20) NOT NULL,
  `manufacturer` varchar(50) NOT NULL,
  `year_model` int(4) NOT NULL,
  `description` text NOT NULL,
  `branch` varchar(50) NOT NULL,
  `department` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `created_by` varchar(50) NOT NULL,
  `date_created` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblequipment`
--

INSERT INTO `tblequipment` (`id`, `asset_number`, `serial_number`, `equipment_type`, `manufacturer`, `year_model`, `description`, `branch`, `department`, `status`, `created_by`, `date_created`) VALUES
(145, 'EQ001', 'SN001', 'Monitor', 'Dell', 2023, 'Sample Monitor record 1', 'Juan Sumulong Campus', 'College of Art and Sciences', 'WORKING', 'admin', '03/23/2025'),
(146, 'EQ002', 'SN002', 'CPU', 'HP', 2023, 'Sample CPU record 2', 'Jose Abad Santos Campus', 'College of Computer Studies', 'WORKING', 'admin', '03/23/2025'),
(147, 'EQ003', 'SN003', 'Keyboard', 'Logitech', 2023, 'Sample Keyboard record 3', 'Andres Bonifacio Campus', 'College of Business', 'WORKING', 'admin', '03/23/2025'),
(148, 'EQ004', 'SN004', 'Mouse', 'Logitech', 2023, 'Sample Mouse record 4', 'Jose Rizal Campus', 'College of Education', 'WORKING', 'admin', '03/23/2025'),
(149, 'EQ005', 'SN005', 'AVR', 'Sony', 2022, 'Sample AVR record 5', 'Apolinario Mabini Campus', 'School of Law', 'ON-REPAIR', 'admin', '03/23/2025'),
(150, 'EQ006', 'SN006', 'MAC', 'Apple', 2023, 'Sample MAC record 6', 'Plaridel Campus', 'College of Media Studies', 'WORKING', 'admin', '03/23/2025'),
(151, 'EQ007', 'SN007', 'Printer', 'HP', 2023, 'Sample Printer record 7', 'Elisa Esguerra Campus', 'College of Engineering', 'WORKING', 'admin', '03/23/2025'),
(152, 'EQ008', 'SN008', 'Projector', 'Epson', 2023, 'Sample Projector record 8', 'School of Law (A. Mabini Campus)', 'College of Nursing', 'WORKING', 'admin', '03/23/2025'),
(153, 'EQ009', 'SN009', 'Monitor', 'Dell', 2020, 'Sample Monitor record 9', 'Jose Rizal Campus', 'College of Art and Sciences', 'RETIRED', 'admin', '03/23/2025'),
(154, 'EQ010', 'SN010', 'CPU', 'HP', 2023, 'Sample CPU record 10', 'Andres Bonifacio Campus', 'College of Computer Studies', 'WORKING', 'admin', '03/23/2025'),
(155, 'EQ011', 'SN011', 'Keyboard', 'Logitech', 2023, 'Sample Keyboard record 11', 'Jose Abad Santos Campus', 'College of Business', 'WORKING', 'admin', '03/23/2025'),
(156, 'EQ012', 'SN012', 'Mouse', 'Logitech', 2022, 'Sample Mouse record 12', 'Plaridel Campus', 'College of Education', 'ON-REPAIR', 'admin', '03/23/2025'),
(157, 'EQ013', 'SN013', 'AVR', 'Sony', 2023, 'Sample AVR record 13', 'Juan Sumulong Campus', 'School of Law', 'WORKING', 'admin', '03/23/2025'),
(158, 'EQ014', 'SN014', 'MAC', 'Apple', 2023, 'Sample MAC record 14', 'Elisa Esguerra Campus', 'College of Media Studies', 'WORKING', 'admin', '03/23/2025'),
(159, 'EQ015', 'SN015', 'Printer', 'HP', 2023, 'Sample Printer record 15', 'School of Law (A. Mabini Campus)', 'College of Engineering', 'WORKING', 'admin', '03/23/2025'),
(160, 'EQ016', 'SN016', 'Projector', 'Epson', 2020, 'Sample Projector record 16', 'Apolinario Mabini Campus', 'College of Nursing', 'RETIRED', 'admin', '03/23/2025'),
(161, 'EQ017', 'SN017', 'Monitor', 'Dell', 2023, 'Sample Monitor record 17', 'Jose Abad Santos Campus', 'College of Art and Sciences', 'WORKING', 'admin', '03/23/2025'),
(162, 'EQ018', 'SN018', 'CPU', 'HP', 2022, 'Sample CPU record 18', 'Jose Rizal Campus', 'College of Computer Studies', 'ON-REPAIR', 'admin', '03/23/2025'),
(163, 'EQ019', 'SN019', 'Keyboard', 'Logitech', 2023, 'Sample Keyboard record 19', 'Plaridel Campus', 'College of Business', 'WORKING', 'admin', '03/23/2025'),
(164, 'EQ020', 'SN020', 'Mouse', 'Logitech', 2023, 'Sample Mouse record 20', 'Andres Bonifacio Campus', 'College of Education', 'WORKING', 'admin', '03/23/2025'),
(165, 'EQ021', 'SN021', 'AVR', 'Sony', 2023, 'Sample AVR record 21', 'Elisa Esguerra Campus', 'School of Law', 'WORKING', 'admin', '03/23/2025'),
(166, 'EQ022', 'SN022', 'MAC', 'Apple', 2023, 'Sample MAC record 22', 'Juan Sumulong Campus', 'College of Media Studies', 'RETIRED', 'admin', '03/23/2025'),
(167, 'EQ023', 'SN023', 'Printer', 'HP', 2023, 'Sample Printer record 23', 'Jose Abad Santos Campus', 'College of Engineering', 'WORKING', 'admin', '03/23/2025'),
(168, 'EQ024', 'SN024', 'Projector', 'Epson', 2023, 'Sample Projector record 24', 'Jose Rizal Campus', 'College of Nursing', 'WORKING', 'admin', '03/23/2025'),
(169, 'EQ025', 'SN025', 'Monitor', 'Dell', 2023, 'Sample Monitor record 25', 'Plaridel Campus', 'College of Art and Sciences', 'WORKING', 'admin', '03/23/2025'),
(170, 'EQ026', 'SN026', 'CPU', 'HP', 2023, 'Sample CPU record 26', 'School of Law (A. Mabini Campus)', 'College of Computer Studies', 'WORKING', 'admin', '03/23/2025'),
(171, 'EQ027', 'SN027', 'Keyboard', 'Logitech', 2022, 'Sample Keyboard record 27', 'Apolinario Mabini Campus', 'College of Business', 'ON-REPAIR', 'admin', '03/23/2025'),
(172, 'EQ028', 'SN028', 'Mouse', 'Logitech', 2023, 'Sample Mouse record 28', 'Elisa Esguerra Campus', 'College of Education', 'WORKING', 'admin', '03/23/2025'),
(173, 'EQ029', 'SN029', 'AVR', 'Sony', 2023, 'Sample AVR record 29', 'Andres Bonifacio Campus', 'School of Law', 'WORKING', 'admin', '03/23/2025'),
(174, 'EQ030', 'SN030', 'MAC', 'Apple', 2023, 'Sample MAC record 30', 'Juan Sumulong Campus', 'College of Media Studies', 'WORKING', 'admin', '03/23/2025'),
(175, 'EQ031', 'SN031', 'Printer', 'HP', 2022, 'Sample Printer record 31', 'Jose Abad Santos Campus', 'College of Engineering', 'ON-REPAIR', 'admin', '03/23/2025'),
(176, 'EQ032', 'SN032', 'Projector', 'Epson', 2022, 'Sample Projector record 32', 'Jose Rizal Campus', 'College of Nursing', 'ON-REPAIR', 'admin', '03/23/2025'),
(177, 'EQ033', 'SN033', 'Monitor', 'Dell', 2022, 'Sample Monitor record 33', 'Apolinario Mabini Campus', 'College of Art and Sciences', 'ON-REPAIR', 'admin', '03/23/2025'),
(178, 'EQ034', 'SN034', 'CPU', 'HP', 2022, 'Sample CPU record 34', 'Plaridel Campus', 'College of Computer Studies', 'ON-REPAIR', 'admin', '03/23/2025'),
(179, 'EQ035', 'SN035', 'Keyboard', 'Logitech', 2022, 'Sample Keyboard record 35', 'Elisa Esguerra Campus', 'College of Business', 'ON-REPAIR', 'admin', '03/23/2025'),
(180, 'EQ036', 'SN036', 'Mouse', 'Logitech', 2022, 'Sample Mouse record 36', 'School of Law (A. Mabini Campus)', 'College of Education', 'ON-REPAIR', 'admin', '03/23/2025'),
(181, 'EQ037', 'SN037', 'AVR', 'Sony', 2022, 'Sample AVR record 37', 'Juan Sumulong Campus', 'School of Law', 'ON-REPAIR', 'admin', '03/23/2025'),
(182, 'EQ038', 'SN038', 'MAC', 'Apple', 2022, 'Sample MAC record 38', 'Jose Abad Santos Campus', 'College of Media Studies', 'ON-REPAIR', 'admin', '03/23/2025'),
(183, 'EQ039', 'SN039', 'Printer', 'HP', 2022, 'Sample Printer record 39', 'Jose Rizal Campus', 'College of Engineering', 'ON-REPAIR', 'admin', '03/23/2025'),
(184, 'EQ040', 'SN040', 'Projector', 'Epson', 2022, 'Sample Projector record 40', 'Andres Bonifacio Campus', 'College of Nursing', 'ON-REPAIR', 'admin', '03/23/2025'),
(185, 'EQ041', 'SN041', 'Monitor', 'Dell', 2020, 'Sample Monitor record 41', 'Juan Sumulong Campus', 'College of Art and Sciences', 'RETIRED', 'admin', '03/23/2025'),
(186, 'EQ042', 'SN042', 'CPU', 'HP', 2020, 'Sample CPU record 42', 'Jose Abad Santos Campus', 'College of Computer Studies', 'RETIRED', 'admin', '03/23/2025'),
(187, 'EQ043', 'SN043', 'Keyboard', 'Logitech', 2020, 'Sample Keyboard record 43', 'Andres Bonifacio Campus', 'College of Business', 'RETIRED', 'admin', '03/23/2025'),
(188, 'EQ044', 'SN044', 'Mouse', 'Logitech', 2020, 'Sample Mouse record 44', 'Jose Rizal Campus', 'College of Education', 'RETIRED', 'admin', '03/23/2025'),
(189, 'EQ045', 'SN045', 'AVR', 'Sony', 2020, 'Sample AVR record 45', 'Apolinario Mabini Campus', 'School of Law', 'RETIRED', 'admin', '03/23/2025'),
(190, 'EQ046', 'SN046', 'MAC', 'Apple', 2020, 'Sample MAC record 46', 'Plaridel Campus', 'College of Media Studies', 'RETIRED', 'admin', '03/23/2025'),
(191, 'EQ047', 'SN047', 'Printer', 'HP', 2020, 'Sample Printer record 47', 'Elisa Esguerra Campus', 'College of Engineering', 'RETIRED', 'admin', '03/23/2025'),
(192, 'EQ048', 'SN048', 'Projector', 'Epson', 2020, 'Sample Projector record 48', 'School of Law (A. Mabini Campus)', 'College of Nursing', 'ON-REPAIR', 'admin', '03/23/2025'),
(193, 'EQ049', 'SN049', 'Monitor', 'Dell', 2020, 'Sample Monitor record 49', 'Juan Sumulong Campus', 'College of Art and Sciences', 'ON-REPAIR', 'admin', '03/23/2025'),
(194, 'EQ050', 'SN050', 'CPU', 'HP', 2020, 'Sample CPU record 50', 'Juan Sumulong Campus', 'College of Art and Sciences', 'WORKING', 'admin', '03/23/2025');

-- --------------------------------------------------------

--
-- Table structure for table `tbltickets`
--

CREATE TABLE `tbltickets` (
  `ticket_number` varchar(50) NOT NULL,
  `problem` varchar(50) NOT NULL,
  `details` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'PENDING',
  `created_by` varchar(50) NOT NULL,
  `date_created` varchar(50) NOT NULL,
  `time_created` varchar(50) NOT NULL,
  `assigned_to` varchar(50) DEFAULT NULL,
  `date_assigned` varchar(50) DEFAULT NULL,
  `date_completed` varchar(50) DEFAULT NULL,
  `approved_by` varchar(50) DEFAULT NULL,
  `date_approved` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbltickets`
--

INSERT INTO `tbltickets` (`ticket_number`, `problem`, `details`, `status`, `created_by`, `date_created`, `time_created`, `assigned_to`, `date_assigned`, `date_completed`, `approved_by`, `date_approved`) VALUES
('20250420170615', 'HARDWARE', 'wepqdsosithgqewrp9ghnqw', 'WAITING-FOR-APPROVAL', 'user', '04/20/2025', '05:06:38pm', 'technical', '04/20/2025', '04/20/2025', NULL, NULL),
('20250420170803', 'CONNECTION', 'SDFGHGSDFG', 'WAITING-FOR-APPROVAL', 'user', '04/20/2025', '05:08:08pm', 'technical', '04/20/2025', '04/20/2025', NULL, NULL),
('20250420170808', 'SOFTWARE', 'AGDSGASDGF', 'CLOSED', 'user', '04/20/2025', '05:08:11pm', 'technical', '04/20/2025', '04/20/2025', 'admin', '04/20/2025'),
('20250420171154', 'CONNECTION', 'ergwegfrew', 'PENDING', 'user', '04/20/2025', '05:11:57pm', NULL, NULL, NULL, NULL, NULL),
('20250420171158', 'HARDWARE', 'gwergwegwe', 'PENDING', 'user', '04/20/2025', '05:12:01pm', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_logs`
--

CREATE TABLE `tbl_logs` (
  `datelog` varchar(20) NOT NULL,
  `timelog` varchar(20) NOT NULL,
  `module` varchar(25) NOT NULL,
  `action` varchar(50) NOT NULL,
  `performed_to` varchar(250) NOT NULL,
  `performed_by` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblaccounts`
--
ALTER TABLE `tblaccounts`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `tblequipment`
--
ALTER TABLE `tblequipment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`),
  ADD UNIQUE KEY `asset_number` (`asset_number`);

--
-- Indexes for table `tbltickets`
--
ALTER TABLE `tbltickets`
  ADD PRIMARY KEY (`ticket_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblequipment`
--
ALTER TABLE `tblequipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=201;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
