-- Add is_advance column to payments table
ALTER TABLE payments ADD COLUMN is_advance BOOLEAN NOT NULL DEFAULT FALSE;

-- Update existing records to false for is_advance
UPDATE payments SET is_advance = FALSE WHERE is_advance IS NULL;