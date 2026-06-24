ALTER TABLE announcement_tbl
ADD audience ENUM('All', 'Administrators', 'Teachers', 'Parents', 'Students') DEFAULT 'All' AFTER message,
ADD status ENUM('Draft', 'Published') DEFAULT 'Published' AFTER audience,
ADD attachment_path VARCHAR(255) DEFAULT NULL AFTER status,
ADD attachment_name VARCHAR(255) DEFAULT NULL AFTER attachment_path;
