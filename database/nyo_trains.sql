-- Saran Index: Nayagaon (NYO) 18 Scheduled Trains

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
('13019', 'BAGH EXPRESS', 'Howrah Jn (HWH)', 'Kathgodam (KGM)', 'Mail Express', '2A,3A,SL,GEN,PWD', 'Daily', 'ACTIVE'),
('14006', 'LICHCHIVI EXP', 'Anand Vihar Terminal (ANVT)', 'Sitamarhi Jn (SMI)', 'Mail Express', '1A,2A,3A,3E,SL,GEN,PWD', 'Daily', 'ACTIVE'),
('75269', 'SEE-CPR DMU', 'Sonpur (SEE)', 'Chhapra (CPR)', 'Dmu', '', 'Daily', 'ACTIVE'),
('15079', 'PPTA GKP EXP', 'Patliputra (PPTA)', 'Gorakhpur Jn (GKP)', 'Mail Express', '2S,GEN,PWD', 'Daily', 'ACTIVE'),
('63334', 'BUI-PPTA MEMU', 'Ballia (BUI)', 'Patliputra (PPTA)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('75203', 'SEE-PCDR DMU', 'Sonpur (SEE)', 'Panchdeori Halt (PCDR)', 'Dmu', '', 'Daily', 'ACTIVE'),
('13020', 'BAGH EXPRESS', 'Kathgodam (KGM)', 'Howrah Jn (HWH)', 'Mail Express', '2A,3A,SL,GEN,PWD', 'Daily', 'ACTIVE'),
('75270', 'CPR-SEE DMU', 'Chhapra (CPR)', 'Sonpur (SEE)', 'Dmu', '', 'Daily', 'ACTIVE'),
('55121', 'SPJ-SV PASSENGER', 'Samastipur Jn (SPJ)', 'Siwan Jn (SV)', 'Passenger', 'GEN,PWD', 'Daily', 'ACTIVE')
ON DUPLICATE KEY UPDATE `train_name`=VALUES(`train_name`), `origin_station`=VALUES(`origin_station`), `dest_station`=VALUES(`dest_station`), `train_type`=VALUES(`train_type`), `classes`=VALUES(`classes`), `run_days`=VALUES(`run_days`), `status`=VALUES(`status`);

INSERT INTO `train_time_table` (`train_no`, `station_code`, `arr_time`, `dep_time`, `sort_order`, `status`) VALUES
('13105', 'NYO', '01:29', '01:31', 1, 'ACTIVE'),
('14005', 'NYO', '06:15', '06:17', 2, 'ACTIVE'),
('55122', 'NYO', '07:14', '07:16', 3, 'ACTIVE'),
('75267', 'NYO', '07:26', '07:27', 4, 'ACTIVE'),
('63333', 'NYO', '08:57', '08:58', 5, 'ACTIVE'),
('75268', 'NYO', '10:40', '10:41', 6, 'ACTIVE'),
('75204', 'NYO', '11:05', '11:06', 7, 'ACTIVE'),
('15080', 'NYO', '11:31', '11:33', 8, 'ACTIVE'),
('13106', 'NYO', '11:39', '11:41', 9, 'ACTIVE'),
('13019', 'NYO', '11:43', '11:45', 10, 'ACTIVE'),
('14006', 'NYO', '15:02', '15:04', 11, 'ACTIVE'),
('75269', 'NYO', '15:16', '15:17', 12, 'ACTIVE'),
('15079', 'NYO', '15:58', '16:00', 13, 'ACTIVE'),
('63334', 'NYO', '16:29', '16:30', 14, 'ACTIVE'),
('75203', 'NYO', '17:10', '17:11', 15, 'ACTIVE'),
('13020', 'NYO', '18:16', '18:18', 16, 'ACTIVE'),
('75270', 'NYO', '19:14', '19:15', 17, 'ACTIVE'),
('55121', 'NYO', '19:49', '19:51', 18, 'ACTIVE')
ON DUPLICATE KEY UPDATE `arr_time`=VALUES(`arr_time`), `dep_time`=VALUES(`dep_time`), `sort_order`=VALUES(`sort_order`), `status`=VALUES(`status`);
