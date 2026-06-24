ALTER TABLE books_reservation_tbl
MODIFY status ENUM('Pending', 'Approved', 'Released', 'Rejected') DEFAULT NULL;
