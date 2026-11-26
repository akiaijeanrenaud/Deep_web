-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 26 nov. 2026 à 08:16
-- Version du serveur : 8.2.0
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `cpntic_dep`
--

-- --------------------------------------------------------

--
-- Structure de la table `activites`
--

DROP TABLE IF EXISTS `activites`;
CREATE TABLE IF NOT EXISTS `activites` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_activite` datetime DEFAULT NULL,
  `galerie` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `activites`
--

INSERT INTO `activites` (`id`, `titre`, `description`, `image_url`, `date_activite`, `galerie`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Journée portes ouvertes 2026', 'Présentation des filières aux futurs apprenants', 'images/be3527498024af3bff8f2871514090cf.jpg', '2026-06-25 00:00:00', '\"images/52b74bc6f171faff36d920bb1ddbc2df.jpg\"', '2026-06-10 16:25:14', '2026-11-16 15:45:43', NULL, '2026-11-16 15:43:26', '2026-11-16 15:43:26', '2026-11-16 15:43:26'),
(2, 'Séminaire de formation des directeurs', 'Renforcement des capacités managériales des directeurs d\'établissements', 'images/f8109401fdd292088e7c35aad67d824d.jpg', '2026-06-03 00:00:00', '\"images/d6330d9d7e8a9db18224b70f3266b448.jpg\"', '2026-06-10 16:25:14', '2026-11-16 15:46:17', NULL, '2026-11-16 15:45:48', '2026-11-16 15:45:48', '2026-11-16 15:45:48'),
(3, 'Visite de contrôle des établissements', 'Campagne de contrôle des normes pédagogiques', 'images/ae5b8ff082acc6a46ce9d685e15423fe.jpg', '2026-05-11 16:25:14', '\"images/ae5b8ff082acc6a46ce9d685e15423fe.jpg\"', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `actualites`
--

DROP TABLE IF EXISTS `actualites`;
CREATE TABLE IF NOT EXISTS `actualites` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contenu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `galerie` json DEFAULT NULL,
  `image_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_publication` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `actualites`
--

INSERT INTO `actualites` (`id`, `titre`, `description`, `contenu`, `galerie`, `image_url`, `date_publication`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'La DEEP lance sa nouvelle plateforme en ligne', 'Une plateforme moderne pour faciliter les démarches administratives.', 'La Direction de l\'Enseignement et de l\'Évaluation Pédagogique met à disposition une nouvelle plateforme en ligne permettant aux établissements de soumettre leurs demandes.', '\"images/3e49c87e7ca10cadb60d543cb0a5ffcc.jpg\"', 'images/0d512b017a11f5d2a0b4e953273beba1.jpg', '2026-06-09 00:00:00', '2026-06-10 16:25:14', '2026-06-10 17:12:50', NULL, NULL, NULL, NULL),
(2, 'Bilan de l\'année scolaire 2024-2025', 'Un taux de réussite en hausse pour les établissements privés.', 'Le bilan de l\'année scolaire 2024-2025 fait état d\'une progression significative des taux de réussite aux examens.', '\"images/758ea8fc78ed35029f9bfdc021bd3fdb.jpg\"', 'images/758ea8fc78ed35029f9bfdc021bd3fdb.jpg', '2026-06-05 16:25:14', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Nouvelles filières agréées pour la rentrée', 'Plusieurs nouvelles filières techniques ont été agréées.', 'La DEEP a procédé à l\'agrément de nouvelles filières techniques répondant aux besoins du marché de l\'emploi.', '\"images/123652.jpg\"', 'images/bcd60713aefabaa4a2fdecc75a12edd6.jpg', '2026-05-29 00:00:00', '2026-06-10 16:25:14', '2026-06-10 17:17:42', NULL, NULL, NULL, NULL),
(4, 'Atelier de sensibilisation sur la dématérialisation', 'Les établissements formés aux nouvelles procédures en ligne.', 'Un atelier de sensibilisation a été organisé pour accompagner les établissements dans l\'utilisation des nouveaux services en ligne.', '\"images/c0f968bafeb9563169e03f6a74441179.jpg\"', 'images/c0f968bafeb9563169e03f6a74441179.jpg', '2026-05-21 16:25:14', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `admin_menu`
--

DROP TABLE IF EXISTS `admin_menu`;
CREATE TABLE IF NOT EXISTS `admin_menu` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` int NOT NULL DEFAULT '0',
  `order` int NOT NULL DEFAULT '0',
  `title` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `uri` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `permission` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin_menu`
--

INSERT INTO `admin_menu` (`id`, `parent_id`, `order`, `title`, `icon`, `uri`, `permission`, `created_at`, `updated_at`) VALUES
(1, 0, 1, 'Dashboard', 'fa-bar-chart', '/', NULL, NULL, '2026-11-24 14:24:29'),
(2, 0, 2, 'Admin', 'fa-tasks', '', NULL, NULL, NULL),
(3, 2, 3, 'Users', 'fa-users', 'auth/users', NULL, NULL, '2026-11-24 14:24:29'),
(4, 2, 4, 'Roles', 'fa-user', 'auth/roles', 'auth.management', NULL, '2026-11-24 14:24:29'),
(5, 2, 5, 'Permission', 'fa-ban', 'auth/permissions', 'auth.management', NULL, '2026-11-24 14:24:29'),
(6, 2, 6, 'Menu', 'fa-bars', 'auth/menu', 'auth.management', NULL, '2026-11-24 14:24:29'),
(7, 2, 7, 'Operation log', 'fa-history', 'auth/logs', 'auth.management', NULL, '2026-11-24 14:24:29'),
(8, 0, 8, 'Page d\'accueil', 'fa-home', '', NULL, '2026-06-10 16:43:49', '2026-06-10 16:43:49'),
(9, 8, 9, 'Activités', 'fa-calendar', 'activites', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(10, 8, 10, 'Actualités', 'fa-newspaper-o', 'actualites', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(11, 8, 11, 'Carrousel', 'fa-picture-o', 'caroussels', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(12, 8, 12, 'Statistiques', 'fa-bar-chart', 'statistiques', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(13, 8, 13, 'Missions', 'fa-bullseye', 'missions', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(14, 8, 14, 'Organisation', 'fa-sitemap', 'organisations', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(15, 8, 15, 'Domaines (services en ligne)', 'fa-th-large', 'domaines', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(16, 8, 16, 'Paramètres généraux', 'fa-cogs', 'parametres', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(17, 0, 18, 'Établissements', 'fa-building', '', NULL, '2026-06-10 16:43:49', '2026-06-11 09:06:10'),
(18, 17, 19, 'Établissements', 'fa-building-o', 'etablissements', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(19, 17, 20, 'Directions régionales', 'fa-map-marker', 'directions-regionales', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(20, 17, 21, 'Filières', 'fa-list-alt', 'filieres', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(21, 17, 22, 'Diplômes', 'fa-certificate', 'diplomes', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(22, 17, 23, 'Années scolaires', 'fa-calendar-o', 'anneescolaires', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(23, 17, 24, 'Rapports établissements', 'fa-file', 'etablissement-annees', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(24, 17, 25, 'Filières par établissement', 'fa-link', 'etablissements-filieres', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(25, 0, 26, 'Examens & Orientation', 'fa-graduation-cap', '', NULL, '2026-06-10 16:43:49', '2026-06-11 09:06:10'),
(26, 25, 27, 'Examens', 'fa-pencil-square-o', 'examens', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(27, 25, 28, 'Résultats', 'fa-trophy', 'resultats', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(28, 25, 29, 'Statistiques des résultats', 'fa-line-chart', 'resultat-examen', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(29, 25, 30, 'Concours', 'fa-flag-checkered', 'concours', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(30, 25, 31, 'Orientations', 'fa-compass', 'orientations', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(31, 25, 32, 'Passerelles', 'fa-random', 'passerelles', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(32, 25, 33, 'Transferts', 'fa-exchange', 'transferts', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(33, 25, 34, 'Types de rapport', 'fa-file-text-o', 'type-rapports', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(34, 0, 35, 'Textes & Documents', 'fa-file-text', '', NULL, '2026-06-10 16:43:49', '2026-06-11 09:06:10'),
(35, 34, 36, 'Textes officiels', 'fa-book', 'textes', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(36, 34, 37, 'Types de texte', 'fa-tags', 'type-textes', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(37, 34, 38, 'Annexes', 'fa-paperclip', 'annexes', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(38, 34, 39, 'Décisions', 'fa-gavel', 'decisions', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(39, 67, 40, 'Annexes', 'fa-file-pdf-o', 'doc-annexe-cncseps', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(40, 67, 41, 'Communiqués', 'fa-bullhorn', 'doc-communique-cncseps', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(41, 68, 42, 'Annexes', 'fa-file-pdf-o', 'doc-annexe-autorisations', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(42, 68, 43, 'Communiqués', 'fa-bullhorn', 'doc-communique-autorisations', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(43, 0, 44, 'Communication', 'fa-bullhorn', '', NULL, '2026-06-10 16:43:49', '2026-06-11 09:06:10'),
(44, 43, 45, 'Flash info', 'fa-bullhorn', 'communiques', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(45, 43, 46, 'Messages reçus', 'fa-envelope', 'messages', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(46, 43, 47, 'Bandeau d\'information', 'fa-television', 'messages-deroulants', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(47, 43, 48, 'Newsletters', 'fa-paper-plane', 'newsletters', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(48, 43, 49, 'Popups', 'fa-window-restore', 'popups', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(49, 43, 50, 'Réseaux sociaux', 'fa-share-alt', 'reseaux-sociauxes', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(50, 43, 51, 'Médiathèque', 'fa-photo', 'mediatheques', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(51, 43, 52, 'FAQ', 'fa-question-circle', 'faqs', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(52, 43, 53, 'Liens externes', 'fa-external-link', 'liens-externes', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(53, 0, 54, 'Équipe & RH', 'fa-users', '', NULL, '2026-06-10 16:43:49', '2026-06-11 09:06:10'),
(54, 53, 55, 'Équipe', 'fa-user', 'equipes', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(55, 53, 56, 'Fonctions', 'fa-briefcase', 'fonctions', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(56, 53, 57, 'Utilisateurs (annuaire)', 'fa-address-book-o', 'utilisateurs', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(57, 0, 58, 'Demandes & RDV', 'fa-inbox', '', NULL, '2026-06-10 16:43:49', '2026-06-11 09:06:10'),
(58, 57, 59, 'Demandes', 'fa-inbox', 'demandes', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(59, 57, 60, 'Types de demande', 'fa-tags', 'type-demandes', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(60, 57, 61, 'Rendez-vous', 'fa-calendar-check-o', 'rendez-vous', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(61, 57, 62, 'Réaffectations', 'fa-exchange', 'reaffectations', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(62, 0, 63, 'Partenaires & Abonnés', 'fa-handshake-o', '', NULL, '2026-06-10 16:43:49', '2026-06-11 09:06:10'),
(63, 62, 64, 'Partenaires', 'fa-handshake-o', 'partenaires', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(64, 62, 65, 'Abonnés newsletter', 'fa-users', 'souscripteurs', NULL, '2026-06-10 16:43:49', '2026-11-24 14:24:29'),
(65, 8, 17, 'Carrousel (Accueil)', 'fa-images', 'carrousels', NULL, '2026-06-10 17:38:06', '2026-11-24 14:24:29'),
(66, 8, 17, 'Textes, icônes et liens du site', 'fa-font', 'textes-accueil', NULL, '2026-11-10 16:15:32', '2026-11-24 14:24:29'),
(67, 34, 40, 'CNCSEP', 'fa-gavel', '', NULL, '2026-11-16 16:00:37', '2026-11-16 16:00:37'),
(68, 34, 44, 'Autorisations d\'exercer', 'fa-id-card-o', '', NULL, '2026-11-16 16:00:37', '2026-11-16 16:00:37');

-- --------------------------------------------------------

--
-- Structure de la table `admin_operation_log`
--

DROP TABLE IF EXISTS `admin_operation_log`;
CREATE TABLE IF NOT EXISTS `admin_operation_log` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `path` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `method` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `input` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admin_operation_log_user_id_index` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=1038 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin_operation_log`
--

INSERT INTO `admin_operation_log` (`id`, `user_id`, `path`, `method`, `ip`, `input`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-06-10 15:50:49', '2026-06-10 15:50:49'),
(2, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 15:51:08', '2026-06-10 15:51:08'),
(3, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 15:51:10', '2026-06-10 15:51:10'),
(4, 1, 'admin/etablissements/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 15:51:17', '2026-06-10 15:51:17'),
(5, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:34:30', '2026-06-10 16:34:30'),
(6, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-06-10 16:34:33', '2026-06-10 16:34:33'),
(7, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:34:43', '2026-06-10 16:34:43'),
(8, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:34:49', '2026-06-10 16:34:49'),
(9, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:35:18', '2026-06-10 16:35:18'),
(10, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-06-10 16:35:27', '2026-06-10 16:35:27'),
(11, 1, 'admin/communiques/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:35:32', '2026-06-10 16:35:32'),
(12, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:37:00', '2026-06-10 16:37:00'),
(13, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:37:16', '2026-06-10 16:37:16'),
(14, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:37:35', '2026-06-10 16:37:35'),
(15, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:37:40', '2026-06-10 16:37:40'),
(16, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-06-10 16:44:51', '2026-06-10 16:44:51'),
(17, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:45:06', '2026-06-10 16:45:06'),
(18, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:45:18', '2026-06-10 16:45:18'),
(19, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:49:37', '2026-06-10 16:49:37'),
(20, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:49:42', '2026-06-10 16:49:42'),
(21, 1, 'admin/caroussels/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 16:49:47', '2026-06-10 16:49:47'),
(22, 1, 'admin/caroussels/1', 'PUT', '127.0.0.1', '{\"titre\":\"Excellence dans l\'enseignement technique\",\"description\":\"La DEEP au service des \\u00e9tablissements priv\\u00e9s\",\"lien_action\":\"#\",\"ordre\":\"1\",\"_token\":\"QmMSfConeuAmeuQSikjmjMmIjod3W4HtEPwHYJpj\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/caroussels\"}', '2026-06-10 16:59:07', '2026-06-10 16:59:07'),
(23, 1, 'admin/caroussels', 'GET', '127.0.0.1', '[]', '2026-06-10 16:59:07', '2026-06-10 16:59:07'),
(24, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:08:59', '2026-06-10 17:08:59'),
(25, 1, 'admin/type-rapports', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:09:14', '2026-06-10 17:09:14'),
(26, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:09:28', '2026-06-10 17:09:28'),
(27, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:09:43', '2026-06-10 17:09:43'),
(28, 1, 'admin/popups', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:09:49', '2026-06-10 17:09:49'),
(29, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:09:56', '2026-06-10 17:09:56'),
(30, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:10:04', '2026-06-10 17:10:04'),
(31, 1, 'admin/caroussels', 'GET', '127.0.0.1', '[]', '2026-06-10 17:11:16', '2026-06-10 17:11:16'),
(32, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:11:29', '2026-06-10 17:11:29'),
(33, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:12:10', '2026-06-10 17:12:10'),
(34, 1, 'admin/statistiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:12:14', '2026-06-10 17:12:14'),
(35, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:12:17', '2026-06-10 17:12:17'),
(36, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:12:23', '2026-06-10 17:12:23'),
(37, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:12:25', '2026-06-10 17:12:25'),
(38, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:12:30', '2026-06-10 17:12:30'),
(39, 1, 'admin/actualites/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:12:40', '2026-06-10 17:12:40'),
(40, 1, 'admin/actualites/1', 'PUT', '127.0.0.1', '{\"titre\":\"La DEEP lance sa nouvelle plateforme en ligne\",\"description\":\"Une plateforme moderne pour faciliter les d\\u00e9marches administratives.\",\"contenu\":\"La Direction de l\'Enseignement et de l\'\\u00c9valuation P\\u00e9dagogique met \\u00e0 disposition une nouvelle plateforme en ligne permettant aux \\u00e9tablissements de soumettre leurs demandes.\",\"image_url\":\"images\\/0d512b017a11f5d2a0b4e953273beba1.jpg\",\"date_publication\":\"2026-06-09\",\"_token\":\"QmMSfConeuAmeuQSikjmjMmIjod3W4HtEPwHYJpj\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/actualites\"}', '2026-06-10 17:12:50', '2026-06-10 17:12:50'),
(41, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-06-10 17:12:50', '2026-06-10 17:12:50'),
(42, 1, 'admin/actualites/3/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:13:04', '2026-06-10 17:13:04'),
(43, 1, 'admin/actualites/3', 'PUT', '127.0.0.1', '{\"titre\":\"Nouvelles fili\\u00e8res agr\\u00e9\\u00e9es pour la rentr\\u00e9e\",\"description\":\"Plusieurs nouvelles fili\\u00e8res techniques ont \\u00e9t\\u00e9 agr\\u00e9\\u00e9es.\",\"contenu\":\"La DEEP a proc\\u00e9d\\u00e9 \\u00e0 l\'agr\\u00e9ment de nouvelles fili\\u00e8res techniques r\\u00e9pondant aux besoins du march\\u00e9 de l\'emploi.\",\"image_url\":\"images\\/bcd60713aefabaa4a2fdecc75a12edd6.jpg\",\"date_publication\":\"2026-05-29\",\"_token\":\"QmMSfConeuAmeuQSikjmjMmIjod3W4HtEPwHYJpj\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/actualites\"}', '2026-06-10 17:14:50', '2026-06-10 17:14:50'),
(44, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-06-10 17:14:50', '2026-06-10 17:14:50'),
(45, 1, 'admin/actualites/3/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:15:52', '2026-06-10 17:15:52'),
(46, 1, 'admin/actualites/3', 'PUT', '127.0.0.1', '{\"titre\":\"Nouvelles fili\\u00e8res agr\\u00e9\\u00e9es pour la rentr\\u00e9e\",\"description\":\"Plusieurs nouvelles fili\\u00e8res techniques ont \\u00e9t\\u00e9 agr\\u00e9\\u00e9es.\",\"contenu\":\"La DEEP a proc\\u00e9d\\u00e9 \\u00e0 l\'agr\\u00e9ment de nouvelles fili\\u00e8res techniques r\\u00e9pondant aux besoins du march\\u00e9 de l\'emploi.\",\"image_url\":\"images\\/bcd60713aefabaa4a2fdecc75a12edd6.jpg\",\"date_publication\":\"2026-05-29\",\"_token\":\"QmMSfConeuAmeuQSikjmjMmIjod3W4HtEPwHYJpj\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/actualites\"}', '2026-06-10 17:17:42', '2026-06-10 17:17:42'),
(47, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-06-10 17:17:42', '2026-06-10 17:17:42'),
(48, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:18:17', '2026-06-10 17:18:17'),
(49, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:18:22', '2026-06-10 17:18:22'),
(50, 1, 'admin/statistiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:18:42', '2026-06-10 17:18:42'),
(51, 1, 'admin/organisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:18:53', '2026-06-10 17:18:53'),
(52, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:18:56', '2026-06-10 17:18:56'),
(53, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:20:32', '2026-06-10 17:20:32'),
(54, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:20:44', '2026-06-10 17:20:44'),
(55, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:20:46', '2026-06-10 17:20:46'),
(56, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:20:52', '2026-06-10 17:20:52'),
(57, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:21:06', '2026-06-10 17:21:06'),
(58, 1, 'admin/domaines', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-10 17:21:21', '2026-06-10 17:21:21'),
(59, 1, 'admin/domaines', 'GET', '127.0.0.1', '[]', '2026-06-10 17:39:01', '2026-06-10 17:39:01'),
(60, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-06-11 08:18:38', '2026-06-11 08:18:38'),
(61, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 08:23:42', '2026-06-11 08:23:42'),
(62, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-06-11 08:23:45', '2026-06-11 08:23:45'),
(63, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-06-11 08:24:12', '2026-06-11 08:24:12'),
(64, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-06-11 08:24:18', '2026-06-11 08:24:18'),
(65, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 08:24:21', '2026-06-11 08:24:21'),
(66, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-06-11 08:24:23', '2026-06-11 08:24:23'),
(67, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 08:27:10', '2026-06-11 08:27:10'),
(68, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-06-11 08:27:11', '2026-06-11 08:27:11'),
(69, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 08:27:18', '2026-06-11 08:27:18'),
(70, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-06-11 08:27:19', '2026-06-11 08:27:19'),
(71, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 08:27:29', '2026-06-11 08:27:29'),
(72, 1, 'admin/auth/menu/60/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 08:27:49', '2026-06-11 08:27:49'),
(73, 1, 'admin/auth/menu/60', 'PUT', '127.0.0.1', '{\"parent_id\":\"57\",\"title\":\"Rendez-vous\",\"icon\":\"fa-calendar-check-o\",\"uri\":\"rendez-vous\",\"roles\":[null],\"permission\":null,\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/menu\"}', '2026-06-11 08:28:19', '2026-06-11 08:28:19'),
(74, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-06-11 08:28:20', '2026-06-11 08:28:20'),
(75, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-06-11 08:53:06', '2026-06-11 08:53:06'),
(76, 1, 'admin/auth/menu/60/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:05:56', '2026-06-11 09:05:56'),
(77, 1, 'admin/auth/menu/60', 'PUT', '127.0.0.1', '{\"parent_id\":\"57\",\"title\":\"Rendez-vous\",\"icon\":\"fa-calendar-check-o\",\"uri\":\"rendez-vouses\",\"roles\":[null],\"permission\":null,\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/menu\"}', '2026-06-11 09:06:05', '2026-06-11 09:06:05'),
(78, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-06-11 09:06:05', '2026-06-11 09:06:05'),
(79, 1, 'admin/auth/menu', 'POST', '127.0.0.1', '{\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_order\":\"[{\\\"id\\\":1},{\\\"id\\\":2,\\\"children\\\":[{\\\"id\\\":3},{\\\"id\\\":4},{\\\"id\\\":5},{\\\"id\\\":6},{\\\"id\\\":7}]},{\\\"id\\\":8,\\\"children\\\":[{\\\"id\\\":9},{\\\"id\\\":10},{\\\"id\\\":11},{\\\"id\\\":12},{\\\"id\\\":13},{\\\"id\\\":14},{\\\"id\\\":15},{\\\"id\\\":16},{\\\"id\\\":65}]},{\\\"id\\\":17,\\\"children\\\":[{\\\"id\\\":18},{\\\"id\\\":19},{\\\"id\\\":20},{\\\"id\\\":21},{\\\"id\\\":22},{\\\"id\\\":23},{\\\"id\\\":24}]},{\\\"id\\\":25,\\\"children\\\":[{\\\"id\\\":26},{\\\"id\\\":27},{\\\"id\\\":28},{\\\"id\\\":29},{\\\"id\\\":30},{\\\"id\\\":31},{\\\"id\\\":32},{\\\"id\\\":33}]},{\\\"id\\\":34,\\\"children\\\":[{\\\"id\\\":35},{\\\"id\\\":36},{\\\"id\\\":37},{\\\"id\\\":38},{\\\"id\\\":39},{\\\"id\\\":40},{\\\"id\\\":41},{\\\"id\\\":42}]},{\\\"id\\\":43,\\\"children\\\":[{\\\"id\\\":44},{\\\"id\\\":45},{\\\"id\\\":46},{\\\"id\\\":47},{\\\"id\\\":48},{\\\"id\\\":49},{\\\"id\\\":50},{\\\"id\\\":51},{\\\"id\\\":52}]},{\\\"id\\\":53,\\\"children\\\":[{\\\"id\\\":54},{\\\"id\\\":55},{\\\"id\\\":56}]},{\\\"id\\\":57,\\\"children\\\":[{\\\"id\\\":58},{\\\"id\\\":59},{\\\"id\\\":60},{\\\"id\\\":61}]},{\\\"id\\\":62,\\\"children\\\":[{\\\"id\\\":63},{\\\"id\\\":64}]}]\"}', '2026-06-11 09:06:10', '2026-06-11 09:06:10'),
(80, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:06:11', '2026-06-11 09:06:11'),
(81, 1, 'admin/auth/menu', 'POST', '127.0.0.1', '{\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_order\":\"[{\\\"id\\\":1},{\\\"id\\\":2,\\\"children\\\":[{\\\"id\\\":3},{\\\"id\\\":4},{\\\"id\\\":5},{\\\"id\\\":6},{\\\"id\\\":7}]},{\\\"id\\\":8,\\\"children\\\":[{\\\"id\\\":9},{\\\"id\\\":10},{\\\"id\\\":11},{\\\"id\\\":12},{\\\"id\\\":13},{\\\"id\\\":14},{\\\"id\\\":15},{\\\"id\\\":16},{\\\"id\\\":65}]},{\\\"id\\\":17,\\\"children\\\":[{\\\"id\\\":18},{\\\"id\\\":19},{\\\"id\\\":20},{\\\"id\\\":21},{\\\"id\\\":22},{\\\"id\\\":23},{\\\"id\\\":24}]},{\\\"id\\\":25,\\\"children\\\":[{\\\"id\\\":26},{\\\"id\\\":27},{\\\"id\\\":28},{\\\"id\\\":29},{\\\"id\\\":30},{\\\"id\\\":31},{\\\"id\\\":32},{\\\"id\\\":33}]},{\\\"id\\\":34,\\\"children\\\":[{\\\"id\\\":35},{\\\"id\\\":36},{\\\"id\\\":37},{\\\"id\\\":38},{\\\"id\\\":39},{\\\"id\\\":40},{\\\"id\\\":41},{\\\"id\\\":42}]},{\\\"id\\\":43,\\\"children\\\":[{\\\"id\\\":44},{\\\"id\\\":45},{\\\"id\\\":46},{\\\"id\\\":47},{\\\"id\\\":48},{\\\"id\\\":49},{\\\"id\\\":50},{\\\"id\\\":51},{\\\"id\\\":52}]},{\\\"id\\\":53,\\\"children\\\":[{\\\"id\\\":54},{\\\"id\\\":55},{\\\"id\\\":56}]},{\\\"id\\\":57,\\\"children\\\":[{\\\"id\\\":58},{\\\"id\\\":59},{\\\"id\\\":60},{\\\"id\\\":61}]},{\\\"id\\\":62,\\\"children\\\":[{\\\"id\\\":63},{\\\"id\\\":64}]}]\"}', '2026-06-11 09:06:16', '2026-06-11 09:06:16'),
(82, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:06:17', '2026-06-11 09:06:17'),
(83, 1, 'admin/auth/menu', 'POST', '127.0.0.1', '{\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_order\":\"[{\\\"id\\\":1},{\\\"id\\\":2,\\\"children\\\":[{\\\"id\\\":3},{\\\"id\\\":4},{\\\"id\\\":5},{\\\"id\\\":6},{\\\"id\\\":7}]},{\\\"id\\\":8,\\\"children\\\":[{\\\"id\\\":9},{\\\"id\\\":10},{\\\"id\\\":11},{\\\"id\\\":12},{\\\"id\\\":13},{\\\"id\\\":14},{\\\"id\\\":15},{\\\"id\\\":16},{\\\"id\\\":65}]},{\\\"id\\\":17,\\\"children\\\":[{\\\"id\\\":18},{\\\"id\\\":19},{\\\"id\\\":20},{\\\"id\\\":21},{\\\"id\\\":22},{\\\"id\\\":23},{\\\"id\\\":24}]},{\\\"id\\\":25,\\\"children\\\":[{\\\"id\\\":26},{\\\"id\\\":27},{\\\"id\\\":28},{\\\"id\\\":29},{\\\"id\\\":30},{\\\"id\\\":31},{\\\"id\\\":32},{\\\"id\\\":33}]},{\\\"id\\\":34,\\\"children\\\":[{\\\"id\\\":35},{\\\"id\\\":36},{\\\"id\\\":37},{\\\"id\\\":38},{\\\"id\\\":39},{\\\"id\\\":40},{\\\"id\\\":41},{\\\"id\\\":42}]},{\\\"id\\\":43,\\\"children\\\":[{\\\"id\\\":44},{\\\"id\\\":45},{\\\"id\\\":46},{\\\"id\\\":47},{\\\"id\\\":48},{\\\"id\\\":49},{\\\"id\\\":50},{\\\"id\\\":51},{\\\"id\\\":52}]},{\\\"id\\\":53,\\\"children\\\":[{\\\"id\\\":54},{\\\"id\\\":55},{\\\"id\\\":56}]},{\\\"id\\\":57,\\\"children\\\":[{\\\"id\\\":58},{\\\"id\\\":59},{\\\"id\\\":60},{\\\"id\\\":61}]},{\\\"id\\\":62,\\\"children\\\":[{\\\"id\\\":63},{\\\"id\\\":64}]}]\"}', '2026-06-11 09:06:40', '2026-06-11 09:06:40'),
(84, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:06:41', '2026-06-11 09:06:41'),
(85, 1, 'admin/auth/menu', 'POST', '127.0.0.1', '{\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_order\":\"[{\\\"id\\\":1},{\\\"id\\\":2,\\\"children\\\":[{\\\"id\\\":3},{\\\"id\\\":4},{\\\"id\\\":5},{\\\"id\\\":6},{\\\"id\\\":7}]},{\\\"id\\\":8,\\\"children\\\":[{\\\"id\\\":9},{\\\"id\\\":10},{\\\"id\\\":11},{\\\"id\\\":12},{\\\"id\\\":13},{\\\"id\\\":14},{\\\"id\\\":15},{\\\"id\\\":16},{\\\"id\\\":65}]},{\\\"id\\\":17,\\\"children\\\":[{\\\"id\\\":18},{\\\"id\\\":19},{\\\"id\\\":20},{\\\"id\\\":21},{\\\"id\\\":22},{\\\"id\\\":23},{\\\"id\\\":24}]},{\\\"id\\\":25,\\\"children\\\":[{\\\"id\\\":26},{\\\"id\\\":27},{\\\"id\\\":28},{\\\"id\\\":29},{\\\"id\\\":30},{\\\"id\\\":31},{\\\"id\\\":32},{\\\"id\\\":33}]},{\\\"id\\\":34,\\\"children\\\":[{\\\"id\\\":35},{\\\"id\\\":36},{\\\"id\\\":37},{\\\"id\\\":38},{\\\"id\\\":39},{\\\"id\\\":40},{\\\"id\\\":41},{\\\"id\\\":42}]},{\\\"id\\\":43,\\\"children\\\":[{\\\"id\\\":44},{\\\"id\\\":45},{\\\"id\\\":46},{\\\"id\\\":47},{\\\"id\\\":48},{\\\"id\\\":49},{\\\"id\\\":50},{\\\"id\\\":51},{\\\"id\\\":52}]},{\\\"id\\\":53,\\\"children\\\":[{\\\"id\\\":54},{\\\"id\\\":55},{\\\"id\\\":56}]},{\\\"id\\\":57,\\\"children\\\":[{\\\"id\\\":58},{\\\"id\\\":59},{\\\"id\\\":60},{\\\"id\\\":61}]},{\\\"id\\\":62,\\\"children\\\":[{\\\"id\\\":63},{\\\"id\\\":64}]}]\"}', '2026-06-11 09:06:52', '2026-06-11 09:06:52'),
(86, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:06:52', '2026-06-11 09:06:52'),
(87, 1, 'admin/auth/menu', 'POST', '127.0.0.1', '{\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_order\":\"[{\\\"id\\\":1},{\\\"id\\\":2,\\\"children\\\":[{\\\"id\\\":3},{\\\"id\\\":4},{\\\"id\\\":5},{\\\"id\\\":6},{\\\"id\\\":7}]},{\\\"id\\\":8,\\\"children\\\":[{\\\"id\\\":9},{\\\"id\\\":10},{\\\"id\\\":11},{\\\"id\\\":12},{\\\"id\\\":13},{\\\"id\\\":14},{\\\"id\\\":15},{\\\"id\\\":16},{\\\"id\\\":65}]},{\\\"id\\\":17,\\\"children\\\":[{\\\"id\\\":18},{\\\"id\\\":19},{\\\"id\\\":20},{\\\"id\\\":21},{\\\"id\\\":22},{\\\"id\\\":23},{\\\"id\\\":24}]},{\\\"id\\\":25,\\\"children\\\":[{\\\"id\\\":26},{\\\"id\\\":27},{\\\"id\\\":28},{\\\"id\\\":29},{\\\"id\\\":30},{\\\"id\\\":31},{\\\"id\\\":32},{\\\"id\\\":33}]},{\\\"id\\\":34,\\\"children\\\":[{\\\"id\\\":35},{\\\"id\\\":36},{\\\"id\\\":37},{\\\"id\\\":38},{\\\"id\\\":39},{\\\"id\\\":40},{\\\"id\\\":41},{\\\"id\\\":42}]},{\\\"id\\\":43,\\\"children\\\":[{\\\"id\\\":44},{\\\"id\\\":45},{\\\"id\\\":46},{\\\"id\\\":47},{\\\"id\\\":48},{\\\"id\\\":49},{\\\"id\\\":50},{\\\"id\\\":51},{\\\"id\\\":52}]},{\\\"id\\\":53,\\\"children\\\":[{\\\"id\\\":54},{\\\"id\\\":55},{\\\"id\\\":56}]},{\\\"id\\\":57,\\\"children\\\":[{\\\"id\\\":58},{\\\"id\\\":59},{\\\"id\\\":60},{\\\"id\\\":61}]},{\\\"id\\\":62,\\\"children\\\":[{\\\"id\\\":63},{\\\"id\\\":64}]}]\"}', '2026-06-11 09:06:56', '2026-06-11 09:06:56'),
(88, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:06:57', '2026-06-11 09:06:57'),
(89, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-06-11 09:06:58', '2026-06-11 09:06:58'),
(90, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-06-11 09:09:48', '2026-06-11 09:09:48'),
(91, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:10:29', '2026-06-11 09:10:29'),
(92, 1, 'admin/auth/menu/60/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:10:38', '2026-06-11 09:10:38'),
(93, 1, 'admin/auth/menu/60', 'PUT', '127.0.0.1', '{\"parent_id\":\"57\",\"title\":\"Rendez-vous\",\"icon\":\"fa-calendar-check-o\",\"uri\":\"rendez-vous\",\"roles\":[null],\"permission\":null,\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/menu\"}', '2026-06-11 09:10:45', '2026-06-11 09:10:45'),
(94, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-06-11 09:10:45', '2026-06-11 09:10:45'),
(95, 1, 'admin/auth/menu', 'POST', '127.0.0.1', '{\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_order\":\"[{\\\"id\\\":1},{\\\"id\\\":2,\\\"children\\\":[{\\\"id\\\":3},{\\\"id\\\":4},{\\\"id\\\":5},{\\\"id\\\":6},{\\\"id\\\":7}]},{\\\"id\\\":8,\\\"children\\\":[{\\\"id\\\":9},{\\\"id\\\":10},{\\\"id\\\":11},{\\\"id\\\":12},{\\\"id\\\":13},{\\\"id\\\":14},{\\\"id\\\":15},{\\\"id\\\":16},{\\\"id\\\":65}]},{\\\"id\\\":17,\\\"children\\\":[{\\\"id\\\":18},{\\\"id\\\":19},{\\\"id\\\":20},{\\\"id\\\":21},{\\\"id\\\":22},{\\\"id\\\":23},{\\\"id\\\":24}]},{\\\"id\\\":25,\\\"children\\\":[{\\\"id\\\":26},{\\\"id\\\":27},{\\\"id\\\":28},{\\\"id\\\":29},{\\\"id\\\":30},{\\\"id\\\":31},{\\\"id\\\":32},{\\\"id\\\":33}]},{\\\"id\\\":34,\\\"children\\\":[{\\\"id\\\":35},{\\\"id\\\":36},{\\\"id\\\":37},{\\\"id\\\":38},{\\\"id\\\":39},{\\\"id\\\":40},{\\\"id\\\":41},{\\\"id\\\":42}]},{\\\"id\\\":43,\\\"children\\\":[{\\\"id\\\":44},{\\\"id\\\":45},{\\\"id\\\":46},{\\\"id\\\":47},{\\\"id\\\":48},{\\\"id\\\":49},{\\\"id\\\":50},{\\\"id\\\":51},{\\\"id\\\":52}]},{\\\"id\\\":53,\\\"children\\\":[{\\\"id\\\":54},{\\\"id\\\":55},{\\\"id\\\":56}]},{\\\"id\\\":57,\\\"children\\\":[{\\\"id\\\":58},{\\\"id\\\":59},{\\\"id\\\":60},{\\\"id\\\":61}]},{\\\"id\\\":62,\\\"children\\\":[{\\\"id\\\":63},{\\\"id\\\":64}]}]\"}', '2026-06-11 09:10:51', '2026-06-11 09:10:51'),
(96, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:10:52', '2026-06-11 09:10:52'),
(97, 1, 'admin/auth/menu', 'POST', '127.0.0.1', '{\"_token\":\"MwkK6QlJVmCctl74D1OM1tckzqGxgOLH8Wu7lUuC\",\"_order\":\"[{\\\"id\\\":1},{\\\"id\\\":2,\\\"children\\\":[{\\\"id\\\":3},{\\\"id\\\":4},{\\\"id\\\":5},{\\\"id\\\":6},{\\\"id\\\":7}]},{\\\"id\\\":8,\\\"children\\\":[{\\\"id\\\":9},{\\\"id\\\":10},{\\\"id\\\":11},{\\\"id\\\":12},{\\\"id\\\":13},{\\\"id\\\":14},{\\\"id\\\":15},{\\\"id\\\":16},{\\\"id\\\":65}]},{\\\"id\\\":17,\\\"children\\\":[{\\\"id\\\":18},{\\\"id\\\":19},{\\\"id\\\":20},{\\\"id\\\":21},{\\\"id\\\":22},{\\\"id\\\":23},{\\\"id\\\":24}]},{\\\"id\\\":25,\\\"children\\\":[{\\\"id\\\":26},{\\\"id\\\":27},{\\\"id\\\":28},{\\\"id\\\":29},{\\\"id\\\":30},{\\\"id\\\":31},{\\\"id\\\":32},{\\\"id\\\":33}]},{\\\"id\\\":34,\\\"children\\\":[{\\\"id\\\":35},{\\\"id\\\":36},{\\\"id\\\":37},{\\\"id\\\":38},{\\\"id\\\":39},{\\\"id\\\":40},{\\\"id\\\":41},{\\\"id\\\":42}]},{\\\"id\\\":43,\\\"children\\\":[{\\\"id\\\":44},{\\\"id\\\":45},{\\\"id\\\":46},{\\\"id\\\":47},{\\\"id\\\":48},{\\\"id\\\":49},{\\\"id\\\":50},{\\\"id\\\":51},{\\\"id\\\":52}]},{\\\"id\\\":53,\\\"children\\\":[{\\\"id\\\":54},{\\\"id\\\":55},{\\\"id\\\":56}]},{\\\"id\\\":57,\\\"children\\\":[{\\\"id\\\":58},{\\\"id\\\":59},{\\\"id\\\":60},{\\\"id\\\":61}]},{\\\"id\\\":62,\\\"children\\\":[{\\\"id\\\":63},{\\\"id\\\":64}]}]\"}', '2026-06-11 09:11:08', '2026-06-11 09:11:08'),
(98, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:11:08', '2026-06-11 09:11:08'),
(99, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:11:15', '2026-06-11 09:11:15'),
(100, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-06-11 09:11:21', '2026-06-11 09:11:21'),
(101, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:11:39', '2026-06-11 09:11:39'),
(102, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:12:28', '2026-06-11 09:12:28'),
(103, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-06-11 09:26:18', '2026-06-11 09:26:18'),
(104, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-06-11 09:45:07', '2026-06-11 09:45:07'),
(105, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-06-11 09:50:24', '2026-06-11 09:50:24'),
(106, 1, 'admin/rendez-vous/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:52:42', '2026-06-11 09:52:42'),
(107, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-06-11 09:54:13', '2026-06-11 09:54:13'),
(108, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-10 11:35:03', '2026-11-10 11:35:03'),
(109, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 11:35:18', '2026-11-10 11:35:18'),
(110, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 11:35:24', '2026-11-10 11:35:24'),
(111, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 11:35:27', '2026-11-10 11:35:27'),
(112, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-10 12:25:57', '2026-11-10 12:25:57'),
(113, 1, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:26:07', '2026-11-10 12:26:07'),
(114, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-10 12:26:12', '2026-11-10 12:26:12'),
(115, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:26:20', '2026-11-10 12:26:20'),
(116, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:29:01', '2026-11-10 12:29:01'),
(117, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-10 12:30:53', '2026-11-10 12:30:53'),
(118, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:30:58', '2026-11-10 12:30:58'),
(119, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:39:36', '2026-11-10 12:39:36'),
(120, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:39:42', '2026-11-10 12:39:42'),
(121, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-10 12:50:27', '2026-11-10 12:50:27'),
(122, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:50:33', '2026-11-10 12:50:33'),
(123, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-10 12:50:34', '2026-11-10 12:50:34'),
(124, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:50:37', '2026-11-10 12:50:37'),
(125, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-10 12:50:37', '2026-11-10 12:50:37'),
(126, 1, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:50:43', '2026-11-10 12:50:43'),
(127, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:50:47', '2026-11-10 12:50:47'),
(128, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-10 12:50:48', '2026-11-10 12:50:48'),
(129, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:50:50', '2026-11-10 12:50:50'),
(130, 1, 'admin/directions-regionales', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:50:54', '2026-11-10 12:50:54'),
(131, 1, 'admin/filieres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:50:56', '2026-11-10 12:50:56'),
(132, 1, 'admin/anneescolaires', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:50:58', '2026-11-10 12:50:58'),
(133, 1, 'admin/etablissement-annees', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:51:01', '2026-11-10 12:51:01'),
(134, 1, 'admin/textes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:51:05', '2026-11-10 12:51:05'),
(135, 1, 'admin/type-textes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:51:09', '2026-11-10 12:51:09'),
(136, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:51:12', '2026-11-10 12:51:12'),
(137, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:51:16', '2026-11-10 12:51:16'),
(138, 1, 'admin/liens-externes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:51:19', '2026-11-10 12:51:19'),
(139, 1, 'admin/equipes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:51:27', '2026-11-10 12:51:27'),
(140, 1, 'admin/equipes/5/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:51:35', '2026-11-10 12:51:35'),
(141, 1, 'admin/equipes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:51:42', '2026-11-10 12:51:42'),
(142, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:58:02', '2026-11-10 12:58:02'),
(143, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:58:14', '2026-11-10 12:58:14'),
(144, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 12:59:16', '2026-11-10 12:59:16'),
(145, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-10 13:01:57', '2026-11-10 13:01:57'),
(146, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:02:01', '2026-11-10 13:02:01'),
(147, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:02:08', '2026-11-10 13:02:08'),
(148, 1, 'admin/directions-regionales', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:02:12', '2026-11-10 13:02:12'),
(149, 1, 'admin/filieres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:02:16', '2026-11-10 13:02:16'),
(150, 1, 'admin/diplomes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:02:23', '2026-11-10 13:02:23'),
(151, 1, 'admin/anneescolaires', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:02:29', '2026-11-10 13:02:29'),
(152, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:02:38', '2026-11-10 13:02:38'),
(153, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:02:45', '2026-11-10 13:02:45'),
(154, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:02:48', '2026-11-10 13:02:48'),
(155, 1, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:16:41', '2026-11-10 13:16:41'),
(156, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-10 13:16:55', '2026-11-10 13:16:55'),
(157, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 13:17:02', '2026-11-10 13:17:02'),
(158, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-10 15:23:57', '2026-11-10 15:23:57'),
(159, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 15:53:35', '2026-11-10 15:53:35'),
(160, 1, 'admin/caroussels', 'GET', '127.0.0.1', '[]', '2026-11-10 15:53:44', '2026-11-10 15:53:44'),
(161, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 15:54:37', '2026-11-10 15:54:37'),
(162, 1, 'admin/carrousels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 15:55:04', '2026-11-10 15:55:04'),
(163, 1, 'admin/carrousels/3/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 15:55:21', '2026-11-10 15:55:21'),
(164, 1, 'admin/carrousels/3', 'PUT', '127.0.0.1', '{\"titre\":\"Documents Administratifs\",\"description\":\"Acc\\u00e9dez \\u00e0 tous les formulaires et documents n\\u00e9cessaires\",\"active\":\"on\",\"_token\":\"4uv83JhKxCDS5ZFvGHtGtX7AVt7C6kL6ufuMclda\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/carrousels\"}', '2026-11-10 16:03:03', '2026-11-10 16:03:03'),
(165, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-10 16:03:03', '2026-11-10 16:03:03'),
(166, 1, 'admin/carrousels/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:03:35', '2026-11-10 16:03:35'),
(167, 1, 'admin/carrousels/1', 'PUT', '127.0.0.1', '{\"titre\":\"Bienvenue sur la plateforme DEEP\",\"description\":\"D\\u00e9couvrez tous nos services et documents pour l\'enseignement priv\\u00e9 en C\\u00f4te d\'Ivoire\",\"active\":\"on\",\"_token\":\"4uv83JhKxCDS5ZFvGHtGtX7AVt7C6kL6ufuMclda\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/carrousels\"}', '2026-11-10 16:03:47', '2026-11-10 16:03:47'),
(168, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-10 16:03:47', '2026-11-10 16:03:47'),
(169, 1, 'admin/carrousels/3/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:04:47', '2026-11-10 16:04:47'),
(170, 1, 'admin/carrousels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:05:02', '2026-11-10 16:05:02'),
(171, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(172, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:15:45', '2026-11-10 16:15:45'),
(173, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-10 16:15:58', '2026-11-10 16:15:58'),
(174, 1, 'admin/textes-accueil/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-10 16:15:59', '2026-11-10 16:15:59'),
(175, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:18:29', '2026-11-10 16:18:29'),
(176, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:18:36', '2026-11-10 16:18:36'),
(177, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:18:40', '2026-11-10 16:18:40'),
(178, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:18:46', '2026-11-10 16:18:46'),
(179, 1, 'admin/statistiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:18:51', '2026-11-10 16:18:51'),
(180, 1, 'admin/auth/login', 'GET', '127.0.0.1', '[]', '2026-11-10 16:19:15', '2026-11-10 16:19:15'),
(181, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-10 16:19:15', '2026-11-10 16:19:15'),
(182, 1, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:19:19', '2026-11-10 16:19:19'),
(183, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-10 16:22:15', '2026-11-10 16:22:15'),
(184, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:22:36', '2026-11-10 16:22:36'),
(185, 1, 'admin/carrousels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:23:09', '2026-11-10 16:23:09'),
(186, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:23:15', '2026-11-10 16:23:15'),
(187, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-10 16:25:29', '2026-11-10 16:25:29'),
(188, 1, 'admin/textes-accueil/create', 'GET', '127.0.0.1', '[]', '2026-11-10 16:25:29', '2026-11-10 16:25:29'),
(189, 1, 'admin/textes-accueil/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-10 16:25:29', '2026-11-10 16:25:29'),
(190, 1, 'admin/textes-accueil/1', 'GET', '127.0.0.1', '[]', '2026-11-10 16:25:30', '2026-11-10 16:25:30'),
(191, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-10 16:27:28', '2026-11-10 16:27:28'),
(192, 1, 'admin/textes-accueil/33/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:27:43', '2026-11-10 16:27:43'),
(193, 1, 'admin/textes-accueil/33', 'PUT', '127.0.0.1', '{\"section\":\"actualites\",\"libelle\":\"Surtitre\",\"valeur\":\"Restez inform\\u00e9s\",\"_token\":\"3FKmrIonTohIqNtaqvhdCGYn3w2XgoNHjxVMgXlX\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/textes-accueil\"}', '2026-11-10 16:28:01', '2026-11-10 16:28:01'),
(194, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-10 16:28:02', '2026-11-10 16:28:02'),
(195, 1, 'admin/carrousels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:37:22', '2026-11-10 16:37:22'),
(196, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:37:28', '2026-11-10 16:37:28'),
(197, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:37:30', '2026-11-10 16:37:30'),
(198, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:43:07', '2026-11-10 16:43:07'),
(199, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:43:21', '2026-11-10 16:43:21'),
(200, 1, 'admin/partenaires', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:47:15', '2026-11-10 16:47:15'),
(201, 1, 'admin/_handle_action_', 'POST', '127.0.0.1', '{\"_key\":\"5\",\"_model\":\"App_Models_Partenaire\",\"_token\":\"3FKmrIonTohIqNtaqvhdCGYn3w2XgoNHjxVMgXlX\",\"_action\":\"Encore_Admin_Grid_Actions_Delete\",\"_input\":\"true\"}', '2026-11-10 16:47:35', '2026-11-10 16:47:35'),
(202, 1, 'admin/partenaires', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:47:35', '2026-11-10 16:47:35'),
(203, 1, 'admin/souscripteurs', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:49:33', '2026-11-10 16:49:33'),
(204, 1, 'admin/demandes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:49:40', '2026-11-10 16:49:40'),
(205, 1, 'admin/type-demandes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:49:57', '2026-11-10 16:49:57'),
(206, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:50:08', '2026-11-10 16:50:08'),
(207, 1, 'admin/demandes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:50:16', '2026-11-10 16:50:16'),
(208, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 16:59:08', '2026-11-10 16:59:08'),
(209, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-11-10 17:00:07', '2026-11-10 17:00:07'),
(210, 1, 'admin/_handle_action_', 'POST', '127.0.0.1', '{\"_key\":\"6\",\"_model\":\"App_Models_RendezVous\",\"_token\":\"3FKmrIonTohIqNtaqvhdCGYn3w2XgoNHjxVMgXlX\",\"_action\":\"Encore_Admin_Grid_Actions_Delete\",\"_input\":\"true\"}', '2026-11-10 17:00:26', '2026-11-10 17:00:26'),
(211, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 17:00:26', '2026-11-10 17:00:26'),
(212, 1, 'admin/demandes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 17:00:38', '2026-11-10 17:00:38'),
(213, 1, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-10 17:14:18', '2026-11-10 17:14:18'),
(214, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-16 12:01:01', '2026-11-16 12:01:01'),
(215, 1, 'admin/faqs', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:01:52', '2026-11-16 12:01:52'),
(216, 1, 'admin/faqs', 'GET', '127.0.0.1', '[]', '2026-11-16 12:02:09', '2026-11-16 12:02:09'),
(217, 1, 'admin/faqs', 'GET', '127.0.0.1', '[]', '2026-11-16 12:19:39', '2026-11-16 12:19:39'),
(218, 1, 'admin/newsletters', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:20:11', '2026-11-16 12:20:11'),
(219, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:21:00', '2026-11-16 12:21:00'),
(220, 1, 'admin/parametres/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:21:08', '2026-11-16 12:21:08'),
(221, 1, 'admin/auth/login', 'GET', '127.0.0.1', '[]', '2026-11-16 12:22:22', '2026-11-16 12:22:22'),
(222, 1, 'admin/parametres/1', 'PUT', '127.0.0.1', '{\"mot_du_directeur\":\"Bienvenue sur la plateforme officielle de la DEEP. Notre engagement est de garantir un enseignement technique et professionnel de qualit\\u00e9.\",\"qui_somme_nous\":\"La DEEP est la structure en charge du suivi et du contr\\u00f4le des \\u00e9tablissements d\'enseignement technique et professionnel priv\\u00e9s.\",\"histoires\":\"Cr\\u00e9\\u00e9e pour accompagner le d\\u00e9veloppement de l\'enseignement technique priv\\u00e9, la DEEP \\u0153uvre depuis plusieurs ann\\u00e9es \\u00e0 la professionnalisation du secteur.\",\"a_propos\":\"La DEEP veille au respect des normes p\\u00e9dagogiques et administratives par les \\u00e9tablissements priv\\u00e9s sous sa tutelle.\",\"contacts\":\"Abidjan, Plateau - Tour Administrative\",\"lien_video\":\"https:\\/\\/www.youtube.com\\/@METFPA_D.E.E.P\",\"localisation\":\"Abidjan, C\\u00f4te d\'Ivoire\",\"email\":\"contact@deep.gouv.ci\",\"telephone\":\"+225 27 20 21 22 23\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/parametres\"}', '2026-11-16 12:22:47', '2026-11-16 12:22:47'),
(223, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-16 12:22:48', '2026-11-16 12:22:48'),
(224, 1, 'admin/parametres/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:25:07', '2026-11-16 12:25:07'),
(225, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:25:49', '2026-11-16 12:25:49'),
(226, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:25:58', '2026-11-16 12:25:58'),
(227, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:52:37', '2026-11-16 12:52:37'),
(228, 1, 'admin/caroussels/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:52:49', '2026-11-16 12:52:49'),
(229, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:53:55', '2026-11-16 12:53:55'),
(230, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:54:05', '2026-11-16 12:54:05'),
(231, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:54:15', '2026-11-16 12:54:15'),
(232, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:55:01', '2026-11-16 12:55:01'),
(233, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:55:09', '2026-11-16 12:55:09'),
(234, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:55:55', '2026-11-16 12:55:55'),
(235, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:56:03', '2026-11-16 12:56:03'),
(236, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 12:58:24', '2026-11-16 12:58:24'),
(237, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:02:01', '2026-11-16 13:02:01'),
(238, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:04:09', '2026-11-16 13:04:09'),
(239, 1, 'admin/diplomes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:04:19', '2026-11-16 13:04:19'),
(240, 1, 'admin/partenaires', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:04:42', '2026-11-16 13:04:42'),
(241, 1, 'admin/souscripteurs', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:06:38', '2026-11-16 13:06:38'),
(242, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:07:21', '2026-11-16 13:07:21'),
(243, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:07:29', '2026-11-16 13:07:29'),
(244, 1, 'admin/domaines', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:07:37', '2026-11-16 13:07:37'),
(245, 1, 'admin/domaines/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:08:00', '2026-11-16 13:08:00'),
(246, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:22:18', '2026-11-16 13:22:18'),
(247, 1, 'admin/carrousels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 13:22:28', '2026-11-16 13:22:28'),
(248, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:32', '2026-11-16 13:35:32'),
(249, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:33', '2026-11-16 13:35:33'),
(250, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:33', '2026-11-16 13:35:33'),
(251, 1, 'admin/equipes', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:33', '2026-11-16 13:35:33'),
(252, 1, 'admin/popups', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:33', '2026-11-16 13:35:33'),
(253, 1, 'admin/concours', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:33', '2026-11-16 13:35:33'),
(254, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:34', '2026-11-16 13:35:34'),
(255, 1, 'admin/statistiques', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:34', '2026-11-16 13:35:34'),
(256, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:34', '2026-11-16 13:35:34'),
(257, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:34', '2026-11-16 13:35:34'),
(258, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:34', '2026-11-16 13:35:34'),
(259, 1, 'admin/partenaires', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:34', '2026-11-16 13:35:34'),
(260, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:34', '2026-11-16 13:35:34'),
(261, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:34', '2026-11-16 13:35:34'),
(262, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:39', '2026-11-16 13:35:39'),
(263, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:40', '2026-11-16 13:35:40'),
(264, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:40', '2026-11-16 13:35:40'),
(265, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-16 13:35:40', '2026-11-16 13:35:40'),
(266, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-16 13:53:41', '2026-11-16 13:53:41'),
(267, 1, 'admin/domaines', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:00:27', '2026-11-16 14:00:27'),
(268, 1, 'admin/domaines', 'GET', '127.0.0.1', '[]', '2026-11-16 14:02:33', '2026-11-16 14:02:33'),
(269, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:03:08', '2026-11-16 14:03:08'),
(270, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:40', '2026-11-16 14:16:40'),
(271, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:40', '2026-11-16 14:16:40'),
(272, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:40', '2026-11-16 14:16:40'),
(273, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:40', '2026-11-16 14:16:40'),
(274, 1, 'admin/equipes', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:40', '2026-11-16 14:16:40'),
(275, 1, 'admin/popups', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:41', '2026-11-16 14:16:41'),
(276, 1, 'admin/concours', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:41', '2026-11-16 14:16:41'),
(277, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:41', '2026-11-16 14:16:41'),
(278, 1, 'admin/statistiques', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:41', '2026-11-16 14:16:41'),
(279, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:41', '2026-11-16 14:16:41'),
(280, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:41', '2026-11-16 14:16:41'),
(281, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:41', '2026-11-16 14:16:41'),
(282, 1, 'admin/partenaires', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:41', '2026-11-16 14:16:41'),
(283, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:41', '2026-11-16 14:16:41'),
(284, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 14:16:42', '2026-11-16 14:16:42'),
(285, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-16 14:19:04', '2026-11-16 14:19:04'),
(286, 1, 'admin/domaines', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:19:20', '2026-11-16 14:19:20'),
(287, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:19:33', '2026-11-16 14:19:33'),
(288, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:19:38', '2026-11-16 14:19:38'),
(289, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:19:40', '2026-11-16 14:19:40'),
(290, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-16 14:38:07', '2026-11-16 14:38:07'),
(291, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-16 14:38:12', '2026-11-16 14:38:12'),
(292, 1, 'admin/activites/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:38:26', '2026-11-16 14:38:26'),
(293, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:38:38', '2026-11-16 14:38:38'),
(294, 1, 'admin/activites/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:38:41', '2026-11-16 14:38:41'),
(295, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:39:13', '2026-11-16 14:39:13'),
(296, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:39:14', '2026-11-16 14:39:14'),
(297, 1, 'admin/statistiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:39:16', '2026-11-16 14:39:16'),
(298, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:40:12', '2026-11-16 14:40:12'),
(299, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:40:46', '2026-11-16 14:40:46'),
(300, 1, 'admin/activites/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:42:36', '2026-11-16 14:42:36'),
(301, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:42:52', '2026-11-16 14:42:52'),
(302, 1, 'admin/missions/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:42:57', '2026-11-16 14:42:57');
INSERT INTO `admin_operation_log` (`id`, `user_id`, `path`, `method`, `ip`, `input`, `created_at`, `updated_at`) VALUES
(303, 1, 'admin/missions/1', 'PUT', '127.0.0.1', '{\"titre\":\"Former des techniciens comp\\u00e9tents\",\"description\":\"Assurer une formation technique et professionnelle de qualit\\u00e9.\",\"created_by\":\"2026-11-16 14:42:57\",\"updated_by\":\"2026-11-16 14:42:57\",\"deleted_by\":\"2026-11-16 14:42:57\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/missions\"}', '2026-11-16 14:44:55', '2026-11-16 14:44:55'),
(304, 1, 'admin/missions/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-16 14:44:55', '2026-11-16 14:44:55'),
(305, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:57', '2026-11-16 14:45:57'),
(306, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:58', '2026-11-16 14:45:58'),
(307, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:58', '2026-11-16 14:45:58'),
(308, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:58', '2026-11-16 14:45:58'),
(309, 1, 'admin/equipes', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:58', '2026-11-16 14:45:58'),
(310, 1, 'admin/popups', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:58', '2026-11-16 14:45:58'),
(311, 1, 'admin/concours', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:58', '2026-11-16 14:45:58'),
(312, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:58', '2026-11-16 14:45:58'),
(313, 1, 'admin/statistiques', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:59', '2026-11-16 14:45:59'),
(314, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:59', '2026-11-16 14:45:59'),
(315, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:59', '2026-11-16 14:45:59'),
(316, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:59', '2026-11-16 14:45:59'),
(317, 1, 'admin/partenaires', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:59', '2026-11-16 14:45:59'),
(318, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-16 14:45:59', '2026-11-16 14:45:59'),
(319, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 14:46:00', '2026-11-16 14:46:00'),
(320, 1, 'admin/missions/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-16 14:46:47', '2026-11-16 14:46:47'),
(321, 1, 'admin/missions/1', 'PUT', '127.0.0.1', '{\"titre\":\"Former des techniciens comp\\u00e9tents\",\"description\":\"Assurer une formation technique et professionnelle de qualit\\u00e9.\",\"created_by\":\"2026-11-16 14:46:47\",\"updated_by\":\"2026-11-16 14:46:47\",\"deleted_by\":\"2026-11-16 14:46:47\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\"}', '2026-11-16 14:46:55', '2026-11-16 14:46:55'),
(322, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-16 14:46:55', '2026-11-16 14:46:55'),
(323, 1, 'admin/missions/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:47:07', '2026-11-16 14:47:07'),
(324, 1, 'admin/missions/2', 'PUT', '127.0.0.1', '{\"titre\":\"Contr\\u00f4ler la qualit\\u00e9 de l\'enseignement priv\\u00e9\",\"description\":\"Veiller au respect des normes p\\u00e9dagogiques par les \\u00e9tablissements priv\\u00e9s.\",\"created_by\":\"2026-11-16 14:47:07\",\"updated_by\":\"2026-11-16 14:47:07\",\"deleted_by\":\"2026-11-16 14:47:07\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/missions\"}', '2026-11-16 14:47:20', '2026-11-16 14:47:20'),
(325, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-16 14:47:20', '2026-11-16 14:47:20'),
(326, 1, 'admin/missions/3/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:47:25', '2026-11-16 14:47:25'),
(327, 1, 'admin/missions/3', 'PUT', '127.0.0.1', '{\"titre\":\"Accompagner les \\u00e9tablissements\",\"description\":\"Apporter un appui technique et administratif aux \\u00e9tablissements priv\\u00e9s.\",\"created_by\":\"2026-11-16 14:47:25\",\"updated_by\":\"2026-11-16 14:47:25\",\"deleted_by\":\"2026-11-16 14:47:25\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/missions\"}', '2026-11-16 14:47:57', '2026-11-16 14:47:57'),
(328, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-16 14:47:57', '2026-11-16 14:47:57'),
(329, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:48:47', '2026-11-16 14:48:47'),
(330, 1, 'admin/activites/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:48:51', '2026-11-16 14:48:51'),
(331, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:51:12', '2026-11-16 14:51:12'),
(332, 1, 'admin/textes-accueil/120/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:51:45', '2026-11-16 14:51:45'),
(333, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:52:04', '2026-11-16 14:52:04'),
(334, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:52:05', '2026-11-16 14:52:05'),
(335, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:52:10', '2026-11-16 14:52:10'),
(336, 1, 'admin/activites/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:52:15', '2026-11-16 14:52:15'),
(337, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:55:02', '2026-11-16 14:55:02'),
(338, 1, 'admin/reseaux-sociauxes/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:56:47', '2026-11-16 14:56:47'),
(339, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:56:54', '2026-11-16 14:56:54'),
(340, 1, 'admin/_handle_action_', 'POST', '127.0.0.1', '{\"_key\":\"3\",\"_model\":\"App_Models_ReseauxSociaux\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_action\":\"Encore_Admin_Grid_Actions_Delete\",\"_input\":\"true\"}', '2026-11-16 14:57:09', '2026-11-16 14:57:09'),
(341, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:57:09', '2026-11-16 14:57:09'),
(342, 1, 'admin/_handle_action_', 'POST', '127.0.0.1', '{\"_key\":\"2\",\"_model\":\"App_Models_ReseauxSociaux\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_action\":\"Encore_Admin_Grid_Actions_Delete\",\"_input\":\"true\"}', '2026-11-16 14:57:22', '2026-11-16 14:57:22'),
(343, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:57:22', '2026-11-16 14:57:22'),
(344, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\",\"_export_\":\"all\"}', '2026-11-16 14:57:37', '2026-11-16 14:57:37'),
(345, 1, 'admin/messages', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:57:51', '2026-11-16 14:57:51'),
(346, 1, 'admin/messages-deroulants', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:57:58', '2026-11-16 14:57:58'),
(347, 1, 'admin/newsletters', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:58:05', '2026-11-16 14:58:05'),
(348, 1, 'admin/popups', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:58:08', '2026-11-16 14:58:08'),
(349, 1, 'admin/popups/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 14:58:19', '2026-11-16 14:58:19'),
(350, 1, 'admin/popups/1', 'PUT', '127.0.0.1', '{\"titre\":\"Bienvenue sur la plateforme DEEP\",\"message\":\"D\\u00e9couvrez nos nouveaux services en ligne pour simplifier vos d\\u00e9marches administratives.\",\"boutton_texte\":\"D\\u00e9couvrir\",\"button_lien\":\"#\",\"date_debut\":\"2026-06-09\",\"date_fin\":\"2026-07-10\",\"est_actif\":\"on\",\"created_by\":null,\"updated_by\":null,\"deleted_by\":null,\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/popups\"}', '2026-11-16 14:59:41', '2026-11-16 14:59:41'),
(351, 1, 'admin/popups', 'GET', '127.0.0.1', '[]', '2026-11-16 14:59:41', '2026-11-16 14:59:41'),
(352, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:00:14', '2026-11-16 15:00:14'),
(353, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:00:17', '2026-11-16 15:00:17'),
(354, 1, 'admin/mediatheques/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:00:23', '2026-11-16 15:00:23'),
(355, 1, 'admin/faqs', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:02:16', '2026-11-16 15:02:16'),
(356, 1, 'admin/liens-externes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:02:21', '2026-11-16 15:02:21'),
(357, 1, 'admin/messages-deroulants', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:02:44', '2026-11-16 15:02:44'),
(358, 1, 'admin/newsletters', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:03:44', '2026-11-16 15:03:44'),
(359, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:03:51', '2026-11-16 15:03:51'),
(360, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:04:16', '2026-11-16 15:04:16'),
(361, 1, 'admin/activites/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:04:20', '2026-11-16 15:04:20'),
(362, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:04:41', '2026-11-16 15:04:41'),
(363, 1, 'admin/actualites/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:04:54', '2026-11-16 15:04:54'),
(364, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:05:19', '2026-11-16 15:05:19'),
(365, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:05:32', '2026-11-16 15:05:32'),
(366, 1, 'admin/statistiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:05:39', '2026-11-16 15:05:39'),
(367, 1, 'admin/statistiques/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:05:49', '2026-11-16 15:05:49'),
(368, 1, 'admin/statistiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:06:10', '2026-11-16 15:06:10'),
(369, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:07:14', '2026-11-16 15:07:14'),
(370, 1, 'admin/organisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:07:16', '2026-11-16 15:07:16'),
(371, 1, 'admin/organisations/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:07:23', '2026-11-16 15:07:23'),
(372, 1, 'admin/organisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:07:29', '2026-11-16 15:07:29'),
(373, 1, 'admin/domaines', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:07:33', '2026-11-16 15:07:33'),
(374, 1, 'admin/domaines/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:07:46', '2026-11-16 15:07:46'),
(375, 1, 'admin/domaines', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:07:55', '2026-11-16 15:07:55'),
(376, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:07:58', '2026-11-16 15:07:58'),
(377, 1, 'admin/parametres/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:09:25', '2026-11-16 15:09:25'),
(378, 1, 'admin/parametres/1', 'PUT', '127.0.0.1', '{\"mot_du_directeur\":\"Bienvenue sur la plateforme officielle de la DEEP. Notre engagement est de garantir un enseignement technique et professionnel de qualit\\u00e9.\",\"qui_somme_nous\":\"La DEEP est la structure en charge du suivi et du contr\\u00f4le des \\u00e9tablissements d\'enseignement technique et professionnel priv\\u00e9s.\",\"histoires\":\"Cr\\u00e9\\u00e9e pour accompagner le d\\u00e9veloppement de l\'enseignement technique priv\\u00e9, la DEEP \\u0153uvre depuis plusieurs ann\\u00e9es \\u00e0 la professionnalisation du secteur.\",\"a_propos\":\"La DEEP veille au respect des normes p\\u00e9dagogiques et administratives par les \\u00e9tablissements priv\\u00e9s sous sa tutelle.\",\"contacts\":\"Abidjan, Plateau - Tour Administrative\",\"lien_video\":\"https:\\/\\/www.youtube.com\\/watch?v=HtKAZtovnGY\",\"localisation\":\"Abidjan, C\\u00f4te d\'Ivoire\",\"email\":\"contact@deep.gouv.ci\",\"telephone\":\"+225 27 20 21 22 23\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/parametres\"}', '2026-11-16 15:11:10', '2026-11-16 15:11:10'),
(379, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-16 15:11:10', '2026-11-16 15:11:10'),
(380, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:13:13', '2026-11-16 15:13:13'),
(381, 1, 'admin/communiques/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:13:22', '2026-11-16 15:13:22'),
(382, 1, 'admin/communiques/1', 'PUT', '127.0.0.1', '{\"titre\":\"Ouverture des inscriptions pour l\'ann\\u00e9e scolaire 2026-2027\",\"categorie\":\"Communiqu\\u00e9\",\"date_publication\":\"2026-06-09\",\"flash_info\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/communiques\"}', '2026-11-16 15:13:56', '2026-11-16 15:13:56'),
(383, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 15:13:57', '2026-11-16 15:13:57'),
(384, 1, 'admin/communiques/3/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:14:25', '2026-11-16 15:14:25'),
(385, 1, 'admin/communiques/3', 'PUT', '127.0.0.1', '{\"titre\":\"R\\u00e9union des directeurs d\'\\u00e9tablissements priv\\u00e9s\",\"categorie\":\"Communiqu\\u00e9\",\"date_publication\":\"2026-06-08\",\"flash_info\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/communiques\"}', '2026-11-16 15:14:35', '2026-11-16 15:14:35'),
(386, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 15:14:35', '2026-11-16 15:14:35'),
(387, 1, 'admin/communiques/4/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:14:39', '2026-11-16 15:14:39'),
(388, 1, 'admin/communiques/4', 'PUT', '127.0.0.1', '{\"titre\":\"Calendrier des examens 2025-2026\",\"categorie\":\"Examens\",\"date_publication\":\"2026-05-31\",\"flash_info\":\"off\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/communiques\"}', '2026-11-16 15:14:45', '2026-11-16 15:14:45'),
(389, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 15:14:45', '2026-11-16 15:14:45'),
(390, 1, 'admin/communiques/5/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:14:49', '2026-11-16 15:14:49'),
(391, 1, 'admin/communiques/5', 'PUT', '127.0.0.1', '{\"titre\":\"Note de service relative aux rapports d\'activit\\u00e9s\",\"categorie\":\"Note de service\",\"date_publication\":\"2026-05-21\",\"flash_info\":\"off\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/communiques\"}', '2026-11-16 15:14:56', '2026-11-16 15:14:56'),
(392, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 15:14:56', '2026-11-16 15:14:56'),
(393, 1, 'admin/communiques/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:15:02', '2026-11-16 15:15:02'),
(394, 1, 'admin/communiques/2', 'PUT', '127.0.0.1', '{\"titre\":\"Suspension temporaire des d\\u00e9p\\u00f4ts de dossiers le 15 juin\",\"categorie\":\"Information\",\"date_publication\":\"2026-06-10\",\"flash_info\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/communiques\"}', '2026-11-16 15:15:08', '2026-11-16 15:15:08'),
(395, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 15:15:08', '2026-11-16 15:15:08'),
(396, 1, 'admin/activites/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-16 15:34:52', '2026-11-16 15:34:52'),
(397, 1, 'admin/activites/create', 'GET', '127.0.0.1', '[]', '2026-11-16 15:34:53', '2026-11-16 15:34:53'),
(398, 1, 'admin/mediatheques/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-16 15:34:53', '2026-11-16 15:34:53'),
(399, 1, 'admin/mediatheques/create', 'GET', '127.0.0.1', '[]', '2026-11-16 15:34:53', '2026-11-16 15:34:53'),
(400, 1, 'admin/statistiques/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-16 15:34:53', '2026-11-16 15:34:53'),
(401, 1, 'admin/statistiques/create', 'GET', '127.0.0.1', '[]', '2026-11-16 15:34:53', '2026-11-16 15:34:53'),
(402, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 15:43:13', '2026-11-16 15:43:13'),
(403, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:43:22', '2026-11-16 15:43:22'),
(404, 1, 'admin/activites/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:43:26', '2026-11-16 15:43:26'),
(405, 1, 'admin/activites/1', 'PUT', '127.0.0.1', '{\"titre\":\"Journ\\u00e9e portes ouvertes 2026\",\"description\":\"Pr\\u00e9sentation des fili\\u00e8res aux futurs apprenants\",\"date_activite\":\"2026-06-25\",\"created_by\":\"2026-11-16 15:43:26\",\"updated_by\":\"2026-11-16 15:43:26\",\"deleted_by\":\"2026-11-16 15:43:26\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/activites\"}', '2026-11-16 15:45:43', '2026-11-16 15:45:43'),
(406, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-16 15:45:43', '2026-11-16 15:45:43'),
(407, 1, 'admin/activites/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:45:48', '2026-11-16 15:45:48'),
(408, 1, 'admin/activites/2', 'PUT', '127.0.0.1', '{\"titre\":\"S\\u00e9minaire de formation des directeurs\",\"description\":\"Renforcement des capacit\\u00e9s manag\\u00e9riales des directeurs d\'\\u00e9tablissements\",\"date_activite\":\"2026-06-03\",\"created_by\":\"2026-11-16 15:45:48\",\"updated_by\":\"2026-11-16 15:45:48\",\"deleted_by\":\"2026-11-16 15:45:48\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/activites\"}', '2026-11-16 15:46:17', '2026-11-16 15:46:17'),
(409, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-16 15:46:17', '2026-11-16 15:46:17'),
(410, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:51:34', '2026-11-16 15:51:34'),
(411, 1, 'admin/doc-annexe-cncseps/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:51:41', '2026-11-16 15:51:41'),
(412, 1, 'admin/doc-annexe-cncseps/1', 'PUT', '127.0.0.1', '{\"titre\":\"Annexe au communiqu\\u00e9 CNCSEP n\\u00b0001\",\"description\":\"Liste des \\u00e9tablissements concern\\u00e9s.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-annexe-cncseps\"}', '2026-11-16 15:51:53', '2026-11-16 15:51:53'),
(413, 1, 'admin/doc-annexe-cncseps/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-16 15:51:54', '2026-11-16 15:51:54'),
(414, 1, 'admin/doc-annexe-cncseps/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-16 15:52:04', '2026-11-16 15:52:04'),
(415, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:56:48', '2026-11-16 15:56:48'),
(416, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 15:56:55', '2026-11-16 15:56:55'),
(417, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 15:57:07', '2026-11-16 15:57:07'),
(418, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 15:57:17', '2026-11-16 15:57:17'),
(419, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:57', '2026-11-16 16:00:57'),
(420, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:57', '2026-11-16 16:00:57'),
(421, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:57', '2026-11-16 16:00:57'),
(422, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:57', '2026-11-16 16:00:57'),
(423, 1, 'admin/equipes', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:58', '2026-11-16 16:00:58'),
(424, 1, 'admin/popups', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:58', '2026-11-16 16:00:58'),
(425, 1, 'admin/concours', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:58', '2026-11-16 16:00:58'),
(426, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:58', '2026-11-16 16:00:58'),
(427, 1, 'admin/statistiques', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:58', '2026-11-16 16:00:58'),
(428, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:58', '2026-11-16 16:00:58'),
(429, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:58', '2026-11-16 16:00:58'),
(430, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:58', '2026-11-16 16:00:58'),
(431, 1, 'admin/partenaires', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:58', '2026-11-16 16:00:58'),
(432, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:59', '2026-11-16 16:00:59'),
(433, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 16:00:59', '2026-11-16 16:00:59'),
(434, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:01:00', '2026-11-16 16:01:00'),
(435, 1, 'admin/doc-annexe-cncseps/create', 'GET', '127.0.0.1', '[]', '2026-11-16 16:01:00', '2026-11-16 16:01:00'),
(436, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:01:00', '2026-11-16 16:01:00'),
(437, 1, 'admin/doc-communique-cncseps/create', 'GET', '127.0.0.1', '[]', '2026-11-16 16:01:01', '2026-11-16 16:01:01'),
(438, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-16 16:01:01', '2026-11-16 16:01:01'),
(439, 1, 'admin/doc-annexe-autorisations/create', 'GET', '127.0.0.1', '[]', '2026-11-16 16:01:01', '2026-11-16 16:01:01'),
(440, 1, 'admin/doc-communique-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-16 16:01:01', '2026-11-16 16:01:01'),
(441, 1, 'admin/doc-communique-autorisations/create', 'GET', '127.0.0.1', '[]', '2026-11-16 16:01:01', '2026-11-16 16:01:01'),
(442, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:02:29', '2026-11-16 16:02:29'),
(443, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:02:33', '2026-11-16 16:02:33'),
(444, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:02:38', '2026-11-16 16:02:38'),
(445, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:02:51', '2026-11-16 16:02:51'),
(446, 1, 'admin/doc-communique-cncseps/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:03:36', '2026-11-16 16:03:36'),
(447, 1, 'admin/doc-communique-cncseps/1', 'PUT', '127.0.0.1', '{\"titre\":\"Session ordinaire 2026 du CNCSEP\",\"description\":\"Communiqu\\u00e9 relatif \\u00e0 la tenue de la session ordinaire 2026.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-communique-cncseps\"}', '2026-11-16 16:03:52', '2026-11-16 16:03:52'),
(448, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:03:53', '2026-11-16 16:03:53'),
(449, 1, 'admin/doc-communique-cncseps/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:04:00', '2026-11-16 16:04:00'),
(450, 1, 'admin/doc-communique-cncseps/2', 'PUT', '127.0.0.1', '{\"titre\":\"Calendrier des sessions du CNCSEP\",\"description\":\"Publication du calendrier annuel des sessions.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-communique-cncseps\"}', '2026-11-16 16:04:09', '2026-11-16 16:04:09'),
(451, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:04:09', '2026-11-16 16:04:09'),
(452, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:05:29', '2026-11-16 16:05:29'),
(453, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:05:39', '2026-11-16 16:05:39'),
(454, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:06:28', '2026-11-16 16:06:28'),
(455, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"statut_filtre\":\"1\"}', '2026-11-16 16:06:29', '2026-11-16 16:06:29'),
(456, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"statut_filtre\":\"0\"}', '2026-11-16 16:06:29', '2026-11-16 16:06:29'),
(457, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:07:20', '2026-11-16 16:07:20'),
(458, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:07:43', '2026-11-16 16:07:43'),
(459, 1, 'admin/doc-annexe-cncseps/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:07:46', '2026-11-16 16:07:46'),
(460, 1, 'admin/doc-annexe-cncseps/1', 'PUT', '127.0.0.1', '{\"titre\":\"Annexe au communiqu\\u00e9 CNCSEP n\\u00b0001\",\"description\":\"Liste des \\u00e9tablissements concern\\u00e9s.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-annexe-cncseps\"}', '2026-11-16 16:07:56', '2026-11-16 16:07:56'),
(461, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:07:56', '2026-11-16 16:07:56'),
(462, 1, 'admin/doc-annexe-cncseps/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:07:59', '2026-11-16 16:07:59'),
(463, 1, 'admin/doc-annexe-cncseps/2', 'PUT', '127.0.0.1', '{\"titre\":\"Annexe au communiqu\\u00e9 CNCSEP n\\u00b0002\",\"description\":\"Mod\\u00e8le de fiche de renseignement.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-annexe-cncseps\"}', '2026-11-16 16:08:08', '2026-11-16 16:08:08'),
(464, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:08:09', '2026-11-16 16:08:09'),
(465, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:08:18', '2026-11-16 16:08:18'),
(466, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:08:24', '2026-11-16 16:08:24'),
(467, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:08:27', '2026-11-16 16:08:27'),
(468, 1, 'admin/doc-communique-cncseps/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:08:30', '2026-11-16 16:08:30'),
(469, 1, 'admin/doc-communique-cncseps/1', 'PUT', '127.0.0.1', '{\"titre\":\"Session ordinaire 2026 du CNCSEP\",\"description\":\"Communiqu\\u00e9 relatif \\u00e0 la tenue de la session ordinaire 2026.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-communique-cncseps\"}', '2026-11-16 16:08:38', '2026-11-16 16:08:38'),
(470, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:08:38', '2026-11-16 16:08:38'),
(471, 1, 'admin/doc-communique-cncseps/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:08:42', '2026-11-16 16:08:42'),
(472, 1, 'admin/doc-communique-cncseps/2', 'PUT', '127.0.0.1', '{\"titre\":\"Calendrier des sessions du CNCSEP\",\"description\":\"Publication du calendrier annuel des sessions.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-communique-cncseps\"}', '2026-11-16 16:08:50', '2026-11-16 16:08:50'),
(473, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-16 16:08:50', '2026-11-16 16:08:50'),
(474, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:08:58', '2026-11-16 16:08:58'),
(475, 1, 'admin/doc-annexe-autorisations/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:09:01', '2026-11-16 16:09:01'),
(476, 1, 'admin/doc-annexe-autorisations/1', 'PUT', '127.0.0.1', '{\"titre\":null,\"description\":\"Liste des pi\\u00e8ces administratives \\u00e0 fournir.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-annexe-autorisations\"}', '2026-11-16 16:09:08', '2026-11-16 16:09:08'),
(477, 1, 'admin/doc-annexe-autorisations/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-16 16:09:08', '2026-11-16 16:09:08'),
(478, 1, 'admin/doc-annexe-autorisations/1', 'PUT', '127.0.0.1', '{\"titre\":\"Autorisation d\'exercer\",\"description\":\"Liste des pi\\u00e8ces administratives \\u00e0 fournir.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\"}', '2026-11-16 16:09:28', '2026-11-16 16:09:28'),
(479, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-16 16:09:29', '2026-11-16 16:09:29'),
(480, 1, 'admin/doc-annexe-autorisations/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:09:32', '2026-11-16 16:09:32'),
(481, 1, 'admin/doc-annexe-autorisations/2', 'PUT', '127.0.0.1', '{\"titre\":\"Annexe\",\"description\":\"Liste des pi\\u00e8ces p\\u00e9dagogiques \\u00e0 fournir.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-annexe-autorisations\"}', '2026-11-16 16:09:54', '2026-11-16 16:09:54'),
(482, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-16 16:09:54', '2026-11-16 16:09:54'),
(483, 1, 'admin/doc-communique-autorisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:10:00', '2026-11-16 16:10:00'),
(484, 1, 'admin/doc-communique-autorisations/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:10:07', '2026-11-16 16:10:07'),
(485, 1, 'admin/doc-communique-autorisations/1', 'PUT', '127.0.0.1', '{\"titre\":\"Liste des \\u00e9tablissements autoris\\u00e9s - 1\\u00e8re vague 2026\",\"description\":\"Publication de la premi\\u00e8re liste des \\u00e9tablissements autoris\\u00e9s.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-communique-autorisations\"}', '2026-11-16 16:10:15', '2026-11-16 16:10:15'),
(486, 1, 'admin/doc-communique-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-16 16:10:15', '2026-11-16 16:10:15'),
(487, 1, 'admin/doc-communique-autorisations/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:10:17', '2026-11-16 16:10:17'),
(488, 1, 'admin/doc-communique-autorisations/2', 'PUT', '127.0.0.1', '{\"titre\":\"Liste des \\u00e9tablissements autoris\\u00e9s - 2\\u00e8me vague 2026\",\"description\":\"Publication de la seconde liste des \\u00e9tablissements autoris\\u00e9s.\",\"active\":\"on\",\"_token\":\"FFmAp7ILbe3tlnl9Md1bDfRsywSkXAa9zsSl1nFB\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/doc-communique-autorisations\"}', '2026-11-16 16:10:25', '2026-11-16 16:10:25'),
(489, 1, 'admin/doc-communique-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-16 16:10:25', '2026-11-16 16:10:25'),
(490, 1, 'admin/textes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:10:33', '2026-11-16 16:10:33'),
(491, 1, 'admin/type-textes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:10:40', '2026-11-16 16:10:40'),
(492, 1, 'admin/annexes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:10:46', '2026-11-16 16:10:46'),
(493, 1, 'admin/decisions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:10:50', '2026-11-16 16:10:50'),
(494, 1, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 16:11:10', '2026-11-16 16:11:10'),
(495, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:02', '2026-11-16 20:31:02'),
(496, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:03', '2026-11-16 20:31:03'),
(497, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:04', '2026-11-16 20:31:04'),
(498, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:04', '2026-11-16 20:31:04'),
(499, 1, 'admin/equipes', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:04', '2026-11-16 20:31:04'),
(500, 1, 'admin/popups', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:04', '2026-11-16 20:31:04'),
(501, 1, 'admin/concours', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:04', '2026-11-16 20:31:04'),
(502, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:05', '2026-11-16 20:31:05'),
(503, 1, 'admin/statistiques', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:05', '2026-11-16 20:31:05'),
(504, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:05', '2026-11-16 20:31:05'),
(505, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:05', '2026-11-16 20:31:05'),
(506, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:06', '2026-11-16 20:31:06'),
(507, 1, 'admin/partenaires', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:06', '2026-11-16 20:31:06'),
(508, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:06', '2026-11-16 20:31:06'),
(509, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-16 20:31:06', '2026-11-16 20:31:06'),
(510, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-16 20:52:07', '2026-11-16 20:52:07'),
(511, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 20:52:28', '2026-11-16 20:52:28'),
(512, 1, 'admin/organisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 20:53:06', '2026-11-16 20:53:06'),
(513, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 20:54:16', '2026-11-16 20:54:16'),
(514, 1, 'admin/organisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 20:54:19', '2026-11-16 20:54:19'),
(515, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:02:45', '2026-11-16 21:02:45'),
(516, 1, 'admin/etablissements/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:03:00', '2026-11-16 21:03:00'),
(517, 1, 'admin/directions-regionales', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:13:34', '2026-11-16 21:13:34'),
(518, 1, 'admin/directions-regionales/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:13:41', '2026-11-16 21:13:41'),
(519, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:14:04', '2026-11-16 21:14:04'),
(520, 1, 'admin/etablissements/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:14:07', '2026-11-16 21:14:07'),
(521, 1, 'admin/directions-regionales', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:14:13', '2026-11-16 21:14:13'),
(522, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-16 21:21:54', '2026-11-16 21:21:54'),
(523, 1, 'admin/directions-regionales', 'GET', '127.0.0.1', '[]', '2026-11-16 21:21:54', '2026-11-16 21:21:54'),
(524, 1, 'admin/import-liste/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-16 21:21:54', '2026-11-16 21:21:54'),
(525, 1, 'admin/import-liste/directions-regionales', 'GET', '127.0.0.1', '[]', '2026-11-16 21:21:54', '2026-11-16 21:21:54'),
(526, 1, 'admin/import-liste/inconnu', 'GET', '127.0.0.1', '[]', '2026-11-16 21:21:55', '2026-11-16 21:21:55'),
(527, 1, 'admin/directions-regionales', 'GET', '127.0.0.1', '[]', '2026-11-16 21:22:31', '2026-11-16 21:22:31'),
(528, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:23:05', '2026-11-16 21:23:05'),
(529, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:24:14', '2026-11-16 21:24:14'),
(530, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:24:45', '2026-11-16 21:24:45'),
(531, 1, 'admin/doc-communique-cncseps/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:24:50', '2026-11-16 21:24:50'),
(532, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:24:57', '2026-11-16 21:24:57'),
(533, 1, 'admin/annexes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:28:30', '2026-11-16 21:28:30'),
(534, 1, 'admin/annexes/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:30:09', '2026-11-16 21:30:09'),
(535, 1, 'admin/annexes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:30:49', '2026-11-16 21:30:49'),
(536, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:31:48', '2026-11-16 21:31:48'),
(537, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:32:59', '2026-11-16 21:32:59'),
(538, 1, 'admin/doc-annexe-autorisations/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:33:08', '2026-11-16 21:33:08'),
(539, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:33:24', '2026-11-16 21:33:24'),
(540, 1, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-16 21:45:37', '2026-11-16 21:45:37'),
(541, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-23 15:38:14', '2026-11-23 15:38:14'),
(542, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 07:04:51', '2026-11-24 07:04:51'),
(543, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 07:07:40', '2026-11-24 07:07:40'),
(544, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 07:07:49', '2026-11-24 07:07:49'),
(545, 1, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 07:08:16', '2026-11-24 07:08:16'),
(546, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 07:09:29', '2026-11-24 07:09:29'),
(547, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 07:10:37', '2026-11-24 07:10:37'),
(548, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 07:23:23', '2026-11-24 07:23:23'),
(549, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 07:25:50', '2026-11-24 07:25:50'),
(550, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 07:39:20', '2026-11-24 07:39:20'),
(551, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 07:52:30', '2026-11-24 07:52:30'),
(552, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-24 07:52:55', '2026-11-24 07:52:55'),
(553, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 07:54:51', '2026-11-24 07:54:51'),
(554, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-24 07:56:53', '2026-11-24 07:56:53'),
(555, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 07:57:59', '2026-11-24 07:57:59'),
(556, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-24 08:07:58', '2026-11-24 08:07:58'),
(557, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 08:09:30', '2026-11-24 08:09:30'),
(558, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 08:43:12', '2026-11-24 08:43:12'),
(559, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-24 08:43:26', '2026-11-24 08:43:26'),
(560, 1, 'admin/missions/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 08:43:30', '2026-11-24 08:43:30'),
(561, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 08:43:48', '2026-11-24 08:43:48'),
(562, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 08:59:45', '2026-11-24 08:59:45'),
(563, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 08:59:53', '2026-11-24 08:59:53'),
(564, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:00:49', '2026-11-24 09:00:49'),
(565, 1, 'admin/etablissements', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:16:44', '2026-11-24 09:16:44'),
(566, 1, 'admin/examens', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:40:07', '2026-11-24 09:40:07'),
(567, 1, 'admin/resultats', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:40:12', '2026-11-24 09:40:12'),
(568, 1, 'admin/resultat-examen', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:41:16', '2026-11-24 09:41:16'),
(569, 1, 'admin/examens', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:41:28', '2026-11-24 09:41:28'),
(570, 1, 'admin/resultats', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:41:33', '2026-11-24 09:41:33'),
(571, 1, 'admin/resultat-examen', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:41:36', '2026-11-24 09:41:36'),
(572, 1, 'admin/concours', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:41:41', '2026-11-24 09:41:41'),
(573, 1, 'admin/concours/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:41:48', '2026-11-24 09:41:48'),
(574, 1, 'admin/concours/1', 'PUT', '127.0.0.1', '{\"titre\":\"Concours d\'entr\\u00e9e en BTS\",\"description\":\"Concours national d\'acc\\u00e8s aux fili\\u00e8res BTS\",\"lien\":\"#\",\"created_by\":\"2026-11-24 09:41:48\",\"updated_by\":\"2026-11-24 09:41:48\",\"deleted_by\":\"2026-11-24 09:41:48\",\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/concours\"}', '2026-11-24 09:42:51', '2026-11-24 09:42:51'),
(575, 1, 'admin/concours', 'GET', '127.0.0.1', '[]', '2026-11-24 09:42:51', '2026-11-24 09:42:51'),
(576, 1, 'admin/concours/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:42:55', '2026-11-24 09:42:55'),
(577, 1, 'admin/concours/2', 'PUT', '127.0.0.1', '{\"titre\":\"Concours CAP\",\"description\":\"Concours d\'acc\\u00e8s aux centres de formation CAP\",\"lien\":\"#\",\"created_by\":\"2026-11-24 09:42:55\",\"updated_by\":\"2026-11-24 09:42:55\",\"deleted_by\":\"2026-11-24 09:42:55\",\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/concours\"}', '2026-11-24 09:43:03', '2026-11-24 09:43:03'),
(578, 1, 'admin/concours', 'GET', '127.0.0.1', '[]', '2026-11-24 09:43:04', '2026-11-24 09:43:04'),
(579, 1, 'admin/orientations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:43:08', '2026-11-24 09:43:08'),
(580, 1, 'admin/passerelles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:43:13', '2026-11-24 09:43:13'),
(581, 1, 'admin/transferts', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:43:16', '2026-11-24 09:43:16'),
(582, 1, 'admin/resultats', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 09:43:43', '2026-11-24 09:43:43'),
(583, 1, 'admin/resultats', 'GET', '127.0.0.1', '[]', '2026-11-24 10:24:03', '2026-11-24 10:24:03'),
(584, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 10:55:30', '2026-11-24 10:55:30'),
(585, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-24 13:21:45', '2026-11-24 13:21:45'),
(586, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:50:53', '2026-11-24 13:50:53'),
(587, 1, 'admin/carrousels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:51:12', '2026-11-24 13:51:12'),
(588, 1, 'admin/etablissement-annees', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:51:22', '2026-11-24 13:51:22'),
(589, 1, 'admin/etablissements-filieres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:51:31', '2026-11-24 13:51:31'),
(590, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:52:18', '2026-11-24 13:52:18'),
(591, 1, 'admin/orientations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:53:18', '2026-11-24 13:53:18'),
(592, 1, 'admin/messages-deroulants', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:53:46', '2026-11-24 13:53:46'),
(593, 1, 'admin/textes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:58:18', '2026-11-24 13:58:18'),
(594, 1, 'admin/type-textes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:58:55', '2026-11-24 13:58:55'),
(595, 1, 'admin/decisions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:58:59', '2026-11-24 13:58:59'),
(596, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 13:59:10', '2026-11-24 13:59:10'),
(597, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:02:30', '2026-11-24 14:02:30'),
(598, 1, 'admin/messages-deroulants', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:03:02', '2026-11-24 14:03:02'),
(599, 1, 'admin/messages', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:03:32', '2026-11-24 14:03:32'),
(600, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:03:35', '2026-11-24 14:03:35'),
(601, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:03:53', '2026-11-24 14:03:53'),
(602, 1, 'admin/auth/menu/44/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:04:11', '2026-11-24 14:04:11'),
(603, 1, 'admin/auth/menu/44', 'PUT', '127.0.0.1', '{\"parent_id\":\"43\",\"title\":\"Flash info\",\"icon\":\"fa-bullhorn\",\"uri\":\"communiques\",\"roles\":[null],\"permission\":null,\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/menu\"}', '2026-11-24 14:04:32', '2026-11-24 14:04:32'),
(604, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-11-24 14:04:32', '2026-11-24 14:04:32'),
(605, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-11-24 14:04:41', '2026-11-24 14:04:41'),
(606, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:04:45', '2026-11-24 14:04:45'),
(607, 1, 'admin/communiques/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:04:53', '2026-11-24 14:04:53'),
(608, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:04:58', '2026-11-24 14:04:58'),
(609, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:05:32', '2026-11-24 14:05:32'),
(610, 1, 'admin/reseaux-sociauxes/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:05:35', '2026-11-24 14:05:35'),
(611, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:05:48', '2026-11-24 14:05:48'),
(612, 1, 'admin/reseaux-sociauxes/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:05:50', '2026-11-24 14:05:50'),
(613, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:05:57', '2026-11-24 14:05:57'),
(614, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:06:10', '2026-11-24 14:06:10'),
(615, 1, 'admin/mediatheques/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:06:16', '2026-11-24 14:06:16'),
(616, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:06:28', '2026-11-24 14:06:28'),
(617, 1, 'admin/faqs', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:06:42', '2026-11-24 14:06:42'),
(618, 1, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:07:13', '2026-11-24 14:07:13'),
(619, 1, 'admin/auth/users/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:07:16', '2026-11-24 14:07:16'),
(620, 1, 'admin/auth/users', 'POST', '127.0.0.1', '{\"username\":\"deep\",\"name\":\"Direction de l\\u2019Encadrement des Etablissements Priv\\u00e9s (DEEP)\",\"password\":\"12345678\",\"password_confirmation\":\"12345678\",\"roles\":[\"1\",null],\"permissions\":[\"1\",\"2\",\"3\",\"4\",\"5\",null],\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/users\"}', '2026-11-24 14:10:19', '2026-11-24 14:10:19'),
(621, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-24 14:10:20', '2026-11-24 14:10:20'),
(622, 2, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 14:10:55', '2026-11-24 14:10:55'),
(623, 1, 'admin/auth/users/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:11:13', '2026-11-24 14:11:13'),
(624, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:12:43', '2026-11-24 14:12:43'),
(625, 1, 'admin/auth/permissions/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:13:41', '2026-11-24 14:13:41'),
(626, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-24 14:15:53', '2026-11-24 14:15:53'),
(627, 1, 'admin/auth/permissions/create', 'GET', '127.0.0.1', '[]', '2026-11-24 14:15:53', '2026-11-24 14:15:53');
INSERT INTO `admin_operation_log` (`id`, `user_id`, `path`, `method`, `ip`, `input`, `created_at`, `updated_at`) VALUES
(628, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:16:25', '2026-11-24 14:16:25'),
(629, 1, 'admin/auth/setting', 'GET', '127.0.0.1', '[]', '2026-11-24 14:24:29', '2026-11-24 14:24:29'),
(630, 3, 'admin/auth/setting', 'GET', '127.0.0.1', '[]', '2026-11-24 14:24:29', '2026-11-24 14:24:29'),
(631, 1, 'admin/auth/setting', 'GET', '127.0.0.1', '[]', '2026-11-24 14:24:38', '2026-11-24 14:24:38'),
(632, 1, 'admin/auth/setting', 'GET', '127.0.0.1', '[]', '2026-11-24 14:24:49', '2026-11-24 14:24:49'),
(633, 4, 'admin/auth/setting', 'GET', '127.0.0.1', '[]', '2026-11-24 14:24:49', '2026-11-24 14:24:49'),
(634, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-24 14:25:01', '2026-11-24 14:25:01'),
(635, 5, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-24 14:25:01', '2026-11-24 14:25:01'),
(636, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-24 14:25:48', '2026-11-24 14:25:48'),
(637, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-24 14:25:57', '2026-11-24 14:25:57'),
(638, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:26:13', '2026-11-24 14:26:13'),
(639, 1, 'admin/auth/permissions/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:27:58', '2026-11-24 14:27:58'),
(640, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:28:02', '2026-11-24 14:28:02'),
(641, 1, 'admin/auth/permissions/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:28:08', '2026-11-24 14:28:08'),
(642, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:28:17', '2026-11-24 14:28:17'),
(643, 1, 'admin/auth/permissions/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:29:04', '2026-11-24 14:29:04'),
(644, 1, 'admin/auth/permissions', 'POST', '127.0.0.1', '{\"slug\":\"PermissionsPlateformeSeeder.php\",\"name\":\"Permissions au menu du dashbord\",\"http_method\":[null],\"http_path\":null,\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/permissions\"}', '2026-11-24 14:31:46', '2026-11-24 14:31:46'),
(645, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-24 14:31:46', '2026-11-24 14:31:46'),
(646, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:32:04', '2026-11-24 14:32:04'),
(647, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\",\"page\":\"2\"}', '2026-11-24 14:32:24', '2026-11-24 14:32:24'),
(648, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\",\"page\":\"3\"}', '2026-11-24 14:32:46', '2026-11-24 14:32:46'),
(649, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:33:26', '2026-11-24 14:33:26'),
(650, 1, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:33:32', '2026-11-24 14:33:32'),
(651, 1, 'admin/auth/users/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:33:46', '2026-11-24 14:33:46'),
(652, 1, 'admin/auth/users/2', 'PUT', '127.0.0.1', '{\"username\":\"deep\",\"name\":\"Direction de l\\u2019Encadrement des Etablissements Priv\\u00e9s (DEEP)\",\"password\":\"$2y$10$Ojt3cBEIrgrR.uaAFGxHROK5dv.TMrghL1euKXsiSR5Kf0jGjeGgi\",\"password_confirmation\":\"$2y$10$Ojt3cBEIrgrR.uaAFGxHROK5dv.TMrghL1euKXsiSR5Kf0jGjeGgi\",\"roles\":[\"1\",null],\"permissions\":[\"1\",\"2\",\"3\",\"4\",\"6\",\"7\",\"8\",\"9\",\"10\",\"11\",\"12\",\"13\",\"14\",\"15\",\"16\",\"17\",\"18\",\"19\",\"20\",\"21\",\"22\",\"23\",\"24\",\"25\",\"26\",\"27\",\"28\",\"29\",\"30\",\"31\",\"32\",\"33\",\"34\",\"35\",\"36\",\"37\",\"38\",\"39\",\"40\",\"41\",\"42\",\"43\",\"44\",\"45\",\"46\",\"47\",\"48\",\"49\",\"50\",\"51\",\"52\",\"53\",\"54\",\"55\",\"56\",\"57\",null],\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/users\"}', '2026-11-24 14:40:35', '2026-11-24 14:40:35'),
(653, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-24 14:40:35', '2026-11-24 14:40:35'),
(654, 2, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 14:40:44', '2026-11-24 14:40:44'),
(655, 2, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:40:51', '2026-11-24 14:40:51'),
(656, 2, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 14:41:03', '2026-11-24 14:41:03'),
(657, 1, 'admin/auth/users/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:41:19', '2026-11-24 14:41:19'),
(658, 1, 'admin/auth/users/2', 'PUT', '127.0.0.1', '{\"username\":\"deep\",\"name\":\"Direction de l\\u2019Encadrement des Etablissements Priv\\u00e9s (DEEP)\",\"password\":\"$2y$10$Ojt3cBEIrgrR.uaAFGxHROK5dv.TMrghL1euKXsiSR5Kf0jGjeGgi\",\"password_confirmation\":\"$2y$10$Ojt3cBEIrgrR.uaAFGxHROK5dv.TMrghL1euKXsiSR5Kf0jGjeGgi\",\"roles\":[\"1\",null],\"permissions\":[\"2\",\"3\",\"4\",\"6\",\"7\",\"8\",\"9\",\"10\",\"11\",\"12\",\"13\",\"14\",\"15\",\"16\",\"17\",\"18\",\"19\",\"20\",\"21\",\"22\",\"23\",\"24\",\"25\",\"26\",\"27\",\"28\",\"29\",\"30\",\"31\",\"32\",\"33\",\"34\",\"35\",\"36\",\"37\",\"38\",\"39\",\"40\",\"41\",\"42\",\"43\",\"44\",\"45\",\"46\",\"47\",\"48\",\"49\",\"50\",\"51\",\"52\",\"53\",\"54\",\"55\",\"56\",\"57\",null],\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/users\"}', '2026-11-24 14:41:41', '2026-11-24 14:41:41'),
(659, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-24 14:41:41', '2026-11-24 14:41:41'),
(660, 2, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 14:41:49', '2026-11-24 14:41:49'),
(661, 2, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:41:52', '2026-11-24 14:41:52'),
(662, 2, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:41:57', '2026-11-24 14:41:57'),
(663, 2, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:41:59', '2026-11-24 14:41:59'),
(664, 2, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:42:02', '2026-11-24 14:42:02'),
(665, 1, 'admin/auth/users/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:42:08', '2026-11-24 14:42:08'),
(666, 1, 'admin/auth/users/2', 'PUT', '127.0.0.1', '{\"username\":\"deep\",\"name\":\"Direction de l\\u2019Encadrement des Etablissements Priv\\u00e9s (DEEP)\",\"password\":\"$2y$10$Ojt3cBEIrgrR.uaAFGxHROK5dv.TMrghL1euKXsiSR5Kf0jGjeGgi\",\"password_confirmation\":\"$2y$10$Ojt3cBEIrgrR.uaAFGxHROK5dv.TMrghL1euKXsiSR5Kf0jGjeGgi\",\"roles\":[null],\"permissions\":[\"2\",\"3\",\"4\",\"6\",\"7\",\"8\",\"9\",\"10\",\"11\",\"12\",\"13\",\"14\",\"15\",\"16\",\"17\",\"18\",\"19\",\"20\",\"21\",\"22\",\"23\",\"24\",\"25\",\"26\",\"27\",\"28\",\"29\",\"30\",\"31\",\"32\",\"33\",\"34\",\"35\",\"36\",\"37\",\"38\",\"39\",\"40\",\"41\",\"42\",\"43\",\"44\",\"45\",\"46\",\"47\",\"48\",\"49\",\"50\",\"51\",\"52\",\"53\",\"54\",\"55\",\"56\",\"57\",null],\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/users\"}', '2026-11-24 14:42:25', '2026-11-24 14:42:25'),
(667, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-24 14:42:25', '2026-11-24 14:42:25'),
(668, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:42:28', '2026-11-24 14:42:28'),
(669, 1, 'admin/auth/roles/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:42:30', '2026-11-24 14:42:30'),
(670, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:45:22', '2026-11-24 14:45:22'),
(671, 1, 'admin/auth/roles/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:45:26', '2026-11-24 14:45:26'),
(672, 1, 'admin/auth/roles/create', 'GET', '127.0.0.1', '[]', '2026-11-24 14:46:05', '2026-11-24 14:46:05'),
(673, 1, 'admin/auth/roles', 'POST', '127.0.0.1', '{\"slug\":null,\"name\":null,\"permissions\":[\"1\",null],\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\"}', '2026-11-24 14:46:11', '2026-11-24 14:46:11'),
(674, 1, 'admin/auth/roles/create', 'GET', '127.0.0.1', '[]', '2026-11-24 14:46:11', '2026-11-24 14:46:11'),
(675, 1, 'admin/auth/roles', 'POST', '127.0.0.1', '{\"slug\":\"deep\",\"name\":\"deep\",\"permissions\":[\"1\",null],\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\"}', '2026-11-24 14:46:19', '2026-11-24 14:46:19'),
(676, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '[]', '2026-11-24 14:46:20', '2026-11-24 14:46:20'),
(677, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:46:24', '2026-11-24 14:46:24'),
(678, 1, 'admin/auth/permissions/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:46:30', '2026-11-24 14:46:30'),
(679, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:47:12', '2026-11-24 14:47:12'),
(680, 1, 'admin/auth/permissions/13/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:47:19', '2026-11-24 14:47:19'),
(681, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:47:49', '2026-11-24 14:47:49'),
(682, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\",\"page\":\"3\"}', '2026-11-24 14:47:53', '2026-11-24 14:47:53'),
(683, 6, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-24 14:56:18', '2026-11-24 14:56:18'),
(684, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"page\":\"3\"}', '2026-11-24 14:57:02', '2026-11-24 14:57:02'),
(685, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"page\":\"1\"}', '2026-11-24 14:57:02', '2026-11-24 14:57:02'),
(686, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:57:57', '2026-11-24 14:57:57'),
(687, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:58:02', '2026-11-24 14:58:02'),
(688, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:58:17', '2026-11-24 14:58:17'),
(689, 1, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:58:26', '2026-11-24 14:58:26'),
(690, 1, 'admin/auth/users/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:58:32', '2026-11-24 14:58:32'),
(691, 1, 'admin/auth/users/2', 'PUT', '127.0.0.1', '{\"username\":\"deep\",\"name\":\"Direction de l\\u2019Encadrement des Etablissements Priv\\u00e9s (DEEP)\",\"password\":\"$2y$10$Ojt3cBEIrgrR.uaAFGxHROK5dv.TMrghL1euKXsiSR5Kf0jGjeGgi\",\"password_confirmation\":\"$2y$10$Ojt3cBEIrgrR.uaAFGxHROK5dv.TMrghL1euKXsiSR5Kf0jGjeGgi\",\"roles\":[\"6\",null],\"permissions\":[\"2\",\"3\",\"4\",null],\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/users\"}', '2026-11-24 14:58:41', '2026-11-24 14:58:41'),
(692, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-24 14:58:41', '2026-11-24 14:58:41'),
(693, 2, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 14:58:50', '2026-11-24 14:58:50'),
(694, 2, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:58:57', '2026-11-24 14:58:57'),
(695, 2, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 14:59:08', '2026-11-24 14:59:08'),
(696, 2, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:59:24', '2026-11-24 14:59:24'),
(697, 2, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:59:40', '2026-11-24 14:59:40'),
(698, 2, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 14:59:43', '2026-11-24 14:59:43'),
(699, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 14:59:59', '2026-11-24 14:59:59'),
(700, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:00:01', '2026-11-24 15:00:01'),
(701, 1, 'admin/auth/permissions/59/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:00:07', '2026-11-24 15:00:07'),
(702, 2, 'admin/auth/setting', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:03:39', '2026-11-24 15:03:39'),
(703, 2, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:03:45', '2026-11-24 15:03:45'),
(704, 2, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-24 15:03:53', '2026-11-24 15:03:53'),
(705, 2, 'admin/auth/users/2/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:04:00', '2026-11-24 15:04:00'),
(706, 2, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:04:16', '2026-11-24 15:04:16'),
(707, 2, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:04:27', '2026-11-24 15:04:27'),
(708, 2, 'admin/auth/setting', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:04:30', '2026-11-24 15:04:30'),
(709, 2, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:04:36', '2026-11-24 15:04:36'),
(710, 2, 'admin/auth/setting', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:04:58', '2026-11-24 15:04:58'),
(711, 2, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:05:02', '2026-11-24 15:05:02'),
(712, 1, 'admin/auth/permissions/59', 'PUT', '127.0.0.1', '{\"slug\":\"acces.plateforme\",\"name\":\"Acc\\u00e8s plateforme hors administration\",\"http_method\":[null],\"http_path\":\"\\/\\r\\n\\/activites\\r\\n\\/activites\\/*\\r\\n\\/actualites\\r\\n\\/actualites\\/*\\r\\n\\/caroussels\\r\\n\\/caroussels\\/*\\r\\n\\/carrousels\\r\\n\\/carrousels\\/*\\r\\n\\/statistiques\\r\\n\\/statistiques\\/*\\r\\n\\/missions\\r\\n\\/missions\\/*\\r\\n\\/organisations\\r\\n\\/organisations\\/*\\r\\n\\/domaines\\r\\n\\/domaines\\/*\\r\\n\\/parametres\\r\\n\\/parametres\\/*\\r\\n\\/textes-accueil\\r\\n\\/textes-accueil\\/*\\r\\n\\/etablissements\\r\\n\\/etablissements\\/*\\r\\n\\/directions-regionales\\r\\n\\/directions-regionales\\/*\\r\\n\\/filieres\\r\\n\\/filieres\\/*\\r\\n\\/diplomes\\r\\n\\/diplomes\\/*\\r\\n\\/anneescolaires\\r\\n\\/anneescolaires\\/*\\r\\n\\/etablissement-annees\\r\\n\\/etablissement-annees\\/*\\r\\n\\/etablissements-filieres\\r\\n\\/etablissements-filieres\\/*\\r\\n\\/examens\\r\\n\\/examens\\/*\\r\\n\\/resultats\\r\\n\\/resultats\\/*\\r\\n\\/resultat-examen\\r\\n\\/resultat-examen\\/*\\r\\n\\/concours\\r\\n\\/concours\\/*\\r\\n\\/orientations\\r\\n\\/orientations\\/*\\r\\n\\/passerelles\\r\\n\\/passerelles\\/*\\r\\n\\/transferts\\r\\n\\/transferts\\/*\\r\\n\\/type-rapports\\r\\n\\/type-rapports\\/*\\r\\n\\/textes\\r\\n\\/textes\\/*\\r\\n\\/type-textes\\r\\n\\/type-textes\\/*\\r\\n\\/annexes\\r\\n\\/annexes\\/*\\r\\n\\/decisions\\r\\n\\/decisions\\/*\\r\\n\\/doc-annexe-cncseps\\r\\n\\/doc-annexe-cncseps\\/*\\r\\n\\/doc-communique-cncseps\\r\\n\\/doc-communique-cncseps\\/*\\r\\n\\/doc-annexe-autorisations\\r\\n\\/doc-annexe-autorisations\\/*\\r\\n\\/doc-communique-autorisations\\r\\n\\/doc-communique-autorisations\\/*\\r\\n\\/communiques\\r\\n\\/communiques\\/*\\r\\n\\/messages\\r\\n\\/messages\\/*\\r\\n\\/messages-deroulants\\r\\n\\/messages-deroulants\\/*\\r\\n\\/newsletters\\r\\n\\/newsletters\\/*\\r\\n\\/popups\\r\\n\\/popups\\/*\\r\\n\\/reseaux-sociauxes\\r\\n\\/reseaux-sociauxes\\/*\\r\\n\\/mediatheques\\r\\n\\/mediatheques\\/*\\r\\n\\/faqs\\r\\n\\/faqs\\/*\\r\\n\\/liens-externes\\r\\n\\/liens-externes\\/*\\r\\n\\/equipes\\r\\n\\/equipes\\/*\\r\\n\\/fonctions\\r\\n\\/fonctions\\/*\\r\\n\\/utilisateurs\\r\\n\\/utilisateurs\\/*\\r\\n\\/demandes\\r\\n\\/demandes\\/*\\r\\n\\/type-demandes\\r\\n\\/type-demandes\\/*\\r\\n\\/rendez-vous\\r\\n\\/rendez-vous\\/*\\r\\n\\/reaffectations\\r\\n\\/reaffectations\\/*\\r\\n\\/partenaires\\r\\n\\/partenaires\\/*\\r\\n\\/souscripteurs\\r\\n\\/souscripteurs\\/*\\r\\n\\/import-liste\\/*\\r\\n\\/auth\\/users\\r\\n\\r\\n\\/auth\\/setting\\r\\n\\/auth\\/login\\r\\n\\/auth\\/logout\\r\\n\\/_handle_form_\\r\\n\\/_handle_action_\\r\\n\\/_handle_selectable_\\r\\n\\/_handle_renderable_\",\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/permissions\"}', '2026-11-24 15:05:26', '2026-11-24 15:05:26'),
(713, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-24 15:05:26', '2026-11-24 15:05:26'),
(714, 2, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-24 15:05:36', '2026-11-24 15:05:36'),
(715, 2, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:05:38', '2026-11-24 15:05:38'),
(716, 2, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:05:40', '2026-11-24 15:05:40'),
(717, 1, 'admin/auth/permissions/59/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:05:49', '2026-11-24 15:05:49'),
(718, 1, 'admin/auth/permissions/59', 'PUT', '127.0.0.1', '{\"slug\":\"acces.plateforme\",\"name\":\"Acc\\u00e8s plateforme hors administration\",\"http_method\":[null],\"http_path\":\"\\/\\r\\n\\/activites\\r\\n\\/activites\\/*\\r\\n\\/actualites\\r\\n\\/actualites\\/*\\r\\n\\/caroussels\\r\\n\\/caroussels\\/*\\r\\n\\/carrousels\\r\\n\\/carrousels\\/*\\r\\n\\/statistiques\\r\\n\\/statistiques\\/*\\r\\n\\/missions\\r\\n\\/missions\\/*\\r\\n\\/organisations\\r\\n\\/organisations\\/*\\r\\n\\/domaines\\r\\n\\/domaines\\/*\\r\\n\\/parametres\\r\\n\\/parametres\\/*\\r\\n\\/textes-accueil\\r\\n\\/textes-accueil\\/*\\r\\n\\/etablissements\\r\\n\\/etablissements\\/*\\r\\n\\/directions-regionales\\r\\n\\/directions-regionales\\/*\\r\\n\\/filieres\\r\\n\\/filieres\\/*\\r\\n\\/diplomes\\r\\n\\/diplomes\\/*\\r\\n\\/anneescolaires\\r\\n\\/anneescolaires\\/*\\r\\n\\/etablissement-annees\\r\\n\\/etablissement-annees\\/*\\r\\n\\/etablissements-filieres\\r\\n\\/etablissements-filieres\\/*\\r\\n\\/examens\\r\\n\\/examens\\/*\\r\\n\\/resultats\\r\\n\\/resultats\\/*\\r\\n\\/resultat-examen\\r\\n\\/resultat-examen\\/*\\r\\n\\/concours\\r\\n\\/concours\\/*\\r\\n\\/orientations\\r\\n\\/orientations\\/*\\r\\n\\/passerelles\\r\\n\\/passerelles\\/*\\r\\n\\/transferts\\r\\n\\/transferts\\/*\\r\\n\\/type-rapports\\r\\n\\/type-rapports\\/*\\r\\n\\/textes\\r\\n\\/textes\\/*\\r\\n\\/type-textes\\r\\n\\/type-textes\\/*\\r\\n\\/annexes\\r\\n\\/annexes\\/*\\r\\n\\/decisions\\r\\n\\/decisions\\/*\\r\\n\\/doc-annexe-cncseps\\r\\n\\/doc-annexe-cncseps\\/*\\r\\n\\/doc-communique-cncseps\\r\\n\\/doc-communique-cncseps\\/*\\r\\n\\/doc-annexe-autorisations\\r\\n\\/doc-annexe-autorisations\\/*\\r\\n\\/doc-communique-autorisations\\r\\n\\/doc-communique-autorisations\\/*\\r\\n\\/communiques\\r\\n\\/communiques\\/*\\r\\n\\/messages\\r\\n\\/messages\\/*\\r\\n\\/messages-deroulants\\r\\n\\/messages-deroulants\\/*\\r\\n\\/newsletters\\r\\n\\/newsletters\\/*\\r\\n\\/popups\\r\\n\\/popups\\/*\\r\\n\\/reseaux-sociauxes\\r\\n\\/reseaux-sociauxes\\/*\\r\\n\\/mediatheques\\r\\n\\/mediatheques\\/*\\r\\n\\/faqs\\r\\n\\/faqs\\/*\\r\\n\\/liens-externes\\r\\n\\/liens-externes\\/*\\r\\n\\/equipes\\r\\n\\/equipes\\/*\\r\\n\\/fonctions\\r\\n\\/fonctions\\/*\\r\\n\\/utilisateurs\\r\\n\\/utilisateurs\\/*\\r\\n\\/demandes\\r\\n\\/demandes\\/*\\r\\n\\/type-demandes\\r\\n\\/type-demandes\\/*\\r\\n\\/rendez-vous\\r\\n\\/rendez-vous\\/*\\r\\n\\/reaffectations\\r\\n\\/reaffectations\\/*\\r\\n\\/partenaires\\r\\n\\/partenaires\\/*\\r\\n\\/souscripteurs\\r\\n\\/souscripteurs\\/*\\r\\n\\/import-liste\\/*\\r\\n\\r\\n\\/auth\\/setting\\r\\n\\/auth\\/login\\r\\n\\/auth\\/logout\\r\\n\\/_handle_form_\\r\\n\\/_handle_action_\\r\\n\\/_handle_selectable_\\r\\n\\/_handle_renderable_\",\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/permissions\"}', '2026-11-24 15:06:08', '2026-11-24 15:06:08'),
(719, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-24 15:06:08', '2026-11-24 15:06:08'),
(720, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-24 15:06:14', '2026-11-24 15:06:14'),
(721, 2, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:06:19', '2026-11-24 15:06:19'),
(722, 2, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-24 15:06:20', '2026-11-24 15:06:20'),
(723, 2, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:06:23', '2026-11-24 15:06:23'),
(724, 2, 'admin/auth/users', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:06:29', '2026-11-24 15:06:29'),
(725, 2, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:06:32', '2026-11-24 15:06:32'),
(726, 1, 'admin/auth/permissions/59/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:06:43', '2026-11-24 15:06:43'),
(727, 1, 'admin/auth/permissions/59', 'PUT', '127.0.0.1', '{\"slug\":\"acces.plateforme\",\"name\":\"Acc\\u00e8s plateforme hors administration\",\"http_method\":[null],\"http_path\":\"\\/\\r\\n\\/activites\\r\\n\\/activites\\/*\\r\\n\\/actualites\\r\\n\\/actualites\\/*\\r\\n\\/caroussels\\r\\n\\/caroussels\\/*\\r\\n\\/carrousels\\r\\n\\/carrousels\\/*\\r\\n\\/statistiques\\r\\n\\/statistiques\\/*\\r\\n\\/missions\\r\\n\\/missions\\/*\\r\\n\\/organisations\\r\\n\\/organisations\\/*\\r\\n\\/domaines\\r\\n\\/domaines\\/*\\r\\n\\/parametres\\r\\n\\/parametres\\/*\\r\\n\\/textes-accueil\\r\\n\\/textes-accueil\\/*\\r\\n\\/etablissements\\r\\n\\/etablissements\\/*\\r\\n\\/directions-regionales\\r\\n\\/directions-regionales\\/*\\r\\n\\/filieres\\r\\n\\/filieres\\/*\\r\\n\\/diplomes\\r\\n\\/diplomes\\/*\\r\\n\\/anneescolaires\\r\\n\\/anneescolaires\\/*\\r\\n\\/etablissement-annees\\r\\n\\/etablissement-annees\\/*\\r\\n\\/etablissements-filieres\\r\\n\\/etablissements-filieres\\/*\\r\\n\\/examens\\r\\n\\/examens\\/*\\r\\n\\/resultats\\r\\n\\/resultats\\/*\\r\\n\\/resultat-examen\\r\\n\\/resultat-examen\\/*\\r\\n\\/concours\\r\\n\\/concours\\/*\\r\\n\\/orientations\\r\\n\\/orientations\\/*\\r\\n\\/passerelles\\r\\n\\/passerelles\\/*\\r\\n\\/transferts\\r\\n\\/transferts\\/*\\r\\n\\/type-rapports\\r\\n\\/type-rapports\\/*\\r\\n\\/textes\\r\\n\\/textes\\/*\\r\\n\\/type-textes\\r\\n\\/type-textes\\/*\\r\\n\\/annexes\\r\\n\\/annexes\\/*\\r\\n\\/decisions\\r\\n\\/decisions\\/*\\r\\n\\/doc-annexe-cncseps\\r\\n\\/doc-annexe-cncseps\\/*\\r\\n\\/doc-communique-cncseps\\r\\n\\/doc-communique-cncseps\\/*\\r\\n\\/doc-annexe-autorisations\\r\\n\\/doc-annexe-autorisations\\/*\\r\\n\\/doc-communique-autorisations\\r\\n\\/doc-communique-autorisations\\/*\\r\\n\\/communiques\\r\\n\\/communiques\\/*\\r\\n\\/messages\\r\\n\\/messages\\/*\\r\\n\\/messages-deroulants\\r\\n\\/messages-deroulants\\/*\\r\\n\\/newsletters\\r\\n\\/newsletters\\/*\\r\\n\\/popups\\r\\n\\/popups\\/*\\r\\n\\/reseaux-sociauxes\\r\\n\\/reseaux-sociauxes\\/*\\r\\n\\/mediatheques\\r\\n\\/mediatheques\\/*\\r\\n\\/faqs\\r\\n\\/faqs\\/*\\r\\n\\/liens-externes\\r\\n\\/liens-externes\\/*\\r\\n\\/equipes\\r\\n\\/equipes\\/*\\r\\n\\/fonctions\\r\\n\\/fonctions\\/*\\r\\n\\/utilisateurs\\r\\n\\/utilisateurs\\/*\\r\\n\\/demandes\\r\\n\\/demandes\\/*\\r\\n\\/type-demandes\\r\\n\\/type-demandes\\/*\\r\\n\\/rendez-vous\\r\\n\\/rendez-vous\\/*\\r\\n\\/reaffectations\\r\\n\\/reaffectations\\/*\\r\\n\\/partenaires\\r\\n\\/partenaires\\/*\\r\\n\\/souscripteurs\\r\\n\\/souscripteurs\\/*\\r\\n\\/import-liste\\/*\\r\\n\\r\\n\\/auth\\/setting\\r\\n\\/auth\\/login\\r\\n\\/auth\\/logout\\r\\n\\/_handle_form_\\r\\n\\/_handle_action_\\r\\n\\/_handle_selectable_\\r\\n\\/_handle_renderable_\",\"_token\":\"eIKnVVlf9WACAUtmttQMGEeOuKq5OaBtJZIC01z1\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/auth\\/permissions\"}', '2026-11-24 15:07:45', '2026-11-24 15:07:45'),
(728, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-24 15:07:45', '2026-11-24 15:07:45'),
(729, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:08:00', '2026-11-24 15:08:00'),
(730, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:08:06', '2026-11-24 15:08:06'),
(731, 2, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-24 15:08:18', '2026-11-24 15:08:18'),
(732, 2, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-24 15:08:46', '2026-11-24 15:08:46'),
(733, 2, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:08:53', '2026-11-24 15:08:53'),
(734, 2, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-24 15:09:00', '2026-11-24 15:09:00'),
(735, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-24 15:40:09', '2026-11-24 15:40:09'),
(736, 1, 'admin/actualites/create', 'GET', '127.0.0.1', '[]', '2026-11-24 15:40:10', '2026-11-24 15:40:10'),
(737, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-24 15:40:10', '2026-11-24 15:40:10'),
(738, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-24 15:40:10', '2026-11-24 15:40:10'),
(739, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-24 15:41:31', '2026-11-24 15:41:31'),
(740, 1, 'admin/actualites/create', 'GET', '127.0.0.1', '[]', '2026-11-24 15:41:32', '2026-11-24 15:41:32'),
(741, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-24 15:41:32', '2026-11-24 15:41:32'),
(742, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-24 15:41:32', '2026-11-24 15:41:32'),
(743, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-24 15:42:26', '2026-11-24 15:42:26'),
(744, 1, 'admin/actualites/create', 'GET', '127.0.0.1', '[]', '2026-11-24 15:42:27', '2026-11-24 15:42:27'),
(745, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-24 15:42:28', '2026-11-24 15:42:28'),
(746, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-24 15:42:28', '2026-11-24 15:42:28'),
(747, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '[]', '2026-11-24 15:42:29', '2026-11-24 15:42:29'),
(748, 1, 'admin/auth/login', 'GET', '127.0.0.1', '[]', '2026-11-25 09:01:42', '2026-11-25 09:01:42'),
(749, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 09:01:42', '2026-11-25 09:01:42'),
(750, 1, 'admin/examens', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 09:03:05', '2026-11-25 09:03:05'),
(751, 1, 'admin/examens/create', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 09:03:21', '2026-11-25 09:03:21'),
(752, 1, 'admin/examens', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 09:04:00', '2026-11-25 09:04:00'),
(753, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 09:04:19', '2026-11-25 09:04:19'),
(754, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 09:05:17', '2026-11-25 09:05:17'),
(755, 1, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 09:06:27', '2026-11-25 09:06:27'),
(756, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 09:44:04', '2026-11-25 09:44:04'),
(757, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 09:44:49', '2026-11-25 09:44:49'),
(758, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 09:54:03', '2026-11-25 09:54:03'),
(759, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 10:02:59', '2026-11-25 10:02:59'),
(760, 1, 'admin/missions/1/edit', 'GET', '127.0.0.1', '[]', '2026-11-25 10:03:00', '2026-11-25 10:03:00'),
(761, 1, 'admin/missions/1', 'GET', '127.0.0.1', '[]', '2026-11-25 10:03:00', '2026-11-25 10:03:00'),
(762, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 10:04:06', '2026-11-25 10:04:06'),
(763, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 10:06:56', '2026-11-25 10:06:56'),
(764, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 10:16:54', '2026-11-25 10:16:54'),
(765, 1, 'admin/missions/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:17:03', '2026-11-25 10:17:03'),
(766, 1, 'admin/missions/1', 'PUT', '127.0.0.1', '{\"titre\":\"Former des techniciens comp\\u00e9tents\",\"description\":\"Assurer une formation technique et professionnelle de qualit\\u00e9.\",\"article\":\"Former des techniciens comp\\u00e9tents est la premi\\u00e8re mission de la Direction des \\u00c9tablissements d\'Enseignement Priv\\u00e9s (DEEP). Elle consiste \\u00e0 garantir que les \\u00e9tablissements priv\\u00e9s d\'enseignement technique et professionnel offrent une formation de qualit\\u00e9, adapt\\u00e9e aux besoins des jeunes et du monde du travail.\\r\\n\\r\\nPour y parvenir, la DEEP suit les \\u00e9tablissements tout au long de leur existence : instruction des demandes d\'agr\\u00e9ment, d\\u00e9livrance des autorisations d\'exercer, contr\\u00f4le du respect des normes p\\u00e9dagogiques et administratives, et accompagnement des promoteurs dans l\'am\\u00e9lioration de leurs services.\\r\\n\\r\\nLes communiqu\\u00e9s officiels, les documents annexes et l\'annuaire des \\u00e9tablissements, disponibles sur ce site, permettent \\u00e0 chacun de s\'informer : parents, \\u00e9l\\u00e8ves, promoteurs et candidats \\u00e0 l\'ouverture d\'un \\u00e9tablissement.\\r\\n\\r\\nPour toute question sur cette mission ou sur une d\\u00e9marche en cours, prenez rendez-vous en ligne avec un agent de la DEEP depuis la page d\'accueil bien.\",\"created_by\":\"2026-11-16 14:46:47\",\"updated_by\":\"2026-11-16 14:46:47\",\"deleted_by\":\"2026-11-16 14:46:47\",\"_token\":\"DpctzSmkru0BqfXssQIEdFAZAjIxqgAK5KYFfBxo\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/missions\"}', '2026-11-25 10:17:32', '2026-11-25 10:17:32'),
(767, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 10:17:32', '2026-11-25 10:17:32'),
(768, 1, 'admin/missions/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:17:45', '2026-11-25 10:17:45'),
(769, 1, 'admin/missions/1', 'PUT', '127.0.0.1', '{\"titre\":\"Former des techniciens comp\\u00e9tents\",\"description\":\"Assurer une formation technique et professionnelle de qualit\\u00e9.\",\"article\":\"Former des techniciens comp\\u00e9tents est la premi\\u00e8re mission de la Direction des \\u00c9tablissements d\'Enseignement Priv\\u00e9s (DEEP). Elle consiste \\u00e0 garantir que les \\u00e9tablissements priv\\u00e9s d\'enseignement technique et professionnel offrent une formation de qualit\\u00e9, adapt\\u00e9e aux besoins des jeunes et du monde du travail.\\r\\n\\r\\nPour y parvenir, la DEEP suit les \\u00e9tablissements tout au long de leur existence : instruction des demandes d\'agr\\u00e9ment, d\\u00e9livrance des autorisations d\'exercer, contr\\u00f4le du respect des normes p\\u00e9dagogiques et administratives, et accompagnement des promoteurs dans l\'am\\u00e9lioration de leurs services.\\r\\n\\r\\nLes communiqu\\u00e9s officiels, les documents annexes et l\'annuaire des \\u00e9tablissements, disponibles sur ce site, permettent \\u00e0 chacun de s\'informer : parents, \\u00e9l\\u00e8ves, promoteurs et candidats \\u00e0 l\'ouverture d\'un \\u00e9tablissement.\\r\\n\\r\\nPour toute question sur cette mission ou sur une d\\u00e9marche en cours, prenez rendez-vous en ligne avec un agent de la DEEP depuis la page d\'accueil.\",\"created_by\":\"2026-11-16 14:46:47\",\"updated_by\":\"2026-11-16 14:46:47\",\"deleted_by\":\"2026-11-16 14:46:47\",\"_token\":\"DpctzSmkru0BqfXssQIEdFAZAjIxqgAK5KYFfBxo\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/missions\"}', '2026-11-25 10:17:54', '2026-11-25 10:17:54'),
(770, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 10:17:54', '2026-11-25 10:17:54'),
(771, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 10:39:50', '2026-11-25 10:39:50'),
(772, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:43:47', '2026-11-25 10:43:47'),
(773, 1, 'admin/utilisateurs', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:44:35', '2026-11-25 10:44:35'),
(774, 1, 'admin/fonctions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:44:43', '2026-11-25 10:44:43'),
(775, 1, 'admin/equipes', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:44:49', '2026-11-25 10:44:49'),
(776, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:45:11', '2026-11-25 10:45:11'),
(777, 1, 'admin/actualites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:45:17', '2026-11-25 10:45:17'),
(778, 1, 'admin/caroussels', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:45:39', '2026-11-25 10:45:39'),
(779, 1, 'admin/statistiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:45:46', '2026-11-25 10:45:46'),
(780, 1, 'admin/missions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:45:50', '2026-11-25 10:45:50'),
(781, 1, 'admin/organisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:45:53', '2026-11-25 10:45:53'),
(782, 1, 'admin/statistiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:45:56', '2026-11-25 10:45:56'),
(783, 1, 'admin/organisations', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:46:01', '2026-11-25 10:46:01'),
(784, 1, 'admin/domaines', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:46:05', '2026-11-25 10:46:05'),
(785, 1, 'admin/parametres', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:46:41', '2026-11-25 10:46:41'),
(786, 1, 'admin/parametres/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:46:49', '2026-11-25 10:46:49'),
(787, 1, 'admin/parametres/1', 'PUT', '127.0.0.1', '{\"mot_du_directeur\":\"Outil majeur d\\u2019informations sur les activit\\u00e9s de la Direction de l\\u2019Encadrement des Etablissements Priv\\u00e9s (DEEP) du Minist\\u00e8re de l\\u2019Enseignement Technique, de la Formation Professionnelle et de l\\u2019Apprentissage (METFPA), le site Web de la DEEP a pour objectif d\\u2019informer la population sur les activit\\u00e9s de la DEEP qui vont au-del\\u00e0 du contr\\u00f4le des effectifs des \\u00e9l\\u00e8ves affect\\u00e9s de l\\u2019Etat dans les Etablissements priv\\u00e9s, de l\\u2019\\u00e9laboration des d\\u00e9cisions de paiement dus aux fondateurs et l\\u2019octroi d\\u2019agr\\u00e9ment de cr\\u00e9ation et d\\u2019ouverture d\\u2019Etablissements.\\r\\nCe site a pour mission \\u00e9galement de renforcer la communication entre les Fondateurs, le Minist\\u00e8re de l\\u2019Enseignement Technique, de la Formation Professionnelle et de l\\u2019Apprentissage et la DEEP en particulier.\\r\\nChers Fondateurs, la d\\u00e9marche qualit\\u00e9 qui s\\u2019impose \\u00e0 vos Etablissements permettra \\u00e0 la C\\u00f4te d\\u2019Ivoire de renouer avec l\\u2019excellence en mati\\u00e8re de formation dans la sous-r\\u00e9gion voire en Afrique.\\r\\nLe dispositif priv\\u00e9 \\u00e0 lui seul a \\u00e0 sa charge 70?s apprenants de l\\u2019ETFPA.\\r\\nLa DEEP se tient donc \\u00e0 vos c\\u00f4t\\u00e9s pour un partenariat    gagnant \\u2013 gagnant et une insertion sociale r\\u00e9ussie des jeunes ivoiriens sur le march\\u00e9 de l\\u2019emploi.\\r\\nJe vous remercie !\",\"qui_somme_nous\":\"La DEEP est la structure en charge du suivi et du contr\\u00f4le des \\u00e9tablissements d\'enseignement technique et professionnel priv\\u00e9s.\",\"histoires\":\"Cr\\u00e9\\u00e9e pour accompagner le d\\u00e9veloppement de l\'enseignement technique priv\\u00e9, la DEEP \\u0153uvre depuis plusieurs ann\\u00e9es \\u00e0 la professionnalisation du secteur.\",\"a_propos\":\"La DEEP veille au respect des normes p\\u00e9dagogiques et administratives par les \\u00e9tablissements priv\\u00e9s sous sa tutelle.\",\"contacts\":\"Abidjan, Plateau - Tour Administrative\",\"lien_video\":\"https:\\/\\/www.youtube.com\\/watch?v=HtKAZtovnGY\",\"localisation\":\"Abidjan, C\\u00f4te d\'Ivoire\",\"email\":\"contact@deep.gouv.ci\",\"telephone\":\"+225 27 20 21 22 23\",\"_token\":\"DpctzSmkru0BqfXssQIEdFAZAjIxqgAK5KYFfBxo\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/parametres\"}', '2026-11-25 10:47:12', '2026-11-25 10:47:12'),
(788, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-25 10:47:13', '2026-11-25 10:47:13'),
(789, 1, 'admin/parametres/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:47:57', '2026-11-25 10:47:57'),
(790, 1, 'admin/parametres/1', 'PUT', '127.0.0.1', '{\"mot_du_directeur\":\"Outil majeur d\\u2019informations sur les activit\\u00e9s de la Direction de l\\u2019Encadrement des Etablissements Priv\\u00e9s (DEEP) du Minist\\u00e8re de l\\u2019Enseignement Technique, de la Formation Professionnelle et de l\\u2019Apprentissage (METFPA), le site Web de la DEEP a pour objectif d\\u2019informer la population sur les activit\\u00e9s de la DEEP qui vont au-del\\u00e0 du contr\\u00f4le des effectifs des \\u00e9l\\u00e8ves affect\\u00e9s de l\\u2019Etat dans les Etablissements priv\\u00e9s, de l\\u2019\\u00e9laboration des d\\u00e9cisions de paiement dus aux fondateurs et l\\u2019octroi d\\u2019agr\\u00e9ment de cr\\u00e9ation et d\\u2019ouverture d\\u2019Etablissements.\\r\\nCe site a pour mission \\u00e9galement de renforcer la communication entre les Fondateurs, le Minist\\u00e8re de l\\u2019Enseignement Technique, de la Formation Professionnelle et de l\\u2019Apprentissage et la DEEP en particulier.\\r\\nChers Fondateurs, la d\\u00e9marche qualit\\u00e9 qui s\\u2019impose \\u00e0 vos Etablissements permettra \\u00e0 la C\\u00f4te d\\u2019Ivoire de renouer avec l\\u2019excellence en mati\\u00e8re de formation dans la sous-r\\u00e9gion voire en Afrique.\\r\\nLe dispositif priv\\u00e9 \\u00e0 lui seul a \\u00e0 sa charge 70% des apprenants de l\\u2019ETFPA.\\r\\nLa DEEP se tient donc \\u00e0 vos c\\u00f4t\\u00e9s pour un partenariat    gagnant \\u2013 gagnant et une insertion sociale r\\u00e9ussie des jeunes ivoiriens sur le march\\u00e9 de l\\u2019emploi.\\r\\nJe vous remercie !\",\"qui_somme_nous\":\"La DEEP est la structure en charge du suivi et du contr\\u00f4le des \\u00e9tablissements d\'enseignement technique et professionnel priv\\u00e9s.\",\"histoires\":\"Cr\\u00e9\\u00e9e pour accompagner le d\\u00e9veloppement de l\'enseignement technique priv\\u00e9, la DEEP \\u0153uvre depuis plusieurs ann\\u00e9es \\u00e0 la professionnalisation du secteur.\",\"a_propos\":\"La DEEP veille au respect des normes p\\u00e9dagogiques et administratives par les \\u00e9tablissements priv\\u00e9s sous sa tutelle.\",\"contacts\":\"Abidjan, Plateau - Tour Administrative\",\"lien_video\":\"https:\\/\\/www.youtube.com\\/watch?v=HtKAZtovnGY\",\"localisation\":\"Abidjan, C\\u00f4te d\'Ivoire\",\"email\":\"contact@deep.gouv.ci\",\"telephone\":\"+225 27 20 21 22 23\",\"_token\":\"DpctzSmkru0BqfXssQIEdFAZAjIxqgAK5KYFfBxo\",\"_method\":\"PUT\",\"_previous_\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/parametres\"}', '2026-11-25 10:48:28', '2026-11-25 10:48:28'),
(791, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-25 10:48:29', '2026-11-25 10:48:29'),
(792, 1, 'admin', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:51:28', '2026-11-25 10:51:28'),
(793, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 10:51:39', '2026-11-25 10:51:39'),
(794, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 10:52:29', '2026-11-25 10:52:29'),
(795, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:05:17', '2026-11-25 11:05:17'),
(796, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:09:19', '2026-11-25 11:09:19'),
(797, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:09:50', '2026-11-25 11:09:50'),
(798, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:10:39', '2026-11-25 11:10:39'),
(799, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:10:40', '2026-11-25 11:10:40'),
(800, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:11:59', '2026-11-25 11:11:59'),
(801, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:12:00', '2026-11-25 11:12:00'),
(802, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:12:54', '2026-11-25 11:12:54'),
(803, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:13:27', '2026-11-25 11:13:27'),
(804, 1, 'admin/communiques/1/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 11:13:35', '2026-11-25 11:13:35'),
(805, 1, 'admin/communiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 11:13:38', '2026-11-25 11:13:38'),
(806, 1, 'admin/activites', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 11:13:44', '2026-11-25 11:13:44'),
(807, 1, 'admin/statistiques', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 11:14:18', '2026-11-25 11:14:18'),
(808, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:17', '2026-11-25 11:19:17'),
(809, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:18', '2026-11-25 11:19:18'),
(810, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:18', '2026-11-25 11:19:18'),
(811, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:18', '2026-11-25 11:19:18'),
(812, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:18', '2026-11-25 11:19:18'),
(813, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:18', '2026-11-25 11:19:18'),
(814, 1, 'admin/activites/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:19', '2026-11-25 11:19:19'),
(815, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:19', '2026-11-25 11:19:19'),
(816, 1, 'admin/actualites/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:19', '2026-11-25 11:19:19'),
(817, 1, 'admin/caroussels', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:19', '2026-11-25 11:19:19'),
(818, 1, 'admin/caroussels/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:19', '2026-11-25 11:19:19'),
(819, 1, 'admin/statistiques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:19', '2026-11-25 11:19:19'),
(820, 1, 'admin/statistiques/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:19', '2026-11-25 11:19:19'),
(821, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:19', '2026-11-25 11:19:19'),
(822, 1, 'admin/missions/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:19', '2026-11-25 11:19:19'),
(823, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:20', '2026-11-25 11:19:20'),
(824, 1, 'admin/organisations/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:20', '2026-11-25 11:19:20'),
(825, 1, 'admin/domaines', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:20', '2026-11-25 11:19:20'),
(826, 1, 'admin/domaines/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:20', '2026-11-25 11:19:20'),
(827, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:20', '2026-11-25 11:19:20'),
(828, 1, 'admin/parametres/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:20', '2026-11-25 11:19:20'),
(829, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:20', '2026-11-25 11:19:20'),
(830, 1, 'admin/textes-accueil/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:21', '2026-11-25 11:19:21'),
(831, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:21', '2026-11-25 11:19:21'),
(832, 1, 'admin/carrousels/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:21', '2026-11-25 11:19:21'),
(833, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:21', '2026-11-25 11:19:21'),
(834, 1, 'admin/etablissements/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:21', '2026-11-25 11:19:21'),
(835, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:33', '2026-11-25 11:19:33'),
(836, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:33', '2026-11-25 11:19:33'),
(837, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:33', '2026-11-25 11:19:33'),
(838, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:33', '2026-11-25 11:19:33'),
(839, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:33', '2026-11-25 11:19:33'),
(840, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:34', '2026-11-25 11:19:34'),
(841, 1, 'admin/activites/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:34', '2026-11-25 11:19:34'),
(842, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:34', '2026-11-25 11:19:34'),
(843, 1, 'admin/actualites/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:34', '2026-11-25 11:19:34'),
(844, 1, 'admin/caroussels', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:34', '2026-11-25 11:19:34'),
(845, 1, 'admin/caroussels/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:34', '2026-11-25 11:19:34'),
(846, 1, 'admin/statistiques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:34', '2026-11-25 11:19:34'),
(847, 1, 'admin/statistiques/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:35', '2026-11-25 11:19:35'),
(848, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:35', '2026-11-25 11:19:35'),
(849, 1, 'admin/missions/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:35', '2026-11-25 11:19:35'),
(850, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:35', '2026-11-25 11:19:35'),
(851, 1, 'admin/organisations/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:35', '2026-11-25 11:19:35'),
(852, 1, 'admin/domaines', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:35', '2026-11-25 11:19:35'),
(853, 1, 'admin/domaines/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:35', '2026-11-25 11:19:35'),
(854, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:35', '2026-11-25 11:19:35'),
(855, 1, 'admin/parametres/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:36', '2026-11-25 11:19:36'),
(856, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:36', '2026-11-25 11:19:36'),
(857, 1, 'admin/textes-accueil/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:36', '2026-11-25 11:19:36'),
(858, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:36', '2026-11-25 11:19:36'),
(859, 1, 'admin/carrousels/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:36', '2026-11-25 11:19:36'),
(860, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:36', '2026-11-25 11:19:36'),
(861, 1, 'admin/etablissements/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:37', '2026-11-25 11:19:37'),
(862, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:59', '2026-11-25 11:19:59'),
(863, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:59', '2026-11-25 11:19:59'),
(864, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:59', '2026-11-25 11:19:59'),
(865, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:59', '2026-11-25 11:19:59'),
(866, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-11-25 11:19:59', '2026-11-25 11:19:59'),
(867, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:00', '2026-11-25 11:20:00'),
(868, 1, 'admin/activites/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:00', '2026-11-25 11:20:00'),
(869, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:00', '2026-11-25 11:20:00'),
(870, 1, 'admin/actualites/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:00', '2026-11-25 11:20:00'),
(871, 1, 'admin/caroussels', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:00', '2026-11-25 11:20:00'),
(872, 1, 'admin/caroussels/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:00', '2026-11-25 11:20:00'),
(873, 1, 'admin/statistiques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:00', '2026-11-25 11:20:00'),
(874, 1, 'admin/statistiques/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:00', '2026-11-25 11:20:00'),
(875, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:01', '2026-11-25 11:20:01'),
(876, 1, 'admin/missions/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:01', '2026-11-25 11:20:01'),
(877, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:01', '2026-11-25 11:20:01'),
(878, 1, 'admin/organisations/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:01', '2026-11-25 11:20:01'),
(879, 1, 'admin/domaines', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:01', '2026-11-25 11:20:01'),
(880, 1, 'admin/domaines/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:01', '2026-11-25 11:20:01'),
(881, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:01', '2026-11-25 11:20:01'),
(882, 1, 'admin/parametres/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:02', '2026-11-25 11:20:02'),
(883, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:02', '2026-11-25 11:20:02'),
(884, 1, 'admin/textes-accueil/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:02', '2026-11-25 11:20:02'),
(885, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:02', '2026-11-25 11:20:02'),
(886, 1, 'admin/carrousels/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:02', '2026-11-25 11:20:02'),
(887, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:02', '2026-11-25 11:20:02'),
(888, 1, 'admin/etablissements/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:02', '2026-11-25 11:20:02'),
(889, 1, 'admin/directions-regionales', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:03', '2026-11-25 11:20:03'),
(890, 1, 'admin/directions-regionales/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:03', '2026-11-25 11:20:03'),
(891, 1, 'admin/filieres', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:03', '2026-11-25 11:20:03');
INSERT INTO `admin_operation_log` (`id`, `user_id`, `path`, `method`, `ip`, `input`, `created_at`, `updated_at`) VALUES
(892, 1, 'admin/filieres/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:03', '2026-11-25 11:20:03'),
(893, 1, 'admin/diplomes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:03', '2026-11-25 11:20:03'),
(894, 1, 'admin/diplomes/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:03', '2026-11-25 11:20:03'),
(895, 1, 'admin/anneescolaires', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:03', '2026-11-25 11:20:03'),
(896, 1, 'admin/anneescolaires/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:04', '2026-11-25 11:20:04'),
(897, 1, 'admin/etablissement-annees', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:04', '2026-11-25 11:20:04'),
(898, 1, 'admin/etablissement-annees/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:04', '2026-11-25 11:20:04'),
(899, 1, 'admin/etablissements-filieres', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:04', '2026-11-25 11:20:04'),
(900, 1, 'admin/etablissements-filieres/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:04', '2026-11-25 11:20:04'),
(901, 1, 'admin/examens', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:04', '2026-11-25 11:20:04'),
(902, 1, 'admin/examens/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:04', '2026-11-25 11:20:04'),
(903, 1, 'admin/resultats', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:05', '2026-11-25 11:20:05'),
(904, 1, 'admin/resultats/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:05', '2026-11-25 11:20:05'),
(905, 1, 'admin/resultat-examen', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:05', '2026-11-25 11:20:05'),
(906, 1, 'admin/resultat-examen/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:05', '2026-11-25 11:20:05'),
(907, 1, 'admin/concours', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:05', '2026-11-25 11:20:05'),
(908, 1, 'admin/concours/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:05', '2026-11-25 11:20:05'),
(909, 1, 'admin/orientations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:05', '2026-11-25 11:20:05'),
(910, 1, 'admin/orientations/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:06', '2026-11-25 11:20:06'),
(911, 1, 'admin/passerelles', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:06', '2026-11-25 11:20:06'),
(912, 1, 'admin/passerelles/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:06', '2026-11-25 11:20:06'),
(913, 1, 'admin/transferts', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:06', '2026-11-25 11:20:06'),
(914, 1, 'admin/transferts/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:06', '2026-11-25 11:20:06'),
(915, 1, 'admin/type-rapports', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:06', '2026-11-25 11:20:06'),
(916, 1, 'admin/type-rapports/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:07', '2026-11-25 11:20:07'),
(917, 1, 'admin/textes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:07', '2026-11-25 11:20:07'),
(918, 1, 'admin/textes/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:07', '2026-11-25 11:20:07'),
(919, 1, 'admin/type-textes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:07', '2026-11-25 11:20:07'),
(920, 1, 'admin/type-textes/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:07', '2026-11-25 11:20:07'),
(921, 1, 'admin/annexes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:08', '2026-11-25 11:20:08'),
(922, 1, 'admin/annexes/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:08', '2026-11-25 11:20:08'),
(923, 1, 'admin/decisions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:08', '2026-11-25 11:20:08'),
(924, 1, 'admin/decisions/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:08', '2026-11-25 11:20:08'),
(925, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:08', '2026-11-25 11:20:08'),
(926, 1, 'admin/doc-annexe-cncseps/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:09', '2026-11-25 11:20:09'),
(927, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:09', '2026-11-25 11:20:09'),
(928, 1, 'admin/doc-communique-cncseps/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:09', '2026-11-25 11:20:09'),
(929, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:09', '2026-11-25 11:20:09'),
(930, 1, 'admin/doc-annexe-autorisations/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:09', '2026-11-25 11:20:09'),
(931, 1, 'admin/doc-communique-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:10', '2026-11-25 11:20:10'),
(932, 1, 'admin/doc-communique-autorisations/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:10', '2026-11-25 11:20:10'),
(933, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:10', '2026-11-25 11:20:10'),
(934, 1, 'admin/communiques/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:10', '2026-11-25 11:20:10'),
(935, 1, 'admin/messages', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:10', '2026-11-25 11:20:10'),
(936, 1, 'admin/messages/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:10', '2026-11-25 11:20:10'),
(937, 1, 'admin/messages-deroulants', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:11', '2026-11-25 11:20:11'),
(938, 1, 'admin/messages-deroulants/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:11', '2026-11-25 11:20:11'),
(939, 1, 'admin/newsletters', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:11', '2026-11-25 11:20:11'),
(940, 1, 'admin/newsletters/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:11', '2026-11-25 11:20:11'),
(941, 1, 'admin/popups', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:12', '2026-11-25 11:20:12'),
(942, 1, 'admin/popups/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:12', '2026-11-25 11:20:12'),
(943, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:12', '2026-11-25 11:20:12'),
(944, 1, 'admin/reseaux-sociauxes/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:12', '2026-11-25 11:20:12'),
(945, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:13', '2026-11-25 11:20:13'),
(946, 1, 'admin/mediatheques/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:13', '2026-11-25 11:20:13'),
(947, 1, 'admin/faqs', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:13', '2026-11-25 11:20:13'),
(948, 1, 'admin/faqs/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:13', '2026-11-25 11:20:13'),
(949, 1, 'admin/liens-externes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:13', '2026-11-25 11:20:13'),
(950, 1, 'admin/liens-externes/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:14', '2026-11-25 11:20:14'),
(951, 1, 'admin/equipes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:14', '2026-11-25 11:20:14'),
(952, 1, 'admin/equipes/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:14', '2026-11-25 11:20:14'),
(953, 1, 'admin/fonctions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:14', '2026-11-25 11:20:14'),
(954, 1, 'admin/fonctions/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:15', '2026-11-25 11:20:15'),
(955, 1, 'admin/utilisateurs', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:15', '2026-11-25 11:20:15'),
(956, 1, 'admin/utilisateurs/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:15', '2026-11-25 11:20:15'),
(957, 1, 'admin/demandes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:15', '2026-11-25 11:20:15'),
(958, 1, 'admin/demandes/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:15', '2026-11-25 11:20:15'),
(959, 1, 'admin/type-demandes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:16', '2026-11-25 11:20:16'),
(960, 1, 'admin/type-demandes/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:16', '2026-11-25 11:20:16'),
(961, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:16', '2026-11-25 11:20:16'),
(962, 1, 'admin/rendez-vous/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:16', '2026-11-25 11:20:16'),
(963, 1, 'admin/reaffectations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:17', '2026-11-25 11:20:17'),
(964, 1, 'admin/reaffectations/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:17', '2026-11-25 11:20:17'),
(965, 1, 'admin/partenaires', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:17', '2026-11-25 11:20:17'),
(966, 1, 'admin/partenaires/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:17', '2026-11-25 11:20:17'),
(967, 1, 'admin/souscripteurs', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:18', '2026-11-25 11:20:18'),
(968, 1, 'admin/souscripteurs/create', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:18', '2026-11-25 11:20:18'),
(969, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:40', '2026-11-25 11:20:40'),
(970, 1, 'admin/auth/users', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:40', '2026-11-25 11:20:40'),
(971, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:41', '2026-11-25 11:20:41'),
(972, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:42', '2026-11-25 11:20:42'),
(973, 1, 'admin/auth/menu', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:43', '2026-11-25 11:20:43'),
(974, 1, 'admin/activites', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:44', '2026-11-25 11:20:44'),
(975, 1, 'admin/actualites', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:45', '2026-11-25 11:20:45'),
(976, 1, 'admin/caroussels', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:46', '2026-11-25 11:20:46'),
(977, 1, 'admin/statistiques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:47', '2026-11-25 11:20:47'),
(978, 1, 'admin/missions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:48', '2026-11-25 11:20:48'),
(979, 1, 'admin/organisations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:48', '2026-11-25 11:20:48'),
(980, 1, 'admin/domaines', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:49', '2026-11-25 11:20:49'),
(981, 1, 'admin/parametres', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:50', '2026-11-25 11:20:50'),
(982, 1, 'admin/textes-accueil', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:51', '2026-11-25 11:20:51'),
(983, 1, 'admin/carrousels', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:52', '2026-11-25 11:20:52'),
(984, 1, 'admin/etablissements', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:52', '2026-11-25 11:20:52'),
(985, 1, 'admin/directions-regionales', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:53', '2026-11-25 11:20:53'),
(986, 1, 'admin/filieres', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:54', '2026-11-25 11:20:54'),
(987, 1, 'admin/diplomes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:55', '2026-11-25 11:20:55'),
(988, 1, 'admin/anneescolaires', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:55', '2026-11-25 11:20:55'),
(989, 1, 'admin/etablissement-annees', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:56', '2026-11-25 11:20:56'),
(990, 1, 'admin/etablissements-filieres', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:57', '2026-11-25 11:20:57'),
(991, 1, 'admin/examens', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:58', '2026-11-25 11:20:58'),
(992, 1, 'admin/resultats', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:58', '2026-11-25 11:20:58'),
(993, 1, 'admin/resultat-examen', 'GET', '127.0.0.1', '[]', '2026-11-25 11:20:59', '2026-11-25 11:20:59'),
(994, 1, 'admin/concours', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:00', '2026-11-25 11:21:00'),
(995, 1, 'admin/orientations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:01', '2026-11-25 11:21:01'),
(996, 1, 'admin/passerelles', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:01', '2026-11-25 11:21:01'),
(997, 1, 'admin/transferts', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:02', '2026-11-25 11:21:02'),
(998, 1, 'admin/type-rapports', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:03', '2026-11-25 11:21:03'),
(999, 1, 'admin/textes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:04', '2026-11-25 11:21:04'),
(1000, 1, 'admin/type-textes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:04', '2026-11-25 11:21:04'),
(1001, 1, 'admin/annexes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:05', '2026-11-25 11:21:05'),
(1002, 1, 'admin/decisions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:06', '2026-11-25 11:21:06'),
(1003, 1, 'admin/doc-annexe-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:07', '2026-11-25 11:21:07'),
(1004, 1, 'admin/doc-communique-cncseps', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:07', '2026-11-25 11:21:07'),
(1005, 1, 'admin/doc-annexe-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:08', '2026-11-25 11:21:08'),
(1006, 1, 'admin/doc-communique-autorisations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:09', '2026-11-25 11:21:09'),
(1007, 1, 'admin/communiques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:10', '2026-11-25 11:21:10'),
(1008, 1, 'admin/messages', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:10', '2026-11-25 11:21:10'),
(1009, 1, 'admin/messages-deroulants', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:11', '2026-11-25 11:21:11'),
(1010, 1, 'admin/newsletters', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:12', '2026-11-25 11:21:12'),
(1011, 1, 'admin/popups', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:13', '2026-11-25 11:21:13'),
(1012, 1, 'admin/reseaux-sociauxes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:13', '2026-11-25 11:21:13'),
(1013, 1, 'admin/mediatheques', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:14', '2026-11-25 11:21:14'),
(1014, 1, 'admin/faqs', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:15', '2026-11-25 11:21:15'),
(1015, 1, 'admin/liens-externes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:16', '2026-11-25 11:21:16'),
(1016, 1, 'admin/equipes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:17', '2026-11-25 11:21:17'),
(1017, 1, 'admin/fonctions', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:18', '2026-11-25 11:21:18'),
(1018, 1, 'admin/utilisateurs', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:18', '2026-11-25 11:21:18'),
(1019, 1, 'admin/demandes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:19', '2026-11-25 11:21:19'),
(1020, 1, 'admin/type-demandes', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:20', '2026-11-25 11:21:20'),
(1021, 1, 'admin/rendez-vous', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:21', '2026-11-25 11:21:21'),
(1022, 1, 'admin/reaffectations', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:21', '2026-11-25 11:21:21'),
(1023, 1, 'admin/partenaires', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:22', '2026-11-25 11:21:22'),
(1024, 1, 'admin/souscripteurs', 'GET', '127.0.0.1', '[]', '2026-11-25 11:21:23', '2026-11-25 11:21:23'),
(1025, 1, 'admin/resultats', 'GET', '127.0.0.1', '[]', '2026-11-25 11:23:11', '2026-11-25 11:23:11'),
(1026, 1, 'admin/auth/login', 'GET', '127.0.0.1', '[]', '2026-11-25 13:51:55', '2026-11-25 13:51:55'),
(1027, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 13:51:56', '2026-11-25 13:51:56'),
(1028, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 14:58:39', '2026-11-25 14:58:39'),
(1029, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 14:58:45', '2026-11-25 14:58:45'),
(1030, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 14:58:57', '2026-11-25 14:58:57'),
(1031, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '[]', '2026-11-25 14:59:07', '2026-11-25 14:59:07'),
(1032, 1, 'admin/auth/roles/6/edit', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 14:59:11', '2026-11-25 14:59:11'),
(1033, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 14:59:39', '2026-11-25 14:59:39'),
(1034, 1, 'admin/auth/permissions', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 15:00:04', '2026-11-25 15:00:04'),
(1035, 1, 'admin/auth/roles', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 15:00:10', '2026-11-25 15:00:10'),
(1036, 1, 'admin/auth/logout', 'GET', '127.0.0.1', '{\"_pjax\":\"#pjax-container\"}', '2026-11-25 15:09:09', '2026-11-25 15:09:09'),
(1037, 1, 'admin', 'GET', '127.0.0.1', '[]', '2026-11-25 15:11:17', '2026-11-25 15:11:17');

-- --------------------------------------------------------

--
-- Structure de la table `admin_permissions`
--

DROP TABLE IF EXISTS `admin_permissions`;
CREATE TABLE IF NOT EXISTS `admin_permissions` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `http_method` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `http_path` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_permissions_name_unique` (`name`),
  UNIQUE KEY `admin_permissions_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin_permissions`
