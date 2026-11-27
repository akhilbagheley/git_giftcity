ALTER TABLE `tbl_project`
MODIFY COLUMN `project_area_type` VARCHAR(50) NULL;

UPDATE `tbl_project`
SET `project_area_type` = 'SEZ & DTA'
WHERE `project_area_type` = 'Both';
