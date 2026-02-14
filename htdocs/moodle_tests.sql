-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2023. Nov 24. 16:05
-- Kiszolgáló verziója: 10.4.28-MariaDB
-- PHP verzió: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `moodle_tests`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `answered_questions`
--

CREATE TABLE `answered_questions` (
  `id` int(11) NOT NULL,
  `aq_id` int(11) NOT NULL,
  `v_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `answered_questions`
--

INSERT INTO `answered_questions` (`id`, `aq_id`, `v_id`) VALUES
(11, 17, 2),
(12, 17, 11),
(13, 17, 12),
(14, 17, 17),
(15, 17, 23),
(16, 18, 129),
(17, 18, 134),
(18, 18, 138),
(19, 18, 144),
(20, 18, 149),
(21, 19, 2),
(22, 19, 8),
(23, 19, 14),
(24, 19, 20),
(25, 19, 26),
(26, 20, 7),
(27, 20, 15),
(28, 20, 17),
(29, 20, 26),
(30, 21, 6),
(31, 21, 7),
(32, 21, 15),
(33, 21, 18),
(34, 21, 24),
(35, 22, 5),
(36, 22, 8),
(37, 22, 14),
(38, 22, 19),
(39, 22, 22),
(40, 23, 27),
(41, 23, 33),
(42, 23, 37),
(43, 23, 42),
(44, 23, 49),
(45, 24, 29),
(46, 24, 33),
(47, 24, 39),
(48, 24, 42),
(49, 24, 49),
(50, 25, 29),
(51, 25, 33),
(52, 25, 39),
(53, 25, 43),
(54, 25, 50),
(55, 26, 31),
(56, 26, 37),
(57, 26, 43),
(58, 26, 50),
(59, 27, 27),
(60, 27, 32),
(61, 27, 37),
(62, 27, 42),
(63, 27, 47),
(64, 28, 54),
(65, 28, 60),
(66, 28, 65),
(67, 28, 69),
(68, 28, 74),
(69, 29, 52),
(70, 29, 58),
(71, 29, 63),
(72, 29, 67),
(73, 29, 75),
(74, 30, 77),
(75, 30, 85),
(76, 30, 87),
(77, 30, 96),
(78, 30, 97),
(79, 31, 79),
(80, 31, 85),
(81, 31, 89),
(82, 31, 95),
(83, 31, 100),
(84, 32, 79),
(85, 32, 84),
(86, 32, 88),
(87, 32, 92),
(88, 32, 97),
(89, 33, 102),
(90, 33, 107),
(91, 33, 114),
(92, 33, 117),
(93, 33, 124),
(94, 34, 104),
(95, 34, 110),
(96, 34, 112),
(97, 34, 119),
(98, 34, 123),
(99, 35, 105),
(100, 35, 107),
(101, 35, 114),
(102, 35, 122),
(103, 36, 105),
(104, 36, 111),
(105, 36, 113),
(106, 37, 129),
(107, 37, 132),
(108, 37, 139),
(109, 37, 143),
(110, 37, 149),
(111, 38, 129),
(112, 38, 132),
(113, 38, 137),
(114, 38, 143),
(115, 38, 151),
(116, 39, 131),
(117, 39, 132),
(118, 39, 141),
(119, 39, 142),
(120, 39, 151),
(121, 40, 202),
(122, 40, 207),
(123, 40, 212),
(124, 40, 221),
(125, 40, 222),
(126, 41, 204),
(127, 41, 209),
(128, 41, 213),
(129, 41, 220),
(130, 41, 222),
(131, 42, 215),
(132, 42, 217),
(133, 42, 224),
(134, 43, 184),
(135, 43, 189),
(136, 43, 192),
(137, 43, 199),
(138, 44, 177),
(139, 44, 182),
(140, 44, 189),
(141, 44, 194),
(142, 44, 197),
(143, 45, 229),
(144, 45, 236),
(145, 45, 237),
(146, 45, 242),
(147, 45, 247),
(148, 46, 229),
(149, 46, 233),
(150, 46, 238),
(151, 46, 244),
(152, 46, 248),
(153, 47, 152),
(154, 47, 158),
(155, 47, 163),
(156, 47, 169),
(157, 47, 174),
(158, 48, 154),
(159, 48, 158),
(160, 48, 162),
(161, 48, 168),
(162, 48, 173),
(163, 49, 77),
(164, 49, 84),
(165, 49, 87),
(166, 49, 92),
(167, 49, 100),
(168, 50, 152),
(169, 50, 157),
(170, 50, 163),
(171, 50, 169),
(172, 50, 173);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `answers`
--

CREATE TABLE `answers` (
  `a_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL DEFAULT 1,
  `a_text` varchar(255) NOT NULL,
  `is_good` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `answers`
--

INSERT INTO `answers` (`a_id`, `question_id`, `a_text`, `is_good`) VALUES
(2, 1, 'A. -10°C', 1),
(3, 1, 'B. 0°C', 0),
(4, 1, 'C. 25°C', 0),
(5, 1, 'D. 100°C', 0),
(6, 1, 'E. 200°C', 0),
(7, 2, 'A. Mars', 0),
(8, 2, 'B. Jupiter', 0),
(9, 2, 'C. Neptun', 1),
(10, 2, 'D. Uránusz', 0),
(11, 2, 'E. Szaturnusz', 0),
(12, 3, 'A. 365 nap', 1),
(13, 3, 'B. 500 nap', 0),
(14, 3, 'C. 730 nap', 0),
(15, 3, 'D. 1 év', 0),
(16, 3, 'E. 1000 nap', 0),
(17, 4, 'A. Marie Curie', 1),
(18, 4, 'B. Rosalind Franklin', 0),
(19, 4, 'C. Dorothy Crowfoot Hodgkin', 0),
(20, 4, 'D. Barbara McClintock', 0),
(21, 4, 'E. Gerty Cori', 0),
(22, 5, 'A. Oxigén', 0),
(23, 5, 'B. Szén', 0),
(24, 5, 'C. Vas', 1),
(25, 5, 'D. Arzén', 0),
(26, 5, 'E. Alumínium', 0),
(27, 6, 'A. 1918', 0),
(28, 6, 'B. 1939', 0),
(29, 6, 'C. 1914', 1),
(30, 6, 'D. 1945', 0),
(31, 6, 'E. 1925', 0),
(32, 7, 'A. Cristoforo Colombo', 1),
(33, 7, 'B. Vasco da Gama', 0),
(34, 7, 'C. Hernán Cortés', 0),
(35, 7, 'D. James Cook', 0),
(36, 7, 'E. Ferdinand Magellan', 0),
(37, 8, 'A. Athén', 0),
(38, 8, 'B. Róma', 1),
(39, 8, 'C. Alexandria', 0),
(40, 8, 'D. Byzantium', 0),
(41, 8, 'E. Carthago', 0),
(42, 9, 'A. 1865', 0),
(43, 9, 'B. 1789', 0),
(44, 9, 'C. 1861', 1),
(45, 9, 'D. 1776', 0),
(46, 9, 'E. 1917', 0),
(47, 10, 'A. Napoleon Bonaparte', 0),
(48, 10, 'B. Louis XVI', 0),
(49, 10, 'C. Robespierre', 1),
(50, 10, 'D. Marquis de Lafayette', 0),
(51, 10, 'E. Jean-Jacques Rousseau', 0),
(52, 11, 'A. William Shakespeare', 1),
(53, 11, 'B. John Milton', 0),
(54, 11, 'C. Jane Austen', 0),
(55, 11, 'D. Charles Dickens', 0),
(56, 11, 'E. Fyodor Dostoevsky', 0),
(57, 12, 'A. Hercule Poirot', 0),
(58, 12, 'B. Miss Marple', 0),
(59, 12, 'C. Sherlock Holmes', 1),
(60, 12, 'D. Philip Marlowe', 0),
(61, 12, 'E. Sam Spade', 0),
(62, 13, 'A. Iliász', 0),
(63, 13, 'B. Odüsszeia', 0),
(64, 13, 'C. Bibliakönyv', 1),
(65, 13, 'D. Szent Biblia', 0),
(66, 13, 'E. Aeneis', 0),
(67, 14, 'A. J.K. Rowling', 1),
(68, 14, 'B. George R.R. Martin', 0),
(69, 14, 'C. J.R.R. Tolkien', 0),
(70, 14, 'D. Suzanne Collins', 0),
(71, 14, 'E. Stephen King', 0),
(72, 15, 'A. Az éhezők viadala', 0),
(73, 15, 'B. Az Alkonyat', 0),
(74, 15, 'C. A Gyűrűk Ura', 0),
(75, 15, 'D. Az Élet túl rövid', 0),
(76, 15, 'E. A tizenkét dühös ember', 1),
(77, 16, 'A. Freddie Mercury', 1),
(78, 16, 'B. John Lennon', 0),
(79, 16, 'C. Mick Jagger', 0),
(80, 16, 'D. David Bowie', 0),
(81, 16, 'E. Elton John', 0),
(82, 17, 'A. 1960', 0),
(83, 17, 'B. 1962', 0),
(84, 17, 'C. 1964', 1),
(85, 17, 'D. 1968', 0),
(86, 17, 'E. 1970', 0),
(87, 18, 'A. Gitár', 0),
(88, 18, 'B. Zongora', 0),
(89, 18, 'C. Szaxofon', 1),
(90, 18, 'D. Dobok', 0),
(91, 18, 'E. Hegedű', 0),
(92, 19, 'A. Adele', 0),
(93, 19, 'B. Beyoncé', 1),
(94, 19, 'C. Taylor Swift', 0),
(95, 19, 'D. Ed Sheeran', 0),
(96, 19, 'E. Rihanna', 0),
(97, 20, 'A. We Will Rock You', 0),
(98, 20, 'B. Stairway to Heaven', 0),
(99, 20, 'C. Smoke on the Water', 0),
(100, 20, 'D. Bohemian Rhapsody', 1),
(101, 20, 'E. Sweet Child o Mine', 0),
(102, 21, 'A. a^2 + b^2 = c^2', 1),
(103, 21, 'B. a^2 = b^2 + c^2', 0),
(104, 21, 'C. a^2 - b^2 = c^2', 0),
(105, 21, 'D. a^2 + b^2 = 2c^2', 0),
(106, 21, 'E. a^2 = b^2 - c^2', 0),
(107, 22, 'A. f(x) = sin(x)', 1),
(108, 22, 'B. f(x) = cos(x)', 0),
(109, 22, 'C. f(x) = tan(x)', 0),
(110, 22, 'D. f(x) = cot(x)', 0),
(111, 22, 'E. f(x) = sec(x)', 0),
(112, 23, 'A. Az összes pozitív egész szám', 0),
(113, 23, 'B. A páratlan számok', 0),
(114, 23, 'C. Az összes prímszám', 1),
(115, 23, 'D. A negatív egész számok', 0),
(116, 23, 'E. Az összes páros szám', 0),
(117, 24, 'A. π', 1),
(118, 24, 'B. e', 0),
(119, 24, 'C. φ (aranyos arány)', 0),
(120, 24, 'D. δ (delta)', 0),
(121, 24, 'E. γ (gamma)', 0),
(122, 25, 'A. Páros számok', 0),
(123, 25, 'B. Prímszámok', 0),
(124, 25, 'C. Fibonacci számok', 1),
(125, 25, 'D. Négyzetes számok', 0),
(126, 25, 'E. Törtek', 0),
(127, 26, 'A. Afrika', 0),
(128, 26, 'B. Észak-Amerika', 0),
(129, 26, 'C. Dél-Amerika', 0),
(130, 26, 'D. Ausztrália', 0),
(131, 26, 'E. Ázsia', 1),
(132, 27, 'A. Mount Everest', 1),
(133, 27, 'B. K2', 0),
(134, 27, 'C. Kangchenjunga', 0),
(135, 27, 'D. Lhotse', 0),
(136, 27, 'E. Makalu', 0),
(137, 28, 'A. Amazon', 1),
(138, 28, 'B. Nílus', 0),
(139, 28, 'C. Mississippi-Missouri', 0),
(140, 28, 'D. Jenyiszáj', 0),
(141, 28, 'E. Volga', 0),
(142, 29, 'A. Selyemút Kínából Indiába', 1),
(143, 29, 'B. Selyemút Rómából Kínába', 0),
(144, 29, 'C. Selyemút Perzsiából Kínába', 0),
(145, 29, 'D. Selyemút Észak-Afrikából Indiába', 0),
(146, 29, 'E. Selyemút Görögországból Kínába', 0),
(147, 30, 'A. Atlanti-óceán', 0),
(148, 30, 'B. Csendes-óceán', 0),
(149, 30, 'C. Északi-sarki-óceán', 1),
(150, 30, 'D. Déli-sarki-óceán', 0),
(151, 30, 'E. Indiai-óceán', 0),
(152, 31, 'A. HyperText Markup Language', 1),
(153, 31, 'B. HyperTransfer Text Language', 0),
(154, 31, 'C. HyperText Makeup Language', 0),
(155, 31, 'D. HighLevel Text Language', 0),
(156, 31, 'E. HyperTransfer Markup Language', 0),
(157, 32, 'A. Structured Query Language', 1),
(158, 32, 'B. Sequential Question Language', 0),
(159, 32, 'C. Simple Question Language', 0),
(160, 32, 'D. Secondary Query Language', 0),
(161, 32, 'E. System Question Language', 0),
(162, 33, 'A. HTML', 1),
(163, 33, 'B. CSS', 0),
(164, 33, 'C. JavaScript', 0),
(165, 33, 'D. PHP', 0),
(166, 33, 'E. Python', 0),
(167, 34, 'A. Open Source Integration', 0),
(168, 34, 'B. Object-Oriented System Implementation', 0),
(169, 34, 'C. Operating System Interface', 0),
(170, 34, 'D. Open System Interconnection', 1),
(171, 34, 'E. Operation System Integration', 0),
(172, 35, 'A. Python', 0),
(173, 35, 'B. Java', 1),
(174, 35, 'C. C++', 0),
(175, 35, 'D. JavaScript', 0),
(176, 35, 'E. PHP', 0),
(177, 36, 'A. Fények elnyelése a növényekben', 0),
(178, 36, 'B. Fények kibocsátása a növényekből', 0),
(179, 36, 'C. Növények vízfelvételének folyamata', 0),
(180, 36, 'D. Napfény felhasználása a növényekben szénhidrátok termelésére', 1),
(181, 36, 'E. Növények leveleinek elszíneződése őszi időszakban', 0),
(182, 37, 'A. Bőr', 1),
(183, 37, 'B. Szív', 0),
(184, 37, 'C. Tüdő', 0),
(185, 37, 'D. Vese', 0),
(186, 37, 'E. Gyomor', 0),
(187, 38, 'A. Deoxyribonucleic Acid', 1),
(188, 38, 'B. Ribonucleic Acid', 0),
(189, 38, 'C. Deoxyribose Nucleotide Sequence', 0),
(190, 38, 'D. Ribose Nucleic Acid', 0),
(191, 38, 'E. Nucleic Deoxyribose Synthesis', 0),
(192, 39, 'A. Búza', 0),
(193, 39, 'B. Rizs', 0),
(194, 39, 'C. Burgonya', 1),
(195, 39, 'D. Kukorica', 0),
(196, 39, 'E. Rozs', 0),
(197, 40, 'A. Csendes-óceán', 0),
(198, 40, 'B. Atlanti-óceán', 0),
(199, 40, 'C. Északi-sarki-óceán', 0),
(200, 40, 'D. Déli-sarki-óceán', 0),
(201, 40, 'E. Indiai-óceán', 1),
(202, 41, 'A. A test tömege', 0),
(203, 41, 'B. A test térfogata', 0),
(204, 41, 'C. Az anyag mennyisége', 1),
(205, 41, 'D. A test hőmérséklete', 0),
(206, 41, 'E. A test sűrűsége', 0),
(207, 42, 'A. Az ellenállás törvénye', 0),
(208, 42, 'B. Ohm Elmélete', 0),
(209, 42, 'C. Az elektromos áram törvénye', 0),
(210, 42, 'D. Ohm Elve', 1),
(211, 42, 'E. Ohm Szabály', 0),
(212, 43, 'A. Vonzerő törvénye', 0),
(213, 43, 'B. Az elektromos mező törvénye', 0),
(214, 43, 'C. Elektrosztatikai törvény', 1),
(215, 43, 'D. Mágneses mező törvénye', 0),
(216, 43, 'E. Mágneses vonzerő elve', 0),
(217, 44, 'A. Háromszög alakú', 0),
(218, 44, 'B. Domború', 0),
(219, 44, 'C. Tükröződés nélküli', 0),
(220, 44, 'D. Törés nélküli', 1),
(221, 44, 'E. Szétváló', 0),
(222, 45, 'A. Proton', 0),
(223, 45, 'B. Elektron', 0),
(224, 45, 'C. Neutron', 0),
(225, 45, 'D. Kvarc', 1),
(226, 45, 'E. Poszitron', 0),
(227, 46, 'A. Szén', 0),
(228, 46, 'B. Hidrogén', 1),
(229, 46, 'C. Oxigén', 0),
(230, 46, 'D. Nitrogén', 0),
(231, 46, 'E. Foszfor', 0),
(232, 47, 'A. 0-7', 1),
(233, 47, 'B. 1-14', 0),
(234, 47, 'C. 7-14', 0),
(235, 47, 'D. 0-10', 0),
(236, 47, 'E. 0-14', 0),
(237, 48, 'A. Töltődési szám', 0),
(238, 48, 'B. Hőmérséklet', 0),
(239, 48, 'C. Sűrűség', 0),
(240, 48, 'D. Oxidációs szám', 1),
(241, 48, 'E. Atomtömeg', 0),
(242, 49, 'A. Nátrium', 0),
(243, 49, 'B. Kálium', 0),
(244, 49, 'C. Rubídium', 1),
(245, 49, 'D. Cézium', 0),
(246, 49, 'E. Francium', 0),
(247, 50, 'A. Víz és olaj keveréke', 1),
(248, 50, 'B. Tej és kávé keveréke', 0),
(249, 50, 'C. Alkohol és víz keveréke', 0),
(250, 50, 'D. Bor és sör keveréke', 0),
(251, 50, 'E. Kávé és cukor keveréke', 0);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `filled`
--

CREATE TABLE `filled` (
  `filled_id` int(11) NOT NULL,
  `who` int(11) NOT NULL,
  `which` int(11) NOT NULL,
  `f_number` int(11) NOT NULL,
  `f_date` datetime DEFAULT NULL,
  `score` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `filled`
--

INSERT INTO `filled` (`filled_id`, `who`, `which`, `f_number`, `f_date`, `score`) VALUES
(17, 9, 1, 1, '2023-11-24 12:58:33', 5),
(18, 7, 6, 1, '2023-11-24 12:59:18', 2),
(19, 8, 1, 1, '2023-11-24 01:05:01', 0),
(20, 9, 1, 2, '2023-11-24 01:05:07', 4),
(21, 1, 1, 3, '2023-11-24 01:05:14', 4),
(22, 11, 1, 4, '2023-11-24 01:05:23', 0),
(23, 7, 2, 1, '2023-11-24 01:05:40', 4),
(24, 3, 2, 2, '2023-11-24 01:05:48', 7),
(25, 9, 2, 3, '2023-11-24 01:05:54', 3),
(26, 10, 2, 4, '2023-11-24 01:31:51', 0),
(27, 7, 2, 5, '2023-11-24 01:32:00', 4),
(28, 7, 3, 1, '2023-11-24 01:32:15', 0),
(29, 8, 3, 2, '2023-11-24 01:32:23', 6),
(30, 11, 4, 1, '2023-11-24 01:33:47', 3),
(31, 10, 4, 2, '2023-11-24 01:34:13', 7),
(32, 1, 4, 3, '2023-11-24 01:34:40', 2),
(33, 7, 5, 1, '2023-11-24 01:34:55', 14),
(34, 3, 5, 2, '2023-11-24 01:35:08', 0),
(35, 8, 5, 3, '2023-11-24 01:35:34', 5),
(36, 5, 5, 4, '2023-11-24 01:35:50', 0),
(37, 9, 6, 1, '2023-11-24 01:35:56', 5),
(38, 10, 6, 2, '2023-11-24 01:36:09', 4),
(39, 11, 6, 3, '2023-11-24 01:36:22', 9),
(40, 1, 8, 1, '2023-11-24 01:36:41', 0),
(41, 1, 8, 2, '2023-11-24 01:37:25', 6),
(42, 8, 8, 3, '2023-11-24 01:37:34', 0),
(43, 7, 7, 1, '2023-11-24 01:37:47', 0),
(44, 3, 7, 2, '2023-11-24 01:37:54', 7),
(45, 7, 9, 1, '2023-11-24 01:38:56', 2),
(46, 10, 9, 2, '2023-11-24 01:39:39', 4),
(47, 3, 10, 1, '2023-11-24 01:39:46', 2),
(48, 11, 10, 2, '2023-11-24 01:41:08', 3),
(49, 7, 4, 1, '2023-11-24 03:17:22', 9),
(50, 7, 10, 1, '2023-11-24 03:19:37', 7);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `questions`
--

CREATE TABLE `questions` (
  `q_id` int(11) NOT NULL,
  `q_text` varchar(255) NOT NULL,
  `tq_id` int(11) NOT NULL,
  `points` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `questions`
--

INSERT INTO `questions` (`q_id`, `q_text`, `tq_id`, `points`) VALUES
(1, 'Mi a legkisebb elem az időjárás skáláján?', 1, 2),
(2, 'Mi a Naprendszertől legtávolabb eső bolygó?', 1, 3),
(3, 'Hány év alatt tesz egy teljes fordulatot a Föld a Nap körül?', 1, 1),
(4, 'Ki volt az első nő a világon, aki megnyerte a Kémiai Nobel-díjat?', 1, 4),
(5, 'Melyik anyag található a legtöbb háztartásban lévő elemi vegyületben?', 1, 2),
(6, 'Mely évben volt az első világháború vége?', 2, 3),
(7, 'Ki volt az első európai felfedező, aki eljutott Amerikába?', 2, 4),
(8, 'Mi volt a Római Birodalom fővárosa?', 2, 2),
(9, 'Melyik évben volt az amerikai polgárháború vége?', 2, 3),
(10, 'Ki volt a francia forradalom vezéralakja?', 2, 4),
(11, 'Ki írta a Hamlet című drámát?', 3, 2),
(12, 'Mi a neve az egyik leghíresebb Agatha Christie detektívnek?', 3, 3),
(13, 'Melyik könyvben található meg a \"Vadon szava\" című vers?', 3, 1),
(14, 'Melyik író alkotta meg a Harry Potter sorozatot?', 3, 4),
(15, 'Melyik regény szól egy túlélőcsapatról, akik egy sivatagban próbálnak életben maradni?', 3, 2),
(16, 'Ki volt a \"Queen\" zenekar frontembere?', 4, 3),
(17, 'Melyik évben alakult meg a \"The Beatles\" zenekar?', 4, 2),
(18, 'Milyen hangszeren játszott Jimi Hendrix?', 4, 3),
(19, 'Ki énekli a \"Hello\" című dalt?', 4, 2),
(20, 'Melyik zeneszám szerepel a \"Bohemian Rhapsody\" című filmben?', 4, 4),
(21, 'Mi a Pitagorasz-tétel?', 5, 4),
(22, 'Mi a szinusz függvény definíciója?', 5, 3),
(23, 'Mi a prímszámok definíciója?', 5, 2),
(24, 'Mi a matematikai konstans értéke (pi)?', 5, 4),
(25, 'Milyen típusú számok alkotják a Fibonacci-sorozatot?', 5, 1),
(26, 'Melyik a legnagyobb kontinens?', 6, 2),
(27, 'Hol található a világ legmagasabb hegye?', 6, 3),
(28, 'Melyik a legnagyobb folyó a világon?', 6, 1),
(29, 'Hol található a Selyemút?', 6, 4),
(30, 'Mi a legnagyobb tenger a Földön?', 6, 2),
(31, 'Mi a HTML rövidítése?', 10, 2),
(32, 'Mi az SQL teljes rövidítése?', 10, 3),
(33, 'Melyik nyelv alkalmas arra, hogy stílusokat adjunk egy weboldalhoz?', 10, 1),
(34, 'Mi az OSI modell?', 10, 4),
(35, 'Melyik a legelterjedtebb programozási nyelv a világon?', 10, 2),
(36, 'Mi a fotoszintézis folyamata?', 7, 2),
(37, 'Melyik a legnagyobb emberi szerv?', 7, 3),
(38, 'Mi a DNS teljes rövidítése?', 7, 1),
(39, 'Melyik növény az egyetlen évelő kultúrnövény?', 7, 4),
(40, 'Hol található a legtöbb víz a Földön?', 7, 2),
(41, 'Mi a tömeg definíciója a fizikában?', 8, 2),
(42, 'Mi az Ohm törvénye?', 8, 3),
(43, 'Milyen erővel vonzzák egymást a mágnesek?', 8, 1),
(44, 'Mi a fénysugár hajlása a két közeg határán?', 8, 4),
(45, 'Mi a legkisebb részecske a hidrogénatomon belül?', 8, 2),
(46, 'Melyik elem alkotja a víz molekuláját?', 9, 2),
(47, 'Mi a pH-skála tartománya?', 9, 3),
(48, 'Mi az oxidációs szám definíciója?', 9, 1),
(49, 'Melyik elem a leghőbb lángot adja?', 9, 4),
(50, 'Mi az emulzió?', 9, 2);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `roles`
--

CREATE TABLE `roles` (
  `r_id` int(11) NOT NULL,
  `r_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `roles`
--

INSERT INTO `roles` (`r_id`, `r_name`) VALUES
(1, 'Felhasználó'),
(2, 'Admin'),
(5, 'Tanár');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `tests`
--

CREATE TABLE `tests` (
  `t_id` int(11) NOT NULL,
  `t_name` varchar(60) NOT NULL,
  `c_date` date DEFAULT NULL,
  `creator` int(11) NOT NULL,
  `min_point` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `tests`
--

INSERT INTO `tests` (`t_id`, `t_name`, `c_date`, `creator`, `min_point`) VALUES
(1, 'Tudományos Ismeretek', '2023-11-23', 1, 10),
(2, 'Történelem', '2023-11-23', 1, 14),
(3, 'Irodalom', '2023-11-23', 1, 8),
(4, 'Zene', '2023-11-23', 1, 2),
(5, 'Matematika', '2023-11-23', 1, 13),
(6, 'Földrajz', '2023-11-23', 1, 10),
(7, 'Biológia', '2023-11-23', 1, 11),
(8, 'Fizika', '2023-11-23', 1, 7),
(9, 'Kémia', '2023-11-23', 1, 5),
(10, 'Technológia', '2023-11-23', 1, 1);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `users`
--

CREATE TABLE `users` (
  `f_id` int(11) NOT NULL,
  `name` varchar(60) DEFAULT NULL,
  `passw` varchar(255) NOT NULL,
  `email` varchar(60) NOT NULL,
  `user_name` varchar(60) NOT NULL,
  `role` int(11) NOT NULL DEFAULT 1,
  `is_login` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `users`
--

INSERT INTO `users` (`f_id`, `name`, `passw`, `email`, `user_name`, `role`, `is_login`) VALUES
(1, 'Kovács Máté', '$2y$10$CbWnOXMgCi38fGq838CVa.iZdARh0W7iVvxI5IvhbUi2PC2Itylbm', 'admin@admin.com', 'Buredo01', 2, 0),
(3, 'Teszt Elek', '$2y$10$xGaFU4kV.DFDPU1/N5mI8Ov3MzI/RBhflGuksjVcpBbqMG2IvWzBi', 'teszt@vmi.com', 'Tezi', 1, 0),
(5, 'Tanár', '$2y$10$uqOeOO84H4RFk1IPDqxLgOA56DN75/sLjZGft.Mu4OXdMXQpOoVvC', 'tanar.vmi@gmail.com', 'Tanár', 5, 0),
(7, 'Túri Máté', '$2y$10$T0NfNRhOLaqmrX1yJZ4OVu/DZ1ybNFI5SufddA.FdCoEdaF57smRi', 'vmi@vmi.com', 'Doctor TrMt', 5, 0),
(8, 'Tóth Tibi', '$2y$10$wDEJC.mDfqO9ITM0/Geu8Ogh4bFOhRHC7P.eGxszVexTJfy9cnfdm', 'toth.tibi@gmail.com', 'Tibor', 1, 0),
(9, 'Alice', '$2y$10$UrM0ZhdNJF93un1zJJjSK.KgxGHmnoSpJTYFN4A6oLvJ.pUGgHA..', 'alice@vmi.com', 'Alice', 1, 0),
(10, 'Várhelyi Dóra', '$2y$10$aG.e6ydi5ppwPdjgM/3YcO2FHK7e2fL1C/ZY5PGuA9CJ74YQL6JJ6', 'varhelyi.dora@gmail.com', 'doritos', 1, 0),
(11, 'Béla', '$2y$10$.UYJ8RRhh2VJnChpIaDsJuOdtyREmOVozXG2wlElCh.6ERKHXzrlm', 'bela@gmail.com', 'Béluka', 1, 0);

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `answered_questions`
--
ALTER TABLE `answered_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `v_id` (`v_id`),
  ADD KEY `aq_id` (`aq_id`);

--
-- A tábla indexei `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`a_id`),
  ADD KEY `question_id` (`question_id`);

--
-- A tábla indexei `filled`
--
ALTER TABLE `filled`
  ADD PRIMARY KEY (`filled_id`),
  ADD KEY `who` (`who`),
  ADD KEY `which` (`which`);

--
-- A tábla indexei `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`q_id`),
  ADD KEY `tq_id` (`tq_id`);

--
-- A tábla indexei `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`r_id`);

--
-- A tábla indexei `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`t_id`),
  ADD KEY `creator` (`creator`);

--
-- A tábla indexei `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`f_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `user_name` (`user_name`),
  ADD KEY `role` (`role`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `answered_questions`
--
ALTER TABLE `answered_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT a táblához `answers`
--
ALTER TABLE `answers`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=252;

--
-- AUTO_INCREMENT a táblához `filled`
--
ALTER TABLE `filled`
  MODIFY `filled_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT a táblához `questions`
--
ALTER TABLE `questions`
  MODIFY `q_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT a táblához `roles`
--
ALTER TABLE `roles`
  MODIFY `r_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT a táblához `tests`
--
ALTER TABLE `tests`
  MODIFY `t_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT a táblához `users`
--
ALTER TABLE `users`
  MODIFY `f_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Megkötések a kiírt táblákhoz
--

--
-- Megkötések a táblához `answered_questions`
--
ALTER TABLE `answered_questions`
  ADD CONSTRAINT `answered_questions_ibfk_2` FOREIGN KEY (`v_id`) REFERENCES `answers` (`a_id`),
  ADD CONSTRAINT `answered_questions_ibfk_4` FOREIGN KEY (`aq_id`) REFERENCES `filled` (`filled_id`);

--
-- Megkötések a táblához `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`q_id`);

--
-- Megkötések a táblához `filled`
--
ALTER TABLE `filled`
  ADD CONSTRAINT `filled_ibfk_1` FOREIGN KEY (`who`) REFERENCES `users` (`f_id`),
  ADD CONSTRAINT `filled_ibfk_2` FOREIGN KEY (`which`) REFERENCES `tests` (`t_id`);

--
-- Megkötések a táblához `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_6` FOREIGN KEY (`tq_id`) REFERENCES `tests` (`t_id`);

--
-- Megkötések a táblához `tests`
--
ALTER TABLE `tests`
  ADD CONSTRAINT `tests_ibfk_1` FOREIGN KEY (`creator`) REFERENCES `users` (`f_id`);

--
-- Megkötések a táblához `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role`) REFERENCES `roles` (`r_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
