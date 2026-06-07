-- SQL script to add foreign key constraints for NGO database
-- Database: ngo_data_base
-- IMPORTANT: BACKUP your database before running. Remove or update orphan child rows first.

USE `ngo_data_base`;

-- Ensure tables use InnoDB (required for foreign keys)
ALTER TABLE `organization` ENGINE=InnoDB;
ALTER TABLE `user` ENGINE=InnoDB;
ALTER TABLE `beneficiary` ENGINE=InnoDB;
ALTER TABLE `poverty_assessment` ENGINE=InnoDB;
ALTER TABLE `assistance_provided` ENGINE=InnoDB;
ALTER TABLE `family_member` ENGINE=InnoDB;
ALTER TABLE `beneficiary_follow_up` ENGINE=InnoDB;
ALTER TABLE `poverty_level` ENGINE=InnoDB;
ALTER TABLE `assistance_category` ENGINE=InnoDB;

-- Create indexes for FK columns (skip if already indexed)
ALTER TABLE `beneficiary` ADD INDEX `idx_beneficiary_organization_id` (`organization_id`);
ALTER TABLE `beneficiary` ADD INDEX `idx_beneficiary_created_by` (`created_by`);
ALTER TABLE `beneficiary` ADD INDEX `idx_beneficiary_updated_by` (`updated_by`);

ALTER TABLE `poverty_assessment` ADD INDEX `idx_assessment_beneficiary_id` (`beneficiary_id`);
ALTER TABLE `poverty_assessment` ADD INDEX `idx_assessment_poverty_level_id` (`poverty_level_id`);
ALTER TABLE `poverty_assessment` ADD INDEX `idx_assessment_organization_id` (`organization_id`);
ALTER TABLE `poverty_assessment` ADD INDEX `idx_assessment_created_by` (`created_by`);
ALTER TABLE `poverty_assessment` ADD INDEX `idx_assessment_approved_by` (`approved_by`);

ALTER TABLE `assistance_provided` ADD INDEX `idx_assistance_beneficiary_id` (`beneficiary_id`);
ALTER TABLE `assistance_provided` ADD INDEX `idx_assistance_category_id` (`assistance_category_id`);
ALTER TABLE `assistance_provided` ADD INDEX `idx_assistance_organization_id` (`organization_id`);
ALTER TABLE `assistance_provided` ADD INDEX `idx_assistance_created_by` (`created_by`);

ALTER TABLE `family_member` ADD INDEX `idx_family_beneficiary_id` (`beneficiary_id`);

ALTER TABLE `beneficiary_follow_up` ADD INDEX `idx_followup_beneficiary_id` (`beneficiary_id`);
ALTER TABLE `beneficiary_follow_up` ADD INDEX `idx_followup_organization_id` (`organization_id`);
ALTER TABLE `beneficiary_follow_up` ADD INDEX `idx_followup_created_by` (`created_by`);

ALTER TABLE `user` ADD INDEX `idx_user_organization_id` (`organization_id`);

-- Add foreign key constraints
ALTER TABLE `beneficiary`
  ADD CONSTRAINT `fk-beneficiary-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-beneficiary-created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-beneficiary-updated_by` FOREIGN KEY (`updated_by`) REFERENCES `user`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `poverty_assessment`
  ADD CONSTRAINT `fk-assessment-beneficiary` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiary`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-assessment-poverty-level` FOREIGN KEY (`poverty_level_id`) REFERENCES `poverty_level`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-assessment-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-assessment-created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-assessment-approved_by` FOREIGN KEY (`approved_by`) REFERENCES `user`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `assistance_provided`
  ADD CONSTRAINT `fk-assistance-beneficiary` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiary`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-assistance-category` FOREIGN KEY (`assistance_category_id`) REFERENCES `assistance_category`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-assistance-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-assistance-created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `family_member`
  ADD CONSTRAINT `fk-member-beneficiary` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiary`(`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `beneficiary_follow_up`
  ADD CONSTRAINT `fk-followup-beneficiary` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiary`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-followup-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-followup-created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `user`
  ADD CONSTRAINT `fk-user-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;

-- End of script

-- Troubleshooting notes:
-- 1) If any ALTER TABLE fails with "Cannot add foreign key constraint", check that:
--    - parent table has a primary key/unique index on the referenced column
--    - both columns share the same data type and unsigned attribute
--    - there are no orphan child rows (child value with no parent)
-- 2) To find orphan rows example:
--    SELECT c.* FROM assistance_provided c LEFT JOIN beneficiary p ON c.beneficiary_id = p.id WHERE p.id IS NULL;
-- 3) Always run this script on a copy or after a DB backup.
