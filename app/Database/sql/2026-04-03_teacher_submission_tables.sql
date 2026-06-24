CREATE TABLE teacher_grade_submission_tbl (
  submission_id INT(11) NOT NULL AUTO_INCREMENT,
  teacher_id INT(11) NOT NULL,
  schedule_id INT(11) NOT NULL,
  quarter VARCHAR(10) NOT NULL,
  status ENUM('Draft', 'Submitted', 'Locked') DEFAULT 'Draft',
  updated_at DATETIME DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (submission_id),
  KEY idx_teacher_schedule_quarter (teacher_id, schedule_id, quarter)
);

CREATE TABLE teacher_attendance_submission_tbl (
  submission_id INT(11) NOT NULL AUTO_INCREMENT,
  teacher_id INT(11) NOT NULL,
  schedule_id INT(11) NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('Draft', 'Submitted') DEFAULT 'Draft',
  updated_at DATETIME DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (submission_id),
  KEY idx_teacher_schedule_date (teacher_id, schedule_id, attendance_date)
);
