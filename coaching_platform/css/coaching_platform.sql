-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Dic 04, 2024 alle 19:41
-- Versione del server: 10.4.32-MariaDB
-- Versione PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coaching_platform`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `coach_mentor`
--

CREATE TABLE `coach_mentor` (
  `id_coach_mentor` int(11) NOT NULL,
  `id_utente` int(11) DEFAULT NULL,
  `descrizione` text DEFAULT NULL,
  `esperienza` text DEFAULT NULL,
  `tariffe` decimal(10,2) DEFAULT NULL,
  `disponibilita` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `specializzazione` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `coach_mentor`
--

INSERT INTO `coach_mentor` (`id_coach_mentor`, `id_utente`, `descrizione`, `esperienza`, `tariffe`, `disponibilita`, `foto`, `specializzazione`) VALUES
(1, 3, 'esperto test ingresso', '2', 100.00, 'lunedi', 'uploads/Who-Are-Hackers.png', 'informatica'),
(2, 7, 'esperto di yoga', 'decennale', 10.00, 'tutti i giorni dalle 10 alle 18', 'uploads/cybersecurity_lock_800_wht.jpg', 'yoga'),
(3, 8, 'esperto di yoga', 'decennale', 10.00, 'tutti i giorni dalle 10 alle 18', 'uploads/cybersecurity_lock_800_wht.jpg', 'yoga'),
(4, 9, 'esperto di yoga', 'decennale', 10.00, 'tutti i giorni dalle 10 alle 18', 'uploads/cybersecurity_lock_800_wht.jpg', 'yoga');

-- --------------------------------------------------------

--
-- Struttura della tabella `feedback`
--

CREATE TABLE `feedback` (
  `id_feedback` int(11) NOT NULL,
  `id_sessione` int(11) DEFAULT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `testo_feedback` text DEFAULT NULL,
  `data_feedback` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read') DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `created_at`, `status`) VALUES
(1, 1, 1, 'ciao', '2024-12-03 23:53:55', 'read'),
(2, 1, 9, 'mi interessi, un appuntamento ?', '2024-12-04 00:34:37', 'unread'),
(3, 9, 1, 'ok ti aggiorno', '2024-12-04 00:35:05', 'read'),
(4, 1, 9, 'perfect', '2024-12-04 00:35:40', 'unread');

-- --------------------------------------------------------

--
-- Struttura della tabella `prenotazioni`
--

CREATE TABLE `prenotazioni` (
  `id_prenotazione` int(11) NOT NULL,
  `id_utente` int(11) NOT NULL,
  `id_coach_mentor` int(11) NOT NULL,
  `data_sessione` date NOT NULL,
  `ora_sessione` time NOT NULL,
  `email_inviata` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `prenotazioni`
--

INSERT INTO `prenotazioni` (`id_prenotazione`, `id_utente`, `id_coach_mentor`, `data_sessione`, `ora_sessione`, `email_inviata`) VALUES
(1, 1, 3, '2024-12-04', '16:31:00', 0),
(2, 1, 3, '2024-12-05', '11:22:00', 0),
(3, 1, 7, '2024-12-29', '11:11:00', 0),
(4, 1, 9, '2024-12-26', '11:01:00', 0),
(5, 1, 3, '2024-12-19', '11:01:00', 0),
(6, 1, 3, '2024-12-19', '11:01:00', 0),
(7, 1, 3, '2024-12-19', '11:01:00', 0),
(8, 1, 3, '2024-12-13', '11:01:00', 0);

-- --------------------------------------------------------

--
-- Struttura della tabella `recensioni`
--

CREATE TABLE `recensioni` (
  `id` int(11) NOT NULL,
  `id_sessione` int(11) NOT NULL,
  `id_utente` int(11) NOT NULL,
  `id_coach_mentor` int(11) NOT NULL,
  `valutazione` int(11) NOT NULL,
  `commento` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `sessione`
--

CREATE TABLE `sessione` (
  `id_sessione` int(11) NOT NULL,
  `id_coach_mentor` int(11) DEFAULT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `data_ora` datetime NOT NULL,
  `stato` enum('prenotata','completata','annullata') NOT NULL,
  `link_videochiamata` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `utente`
--

CREATE TABLE `utente` (
  `id_utente` int(11) NOT NULL AUTO_INCREMENT,  -- Aggiungi AUTO_INCREMENT
  `nome` varchar(100) NOT NULL,
  `cognome` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,  -- Aggiungi UNIQUE
  `password` varchar(255) NOT NULL,
  `tipo_utente` enum('coach','mentor','client') NOT NULL,
  `data_registrazione` datetime DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL,
  PRIMARY KEY (`id_utente`)  -- Imposta la chiave primaria sulla colonna id_utente
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Dump dei dati per la tabella `utente`
--

INSERT INTO `utente` (`id_utente`, `nome`, `cognome`, `email`, `password`, `tipo_utente`, `data_registrazione`, `reset_token`, `reset_token_expiry`) VALUES
(1, 'Pape Gallo', 'Diaw', 'papediaw272@gmail.com', '$2y$10$l4rkWROdY5q5La2oVgY0k.pWgM1Wikef7owU1FZ.Ot88KDrPJ84mm', '', '2024-11-28 00:18:56', '43e613d172e445270626c489d75d05122dfe4d076bd77723b296ddd551c97f6b', '2024-12-04 01:10:06'),
(2, 'alessio', 'de lucia', 'alessiode@gmail.com', '$2y$10$/Sw4HTz/bErh5ov7gLXJYelihIHn.L4HTWSKtW8LGMCQP7o.BqA.6', 'coach', '2024-11-29 03:13:08', NULL, NULL),
(3, 'pierluigi', 'toscano', 'pigi2001@gmail.com', '$2y$10$U/igEakmy0TNu..A29SjueXtrYKNXPmrBlTg.j6pwr1NSlO0mWoPS', 'mentor', '2024-11-29 16:29:01', NULL, NULL),
(4, 'vincenzo', 'carrera', 'vin@marco.com', '$2y$10$bnVVutRhISMoW4vZZGckp.VoGsB2QYAh5oCh.eTVEnFrJEwFRGsNi', '', '2024-11-29 17:47:52', NULL, NULL),
(5, 'angela', 'mauriello', 'angymau02@gmail.com', '$2y$10$Ra0LJR432P6LWqEGxiM5qO66Gk4x8oAS/hKga6rsLA601bcZaG0jC', '', '2024-11-30 08:05:37', NULL, NULL),
(6, 'Malick ', 'Diaw', 'malickdiaw@libero.it', '$2y$10$rQCSOoJVuDSsHmWrlNKiHOxl9IrX0eIWWaz72fzUYeVowSfK0dVt2', 'mentor', '2024-12-04 01:18:26', NULL, NULL),
(7, 'omar', 'diaw', 'omarunir@gmail.com', '$2y$10$hW1ZKteu7GgDI4e6aGaiBOv5gZLXy6/EO9ixp53ZZbR4HekByQOz2', 'coach', '2024-12-04 01:30:08', NULL, NULL),
(8, 'bamba', 'diaw', 'bambadiaw@gmail.com', '$2y$10$g08/x4EojJx5eMqTBrqT9.BIX8NgIJEhw5mMMu4MFC7NiXcJEIVt.', 'coach', '2024-12-04 01:30:34', NULL, NULL),
(9, 'bamba', 'diop', 'diopdiaw@gmail.com', '$2y$10$F9fbIaL1V5NGJzBKFVMmkO98HJ4xxMPWpmuii/xHm5wOoqD5djqSi', 'mentor', '2024-12-04 01:31:13', NULL, NULL);

-- --------------------------------------------------------

--
-- Struttura della tabella `videochiamata`
--

CREATE TABLE `videochiamata` (
  `id_videochiamata` int(11) NOT NULL,
  `id_sessione` int(11) DEFAULT NULL,
  `link_videochiamata` varchar(255) NOT NULL,
  `stato` enum('programmata','in_corso','completata','annullata') NOT NULL,
  `durata` int(11) DEFAULT NULL,
  `data_inizio` datetime DEFAULT NULL,
  `data_fine` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `coach_mentor`
--
ALTER TABLE `coach_mentor`
  ADD PRIMARY KEY (`id_coach_mentor`),
  ADD KEY `id_utente` (`id_utente`);

--
-- Indici per le tabelle `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id_feedback`),
  ADD KEY `id_sessione` (`id_sessione`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indici per le tabelle `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `prenotazioni`
