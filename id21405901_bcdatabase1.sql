-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 10, 2023 at 09:13 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bcdatabase1`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE `adminlogin` (
  `adminId` int(11) NOT NULL,
  `adminFirstName` text NOT NULL,
  `adminEmail` varchar(200) NOT NULL,
  `adminPwd` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminlogin`
--

INSERT INTO `adminlogin` (`adminId`, `adminFirstName`, `adminEmail`, `adminPwd`) VALUES
(6, 'Rhys', 'admin@gmail.com', '$2y$10$Pdy/USscpanJxdMyq06gpO4VTf/3AsRmVXGotRbR20kzrqvTo6742');

-- --------------------------------------------------------

--
-- Table structure for table `block`
--

CREATE TABLE `block` (
  `blockRequestId` int(11) NOT NULL,
  `toUserId` int(11) NOT NULL,
  `fromUserId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `commentId` int(11) NOT NULL,
  `postId` int(11) NOT NULL,
  `usersId` int(11) NOT NULL,
  `comment` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`commentId`, `postId`, `usersId`, `comment`, `date`) VALUES
(60, 142, 51, 'Testing a comment on Dave\'s seventh post, posted at 17:53', '2023-03-03 17:56:54'),
(61, 141, 51, 'Testing a comment on Dave\'s post, posted at 17:53:37', '2023-03-03 17:57:31'),
(62, 142, 48, 'Hi', '2023-03-06 03:19:07'),
(63, 141, 48, 'Hello', '2023-03-08 22:11:27'),
(64, 140, 51, 'Hi', '2023-03-08 22:13:48'),
(65, 144, 51, 'Go on son', '2023-03-09 23:58:17'),
(66, 143, 51, 'All good thanks, DM me! i have news for you. ', '2023-03-09 23:58:37');

-- --------------------------------------------------------

--
-- Table structure for table `friends`
--

CREATE TABLE `friends` (
  `friendRelationId` int(11) NOT NULL,
  `usersId` int(11) NOT NULL,
  `friendId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `friends`
--

INSERT INTO `friends` (`friendRelationId`, `usersId`, `friendId`) VALUES
(60, 51, 49),
(61, 51, 50),
(63, 48, 49),
(64, 48, 50),
(65, 48, 51);

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `likeId` int(11) NOT NULL,
  `postId` int(11) NOT NULL,
  `usersId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`likeId`, `postId`, `usersId`) VALUES
(38, 142, 51),
(39, 139, 51),
(40, 141, 51),
(41, 142, 48),
(42, 140, 48);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `messageId` int(11) NOT NULL,
  `fromUsersId` int(11) NOT NULL,
  `toUsersId` int(11) NOT NULL,
  `message` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`messageId`, `fromUsersId`, `toUsersId`, `message`, `date`) VALUES
(137, 48, 49, 'Hello Nicola', '2023-03-10 19:58:37'),
(138, 48, 50, 'Hello Amy', '2023-03-10 19:58:43'),
(139, 48, 51, 'Hello David', '2023-03-10 19:58:48'),
(140, 48, 54, 'Hello Pat', '2023-03-10 19:58:52'),
(141, 51, 48, 'Hi Louie', '2023-03-10 19:59:55');

-- --------------------------------------------------------

--
-- Table structure for table `passport`
--

CREATE TABLE `passport` (
  `uploadId` int(11) NOT NULL,
  `usersId` int(11) NOT NULL,
  `passport` varchar(500) NOT NULL,
  `firstName` text NOT NULL,
  `middleName` text NOT NULL,
  `lastName` text NOT NULL,
  `sex` text NOT NULL,
  `dateOfBirth` date NOT NULL,
  `passportIssued` date NOT NULL,
  `passportExpiry` date NOT NULL,
  `passportNumber` int(20) NOT NULL,
  `nationality` text NOT NULL,
  `cityOfBirth` text NOT NULL,
  `country` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `passport`
--

INSERT INTO `passport` (`uploadId`, `usersId`, `passport`, `firstName`, `middleName`, `lastName`, `sex`, `dateOfBirth`, `passportIssued`, `passportExpiry`, `passportNumber`, `nationality`, `cityOfBirth`, `country`) VALUES
(1, 48, '../passport_images/640a24904d843-prop-passport.jpg', 'Chang', '', 'Shujen', 'Male', '1993-10-14', '2012-07-16', '2015-07-16', 638738398, 'chinese', 'Shenyang', 'China'),
(2, 51, '../passport_images/640a35cc8dc94-prop-passport.jpg', 'David', '', 'Fearon', 'Male', '1986-01-30', '2017-06-07', '2030-06-07', 378963567, 'british', 'Liverpool', 'United Kingdom'),
(3, 50, '../passport_images/640a68f3cd7e2-prop-passport.jpg', 'Amy', '', 'Beth', 'Female', '1996-01-31', '2019-01-01', '2030-01-01', 748494849, 'cuban', 'Cuba', 'French Southern Territories');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `postId` int(11) NOT NULL,
  `usersId` int(11) NOT NULL,
  `post` text NOT NULL,
  `image` varchar(500) NOT NULL,
  `latitude` varchar(50) NOT NULL,
  `longitude` varchar(50) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `comments` int(11) NOT NULL,
  `likes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`postId`, `usersId`, `post`, `image`, `latitude`, `longitude`, `date`, `comments`, `likes`) VALUES
