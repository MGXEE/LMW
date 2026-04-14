-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 20, 2025 at 01:45 PM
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
-- Database: `LMW`
--
CREATE DATABASE IF NOT EXISTS `LMW` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `LMW`;

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `ISBN` varchar(13) NOT NULL,
  `des` text NOT NULL,
  `type` varchar(255) NOT NULL,
  `author_first_name` varchar(255) NOT NULL,
  `author_last_name` varchar(255) NOT NULL,
  `publisher_name` varchar(255) NOT NULL,
  `publisher_address` varchar(255) NOT NULL,
  `publish_date` date NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `ISBN`, `des`, `type`, `author_first_name`, `author_last_name`, `publisher_name`, `publisher_address`, `publish_date`, `img`) VALUES
(1, 'The Pragmatic Programmer', '9780135957059', 'A modern classic in software engineering, offering practical advice for programmers of all experience levels.', 'Book', 'Andrew', 'Hunt', 'Addison-Wesley', '75 Arlington St, Boston, MA', '1999-10-20', 'https://images.thalia.media/-/BF2000-2000/0db9ca2ad6784825a563627177be5005/pragmatic-programmer-the-your-journey-to-mastery-20th-anniversary-edition-gebundene-ausgabe-david-thomas-englisch.jpeg'),
(2, 'Atomic Habits', '9780735211292', 'An easy & proven way to build good habits and break bad ones.', 'Book', 'James', 'Clear', 'Penguin Random House', '1745 Broadway, New York, NY', '2018-10-16', 'https://images.thalia.media/-/BF2000-2000/e515a8a64a84494381a354afa7b2c4c1/atomic-habits-epub-james-clear.jpeg'),
(3, 'To Kill a Mockingbird', '9780061120084', 'A powerful story of racial injustice and childhood in the Deep South.', 'Book', 'Harper', 'Lee', 'HarperCollins', '195 Broadway, New York, NY', '1960-07-11', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4f/To_Kill_a_Mockingbird_%28first_edition_cover%29.jpg/1200px-To_Kill_a_Mockingbird_%28first_edition_cover%29.jpg'),
(4, 'The Silent Archive', '9781234567890', 'A gripping mystery novel that explores forgotten secrets in an abandoned library.', 'Book', 'Lena', 'Hargrove', 'ShadowPress Publishing', '45 Elm Street, Boston, MA', '2023-10-15', 'https://alastore.ala.org/sites/default/files/styles/product_teaser_mobile/public/book_covers/tiles/Bastian_300.jpg?itok=ajUMLSXZ'),
(5, '1984', '9780451524935', 'A dystopian novel that delves into the dangers of totalitarianism and extreme political ideology in a futuristic society.', 'Book', 'George', 'Orwell', 'Penguin Random House', '1745 Broadway, New York, NY 10019', '1949-06-08', 'https://images.thalia.media/-/BF750-750/48da3823556744f5bd06b5ea446074a9/nineteen-eighty-four-1984-taschenbuch-george-orwell-englisch.jpeg'),
(6, 'The Silent Patient', '9781250301697', 'A psychological thriller about a woman who shoots her husband and then refuses to speak.', 'Book', 'Alex', 'Michaelides', 'Penguin Random House', '1745 Broadway, New York, NY 10019', '2019-02-05', 'https://images.thalia.media/-/BF2000-2000/603c1e96142c4a7998a916ba903cbfae/the-silent-patient-taschenbuch-alex-michaelides-englisch.jpeg'),
(7, 'Where the Crawdads Sing', '9780735219090', 'A mystery and a coming-of-age novel set in the marshes of North Carolina.', 'Book', 'Delia', 'Owens', 'Penguin Random House', '1745 Broadway, New York, NY 10019', '2018-08-14', 'https://upload.wikimedia.org/wikipedia/en/thumb/2/23/Where_the_Crawdads_Sing_%28film%29.jpg/250px-Where_the_Crawdads_Sing_%28film%29.jpg'),
(8, 'Educated', '9780399590504', 'A memoir of a woman who grows up in a survivalist family and escapes to get an education.', 'Book', 'Tara', 'Westover', 'Penguin Random House', '1745 Broadway, New York, NY 10019', '2018-02-20', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTFDJ9jAuZmTwvKivkstidDLvEMxc6YOoadLA&s'),
(9, 'The Night Circus', '9780307744432', 'A magical novel about a mysterious circus that appears without warning.', 'Book', 'Erin', 'Morgenstern', 'Penguin Random House', '1745 Broadway, New York, NY 10019', '2011-09-13', 'https://upload.wikimedia.org/wikipedia/en/c/c5/TheNightCircus.jpg'),
(10, 'The Goldfinch', '9780316055437', 'A boy survives an explosion at a museum and steals a priceless painting.', 'Book', 'Donna', 'Tartt', 'Penguin Random House', '1745 Broadway, New York, NY 10019', '2013-10-22', 'https://images.thalia.media/-/BF750-750/b2caf77b8bcf4efc83501d6739d5f78d/the-goldfinch-taschenbuch-donna-tartt-englisch.jpeg'),
(11, 'Big Little Lies', '9780399587191', 'A darkly comedic story about a group of parents at a school, with secrets unraveling.', 'Book', 'Liane', 'Moriarty', 'Penguin Random House', '1745 Broadway, New York, NY 10019', '2014-07-29', 'https://m.media-amazon.com/images/I/81N+sjNpGML.jpg'),
(12, 'The Catcher in the Rye', '9780316769488', 'A classic novel about teenage rebellion and alienation.', 'Book', 'J.D.', 'Salinger', 'Little, Brown and Company', 'Hachette Book Group, 237 Park Avenue, New York, NY 10017', '1951-07-16', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxmaay9kLmr69JLsXnSzLtEIdw6v0pNMQARg&s'),
(13, 'The Hobbit', '9780618968633', 'A fantasy novel about the adventures of Bilbo Baggins in Middle-earth.', 'Book', 'J.R.R.', 'Tolkien', 'Houghton Mifflin Harcourt', '222 Berkeley Street, Boston, MA 02116', '1937-09-21', 'https://m.media-amazon.com/images/I/71jD4jMityL._UF1000,1000_QL80_.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
