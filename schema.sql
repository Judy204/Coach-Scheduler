-- Coach Scheduler - Database Schema
-- Run this once to create the database and tables.

CREATE DATABASE IF NOT EXISTS coach_scheduler;
USE coach_scheduler;

CREATE TABLE IF NOT EXISTS coach (
    coachID    VARCHAR(20)  NOT NULL PRIMARY KEY,
    coachName  VARCHAR(100) NOT NULL,
    coachPhone VARCHAR(30)  NOT NULL,
    coachEmail VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS class (
    classID    VARCHAR(20)  NOT NULL PRIMARY KEY,
    className  VARCHAR(100) NOT NULL,
    classDay   DATE         NOT NULL,
    classTime  TIME         NOT NULL,
    coachID    VARCHAR(20)  NULL,
    CONSTRAINT fk_class_coach
        FOREIGN KEY (coachID) REFERENCES coach(coachID)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Optional sample data
INSERT INTO coach (coachID, coachName, coachPhone, coachEmail) VALUES
('C1', 'Dana Fares', '+961 71 111 222', 'dana.fares@example.com'),
('C2', 'Omar Khalil', '+961 76 333 444', 'omar.khalil@example.com');

INSERT INTO class (classID, className, classDay, classTime, coachID) VALUES
('CL1', 'Beginner Swimming', '2026-10-05', '09:00:00', 'C1'),
('CL2', 'Advanced Tennis',   '2026-10-06', '17:30:00', NULL),
('CL3', 'Yoga Flow',         '2026-10-07', '07:00:00', 'C2');
