CREATE TABLE student_billing_tbl (
  billing_id INT(11) NOT NULL AUTO_INCREMENT,
  student_id INT(11) NOT NULL,
  school_year VARCHAR(20) NOT NULL,
  total_fees DECIMAL(10,2) DEFAULT 0,
  paid_amount DECIMAL(10,2) DEFAULT 0,
  remaining_balance DECIMAL(10,2) DEFAULT 0,
  payment_status ENUM('Unpaid', 'Partial', 'Paid') DEFAULT 'Unpaid',
  created_at DATETIME DEFAULT current_timestamp(),
  updated_at DATETIME DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (billing_id),
  KEY student_id (student_id),
  CONSTRAINT student_billing_tbl_ibfk_1 FOREIGN KEY (student_id) REFERENCES students_tbl (student_id)
);

CREATE TABLE payment_transactions_tbl (
  transaction_id INT(11) NOT NULL AUTO_INCREMENT,
  billing_id INT(11) NOT NULL,
  reference_no VARCHAR(50) NOT NULL,
  amount DECIMAL(10,2) DEFAULT 0,
  notes TEXT DEFAULT NULL,
  recorded_by INT(11) DEFAULT NULL,
  payment_date DATETIME DEFAULT current_timestamp(),
  PRIMARY KEY (transaction_id),
  KEY billing_id (billing_id),
  CONSTRAINT payment_transactions_tbl_ibfk_1 FOREIGN KEY (billing_id) REFERENCES student_billing_tbl (billing_id)
);
