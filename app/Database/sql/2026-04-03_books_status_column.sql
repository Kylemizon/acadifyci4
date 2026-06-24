ALTER TABLE books_tbl
ADD status ENUM('Active', 'Archived') DEFAULT 'Active' AFTER stock;