(136, 51, 'Hello this is my first post', '', '51.8741', '-2.1322', '2009-12-01 17:52:43', 0, 0),
(137, 51, 'Hello this is my second post', '', '', '', '2010-01-01 17:53:00', 0, 0),
(138, 51, 'Hello this is my third post', '', '', '', '2011-01-21 17:53:08', 0, 0),
(139, 51, 'Hello this is my fourth post', '', '', '', '2013-01-24 17:53:16', 0, 1),
(140, 51, 'Hello this is my fifth post', '', '', '', '2014-01-16 17:53:27', 0, 1),
(141, 51, 'Hello this is my sixth post', '', '', '', '2020-01-09 17:53:37', 0, 1),
(142, 51, 'Hello this is my seventh post', '', '', '', '2023-03-03 17:53:47', 0, 2),
(143, 48, 'Hello, how is everyone? Currently in training and will pass out somewhere in May. ', '', '51.8741', '-2.1322', '2023-03-09 23:46:36', 0, 0),
(144, 48, 'HMS DUNCAN!!', '', '', '', '2023-03-09 23:48:10', 0, 0),
(145, 49, 'Proud of you @louiejon', '', '', '', '2023-03-09 23:48:34', 0, 0),
(146, 49, 'Keep up the hard work', '', '', '', '2023-03-09 23:48:54', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `reportId` int(11) NOT NULL,
  `reporterId` int(11) NOT NULL,
  `reportedId` int(11) NOT NULL,
  `subject` text NOT NULL,
  `message` text NOT NULL,
  `screenshot` varchar(500) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` text NOT NULL,
  `statusBoolean` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`reportId`, `reporterId`, `reportedId`, `subject`, `message`, `screenshot`, `date`, `status`, `statusBoolean`) VALUES
(18, 48, 50, 'Test 2', 'Test 2', '', '2023-03-09 01:02:09', 'Closed', 0),
(20, 48, 51, 'Test 4 ', 'Test 4', '', '2023-03-09 01:02:29', 'Closed', 0),
(21, 48, 50, 'Test 5', 'Test 5', '', '2023-03-09 01:02:45', 'Closed', 0),
(23, 48, 54, 'Test report: Uploading videos with a lot of explicit content.', 'Test report: This user is uploading images and videos with a lot of explicit content. ', '../report_screenshots/640a6e312d8c3-1-2.jpg', '2023-03-09 23:39:29', 'Pending', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `usersId` int(11) NOT NULL,
  `usersFirstName` varchar(128) NOT NULL,
  `usersLastName` varchar(128) NOT NULL,
  `usersUid` varchar(128) NOT NULL,
  `usersEmail` varchar(128) NOT NULL,
  `usersPwd` varchar(128) NOT NULL,
  `memberSince` date NOT NULL DEFAULT current_timestamp(),
  `suspended` tinyint(1) NOT NULL,
  `suspendedUntil` date DEFAULT NULL,
  `documentRequest` tinyint(1) NOT NULL,
  `document` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`usersId`, `usersFirstName`, `usersLastName`, `usersUid`, `usersEmail`, `usersPwd`, `memberSince`, `suspended`, `suspendedUntil`, `documentRequest`, `document`) VALUES
(48, 'Louie', 'John', 'louie164', 'louie@gmail.com', '$2y$10$Lv0GiFhtZ.AI.uWQv.ANwOcVt9/esAKBxg9ZKszGnEaFsLSDkYxU2', '2023-03-02', 0, '2023-04-09', 0, ''),
(49, 'Nicola', 'Jayne', 'jayne101', 'nicola@gmail.com', '$2y$10$RyLceiY2C9crB2ikJXbS5ePbo4ssSkVhE3U7TArFZbi1i73zu7bXe', '2023-03-03', 0, NULL, 0, ''),
(50, 'Amy', 'Mulvihill', 'amybeth', 'amy@outlook.com', '$2y$10$b..ci/3g/6UyYtAW6T45eekqsiut8YxBZlluaSKZNyDykzOP5IotO', '2023-03-03', 0, NULL, 0, ''),
(51, 'David', 'Fearon', 'david101', 'david@gmail.com', '$2y$10$EFOJfca6qDeo3BPIJ30uXuLKpF9XHcCpis.IHasoDZGIJ9n8dlYk.', '2023-03-06', 0, '2023-04-08', 0, ''),
(54, 'Pat', 'Toms', 'patty6', 'pat@gmail.com', '$2y$10$/2JXQ7HvKqIiBQrtXcgMW.QJn.CIpeXIkYtez01L2lYJ6DkSHI9mi', '2023-03-09', 1, '2023-04-09', 1, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminlogin`
--
ALTER TABLE `adminlogin`
  ADD PRIMARY KEY (`adminId`);

--
-- Indexes for table `block`
--
ALTER TABLE `block`
  ADD PRIMARY KEY (`blockRequestId`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`commentId`);

--
-- Indexes for table `friends`
--
ALTER TABLE `friends`
  ADD PRIMARY KEY (`friendRelationId`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`likeId`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`messageId`);

--
-- Indexes for table `passport`
--
ALTER TABLE `passport`
  ADD PRIMARY KEY (`uploadId`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`postId`),
  ADD KEY `usersId` (`usersId`),
  ADD KEY `date` (`date`);
ALTER TABLE `posts` ADD FULLTEXT KEY `post` (`post`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`reportId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`usersId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminlogin`
--
ALTER TABLE `adminlogin`
  MODIFY `adminId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `block`
--
ALTER TABLE `block`
  MODIFY `blockRequestId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `commentId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `friends`
--
ALTER TABLE `friends`
  MODIFY `friendRelationId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `likeId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `messageId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `passport`
--
ALTER TABLE `passport`
  MODIFY `uploadId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `postId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `reportId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `usersId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

DELIMITER $$
--
-- Events
--
CREATE DEFINER=`root`@`localhost` EVENT `reset_suspended_users` ON SCHEDULE EVERY 1 DAY STARTS '2023-03-10 00:00:00' ENDS '2023-06-30 23:59:59' ON COMPLETION PRESERVE ENABLE COMMENT 'Reset the "suspended" column to 0 for users whose suspension has' DO UPDATE users SET suspended = 0 WHERE suspended = 1 AND suspended_until <= NOW()$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
