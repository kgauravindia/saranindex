-- Saran Index: Ambika Bhawani Halt (AABH) 4 Scheduled Trains

UPDATE `railway_stations` SET `name` = 'Ambika Bhawani Halt', `name_hi` = 'अंबिका भवानी हॉल्ट' WHERE `code` = 'AABH';

INSERT INTO `trains` (`train_no`, `train_name`, `origin_station`, `dest_station`, `train_type`, `classes`, `run_days`, `status`) VALUES
('75267', 'SEE-CPR DMU', 'Sonpur (SEE)', 'Chhapra (CPR)', 'Dmu', '', 'Daily', 'ACTIVE'),
('15080', 'GKP PPTA EXP', 'Gorakhpur Jn (GKP)', 'Patliputra (PPTA)', 'Mail Express', 'CC,GEN,PWD', 'Daily', 'ACTIVE'),
('15079', 'PPTA GKP EXP', 'Patliputra (PPTA)', 'Gorakhpur Jn (GKP)', 'Mail Express', '2S,GEN,PWD', 'Daily', 'ACTIVE'),
('75270', 'CPR-SEE DMU', 'Chhapra (CPR)', 'Sonpur (SEE)', 'Dmu', '', 'Daily', 'ACTIVE')
ON DUPLICATE KEY UPDATE `train_name`=VALUES(`train_name`), `origin_station`=VALUES(`origin_station`), `dest_station`=VALUES(`dest_station`), `train_type`=VALUES(`train_type`), `classes`=VALUES(`classes`), `run_days`=VALUES(`run_days`), `status`=VALUES(`status`);

INSERT INTO `train_time_table` (`train_no`, `station_code`, `arr_time`, `dep_time`, `sort_order`, `status`) VALUES
('75267', 'AABH', '07:49', '07:50', 1, 'ACTIVE'),
('15080', 'AABH', '11:08', '11:09', 2, 'ACTIVE'),
('15079', 'AABH', '16:25', '16:26', 3, 'ACTIVE'),
('75270', 'AABH', '18:45', '18:46', 4, 'ACTIVE')
ON DUPLICATE KEY UPDATE `arr_time`=VALUES(`arr_time`), `dep_time`=VALUES(`dep_time`), `sort_order`=VALUES(`sort_order`), `status`=VALUES(`status`);
