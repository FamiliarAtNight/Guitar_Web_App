-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 08:41 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `guitar_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `client_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `phone_number` varchar(14) NOT NULL,
  `secondary_phone_number` varchar(14) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inv_item`
--

CREATE TABLE `inv_item` (
  `inv_item_id` int(10) UNSIGNED NOT NULL,
  `item_type` varchar(50) NOT NULL,
  `item_name` varchar(50) NOT NULL,
  `retail_price` decimal(9,2) NOT NULL,
  `retail_location` varchar(50) NOT NULL,
  `vendor_price` decimal(9,2) NOT NULL,
  `vendor_location` varchar(50) NOT NULL,
  `client_charge` decimal(9,2) NOT NULL,
  `picture` blob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job`
--

CREATE TABLE `job` (
  `job_type` varchar(50) NOT NULL,
  `base_cost` decimal(9,2) UNSIGNED NOT NULL,
  `notes` varchar(1024) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization`
--

CREATE TABLE `organization` (
  `org_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `r_affiliation`
--

CREATE TABLE `r_affiliation` (
  `client_id` int(10) UNSIGNED NOT NULL,
  `org_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `r_commission`
--

CREATE TABLE `r_commission` (
  `client_id` int(10) UNSIGNED NOT NULL,
  `trans_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `r_item_used`
--

CREATE TABLE `r_item_used` (
  `inv_item_id` int(10) UNSIGNED NOT NULL,
  `trans_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `r_job_performed`
--

CREATE TABLE `r_job_performed` (
  `job_type` varchar(50) NOT NULL,
  `trans_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `r_ownership`
--

CREATE TABLE `r_ownership` (
  `client_id` int(10) UNSIGNED NOT NULL,
  `work_item_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `r_work_performed`
--

CREATE TABLE `r_work_performed` (
  `work_item_id` int(10) UNSIGNED NOT NULL,
  `trans_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `trans_id` int(10) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `finish_date` date DEFAULT NULL,
  `state` bit(1) NOT NULL DEFAULT b'0',
  `labor_charge` decimal(9,2) UNSIGNED DEFAULT NULL,
  `notes` varchar(1024) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_item`
--

CREATE TABLE `work_item` (
  `work_item_id` int(10) UNSIGNED NOT NULL,
  `item_type` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `picture` blob DEFAULT NULL,
  `notes` varchar(1024) DEFAULT NULL,
  `manufacturer` varchar(50) NOT NULL,
  `serial_number` varchar(50) DEFAULT NULL,
  `model` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `inv_item`
--
ALTER TABLE `inv_item`
  ADD PRIMARY KEY (`inv_item_id`);

--
-- Indexes for table `job`
--
ALTER TABLE `job`
  ADD PRIMARY KEY (`job_type`);

--
-- Indexes for table `organization`
--
ALTER TABLE `organization`
  ADD PRIMARY KEY (`org_name`);

--
-- Indexes for table `r_affiliation`
--
ALTER TABLE `r_affiliation`
  ADD PRIMARY KEY (`client_id`,`org_name`),
  ADD KEY `org_name` (`org_name`);

--
-- Indexes for table `r_commission`
--
ALTER TABLE `r_commission`
  ADD PRIMARY KEY (`trans_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `r_item_used`
--
ALTER TABLE `r_item_used`
  ADD PRIMARY KEY (`inv_item_id`,`trans_id`),
  ADD KEY `trans_id` (`trans_id`);

--
-- Indexes for table `r_job_performed`
--
ALTER TABLE `r_job_performed`
  ADD PRIMARY KEY (`job_type`,`trans_id`),
  ADD KEY `trans_id` (`trans_id`);

--
-- Indexes for table `r_ownership`
--
ALTER TABLE `r_ownership`
  ADD PRIMARY KEY (`work_item_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `r_work_performed`
--
ALTER TABLE `r_work_performed`
  ADD PRIMARY KEY (`work_item_id`,`trans_id`),
  ADD KEY `trans_id` (`trans_id`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`trans_id`);

--
-- Indexes for table `work_item`
--
ALTER TABLE `work_item`
  ADD PRIMARY KEY (`work_item_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `client_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inv_item`
--
ALTER TABLE `inv_item`
  MODIFY `inv_item_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `trans_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `work_item`
--
ALTER TABLE `work_item`
  MODIFY `work_item_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `r_affiliation`
--
ALTER TABLE `r_affiliation`
  ADD CONSTRAINT `r_affiliation_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`client_id`),
  ADD CONSTRAINT `r_affiliation_ibfk_2` FOREIGN KEY (`org_name`) REFERENCES `organization` (`org_name`);

--
-- Constraints for table `r_commission`
--
ALTER TABLE `r_commission`
  ADD CONSTRAINT `r_commission_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`client_id`),
  ADD CONSTRAINT `r_commission_ibfk_2` FOREIGN KEY (`trans_id`) REFERENCES `transaction` (`trans_id`);

--
-- Constraints for table `r_item_used`
--
ALTER TABLE `r_item_used`
  ADD CONSTRAINT `r_item_used_ibfk_1` FOREIGN KEY (`inv_item_id`) REFERENCES `inv_item` (`inv_item_id`),
  ADD CONSTRAINT `r_item_used_ibfk_2` FOREIGN KEY (`trans_id`) REFERENCES `transaction` (`trans_id`);

--
-- Constraints for table `r_job_performed`
--
ALTER TABLE `r_job_performed`
  ADD CONSTRAINT `r_job_performed_ibfk_1` FOREIGN KEY (`job_type`) REFERENCES `job` (`job_type`),
  ADD CONSTRAINT `r_job_performed_ibfk_2` FOREIGN KEY (`trans_id`) REFERENCES `transaction` (`trans_id`);

--
-- Constraints for table `r_ownership`
--
ALTER TABLE `r_ownership`
  ADD CONSTRAINT `r_ownership_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`client_id`),
  ADD CONSTRAINT `r_ownership_ibfk_2` FOREIGN KEY (`work_item_id`) REFERENCES `work_item` (`work_item_id`);

--
-- Constraints for table `r_work_performed`
--
ALTER TABLE `r_work_performed`
  ADD CONSTRAINT `r_work_performed_ibfk_1` FOREIGN KEY (`trans_id`) REFERENCES `transaction` (`trans_id`),
  ADD CONSTRAINT `r_work_performed_ibfk_2` FOREIGN KEY (`work_item_id`) REFERENCES `work_item` (`work_item_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
