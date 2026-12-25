-- Saran Index: Station-wise Scheduled Trains (Chhapra Kacheri CI & other Saran stations)
CREATE TABLE IF NOT EXISTS `station_trains` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `station_code` VARCHAR(20) NOT NULL,
    `train_no` VARCHAR(10) NOT NULL,
    `train_name` VARCHAR(150) NOT NULL,
    `origin_station` VARCHAR(150) NOT NULL,
    `dest_station` VARCHAR(150) NOT NULL,
    `train_type` VARCHAR(60) NOT NULL,
    `classes` VARCHAR(100) DEFAULT '',
    `arr_time` VARCHAR(20) NOT NULL,
    `dep_time` VARCHAR(20) NOT NULL,
    `run_days` VARCHAR(60) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `status` ENUM('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE',
    UNIQUE KEY `uniq_station_train` (`station_code`, `train_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `station_trains` (`station_code`, `train_no`, `train_name`, `origin_station`, `dest_station`, `train_type`, `classes`, `arr_time`, `dep_time`, `run_days`, `sort_order`, `status`) VALUES
('CI', '55105', 'CI-THE PASSENGER', 'Chhapra Kacheri (CI)', 'Thawe Jn (THE)', 'Passenger', 'GEN,PWD', 'SRC', '05:10', 'Daily', 1, 'ACTIVE'),
('CI', '55122', 'SV-SPJ PASSENGER', 'Siwan Jn (SV)', 'Samastipur Jn (SPJ)', 'Passenger', 'GEN,PWD', '05:53', '05:55', 'Daily', 2, 'ACTIVE'),
('CI', '55110', 'CI-THE PASSENGER', 'Chhapra Kacheri (CI)', 'Thawe Jn (THE)', 'Passenger', 'GEN,PWD', 'SRC', '06:05', 'Daily', 3, 'ACTIVE'),
('CI', '15113', 'GTNR CPR EXP', 'Gomti Nagar (GTNR)', 'Chhapra (CPR)', 'Mail Express', '1A,2A,3A,3E,SL,GEN,PWD', '08:40', '08:45', 'Daily', 4, 'ACTIVE'),
('CI', '75267', 'SEE-CPR DMU', 'Sonpur (SEE)', 'Chhapra (CPR)', 'Dmu', '', '08:53', '08:55', 'Daily', 5, 'ACTIVE'),
('CI', '75268', 'CPR-SEE DMU', 'Chhapra (CPR)', 'Sonpur (SEE)', 'Dmu', '', '09:31', '09:33', 'Daily', 6, 'ACTIVE'),
('CI', '75204', 'PCDR-SEE DMU', 'Panchdeori Halt (PCDR)', 'Sonpur (SEE)', 'Dmu', '', '10:05', '10:06', 'Daily', 7, 'ACTIVE'),
('CI', '55102', 'MAU-CI UNRESERVED', 'Mau Jn (MAU)', 'Chhapra Kacheri (CI)', 'Passenger', 'GEN,PWD', '10:30', 'DSTN', 'Daily', 8, 'ACTIVE'),
('CI', '63333', 'PPTA-BUI MEMU', 'Patliputra (PPTA)', 'Ballia (BUI)', 'Memu', 'GEN', '10:30', '10:31', 'Daily', 9, 'ACTIVE'),
('CI', '55104', 'CI-THE PASSENGER', 'Chhapra Kacheri (CI)', 'Thawe Jn (THE)', 'Passenger', 'GEN,PWD', 'SRC', '12:40', 'Daily', 10, 'ACTIVE'),
('CI', '55109', 'THE-CI PASSENGER', 'Thawe Jn (THE)', 'Chhapra Kacheri (CI)', 'Passenger', 'GEN,PWD', '15:20', 'DSTN', 'Daily', 11, 'ACTIVE'),
('CI', '63334', 'BUI-PPTA MEMU', 'Ballia (BUI)', 'Patliputra (PPTA)', 'Memu', 'GEN', '15:28', '15:29', 'Daily', 12, 'ACTIVE'),
('CI', '55101', 'CI-MAU UNRESERVED', 'Chhapra Kacheri (CI)', 'Mau Jn (MAU)', 'Passenger', 'GEN,PWD', 'SRC', '16:00', 'Daily', 13, 'ACTIVE'),
('CI', '75269', 'SEE-CPR DMU', 'Sonpur (SEE)', 'Chhapra (CPR)', 'Dmu', '', '17:30', '17:31', 'Daily', 14, 'ACTIVE'),
('CI', '75270', 'CPR-SEE DMU', 'Chhapra (CPR)', 'Sonpur (SEE)', 'Dmu', '', '17:56', '17:58', 'Daily', 15, 'ACTIVE'),
('CI', '75203', 'SEE-PCDR DMU', 'Sonpur (SEE)', 'Panchdeori Halt (PCDR)', 'Dmu', '', '18:58', '19:00', 'Daily', 16, 'ACTIVE'),
('CI', '15114', 'CPR GTNR EXP', 'Chhapra (CPR)', 'Gomti Nagar (GTNR)', 'Mail Express', '1A,2A,3A,3E,SL,GEN,PWD', '19:00', '19:05', 'Daily', 17, 'ACTIVE'),
('CI', '55103', 'THE-CI PASSENGER', 'Thawe Jn (THE)', 'Chhapra Kacheri (CI)', 'Passenger', 'GEN,PWD', '20:45', 'DSTN', 'Daily', 18, 'ACTIVE'),
('CI', '55121', 'SPJ-SV PASSENGER', 'Samastipur Jn (SPJ)', 'Siwan Jn (SV)', 'Passenger', 'GEN,PWD', '21:36', '21:38', 'Daily', 19, 'ACTIVE'),
('CI', '55106', 'THE-CI PASSENGER', 'Thawe Jn (THE)', 'Chhapra Kacheri (CI)', 'Passenger', 'GEN,PWD', '21:50', 'DSTN', 'Daily', 20, 'ACTIVE')
ON DUPLICATE KEY UPDATE `train_name`=VALUES(`train_name`), `origin_station`=VALUES(`origin_station`), `dest_station`=VALUES(`dest_station`), `train_type`=VALUES(`train_type`), `classes`=VALUES(`classes`), `arr_time`=VALUES(`arr_time`), `dep_time`=VALUES(`dep_time`), `run_days`=VALUES(`run_days`), `sort_order`=VALUES(`sort_order`);
