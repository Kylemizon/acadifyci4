-- Academic Management fallback schema update
-- Safe to run once on environments where migration cannot run.

ALTER TABLE section_tbl
  ADD COLUMN IF NOT EXISTS adviser VARCHAR(100) NULL AFTER section_name,
  ADD COLUMN IF NOT EXISTS capacity INT(11) NULL DEFAULT 40 AFTER adviser;

ALTER TABLE subjects_tbl
  ADD COLUMN IF NOT EXISTS subject_code VARCHAR(30) NULL AFTER subject_name,
  ADD COLUMN IF NOT EXISTS subject_type ENUM('Core','Elective') NULL DEFAULT 'Core' AFTER subject_code;

-- Optional normalization for existing rows
UPDATE section_tbl
SET capacity = 40
WHERE capacity IS NULL;

UPDATE subjects_tbl
SET subject_type = 'Core'
WHERE subject_type IS NULL OR subject_type = '';