--

INSERT INTO `admin_permissions` (`id`, `name`, `slug`, `http_method`, `http_path`, `created_at`, `updated_at`) VALUES
(1, 'All permission', '*', '', '*', NULL, NULL),
(2, 'Dashboard', 'dashboard', 'GET', '/', NULL, NULL),
(3, 'Login', 'auth.login', '', '/auth/login\r\n/auth/logout', NULL, NULL),
(4, 'User setting', 'auth.setting', 'GET,PUT', '/auth/setting', NULL, NULL),
(5, 'Auth management', 'auth.management', '', '/auth/roles\r\n/auth/permissions\r\n/auth/menu\r\n/auth/logs', NULL, NULL),
(59, 'Accès plateforme hors administration', 'acces.plateforme', '', '/\r\n/activites\r\n/activites/*\r\n/actualites\r\n/actualites/*\r\n/caroussels\r\n/caroussels/*\r\n/carrousels\r\n/carrousels/*\r\n/statistiques\r\n/statistiques/*\r\n/missions\r\n/missions/*\r\n/organisations\r\n/organisations/*\r\n/domaines\r\n/domaines/*\r\n/parametres\r\n/parametres/*\r\n/textes-accueil\r\n/textes-accueil/*\r\n/etablissements\r\n/etablissements/*\r\n/directions-regionales\r\n/directions-regionales/*\r\n/filieres\r\n/filieres/*\r\n/diplomes\r\n/diplomes/*\r\n/anneescolaires\r\n/anneescolaires/*\r\n/etablissement-annees\r\n/etablissement-annees/*\r\n/etablissements-filieres\r\n/etablissements-filieres/*\r\n/examens\r\n/examens/*\r\n/resultats\r\n/resultats/*\r\n/resultat-examen\r\n/resultat-examen/*\r\n/concours\r\n/concours/*\r\n/orientations\r\n/orientations/*\r\n/passerelles\r\n/passerelles/*\r\n/transferts\r\n/transferts/*\r\n/type-rapports\r\n/type-rapports/*\r\n/textes\r\n/textes/*\r\n/type-textes\r\n/type-textes/*\r\n/annexes\r\n/annexes/*\r\n/decisions\r\n/decisions/*\r\n/doc-annexe-cncseps\r\n/doc-annexe-cncseps/*\r\n/doc-communique-cncseps\r\n/doc-communique-cncseps/*\r\n/doc-annexe-autorisations\r\n/doc-annexe-autorisations/*\r\n/doc-communique-autorisations\r\n/doc-communique-autorisations/*\r\n/communiques\r\n/communiques/*\r\n/messages\r\n/messages/*\r\n/messages-deroulants\r\n/messages-deroulants/*\r\n/newsletters\r\n/newsletters/*\r\n/popups\r\n/popups/*\r\n/reseaux-sociauxes\r\n/reseaux-sociauxes/*\r\n/mediatheques\r\n/mediatheques/*\r\n/faqs\r\n/faqs/*\r\n/liens-externes\r\n/liens-externes/*\r\n/equipes\r\n/equipes/*\r\n/fonctions\r\n/fonctions/*\r\n/utilisateurs\r\n/utilisateurs/*\r\n/demandes\r\n/demandes/*\r\n/type-demandes\r\n/type-demandes/*\r\n/rendez-vous\r\n/rendez-vous/*\r\n/reaffectations\r\n/reaffectations/*\r\n/partenaires\r\n/partenaires/*\r\n/souscripteurs\r\n/souscripteurs/*\r\n/import-liste/*\r\n\r\n/auth/setting\r\n/auth/login\r\n/auth/logout\r\n/_handle_form_\r\n/_handle_action_\r\n/_handle_selectable_\r\n/_handle_renderable_', '2026-11-24 14:55:58', '2026-11-24 15:06:08'),
(58, 'Permissions au menu du dashbord', 'PermissionsPlateformeSeeder.php', '', NULL, '2026-11-24 14:31:46', '2026-11-24 14:31:46');

