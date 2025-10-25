-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 25, 2025 at 03:31 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `biznews_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(4, 'Business'),
(2, 'Entertainment'),
(1, 'Politics'),
(3, 'Sports');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'published',
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `category_id`, `image`, `author_id`, `created_at`, `status`, `category`) VALUES
(30, 'Vice President Kashim Shettima says Nigeria is bigger than any trade union.', 'Shettima stated this in Abuja on Monday at the Nigerian Economic Summit (NES31), themed: “The Reform Imperative: Building a Prosperous and Inclusive Nigeria by 2030”.', 1, '1759759640_Shettima.jpg', 1, '2025-10-06 14:07:20', 'published', ''),
(31, 'Alleged forgery: UNN never issued me degree certificate – Minister', 'The Minister of Innovation, Science and Technology, Uche Nnaji, has admitted that the University of Nigeria, Nsukka (UNN), never issued him a degree certificate.\r\n\r\nThis statement is in line with the report of a two-year investigation by PREMIUM TIMES which revealed that the UNN did not issue him the credentials he submitted to President Bola Ahmed Tinubu and the Senate during his ministerial confirmation.', 1, '1759759717_Uche-Geoffrey-Nnaji.jpg', 1, '2025-10-06 14:08:37', 'published', ''),
(32, '5 children drown as canoe capsizes in Benue community', 'Five children have reportedly drowned after a canoe carrying them and their father capsized while they were returning home from the farm in Obagaji community, Agatu Local Government Area of Benue State.\r\n\r\nThe incident happened on Sunday evening, while a farmer, whose name was given simply as Ameh, had gone to his farm with his six children to harvest crops.', 1, '1759759800_canoe-mishap.png', 1, '2025-10-06 14:10:00', 'published', ''),
(33, 'NNPC links cooking-gas price hike to PENGASSAN strike', 'The Group Chief Executive of the Nigerian National Petroleum Company Limited, Mr Bayo Ojulari, has blamed the recent rise in cooking-gas prices on a temporary disruption to loading and distribution during the strike by the Petroleum and Natural Gas Senior Staff Association of Nigeria.\r\n\r\nOjulari said this while speaking to State House correspondents on Sunday, after a meeting with President Bola Tinubu.\r\n\r\nAccording to the NNPC boss, the industrial action halted operations for several days and produced an “artificial” spike in prices.\r\n\r\nHe said, “The increase you saw was relatively artificial because for the period of the strike, movements and loading were delayed by about two, three days,” he said. “And because of that, you see that impact. As things return back to normal, it takes some time for distribution to be fully restored.”', 4, '1759760278_Cooking-Gas-Depot.png', 1, '2025-10-06 14:17:58', 'published', ''),
(34, 'Dangote begins $2.5bn fertiliser plant construction in Ethiopia', 'The President/Chief Executive of the Dangote Group, Aliko Dangote, has led the groundbreaking of a $2.5bn fertiliser plant in Gode, Ethiopia.\r\n\r\nA statement by the Dangote Group on Sunday said the project, a partnership between the Dangote Group and Ethiopian Investment Holdings, with a production capacity of three million metric tonnes of urea annually, is expected to become one of the world’s largest fertiliser complexes.\r\n\r\nLocated in Ethiopia’s South-East region, it is expected to leverage the country’s abundant natural gas resources from the Hilal and Calub reserves to boost agricultural productivity, create jobs, and enhance food security across the Horn of Africa.\r\n\r\nSpeaking at the ceremony, Prime Minister Abiy Ahmed was said to have described the fertiliser project as more than just industrial progress, stressing that it symbolises shared responsibility, cooperation, and peace.', 4, '1759760353_C2Dk9kpTURBXy9jNWY3NDJjNjJkZmVjYmM4ODA3YWJlMTJkYzMwMzQ5Mi5qcGeSlQMAAM0HgM0EOJMFzQMWzQGu3gACoTAGoTEA.jpg', 1, '2025-10-06 14:19:13', 'published', ''),
(35, 'Nigeria’s trade with African countries surges by N610bn', 'Nigeria’s trade with other African countries grew by N610bn in the first half of 2025, with fresh figures from the National Bureau of Statistics showing that total trade rose to N4.82tn compared with N4.21tn recorded in the same period of 2024.\r\n\r\nThe latest numbers highlight both the resilience of regional trade and the distortions created by the weakening naira.\r\n\r\nThe quarterly trend revealed contrasting movements. In the first quarter of 2025, trade fell slightly to N1.86tn from N2.24tn in Q1 2024.\r\n\r\nHowever, the second quarter delivered a sharp rebound, with trade climbing to N2.97tn against N1.98tn in Q2 2024.', 4, '1759760425_National-Bureau-of-Statistics.jpg', 1, '2025-10-06 14:20:25', 'published', ''),
(36, 'Man City’s Rodri out of Spain squad after injury', 'Spain confirmed Monday that Manchester City midfielder Rodri Hernandez will not be joining them for their upcoming World Cup qualifiers, after suffering a hamstring injury.\r\n\r\nRodri is “out of the squad because of injury” said the Spanish national team in a statement, ahead of games against Georgia and Bulgaria on October 11 and October 14, respectively.\r\n\r\nThe 29-year-old was taken off in the 21st minute of City’s Premier League win over Brentford on Sunday, confirming after the game he had felt discomfort in his hamstring.\r\n\r\nRodri was a key part of Spain’s Euro 2024 triumph but suffered a serious knee injury in September of that year, missing the majority of last season as he recovered.', 3, '1759760817_Rodrigo-Hernandez.png', 1, '2025-10-06 14:26:57', 'published', ''),
(37, 'FIFA U-20 World Cup: Nigeria draw Colombia 1-1, advances to knockout round', 'Nigeria’s Flying Eagles have advanced to the Round of 16 at the ongoing 24th FIFA U-20 World Cup in Chile, following a hard-fought 1-1 draw against Colombia in the early hours of Monday.\r\n\r\nAt the Estadio Fiscal de Talca, the seven-time African champions delivered a spirited performance, with goalkeeper Ebenezer Harcourt making crucial saves in the 23rd and 26th minutes to keep the scores level during a tense opening period.\r\n\r\nDespite Colombia’s early pressure, the Nigerians were the more enterprising side, with Tahir Maigana, Kparobo Arierhi, and Suleman Sani constantly troubling the South American defence and striking the upright on several occasions.\r\n\r\nColombia broke the deadlock in the 51st minute through Kener Gonzalez, who converted from Neyser Villareal’s assist', 3, '1759760907_flying-eagles-nigeria-.webp', 1, '2025-10-06 14:28:27', 'published', ''),
(38, 'Hull boss wants Chelle to give Ajayi playing time', 'Hull City head coach Sergej Jakirović has expressed hope that Super Eagles defender Semi Ajayi will gain valuable match fitness during the international window as Nigeria look to reignite their 2026 World Cup qualification campaign, PUNCH Sports Extra reports.\r\n\r\nAjayi is expected to join the Super Eagles camp today ahead of their crucial qualifiers against Lesotho and Benin Republic. The 31-year-old centre-back recently returned to action after being sidelined for over a month with a hamstring injury.\r\n\r\nThe Hull City defender was an unused substitute in last week’s 2-2 draw with Preston North End but made his comeback in Saturday’s 1-0 Championship win over Sheffield United. Introduced late in the game to help protect a narrow lead, Ajayi’s lack of match sharpness showed when he conceded a penalty just three minutes after coming on, fouling Danny Ings inside the box. Fortunately for Hull, goalkeeper Ivor Pandur denied Harrison Burrows from the spot to preserve the victory.', 3, '1759761365_semi-ajayi.jpg', 1, '2025-10-06 14:36:05', 'published', ''),
(39, 'Ayra Starr and Tems join the BOF 500 list, proving Nigerian women in Afrobeats are now global fashion power players with record-breaking influence.', 'Ayra Starr and Tems have long been fashion players, but their inclusion in the BOF 500 makes it official. The Business of Fashion’s annual list is a global index of the people shaping the $2.5 trillion fashion and beauty industries. For Nigeria, a country where music and film often dominate the global stage, this recognition highlights how women in music are now attaching themselves as style leaders, too.\r\n\r\n\r\nWhat the BOF 500 Is\r\nThe BOF 500 is considered one of fashion’s most influential lists. Compiled annually by The Business of Fashion, it brings together leaders across design, business, beauty, media and culture—all the people moving fashion forward.\r\n\r\nFounded in London and now serving members in more than 125 countries, BOF is renowned for its agenda-setting journalism and insider intelligence. To be included in its 500 is to be counted among the most influential players in the global fashion industry, encompassing designers, editors, musicians, and models.', 2, '1759761871_eaf991e7-9a2d-43ac-b366-88f8d494fcd0.webp', 1, '2025-10-06 14:44:31', 'published', ''),
(40, '10 Songs on Odumodublvck’s ‘Industry Machine’ You Need to Hear Now', 'Odumodublvck\'s new album \'The Industry Machine\' is perhaps the most hyped and anticipated in the past 24 months.\r\n\r\nHis status as Nigerian hip hop\'s leading protagonist means that Odumodublvck doubled down on the chest thumping that rocketed him to the top.\r\n\r\n\r\nAhead of the album, he released a 19-track build-up project he called \'The Machine Is Coming\'. He got into a major beef with rapper Blaqbonez and veteran A-Q. He registered himself on the consciousness of listeners with his acclaimed campus tour, logged multiple guest verses, released a viral freestyle, and released three singles.\r\n\r\nSuch is the hype that surrounded the anticipated album released on October 9, 2025. The 22-track project was released on a Monday as opposed to a Friday, which is largely the norm, because as he has tirelessly reiterated via his social media posts, The Machine doesn\'t play by the rules.\r\n\r\nFinally out, Odumodublvck\'s \'Industry Machine\' is a declaration of his status as the disruptor who stepped into the Nigerian mainstream with aplomb and a determination to win at all costs. Not just for himself, but for his crew - The Antiworld Gangstars, his city, Abuja, and hip hop, whose flag he flies at the summit of Nigerian mainstream.', 2, '1759761944_ca654b56-42ed-4d0c-bd70-e9cd3198b1c0.webp', 1, '2025-10-06 14:45:44', 'published', ''),
(41, '‘Ijoba 606’: 6 ways Imisi rose above classism to win BBNaija Season 10', 'Imisi\'s road to victory in BBNaija Season 10 was fueled by her background and connection with the audience, rather than pity votes.\r\n\r\n\r\nOpeyemi Imisi Ayanwale, the 23-year-old fashion designer from Oyo State, claimed the Big Brother Naija Season 10 crown with a decisive 42.8% of the vote. \r\n\r\nHer victory was less a reality TV win and more a powerful cultural coup, an emphatic triumph of the underdog over the invisible wall of classism.\r\n\r\nIn this article, we break down the six factors that fuelled her triumph as Big Brother Naija Season 10 winner', 2, '1759762024_b63341ab-d395-4106-b6b5-6be7ddd180e6.webp', 1, '2025-10-06 14:47:04', 'published', ''),
(42, 'NCAA urges youths to explore careers in aviation beyond cabin crew', 'The Nigeria Civil Aviation Authority has urged young Nigerians to explore broader career opportunities in the aviation sector beyond the popular choice of becoming cabin crew members.\r\n\r\nThe NCAA, through a post on X on Monday by its spokesman, Michael Achimugu, said this while speaking on the growing interest among Nigerian youths in cabin crew training with a vision of being a flight attendant.\r\n\r\nThe cabin crew encompasses all flight attendants, while the air hostess specifically refers to female attendants. Both genders are vital to the smooth operation of flights, safety and comfort of passengers.\r\n\r\nAchimugu acknowledged the appeal and glamour associated with the role, adding that, “It’s a beautiful line of work. You wear smart uniforms, travel the world, and interact with people from all walks of life. It builds patience and character.”', 1, '1759771289_Michael-Achimugu.jpg', 1, '2025-10-06 17:21:29', 'published', ''),
(43, 'Tems Is Empowering the Next Generation of African Women in Music', 'When Tems walked onto the stage at New York’s MetLife Stadium for the FIFA Club World Cup halftime show, millions were watching, but she wasn’t performing for fame. \r\n\r\n\r\nFor the 30-year-old Nigerian singer-songwriter, it was about representation. “It was an honour to just be there,” she told CNN\'s CNN’s Larry Madowo and Lamide Akintobi.\r\n\r\nTems’ sound, a fusion of soulful vulnerability and quiet rebellion, reflects her journey through an industry that often doubted her. “It was really hard to get people to take me seriously — not just as a producer, but as a singer,” she recalls.\r\n\r\n “I didn’t feel safe, and I didn’t feel seen, and I didn’t feel supported for a very long time.”\r\n\r\nHow Tems is leading with purpose\r\nTems\' resilience has evolved into purpose.\r\n\r\nIn July 2025, she launched the Leading Vibe Initiative, a mentorship and training platform dedicated to empowering African women in music. \r\n\r\nDesigned for women aged 18 to 35, the programme provides opportunities for producers, managers, and engineers to gain visibility in a male-dominated space. \r\n\r\n“There are so many talented women who can be producers, managers, audio engineers — but they’re not even visible,” the Grammy winner said.\r\n\r\n“I want to make them visible and create a space where we can redefine the perspective of women in music.”', 2, '1759771945_tems.webp', 1, '2025-10-06 17:32:25', 'published', ''),
(44, 'Osimhen Celebrates Daughter’s Third Birthday', 'Super Eagles striker Victor Osimhen has shared a heartfelt message celebrating his daughter’s third birthday, describing her as the light that brightens his world.\r\n\r\nIn a post via his official Instagram handle, the Galatasaray star reflected on the “magical journey” of watching her daughter, Hailey, grow over three years.\r\n\r\n“You are the light that brightens my world and the sweetest blessing GOD has given me. Every smile you share melts my heart, every laugh you make fills me with joy, and every hug reminds me how lucky I am to be your parent,” he wrote.\r\n“Watching you grow these past 3 years has been the most magical journey of my life. You are smart, kind, playful, and full of love, and I can’t wait to see all the amazing things you’ll do as you continue to grow.\r\n\r\n“May your life always be filled with laughter, happiness, and endless love. God will continue to protect you from the eyes of the evil ones AMEN! Daddy/Mummy loves you more than words can ever explain.❤❤❤ HAPPY BIRTHDAY, MY LOVE! (BIG 3).”', 3, '1759772361_osimen.webp', 1, '2025-10-06 17:39:21', 'published', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'admin', 'admin@biznews.com', '$2y$10$U5GZSHkR/2FPNUb7cbblM.xkDfDVqzTuKPBKoA70eyN.jufluHLKq', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
