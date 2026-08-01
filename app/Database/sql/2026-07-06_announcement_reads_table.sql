CREATE TABLE announcement_reads_tbl (
  read_id INT(11) NOT NULL AUTO_INCREMENT,
  student_id INT(11) NOT NULL,
  announcement_id INT(11) NOT NULL,
  read_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (read_id),
  UNIQUE KEY uniq_student_announcement (student_id, announcement_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
