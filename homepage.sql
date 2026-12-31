-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server-Version:               9.7.4 - MySQL Community Server - GPL
-- Server-Betriebssystem:        macos15
-- HeidiSQL Version:             12.18.1.1
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Exportiere Datenbank-Struktur für db_homepage
CREATE DATABASE IF NOT EXISTS `db_homepage` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_homepage`;

-- Exportiere Struktur von Tabelle db_homepage.projects
CREATE TABLE IF NOT EXISTS `projects` (
  `p_id` int NOT NULL AUTO_INCREMENT,
  `p_type` int DEFAULT NULL,
  `p_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `p_note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `p_description` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`p_id`),
  KEY `FK_projects_types` (`p_type`),
  CONSTRAINT `FK_projects_types` FOREIGN KEY (`p_type`) REFERENCES `types` (`t_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Exportiere Daten aus Tabelle db_homepage.projects: ~8 rows (ungefähr)
INSERT INTO `projects` (`p_id`, `p_type`, `p_name`, `p_note`, `p_description`) VALUES
	(1, 1, 'Random Mouse Chaos', 'Ein Programm, das Maus und Tastatur zufällig betätigt', '<p>Das Programm wurde mit Python erstellt.</p>\n<p>Folgende Libraries wurden genutzt:</p>\n<ul>\n<li>FreeSimpleGUI - GUI</li>\n<li>random - Zufälligkeit</li>\n<li>time - Pausen</li>\n<li>pyautogui - Maus- und Tastatursteuerung</li>\n<li>keyboard - Tastatureingabeerkennung</li>\n</ul>\n<br>\n<p>Das Projekt ist momentan sowohl für Windows als auch für macOS verfügbar (Linux ist noch geplant).</p>\n<p>Ich habe das alles nur aus Spaß gemacht, es hat keinen echten Nutzen.</p>\n<br>\n<p>Man darf den geschriebenen Code für eigene Projekte verwenden, aber man muss mir Credits geben (MIT License)!</p>\n<br>\n<a href="https://github.com/Luks36/Random_Mouse_Chaos">GitHub-Repo</a>\n'),
	(2, 2, 'Python Tetris', 'Ein Tetris Klon, geschrieben in Python', '<p>Das Programm wurde mit Python erstellt.</p>\n<p>Folgende Libraries wurden genutzt:</p>\n<ul>\n<li>pygame - Game Engine</li>\n<li>random - Zufälligkeit</li>\n</ul>\n<br>\n<p>Dieses Projekt habe ich als Arbeitsauftrag für die Schule gemacht.</p>\n<br>\n<p>Man darf den geschriebenen Code für eigene Projekte verwenden, aber man muss mir Credits geben (MIT License)!</p>\n<br>\n<a href="https://github.com/Luks36/Python-Tetris">GitHub-Repo</a>\n'),
	(3, 3, 'Compressor', 'Ein Programm, das Bilder, Audio und Video komprimiert', '<p>Das Programm wurde mit Nim erstellt (einer Systemprogrammiersprache).</p>\n<p>Folgende Libraries wurden genutzt:</p>\n<ul>\n<li>nigui - GUI</li>\n<li>osproc - Befehle ausführen</li>\n<li>tinyfiledialogs - Dateiauswahl</li>\n</ul>\n<br>\n<p>Dieses Projekt ist entstanden, weil ich einen Compressor gebraucht habe und etwas Nim lernen wollte.</p>\n<br>\n<a href="https://github.com/Luks36/compressor">GitHub-Repo</a>\n'),
	(4, 2, 'Homepage', 'Die Homepage, auf der du dich jetzt gearde befindest', '<p>Diese Website wurde mit php, bootstrap und vite erstellt</p>\n<p>Verwendete Elemente:</p>\n<ul>\n<li>MariaDB - Datenbank</li>\n<li>Bootstrap 5.3 - Fertige Layout Komponenten</li>\n<li>Sass + Vite - Eigenes Design</li>\n</ul>\n<p>Ich habe als Arbeitsauftrag in der Schule bekommen eine Website zu erstellen. Doch in diese Homepage habe ich mehr Arbeit reingesteckt als erwartet wurde :)</p>\n<br>\n<a href="https://github.com/Luks36/homepage">Github Repo</a>\n'),
	(5, 4, 'Filler', 'Filler', 'Filler'),
	(6, 4, 'Filler', 'Filler', 'Filler'),
	(7, 4, 'Filler', 'Filler', 'Filler'),
	(8, 4, 'Filler', 'Filler', 'Filler');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
