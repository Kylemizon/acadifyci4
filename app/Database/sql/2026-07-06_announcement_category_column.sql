ALTER TABLE announcement_tbl
ADD category ENUM('General', 'Important', 'Academic', 'Event', 'Holiday', 'Emergency') DEFAULT 'General' AFTER audience;
