-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2024 at 08:56 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `librarysystems`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`) VALUES
(1, 'Admin Vincent', 'vincentpangilinan@gmail.com', '$2y$10$VNPqRLBXjblUtG2nzBpWve2VU9cdYVECLAeJkWX5M5zIx78rtUz4a'),
(2, 'Admin Marjorie', 'majo_shgn@gmail.com', '$2y$10$31/AOpq2LTHQ3j7aRSVPBuFI.rdr5yzS5.v1eTV4iY4x5PyDMF/Qq');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` text NOT NULL,
  `isbn` varchar(255) NOT NULL,
  `published_year` int(255) NOT NULL,
  `genre` varchar(200) NOT NULL,
  `availability` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `isbn`, `published_year`, `genre`, `availability`) VALUES
(1, 'The Five Love Languages: How to Express Heartfelt Commitment to Your Mat', 'Gary Chapman', ' 978-0-06-083983-3', 1992, 'Non- Fictional/Personal Development', 'Available'),
(2, 'Atomic Habits', 'James Clear', ' 978-0-123456-78-9', 2018, 'Non- Fictional/Personal Development', 'Available'),
(3, 'Getting Things Done', 'David Allen', ' 978-0-385-35085-1', 2001, 'Non- Fictional/Personal Development', 'Available'),
(4, 'Eat That Frog!: 21 Great Ways to Stop Procrastinating and Get More Done in Less Time', 'Brian Tracy', ' 978-0-451-19721-7', 2001, 'Non- Fictional/Personal Development\r\n', 'Available'),
(5, 'Emotional Intelligence: Why It Can Matter More Than IQ', 'Daniel Goleman', ' 978-0-553-38371-3', 1995, 'Non- Fictional/Personal Development\r\n', 'Available'),
(6, 'Eat That Frog!', 'Brian Tracy', ' 978-0-670-03292-3', 2001, 'Non- Fictional/Personal Development', 'Available\r\n'),
(7, 'Unlimited Power', 'Tony Robins', ' 978-0684845777', 1986, 'Non Fiction/Personal Development', 'Available'),
(8, 'The 5 Love Languages', 'Gary Chapman', ' 978-0802412706', 1992, 'Non- Fictional/Personal Development', 'Available'),
(9, 'Thinking, Fast and Slow', ' Daniel Kahneman', ' 978-1-234567-89-0', 2011, 'Non- Fictional/Personal Development\r\n', 'Available'),
(10, 'Mindset: The New Psychology of Success', 'Carol S. Dweck', ' 978-1-4391-4883-0', 2006, 'Non- Fictional/Personal Development\r\n', 'Available'),
(11, 'Lean In: Women, Work, and the Will to Lead', 'Sheryl Sandberg', ' 978-1-5011-0495-9', 2013, 'Non- Fictional/Personal Development', 'Available'),
(12, '10% Happier: How I Tamed the Voice in My Head, Reduced Stress Without Losing My Edge, and Found Self-Help That Actually Works – A True Story', 'Dan Harris', ' 978-1-58542-937-1', 2014, 'Non- Fictional/Personal Development', ' Available'),
(13, 'The Step-by-Step Guide for Building a Great Company', 'Steve Blank, Bob Dorf', ' 978-1-59184-791-7', 2012, 'Non- Fictional/Personal Development', ' Available'),
(14, 'Deep Work', 'Cal Newport', ' 978-1455586691', 2016, 'Non- Fictional/Personal Development', 'Available'),
(15, 'The Art Of Happiness', 'Dalai Lama XIV and Howard C. Cutler', ' 978-1573221115', 1998, 'Non- Fictional/Personal Development', 'Available'),
(16, 'The Power of Now', 'Eckhart Tolle', ' 978-1577311522', 1997, 'Non- Fictional/Personal Development', 'Available'),
(17, 'The Richest Man in Babylon', 'George S.Clason', ' 978-1612930290', 1926, 'Non- Fictional/Personal Development', 'Available'),
(18, 'The Code Of Extraordinary Mind', 'Vishen Lakhiani', ' 978-1623367084', 2016, 'Non Fiction/Personal Development', 'Available'),
(19, 'The Four Agreements', 'Don Miguel Ruiz', ' 978-1878424310', 1997, 'Non- Fictional/Personal Development', 'Available'),
(20, 'The 7 Habits of Highly Effective People', 'Stephen R. Convey', ' 978-1982137274', 1989, 'Non-Fiction/Personal Development', 'Available'),
(21, 'The Power of Now', 'Eckhart Tolle', ' 978-9-876543-21-0', 1997, 'Non- Fictional/Personal Development\r\n', 'Available'),
(22, 'The 10x Rule', 'Grant Cardone', '0470627600', 2011, 'Non- Fictional/Personal Development', 'Available'),
(23, 'A Handbook for Visionaries, Game Changers, and Challengers', 'Alexander Osterwalder, Yves Pigneur', '978-0-00-751864-4', 2010, 'Non- Fictional/Personal Development', 'Available'),
(24, 'The 7 Habits of Highly Effective People: Powerful Lessons in Personal Change', 'Stephen R. Covey', '978-0-06-089798-8', 1989, 'Non- Fictional/Personal Development\r\n', 'Available'),
(25, 'Thinking, Fast and Slow', ' Daniel Kahneman', '978-0-06-231500-7', 2011, 'Non- Fictional/Personal Development', 'Available'),
(26, 'The Untethered Soul', 'Michael A. Singer', '978-0-06-257159-5', 2007, 'Non- Fictional/Personal Development', 'Available'),
(27, 'Rich Dad Poor Dad: What the Rich Teach Their Kids About Money That the Poor and Middle Class Do Not', 'Robert T. Kiyosaki', '978-0-06-269680-2', 1997, 'Non- Fictional/Personal Development', 'Available'),
(28, 'The Total Money Makeover', 'Dave Ramsey', '978-0-06-291157-7', 2003, 'Non- Fictional/Personal Development', 'Available'),
(29, 'How to Talk So Kids Will Listen & Listen So Kids Will Talk', 'Adele Faber, Elaine Mazlish', '978-0-307-27836-9', 1980, 'Non- Fictional/Personal Development', 'Available'),
(30, 'Mindset: The New Psychology of Success', 'Carol S. Dweck', '978-0-307-35132-6', 2006, 'Non- Fictional/Personal Development\r\n', 'Available'),
(31, 'The Confidence Code: The Science and Art of Self-Assurance—What Women Should Know', 'Katty Kay, Claire Shipman', '978-0-307-35313-9', 2014, 'Non- Fictional/Personal Development', ' Available'),
(32, 'The Lean Startup', 'Eric Ries', '978-0-307-59181-7', 2011, 'Non- Fictional/Personal Development', 'Available'),
(33, 'Zero to One: Notes on Startups, or How to Build the Future', 'Peter Thiel, Blake Masters', '978-0-307-71924-2', 2014, 'Non- Fictional/Personal Development', 'Available'),
(34, 'Lean In: Women, Work, and the Will to Lead', 'Sheryl Sandberg', '978-0-446-61728-7', 2013, 'Non- Fictional/Personal Development', 'Available'),
(35, 'Eat That Frog!: 21 Great Ways to Stop Procrastinating and Get More Done in Less Time', 'Brian Tracy', '978-0-451-19721-7', 2001, 'Non- Fictional/Personal Development', 'Available'),
(36, 'The Four Agreements: A Practical Guide to Personal Freedom', 'Don Miguel Ruiz', '978-0-451-21487-1', 1997, 'Non- Fictional/Personal Development', 'Available'),
(37, 'Getting Things Done: The Art of Stress-Free Productivity', 'David Allen', '978-0-670-02588-1', 2001, 'Non- Fictional/Personal Development\r\n', 'Available'),
(38, 'Crucial Conversations: Tools for Talking When Stakes Are High', 'Kerry Patterson, Joseph Grenny, Ron McMillan, Al Switzler', '978-0-7356-4334-5', 2002, 'Non- Fictional/Personal Development\r\n', 'Available'),
(39, 'Authentic Happiness', 'Martin Seligman', '978-0-7432-2297-6', 2002, 'Non- Fictional/Personal Development', 'Available'),
(40, 'The Time-Tested, Battle-Hardened Guide for Anyone Starting Anything', 'Guy Kawasaki', '978-0-8041-3956-2', 2015, 'Non- Fictional/Personal Development', 'Available'),
(41, 'The 7 Habits of Highly Effective People', 'Stephen R. Covey', '978-0-987654-32-1', 1989, 'Non- Fictional/Personal Development\r\n', 'Available'),
(42, 'The Success Principle', 'Jack Canfield', '978-0062364289', 2005, 'Non Fiction/Personal Development', 'Available'),
(43, 'The Alchemist', 'Paolo Coelho', '978-0062389641', 1988, 'Non- Fictional/Personal Development', 'Available'),
(44, 'The Subtle Art of Not Giving a Fuck', 'Mark Manson', '978-0062457738', 2016, 'Non- Fictional/Personal Development', 'Available'),
(45, 'Quiet', 'Susan Cain', '978-0307352149', 2012, 'Non- Fictional/Personal Development', 'Available'),
(46, 'The Lean Startup', 'Eric Ries ', '978-0307887894', 2011, 'Non- Fictional/Personal Development', 'Available'),
(47, 'Boundaries', 'Henry Cloud and John Townsend', '978-0310247456', 1992, 'Non- Fictional/Personal Development', 'Available'),
(48, 'The Purpose Driven Life', 'Rick Warren ', '978-0310337508', 2002, 'Non Fiction/Personal Development', 'Available'),
(49, 'Outliers', 'Malcolm Gladwell', '978-0316017923', 2008, 'Non- Fictional/Personal Development', 'Available'),
(50, 'Blink', 'Malcolm Gladwell', '978-0316172325', 2005, 'Non- Fictional/Personal Development', 'Available'),
(51, 'Feel The Fear.....And Do it Anyway', 'Susan Jeffers', '978-0345487421', 1987, 'Non Fiction/Personal Development', 'Available'),
(52, 'Emotional Intelligence', 'Daniel Goleman', '978-0553804911', 1995, 'Non- Fictional/Personal Development', 'Available'),
(53, 'Mastery', 'Robert Greene', '978-0670024964', 2012, 'Non- Fictional/Personal Development', 'Available'),
(54, 'The 48 Laws of Power', 'Robert Greene', '978-0670881468', 1998, 'Non- Fictional/Personal Development', 'Available'),
(55, 'Awaken The Giant Within', 'Tony Robins', '978-0671791544', 1991, 'Non- Fictional/Personal Development', 'Available'),
(56, 'Atomic Habits', 'James Clear', '978-0735211292', 2018, 'Non-Fiction/Personal Development', 'Available'),
(57, 'The Daily Stoic', 'Ryan Holiday', '978-0735211735', 2016, 'Non- Fictional/Personal Development', 'Available'),
(58, 'The Total Money Makeover', 'Dave Ramsey ', '978-0785289104', 2003, 'Non Fiction/Personal Development', 'Available'),
(59, 'Essentialism', 'Greg McKeown', '978-0804137386', 2014, 'Non- Fictional/Personal Development', 'Available '),
(60, 'The Man\'s Search For Meaning', 'Viktor Frankl', '978-0807014295', 1946, 'Non- Fictional/Personal Development', 'Available'),
(61, 'The Psychology of Money', 'Morgan Housel', '978-0857197689', 2020, 'Non- Fictional/Personal Development', 'Available'),
(62, 'Mindset: The New Psychology of Success', 'Carol S. Dweck', '978-1-098765-43-2', 2006, 'Non- Fictional/Personal Development\r\n', 'Available'),
(63, 'How to Win Friends and Influence People', 'Dale Carnegie', '978-1-101-15436-1', 1936, 'Non- Fictional/Personal Development\r\n', 'Available'),
(64, 'Thinking, Fast and Slow', 'Daniel Kahneman', '978-1-4391-5079-6', 2011, 'Non- Fictional/Personal Development', 'Available'),
(65, 'Outliers: The Story of Success', 'Malcolm Gladwell', '978-1-4391-6257-7', 2008, 'Non- Fictional/Personal Development\r\n', 'Available'),
(66, 'Leaders Eat Last: Why Some Teams Pull Together and Others Don\'t', 'Simon Sinek', '978-1-4516-6372-6', 2014, 'Non- Fictional/Personal Development\r\n', 'Available'),
(67, 'Girl, Wash Your Face: Stop Believing the Lies About Who You Are So You Can Become Who You Were Meant to Be', 'Rachel Hollis', '978-1-5011-7151-1', 2018, 'Non- Fictional/Personal Development', ' Available'),
(68, 'Atomic Habits: An Easy & Proven Way to Build Good Habits & Break Bad Ones', 'James Clear\r\n', '978-1-5107-3440-4', 2018, 'Non- Fictional/Personal Development\r\n', 'Available'),
(69, 'Reinvent the Way You Make a Living, Do What You Love, and Create a New Future', 'Chris Guillebeau', '978-1-59184-379-7', 2012, 'Non- Fictional/Personal Development', ' Available'),
(70, 'The E-Myth Revisited: Why Most Small Businesses Don\'t Work and What to Do About It', 'Michael E. Gerber', '978-1-59184-553-1', 1995, 'Non- Fictional/Personal Development', 'Available'),
(71, 'Wherever You Go, There You Are: Mindfulness Meditation in Everyday Life', 'Jon Kabat-Zinn', '978-1-59448-701-2', 1994, 'Non- Fictional/Personal Development\r\n', 'Available'),
(72, 'The 12 Week Year: Get More Done in 12 Weeks than Others Do in 12 Months', ' Brian P. Moran, Michael Lennington', '978-1-62634-295-5', 2013, 'Non- Fictional/Personal Development', 'Available'),
(73, 'Live Your Startup Dream Without Quitting Your Day Job', 'Patrick J. McGinnis', '978-1-63286-882-7', 2016, 'Non- Fictional/Personal Development', 'Available'),
(74, 'Big Magic: Creative Living Beyond Fear', 'Elizabeth Gilbert', '978-1-63388-581-6', 2015, 'Non- Fictional/Personal Development', ' Available'),
(75, 'Mindset', 'Carol S. Dweck', '978-1400062751', 2006, 'Non- Fictional/Personal Development', 'Availble'),
(76, 'The Power Of Habit', 'Charles Duhig ', '978-1400069286', 2012, 'Non- Fictional/Personal Development', 'Available'),
(77, 'How to Win Friends and Influence People', 'Dale Carnigie', '978-1439167342', 1936, 'Non-Fiction/Personal Development', 'Available'),
(78, 'Grit', 'Angela Duckworth', '978-1501111105', 2016, 'Non- Fictional/Personal Development', 'Available'),
(79, 'Option B', 'Sheryl Sandberg and Adam Grant', '978-1524732684', 2017, 'Non- Fictional/Personal Development', 'Available'),
(80, 'Think And Grow Rich', 'Napoleon Hill', '978-1585424337', 1937, 'Non- Fictional/Personal Development', 'Available'),
(81, 'Start With Why?', 'Simon Sinek', '978-1591842804', 2009, 'Non- Fictional/Personal Development', 'Available'),
(82, 'Leader Eat Last', 'Simon Sinek', '978-1591845324', 2014, 'Non- Fictional/Personal Development', 'Available'),
(83, 'Ego Is The Enemy', 'Ryan Holiday ', '978-1591847816', 2016, 'Non- Fictional/Personal Development', 'Available'),
(84, 'Daring Greatly', 'Brene Brown', '978-1592407330', 2012, 'Non- Fictional/Personal Development', 'Available'),
(85, 'The Gift Imperfection', 'Brene Brown', '978-1592858491', 2010, 'Non- Fictional/Personal Development', 'Available'),
(86, 'Big Magic', 'Elizabeth Gilbert', '978-1594634710', 2015, 'Non- Fictional/Personal Development', 'Available'),
(87, 'The Power Of Vulnerability', 'Brene Brown', '978-1604078589', 2012, 'Non Fiction/Personal Development', 'Available'),
(88, 'As a Man Thinketh', 'James Allen', '978-1605120091', 1903, 'Non Fiction/Personal Development', 'Available'),
(89, 'Rich Dad Poor Dad', 'Robert Kiyosaki', '978-1612680194', 1997, 'Non- Fictional/Personal Development', 'Available'),
(90, 'The Spiritual Laws of Success', 'Deepak Chopra', '978-1878424112', 1994, 'Non- Fictional/Personal Development', 'Available'),
(91, 'The ONE Thing', 'Gary Keller and Jay Papasan', '978-1885167774', 2013, 'Non Fiction/Personal Development', 'Available'),
(92, 'The Miracle Morning', 'Hal Elrod', '978-1942589028', 2012, 'Non- Fictional/Personal Development', 'Available'),
(93, 'The Mountain Is You', 'Brianna Wiest', '978-1950968274', 2019, 'Non- Fictional/Personal Development', 'Available'),
(94, 'Daring Greatly', 'Brené Brown', '978-2-109876-54-3', 2012, 'Non- Fictional/Personal Development\r\n', 'Available'),
(95, 'Girl, Wash Your Face', 'Rachel Hollis', '978-3-210987-65-4', 2018, 'Non- Fictional/Personal Development\r\n', 'Available'),
(96, 'The Subtle Art of Not Giving a Fuck', 'Mark Manson', '978-4-321098-76-5', 2016, 'Non- Fictional/Personal Development', 'Available'),
(97, 'Becoming', 'Michelle Obama', '978-5-432109-87-6', 2018, 'Non- Fictional/Personal Development\r\n', 'Available'),
(98, 'You Are a Badass', 'Jen Sincero', '978-6-789012-34-5', 2013, 'Non- Fictional/Personal Development\r\n', 'Available'),
(99, 'Mindset Of Success', 'Riley Stevens', 'N/A', 2017, 'Non Fiction/Personal Development', 'Available'),
(100, 'The Power of Now: A Guide to Spiritual Enlightenment', 'Eckhart Tolle', '978-1-84614-258-0', 1997, 'Non- Fictional/Personal Development', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `borrow_date` date NOT NULL,
  `return_due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `title`, `username`, `borrow_date`, `return_due_date`, `return_date`, `email`) VALUES
(1, 'RichDad PoorDad', 'kimjojo', '2024-04-26', '2024-05-03', '2024-04-26', 'jo_shgn12345@gmail.com'),
(2, '48 Laws of Power', 'Angela', '2024-05-01', '2024-05-08', '2024-05-07', 'Angela@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `Fullname` text NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `age` int(255) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `Contact` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `Fullname`, `username`, `email`, `password`, `age`, `Address`, `Contact`) VALUES
(1, 'Marjorie Sahagun', 'kimjojo', 'jo_shgn12345@gmail.com', '12345', 23, 'Carmona', 1234567899),
(2, 'Angela Pangilinan', 'Gela', 'Angela@gmail.com', '12345', 16, 'Southville 5 Brgy.Timbao,Binan,Laguna', 931698752);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
