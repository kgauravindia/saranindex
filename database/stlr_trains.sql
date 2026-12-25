-- Saran Index: Sitalpur (STLR) 16 Scheduled Trains

INSERT INTO `trains` (`train_no`, `train_name`, `origin_station`, `dest_station`, `train_type`, `classes`, `run_days`, `status`) VALUES
('13105', 'SDAH BUI EXPRES', 'Sealdah (SDAH)', 'Ballia (BUI)', 'Mail Express', '1A,2A,3A,SL,GEN,PWD', 'Daily', 'ACTIVE'),
('14005', 'LICHCHVI EXPRES', 'Sitamarhi Jn (SMI)', 'Anand Vihar Terminal (ANVT)', 'Mail Express', '1A,2A,3A,3E,SL,GEN,PWD', 'Daily', 'ACTIVE'),
('55122', 'SV-SPJ PASSENGER', 'Siwan Jn (SV)', 'Samastipur Jn (SPJ)', 'Passenger', 'GEN,PWD', 'Daily', 'ACTIVE'),
('75267', 'SEE-CPR DMU', 'Sonpur (SEE)', 'Chhapra (CPR)', 'Dmu', '', 'Daily', 'ACTIVE'),
('63333', 'PPTA-BUI MEMU', 'Patliputra (PPTA)', 'Ballia (BUI)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('75268', 'CPR-SEE DMU', 'Chhapra (CPR)', 'Sonpur (SEE)', 'Dmu', '', 'Daily', 'ACTIVE'),
('75204', 'PCDR-SEE DMU', 'Panchdeori Halt (PCDR)', 'Sonpur (SEE)', 'Dmu', '', 'Daily', 'ACTIVE'),
('15080', 'GKP PPTA EXP', 'Gorakhpur Jn (GKP)', 'Patliputra (PPTA)', 'Mail Express', 'CC,GEN,PWD', 'Daily', 'ACTIVE'),
('13106', 'BUI SDAH EXP', 'Ballia (BUI)', 'Sealdah (SDAH)', 'Mail Express', '1A,2A,3A,SL,GEN,PWD', 'Daily', 'ACTIVE'),
('14006', 'LICHCHIVI EXP', 'Anand Vihar Terminal (ANVT)', 'Sitamarhi Jn (SMI)', 'Mail Express', '1A,2A,3A,3E,SL,GEN,PWD', 'Daily', 'ACTIVE'),
('75269', 'SEE-CPR DMU', 'Sonpur (SEE)', 'Chhapra (CPR)', 'Dmu', '', 'Daily', 'ACTIVE'),
('15079', 'PPTA GKP EXP', 'Patliputra (PPTA)', 'Gorakhpur Jn (GKP)', 'Mail Express', '2S,GEN,PWD', 'Daily', 'ACTIVE'),
('63334', 'BUI-PPTA MEMU', 'Ballia (BUI)', 'Patliputra (PPTA)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('75203', 'SEE-PCDR DMU', 'Sonpur (SEE)', 'Panchdeori Halt (PCDR)', 'Dmu', '', 'Daily', 'ACTIVE'),
('75270', 'CPR-SEE DMU', 'Chhapra (CPR)', 'Sonpur (SEE)', 'Dmu', '', 'Daily', 'ACTIVE'),
('55121', 'SPJ-SV PASSENGER', 'Samastipur Jn (SPJ)', 'Siwan Jn (SV)', 'Passenger', 'GEN,PWD', 'Daily', 'ACTIVE')
ON DUPLICATE KEY UPDATE `train_name`=VALUES(`train_name`), `origin_station`=VALUES(`origin_station`), `dest_station`=VALUES(`dest_station`), `train_type`=VALUES(`train_type`), `classes`=VALUES(`classes`), `run_days`=VALUES(`run_days`), `status`=VALUES(`status`);

INSERT INTO `train_time_table` (`train_no`, `station_code`, `arr_time`, `dep_time`, `sort_order`, `status`) VALUES
('13105', 'STLR', '01:38', '01:40', 1, 'ACTIVE'),
('14005', 'STLR', '06:24', '06:26', 2, 'ACTIVE'),
('55122', 'STLR', '07:04', '07:06', 3, 'ACTIVE'),
('75267', 'STLR', '07:34', '07:35', 4, 'ACTIVE'),
('63333', 'STLR', '09:05', '09:06', 5, 'ACTIVE'),
('75268', 'STLR', '10:32', '10:33', 6, 'ACTIVE'),
('75204', 'STLR', '10:55', '10:56', 7, 'ACTIVE'),
('15080', 'STLR', '11:22', '11:24', 8, 'ACTIVE'),
('13106', 'STLR', '11:30', '11:32', 9, 'ACTIVE'),
('14006', 'STLR', '14:52', '14:54', 10, 'ACTIVE'),
('75269', 'STLR', '15:24', '15:25', 11, 'ACTIVE'),
('15079', 'STLR', '16:07', '16:09', 12, 'ACTIVE'),
('63334', 'STLR', '16:19', '16:20', 13, 'ACTIVE'),
('75203', 'STLR', '17:18', '17:19', 14, 'ACTIVE'),
('75270', 'STLR', '18:59', '19:00', 15, 'ACTIVE'),
('55121', 'STLR', '19:58', '20:00', 16, 'ACTIVE')
ON DUPLICATE KEY UPDATE `arr_time`=VALUES(`arr_time`), `dep_time`=VALUES(`dep_time`), `sort_order`=VALUES(`sort_order`), `status`=VALUES(`status`);
