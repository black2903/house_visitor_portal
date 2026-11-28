-- Run ONCE if you already imported the earlier database.sql (database `student`).
-- A visitor is now identified by name + phone, so two people can share one phone number.
USE `student`;
ALTER TABLE `visitors` DROP INDEX `uq_phone`, ADD UNIQUE KEY `uq_person` (`phone`,`name`);
