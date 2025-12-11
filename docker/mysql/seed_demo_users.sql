-- Demo Users Seeding
-- Password for all users: '12345678' -> $2y$10$oMMFSeqkZopnm5oNshdcDOFmv2T.mbTOKsdHS5vQkC2ZHqqs3T0Lq

-- daskomrec21
USE daskomrec21;
INSERT IGNORE INTO admins (nama, kodas, password, created_at, updated_at) VALUES ('Admin Demo', 'ADM', '$2y$10$oMMFSeqkZopnm5oNshdcDOFmv2T.mbTOKsdHS5vQkC2ZHqqs3T0Lq', NOW(), NOW());
INSERT IGNORE INTO datacaas (nama, nim, email, password, created_at, updated_at) VALUES ('Caas Demo', '1234567890', 'caas21@demo.local', '$2y$10$oMMFSeqkZopnm5oNshdcDOFmv2T.mbTOKsdHS5vQkC2ZHqqs3T0Lq', NOW(), NOW());
INSERT IGNORE INTO logistiks (nama, kodastik, password, created_at, updated_at) VALUES ('Logistik Demo', 'LOG', '$2y$10$oMMFSeqkZopnm5oNshdcDOFmv2T.mbTOKsdHS5vQkC2ZHqqs3T0Lq', NOW(), NOW());
INSERT IGNORE INTO users (name, email, password, created_at, updated_at) VALUES ('User Demo', 'user21@demo.local', '$2y$10$oMMFSeqkZopnm5oNshdcDOFmv2T.mbTOKsdHS5vQkC2ZHqqs3T0Lq', NOW(), NOW());

-- daskomrec22
USE daskomrec22;
INSERT IGNORE INTO admins (nama, kodas, password, created_at, updated_at) VALUES ('Admin Demo', 'ADM', '$2y$10$oMMFSeqkZopnm5oNshdcDOFmv2T.mbTOKsdHS5vQkC2ZHqqs3T0Lq', NOW(), NOW());
INSERT IGNORE INTO datacaas (nama, nim, email, password, created_at, updated_at) VALUES ('Caas Demo', '1234567890', 'caas22@demo.local', '$2y$10$YTMNreTs2.ca/t1twmAN9.USijtK0XN/6yqXsjxcRO1K14QyQpV56', NOW(), NOW());
INSERT IGNORE INTO logistiks (nama, kodastik, password, created_at, updated_at) VALUES ('Logistik Demo', 'LOG', '$2y$10$oMMFSeqkZopnm5oNshdcDOFmv2T.mbTOKsdHS5vQkC2ZHqqs3T0Lq', NOW(), NOW());

-- daskomrec24
USE daskomrec24;
INSERT IGNORE INTO admins (name, ascod, password, created_at, updated_at) VALUES ('Admin Demo', 'ADM', '$2y$10$oMMFSeqkZopnm5oNshdcDOFmv2T.mbTOKsdHS5vQkC2ZHqqs3T0Lq', NOW(), NOW());
INSERT IGNORE INTO datacaas (name, nim, email, major, class, password, created_at, updated_at) VALUES ('Caas Demo', '12345678', 'caas24@demo.local', 'Teknik Telekomunikasi', 'TT-46-01', '$2y$10$oMMFSeqkZopnm5oNshdcDOFmv2T.mbTOKsdHS5vQkC2ZHqqs3T0Lq', NOW(), NOW());