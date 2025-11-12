-- Migration: add guardian reference and snapshot fields to payments
-- Backup your database before running this migration.

ALTER TABLE payments
  ADD COLUMN guardian_id INT NULL AFTER student_id,
  ADD COLUMN guardian_name VARCHAR(255) DEFAULT NULL AFTER guardian_id,
  ADD COLUMN guardian_phone VARCHAR(50) DEFAULT NULL AFTER guardian_name,
  ADD COLUMN guardian_email VARCHAR(255) DEFAULT NULL AFTER guardian_phone;

-- Add foreign key constraint for guardian_id if the guardians table exists
ALTER TABLE payments
  ADD CONSTRAINT IF NOT EXISTS fk_payments_guardian
    FOREIGN KEY (guardian_id) REFERENCES guardians(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE;

-- Populate existing payments with primary guardian where available
UPDATE payments p
JOIN guardians g ON g.student_id = p.student_id AND g.is_primary = 1
SET p.guardian_id = g.id,
    p.guardian_name = g.name,
    p.guardian_phone = g.phone,
    p.guardian_email = g.email
WHERE p.guardian_id IS NULL;