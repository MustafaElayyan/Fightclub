-- ============================================================
--  CampusConnect Phase 3 — Database Schema
--  Run this file once in phpMyAdmin or MySQL CLI
-- ============================================================

-- 1. Create and select the database
CREATE DATABASE IF NOT EXISTS campusconnect_db;
USE campusconnect_db;

-- ============================================================
-- 2. Events table
-- ============================================================
CREATE TABLE IF NOT EXISTS Events (
    event_id    INT          NOT NULL AUTO_INCREMENT,
    event_name  VARCHAR(100) NOT NULL,
    event_date  DATE         NOT NULL,
    description TEXT,
    PRIMARY KEY (event_id)
);

-- ============================================================
-- 3. Registrations table (event_id FK → Events)
-- ============================================================
CREATE TABLE IF NOT EXISTS Registrations (
    reg_id       INT          NOT NULL AUTO_INCREMENT,
    student_name VARCHAR(100) NOT NULL,
    student_id   VARCHAR(20)  NOT NULL,
    email        VARCHAR(100) NOT NULL,
    event_id     INT          NOT NULL,
    PRIMARY KEY (reg_id),
    CONSTRAINT fk_event
        FOREIGN KEY (event_id) REFERENCES Events(event_id)
);

-- ============================================================
-- 4. Sample seed data  (optional — gives the site content
--    immediately after setup)
-- ============================================================
INSERT INTO Events (event_name, event_date, description) VALUES
('Advanced Muay Thai',    '2025-07-07', 'Perfect your clinches and strikes. High-intensity sparring and pad work.'),
('Foundational Muay Thai','2025-07-08', 'Focus on heavy bag work, basic combinations, and checking kicks.'),
('Advanced Muay Thai',    '2025-07-09', 'Heavy bag work and defensive drills for intermediate fighters.'),
('Advanced Sparring',     '2025-07-12', 'Full gear, controlled sparring for all advanced members.');
