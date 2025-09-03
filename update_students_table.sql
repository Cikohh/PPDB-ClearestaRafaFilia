-- update_students_table.sql

USE ppdbadvanced;

-- Tambahkan kolom profile_picture untuk menyimpan nama file foto profil
ALTER TABLE students 
ADD COLUMN profile_picture VARCHAR(255) NULL AFTER major_backup;