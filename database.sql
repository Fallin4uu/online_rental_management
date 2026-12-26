-- Online Rental Management System. Import this file in phpMyAdmin: it creates the database and demo data.
CREATE DATABASE IF NOT EXISTS `rental_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `rental_db`;

CREATE TABLE `login` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` varchar(50) NOT NULL UNIQUE,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;

CREATE TABLE `listings` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` enum('property','vehicle','equipment') NOT NULL,
  `location` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `price_per` enum('day','month') NOT NULL DEFAULT 'day',
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `time` timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (`username`) REFERENCES `login` (`username`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- The photos of each listing. The first one is the cover.
CREATE TABLE `img_multiple` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `listing_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `img_url` varchar(255) NOT NULL,
  FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `bookings` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `listing_id` int NOT NULL,
  `username` varchar(50) NOT NULL COMMENT 'the renter',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `note` text NOT NULL,
  `status` enum('pending','confirmed','declined','cancelled') NOT NULL DEFAULT 'pending',
  `time` timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`username`) REFERENCES `login` (`username`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `messages` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB;

CREATE TABLE `subscribers` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `email` varchar(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Demo accounts for local use. All of them use the password: password123
INSERT INTO `login` (`username`, `firstname`, `lastname`, `email`, `password`, `role`) VALUES
('admin', 'Demo', 'Admin', 'admin@demo.com', '$2y$10$6hla5cOn2sr0T5CPHY6gEeGnmX92oY7hoNirG50vZ/nTjnxUIL/pm', 'admin'),
('owner', 'Demo', 'Owner', 'owner@demo.com', '$2y$10$6hla5cOn2sr0T5CPHY6gEeGnmX92oY7hoNirG50vZ/nTjnxUIL/pm', 'user'),
('renter', 'Demo', 'Renter', 'renter@demo.com', '$2y$10$6hla5cOn2sr0T5CPHY6gEeGnmX92oY7hoNirG50vZ/nTjnxUIL/pm', 'user');

INSERT INTO `listings` (`username`, `title`, `category`, `location`, `description`, `price`, `price_per`, `status`) VALUES
('owner', 'Two-room apartment', 'property', 'Uttara, Dhaka', 'A quiet apartment on the third floor with two bedrooms, a balcony and a lift.', 25000, 'month', 'approved'),
('owner', 'Family car with seven seats', 'vehicle', 'Banani, Dhaka', 'A clean car with air conditioning. Fuel is not included.', 4500, 'day', 'approved'),
('owner', 'Electric drill set', 'equipment', 'Mirpur, Dhaka', 'A drill with a full set of bits, good for work at home.', 300, 'day', 'pending');