--
ALTER TABLE `prenotazioni`
  ADD PRIMARY KEY (`id_prenotazione`),
  ADD KEY `id_utente` (`id_utente`),
  ADD KEY `id_coach_mentor` (`id_coach_mentor`);

--
-- Indici per le tabelle `recensioni`
--
ALTER TABLE `recensioni`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_utente` (`id_utente`),
  ADD KEY `id_coach_mentor` (`id_coach_mentor`),
  ADD KEY `id_sessione` (`id_sessione`);

--
-- Indici per le tabelle `sessione`
--
ALTER TABLE `sessione`
  ADD PRIMARY KEY (`id_sessione`),
  ADD KEY `id_coach_mentor` (`id_coach_mentor`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indici per le tabelle `utente`
--
ALTER TABLE `utente`
  ADD PRIMARY KEY (`id_utente`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indici per le tabelle `videochiamata`
--
ALTER TABLE `videochiamata`
  ADD PRIMARY KEY (`id_videochiamata`),
  ADD KEY `id_sessione` (`id_sessione`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `coach_mentor`
--
ALTER TABLE `coach_mentor`
  MODIFY `id_coach_mentor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT per la tabella `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id_feedback` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT per la tabella `prenotazioni`
--
ALTER TABLE `prenotazioni`
  MODIFY `id_prenotazione` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT per la tabella `recensioni`
