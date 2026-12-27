-- OPTIONAL, and it cannot be undone. Take a backup first.
-- Permanently deletes Aadhaar and bank details, and old test tables that hold personal data.
-- The new website does not use any of them.
ALTER TABLE users DROP COLUMN IF EXISTS user_adhar;
ALTER TABLE users DROP COLUMN IF EXISTS user_bankname;
ALTER TABLE users DROP COLUMN IF EXISTS user_bankno;
ALTER TABLE users DROP COLUMN IF EXISTS user_age;
ALTER TABLE users DROP COLUMN IF EXISTS user_gender;
DROP TABLE IF EXISTS varuna, users1, admin, stud2, demo, student, student1, student2, students;
