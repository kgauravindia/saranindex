-- Saran Index: Bharpura Pahlejaghat Jn (BPGJ) 16 Scheduled Trains

UPDATE `railway_stations` SET `code` = 'BPGJ' WHERE `code` = 'PHLG';

INSERT INTO `trains` (`train_no`, `train_name`, `origin_station`, `dest_station`, `train_type`, `classes`, `run_days`, `status`) VALUES
('63285', 'BJU-PNBE MEMU', 'Barauni Jn (BJU)', 'Patna Jn (PNBE)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('63333', 'PPTA-BUI MEMU', 'Patliputra (PPTA)', 'Ballia (BUI)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('63284', 'PNBE-BJU MEMU', 'Patna Jn (PNBE)', 'Barauni Jn (BJU)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('63287', 'BJU-PPTA MEMU', 'Barauni Jn (BJU)', 'Patliputra (PPTA)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('63267', 'MFP-PPTA MEMU', 'Muzaffarpur Jn (MFP)', 'Patliputra (PPTA)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('15202', 'BUG-PPTA INTERCITY EXP', 'Bagaha (BUG)', 'Patliputra (PPTA)', 'Mail Express', 'GEN', 'Daily', 'ACTIVE'),
('63266', 'PPTA-DBG MEMU', 'Patliputra (PPTA)', 'Darbhanga Jn (DBG)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('15080', 'GKP PPTA EXP', 'Gorakhpur Jn (GKP)', 'Patliputra (PPTA)', 'Mail Express', 'CC,GEN,PWD', 'Daily', 'ACTIVE'),
('15079', 'PPTA GKP EXP', 'Patliputra (PPTA)', 'Gorakhpur Jn (GKP)', 'Mail Express', '2S,GEN,PWD', 'Daily', 'ACTIVE'),
('63334', 'BUI-PPTA MEMU', 'Ballia (BUI)', 'Patliputra (PPTA)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('15201', 'PPTA-BUG INTERCITY EXP', 'Patliputra (PPTA)', 'Bagaha (BUG)', 'Mail Express', 'GEN', 'Daily', 'ACTIVE'),
('63288', 'PPTA-BJU MEMU', 'Patliputra (PPTA)', 'Barauni Jn (BJU)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('63283', 'BJU-PNBE MEMU', 'Barauni Jn (BJU)', 'Patna Jn (PNBE)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('63265', 'DBG-PPTA MEMU', 'Darbhanga Jn (DBG)', 'Patliputra (PPTA)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('63268', 'PPTA-MFP MEMU', 'Patliputra (PPTA)', 'Muzaffarpur Jn (MFP)', 'Memu', 'GEN', 'Daily', 'ACTIVE'),
('63280', 'PNBE-BJU MEMU', 'Patna Jn (PNBE)', 'Barauni Jn (BJU)', 'Memu', 'GEN', 'Daily', 'ACTIVE')
ON DUPLICATE KEY UPDATE `train_name`=VALUES(`train_name`), `origin_station`=VALUES(`origin_station`), `dest_station`=VALUES(`dest_station`), `train_type`=VALUES(`train_type`), `classes`=VALUES(`classes`), `run_days`=VALUES(`run_days`), `status`=VALUES(`status`);

INSERT INTO `train_time_table` (`train_no`, `station_code`, `arr_time`, `dep_time`, `sort_order`, `status`) VALUES
('63285', 'BPGJ', '08:13', '08:15', 1, 'ACTIVE'),
('63333', 'BPGJ', '08:38', '08:39', 2, 'ACTIVE'),
('63284', 'BPGJ', '09:03', '09:04', 3, 'ACTIVE'),
('63287', 'BPGJ', '09:31', '09:33', 4, 'ACTIVE'),
('63267', 'BPGJ', '09:54', '09:55', 5, 'ACTIVE'),
('15202', 'BPGJ', '10:48', '10:50', 6, 'ACTIVE'),
('63266', 'BPGJ', '11:28', '11:29', 7, 'ACTIVE'),
('15080', 'BPGJ', '12:08', '12:10', 8, 'ACTIVE'),
('15079', 'BPGJ', '15:38', '15:40', 9, 'ACTIVE'),
('63334', 'BPGJ', '17:09', '17:10', 10, 'ACTIVE'),
('15201', 'BPGJ', '17:21', '17:23', 11, 'ACTIVE'),
('63288', 'BPGJ', '18:09', '18:10', 12, 'ACTIVE'),
('63283', 'BPGJ', '18:31', '18:32', 13, 'ACTIVE'),
('63265', 'BPGJ', '18:59', '19:00', 14, 'ACTIVE'),
('63268', 'BPGJ', '20:24', '20:25', 15, 'ACTIVE'),
('63280', 'BPGJ', '21:24', '21:25', 16, 'ACTIVE')
ON DUPLICATE KEY UPDATE `arr_time`=VALUES(`arr_time`), `dep_time`=VALUES(`dep_time`), `sort_order`=VALUES(`sort_order`), `status`=VALUES(`status`);