--
ALTER TABLE `recensioni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `sessione`
--
ALTER TABLE `sessione`
  MODIFY `id_sessione` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `utente`
--
ALTER TABLE `utente`
  MODIFY `id_utente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT per la tabella `videochiamata`
--
ALTER TABLE `videochiamata`
  MODIFY `id_videochiamata` int(11) NOT NULL AUTO_INCREMENT;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `coach_mentor`
--
ALTER TABLE `coach_mentor`
  ADD CONSTRAINT `coach_mentor_ibfk_1` FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id_utente`) ON DELETE CASCADE;

--
-- Limiti per la tabella `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`id_sessione`) REFERENCES `sessione` (`id_sessione`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`id_cliente`) REFERENCES `utente` (`id_utente`) ON DELETE CASCADE;

--
-- Limiti per la tabella `prenotazioni`
--
ALTER TABLE `prenotazioni`
  ADD CONSTRAINT `prenotazioni_ibfk_1` FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id_utente`),
  ADD CONSTRAINT `prenotazioni_ibfk_2` FOREIGN KEY (`id_coach_mentor`) REFERENCES `utente` (`id_utente`);

--
-- Limiti per la tabella `recensioni`
--
ALTER TABLE `recensioni`
  ADD CONSTRAINT `recensioni_ibfk_1` FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id_utente`),
  ADD CONSTRAINT `recensioni_ibfk_2` FOREIGN KEY (`id_coach_mentor`) REFERENCES `coach_mentor` (`id_coach_mentor`),
  ADD CONSTRAINT `recensioni_ibfk_3` FOREIGN KEY (`id_sessione`) REFERENCES `sessione` (`id_sessione`);

--
-- Limiti per la tabella `sessione`
--
ALTER TABLE `sessione`
  ADD CONSTRAINT `sessione_ibfk_1` FOREIGN KEY (`id_coach_mentor`) REFERENCES `coach_mentor` (`id_coach_mentor`) ON DELETE CASCADE,
  ADD CONSTRAINT `sessione_ibfk_2` FOREIGN KEY (`id_cliente`) REFERENCES `utente` (`id_utente`) ON DELETE CASCADE;

--
-- Limiti per la tabella `videochiamata`
--
ALTER TABLE `videochiamata`
  ADD CONSTRAINT `videochiamata_ibfk_1` FOREIGN KEY (`id_sessione`) REFERENCES `sessione` (`id_sessione`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
