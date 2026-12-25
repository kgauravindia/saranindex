-- Saran Index: Parmanandpur (PMU) 13 Scheduled Trains

INSERT INTO `trains` (`train_no`, `train_name`, `origin_station`, `dest_station`, `train_type`, `classes`, `run_days`, `status`) VALUES
('14005', 'LICHCHVI EXPRES', 'Sitamarhi Jn (SMI)', 'Anand Vihar Terminal (ANVT)', 'Mail Express', '1A,2A,3A,3E,SL,GEN,PWD', 'Daily', 'ACTIVE'),
('75267', 'SEE-CPR DMU', 'Sonpur (SEE)', 'Chhapra (CPR)', 'Dmu', '', 'Daily', 'ACTIVE'),
('55122', 'SV-SPJ PASSENGER', 'Siwan Jn (SV)', 'Samastipur Jn (SPJ)', 'Passenger', 'GEN,PWD', 'Daily', 'ACTIVE'),
('63333', 'PPTA-BUI MEMU', 'Patliputra (PPTA)', 'Ballia (BUI)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('75268', 'CPR-SEE DMU', 'Chhapra (CPR)', 'Sonpur (SEE)', 'Dmu', '', 'Daily', 'ACTIVE'),
('75204', 'PCDR-SEE DMU', 'Panchdeori Halt (PCDR)', 'Sonpur (SEE)', 'Dmu', '', 'Daily', 'ACTIVE'),
('15080', 'GKP PPTA EXP', 'Gorakhpur Jn (GKP)', 'Patliputra (PPTA)', 'Mail Express', 'CC,GEN,PWD', 'Daily', 'ACTIVE'),
('75269', 'SEE-CPR DMU', 'Sonpur (SEE)', 'Chhapra (CPR)', 'Dmu', '', 'Daily', 'ACTIVE'),
('15079', 'PPTA GKP EXP', 'Patliputra (PPTA)', 'Gorakhpur Jn (GKP)', 'Mail Express', '2S,GEN,PWD', 'Daily', 'ACTIVE'),
('63334', 'BUI-PPTA MEMU', 'Ballia (BUI)', 'Patliputra (PPTA)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('75203', 'SEE-PCDR DMU', 'Sonpur (SEE)', 'Panchdeori Halt (PCDR)', 'Dmu', '', 'Daily', 'ACTIVE'),
('75270', 'CPR-SEE DMU', 'Chhapra (CPR)', 'Sonpur (SEE)', 'Dmu', '', 'Daily', 'ACTIVE'),
('55121', 'SPJ-SV PASSENGER', 'Samastipur Jn (SPJ)', 'Siwan Jn (SV)', 'Passenger', 'GEN,PWD', 'Daily', 'ACTIVE')
ON DUPLICATE KEY UPDATE `train_name`=VALUES(`train_name`), `origin_station`=VALUES(`origin_station`), `dest_station`=VALUES(`dest_station`), `train_type`=VALUES(`train_type`), `classes`=VALUES(`classes`), `run_days`=VALUES(`run_days`), `status`=VALUES(`status`);

INSERT INTO `train_time_table` (`train_no`, `station_code`, `arr_time`, `dep_time`, `sort_order`, `status`) VALUES
('14005', 'PMU', '06:06', '06:08', 1, 'ACTIVE'),
('75267', 'PMU', '07:19', '07:20', 2, 'ACTIVE'),
('55122', 'PMU', '07:23', '07:25', 3, 'ACTIVE'),
('63333', 'PMU', '08:49', '08:50', 4, 'ACTIVE'),
('75268', 'PMU', '10:48', '10:49', 5, 'ACTIVE'),
('75204', 'PMU', '11:13', '11:14', 6, 'ACTIVE'),
('15080', 'PMU', '11:40', '11:42', 7, 'ACTIVE'),
('75269', 'PMU', '15:09', '15:10', 8, 'ACTIVE'),
('15079', 'PMU', '15:49', '15:51', 9, 'ACTIVE'),
('63334', 'PMU', '16:39', '16:40', 10, 'ACTIVE'),
('75203', 'PMU', '17:02', '17:03', 11, 'ACTIVE'),
('75270', 'PMU', '19:29', '19:30', 12, 'ACTIVE'),
('55121', 'PMU', '19:40', '19:42', 13, 'ACTIVE')
ON DUPLICATE KEY UPDATE `arr_time`=VALUES(`arr_time`), `dep_time`=VALUES(`dep_time`), `sort_order`=VALUES(`sort_order`), `status`=VALUES(`status`);