-- --------------------------------------------------------

--
-- Structure de la table `admin_roles`
--

DROP TABLE IF EXISTS `admin_roles`;
CREATE TABLE IF NOT EXISTS `admin_roles` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_roles_name_unique` (`name`),
  UNIQUE KEY `admin_roles_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin_roles`
--

INSERT INTO `admin_roles` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'administrator', '2026-06-10 15:46:00', '2026-06-10 15:46:00'),
(5, 'deep', 'deep', '2026-11-24 14:46:19', '2026-11-24 14:46:19'),
(6, 'Gestionnaire', 'gestionnaire', '2026-11-24 14:55:58', '2026-11-24 14:55:58');

-- --------------------------------------------------------

--
-- Structure de la table `admin_role_menu`
--

DROP TABLE IF EXISTS `admin_role_menu`;
CREATE TABLE IF NOT EXISTS `admin_role_menu` (
  `role_id` int NOT NULL,
  `menu_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `admin_role_menu_role_id_menu_id_index` (`role_id`,`menu_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin_role_menu`
--

INSERT INTO `admin_role_menu` (`role_id`, `menu_id`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `admin_role_permissions`
--

DROP TABLE IF EXISTS `admin_role_permissions`;
CREATE TABLE IF NOT EXISTS `admin_role_permissions` (
  `role_id` int NOT NULL,
  `permission_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `admin_role_permissions_role_id_permission_id_index` (`role_id`,`permission_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin_role_permissions`
--

INSERT INTO `admin_role_permissions` (`role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL),
(6, 59, NULL, NULL),
(5, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `admin_role_users`
--

DROP TABLE IF EXISTS `admin_role_users`;
CREATE TABLE IF NOT EXISTS `admin_role_users` (
  `role_id` int NOT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `admin_role_users_role_id_user_id_index` (`role_id`,`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin_role_users`
--

INSERT INTO `admin_role_users` (`role_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL),
(6, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_users_username_unique` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `name`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$asYS9HN9J7M.J797Oy20z.um5uDxutAGf9oU0JLzjoXee4IMwCPfm', 'Administrator', NULL, '7rGXK0USY33F5Fqo3V3GLnuadjPajwMsDCwxO91CxQDrBzW28k7vmUv2h9JB', '2026-06-10 15:46:00', '2026-06-10 15:46:00'),
(2, 'deep', '$2y$10$Ojt3cBEIrgrR.uaAFGxHROK5dv.TMrghL1euKXsiSR5Kf0jGjeGgi', 'Direction de l’Encadrement des Etablissements Privés (DEEP)', NULL, 'SZBEL7yIDLudof2Pk7YmOHEnRYC0IxdokzTumoNczfGDS9zCW1GAZ5LC5wbM', '2026-11-24 14:10:19', '2026-11-24 14:10:19');

-- --------------------------------------------------------

--
-- Structure de la table `admin_user_permissions`
--

DROP TABLE IF EXISTS `admin_user_permissions`;
CREATE TABLE IF NOT EXISTS `admin_user_permissions` (
  `user_id` int NOT NULL,
  `permission_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `admin_user_permissions_user_id_permission_id_index` (`user_id`,`permission_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin_user_permissions`
--

INSERT INTO `admin_user_permissions` (`user_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(2, 2, NULL, NULL),
(2, 3, NULL, NULL),
(2, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `anneescolaires`
--

DROP TABLE IF EXISTS `anneescolaires`;
CREATE TABLE IF NOT EXISTS `anneescolaires` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abreviation` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `anneescolaires`
--

INSERT INTO `anneescolaires` (`id`, `libelle`, `abreviation`, `created_at`, `updated_at`) VALUES
(1, '2023-2024', '23/2024', '2026-06-10 16:25:14', '2026-06-10 16:25:14'),
(2, '2024-2025', '24/2025', '2026-06-10 16:25:14', '2026-06-10 16:25:14'),
(3, '2025-2026', '25/2026', '2026-06-10 16:25:14', '2026-06-10 16:25:14');

-- --------------------------------------------------------

--
-- Structure de la table `annexe`
--

DROP TABLE IF EXISTS `annexe`;
CREATE TABLE IF NOT EXISTS `annexe` (
  `id` int NOT NULL,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lien` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `annexe`
--

INSERT INTO `annexe` (`id`, `titre`, `lien`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Annuaire des établissements agréés', 'files/1c8f3494c45f423d216a8ee190fcf3f2.pdf', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Liste des pièces à fournir', 'files/2416a7a9c746e9e86293edc6557e1a51.pdf', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `caroussels`
--

DROP TABLE IF EXISTS `caroussels`;
CREATE TABLE IF NOT EXISTS `caroussels` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lien_action` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `ordre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `caroussels`
--

INSERT INTO `caroussels` (`id`, `titre`, `description`, `image_url`, `lien_action`, `active`, `ordre`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Excellence dans l\'enseignement technique', 'La DEEP au service des établissements privés', 'images/deepimg.jpg', '#', 1, '1', '2026-06-10 16:25:14', '2026-06-10 16:59:07', NULL, NULL, NULL, NULL),
(2, 'Procédures dématérialisées', 'Effectuez vos demandes en ligne', 'images/45f0817d71a5236b621234dfae10d10a.jpg', '#', 1, '2', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Accompagnement des établissements', 'Un suivi personnalisé pour chaque établissement', 'images/53f7c5e15da84356c6590b51c0715621.jpeg', '#', 1, '3', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `carrousels`
--

DROP TABLE IF EXISTS `carrousels`;
CREATE TABLE IF NOT EXISTS `carrousels` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `carrousels`
--

INSERT INTO `carrousels` (`id`, `titre`, `description`, `image_url`, `active`, `created_at`, `updated_at`) VALUES
(1, 'Bienvenue sur la plateforme DEEP', 'Découvrez tous nos services et documents pour l\'enseignement privé en Côte d\'Ivoire', 'images/b82e4762e753ff98267e82c0500ff54c.jpg', 1, '2026-06-10 15:46:09', '2026-11-10 16:03:47'),
(2, 'CNCSEP - Excellence Éducative', 'Le Comité National de Coordination du Suivi des Établissements Privés', 'images/758ea8fc78ed35029f9bfdc021bd3fdb.jpg', 1, '2026-06-10 15:46:09', '2026-06-10 16:25:14'),
(3, 'Documents Administratifs', 'Accédez à tous les formulaires et documents nécessaires', 'images/04c5edb13fb76618712bf7210d954186.jpg', 1, '2026-06-10 15:46:09', '2026-11-10 16:03:03');

-- --------------------------------------------------------

--
-- Structure de la table `communique`
--

DROP TABLE IF EXISTS `communique`;
CREATE TABLE IF NOT EXISTS `communique` (
  `id` int NOT NULL,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fichier` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `categorie` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_publication` datetime DEFAULT NULL,
  `flash_info` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `communique`
--

INSERT INTO `communique` (`id`, `titre`, `fichier`, `categorie`, `date_publication`, `flash_info`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Ouverture des inscriptions pour l\'année scolaire 2026-2027', 'files/625113731_850602531305731_2021483373036334117_n.jpg', 'Communiqué', '2026-06-09 00:00:00', 1, '2026-06-10 16:25:14', '2026-11-16 15:13:56', NULL, NULL, NULL, NULL),
(2, 'Suspension temporaire des dépôts de dossiers le 15 juin', 'files/8f816eecb2a0eddb1c3b47edf72a3cca.jpg', 'Information', '2026-06-10 00:00:00', 1, '2026-06-10 16:25:14', '2026-11-16 15:15:08', NULL, NULL, NULL, NULL),
(3, 'Réunion des directeurs d\'établissements privés', 'files/e77da8d7410773fbe3f1f157e642c0e4.jpg', 'Communiqué', '2026-06-08 00:00:00', 1, '2026-06-10 16:25:14', '2026-11-16 15:14:35', NULL, NULL, NULL, NULL),
(4, 'Calendrier des examens 2025-2026', 'files/7b018a18f10b31ff1278393613a72bae.jpg', 'Examens', '2026-05-31 00:00:00', 0, '2026-06-10 16:25:14', '2026-11-16 15:14:45', NULL, NULL, NULL, NULL),
(5, 'Note de service relative aux rapports d\'activités', 'files/054c5c5fe1554544a659c82f9cd68cc0.jpg', 'Note de service', '2026-05-21 00:00:00', 0, '2026-06-10 16:25:14', '2026-11-16 15:14:56', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `concours`
--

DROP TABLE IF EXISTS `concours`;
CREATE TABLE IF NOT EXISTS `concours` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lien` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `concours`
--

INSERT INTO `concours` (`id`, `titre`, `description`, `image`, `lien`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Concours d\'entrée en BTS', 'Concours national d\'accès aux filières BTS', 'images/images (1).jpg', '#', '2026-06-10 16:25:14', '2026-11-24 09:42:51', NULL, '2026-11-24 09:41:48', '2026-11-24 09:41:48', '2026-11-24 09:41:48'),
(2, 'Concours CAP', 'Concours d\'accès aux centres de formation CAP', 'images/ace6e92d6d8094967eb55f6ebd9110d9.jpg', '#', '2026-06-10 16:25:14', '2026-11-24 09:43:03', NULL, '2026-11-24 09:42:55', '2026-11-24 09:42:55', '2026-11-24 09:42:55');

-- --------------------------------------------------------

--
-- Structure de la table `decisions`
--

DROP TABLE IF EXISTS `decisions`;
CREATE TABLE IF NOT EXISTS `decisions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `document_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_decision` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `decisions`
--

INSERT INTO `decisions` (`id`, `titre`, `description`, `document_url`, `date_decision`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Décision portant agrément de l\'Institut Privé Technique d\'Abidjan', 'Agrément délivré pour la filière Informatique de Gestion.', 'files/1c8f3494c45f423d216a8ee190fcf3f2.pdf', '2026-04-11 16:25:14', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Décision de réaffectation - ETB-002', 'Réaffectation administrative de l\'établissement.', 'files/2416a7a9c746e9e86293edc6557e1a51.pdf', '2026-04-26 16:25:14', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Décision portant autorisation d\'exercer', 'Autorisation accordée à 12 enseignants du privé.', 'files/2602d75dcbd607722ae1e37f7f42d160.pdf', '2026-05-26 16:25:14', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `demandes`
--

DROP TABLE IF EXISTS `demandes`;
CREATE TABLE IF NOT EXISTS `demandes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `demandes`
--

INSERT INTO `demandes` (`id`, `titre`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Demande d\'autorisation d\'ouverture', 'Formulaire de demande d\'ouverture d\'un établissement privé.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Demande d\'autorisation d\'exercer', 'Formulaire de demande d\'autorisation d\'exercer pour enseignants.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Demande de transfert', 'Formulaire de demande de transfert d\'établissement.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `diplomes`
--

DROP TABLE IF EXISTS `diplomes`;
CREATE TABLE IF NOT EXISTS `diplomes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre_annee` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `diplomes`
--

INSERT INTO `diplomes` (`id`, `libelle`, `nombre_annee`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'CAP - Certificat d\'Aptitude Professionnelle', '2', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'BT - Brevet de Technicien', '3', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'BTS - Brevet de Technicien Supérieur', '2', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 'Licence Professionnelle', '3', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `directions_regionales`
--

DROP TABLE IF EXISTS `directions_regionales`;
CREATE TABLE IF NOT EXISTS `directions_regionales` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `chef_lieu` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ressort_territorial` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom_et_prenom` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `directions_regionales`
--

INSERT INTO `directions_regionales` (`id`, `chef_lieu`, `libelle`, `ressort_territorial`, `nom_et_prenom`, `contact`, `email`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Abidjan', 'Direction Régionale d\'Abidjan', 'Abidjan et environs', 'Konan Yao', '+225 01 02 03 04 05', 'dr.abidjan@deep.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Yamoussoukro', 'Direction Régionale de Yamoussoukro', 'District de Yamoussoukro', 'Aka Affoue', '+225 01 02 03 04 06', 'dr.yamoussoukro@deep.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Bouaké', 'Direction Régionale de Bouaké', 'Région du Gbêkê', 'Coulibaly Ibrahim', '+225 01 02 03 04 07', 'dr.bouake@deep.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 'San Pedro', 'Direction Régionale de San Pedro', 'Région de San Pedro', 'Tape Marie', '+225 01 02 03 04 08', 'dr.sanpedro@deep.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `doc_annexe_autorisation`
--

DROP TABLE IF EXISTS `doc_annexe_autorisation`;
CREATE TABLE IF NOT EXISTS `doc_annexe_autorisation` (
  `id` int NOT NULL,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `titre` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `doc_annexe_autorisation`
--

INSERT INTO `doc_annexe_autorisation` (`id`, `libelle`, `description`, `active`, `titre`) VALUES
(1, 'Annexe demande d\'autorisation - Pièces administratives', 'Liste des pièces administratives à fournir.', 1, 'Autorisation d\'exercer'),
(2, 'files/7fb8b550b26d90986ee2463850565fd8.jpg', 'Liste des pièces pédagogiques à fournir.', 1, 'Annexe');

-- --------------------------------------------------------

--
-- Structure de la table `doc_annexe_cncsep`
--

DROP TABLE IF EXISTS `doc_annexe_cncsep`;
CREATE TABLE IF NOT EXISTS `doc_annexe_cncsep` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `active` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `doc_annexe_cncsep`
--

INSERT INTO `doc_annexe_cncsep` (`id`, `libelle`, `titre`, `description`, `active`) VALUES
(1, 'files/4a4cb753e06b693f4eba1376d7214eb8.jpg', 'Annexe au communiqué CNCSEP n°001', 'Liste des établissements concernés.', '1'),
(2, 'files/bfda90a13573b2277f2a74791d6414f1.jpg', 'Annexe au communiqué CNCSEP n°002', 'Modèle de fiche de renseignement.', '1');

-- --------------------------------------------------------

--
-- Structure de la table `doc_communique_autorisation`
--

DROP TABLE IF EXISTS `doc_communique_autorisation`;
CREATE TABLE IF NOT EXISTS `doc_communique_autorisation` (
  `id` int NOT NULL,
  `libelle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `doc_communique_autorisation`
--

INSERT INTO `doc_communique_autorisation` (`id`, `libelle`, `titre`, `description`, `active`) VALUES
(1, 'files/d541a9fb3653c0ec35bf9d782515c937.jpg', 'Liste des établissements autorisés - 1ère vague 2026', 'Publication de la première liste des établissements autorisés.', 1),
(2, 'files/26cb7c77576cf91cb6c66f88402a4b18.jpg', 'Liste des établissements autorisés - 2ème vague 2026', 'Publication de la seconde liste des établissements autorisés.', 1);

-- --------------------------------------------------------

--
-- Structure de la table `doc_communique_cncsep`
--

DROP TABLE IF EXISTS `doc_communique_cncsep`;
CREATE TABLE IF NOT EXISTS `doc_communique_cncsep` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `doc_communique_cncsep`
--

INSERT INTO `doc_communique_cncsep` (`id`, `libelle`, `titre`, `description`, `active`, `created_at`, `updated_at`) VALUES
(1, 'files/4de1a0e43241c1c99fd27859cc3a6e2d.jpg', 'Session ordinaire 2026 du CNCSEP', 'Communiqué relatif à la tenue de la session ordinaire 2026.', 1, '2026-06-10 16:25:14', '2026-11-16 16:08:38'),
(2, 'files/dc6fafd447514ac3836f4a1e4df08b5e.jpg', 'Calendrier des sessions du CNCSEP', 'Publication du calendrier annuel des sessions.', 1, '2026-06-10 16:25:14', '2026-11-16 16:08:50');

-- --------------------------------------------------------

--
-- Structure de la table `domaine`
--

DROP TABLE IF EXISTS `domaine`;
CREATE TABLE IF NOT EXISTS `domaine` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre_demande_agrement` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sous_titre_demande_agrement` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenu_demande_agrement` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon_demande_agrement` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon_maj_contact_etab` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre_maj_contact_etab` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sous_titre_maj_contact_etab` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenu_maj_contact_etab` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon_autorisation_exercer` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre_autorisation_exercer` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sous_titre_autorisation_exercer` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenu_autorisation_exercer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon_transfert_report` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre_transfert_report` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sous_titre_transfert_report` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenu_transfert_report` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon_recueil_capacite` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre_recueil_capacite` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sous_titre_recueil_capacite` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenu_recueil_capacite` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon_edition_decision` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre_edition_decision` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sous_titre_edition_decision` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contenu_edition_decision` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `domaine`
--

INSERT INTO `domaine` (`id`, `titre_demande_agrement`, `sous_titre_demande_agrement`, `contenu_demande_agrement`, `icon_demande_agrement`, `icon_maj_contact_etab`, `titre_maj_contact_etab`, `sous_titre_maj_contact_etab`, `contenu_maj_contact_etab`, `icon_autorisation_exercer`, `titre_autorisation_exercer`, `sous_titre_autorisation_exercer`, `contenu_autorisation_exercer`, `icon_transfert_report`, `titre_transfert_report`, `sous_titre_transfert_report`, `contenu_transfert_report`, `icon_recueil_capacite`, `titre_recueil_capacite`, `sous_titre_recueil_capacite`, `contenu_recueil_capacite`, `icon_edition_decision`, `titre_edition_decision`, `sous_titre_edition_decision`, `contenu_edition_decision`) VALUES
(1, 'Demande d\'agrément', 'Obtenir l\'agrément pour ouvrir un établissement privé', 'La demande d\'agrément doit être déposée auprès de la DEEP avec le dossier complet.', 'fa fa-file-alt', 'fa fa-address-book', 'Mise à jour des contacts', 'Actualiser les informations de contact de l\'établissement', 'Toute mise à jour des coordonnées doit être signalée à la direction régionale.', 'fa fa-id-card', 'Autorisation d\'exercer', 'Demande d\'autorisation pour le personnel enseignant', 'Tout enseignant du privé doit disposer d\'une autorisation d\'exercer délivrée par la DEEP.', 'fa fa-exchange-alt', 'Transfert / Report', 'Demande de transfert ou de report d\'activité', 'Les établissements peuvent solliciter un transfert de site ou un report d\'ouverture.', 'fa fa-clipboard-list', 'Recueil des capacités', 'Déclaration annuelle des capacités d\'accueil', 'Chaque établissement doit déclarer ses capacités d\'accueil avant la rentrée.', 'fa fa-gavel', 'Édition de décision', 'Édition des décisions administratives', 'Les décisions administratives sont éditées et notifiées aux établissements concernés.');

-- --------------------------------------------------------

--
-- Structure de la table `equipes`
--

DROP TABLE IF EXISTS `equipes`;
CREATE TABLE IF NOT EXISTS `equipes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fonctions_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `equipes`
--

INSERT INTO `equipes` (`id`, `nom`, `image_url`, `fonctions_id`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Mme KOUASSI Adjoua', 'images/directrice.jpg', 1, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'M. TRAORE Lassina', 'images/ministre.jpg', 2, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Mme BAMBA Fatou', 'images/0d512b017a11f5d2a0b4e953273beba1.jpg', 3, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 'M. KONE Yacouba', 'images/758ea8fc78ed35029f9bfdc021bd3fdb.jpg', 4, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(5, 'Mme N\'GUESSAN Akissi', 'images/cdd16c02f26dbe2fe1d8a5ccac13c0df.jpg', 5, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `etablissements`
--

DROP TABLE IF EXISTS `etablissements`;
CREATE TABLE IF NOT EXISTS `etablissements` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  `directions_regionales_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `etablissements`
--

INSERT INTO `etablissements` (`id`, `code`, `nom`, `contact`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `directions_regionales_id`) VALUES
(1, 'ETB-001', 'Institut Privé Technique d\'Abidjan', '+225 27 20 30 40 50', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 1),
(2, 'ETB-002', 'Centre de Formation Professionnelle de Yamoussoukro', '+225 27 30 40 50 60', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 2),
(3, 'ETB-003', 'Lycée Technique Privé de Bouaké', '+225 27 31 41 51 61', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 3),
(4, 'ETB-004', 'École Privée des Métiers de San Pedro', '+225 27 32 42 52 62', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 4);

-- --------------------------------------------------------

--
-- Structure de la table `etablissements_filieres`
--

DROP TABLE IF EXISTS `etablissements_filieres`;
CREATE TABLE IF NOT EXISTS `etablissements_filieres` (
  `id_etabfilieres` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `etablissements_id` bigint UNSIGNED DEFAULT NULL,
  `filieres_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id_etabfilieres`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `etablissements_filieres`
--

INSERT INTO `etablissements_filieres` (`id_etabfilieres`, `etablissements_id`, `filieres_id`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 1, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 1, 2, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 2, 3, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 3, 4, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(5, 4, 5, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `etablissement_annees`
--

DROP TABLE IF EXISTS `etablissement_annees`;
CREATE TABLE IF NOT EXISTS `etablissement_annees` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `etablissement_id` bigint UNSIGNED DEFAULT NULL,
  `anneescolaire_id` bigint UNSIGNED DEFAULT NULL,
  `type_rapport_id` bigint UNSIGNED DEFAULT NULL,
  `rapport` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `etablissement_annees`
--

INSERT INTO `etablissement_annees` (`id`, `etablissement_id`, `anneescolaire_id`, `type_rapport_id`, `rapport`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, 'files/rapport-activite-etb001.pdf', '2026-06-10 16:25:14', '2026-06-10 16:25:14'),
(2, 2, 3, 2, 'files/rapport-pedagogique-etb002.pdf', '2026-06-10 16:25:14', '2026-06-10 16:25:14'),
(3, 3, 3, 3, 'files/rapport-financier-etb003.pdf', '2026-06-10 16:25:14', '2026-06-10 16:25:14');

-- --------------------------------------------------------

--
-- Structure de la table `examens`
--

DROP TABLE IF EXISTS `examens`;
CREATE TABLE IF NOT EXISTS `examens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lien` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `examens`
--

INSERT INTO `examens` (`id`, `titre`, `description`, `image`, `lien`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Examen du BTS session 2026', 'Informations relatives à l\'examen du BTS.', 'images/dffd10ffe6cf0353e08486beacffc588.jpeg', 'files/2602d75dcbd607722ae1e37f7f42d160.pdf', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Examen du CAP session 2026', 'Informations relatives à l\'examen du CAP.', 'images/f7f479e55dd40791d747c877f84713ca.jpg', 'files/5e4263f4b7193ab3b6511a0b6b058ff1.pdf', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Examen du BT session 2026', 'Informations relatives à l\'examen du BT.', 'images/fb31e20e96a4a2459c09f1ff423577c1.jpg', 'files/8460d7026f8c61e03086fa5a8a162c83.pdf', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `reponse` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ordre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `reponse`, `ordre`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Comment obtenir l\'agrément pour ouvrir un établissement privé ?', 'Vous devez soumettre une demande d\'agrément accompagnée du dossier complet via la plateforme en ligne ou auprès de la direction régionale.', '1', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Quels sont les délais de traitement des demandes ?', 'Le délai moyen de traitement est de 30 jours ouvrés à compter du dépôt du dossier complet.', '2', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Comment obtenir une autorisation d\'exercer ?', 'L\'enseignant doit fournir ses diplômes, son casier judiciaire et un certificat médical via le formulaire dédié.', '3', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 'Où consulter les résultats des examens ?', 'Les résultats sont publiés sur la rubrique \"Résultats\" de la plateforme dès leur disponibilité.', '4', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(5, 'Comment signaler un changement de coordonnées ?', 'Utilisez le formulaire de mise à jour des contacts disponible dans l\'espace établissement.', '5', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `filieres`
--

DROP TABLE IF EXISTS `filieres`;
CREATE TABLE IF NOT EXISTS `filieres` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icone_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  `diplomes_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `filieres`
--

INSERT INTO `filieres` (`id`, `code`, `libelle`, `description`, `icone_url`, `video_url`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `diplomes_id`) VALUES
(1, 'INFO', 'Informatique de Gestion', 'Filière informatique de gestion', 'fa fa-laptop-code', NULL, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 3),
(2, 'COMPTA', 'Comptabilité et Gestion', 'Filière comptabilité et gestion des entreprises', 'fa fa-calculator', NULL, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 3),
(3, 'ELEC', 'Électrotechnique', 'Filière électrotechnique', 'fa fa-bolt', NULL, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 2),
(4, 'COUTURE', 'Coupe-Couture', 'Filière coupe et couture', 'fa fa-cut', NULL, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 1),
(5, 'HOTEL', 'Hôtellerie et Tourisme', 'Filière hôtellerie, restauration et tourisme', 'fa fa-utensils', NULL, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 4);

-- --------------------------------------------------------

--
-- Structure de la table `fonctions`
--

DROP TABLE IF EXISTS `fonctions`;
CREATE TABLE IF NOT EXISTS `fonctions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `fonctions`
--

INSERT INTO `fonctions` (`id`, `titre`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Directeur Exécutif', 'Direction générale de la DEEP', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Directeur Adjoint', 'Adjoint à la direction générale', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Chef de Service Pédagogique', 'Suivi pédagogique des établissements', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 'Chef de Service Administratif', 'Gestion administrative et financière', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(5, 'Chargé d\'Études', 'Études et statistiques', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `liens_externes`
--

DROP TABLE IF EXISTS `liens_externes`;
CREATE TABLE IF NOT EXISTS `liens_externes` (
  `id_lien_externe` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `crated_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id_lien_externe`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `liens_externes`
--

INSERT INTO `liens_externes` (`id_lien_externe`, `libelle`, `url`, `created_at`, `updated_at`, `deleted_at`, `crated_by`, `updated_by`, `deleted_by`) VALUES
(1, 'METFPA', 'https://www.metfpa.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'IPNETP', 'https://www.ipnetp.education.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Service Public CI', 'https://www.servicepublic.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `mediatheques`
--

DROP TABLE IF EXISTS `mediatheques`;
CREATE TABLE IF NOT EXISTS `mediatheques` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `categorie` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `media_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `mediatheques`
--

INSERT INTO `mediatheques` (`id`, `titre`, `categorie`, `media_url`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Cérémonie de remise de diplômes 2025', 'photo', 'images/81232e3c9705f616f9cee2d39ddb7c7c.png', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Reportage - Visite ministérielle', 'video', 'files/49f0ec592ae922022c2e77d8bc89c6d4.mp4', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Galerie - Journées portes ouvertes', 'photo', 'images/bcd60713aefabaa4a2fdecc75a12edd6.jpg', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 'Présentation institutionnelle de la DEEP', 'video', 'files/554e194039c1d0004571a71fac4f92eb.mp4', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_expediteur` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_expediteur` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sujet` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `lu` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `nom_expediteur`, `email_expediteur`, `sujet`, `contenu`, `lu`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Yao Kouadio', 'yao.kouadio@example.com', 'Question sur la procédure d\'agrément', 'Bonjour, je souhaiterais connaître les pièces nécessaires pour une demande d\'agrément.', '0', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Aminata Diallo', 'aminata.diallo@example.com', 'Suivi de dossier de transfert', 'Bonjour, où en est le traitement de mon dossier de transfert déposé le mois dernier ?', '1', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Jean Brou', 'jean.brou@example.com', 'Problème de connexion à la plateforme', 'Bonjour, je n\'arrive pas à me connecter à mon espace établissement depuis hier.', '0', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `messages_deroulants`
--

DROP TABLE IF EXISTS `messages_deroulants`;
CREATE TABLE IF NOT EXISTS `messages_deroulants` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `contenu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `vitesse` int DEFAULT NULL,
  `couleur_fond` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `couleur_texte` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_debut` datetime DEFAULT NULL,
  `date_fin` datetime DEFAULT NULL,
  `est_actif` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `messages_deroulants`
--

INSERT INTO `messages_deroulants` (`id`, `contenu`, `vitesse`, `couleur_fond`, `couleur_texte`, `date_debut`, `date_fin`, `est_actif`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Bienvenue sur la plateforme officielle de la DEEP — METFPA', 50, '#1a6b3c', '#ffffff', '2026-06-05 16:25:14', '2026-08-10 16:25:14', 1, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Les inscriptions pour l\'année scolaire 2026-2027 sont ouvertes', 40, '#ff8000', '#ffffff', '2026-06-09 16:25:14', '2026-07-10 16:25:14', 1, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2016_01_04_173148_create_admin_tables', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2026_04_24_085657_create_carrousels_table', 1),
(7, '2026_04_28_090001_create_doc_communique_autorisation_table', 1),
(8, '2026_04_28_090002_create_doc_annexe_autorisation_table', 1),
(9, '2026_04_28_103751_fix_columns_in_doc_communique_autorisation_table', 1),
(10, '2026_04_28_111412_fix_columns_in_doc_annexe_autorisation_table', 1),
(11, '2026_06_10_120001_create_activites_table', 1),
(12, '2026_06_10_120002_create_actualites_table', 1),
(13, '2026_06_10_120003_create_anneescolaires_table', 1),
(14, '2026_06_10_120004_create_annexe_table', 1),
(15, '2026_06_10_120005_create_caroussels_table', 1),
(16, '2026_06_10_120006_create_communique_table', 1),
(17, '2026_06_10_120007_create_concours_table', 1),
(18, '2026_06_10_120008_create_decisions_table', 1),
(19, '2026_06_10_120009_create_demandes_table', 1),
(20, '2026_06_10_120010_create_diplomes_table', 1),
(21, '2026_06_10_120011_create_directions_regionales_table', 1),
(22, '2026_06_10_120012_create_doc_annexe_cncsep_table', 1),
(23, '2026_06_10_120013_create_doc_communique_cncsep_table', 1),
(24, '2026_06_10_120014_create_domaine_table', 1),
(25, '2026_06_10_120015_create_equipes_table', 1),
(26, '2026_06_10_120016_create_etablissements_table', 1),
(27, '2026_06_10_120017_create_etablissement_annees_table', 1),
(28, '2026_06_10_120018_create_etablissements_filieres_table', 1),
(29, '2026_06_10_120019_create_examens_table', 1),
(30, '2026_06_10_120020_create_faqs_table', 1),
(31, '2026_06_10_120021_create_filieres_table', 1),
(32, '2026_06_10_120022_create_fonctions_table', 1),
(33, '2026_06_10_120023_create_liens_externes_table', 1),
(34, '2026_06_10_120024_create_mediatheques_table', 1),
(35, '2026_06_10_120025_create_messages_table', 1),
(36, '2026_06_10_120026_create_messages_deroulants_table', 1),
(37, '2026_06_10_120027_create_missions_table', 1),
(38, '2026_06_10_120028_create_newsletters_table', 1),
(39, '2026_06_10_120029_create_organisations_table', 1),
(40, '2026_06_10_120030_create_orientations_table', 1),
(41, '2026_06_10_120031_create_parametres_table', 1),
(42, '2026_06_10_120032_create_partenaires_table', 1),
(43, '2026_06_10_120033_create_passerelles_table', 1),
(44, '2026_06_10_120034_create_popups_table', 1),
(45, '2026_06_10_120035_create_reaffectations_table', 1),
(46, '2026_06_10_120036_create_rendez_vous_table', 1),
(47, '2026_06_10_120037_create_reseaux_sociaux_table', 1),
(48, '2026_06_10_120038_create_resultats_table', 1),
(49, '2026_06_10_120039_create_resultat_examen_table', 1),
(50, '2026_06_10_120040_create_souscripteurs_table', 1),
(51, '2026_06_10_120041_create_statistiques_table', 1),
(52, '2026_06_10_120042_create_textes_table', 1),
(53, '2026_06_10_120043_create_transferts_table', 1),
(54, '2026_06_10_120044_create_type_demandes_table', 1),
(55, '2026_06_10_120045_create_type_rapports_table', 1),
(56, '2026_06_10_120046_create_type_textes_table', 1),
(57, '2026_06_10_120047_create_utilisateurs_table', 1),
(58, '2026_06_10_120048_create_valeurs_engagement_table', 1),
(59, '2026_11_10_150000_create_textes_accueil_table', 2),
(60, '2026_11_16_150000_add_image_to_missions_table', 3),
(61, '2026_11_16_150100_add_titre_to_doc_annexe_autorisation_table', 4),
(62, '2026_11_16_160000_regroupe_menu_textes_documents', 5),
(63, '2026_11_25_100000_add_article_to_missions_table', 6);

-- --------------------------------------------------------

--
-- Structure de la table `missions`
--

DROP TABLE IF EXISTS `missions`;
CREATE TABLE IF NOT EXISTS `missions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  `article` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `missions`
--

INSERT INTO `missions` (`id`, `titre`, `image`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `article`) VALUES
(1, 'Former des techniciens compétents', 'images/cc6a0472410ca3cd285543cb92a0ed6d.jpg', 'Assurer une formation technique et professionnelle de qualité.', '2026-06-10 16:25:14', '2026-11-25 10:17:54', NULL, '2026-11-16 14:46:47', '2026-11-16 14:46:47', '2026-11-16 14:46:47', 'Former des techniciens compétents est la première mission de la Direction des Établissements d\'Enseignement Privés (DEEP). Elle consiste à garantir que les établissements privés d\'enseignement technique et professionnel offrent une formation de qualité, adaptée aux besoins des jeunes et du monde du travail.\r\n\r\nPour y parvenir, la DEEP suit les établissements tout au long de leur existence : instruction des demandes d\'agrément, délivrance des autorisations d\'exercer, contrôle du respect des normes pédagogiques et administratives, et accompagnement des promoteurs dans l\'amélioration de leurs services.\r\n\r\nLes communiqués officiels, les documents annexes et l\'annuaire des établissements, disponibles sur ce site, permettent à chacun de s\'informer : parents, élèves, promoteurs et candidats à l\'ouverture d\'un établissement.\r\n\r\nPour toute question sur cette mission ou sur une démarche en cours, prenez rendez-vous en ligne avec un agent de la DEEP depuis la page d\'accueil.'),
(2, 'Contrôler la qualité de l\'enseignement privé', 'images/efccc0f8cba626cfdecb29273266688b.jpg', 'Veiller au respect des normes pédagogiques par les établissements privés.', '2026-06-10 16:25:14', '2026-11-25 10:30:39', NULL, '2026-11-16 14:47:07', '2026-11-16 14:47:07', '2026-11-16 14:47:07', 'Contrôler la qualité de l\'enseignement privé est une mission essentielle de la Direction des Établissements d\'Enseignement Privés (DEEP). Elle vise à s\'assurer que chaque établissement respecte les normes pédagogiques et administratives en vigueur, afin que les élèves et les étudiants reçoivent une formation fiable et reconnue.\n\nLe contrôle s\'appuie sur le suivi et l\'évaluation des établissements : examen des dossiers, visites sur le terrain et analyse des rapports d\'activités transmis par les promoteurs. Ces vérifications permettent de relever les points forts de chaque établissement comme ceux à améliorer.\n\nLorsque des écarts sont constatés, la DEEP ne se limite pas à les signaler : elle échange avec les responsables concernés et les accompagne dans la mise en conformité de leur établissement.\n\nLes résultats de ce travail alimentent les décisions officielles, notamment les communiqués sur les autorisations d\'exercer, consultables sur ce site. Parents, élèves et promoteurs peuvent aussi vérifier l\'existence et la situation d\'un établissement dans l\'annuaire en ligne.'),
(3, 'Accompagner les établissements', 'images/b4dfec37d5e4cb4abb082aca3e076d1c.jpg', 'Apporter un appui technique et administratif aux établissements privés.', '2026-06-10 16:25:14', '2026-11-25 10:30:39', NULL, '2026-11-16 14:47:25', '2026-11-16 14:47:25', '2026-11-16 14:47:25', 'Accompagner les établissements est la mission par laquelle la Direction des Établissements d\'Enseignement Privés (DEEP) apporte un appui technique et administratif aux promoteurs et aux responsables d\'établissements privés.\n\nCet accompagnement commence dès le projet d\'ouverture : information sur les conditions à remplir, aide à la constitution du dossier d\'agrément et orientation vers les documents et formulaires nécessaires, disponibles sur ce site. Il se poursuit tout au long de la vie de l\'établissement, notamment pour la mise à jour des informations et des contacts.\n\nLes directions régionales relaient cette action au plus près du terrain. Leurs coordonnées figurent dans la liste des directions régionales de l\'annuaire.\n\nPour une question précise ou le suivi d\'un dossier, un agent de la DEEP peut recevoir les responsables d\'établissements sur rendez-vous. La demande se fait en ligne, depuis la page d\'accueil du site.');

-- --------------------------------------------------------

--
-- Structure de la table `newsletters`
--

DROP TABLE IF EXISTS `newsletters`;
CREATE TABLE IF NOT EXISTS `newsletters` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zone_de_texte` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `newsletters`
--

INSERT INTO `newsletters` (`id`, `titre`, `zone_de_texte`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Newsletter DEEP - Juin 2026', 'Retrouvez toute l\'actualité de l\'enseignement technique et professionnel privé dans notre newsletter mensuelle.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `organisations`
--

DROP TABLE IF EXISTS `organisations`;
CREATE TABLE IF NOT EXISTS `organisations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sous_titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `text_instit` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `organisations`
--

INSERT INTO `organisations` (`id`, `titre`, `sous_titre`, `text_instit`, `image`) VALUES
(1, 'Organisation de la DEEP', 'Une structure au service de l\'enseignement privé', 'La Direction de l\'Enseignement et de l\'Évaluation Pédagogique (DEEP) organise et supervise les établissements d\'enseignement technique et professionnel privés.', 'images/organisation deep.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `orientations`
--

DROP TABLE IF EXISTS `orientations`;
CREATE TABLE IF NOT EXISTS `orientations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  `lien` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `orientations`
--

INSERT INTO `orientations` (`id`, `titre`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `lien`) VALUES
(1, 'Orientation post-BEPC', 'Orientation des élèves vers les filières techniques après le BEPC', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, '#'),
(2, 'Orientation post-BAC', 'Orientation vers l\'enseignement supérieur technique', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, '#');

-- --------------------------------------------------------

--
-- Structure de la table `parametres`
--

DROP TABLE IF EXISTS `parametres`;
CREATE TABLE IF NOT EXISTS `parametres` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `mot_du_directeur` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image_directeur` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qui_somme_nous` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `histoires` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `a_propos` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contacts` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_video` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lien_video` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `localisation` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `parametres`
--

INSERT INTO `parametres` (`id`, `mot_du_directeur`, `image_directeur`, `qui_somme_nous`, `histoires`, `a_propos`, `contacts`, `image_video`, `lien_video`, `localisation`, `email`, `telephone`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Outil majeur d’informations sur les activités de la Direction de l’Encadrement des Etablissements Privés (DEEP) du Ministère de l’Enseignement Technique, de la Formation Professionnelle et de l’Apprentissage (METFPA), le site Web de la DEEP a pour objectif d’informer la population sur les activités de la DEEP qui vont au-delà du contrôle des effectifs des élèves affectés de l’Etat dans les Etablissements privés, de l’élaboration des décisions de paiement dus aux fondateurs et l’octroi d’agrément de création et d’ouverture d’Etablissements.\r\nCe site a pour mission également de renforcer la communication entre les Fondateurs, le Ministère de l’Enseignement Technique, de la Formation Professionnelle et de l’Apprentissage et la DEEP en particulier.\r\nChers Fondateurs, la démarche qualité qui s’impose à vos Etablissements permettra à la Côte d’Ivoire de renouer avec l’excellence en matière de formation dans la sous-région voire en Afrique.\r\nLe dispositif privé à lui seul a à sa charge 70% des apprenants de l’ETFPA.\r\nLa DEEP se tient donc à vos côtés pour un partenariat    gagnant – gagnant et une insertion sociale réussie des jeunes ivoiriens sur le marché de l’emploi.\r\nJe vous remercie !', 'images/directrice.jpg', 'La DEEP est la structure en charge du suivi et du contrôle des établissements d\'enseignement technique et professionnel privés.', 'Créée pour accompagner le développement de l\'enseignement technique privé, la DEEP œuvre depuis plusieurs années à la professionnalisation du secteur.', 'La DEEP veille au respect des normes pédagogiques et administratives par les établissements privés sous sa tutelle.', 'Abidjan, Plateau - Tour Administrative', 'images/0d512b017a11f5d2a0b4e953273beba1.jpg', 'https://www.youtube.com/watch?v=HtKAZtovnGY', 'Abidjan, Côte d\'Ivoire', 'contact@deep.gouv.ci', '+225 27 20 21 22 23', '2026-06-10 16:25:14', '2026-11-25 10:48:28', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `partenaires`
--

DROP TABLE IF EXISTS `partenaires`;
CREATE TABLE IF NOT EXISTS `partenaires` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `logo` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `partenaires`
--

INSERT INTO `partenaires` (`id`, `logo`, `nom`, `titre`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'images/CPNTIC.jpeg', 'CPNTIC', 'Cellule de Promotion des NTIC', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'images/DEXC.png', 'DEXC', 'Direction des Examens et Concours', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'images/DOBM.png', 'DOBM', 'Direction de l\'Orientation et des Bourses', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 'images/IPNETP.jpg', 'IPNETP', 'Institut Pédagogique National de l\'Enseignement Technique et Professionnel', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(5, 'images/logo.png', 'METFPA', 'Ministère de l\'Enseignement Technique, de la Formation Professionnelle et de l\'Apprentissage', '2026-06-10 16:25:14', '2026-11-10 16:47:35', '2026-11-10 16:47:35', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `passerelles`
--

DROP TABLE IF EXISTS `passerelles`;
CREATE TABLE IF NOT EXISTS `passerelles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `passerelles`
--

INSERT INTO `passerelles` (`id`, `titre`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Passerelle CAP vers BT', 'Conditions de passage du CAP vers le BT', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Passerelle BT vers BTS', 'Conditions de passage du BT vers le BTS', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `popups`
--

DROP TABLE IF EXISTS `popups`;
CREATE TABLE IF NOT EXISTS `popups` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `boutton_texte` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_lien` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_debut` datetime DEFAULT NULL,
  `date_fin` datetime DEFAULT NULL,
  `est_actif` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `popups`
--

INSERT INTO `popups` (`id`, `titre`, `message`, `image`, `boutton_texte`, `button_lien`, `date_debut`, `date_fin`, `est_actif`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Bienvenue sur la plateforme DEEP', 'Découvrez nos nouveaux services en ligne pour simplifier vos démarches administratives.', 'images/469598286_552613854419446_4083687214975801847_n.jpg', 'Découvrir', '#', '2026-06-09 00:00:00', '2026-07-10 00:00:00', 1, '2026-06-10 16:25:14', '2026-11-16 14:59:41', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `reaffectations`
--

DROP TABLE IF EXISTS `reaffectations`;
CREATE TABLE IF NOT EXISTS `reaffectations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `lien` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reaffectations`
--

INSERT INTO `reaffectations` (`id`, `titre`, `description`, `lien`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Réaffectation des établissements zone Nord', 'Procédure de réaffectation pour les établissements de la zone Nord.', '#', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Réaffectation des établissements zone Sud', 'Procédure de réaffectation pour les établissements de la zone Sud.', '#', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `rendez_vous`
--

DROP TABLE IF EXISTS `rendez_vous`;
CREATE TABLE IF NOT EXISTS `rendez_vous` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prenom` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  `heure` datetime DEFAULT NULL,
  `motif` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fontion_etablissement` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `rendez_vous`
--

INSERT INTO `rendez_vous` (`id`, `nom`, `prenom`, `numero`, `date`, `heure`, `motif`, `fontion_etablissement`, `statut`, `email`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Konan Affoue', 'Marie', '+225 07 01 02 03 04', '2026-06-12 00:00:00', '2026-06-10 09:00:00', 'Dépôt de dossier d\'agrément', 'Directrice d\'établissement', 'En attente', 'marie.konan@example.com', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL),
(2, 'Ouattara', 'Sékou', '+225 07 02 03 04 05', '2026-06-13 00:00:00', '2026-06-10 11:30:00', 'Suivi de dossier de transfert', 'Promoteur', 'Confirmé', 'sekou.ouattara@example.com', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL),
(3, 'Bamba', 'Awa', '+225 07 03 04 05 06', '2026-06-15 00:00:00', '2026-06-10 14:00:00', 'Information sur les procédures', 'Enseignante', 'En attente', 'awa.bamba@example.com', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL),
(4, 'DALY', 'DALLYA', '0787934925', '2026-06-11 00:00:00', '2026-06-11 10:00:00', 'suivi_dossier', 'Responsable informatique de l\'établissement d\'ABOBO', 'en_attente', 'anne@gmail.com', '2026-06-11 10:07:22', '2026-06-11 10:07:22', NULL),
(5, 'T', 'T', '1', '2026-12-01 00:00:00', '2026-11-10 08:00:00', 'x', 'x', 'en_attente', 't@t.t', '2026-11-10 16:52:16', '2026-11-10 16:52:16', NULL),
(6, 'akiai', 'jean', '0787994925', '2026-11-12 00:00:00', '2026-11-10 08:00:00', 'agrement', 'rzgzqgqdvdv', 'en_attente', 'akiaijeanrenaud@gmail.com', '2026-11-10 16:59:48', '2026-11-10 17:00:26', '2026-11-10 17:00:26');

-- --------------------------------------------------------

--
-- Structure de la table `reseaux_sociaux`
--

DROP TABLE IF EXISTS `reseaux_sociaux`;
CREATE TABLE IF NOT EXISTS `reseaux_sociaux` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `plateforme` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icone_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  `lien` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reseaux_sociaux`
--

INSERT INTO `reseaux_sociaux` (`id`, `plateforme`, `icone_url`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `lien`) VALUES
(1, 'Facebook', 'fa fa-facebook-f', '2026-06-10 16:25:14', '2026-11-16 14:01:45', NULL, NULL, NULL, NULL, 'https://www.facebook.com/DEEPMETFPA/'),
(2, 'Twitter / X', 'fa fa-twitter', '2026-06-10 16:25:14', '2026-11-16 14:57:22', '2026-11-16 14:57:22', NULL, NULL, NULL, 'https://twitter.com/deep_metfpa'),
(3, 'LinkedIn', 'fa fa-linkedin-in', '2026-06-10 16:25:14', '2026-11-16 14:57:09', '2026-11-16 14:57:09', NULL, NULL, NULL, 'https://linkedin.com/company/deep-metfpa'),
(4, 'YouTube', 'fa fa-youtube', '2026-06-10 16:25:14', '2026-11-16 14:01:45', NULL, NULL, NULL, NULL, 'https://www.youtube.com/@METFPA_D.E.E.P'),
(5, 'TikTok', 'fab fa-tiktok', '2026-11-16 13:35:03', '2026-11-16 14:01:45', NULL, NULL, NULL, NULL, 'https://www.tiktok.com/@deepmetfpa?_t=ZM-8xTQuNqV7Qr&_r=1');

-- --------------------------------------------------------

--
-- Structure de la table `resultats`
--

DROP TABLE IF EXISTS `resultats`;
CREATE TABLE IF NOT EXISTS `resultats` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  `concours_id` bigint UNSIGNED DEFAULT NULL,
  `orientations_id` bigint UNSIGNED DEFAULT NULL,
  `transferts_id` bigint UNSIGNED DEFAULT NULL,
  `passerelles_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `resultats`
--

INSERT INTO `resultats` (`id`, `titre`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `concours_id`, `orientations_id`, `transferts_id`, `passerelles_id`) VALUES
(1, 'Réussite au BTS Comptabilité', '78%', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 1, 1, 1, 1),
(2, 'Réussite au CAP Électrotechnique', '82%', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 2, 2, 2, 2),
(3, 'Insertion professionnelle des diplômés', '65%', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 1, 1, 1, 2);

-- --------------------------------------------------------

--
-- Structure de la table `resultat_examen`
--

DROP TABLE IF EXISTS `resultat_examen`;
CREATE TABLE IF NOT EXISTS `resultat_examen` (
  `id` int NOT NULL,
  `taux` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anneescolaires_id` bigint UNSIGNED DEFAULT NULL,
  `diplome` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `resultat_examen`
--

INSERT INTO `resultat_examen` (`id`, `taux`, `anneescolaires_id`, `diplome`, `created_at`, `updated_at`) VALUES
(1, '78%', 1, 'BTS', '2026-06-10 16:25:14', '2026-06-10 16:25:14'),
(2, '82%', 2, 'CAP', '2026-06-10 16:25:14', '2026-06-10 16:25:14'),
(3, '75%', 3, 'BT', '2026-06-10 16:25:14', '2026-06-10 16:25:14');

-- --------------------------------------------------------

--
-- Structure de la table `souscripteurs`
--

DROP TABLE IF EXISTS `souscripteurs`;
CREATE TABLE IF NOT EXISTS `souscripteurs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actif` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `souscripteurs`
--

INSERT INTO `souscripteurs` (`id`, `email`, `actif`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'abonne1@example.com', '1', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'abonne2@example.com', '1', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'abonne3@example.com', '0', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `statistiques`
--

DROP TABLE IF EXISTS `statistiques`;
CREATE TABLE IF NOT EXISTS `statistiques` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `image_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `statistiques`
--

INSERT INTO `statistiques` (`id`, `image_url`, `titre`, `stat`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'images/0d512b017a11f5d2a0b4e953273beba1.jpg', 'Établissements agréés', '120', 'Établissements privés agréés sur le territoire national.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'images/758ea8fc78ed35029f9bfdc021bd3fdb.jpg', 'Apprenants formés', '15 000', 'Apprenants inscrits dans les établissements privés.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'images/cdd16c02f26dbe2fe1d8a5ccac13c0df.jpg', 'Filières disponibles', '35', 'Filières de formation technique et professionnelle.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 'images/hand-signing-document-with-pen.jpg', 'Taux de réussite', '78%', 'Taux de réussite moyen aux examens nationaux.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `textes`
--

DROP TABLE IF EXISTS `textes`;
CREATE TABLE IF NOT EXISTS `textes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `texte` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `type_textes_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `textes`
--

INSERT INTO `textes` (`id`, `libelle`, `texte`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `type_textes_id`) VALUES
(1, 'Loi n°2023-001 sur l\'enseignement technique privé', 'Texte de loi régissant l\'organisation de l\'enseignement technique et professionnel privé.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 1),
(2, 'Décret n°2023-045 portant organisation de la DEEP', 'Décret fixant les attributions, l\'organisation et le fonctionnement de la DEEP.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 2),
(3, 'Arrêté n°2024-012 fixant les conditions d\'agrément', 'Arrêté précisant les conditions et la procédure d\'agrément des établissements privés.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 3),
(4, 'Circulaire n°2025-003 relative à la rentrée scolaire', 'Circulaire précisant les modalités de la rentrée scolaire pour les établissements privés.', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL, 4);

-- --------------------------------------------------------

--
-- Structure de la table `textes_accueil`
--

DROP TABLE IF EXISTS `textes_accueil`;
CREATE TABLE IF NOT EXISTS `textes_accueil` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `cle` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `libelle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `valeur` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `textes_accueil_cle_unique` (`cle`)
) ENGINE=InnoDB AUTO_INCREMENT=323 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `textes_accueil`
--

INSERT INTO `textes_accueil` (`id`, `cle`, `section`, `libelle`, `valeur`, `created_at`, `updated_at`) VALUES
(1, 'chiffres.n1', 'chiffres', 'N1', '1250', '2026-11-10 16:15:41', '2026-11-10 16:15:41'),
(2, 'chiffres.n2', 'chiffres', 'N2', '320', '2026-11-10 16:15:42', '2026-11-10 16:15:42'),
(3, 'chiffres.n3', 'chiffres', 'N3', '45', '2026-11-10 16:15:42', '2026-11-10 16:15:42'),
(4, 'chiffres.n4', 'chiffres', 'N4', '12500', '2026-11-10 16:15:43', '2026-11-10 16:15:43'),
(5, 'topbar.ministere', 'topbar', 'Ministere', 'Ministère de l\'Enseignement Technique, de la Formation Professionnelle et de l\'Apprentissage', '2026-11-10 16:15:43', '2026-11-10 16:15:43'),
(6, 'hero.badge', 'hero', 'Badge', 'République de Côte d\'Ivoire · METFPA', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(7, 'hero.organisme', 'hero', 'Organisme', 'Direction des Établissements d\'Enseignement Privés', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(8, 'hero.titre', 'hero', 'Titre', 'Toutes vos démarches avec l\'enseignement privé, au même endroit.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(9, 'hero.sous_titre', 'hero', 'Sous titre', 'Agréments, autorisations, classement et annuaire des établissements : trouvez l\'information officielle et suivez vos dossiers en ligne.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(10, 'hero.bouton_recherche', 'hero', 'Bouton recherche', 'Rechercher', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(11, 'hero.acces_direct', 'hero', 'Acces direct', 'Accès direct :', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(12, 'hero.a_la_une', 'hero', 'A la une', 'À la une', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(13, 'services.titre', 'services', 'Titre', 'Services en ligne', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(14, 'services.sous_titre', 'services', 'Sous titre', 'Connectez-vous à la plateforme de suivi des établissements.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(15, 'services.tuile1', 'services', 'Tuile1', 'Suivis & évaluations', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(16, 'services.acceder', 'services', 'Acceder', 'Accéder', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(17, 'services.tuile2', 'services', 'Tuile2', 'Rapports d\'activités', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(18, 'services.tuile3', 'services', 'Tuile3', 'Demandes d\'agréments', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(19, 'services.tuile4', 'services', 'Tuile4', 'Coffre à outils du Manager', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(20, 'domaines.surtitre', 'domaines', 'Surtitre', 'Ce que nous faisons', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(21, 'domaines.titre', 'domaines', 'Titre', 'Nos domaines de compétences', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(22, 'domaines.sous_titre', 'domaines', 'Sous titre', 'Les services et missions assurés par la DEEP, de l\'ouverture au suivi des établissements.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(23, 'domaines.bouton', 'domaines', 'Bouton', 'Toutes nos missions', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(24, 'chiffres.titre', 'chiffres', 'Titre', 'La DEEP en quelques chiffres', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(25, 'chiffres.l1', 'chiffres', 'L1', 'Établissements', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(26, 'chiffres.l2', 'chiffres', 'L2', 'Agréments délivrés', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(27, 'chiffres.l3', 'chiffres', 'L3', 'Directions régionales', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(28, 'chiffres.l4', 'chiffres', 'L4', 'Élèves suivis', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(29, 'directrice.alt', 'directrice', 'Alt', 'Mme Huguette KOUAME, Directrice de la DEEP', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(30, 'directrice.surtitre', 'directrice', 'Surtitre', 'Mot de la Directrice', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(31, 'directrice.nom', 'directrice', 'Nom', 'Mme Huguette KOUAME', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(32, 'directrice.fonction', 'directrice', 'Fonction', 'Directrice, METFPA-DEEP', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(33, 'actualites.surtitre', 'actualites', 'Surtitre', 'Restez informés', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(34, 'actualites.titre', 'actualites', 'Titre', 'Dernières actualités', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(35, 'actualites.lire_suite', 'actualites', 'Lire suite', 'Lire la suite', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(36, 'actualites.toutes', 'actualites', 'Toutes', 'Toutes les actualités', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(37, 'partenaires.titre', 'partenaires', 'Titre', 'Ils nous font confiance', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(38, 'rdv.surtitre', 'rdv', 'Surtitre', 'Rendez-vous', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(39, 'rdv.titre', 'rdv', 'Titre', 'Rencontrez un agent de la DEEP', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(40, 'rdv.sous_titre', 'rdv', 'Sous titre', 'Planifiez une rencontre avec nos équipes pour toute demande d\'information ou de suivi de dossier.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(41, 'rdv.horaires_libelle', 'rdv', 'Horaires libelle', 'Horaires', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(42, 'rdv.horaires', 'rdv', 'Horaires', 'Lundi – Vendredi, 8h00 – 17h00', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(43, 'rdv.lieu_libelle', 'rdv', 'Lieu libelle', 'Lieu', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(44, 'rdv.lieu', 'rdv', 'Lieu', 'Direction des Établissements d\'Enseignement Privés, Abidjan, Côte d\'Ivoire', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(45, 'rdv.note', 'rdv', 'Note', 'Confirmation par e-mail sous 24 h ouvrées.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(46, 'rdv.formulaire_titre', 'rdv', 'Formulaire titre', 'Remplissez le formulaire', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(47, 'rdv.formulaire_aide', 'rdv', 'Formulaire aide', 'Les champs marqués d\'un * sont obligatoires.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(48, 'rdv.confidentialite', 'rdv', 'Confidentialite', 'Vos données sont traitées de manière confidentielle.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(49, 'rdv.bouton', 'rdv', 'Bouton', 'Confirmer le rendez-vous', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(50, 'bandeau.titre', 'bandeau', 'Titre', 'METFPA-DEEP : la plateforme officielle de gestion des établissements privés', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(51, 'bandeau.texte', 'bandeau', 'Texte', 'Suivis, évaluations, agréments et annuaire des établissements d\'enseignement privés sur l\'ensemble du territoire national.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(52, 'bandeau.bouton', 'bandeau', 'Bouton', 'Découvrir la DEEP', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(53, 'pied.description', 'pied', 'Description', 'La Direction des Établissements d\'Enseignement Privés assure le suivi, le contrôle et l\'évaluation des établissements privés sur l\'ensemble du territoire national.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(54, 'pied.titre_navigation', 'pied', 'Titre navigation', 'Navigation', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(55, 'pied.titre_liens', 'pied', 'Titre liens', 'Liens utiles', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(56, 'pied.titre_contact', 'pied', 'Titre contact', 'Nous contacter', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(57, 'pied.droits', 'pied', 'Droits', 'Tous droits réservés.', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(58, 'pied.mention', 'pied', 'Mention', 'Direction des Établissements d\'Enseignement Privés', '2026-11-10 16:15:44', '2026-11-10 16:15:44'),
(59, 'directrice.bloc_qui', 'directrice', 'Bloc qui', 'Qui sommes-nous ?', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(60, 'directrice.bloc_histoire', 'directrice', 'Bloc histoire', 'Notre histoire', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(61, 'directrice.bloc_apropos', 'directrice', 'Bloc apropos', 'Notre mission', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(62, 'directrice.titre', 'directrice', 'Titre', 'Un engagement au service de l\'enseignement privé', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(63, 'directrice.video', 'directrice', 'Video', 'Voir la vidéo de présentation', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(64, 'partenaires.surtitre', 'partenaires', 'Surtitre', 'Notre réseau', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(65, 'partenaires.sous_titre', 'partenaires', 'Sous titre', 'Les directions et structures avec lesquelles la DEEP travaille au quotidien.', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(66, 'rdv.etape1_titre', 'rdv', 'Etape1 titre', 'Remplissez le formulaire', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(67, 'rdv.etape1_texte', 'rdv', 'Etape1 texte', 'Choisissez la date, le créneau et l\'objet de votre visite.', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(68, 'rdv.etape2_titre', 'rdv', 'Etape2 titre', 'Recevez la confirmation', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(69, 'rdv.etape3_titre', 'rdv', 'Etape3 titre', 'Présentez-vous', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(70, 'rdv.etape3_texte', 'rdv', 'Etape3 texte', 'Venez avec les pièces de votre dossier le jour du rendez-vous.', '2026-11-10 16:55:00', '2026-11-10 16:55:00'),
(71, 'domaines.icone1', 'domaines', 'Icone1', 'fa-file-lines', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(72, 'domaines.icone2', 'domaines', 'Icone2', 'fa-pen-to-square', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(73, 'domaines.icone3', 'domaines', 'Icone3', 'fa-id-badge', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(74, 'domaines.icone4', 'domaines', 'Icone4', 'fa-right-left', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(75, 'domaines.icone5', 'domaines', 'Icone5', 'fa-chart-column', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(76, 'domaines.icone6', 'domaines', 'Icone6', 'fa-stamp', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(77, 'flash.icone', 'flash', 'Icone', 'fa-bolt', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(78, 'flash.badge', 'flash', 'Badge', 'Flash info', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(79, 'nav.lien_accueil', 'nav', 'Lien accueil', '/', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(80, 'nav.accueil', 'nav', 'Accueil', 'Accueil', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(81, 'nav.apropos', 'nav', 'Apropos', 'À propos', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(82, 'nav.lien_missions', 'nav', 'Lien missions', '/nos-missions', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(83, 'nav.missions_icone', 'nav', 'Missions icone', 'fa-bullseye', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(84, 'nav.missions', 'nav', 'Missions', 'Nos missions', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(85, 'nav.lien_organisation', 'nav', 'Lien organisation', '/organisation-deep', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(86, 'nav.organisation_icone', 'nav', 'Organisation icone', 'fa-sitemap', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(87, 'nav.organisation', 'nav', 'Organisation', 'Organisation de la DEEP', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(88, 'nav.activites', 'nav', 'Activites', 'Nos activités', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(89, 'nav.lien_cncsep', 'nav', 'Lien cncsep', 'https://accreditations.metfpa-deep.ci/auth/signin', '2026-11-16 14:16:27', '2026-11-24 13:38:47'),
(90, 'nav.cncsep_icone', 'nav', 'Cncsep icone', 'fa-gavel', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(91, 'nav.cncsep', 'nav', 'Cncsep', 'CNCSEP', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(92, 'nav.lien_autorisations_exercer', 'nav', 'Lien autorisations exercer', '/autorisations', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(93, 'nav.autorisations_exercer_icone', 'nav', 'Autorisations exercer icone', 'fa-file-signature', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(94, 'nav.autorisations_exercer', 'nav', 'Autorisations exercer', 'Autorisations d\'exercer', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(95, 'nav.lien_autorisations_sortie', 'nav', 'Lien autorisations sortie', 'https://rapports.metfpa-deep.ci/', '2026-11-16 14:16:27', '2026-11-24 10:58:25'),
(96, 'nav.autorisations_sortie_icone', 'nav', 'Autorisations sortie icone', 'fa-plane', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(97, 'nav.autorisations_sortie', 'nav', 'Autorisations sortie', 'Autorisations de sortie', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(98, 'nav.annuaire', 'nav', 'Annuaire', 'Annuaire', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(99, 'nav.lien_etablissements', 'nav', 'Lien etablissements', '/annuaire/etablissements', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(100, 'nav.etablissements_icone', 'nav', 'Etablissements icone', 'fa-school', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(101, 'nav.etablissements', 'nav', 'Etablissements', 'Nos établissements', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(102, 'nav.lien_classement', 'nav', 'Lien classement', '/annuaire/classement', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(103, 'nav.classement_icone', 'nav', 'Classement icone', 'fa-trophy', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(104, 'nav.classement', 'nav', 'Classement', 'Classement', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(105, 'nav.lien_liste_dr', 'nav', 'Lien liste dr', '/annuaire/liste-dr', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(106, 'nav.liste_dr_icone', 'nav', 'Liste dr icone', 'fa-location-dot', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(107, 'nav.liste_dr', 'nav', 'Liste dr', 'Liste des DR', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(108, 'nav.lien_parents', 'nav', 'Lien parents', '#', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(109, 'nav.parents', 'nav', 'Parents', 'Parents / Élèves', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(110, 'nav.lien_promoteurs', 'nav', 'Lien promoteurs', '#', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(111, 'nav.promoteurs', 'nav', 'Promoteurs', 'Espace Promoteurs', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(112, 'nav.lien_postulant', 'nav', 'Lien postulant', '#', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(113, 'nav.postulant', 'nav', 'Postulant', 'Espace Postulant', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(114, 'nav.lien_connexion', 'nav', 'Lien connexion', '/admin/auth/login', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(115, 'nav.connexion_icone', 'nav', 'Connexion icone', 'fa-user', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(116, 'nav.connexion', 'nav', 'Connexion', 'Connexion', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(117, 'hero.placeholder', 'hero', 'Placeholder', 'Rechercher un établissement par son nom', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(118, 'hero.lien_classement', 'hero', 'Lien classement', '/annuaire/classement', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(119, 'hero.lien_classement_texte', 'hero', 'Lien classement texte', 'Classement', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(120, 'hero.lien_liste_dr', 'hero', 'Lien liste dr', '/annuaire/liste-dr', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(121, 'hero.lien_liste_dr_texte', 'hero', 'Lien liste dr texte', 'Liste des DR', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(122, 'hero.lien_communiques', 'hero', 'Lien communiques', '/cncsep/communique', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(123, 'hero.lien_communiques_texte', 'hero', 'Lien communiques texte', 'Communiqués CNCSEP', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(124, 'services.lien1', 'services', 'Lien1', 'https://enquetes-deep.cpntic.com/admin/auth/login', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(125, 'services.icone1', 'services', 'Icone1', 'fa-clipboard-check', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(126, 'services.lien2', 'services', 'Lien2', 'https://enquetes-deep.cpntic.com/admin/auth/login', '2026-11-16 14:16:27', '2026-11-16 14:16:27'),
(127, 'services.icone2', 'services', 'Icone2', 'fa-book-open', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(128, 'services.lien3', 'services', 'Lien3', 'https://enquetes-deep.cpntic.com/admin/auth/login', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(129, 'services.icone3', 'services', 'Icone3', 'fa-file-signature', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(130, 'services.lien4', 'services', 'Lien4', 'https://enquetes-deep.cpntic.com/admin/auth/login', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(131, 'services.icone4', 'services', 'Icone4', 'fa-briefcase', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(132, 'domaines.lien', 'domaines', 'Lien', '/nos-missions', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(133, 'rdv.icone_horaires', 'rdv', 'Icone horaires', 'fa-clock', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(134, 'rdv.icone_lieu', 'rdv', 'Icone lieu', 'fa-location-dot', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(135, 'rdv.icone_telephone', 'rdv', 'Icone telephone', 'fa-phone', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(136, 'rdv.icone_email', 'rdv', 'Icone email', 'fa-envelope', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(137, 'rdv.legende1', 'rdv', 'Legende1', 'Vos coordonnées', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(138, 'rdv.f_nom', 'rdv', 'F nom', 'Nom', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(139, 'rdv.f_prenom', 'rdv', 'F prenom', 'Prénom', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(140, 'rdv.f_email', 'rdv', 'F email', 'Adresse e-mail', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(141, 'rdv.f_telephone', 'rdv', 'F telephone', 'Téléphone', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(142, 'rdv.f_fonction', 'rdv', 'F fonction', 'Fonction dans l\'établissement', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(143, 'rdv.legende2', 'rdv', 'Legende2', 'Votre rendez-vous', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(144, 'rdv.f_date', 'rdv', 'F date', 'Date souhaitée', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(145, 'rdv.aide_date', 'rdv', 'Aide date', 'Du lundi au vendredi', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(146, 'rdv.f_creneau', 'rdv', 'F creneau', 'Créneau', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(147, 'rdv.choisir_creneau', 'rdv', 'Choisir creneau', 'Choisir un créneau', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(148, 'rdv.creneaux', 'rdv', 'Creneaux', '08:00-09:00|08h00 – 09h00\n09:00-10:00|09h00 – 10h00\n10:00-11:00|10h00 – 11h00\n11:00-12:00|11h00 – 12h00\n14:00-15:00|14h00 – 15h00\n15:00-16:00|15h00 – 16h00\n16:00-17:00|16h00 – 17h00', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(149, 'rdv.f_objet', 'rdv', 'F objet', 'Objet du rendez-vous', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(150, 'rdv.choisir_objet', 'rdv', 'Choisir objet', 'Sélectionner l\'objet', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(151, 'rdv.objets', 'rdv', 'Objets', 'agrement|Demande d\'agrément\nautorisation|Autorisation d\'exercer\nsuivi_dossier|Suivi de dossier\ninformation|Demande d\'information\ncncsep|CNCSEP\nautre|Autre', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(152, 'rdv.f_message', 'rdv', 'F message', 'Message complémentaire', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(153, 'bandeau.lien', 'bandeau', 'Lien', '/nos-missions', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(154, 'pied.lien_apropos', 'pied', 'Lien apropos', '/nos-missions', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(155, 'pied.lien_activites', 'pied', 'Lien activites', '/cncsep', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(156, 'pied.lien_annuaire', 'pied', 'Lien annuaire', '/annuaire/etablissements', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(157, 'pied.lien_contact', 'pied', 'Lien contact', '#rendez-vous', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(158, 'pied.nav_contact', 'pied', 'Nav contact', 'Contact', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(159, 'pied.lien_classements', 'pied', 'Lien classements', '/annuaire/classement', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(160, 'pied.classements', 'pied', 'Classements', 'Classements', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(161, 'pied.lien_mediatheque', 'pied', 'Lien mediatheque', '#', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(162, 'pied.mediatheque', 'pied', 'Mediatheque', 'Médiathèque', '2026-11-16 14:16:28', '2026-11-16 14:16:28'),
(163, 'missions.meta_titre', 'missions', 'Meta titre', 'Nos missions', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(164, 'missions.sous_titre', 'missions', 'Sous titre', 'Les missions et services assurés par la DEEP au service de l\'enseignement privé.', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(165, 'missions.surtitre', 'missions', 'Surtitre', 'À propos', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(166, 'missions.titre', 'missions', 'Titre', 'Nos missions', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(167, 'page.accueil', 'page', 'Accueil', 'Accueil', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(168, 'missions.liste_surtitre', 'missions', 'Liste surtitre', 'Ce que nous faisons', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(169, 'missions.liste_titre', 'missions', 'Liste titre', 'Nos différentes missions', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(170, 'missions.liste_texte', 'missions', 'Liste texte', 'Découvrez l\'ensemble des services et missions assurés par la DEEP, de l\'ouverture au suivi des établissements.', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(171, 'missions.en_savoir_plus', 'missions', 'En savoir plus', 'En savoir plus', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(172, 'missions.mission_n', 'missions', 'Mission n', 'Mission', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(173, 'organisation.meta_titre', 'organisation', 'Meta titre', 'Organisation de la DEEP', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(174, 'organisation.services', 'organisation', 'Services', 'Service des Agréments|certificate|M. [Nom du Responsable]|Instruction des dossiers d\'agrément;Visites d\'inspection;Suivi des établissements agréés\nService des Autorisations|circle-check|M. [Nom du Responsable]|Délivrance des autorisations d\'exercer;Contrôle régulier;Mise à jour des fichiers\nService du Suivi et Contrôle|magnifying-glass|M. [Nom du Responsable]|Inspections périodiques;Évaluations qualité;Rapports de suivi\nService Administratif|folder|M. [Nom du Responsable]|Gestion des dossiers;Archivage;Accueil du public', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(175, 'organisation.surtitre', 'organisation', 'Surtitre', 'À propos', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(176, 'organisation.titre', 'organisation', 'Titre', 'Organisation de la DEEP', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(177, 'organisation.vision_surtitre', 'organisation', 'Vision surtitre', 'Notre vision', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(178, 'organisation.vision_titre', 'organisation', 'Vision titre', 'Piloter l\'excellence de l\'enseignement technique privé', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(179, 'organisation.vision_texte2', 'organisation', 'Vision texte2', 'À travers la digitalisation de nos services et un accompagnement constant des promoteurs, nous œuvrons pour que chaque établissement privé devienne un véritable pôle de compétences au service de l\'emploi.', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(180, 'organisation.direction_surtitre', 'organisation', 'Direction surtitre', 'La Direction', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(181, 'organisation.direction_titre', 'organisation', 'Direction titre', 'Direction des Établissements d\'Enseignement Privés', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(182, 'organisation.direction_texte', 'organisation', 'Direction texte', 'La DEEP est placée sous l\'autorité du Ministère de l\'Enseignement Technique, de la Formation Professionnelle et de l\'Apprentissage.', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(183, 'organisation.direction_directeur_libelle', 'organisation', 'Direction directeur libelle', 'Directrice', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(184, 'organisation.direction_contact_libelle', 'organisation', 'Direction contact libelle', 'Contact', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(185, 'organisation.services_surtitre', 'organisation', 'Services surtitre', 'Nos services', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(186, 'organisation.services_titre', 'organisation', 'Services titre', 'Une organisation au plus près des établissements', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(187, 'organisation.service1_icone', 'organisation', 'Service1 icone', 'certificate', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(188, 'organisation.service2_icone', 'organisation', 'Service2 icone', 'circle-check', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(189, 'organisation.service3_icone', 'organisation', 'Service3 icone', 'magnifying-glass', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(190, 'organisation.service4_icone', 'organisation', 'Service4 icone', 'folder', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(191, 'organisation.dr_surtitre', 'organisation', 'Dr surtitre', 'Sur tout le territoire', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(192, 'organisation.dr_titre', 'organisation', 'Dr titre', 'Les directions régionales', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(193, 'organisation.dr_texte', 'organisation', 'Dr texte', 'Des relais régionaux pour accompagner les établissements privés au quotidien.', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(194, 'organisation.dr_bouton', 'organisation', 'Dr bouton', 'Voir toutes les directions régionales', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(195, 'cncsep.meta_titre', 'cncsep', 'Meta titre', 'CNCSEP', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(196, 'cncsep.surtitre', 'cncsep', 'Surtitre', 'Nos activités', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(197, 'cncsep.titre', 'cncsep', 'Titre', 'Services CNCSEP', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(198, 'cncsep.sous_titre', 'cncsep', 'Sous titre', 'Centre National de Certification et de Suivi des Établissements Privés', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(199, 'cncsep.acces_surtitre', 'cncsep', 'Acces surtitre', 'Accès rapide', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(200, 'cncsep.acces_titre', 'cncsep', 'Acces titre', 'Communications et ressources', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(201, 'cncsep.acces_texte', 'cncsep', 'Acces texte', 'Votre plateforme officielle pour accéder aux communications, certifications et ressources administratives.', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(202, 'cncsep.lien_communiques', 'cncsep', 'Lien communiques', '/cncsep/communique', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(203, 'cncsep.communiques_icone', 'cncsep', 'Communiques icone', 'fa-bullhorn', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(204, 'cncsep.communiques_titre', 'cncsep', 'Communiques titre', 'Communications', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(205, 'cncsep.communiques_texte', 'cncsep', 'Communiques texte', 'Communiqués officiels et annonces de la CNCSEP.', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(206, 'cncsep.communiques_bouton', 'cncsep', 'Communiques bouton', 'Consulter les communiqués', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(207, 'cncsep.lien_documents', 'cncsep', 'Lien documents', '/cncsep/documents', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(208, 'cncsep.documents_icone', 'cncsep', 'Documents icone', 'fa-folder-open', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(209, 'cncsep.documents_titre', 'cncsep', 'Documents titre', 'Ressources', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(210, 'cncsep.documents_texte', 'cncsep', 'Documents texte', 'Formulaires et documents administratifs à télécharger.', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(211, 'cncsep.documents_bouton', 'cncsep', 'Documents bouton', 'Voir les documents', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(212, 'cncsep.module_icone', 'cncsep', 'Module icone', 'fa-circle-info', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(213, 'cncsep.module_titre', 'cncsep', 'Module titre', 'Un module stratégique', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(214, 'cncsep.module_texte', 'cncsep', 'Module texte', 'Le CNCSEP centralise les documents et communications officiels pour un accès rapide et fiable.', '2026-11-16 20:30:40', '2026-11-16 20:30:40'),
(215, 'cncsep.communiques_meta', 'cncsep', 'Communiques meta', 'Communiqués CNCSEP', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(216, 'cncsep.communiques_page_titre', 'cncsep', 'Communiques page titre', 'Communiqués officiels', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(217, 'cncsep.communiques_page_texte', 'cncsep', 'Communiques page texte', 'Retrouvez et téléchargez les communiqués officiels du CNCSEP.', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(218, 'page.documents', 'page', 'Documents', 'document(s)', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(219, 'page.consulter', 'page', 'Consulter', 'Consulter', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(220, 'page.telecharger', 'page', 'Telecharger', 'Télécharger', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(221, 'page.retour_cncsep', 'page', 'Retour cncsep', 'Retour aux services CNCSEP', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(222, 'autorisations.meta_titre', 'autorisations', 'Meta titre', 'Autorisations d\'exercer', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(223, 'autorisations.etapes', 'autorisations', 'Etapes', 'Constituer le dossier|Rassemblez les pièces demandées dans les documents annexes.\nDéposer la demande|Transmettez votre dossier à la DEEP ou via la plateforme en ligne.\nInstruction du dossier|Les services de la DEEP examinent votre demande et peuvent programmer une visite.\nDécision|L\'autorisation d\'exercer est notifiée par communiqué ou par courrier.', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(224, 'autorisations.surtitre', 'autorisations', 'Surtitre', 'Nos activités', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(225, 'autorisations.titre', 'autorisations', 'Titre', 'Autorisations d\'exercer', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(226, 'autorisations.sous_titre', 'autorisations', 'Sous titre', 'Les démarches, communiqués et documents pour obtenir et conserver votre autorisation d\'exercer.', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(227, 'autorisations.acces_surtitre', 'autorisations', 'Acces surtitre', 'Accès rapide', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(228, 'autorisations.acces_titre', 'autorisations', 'Acces titre', 'Communiqués et documents', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(229, 'autorisations.lien_communiques', 'autorisations', 'Lien communiques', '/autorisations/communique', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(230, 'autorisations.communiques_icone', 'autorisations', 'Communiques icone', 'fa-bullhorn', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(231, 'autorisations.communiques_titre', 'autorisations', 'Communiques titre', 'Communiqués', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(232, 'autorisations.communiques_texte', 'autorisations', 'Communiques texte', 'Les communiqués officiels relatifs aux autorisations d\'exercer.', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(233, 'autorisations.communiques_bouton', 'autorisations', 'Communiques bouton', 'Consulter les communiqués', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(234, 'autorisations.lien_documents', 'autorisations', 'Lien documents', '/autorisations/documents', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(235, 'autorisations.documents_icone', 'autorisations', 'Documents icone', 'fa-folder-open', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(236, 'autorisations.documents_titre', 'autorisations', 'Documents titre', 'Documents annexes', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(237, 'autorisations.documents_texte', 'autorisations', 'Documents texte', 'Formulaires, listes de pièces et textes de référence à télécharger.', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(238, 'autorisations.documents_bouton', 'autorisations', 'Documents bouton', 'Voir les documents', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(239, 'autorisations.etapes_surtitre', 'autorisations', 'Etapes surtitre', 'La démarche', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(240, 'autorisations.etapes_titre', 'autorisations', 'Etapes titre', 'Comment obtenir une autorisation', '2026-11-16 20:30:41', '2026-11-16 20:30:41'),
(241, 'autorisations.derniers_surtitre', 'autorisations', 'Derniers surtitre', 'À la une', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(242, 'autorisations.derniers_titre', 'autorisations', 'Derniers titre', 'Derniers communiqués', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(243, 'autorisations.communiques_meta', 'autorisations', 'Communiques meta', 'Communiqués - Autorisations d\'exercer', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(244, 'autorisations.communiques_page_titre', 'autorisations', 'Communiques page titre', 'Communiqués officiels', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(245, 'autorisations.communiques_page_texte', 'autorisations', 'Communiques page texte', 'Retrouvez et téléchargez les communiqués relatifs aux autorisations d\'exercer.', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(246, 'page.retour_autorisations', 'page', 'Retour autorisations', 'Retour aux autorisations d\'exercer', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(247, 'autorisations.documents_meta', 'autorisations', 'Documents meta', 'Documents annexes - Autorisations d\'exercer', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(248, 'autorisations.documents_page_titre', 'autorisations', 'Documents page titre', 'Documents annexes', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(249, 'autorisations.documents_page_texte', 'autorisations', 'Documents page texte', 'Formulaires, listes de pièces et textes de référence pour vos démarches.', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(250, 'page.fichier_indisponible', 'page', 'Fichier indisponible', 'Fichier indisponible', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(251, 'annuaire.etab_meta', 'annuaire', 'Etab meta', 'Nos établissements', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(252, 'annuaire.surtitre', 'annuaire', 'Surtitre', 'Annuaire', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(253, 'annuaire.etab_titre', 'annuaire', 'Etab titre', 'Nos établissements', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(254, 'annuaire.etab_texte', 'annuaire', 'Etab texte', 'Retrouvez les établissements d\'enseignement privés suivis par la DEEP : nom, code, direction régionale et contact.', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(255, 'annuaire.etab_recherche_aria', 'annuaire', 'Etab recherche aria', 'Rechercher un établissement', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(256, 'annuaire.etab_recherche', 'annuaire', 'Etab recherche', 'Nom, code ou contact', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(257, 'annuaire.etab_recherche_placeholder', 'annuaire', 'Etab recherche placeholder', 'Ex. : nom de l\'établissement', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(258, 'annuaire.etab_region', 'annuaire', 'Etab region', 'Direction régionale', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(259, 'annuaire.toutes_regions', 'annuaire', 'Toutes regions', 'Toutes les régions', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(260, 'annuaire.rechercher', 'annuaire', 'Rechercher', 'Rechercher', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(261, 'annuaire.etab_resultats', 'annuaire', 'Etab resultats', 'établissement(s)', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(262, 'annuaire.col_etablissement', 'annuaire', 'Col etablissement', 'Établissement', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(263, 'annuaire.col_code', 'annuaire', 'Col code', 'Code', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(264, 'annuaire.col_dr', 'annuaire', 'Col dr', 'Direction régionale', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(265, 'annuaire.col_contact', 'annuaire', 'Col contact', 'Contact', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(266, 'annuaire.reinitialiser', 'annuaire', 'Reinitialiser', 'Réinitialiser', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(267, 'annuaire.classement_meta', 'annuaire', 'Classement meta', 'Classement des établissements', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(268, 'annuaire.classement_titre', 'annuaire', 'Classement titre', 'Classement des établissements', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(269, 'annuaire.classement_texte', 'annuaire', 'Classement texte', 'Consultez les établissements classés par nom ou par direction régionale.', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(270, 'annuaire.stat_etablissements', 'annuaire', 'Stat etablissements', 'établissements référencés', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(271, 'annuaire.stat_regions', 'annuaire', 'Stat regions', 'directions régionales', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(272, 'annuaire.classement_recherche', 'annuaire', 'Classement recherche', 'Nom de l\'établissement', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(273, 'annuaire.classer_par', 'annuaire', 'Classer par', 'Classer par', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(274, 'annuaire.tri_nom', 'annuaire', 'Tri nom', 'Nom (A → Z)', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(275, 'annuaire.tri_region', 'annuaire', 'Tri region', 'Direction régionale', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(276, 'annuaire.col_rang', 'annuaire', 'Col rang', 'Rang', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(277, 'annuaire.dr_meta', 'annuaire', 'Dr meta', 'Liste des directions régionales', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(278, 'annuaire.dr_titre', 'annuaire', 'Dr titre', 'Directions régionales', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(279, 'annuaire.dr_texte', 'annuaire', 'Dr texte', 'Les directions régionales de l\'enseignement technique et de la formation professionnelle : responsable, ressort territorial et contacts.', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(280, 'annuaire.dr_recherche', 'annuaire', 'Dr recherche', 'Responsable ou direction', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(281, 'annuaire.dr_recherche_placeholder', 'annuaire', 'Dr recherche placeholder', 'Ex. : nom du responsable', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(282, 'annuaire.dr_chef_lieu', 'annuaire', 'Dr chef lieu', 'Chef-lieu', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(283, 'annuaire.tous_chefs_lieux', 'annuaire', 'Tous chefs lieux', 'Tous les chefs-lieux', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(284, 'annuaire.dr_resultats', 'annuaire', 'Dr resultats', 'direction(s) régionale(s)', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(285, 'annuaire.col_direction', 'annuaire', 'Col direction', 'Direction régionale', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(286, 'annuaire.col_responsable', 'annuaire', 'Col responsable', 'Responsable', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(287, 'annuaire.col_ressort', 'annuaire', 'Col ressort', 'Ressort territorial', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(288, 'annuaire.dr_vide_titre', 'annuaire', 'Dr vide titre', 'Aucune direction régionale trouvée', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(289, 'annuaire.dr_vide_texte', 'annuaire', 'Dr vide texte', 'Modifiez votre recherche ou réinitialisez les filtres.', '2026-11-16 20:30:42', '2026-11-16 20:30:42'),
(290, 'cncsep.documents_meta', 'cncsep', 'Documents meta', 'Documents annexes CNCSEP', '2026-11-16 20:30:46', '2026-11-16 20:30:46'),
(291, 'cncsep.documents_page_titre', 'cncsep', 'Documents page titre', 'Documents et formulaires', '2026-11-16 20:30:46', '2026-11-16 20:30:46'),
(292, 'cncsep.documents_page_texte', 'cncsep', 'Documents page texte', 'Tous les documents nécessaires à vos démarches administratives.', '2026-11-16 20:30:46', '2026-11-16 20:30:46'),
(293, 'actualites.lien_voir_plus', 'actualites', 'Lien voir plus', '/actualites', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(294, 'actualites.voir_plus', 'actualites', 'Voir plus', 'Voir plus d\'actualités', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(295, 'actualites.page_meta', 'actualites', 'Page meta', 'Actualités', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(296, 'actualites.page_titre', 'actualites', 'Page titre', 'Actualités', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(297, 'actualites.page_texte', 'actualites', 'Page texte', 'Toute l\'actualité de la Direction des Établissements d\'Enseignement Privés : rencontres, ateliers, décisions et événements.', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(298, 'actualites.a_la_une', 'actualites', 'A la une', 'À la une', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(299, 'actualites.derniere', 'actualites', 'Derniere', 'Dernière actualité', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(300, 'actualites.aucune_autre', 'actualites', 'Aucune autre', 'Aucune autre actualité pour le moment.', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(301, 'actualites.categorie', 'actualites', 'Categorie', 'Actualités', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(302, 'actualites.retour', 'actualites', 'Retour', 'Retour aux actualités', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(303, 'actualites.autres', 'actualites', 'Autres', 'Autres actualités', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(304, 'actualites.voir_toutes', 'actualites', 'Voir toutes', 'Voir toutes les actualités', '2026-11-24 13:38:49', '2026-11-24 13:38:49'),
(305, 'nav.lien_actualites', 'nav', 'Lien actualites', '/actualites', '2026-11-24 13:44:12', '2026-11-24 13:44:12'),
(306, 'nav.actualites', 'nav', 'Actualites', 'Actualités', '2026-11-24 13:44:12', '2026-11-24 13:44:12'),
(307, 'pied.lien_actualites', 'pied', 'Lien actualites', '/actualites', '2026-11-24 13:44:20', '2026-11-24 13:44:20'),
(308, 'missions.articles_surtitre', 'missions', 'Articles surtitre', 'Articles', '2026-11-25 10:02:59', '2026-11-25 10:02:59'),
(309, 'missions.articles_titre', 'missions', 'Articles titre', 'Les articles de la Direction', '2026-11-25 10:02:59', '2026-11-25 10:02:59'),
(310, 'missions.articles_texte', 'missions', 'Articles texte', 'Pour aller plus loin : les articles rédigés par la DEEP sur chacune de ses missions.', '2026-11-25 10:02:59', '2026-11-25 10:02:59'),
(311, 'missions.lire_article', 'missions', 'Lire article', 'Lire l\'article', '2026-11-25 10:02:59', '2026-11-25 10:02:59'),
(312, 'missions.nouveau', 'missions', 'Nouveau', 'Nouveau', '2026-11-25 10:13:57', '2026-11-25 10:13:57'),
(313, 'missions.categorie_article', 'missions', 'Categorie article', 'Nos missions', '2026-11-25 10:13:57', '2026-11-25 10:13:57'),
(314, 'missions.retour', 'missions', 'Retour', 'Retour aux missions', '2026-11-25 10:13:57', '2026-11-25 10:13:57'),
(315, 'missions.toutes_missions', 'missions', 'Toutes missions', 'Toutes nos missions', '2026-11-25 10:27:28', '2026-11-25 10:27:28'),
(316, 'missions.surtitre_page', 'missions', 'Surtitre page', 'Nos missions', '2026-11-25 10:27:28', '2026-11-25 10:27:28'),
(317, 'missions.autres_missions', 'missions', 'Autres missions', 'Autres missions', '2026-11-25 10:27:28', '2026-11-25 10:27:28'),
(318, 'missions.voir_missions', 'missions', 'Voir missions', 'Voir toutes les missions', '2026-11-25 10:27:28', '2026-11-25 10:27:28'),
(319, 'directrice.lire_suite', 'directrice', 'Lire suite', 'Lire la suite', '2026-11-25 10:47:18', '2026-11-25 10:47:18'),
(320, 'nav.lien_bulletins', 'nav', 'Lien bulletins', '#', '2026-11-25 10:56:13', '2026-11-25 10:56:13'),
(321, 'nav.bulletins_icone', 'nav', 'Bulletins icone', 'fa-file-circle-check', '2026-11-25 10:56:13', '2026-11-25 10:56:13'),
(322, 'nav.bulletins', 'nav', 'Bulletins', 'Authentification des bulletins', '2026-11-25 10:56:13', '2026-11-25 10:56:13');

-- --------------------------------------------------------

--
-- Structure de la table `transferts`
--

DROP TABLE IF EXISTS `transferts`;
CREATE TABLE IF NOT EXISTS `transferts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `transferts`
--

INSERT INTO `transferts` (`id`, `titre`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Transfert inter-établissements', 'Procédure de transfert d\'un établissement à un autre', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Transfert inter-filières', 'Procédure de transfert d\'une filière à une autre', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `type_demandes`
--

DROP TABLE IF EXISTS `type_demandes`;
CREATE TABLE IF NOT EXISTS `type_demandes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `type_demandes`
--

INSERT INTO `type_demandes` (`id`, `libelle`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Demande d\'autorisation d\'ouverture', 'Ouverture d\'un nouvel établissement privé', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Demande d\'autorisation d\'exercer', 'Autorisation d\'exercer pour le personnel enseignant', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Demande de transfert/réaffectation', 'Transfert ou réaffectation d\'un établissement', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `type_rapports`
--

DROP TABLE IF EXISTS `type_rapports`;
CREATE TABLE IF NOT EXISTS `type_rapports` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `type_rapports`
--

INSERT INTO `type_rapports` (`id`, `nom`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Rapport d\'activité annuel', 'Bilan annuel des activités de l\'établissement', '2026-06-10 16:25:14', '2026-06-10 16:25:14'),
(2, 'Rapport pédagogique', 'Suivi pédagogique semestriel', '2026-06-10 16:25:14', '2026-06-10 16:25:14'),
(3, 'Rapport financier', 'Bilan financier annuel', '2026-06-10 16:25:14', '2026-06-10 16:25:14');

-- --------------------------------------------------------

--
-- Structure de la table `type_textes`
--

DROP TABLE IF EXISTS `type_textes`;
CREATE TABLE IF NOT EXISTS `type_textes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `libelle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `type_textes`
--

INSERT INTO `type_textes` (`id`, `libelle`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Loi', NULL, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Décret', NULL, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Arrêté', NULL, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(4, 'Circulaire', NULL, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prenom` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Yao', 'Christian', 'christian.yao@deep.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Diabate', 'Mariam', 'mariam.diabate@deep.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Kouame', 'Eric', 'eric.kouame@deep.gouv.ci', '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `valeurs_engagement`
--

DROP TABLE IF EXISTS `valeurs_engagement`;
CREATE TABLE IF NOT EXISTS `valeurs_engagement` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `texte` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ordre` int DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `deleted_by` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `valeurs_engagement`
--

INSERT INTO `valeurs_engagement` (`id`, `titre`, `description`, `icone`, `texte`, `ordre`, `actif`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Excellence', 'Viser l\'excellence dans la formation technique et professionnelle.', 'fa fa-star', 'L\'excellence guide chacune de nos actions.', 1, 1, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(2, 'Transparence', 'Garantir des procédures claires et accessibles à tous.', 'fa fa-eye', 'La transparence est au cœur de notre fonctionnement.', 2, 1, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL),
(3, 'Innovation', 'Moderniser continuellement nos services.', 'fa fa-lightbulb', 'L\'innovation au service des établissements.', 3, 1, '2026-06-10 16:25:14', '2026-06-10 16:25:14', NULL, NULL, NULL, NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
